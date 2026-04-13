@extends('layouts.dashboard')

@section('page-title', 'Dashboard')

@section('content')
    @php
        $admissionsMax = max((int) $monthlyAdmissions->max(), 1);
        $collectedMax = max((int) $monthlyCollected->max(), 1);
        $statCardStyles = [
            'background:#eaf3ff;',
            'background:#f0fdf4;',
            'background:#fff7ed;',
            'background:#f3e8ff;',
        ];
        $subjectCardStyles = ['#e0f2fe', '#fef3c7', '#dcfce7', '#fae8ff', '#fee2e2', '#ede9fe'];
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
        $admissionPoints = $buildPoints($monthlyAdmissions->all(), $admissionsMax);
        $collectedPoints = $buildPoints($monthlyCollected->all(), $collectedMax);
    @endphp

    <p style="margin: 0 0 10px 0; color: #6b7280;">Manager overview for daily branch operations.</p>
    <div class="stats">
        <article class="stat" style="{{ $statCardStyles[0] }}">
            <h3>Collection Rate</h3>
            <p>{{ $collectionRate }}%</p>
        </article>
        <article class="stat" style="{{ $statCardStyles[1] }}">
            <h3>Open Admissions</h3>
            <p>{{ $openAdmissions }}</p>
        </article>
        <article class="stat" style="{{ $statCardStyles[2] }}">
            <h3>Pending Fees</h3>
            <p>PKR {{ number_format($pendingFees) }}</p>
        </article>
        <article class="stat" style="{{ $statCardStyles[3] }}">
            <h3>Total Students</h3>
            <p>{{ $totalStudents }}</p>
        </article>
    </div>

    <h3 style="margin: 14px 0 8px 0; font-size: 16px; color: #003778;">Subject Wise Students</h3>
    <div class="stats">
        @forelse($subjectCounts as $item)
            <article class="stat" style="background: {{ $subjectCardStyles[$loop->index % count($subjectCardStyles)] }};">
                <h3>{{ $item['subject'] }}</h3>
                <p>{{ $item['count'] }}</p>
            </article>
        @empty
            <article class="stat">
                <h3>No subjects yet</h3>
                <p>0</p>
            </article>
        @endforelse
    </div>

    <div class="charts">
        <article class="chart-card">
            <h3>Admissions (Last 6 Months)</h3>
            <div class="bars">
                @foreach($monthsLabels as $index => $label)
                    @php
                        $value = (int) $monthlyAdmissions[$index];
                        $height = max((int) round(($value / $admissionsMax) * 100), 8);
                    @endphp
                    <div class="bar-wrap"><div class="bar {{ $index % 2 === 0 ? 'alt' : '' }}" style="height: {{ $height }}%;"></div>{{ $label }}</div>
                @endforeach
            </div>
        </article>

        <article class="chart-card">
            <h3>Collection Trend</h3>
            <div class="line">
                <svg viewBox="0 0 420 170" preserveAspectRatio="none">
                    <polyline points="{{ $collectedPoints }}" fill="none" stroke="#003778" stroke-width="4"/>
                    <polyline points="{{ $admissionPoints }}" fill="none" stroke="#bebe42" stroke-width="4"/>
                </svg>
            </div>
            <div class="legend">
                <span><i class="dot" style="background:#003778;"></i>Collected Fee</span>
                <span><i class="dot" style="background:#bebe42;"></i>Admissions</span>
            </div>
        </article>
    </div>
@endsection
