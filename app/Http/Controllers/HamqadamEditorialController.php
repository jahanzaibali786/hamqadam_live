<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HamqadamEditorialController extends Controller
{
    public const PAGES = ['about'=>'about-us','team'=>'our-team','privacy'=>'privacy-policy','terms'=>'terms-conditions'];

    public static function defaults(string $page): array
    {
        abort_unless(array_key_exists($page, self::PAGES), 404);
        $all = json_decode(file_get_contents(resource_path('data/hamqadam_editorial_pages.json')), true, 512, JSON_THROW_ON_ERROR);
        return $all[$page] ?? [];
    }

    public static function content(string $page): array
    {
        $default = self::defaults($page);
        $saved = json_decode((string) get_setting('hq_editorial_'.$page, ''), true);
        // Saved admin copies from before the current content version (fake
        // demo phone numbers, team and addresses) are ignored, so the checked-in
        // company details win until an admin saves the page again.
        $fresh = (int) ($saved['_v'] ?? 0) >= (int) ($default['_v'] ?? 0);
        return is_array($saved) && isset($saved['hero']) && $fresh ? $saved : $default;
    }

    public function show(string $page)
    {
        $data = self::content($page);
        return view('frontend.editorial.base', ['data'=>$data,'pageKey'=>$page]);
    }

    public function edit(string $page)
    {
        $cms = app(\App\Services\LegalContentService::class);
        $data = in_array($page, ['privacy','terms'], true)
            ? $cms->editingData($page) : self::content($page);
        $revisions = in_array($page, ['privacy','terms'], true)
            ? $cms->revisions($page) : collect();
        return view('admin.website_settings.editorial_page', compact('data','page','revisions'));
    }

    public function previewRevision(string $page, \App\Models\ManagedContentRevision $revision)
    {
        abort_unless(in_array($page, ['privacy','terms'], true) &&
            $revision->page_key === $page, 404);
        return response()->view('frontend.editorial.base', [
            'data' => json_decode($revision->content_json, true),
            'pageKey' => $page,
            'preview' => true,
        ])->header('X-Robots-Tag', 'noindex, nofollow');
    }

    /**
     * Save typed JSON fields only. A complete document is validated recursively
     * against the checked-in schema; arbitrary markup cannot be injected.
     */
    public function update(Request $request, string $page)
    {
        $request->validate(['payload'=>['required','string','max:250000']]);
        try {
            $provided = json_decode($request->input('payload'), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            return back()->withErrors(['payload'=>'Invalid page data.'])->withInput();
        }
        $schema = self::defaults($page);
        try {
            $clean = $this->sanitize($provided,$schema,0);
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['payload'=>$e->getMessage()])->withInput();
        }
        if (in_array($page, ['privacy','terms'], true)) {
            $action = $request->input('action', 'publish');
            if (! in_array($action, ['draft','publish'], true)) {
                return back()->withErrors(['action' => 'Choose Save Draft or Publish.']);
            }
            app(\App\Services\LegalContentService::class)
                ->save($page, $clean, $action, auth()->id());
            return redirect()->back()->with('success',
                $action === 'draft'
                    ? 'Draft saved; the current live policy is unchanged.'
                    : 'Policy published successfully without a deployment.');
        }
        Setting::updateOrCreate(['type'=>'hq_editorial_'.$page],['value'=>json_encode($clean,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)]);
        Cache::forget('settings');
        return redirect()->back()->with('success','Page content saved successfully.');
    }


    public function consultation(Request $request)
    {
        $data = self::content('team');
        $cities = array_column($data['consult']['cities'], 'value');
        $advisors = array_column($data['consult']['advisors'], 'value');

        $valid = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:200'],
            'phone' => ['required', 'string', 'max:35'],
            'city' => ['required', 'string', \Illuminate\Validation\Rule::in($cities)],
            'advisor' => ['required', 'string', \Illuminate\Validation\Rule::in($advisors)],
            'website' => ['nullable', 'max:0'],
        ]);

        $consultation = \App\Models\AdvisorConsultationRequest::create([
            'name' => $valid['name'],
            'email' => $valid['email'],
            'phone' => $valid['phone'],
            'city' => $valid['city'],
            'advisor' => $valid['advisor'],
            'status' => 'new',
            'notification_status' => 'pending',
        ]);

        $recipient = (string) get_setting('footer_email');
        if (filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            try {
                \Illuminate\Support\Facades\Mail::raw(
                    "Advisor consultation request #{$consultation->id}\n\nName: {$valid['name']}\nEmail: {$valid['email']}\nPhone: {$valid['phone']}\nCity: {$valid['city']}\nAdvisor: {$valid['advisor']}",
                    function ($mail) use ($recipient, $valid) {
                        $mail->to($recipient)->replyTo($valid['email'])
                            ->subject('Hamqadam: New Advisor Consultation Request');
                    }
                );
                $consultation->update(['notification_status' => 'sent', 'notification_sent_at' => now()]);
            } catch (\Throwable $e) {
                report($e);
                $consultation->update(['notification_status' => 'failed']);
            }
        } else {
            $consultation->update(['notification_status' => 'not_configured']);
        }

        return back()->with('advisor_request_status',
            'Your consultation request has been received. Our family advisory team will contact you.');
    }

    private function sanitize(mixed $value, mixed $schema, int $depth): mixed
    {
        if ($depth>14) throw new \InvalidArgumentException('Content nesting is too deep.');
        if (is_string($schema)) {
            if (!is_string($value) || mb_strlen($value)>4000) throw new \InvalidArgumentException('A text field is invalid or too long.');
            $value = trim($value);
            if (preg_match('/^\s*(javascript|data|vbscript):/i',$value)) throw new \InvalidArgumentException('Unsafe URL.');
            return $value;
        }
        if (is_int($schema)) {
            if (!is_numeric($value) || (int)$value<0 || (int)$value>999999999) throw new \InvalidArgumentException('Invalid image ID.');
            $id=(int)$value;
            if ($id>0 && !\App\Models\Upload::whereKey($id)->exists()) throw new \InvalidArgumentException('Image must exist in the Media Library.');
            return $id;
        }
        if (!is_array($schema) || !is_array($value)) throw new \InvalidArgumentException('Invalid section type.');
        if (array_is_list($schema)) {
            if (!array_is_list($value) || count($value)>40) throw new \InvalidArgumentException('Invalid or oversized repeatable section.');
            $template = $schema[0] ?? null;
            if ($template === null) return [];
            // Policy clauses contain different editable components. Select the
            // closest allowed template so sections survive saving/reordering.
            return array_map(function ($item) use ($schema, $template, $depth) {
                if (is_array($item) && !array_is_list($item) && is_array($template)) {
                    $best = $template;
                    $score = -1;
                    foreach ($schema as $candidate) {
                        if (!is_array($candidate) || array_is_list($candidate)) continue;
                        $matching = count(array_intersect(array_keys($candidate),array_keys($item)));
                        $missing = count(array_diff(array_keys($item),array_keys($candidate)));
                        $rank = $matching * 3 - $missing * 8;
                        if ($rank > $score) { $score = $rank; $best = $candidate; }
                    }
                    return $this->sanitize($item, $best, $depth+1);
                }
                return $this->sanitize($item,$template,$depth+1);
            },$value);
        }
        $clean=[];
        foreach ($schema as $key=>$child) $clean[$key]=$this->sanitize($value[$key]??$child,$child,$depth+1);
        return $clean;
    }
}
