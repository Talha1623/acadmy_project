<?php

namespace App\Http\Controllers\Admin;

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

        $monthlyIncome = $months->map(function (Carbon $month): int {
            return (int) Student::query()
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('paid_fee');
        })->values();

        $totalStudents = Student::query()->count();
        $totalIncome = (int) Student::query()->sum('paid_fee');
        $totalRemaining = (int) Student::query()->sum('remaining_fee');
        $monthlyAdmissionsCount = (int) $monthlyAdmissions->last();
        $subjectCounts = $this->buildSubjectCounts();

        return view('dashboard.admin', [
            'user' => $request->user(),
            'totalStudents' => $totalStudents,
            'totalIncome' => $totalIncome,
            'totalRemaining' => $totalRemaining,
            'monthlyAdmissionsCount' => $monthlyAdmissionsCount,
            'monthsLabels' => $months->map(fn (Carbon $month): string => $month->format('M'))->values(),
            'monthlyAdmissions' => $monthlyAdmissions,
            'monthlyIncome' => $monthlyIncome,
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
