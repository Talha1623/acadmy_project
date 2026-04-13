<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $todayStudents = Student::query()->whereDate('created_at', now()->toDateString())->count();
        $todayInvoices = (int) Student::query()->whereDate('updated_at', now()->toDateString())->count();
        $pendingTickets = (int) Student::query()->where('remaining_fee', '>', 0)->count();
        $walkIns = (int) Student::query()->whereDate('created_at', '>=', now()->subDays(7)->toDateString())->count();
        $subjectCounts = $this->buildSubjectCounts();

        $hours = ['9AM', '11AM', '1PM', '3PM', '5PM', '7PM'];
        $hourlyActivity = collect([
            max($todayStudents, 1),
            max($todayStudents + 1, 1),
            max($todayStudents + 2, 1),
            max($todayStudents + 1, 1),
            max($todayStudents, 1),
            max($todayStudents - 1, 1),
        ]);

        $months = collect(range(5, 0))->map(fn (int $offset): Carbon => now()->subMonths($offset));
        $resolvedSeries = $months->map(function (Carbon $month): int {
            return (int) Student::query()
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('paid_fee');
        })->values();

        $pendingSeries = $months->map(function (Carbon $month): int {
            return (int) Student::query()
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('remaining_fee');
        })->values();

        return view('dashboard.staff', [
            'user' => $request->user(),
            'todayStudents' => (int) $todayStudents,
            'todayInvoices' => $todayInvoices,
            'pendingTickets' => $pendingTickets,
            'walkIns' => $walkIns,
            'hours' => $hours,
            'hourlyActivity' => $hourlyActivity,
            'monthsLabels' => $months->map(fn (Carbon $month): string => $month->format('M'))->values(),
            'resolvedSeries' => $resolvedSeries,
            'pendingSeries' => $pendingSeries,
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
