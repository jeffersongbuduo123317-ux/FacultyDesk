<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') · FacultyDesk</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link href="{{ asset('css/ims.css') }}" rel="stylesheet">

    @stack('head')
</head>

<body>
<div class="app-shell">

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">

        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">
                <i class="bi bi-mortarboard-fill"></i>
            </span>

            <span class="brand-name">
                Faculty<span>Desk</span>
                <small>ADMINISTRATION</small>
            </span>
        </a>

        <div class="sidebar-label">WORKSPACE</div>

        <nav class="side-nav" aria-label="Main navigation">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            {{-- Instructor Management --}}
            <a href="{{ route('instructors.index') }}"
               class="{{ request()->routeIs('instructors.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Instructors</span>
            </a>

            {{-- Staff Management --}}
            <a href="{{ route('staff.index') }}"
               class="{{ request()->routeIs('staff.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i>
                <span>Staff Management</span>
            </a>

            {{-- Attendance Management --}}
            <a href="{{ route('attendance.index') }}"
               class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i>
                <span>Attendance</span>
            </a>

            {{-- Holiday Management --}}
            <a href="{{ route('holidays.index') }}"
               class="{{ request()->routeIs('holidays.*') ? 'active' : '' }}">
                <i class="bi bi-calendar2-event"></i>
                <span>Holiday Management</span>
            </a>

            {{-- Admin and Finance Navigation --}}
            @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'finance'], true))

                {{-- Leave Management --}}
                <a href="{{ route('leaves.index') }}"
                   class="{{ request()->routeIs('leaves.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check"></i>
                    <span>Leave Management</span>
                </a>

                {{-- Payroll --}}
                <a href="{{ route('payroll.index') }}"
                   class="{{ request()->routeIs('payroll.index') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i>
                    <span>Payroll</span>
                </a>

                {{-- Financial Reports --}}
                <a href="{{ route('payroll.reports') }}"
                   class="{{ request()->routeIs('payroll.reports') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Financial Reports</span>
                </a>

            @endif

        </nav>

        {{-- Sidebar Footer --}}
        <div class="sidebar-footer">
            <div class="support-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <div>
                <strong>Faculty operations</strong>
                <small>Manage your teaching team</small>
            </div>
        </div>

    </aside>

    {{-- Main Application Area --}}
    <div class="main-column">

        {{-- Top Navigation --}}
        <header class="topbar">

            <button class="icon-button sidebar-toggle"
                    type="button"
                    aria-label="Toggle navigation"
                    aria-controls="sidebar"
                    aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>

            <div class="topbar-context">
                @yield('topbar', 'Administration')
            </div>

            <div class="topbar-right">

                <span class="topbar-date d-none d-sm-inline">
                    {{ now()->format('l, M j, Y') }}
                </span>

                @auth
                    <span class="admin-avatar"
                          aria-label="{{ auth()->user()->name }}">
                        {{ \Illuminate\Support\Str::upper(
                            \Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)
                        ) }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="logout-button">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Sign out</span>
                        </button>
                    </form>
                @endauth

            </div>
        </header>

        {{-- Page Content --}}
        <main class="page-content @yield('page-class')">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show app-alert"
                     role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show app-alert"
                     role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger app-alert" role="alert">
                    <strong>Please correct the following errors:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>

        {{-- Footer --}}
        <footer class="app-footer">
            FacultyDesk <span>·</span> Instructor administration
        </footer>

    </div>
</div>

{{-- JavaScript --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('js/ims.js') }}"></script>

@stack('scripts')

</body>
</html>
