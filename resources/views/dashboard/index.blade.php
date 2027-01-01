
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<div class="d-flex flex-wrap justify-content-between
            align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">Welcome to Vidya Setu</h4>
        <p class="vs-muted mb-0">
            Here's your school's administration overview.
        </p>
    </div>

    <span class="badge rounded-pill text-bg-light border p-2">
        Dashboard preview
    </span>
</div>

{{-- Statistics --}}

<div class="row g-3 mb-4">

    @php
        $statistics = [
            [
                'title' => 'Total Students',
                'icon' => 'bi-people-fill',
                'style' => 'vs-purple-soft',
            ],
            [
                'title' => 'Total Teachers',
                'icon' => 'bi-person-workspace',
                'style' => 'vs-green-soft',
            ],
            [
                'title' => 'Fee Collection',
                'icon' => 'bi-currency-rupee',
                'style' => 'vs-orange-soft',
            ],
            [
                'title' => "Today's Attendance",
                'icon' => 'bi-calendar-check',
                'style' => 'vs-blue-soft',
            ],
        ];
    @endphp

    @foreach ($statistics as $stat)
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vs-card p-3 h-100">
                <div class="d-flex justify-content-between
                            align-items-center">
                    <div>
                        <div class="vs-muted small">
                            {{ $stat['title'] }}
                        </div>
                        <h3 class="fw-bold mt-3 mb-1">—</h3>
                        <div class="small vs-muted">
                            Awaiting school data
                        </div>
                    </div>

                    <div class="vs-stat-icon {{ $stat['style'] }}">
                        <i class="bi {{ $stat['icon'] }}"></i>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

</div>

{{-- Analytics --}}

<div class="row g-3 mb-4">

    <div class="col-12 col-xl-8">
        <div class="vs-card p-3 p-md-4 h-100">

            <div class="d-flex justify-content-between
                        align-items-center mb-3">
                <div>
                    <h5 class="vs-section-title mb-1">
                        Examination Analytics
                    </h5>
                    <div class="small vs-muted">
                        Illustrative preview data only
                    </div>
                </div>

                <button class="btn btn-sm btn-light"
                        type="button"
                        aria-label="More chart options">
                    <i class="bi bi-three-dots"></i>
                </button>
            </div>

            <div style="height: 300px; position: relative;">
                <canvas id="examResultsChart"
                        aria-label="Illustrative examination analytics line chart">
                </canvas>
            </div>

        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="vs-card p-3 p-md-4 h-100">

            <h5 class="vs-section-title mb-1">
                Student Distribution
            </h5>

            <div class="small vs-muted mb-3">
                Illustrative preview data only
            </div>

            <div style="height: 300px; position: relative;">
                <canvas id="studentDistributionChart"
                        aria-label="Illustrative student distribution doughnut chart">
                </canvas>
            </div>
        </div>
    </div>

</div>

{{-- Quick Access --}}

<div class="row g-3">

    <div class="col-12 col-lg-8">
        <div class="vs-card p-3 p-md-4 h-100">

            <h5 class="vs-section-title mb-3">
                School Overview
            </h5>

            <div class="text-center py-5">
                <i class="bi bi-mortarboard fs-1 text-primary"></i>

                <p class="vs-muted mt-3 mb-1">
                    Your school overview will appear here.
                </p>

                <small class="vs-muted">
                    Academic and administrative modules are
                    not connected yet.
                </small>
            </div>

        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="vs-card p-3 p-md-4 h-100">

            <h5 class="vs-section-title mb-3">
                Quick Access
            </h5>

            <div class="d-grid gap-2">

                <a href="#" class="btn btn-outline-primary text-start">
                    <i class="bi bi-person-plus me-2"></i>
                    New Admission
                </a>

                <a href="#" class="btn btn-outline-primary text-start">
                    <i class="bi bi-people me-2"></i>
                    Register Student
                </a>

                <a href="#" class="btn btn-outline-primary text-start">
                    <i class="bi bi-cash-stack me-2"></i>
                    Record Fee Payment
                </a>

                <a href="#" class="btn btn-outline-primary text-start">
                    <i class="bi bi-calendar-check me-2"></i>
                    Manage Attendance
                </a>

                <a href="#" class="btn btn -outline-primary text -start">
                    <i class="bi bi-cash-stack me-2">
                        Manage teachers attendance
                    </i>
                </a>

            </div>
        </div>
    </div>

</div>

{{-- Calendar, Finance and Recent Activity --}}

@php
    $today = now();
    $monthStart = $today->copy()->startOfMonth();
    $daysInMonth = $today->daysInMonth;
    $leadingBlanks = $monthStart->dayOfWeek;
@endphp

<div class="row g-3 mt-1">

    {{-- School Calendar --}}

    <div class="col-12 col-xl-4">
        <div class="vs-card p-3 p-md-4 h-100">

            <div class="d-flex justify-content-between
                        align-items-center mb-3">
                <h5 class="vs-section-title mb-0">
                    School Calendar
                </h5>

                <span class="small vs-muted">
                    {{ $today->format('F Y') }}
                </span>
            </div>

            <div class="vs-calendar-grid mb-2">
                @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                    <div class="vs-calendar-weekday">
                        {{ $day }}
                    </div>
                @endforeach
            </div>

            <div class="vs-calendar-grid">

                @for ($i = 0; $i < $leadingBlanks; $i++)
                    <div class="vs-calendar-empty"></div>
                @endfor

                @for ($day = 1; $day <= $daysInMonth; $day++)
                    <div class="vs-calendar-day
                        {{ $day === $today->day ? 'vs-calendar-today' : '' }}">
                        {{ $day }}
                    </div>
                @endfor

            </div>

            <div class="small vs-muted mt-3">
                School events and holidays will appear here
                when the calendar module is connected.
            </div>

        </div>
    </div>

    {{-- Finance Overview --}}

    <div class="col-12 col-xl-4">
        <div class="vs-card p-3 p-md-4 h-100">

            <h5 class="vs-section-title mb-3">
                School Finance
            </h5>

            <div class="vs-finance-item">
                <div>
                    <div class="small vs-muted">Fee Collection</div>
                    <div class="fw-bold mt-1">Awaiting data</div>
                </div>
                <div class="vs-stat-icon vs-green-soft">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>

            <div class="vs-finance-item">
                <div>
                    <div class="small vs-muted">Pending Fees</div>
                    <div class="fw-bold mt-1">Awaiting data</div>
                </div>
                <div class="vs-stat-icon vs-orange-soft">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>

            <div class="vs-finance-item">
                <div>
                    <div class="small vs-muted">School Expenses</div>
                    <div class="fw-bold mt-1">Awaiting data</div>
                </div>
                <div class="vs-stat-icon vs-blue-soft">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>

            <div class="small vs-muted mt-3">
                Financial figures will be calculated from
                authorized payment and expense records.
            </div>

        </div>
    </div>

    {{-- Recent Activity --}}

    <div class="col-12 col-xl-4">
        <div class="vs-card p-3 p-md-4 h-100">

            <div class="d-flex justify-content-between
                        align-items-center mb-3">
                <h5 class="vs-section-title mb-0">
                    Recent Activity
                </h5>

                <i class="bi bi-three-dots text-muted"></i>
            </div>

            <div class="text-center py-4">

                <div class="vs-activity-icon mx-auto mb-3">
                    <i class="bi bi-activity fs-5"></i>
                </div>

                <div class="fw-semibold mb-1">
                    No activities available
                </div>

                <div class="small vs-muted">
                    Recent admissions, payments,
                    attendance and announcements
                    will appear here.
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
