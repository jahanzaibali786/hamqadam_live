<?php

namespace App\Services\Api\V1\Matching;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * The one match percentage HamQadam shows everywhere (app Discover, AI Top 5,
 * website dashboard / matched profiles, "Why this match?").
 *
 * Every partner-preference variable carries a fixed share of 100 (WEIGHTS).
 * Only the variables the logged-in member filled in count:
 *
 *   percentage = Σ(weight × credit) / Σ(weight of filled variables) × 100
 *
 * credit: 1 match, 0 mismatch, partial for near misses on age/height,
 * MISSING_CREDIT when the candidate has not provided that detail.
 *
 * Scored by the matchmaking model (POST /preference-match). When the model
 * is unreachable the identical PHP copy below runs, so the percentage never
 * changes with the source. Both are pinned by the same fixture
 * (MatchmakingModel: matchmaking/tests/fixtures/preference_match_cases.json,
 * here: tests/Fixtures/preference_match_cases.json).
 */
class PreferenceMatchService
{
    public const WEIGHTS = [
        'age' => 14,
        'religion' => 12,
        'marital_status' => 10,
        'city' => 8,
        'education' => 7,
        'state' => 6,
        'caste' => 6,
        'country' => 5,
        'profession' => 5,
        'income' => 5,
        'height' => 5,
        'language' => 4,
        'religious_practice' => 3,
        'diet' => 2,
        'smoking' => 2,
        'drinking' => 2,
        'children' => 2,
        'sub_caste' => 1,
        'family_value' => 1,
    ];

    public const LABELS = [
        'age' => 'Age',
        'religion' => 'Religion',
        'marital_status' => 'Marital status',
        'city' => 'City',
        'education' => 'Education',
        'state' => 'Province / State',
        'caste' => 'Caste',
        'country' => 'Country',
        'profession' => 'Profession',
        'income' => 'Income',
        'height' => 'Height',
        'language' => 'Language',
        'religious_practice' => 'Religious practice',
        'diet' => 'Diet',
        'smoking' => 'Smoking',
        'drinking' => 'Drinking',
        'children' => 'Children',
        'sub_caste' => 'Sub-caste',
        'family_value' => 'Family values',
    ];

    public const RELATIONS = [
        'member.annualSalaryRange',
        'addresses',
        'education.degree',
        'education.educationLevel',
        'education.fieldOfStudy',
        'career',
        'lifestyles',
        'physical_attributes',
        'partner_expectations',
        'spiritual_backgrounds',
    ];

    private const MISSING_CREDIT = 0.5;
    private const AGE_STEP = 0.2;
    private const HEIGHT_STEP_CM = 10.0;
    private const ANY = ['', 'any', 'all', 'no preference', "doesn't matter", 'doesnt matter', 'none', 'open'];
    private const CACHE_TTL = 600;

    /**
     * Scores candidates for the viewer, best first.
     *
     * @param  array<int,User>  $candidates
     * @return array<int,array{percentage:int,matched:array,not_matched:array,breakdown:array}> keyed by candidate id
     */
    public function rank(User $viewer, array $candidates): array
    {
        if ($candidates === []) {
            return [];
        }
        $viewer->loadMissing(self::RELATIONS);
        $prefs = $this->preferencesFor($viewer);

        $ids = array_map(fn (User $u) => (int) $u->id, $candidates);
        sort($ids);
        $key = 'pm.rank.'.$viewer->id.'.'.md5(json_encode([$ids, $prefs]));

        return Cache::remember($key, self::CACHE_TTL, function () use ($viewer, $candidates, $prefs) {
            collect($candidates)->each(fn (User $u) => $u->loadMissing(self::RELATIONS));
            $payload = array_map(fn (User $u) => [
                'user_id' => (string) $u->id,
                'attributes' => $this->attributesFor($u),
            ], $candidates);

            $results = $this->fromModel($viewer, $prefs, $payload)
                ?? array_map(fn (array $c) => $this->scoreCandidate($prefs, $c), $payload);

            $out = [];
            foreach ($results as $r) {
                $out[(int) $r['candidate_id']] = [
                    'percentage' => (int) $r['match_percentage'],
                    'matched' => $r['matched'] ?? [],
                    'not_matched' => $r['not_matched'] ?? [],
                    'breakdown' => $r['breakdown'] ?? [],
                ];
            }
            // Best first; ties keep the order the candidates were given in.
            $order = array_flip(array_map(fn ($c) => (int) $c['user_id'], $payload));
            uksort($out, fn ($a, $b) => [$out[$b]['percentage'], $order[$a] ?? 0] <=> [$out[$a]['percentage'], $order[$b] ?? 0]);

            return $out;
        });
    }

    /** One pair, for profile pages and "Why this match?". */
    public function scorePair(User $viewer, User $candidate): array
    {
        return $this->rank($viewer, [$candidate])[(int) $candidate->id]
            ?? ['percentage' => 0, 'matched' => [], 'not_matched' => [], 'breakdown' => []];
    }

    /**
     * API shape used by the app's "Why this match?" (criterion / status /
     * score / reason), plus the weight each variable carries.
     */
    public function forApi(array $r): array
    {
        $statusMap = ['matched' => 'match', 'not_matched' => 'mismatch', 'partial' => 'partial', 'unknown' => 'unknown'];
        $breakdown = array_map(function (array $row) use ($statusMap) {
            $reason = match ($row['status']) {
                'matched' => $row['label'].' matches your preference',
                'not_matched' => $row['label'].' does not match your preference',
                'partial' => $row['label'].' is close to your preference',
                default => $row['label'].' not provided by this member',
            };

            return [
                'criterion' => $row['variable'],
                'label' => $row['label'],
                'status' => $statusMap[$row['status']] ?? $row['status'],
                'score' => (int) round($row['credit'] * 100),
                'weight' => $row['weight'],
                'points' => $row['points'],
                'reason' => $reason.' ('.$row['weight'].'% weight)',
                'applicable' => true,
            ];
        }, $r['breakdown'] ?? []);

        $reasons = array_map(fn ($l) => $l.' matches your preference', $r['matched'] ?? []);

        return [
            'compatibility_percentage' => (int) $r['percentage'],
            'compatibility_reasons' => $reasons,
            'compatibility_explanation' => $reasons === []
                ? 'None of your partner preferences match yet.'
                : count($r['matched']).' of '.count($breakdown).' of your partner preferences match.',
            'score_breakdown' => $breakdown,
        ];
    }

    // ------------------------------------------------------------------
    // Model call
    // ------------------------------------------------------------------

    private function fromModel(User $viewer, array $prefs, array $payload): ?array
    {
        if (Cache::get('matchmaking.preference_down')) {
            return null;
        }
        $base = (string) config('services.matchmaking.base_url');
        if ($base === '') {
            return null;
        }
        try {
            $req = Http::acceptJson()->connectTimeout(3)
                ->timeout(min(10, (int) config('services.matchmaking.timeout', 8)));
            $apiKey = (string) config('services.matchmaking.api_key');
            if ($apiKey !== '') {
                $req = $req->withHeaders(['X-API-Key' => $apiKey]);
            }
            $res = $req->post($base.'/preference-match', [
                'viewer_id' => (string) $viewer->id,
                'preferences' => $prefs,
                'candidates' => $payload,
            ]);
            if ($res->successful() && $res->json('success') === true && is_array($res->json('matches'))) {
                return $res->json('matches');
            }
            Log::warning('preference-match: model answered without results', ['status' => $res->status()]);
            if ($res->serverError() || $res->status() === 404) {
                Cache::put('matchmaking.preference_down', true, 60);
            }
        } catch (\Throwable $e) {
            Log::warning('preference-match: model unreachable, using local scorer', ['error' => $e->getMessage()]);
            Cache::put('matchmaking.preference_down', true, 60);
        }

        return null;
    }

    // ------------------------------------------------------------------
    // Data mapping (ids stay ids on both sides)
    // ------------------------------------------------------------------

    public function preferencesFor(User $viewer): array
    {
        $p = $viewer->partner_expectations;
        $prefs = [];
        if ($p) {
            $prefs = [
                'age' => ['min' => $p->preferred_age_min, 'max' => $p->preferred_age_max],
                'height' => ['min' => $this->cm($p->height_min), 'max' => $this->cm($p->height_max)],
                'income' => ['min' => $p->income_min, 'max' => $p->income_max],
                'religion' => $p->religion_id,
                'marital_status' => $p->marital_status_id,
                'city' => $p->preferred_city_id,
                'state' => $p->preferred_state_id,
                'country' => $p->preferred_country_id,
                'caste' => $p->caste_id,
                'sub_caste' => $p->sub_caste_id,
                'education' => $p->education,
                'profession' => $p->profession,
                'language' => array_values(array_filter(array_merge(
                    (array) ($p->preferred_language_ids ?: []),
                    [$p->language_id]
                ))),
                'religious_practice' => $p->religious_practice ?: $p->prayer,
                'diet' => $p->diet,
                'smoking' => $p->smoking_acceptable,
                'drinking' => $p->drinking_acceptable,
                'children' => $p->children_acceptable,
                'family_value' => $p->family_value_id,
            ];
        }
        $prefs = $this->compact($prefs);

        // A member who never filled the form still gets a meaningful order:
        // their own age ±5, religion and country, until they set real ones.
        if ($prefs === []) {
            $age = $viewer->member?->birthday ? Carbon::parse($viewer->member->birthday)->age : null;
            $prefs = $this->compact([
                'age' => $age ? ['min' => max(18, $age - 5), 'max' => $age + 5] : null,
                'religion' => $viewer->spiritual_backgrounds?->religion_id,
                'country' => $viewer->addresses?->first()?->country_id,
            ]);
        }

        return $prefs;
    }

    public function attributesFor(User $u): array
    {
        $m = $u->member;
        $s = $u->spiritual_backgrounds;
        $life = $u->lifestyles;
        $salary = $m?->annualSalaryRange;
        $addresses = $u->addresses ?? collect();

        $education = collect($u->education ?? [])->flatMap(fn ($e) => [
            (string) $e->degree,
            (string) ($e->educationLevel?->name ?? ''),
            (string) ($e->fieldOfStudy?->name ?? ''),
        ])->filter()->values()->all();

        $languages = collect(json_decode((string) $m?->known_languages, true) ?: [])
            ->push($m?->mothere_tongue)->filter()->map(fn ($v) => (string) $v)->unique()->values()->all();

        return $this->compact([
            'age' => $m?->birthday ? Carbon::parse($m->birthday)->age : null,
            'height' => $this->cm($u->physical_attributes?->height),
            'income' => $salary ? ['min' => $salary->min_salary, 'max' => $salary->max_salary] : null,
            'religion' => $s?->religion_id,
            'marital_status' => $m?->marital_status_id,
            'city' => $addresses->pluck('city_id')->filter()->map(fn ($v) => (string) $v)->values()->all(),
            'state' => $addresses->pluck('state_id')->filter()->map(fn ($v) => (string) $v)->values()->all(),
            'country' => $addresses->pluck('country_id')->filter()->map(fn ($v) => (string) $v)->values()->all(),
            'caste' => $s?->caste_id,
            'sub_caste' => $s?->sub_caste_id,
            'education' => $education,
            'profession' => collect($u->career ?? [])->pluck('designation')->filter()->values()->all(),
            'language' => $languages,
            'religious_practice' => $s?->personal_value,
            'diet' => $life?->diet,
            'smoking' => $life?->smoke,
            'drinking' => $life?->drink,
            'children' => $m === null || $m->children === null || $m->children === ''
                ? null
                : ((int) $m->children > 0 ? 'yes' : 'no'),
            'family_value' => $s?->family_value_id,
        ]);
    }

    /** Height in cm from cm, metres or feet.inches ("5.10" = 5 ft 10 in). */
    private function cm($value): ?float
    {
        if ($value === null || $value === '' || (float) $value <= 0) {
            return null;
        }
        $v = (float) $value;
        if ($v >= 100) {
            return round($v);
        }
        if ($v < 3) {
            return round($v * 100);
        }
        $parts = explode('.', (string) $value);
        $feet = (int) $parts[0];
        $inches = isset($parts[1]) ? (int) $parts[1] : 0;

        return round($feet * 30.48 + $inches * 2.54);
    }

    private function compact(array $a): array
    {
        return array_filter($a, function ($v) {
            if (is_array($v)) {
                return array_filter($v, fn ($x) => ! $this->blank($x)) !== [];
            }

            return ! $this->blank($v);
        });
    }

    // ------------------------------------------------------------------
    // Local scorer — line-for-line copy of matchmaking/preference_match.py
    // ------------------------------------------------------------------

    public function scoreCandidate(array $prefs, array $candidate): array
    {
        $attrs = $candidate['attributes'] ?? [];
        $rows = [];
        $totalW = 0.0;
        $got = 0.0;
        foreach (self::WEIGHTS as $key => $weight) {
            $credit = $this->credit($key, $prefs[$key] ?? null, $attrs[$key] ?? null);
            if ($credit === null) {
                continue;
            }
            $missing = $this->blank($attrs[$key] ?? null);
            $status = $credit >= 1.0 ? 'matched'
                : (($credit === self::MISSING_CREDIT && $missing) ? 'unknown'
                : ($credit > 0 ? 'partial' : 'not_matched'));
            $totalW += $weight;
            $got += $weight * $credit;
            $rows[] = [
                'variable' => $key,
                'label' => self::LABELS[$key],
                'weight' => $weight,
                'credit' => round($credit, 3),
                'points' => round($weight * $credit, 2),
                'status' => $status,
            ];
        }
        $pct = $totalW > 0 ? (int) floor($got / $totalW * 100 + 0.5) : 0;
        usort($rows, fn ($a, $b) => [$b['weight'], $a['variable']] <=> [$a['weight'], $b['variable']]);

        return [
            'candidate_id' => (string) ($candidate['user_id'] ?? ''),
            'match_percentage' => $pct,
            'evaluated_weight' => $totalW,
            'matched' => array_values(array_map(fn ($r) => $r['label'], array_filter($rows, fn ($r) => $r['status'] === 'matched'))),
            'not_matched' => array_values(array_map(fn ($r) => $r['label'], array_filter($rows, fn ($r) => $r['status'] === 'not_matched'))),
            'breakdown' => $rows,
        ];
    }

    private function credit(string $key, $pref, $cand): ?float
    {
        if (in_array($key, ['age', 'height', 'income'], true)) {
            [$lo, $hi] = $this->range($pref);
            if ($lo === null && $hi === null) {
                return null;
            }
            if ($key === 'income') {
                [$clo, $chi] = is_array($cand) ? $this->range($cand)
                    : ($this->blank($cand) ? [null, null] : [(float) $cand, (float) $cand]);
                if ($clo === null && $chi === null) {
                    return self::MISSING_CREDIT;
                }
                $clo ??= $chi;
                $chi ??= $clo;
                $ok = ($lo === null || $chi >= $lo) && ($hi === null || $clo <= $hi);

                return $ok ? 1.0 : 0.0;
            }
            if ($this->blank($cand)) {
                return self::MISSING_CREDIT;
            }
            $value = (float) $cand;
            $below = ($lo !== null && $value < $lo) ? $lo - $value : 0.0;
            $above = ($hi !== null && $value > $hi) ? $value - $hi : 0.0;
            $gap = max($below, $above);
            if ($gap <= 0) {
                return 1.0;
            }

            return $key === 'age'
                ? max(0.0, 1.0 - self::AGE_STEP * $gap)
                : max(0.0, 1.0 - $gap / self::HEIGHT_STEP_CM);
        }

        if ($this->blank($pref)) {
            return null;
        }
        if ($this->blank($cand)) {
            return self::MISSING_CREDIT;
        }

        if (in_array($key, ['education', 'profession', 'diet', 'religious_practice'], true)) {
            $wanted = $this->s($pref);
            $have = array_values(array_filter(array_map(fn ($x) => $this->blank($x) ? null : $this->s($x), is_array($cand) ? $cand : [$cand])));
            if ($have === []) {
                return self::MISSING_CREDIT;
            }
            foreach ($have as $h) {
                if (str_contains($h, $wanted) || str_contains($wanted, $h)) {
                    return 1.0;
                }
            }

            return 0.0;
        }

        if (in_array($key, ['smoking', 'drinking', 'children'], true)) {
            $acceptable = in_array($this->s($pref), ['yes', '1', 'true', 'acceptable', 'occasionally'], true);
            $does = in_array($this->s($cand), ['yes', '1', 'true', 'occasionally', 'socially', 'regularly'], true);
            if ($acceptable) {
                return 1.0;
            }

            return $does ? 0.0 : 1.0;
        }

        $wanted = $this->ids($pref);
        $have = $this->ids($cand);
        if ($wanted === []) {
            return null;
        }
        if ($have === []) {
            return self::MISSING_CREDIT;
        }

        return array_intersect($wanted, $have) !== [] ? 1.0 : 0.0;
    }

    private function range($pref): array
    {
        if (! is_array($pref)) {
            return [null, null];
        }
        $lo = $this->blank($pref['min'] ?? null) ? null : (float) $pref['min'];
        $hi = $this->blank($pref['max'] ?? null) ? null : (float) $pref['max'];
        if ($lo !== null && $hi !== null && $lo > $hi) {
            [$lo, $hi] = [$hi, $lo];
        }

        return [$lo, $hi];
    }

    private function ids($v): array
    {
        $items = is_array($v) ? $v : [$v];

        return array_values(array_map(fn ($x) => $this->s($x), array_filter($items, fn ($x) => ! $this->blank($x))));
    }

    private function s($v): string
    {
        return strtolower(trim((string) $v));
    }

    private function blank($v): bool
    {
        if ($v === null) {
            return true;
        }
        if (is_string($v)) {
            return in_array(strtolower(trim($v)), self::ANY, true);
        }
        if (is_array($v)) {
            return $v === [];
        }

        return false;
    }
}
