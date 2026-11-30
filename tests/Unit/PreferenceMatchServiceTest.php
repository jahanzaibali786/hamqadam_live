<?php

namespace Tests\Unit;

use App\Services\Api\V1\Matching\PreferenceMatchService;
use PHPUnit\Framework\TestCase;

/** Pins the PHP fallback to the same numbers as the matchmaking model. */
class PreferenceMatchServiceTest extends TestCase
{
    public function test_weights_sum_to_100(): void
    {
        $this->assertSame(100, array_sum(PreferenceMatchService::WEIGHTS));
    }

    public function test_fixture_cases_match_the_model(): void
    {
        $fixture = json_decode(file_get_contents(__DIR__.'/../Fixtures/preference_match_cases.json'), true);
        $svc = new PreferenceMatchService;
        foreach ($fixture['cases'] as $case) {
            $r = $svc->scoreCandidate($fixture['preferences'], $case['candidate']);
            $this->assertSame($case['percentage'], $r['match_percentage'], $case['name']);
        }
    }

    public function test_only_filled_preferences_count(): void
    {
        $r = (new PreferenceMatchService)->scoreCandidate(['city' => '42'], ['user_id' => 1, 'attributes' => ['city' => ['42'], 'religion' => '9']]);
        $this->assertSame(100, $r['match_percentage']);
        $this->assertSame(['city'], array_column($r['breakdown'], 'variable'));
    }

    public function test_any_is_ignored_and_missing_is_half(): void
    {
        $r = (new PreferenceMatchService)->scoreCandidate(['religion' => 'Any', 'caste' => '7'], ['user_id' => 1, 'attributes' => []]);
        $this->assertSame(50, $r['match_percentage']);
        $this->assertSame('unknown', $r['breakdown'][0]['status']);
    }
}
