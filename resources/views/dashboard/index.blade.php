
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">Welcome to Vidya Setu</h4>
    <p class="text-muted mb-0">
        Your school's administration overview.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="vs-card p-3 h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">Total Students</div>
                    <h3 class="fw-bold mt-2 mb-0">—</h3>
                    <div class="small text-muted mt-2">
                        Data not connected
                    </div>
                </div>
                <div class="vs-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="vs-card p-3 h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">Total Teachers</div>
                    <h3 class="fw-bold mt-2 mb-0">—</h3>
                    <div class="small text-muted mt-2">
                        Data not connected
                    </div>
                </div>
                <div class="vs-stat-icon bg-success-subtle text-success">
                    <i class="bi bi-person-workspace"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="vs-card p-3 h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">Fee Collection</div>
                    <h3 class="fw-bold mt-2 mb-0">—</h3>
                    <div class="small text-muted mt-2">
                        Data not connected
                    </div>
                </div>
                <div class="vs-stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-currency-rupee"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="vs-card p-3 h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">Today's Attendance</div>
                    <h3 class="fw-bold mt-2 mb-0">—</h3>
                    <div class="small text-muted mt-2">
                        Data not connected
                    </div>
                </div>
                <div class="vs-stat-icon bg-info-subtle text-info">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-3">

    <div class="col-12 col-xl-8">
        <div class="vs-card p-4 h-100">
            <h5 class="fw-semibold mb-3">School Overview</h5>
            <div class="text-muted text-center py-5">
                <i class="bi bi-bar-chart-line fs-1 d-block mb-3"></i>
                Dashboard charts will appear here when the
                academic and financial modules are connected.
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="vs-card p-4 h-100">
            <h5 class="fw-semibold mb-3">Quick Access</h5>

            <div class="d-grid gap-2">
                <a href="#" class="btn btn-outline-primary text-start">
                    <i class="bi bi-person-plus me-2"></i>
                    New Admission
                </a>

                <a href="#" class="btn btn-outline-primary text-start">
                    <i class="bi bi-person-plus-fill me-2"></i>
                    Register Student
                </a>

                <a href="#" class="btn btn-outline-primary text-start">
                    <i class="bi bi-cash me-2"></i>
                    Record Fee Payment
                </a>

                <a href="#" class="btn btn-outline-primary text-start">
                    <i class="bi bi-calendar-check me-2"></i>
                    Manage Attendance
                </a>
            </div>
        </div>
    </div>

</div>

@endsection
