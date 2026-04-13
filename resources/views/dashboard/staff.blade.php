@extends('layouts.dashboard')

@section('page-title', 'Dashboard')

@section('content')
    @php
        $hourlyMax = max((int) $hourlyActivity->max(), 1);
        $resolvedMax = max((int) $resolvedSeries->max(), 1);
        $pendingMax = max((int) $pendingSeries->max(), 1);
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
        $resolvedPoints = $buildPoints($resolvedSeries->all(), $resolvedMax);
        $pendingPoints = $buildPoints($pendingSeries->all(), $pendingMax);
    @endphp

    <p style="margin: 0 0 10px 0; color: #6b7280;">Staff overview for counter and reception tasks.</p>
    <div class="stats">
        <article class="stat" style="{{ $statCardStyles[0] }}">
            <h3>Students Checked In</h3>
            <p>{{ $todayStudents }}</p>
        </article>
        <article class="stat" style="{{ $statCardStyles[1] }}">
            <h3>Invoices Created</h3>
            <p>{{ $todayInvoices }}</p>
        </article>
        <article class="stat" style="{{ $statCardStyles[2] }}">
            <h3>Support Tickets</h3>
            <p>{{ $pendingTickets }}</p>
        </article>
        <article class="stat" style="{{ $statCardStyles[3] }}">
            <h3>New Walk-ins</h3>
            <p>{{ $walkIns }}</p>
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
            <h3>Counter Activity</h3>
            <div class="bars">
                @foreach($hours as $index => $hour)
                    @php
                        $value = (int) $hourlyActivity[$index];
                        $height = max((int) round(($value / $hourlyMax) * 100), 8);
                    @endphp
                    <div class="bar-wrap"><div class="bar {{ $index % 2 === 0 ? 'alt' : '' }}" style="height: {{ $height }}%;"></div>{{ $hour }}</div>
                @endforeach
            </div>
        </article>

        <article class="chart-card">
            <h3>Fee Resolution Trend</h3>
            <div class="line">
                <svg viewBox="0 0 420 170" preserveAspectRatio="none">
                    <polyline points="{{ $resolvedPoints }}" fill="none" stroke="#003778" stroke-width="4"/>
                    <polyline points="{{ $pendingPoints }}" fill="none" stroke="#bebe42" stroke-width="4"/>
                </svg>
            </div>
            <div class="legend">
                <span><i class="dot" style="background:#003778;"></i>Collected</span>
                <span><i class="dot" style="background:#bebe42;"></i>Remaining</span>
            </div>
        </article>
    </div>
@endsection
