@extends('layouts.dashboard')

@section('page-title', 'Total Income')

@section('content')
    @php
        $collectedMax = max((int) $monthlyCollected->max(), 1);
        $salaryMax = max((int) $monthlySalaryPaid->max(), 1);
        $expenseMax = max((int) $monthlyExpense->max(), 1);
        $buildPoints = function ($values, $maxY) {
            $count = count($values);
            if ($count === 0) {
                return '';
            }
            $stepX = $count > 1 ? 420 / ($count - 1) : 420;
            $points = [];
            foreach ($values as $i => $value) {
                $x = (int) round($i * $stepX);
                $ratio = $maxY > 0 ? ($value / $maxY) : 0;
                $y = (int) round(150 - ($ratio * 100));
                $points[] = $x . ',' . max(20, min(160, $y));
            }
            return implode(' ', $points);
        };
        $collectedPoints = $buildPoints($monthlyCollected->all(), $collectedMax);
        $salaryPoints = $buildPoints($monthlySalaryPaid->all(), $salaryMax);
        $expensePoints = $buildPoints($monthlyExpense->all(), $expenseMax);
    @endphp

    <p style="margin-top: 0; color: #6b7280;">Net Income = Total Collected - Total Salary Paid - Total Expense</p>

    <div class="stats">
        <article class="stat">
            <h3>Today</h3>
            <p>PKR {{ number_format($todayIncome) }}</p>
        </article>
        <article class="stat">
            <h3>This Week</h3>
            <p>PKR {{ number_format($weekIncome) }}</p>
        </article>
        <article class="stat">
            <h3>This Month</h3>
            <p>PKR {{ number_format($monthIncome) }}</p>
        </article>
        <article class="stat">
            <h3>Today Salary Paid</h3>
            <p>PKR {{ number_format($todaySalaryPaid) }}</p>
        </article>
        <article class="stat">
            <h3>Today Expense</h3>
            <p>PKR {{ number_format($todayExpense) }}</p>
        </article>
        <article class="stat">
            <h3>Total Collected</h3>
            <p>PKR {{ number_format($totalCollected) }}</p>
        </article>
        <article class="stat">
            <h3>Total Salary Paid</h3>
            <p>PKR {{ number_format($totalSalaryPaid) }}</p>
        </article>
        <article class="stat">
            <h3>Total Expense</h3>
            <p>PKR {{ number_format($totalExpense) }}</p>
        </article>
        <article class="stat">
            <h3>Total Pending Fees</h3>
            <p>PKR {{ number_format($totalPending) }}</p>
        </article>
        <article class="stat">
            <h3>This Week Expense</h3>
            <p>PKR {{ number_format($weekExpense) }}</p>
        </article>
        <article class="stat">
            <h3>This Month Expense</h3>
            <p>PKR {{ number_format($monthExpense) }}</p>
        </article>
        <article class="stat">
            <h3>Net Income</h3>
            <p style="color: {{ $netIncome >= 0 ? '#15803d' : '#b91c1c' }};">PKR {{ number_format($netIncome) }}</p>
        </article>
    </div>

    <div class="charts">
        <article class="chart-card">
            <h3>Collected Fee (Last 6 Months)</h3>
            <div class="bars">
                @foreach($monthsLabels as $index => $label)
                    @php
                        $value = (int) $monthlyCollected[$index];
                        $height = max((int) round(($value / $collectedMax) * 100), 8);
                    @endphp
                    <div class="bar-wrap"><div class="bar {{ $index % 2 === 0 ? 'alt' : '' }}" style="height: {{ $height }}%;"></div>{{ $label }}</div>
                @endforeach
            </div>
        </article>

        <article class="chart-card">
            <h3>Collected vs Salary vs Expense</h3>
            <div class="line">
                <svg viewBox="0 0 420 170" preserveAspectRatio="none">
                    <polyline points="{{ $collectedPoints }}" fill="none" stroke="#003778" stroke-width="4"/>
                    <polyline points="{{ $salaryPoints }}" fill="none" stroke="#bebe42" stroke-width="4"/>
                    <polyline points="{{ $expensePoints }}" fill="none" stroke="#dc2626" stroke-width="4"/>
                </svg>
            </div>
            <div class="legend">
                <span><i class="dot" style="background:#003778;"></i>Collected</span>
                <span><i class="dot" style="background:#bebe42;"></i>Salary Paid</span>
                <span><i class="dot" style="background:#dc2626;"></i>Expense</span>
            </div>
        </article>
    </div>
@endsection
