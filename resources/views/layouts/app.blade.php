
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | Vidya Setu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* SIDEBAR */

        .vs-sidebar {
            width: 250px;
            flex-shrink: 0;
            background: linear-gradient(
                180deg,
                #8746DC 0%,
                #7139C5 55%,
                #6230B5 100%
            );
            color: #fff;
        }

        .vs-brand {
            color: #fff;
            font-size: 21px;
            font-weight: 750;
            text-decoration: none;
        }

        .vs-sidebar .offcanvas-header {
            min-height: 76px;
        }

        .vs-sidebar .offcanvas-body {
            display: flex;
            flex-direction: column;
            padding: 18px 13px;
        }

        .vs-menu-heading {
            color: rgba(255,255,255,.60);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 12px 13px 8px;
            text-transform: uppercase;
        }

        .vs-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            margin-bottom: 5px;
            color: rgba(255,255,255,.82);
            border-radius: 9px;
            font-size: 13px;
            text-decoration: none;
            transition: .2s;
        }

        .vs-nav-link i {
            font-size: 17px;
            width: 20px;
        }

        .vs-nav-link:hover,
        .vs-nav-link.active {
            background: rgba(255,255,255,.19);
            color: #fff;
        }

        .vs-nav-link.active {
            font-weight: 650;
        }

        .vs-nav-group {
            width: 100%;
            border: 0;
            background: transparent;
            text-align: left;
        }

        .vs-nav-group .vs-chevron {
            margin-left: auto;
            font-size: 12px;
            width: auto;
        }

        .vs-submenu {
            padding-left: 29px;
        }

        .vs-submenu .vs-nav-link {
            padding: 9px 12px;
            font-size: 12px;
        }

        /* HEADER */

        .vs-header {
            min-height: 76px;
            background: #fff;
            border-bottom: 1px solid var(--vs-border);
        }

        .vs-search {
            max-width: 390px;
            width: 100%;
        }

        .vs-search .form-control {
            background: #F7F5FA;
            border: 0;
            font-size: 13px;
            padding: 11px 14px;
        }

        .vs-header-icon {
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 10px;
            background: #F6F2FC;
            color: var(--vs-primary);
        }

        .vs-avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: var(--vs-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        /* MAIN CONTENT */

        .vs-main {
            min-width: 0;
            flex: 1;
        }

        .vs-content {
            padding: 26px;
        }

        /* RESPONSIVE LAYOUT */

        @media (max-width: 991.98px) {
            .vs-sidebar {
                width: 270px;
                max-width: 85vw;
            }

            .vs-content {
                padding: 20px 15px;
            }

            .vs-search {
                max-width: 250px;
            }
        }

        @media (max-width: 575.98px) {
            .vs-search {
                display: none;
            }

            .vs-header {
                min-height: 65px;
                padding: 0 12px !important;
            }

            .vs-content {
                padding: 18px 12px;
            }
        }
    </style>
</head>

<body>

<div class="d-flex min-vh-100">

    <!-- SIDEBAR -->

    <aside class="offcanvas-lg offcanvas-start vs-sidebar"
           tabindex="-1"
           id="vsSidebar"
           aria-labelledby="vsSidebarLabel">

        <div class="offcanvas-header border-bottom border-light border-opacity-10">

            <a href="{{ route('dashboard') }}"
               class="vs-brand"
               id="vsSidebarLabel">

                <i class="bi bi-mortarboard-fill me-2"></i>
                Vidya Setu

            </a>

            <button type="button"
                    class="btn-close btn-close-white d-lg-none"
                    data-bs-dismiss="offcanvas"
                    data-bs-target="#vsSidebar"
                    aria-label="Close">
            </button>

        </div>

        <div class="offcanvas-body">

            <div class="small text-white-50 px-2 mb-3">
                School Management System
            </div>

            <div class="vs-menu-heading">
                Main Menu
            </div>

            <nav class="flex-grow-1">

                <!-- DASHBOARD -->

                <a href="{{ route('dashboard') }}"
                   class="vs-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <i class="bi bi-grid-1x2-fill"></i>
                    Dashboard

                </a>

                <!-- STUDENTS -->

                <button class="vs-nav-link vs-nav-group"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#studentMenu"
                        aria-expanded="true">

                    <i class="bi bi-people"></i>
                    Students
                    <i class="bi bi-chevron-down vs-chevron"></i>

                </button>

                <div class="collapse show" id="studentMenu">

                    <div class="vs-submenu">

                        <a href="#" class="vs-nav-link">
                            All Students
                        </a>

                        <a href="#" class="vs-nav-link">
                            Admissions
                        </a>

                        <a href="#" class="vs-nav-link">
                            Parents
                        </a>

                    </div>

                </div>

                <!-- ACADEMICS -->

                <button class="vs-nav-link vs-nav-group"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#academicMenu">

                    <i class="bi bi-mortarboard"></i>
                    Academics
                    <i class="bi bi-chevron-down vs-chevron"></i>

                </button>

                <div class="collapse" id="academicMenu">

                    <div class="vs-submenu">

                        <a href="#" class="vs-nav-link">
                            Classes & Sections
                        </a>

                        <a href="#" class="vs-nav-link">
                            Subjects
                        </a>

                        <a href="#" class="vs-nav-link">
                            Timetable
                        </a>

                        <a href="#" class="vs-nav-link">
                            Homework
                        </a>

                    </div>

                </div>

                <!-- OTHER MODULES -->

                <a href="#" class="vs-nav-link">
                    <i class="bi bi-person-workspace"></i>
                    Teachers & Staff
                </a>

                <a href="#" class="vs-nav-link">
                    <i class="bi bi-calendar-check"></i>
                    Attendance
                </a>

                <a href="#" class="vs-nav-link">
                    <i class="bi bi-journal-text"></i>
                    Examinations
                </a>

                <a href="#" class="vs-nav-link">
                    <i class="bi bi-cash-stack"></i>
                    Fees & Finance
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
                    <i class="bi bi-calendar-event"></i>
                    School Calendar
                </a>

                <a href="#" class="vs-nav-link">
                    <i class="bi bi-bar-chart-line"></i>
                    Reports
                </a>

            </nav>

            <!-- ADMINISTRATION -->

            <div class="vs-menu-heading border-top border-light border-opacity-10 mt-3">
                Administration
            </div>

            <a href="#" class="vs-nav-link">
                <i class="bi bi-gear"></i>
                Settings
            </a>

        </div>

    </aside>

    <!-- MAIN AREA -->

    <div class="vs-main">

        <!-- HEADER -->

        <header class="vs-header d-flex align-items-center
                       justify-content-between px-3 px-lg-4">

            <div class="d-flex align-items-center gap-3">

                <button class="btn vs-header-icon d-lg-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#vsSidebar"
                        aria-controls="vsSidebar">

                    <i class="bi bi-list fs-5"></i>

                </button>

                <div>

                    <div class="fw-bold">
                        @yield('page-heading', 'Dashboard')
                    </div>

                    <div class="small text-muted">
                        Vidya Setu Administration
                    </div>

                </div>

            </div>

            <!-- SEARCH -->

            <div class="vs-search mx-3">

                <div class="input-group">

                    <span class="input-group-text border-0 bg-light">
                        <i class="bi bi-search text-muted"></i>
                    </span>

                    <input type="search"
                           class="form-control"
                           placeholder="What do you want to find?"
                           aria-label="Search">

                </div>

            </div>

            <!-- HEADER ACTIONS -->

            <div class="d-flex align-items-center gap-2 gap-md-3">

                <button class="vs-header-icon"
                        type="button"
                        aria-label="Notifications">

                    <i class="bi bi-bell"></i>

                </button>

                <button class="vs-header-icon d-none d-sm-block"
                        type="button"
                        aria-label="Messages">

                    <i class="bi bi-chat-dots"></i>

                </button>

                <!-- PROFILE DROPDOWN -->

                <div class="dropdown">

                    <button class="btn p-0 border-0 d-flex
                                   align-items-center gap-2"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                        <div class="vs-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>

                        <div class="text-start d-none d-md-block">

                            <div class="small fw-semibold text-dark">
                                Administrator
                            </div>

                            <div class="small text-muted">
                                Admin
                            </div>

                        </div>

                        <i class="bi bi-chevron-down small
                                  text-muted d-none d-md-block">
                        </i>

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">

                        <li>
                            <span class="dropdown-item-text small text-muted">
                                Administrator
                            </span>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-person me-2"></i>
                                Profile
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-gear me-2"></i>
                                Settings
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->

        <main class="vs-content">
            @yield('content')
        </main>

        <!-- MOBILE BOTTOM NAVIGATION -->

        <nav class="vs-bottom-nav d-lg-none"
             aria-label="Mobile navigation">

            <a href="{{ route('dashboard') }}"
               class="vs-bottom-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid-1x2-fill"></i>
                <span>Home</span>

            </a>

            <a href="#"
               class="vs-bottom-link">

                <i class="bi bi-people"></i>
                <span>Students</span>

            </a>

            <a href="#"
               class="vs-bottom-link">

                <i class="bi bi-calendar-check"></i>
                <span>Attendance</span>

            </a>

            <a href="#"
               class="vs-bottom-link">

                <i class="bi bi-cash-stack"></i>
                <span>Fees</span>

            </a>

            <button type="button"
                    class="vs-bottom-link"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#vsSidebar"
                    aria-controls="vsSidebar">

                <i class="bi bi-list"></i>
                <span>Menu</span>

            </button>

        </nav>

    </div>

</div>

</body>
</html>
