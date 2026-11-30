<?php

namespace Database\Seeders;

use App\Models\AnalyticsEvent;
use App\Models\PrototypeCase;
use App\Models\SatisfactionResponse;
use App\Models\VisitorSession;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoAnalyticsSeeder extends Seeder
{
    public function run(): void
    {
        $caseIds = PrototypeCase::whereIn('slug', ['posesion', 'cofopri', 'sunarp', 'herencia'])->pluck('id', 'slug');
        if ($caseIds->count() !== 4) {
            throw new \RuntimeException('Ejecuta primero PrototypeCaseSeeder para cargar los cuatro casos.');
        }

        DB::transaction(function () use ($caseIds) {
            VisitorSession::where('is_demo', true)->delete();
            $rangeStart = Carbon::parse('2026-11-27 00:00:00');
            $latestStartSecond = (18 * 60 * 60) - 174;
            $seniorNames = ['Rosa', 'Héctor', 'Carmen', 'Julio', 'Elena', 'Manuel', 'Teresa', 'Ricardo', 'María', 'Víctor', 'Julia', 'Alberto', 'Nélida', 'Óscar', 'Beatriz', 'Raúl', 'Lidia', 'Pedro', 'Olga', 'Ernesto'];
            $adultNames = ['Lucía', 'Diego', 'Valeria', 'Andrés', 'Camila', 'José', 'Daniela', 'Miguel', 'Paola', 'Luis', 'Andrea', 'Carlos', 'Mónica', 'Jorge', 'Patricia'];
            // Every day has 15 responses and includes all five star ratings.
            $dailyRatings = [1, 2, 3, 3, 4, 4, 4, 4, 4, 5, 5, 5, 5, 5, 5];

            for ($i = 0; $i < 105; $i++) {
                $dayIndex = intdiv($i, 15);
                $positionInDay = $i % 15;
                $startedAt = $rangeStart->copy()
                    ->addDays($dayIndex)
                    ->addSeconds((int) floor($latestStartSecond * $positionInDay / 14));
                $device = $i % 10 < 6 ? 'mobile' : ($i % 10 < 9 ? 'desktop' : 'tablet');
                $browser = $i % 10 < 6 ? 'Chrome' : ($i % 10 < 8 ? 'Edge' : ($i % 10 === 8 ? 'Safari' : 'Firefox'));
                $session = VisitorSession::create([
                    'session_key' => (string) Str::uuid(),
                    'device' => $device,
                    'browser' => $browser,
                    'landing_page' => '/',
                    'started_at' => $startedAt,
                    'last_seen_at' => $startedAt->copy()->addMinutes(2 + ($i % 4)),
                    'duration_seconds' => 45 + (($i * 37) % 500),
                    'is_demo' => true,
                ]);

                $this->event($session, 'session_start', null, $startedAt);
                $this->event($session, 'page_view', null, $startedAt->copy()->addSeconds(1));

                $case = ['posesion', 'cofopri', 'sunarp', 'herencia'][$i % 4];
                $caseId = $caseIds[$case];
                $at = $startedAt->copy()->addSeconds(15 + ($i % 40));
                $this->event($session, 'case_view', $caseId, $at);
                $this->event($session, 'case_select', $caseId, $at->copy()->addSeconds(2));

                if ($i % 5 !== 0) {
                    $this->event($session, 'requirements_view', $caseId, $at->copy()->addSeconds(25));
                }
                if ($i % 4 !== 0) {
                    $this->event($session, 'steps_view', $caseId, $at->copy()->addSeconds(40));
                }
                $requirementsTotal = ['posesion' => 7, 'cofopri' => 6, 'sunarp' => 3, 'herencia' => 3][$case];
                $this->event($session, 'checklist_start', $caseId, $at->copy()->addSeconds(55));
                if ($i % 3 !== 0) {
                    $this->event($session, 'checklist_progress', $caseId, $at->copy()->addSeconds(70), ['checked' => (string) max(1, $requirementsTotal - 1), 'total' => (string) $requirementsTotal]);
                }
                $this->event($session, 'checklist_progress', $caseId, $at->copy()->addSeconds(85), ['checked' => (string) $requirementsTotal, 'total' => (string) $requirementsTotal]);
                $this->event($session, 'checklist_complete', $caseId, $at->copy()->addSeconds(100));
                if ($i % 7 === 0) {
                    $this->event($session, 'help_click', $caseId, $at->copy()->addSeconds(110));
                }

                $rating = $dailyRatings[($positionInDay + (2 * $dayIndex)) % count($dailyRatings)];
                $surveyAt = $at->copy()->addSeconds(120);
                $isSenior = $i < 74;
                $familyHelp = $isSenior || $i % 5 !== 0;
                $namePool = $isSenior ? $seniorNames : $adultNames;
                $firstName = $namePool[$i % count($namePool)];
                SatisfactionResponse::create([
                    'visitor_session_id' => $session->id,
                    'prototype_case_id' => $caseId,
                    'rating' => $rating,
                    'first_name' => $firstName,
                    'age' => $isSenior ? 61 + (($i * 7) % 30) : 25 + (($i * 11) % 26),
                    'family_help' => $familyHelp,
                    'is_demo' => true,
                    'responded_at' => $surveyAt,
                ]);
                $this->event($session, 'satisfaction_response', $caseId, $surveyAt, ['rating' => (string) $rating]);
            }
        });
    }

    private function event(VisitorSession $session, string $type, ?int $caseId, $at, ?array $metadata = null): void
    {
        AnalyticsEvent::create([
            'event_uuid' => (string) Str::uuid(),
            'visitor_session_id' => $session->id,
            'event_type' => $type,
            'prototype_case_id' => $caseId,
            'page' => '/',
            'duration_seconds' => null,
            'metadata' => $metadata,
            'created_at' => $at,
        ]);
    }
}
