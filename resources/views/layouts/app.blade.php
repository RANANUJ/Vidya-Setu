
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | Vidya Setu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            min-height: 100vh;
        }

       .vs-sidebar {
    --bs-offcanvas-width: 260px;
    --bs-offcanvas-bg: var(--vs-sidebar);
    background-color: var(--vs-sidebar) !important;
    color: #fff;
}

.vs-sidebar .offcanvas-body {
    color: #fff;
}

.vs-sidebar .vs-nav-link {
    color: #cbd5e1;
}

.vs-sidebar .vs-nav-link:hover,
.vs-sidebar .vs-nav-link.active {
    color: #fff;
    background: var(--vs-sidebar-hover);
}

        .vs-brand {
            color: #fff;
            font-size: 1.35rem;
            font-weight: 700;
            text-decoration: none;
        }

        .vs-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            margin-bottom: 5px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
        }

        .vs-nav-link:hover,
        .vs-nav-link.active {
            color: #fff;
            background: var(--vs-sidebar-hover);
        }

        .vs-nav-link i {
            font-size: 1.1rem;
        }

        .vs-header {
            min-height: 70px;
            background: #fff;
            border-bottom: 1px solid var(--vs-border);
        }

        .vs-content {
            padding: 28px;
        }

        .vs-card {
            border: 1px solid var(--vs-border);
            border-radius: 12px;
            background: #fff;
        }

        .vs-stat-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 1.3rem;
        }

        @media (max-width: 767.98px) {
            .vs-content {
                padding: 18px 14px;
            }
        }
    </style>
</head>

<body>
    <div class="d-flex min-vh-100">

        <aside class="offcanvas-lg offcanvas-start vs-sidebar"
               tabindex="-1" id="vsSidebar"
               aria-labelledby="vsSidebarLabel">

            <div class="offcanvas-header border-bottom border-secondary">
                <a href="{{ url('/') }}" class="vs-brand"
                   id="vsSidebarLabel">Vidya Setu</a>
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="offcanvas"
                        data-bs-target="#vsSidebar"
                        aria-label="Close"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3">
                <div class="mb-4 d-none d-lg-block">
                    <a href="{{ url('/') }}" class="vs-brand">
                        <i class="bi bi-mortarboard-fill me-2"></i>
                        Vidya Setu
                    </a>
                    <div class="small text-white-50 mt-1">
                        School Management System
                    </div>
                </div>

                <div class="small text-uppercase text-white-50 mb-2 px-2">
                    Main Menu
                </div>

                <nav class="flex-grow-1">
                    <a href="{{ route('dashboard') }}"
                       class="vs-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill"></i>
                        Dashboard
                    </a>

                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-person-plus"></i>
                        Admissions
                    </a>

                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-people"></i>
                        Students
                    </a>

                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-person-workspace"></i>
                        Staff & Teachers
                    </a>

                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-calendar-check"></i>
                        Attendance
                    </a>

                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-cash-stack"></i>
                        Fees & Payments
                    </a>

                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-journal-text"></i>
                        Examinations
                    </a>

                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-book"></i>
                        Library
                    </a>

                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-bus-front"></i>
                        Transport
                    </a>

                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-box-seam"></i>
                        Inventory
                    </a>

                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-bar-chart"></i>
                        Reports
                    </a>
                </nav>

                <div class="border-top border-secondary pt-3 mt-3">
                    <a href="#" class="vs-nav-link">
                        <i class="bi bi-gear"></i>
                        Settings
                    </a>
                </div>
            </div>
        </aside>

        <div class="flex-grow-1 min-w-0">

            <header class="vs-header d-flex align-items-center
                           justify-content-between px-3 px-lg-4">

                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary d-lg-none"
                            type="button"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#vsSidebar"
                            aria-controls="vsSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    <div>
                        <div class="fw-semibold">
                            @yield('page-heading', 'Dashboard')
                        </div>
                        <div class="small text-muted">
                            Vidya Setu Administration
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light position-relative"
                            type="button"
                            aria-label="Notifications">
                        <i class="bi bi-bell fs-5"></i>
                    </button>

                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-primary text-white
                                    d-flex align-items-center justify-content-center"
                             style="width: 38px; height: 38px;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div class="d-none d-md-block">
                            <div class="small fw-semibold">Administrator</div>
                            <div class="small text-muted">Admin</div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="vs-content">
                @yield('content')
            </main>

        </div>
    </div>
</body>
</html>
