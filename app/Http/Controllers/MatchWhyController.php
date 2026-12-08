<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Api\V1\Matching\PreferenceMatchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** JSON for the web "Why this match?" popup: the same weighted partner-preference
 *  breakdown the app shows. */
class MatchWhyController extends Controller
{
    public function show(Request $request, int $member, PreferenceMatchService $scorer): JsonResponse
    {
        $viewer = $request->user()->loadMissing(PreferenceMatchService::RELATIONS);
        $candidate = User::with(PreferenceMatchService::RELATIONS)
            ->where('user_type', 'member')
            ->whereKey($member)
            ->firstOrFail();

        $api = $scorer->forApi($scorer->scorePair($viewer, $candidate));

        return response()->json([
            'name' => trim($candidate->first_name.' '.$candidate->last_name),
            'photo' => $candidate->photo ? uploaded_asset($candidate->photo) : null,
            'percentage' => $api['compatibility_percentage'],
            'summary' => $api['compatibility_explanation'],
            'items' => array_map(fn ($r) => [
                'label' => $r['label'],
                'status' => $r['status'],
                'weight' => $r['weight'],
                'points' => $r['points'],
            ], $api['score_breakdown']),
            'details_url' => route('member.match.why', $candidate->id),
        ]);
    }
}
