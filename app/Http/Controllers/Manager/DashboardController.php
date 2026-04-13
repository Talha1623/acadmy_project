<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $months = collect(range(5, 0))->map(function (int $offset): Carbon {
            return now()->subMonths($offset);
        });

        $monthlyAdmissions = $months->map(function (Carbon $month): int {
            return Student::query()
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        })->values();

        $monthlyCollected = $months->map(function (Carbon $month): int {
            return (int) Student::query()
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('paid_fee');
        })->values();

        $pendingFees = (int) Student::query()->sum('remaining_fee');
        $openAdmissions = (int) Student::query()->where('remaining_fee', '>', 0)->count();
        $totalStudents = Student::query()->count();
        $subjectCounts = $this->buildSubjectCounts();
        $collectionRate = $totalStudents > 0
            ? (int) round((($totalStudents - $openAdmissions) / $totalStudents) * 100)
            : 0;

        return view('dashboard.manager', [
            'user' => $request->user(),
            'collectionRate' => $collectionRate,
            'openAdmissions' => $openAdmissions,
            'pendingFees' => $pendingFees,
            'totalStudents' => $totalStudents,
            'monthsLabels' => $months->map(fn (Carbon $month): string => $month->format('M'))->values(),
            'monthlyAdmissions' => $monthlyAdmissions,
            'monthlyCollected' => $monthlyCollected,
            'subjectCounts' => $subjectCounts,
        ]);
    }

    /**
     * @return array<int, array{subject: string, count: int}>
     */
    private function buildSubjectCounts(): array
    {
        $counts = [];
        $rows = Student::query()->get(['admission_for']);

        foreach ($rows as $row) {
            $courses = $row->admission_for;
            if (!is_array($courses)) {
                continue;
            }

            foreach (array_unique($courses) as $course) {
                if (!is_string($course) || trim($course) === '') {
                    continue;
                }

                $counts[$course] = ($counts[$course] ?? 0) + 1;
            }
        }

        arsort($counts);

        return collect($counts)
            ->map(fn (int $count, string $subject): array => [
                'subject' => $subject,
                'count' => $count,
            ])
            ->values()
            ->all();
    }
}
