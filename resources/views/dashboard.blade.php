@extends('layouts.app')

@section('title', 'Dashboard')
@section('topbar', 'Overview')
@section('page-class', 'dashboard-page')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">FACULTYDESK OVERVIEW</div>
        <h1>Dashboard</h1>
        <p class="page-subtitle">
            Your institutional overview for {{ today()->format('l, F j, Y') }}.
        </p>
    </div>
    <div class="heading-actions">
        <a href="{{ route('instructors.index') }}" class="btn btn-light-outline">
            <i class="bi bi-people me-2"></i>Employees
        </a>
        <a href="{{ route('instructors.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Add instructor
        </a>
    </div>
</div>

{{-- EMPLOYEE OVERVIEW --}}
<div class="eyebrow mb-3">EMPLOYEE OVERVIEW</div>

<section class="stats-grid" aria-label="Employee statistics">
    <article class="stat-card">
        <div class="stat-top">
            <span>Total employees</span>
            <span class="stat-icon icon-blue"><i class="bi bi-people"></i></span>
        </div>
        <div class="stat-value">{{ number_format($totalEmployees) }}</div>
        <div class="stat-caption">Instructors and administrative staff</div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Instructors</span>
            <span class="stat-icon icon-purple"><i class="bi bi-person-video3"></i></span>
        </div>
        <div class="stat-value">{{ number_format($totalInstructors) }}</div>
        <div class="stat-caption">{{ number_format($activeInstructors) }} active</div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Administrative staff</span>
            <span class="stat-icon icon-green"><i class="bi bi-person-workspace"></i></span>
        </div>
        <div class="stat-value">{{ number_format($totalStaff) }}</div>
        <div class="stat-caption">{{ number_format($activeStaff) }} active</div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Departments</span>
            <span class="stat-icon icon-amber"><i class="bi bi-diagram-3"></i></span>
        </div>
        <div class="stat-value">{{ number_format($departmentStats->count()) }}</div>
        <div class="stat-caption">With instructor records</div>
    </article>
</section>

{{-- ATTENDANCE OVERVIEW --}}
<div class="eyebrow mt-4 mb-3">TODAY'S ATTENDANCE</div>

<section class="stats-grid" aria-label="Today's attendance statistics">
    <article class="stat-card">
        <div class="stat-top">
            <span>Present</span>
            <span class="stat-icon icon-green"><i class="bi bi-person-check"></i></span>
        </div>
        <div class="stat-value">{{ number_format($todayPresent) }}</div>
        <div class="stat-caption">Marked present today</div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Absent</span>
            <span class="stat-icon icon-amber"><i class="bi bi-person-x"></i></span>
        </div>
        <div class="stat-value">{{ number_format($todayAbsent) }}</div>
        <div class="stat-caption">Marked absent today</div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Late</span>
            <span class="stat-icon icon-purple"><i class="bi bi-clock-history"></i></span>
        </div>
        <div class="stat-value">{{ number_format($todayLate) }}</div>
        <div class="stat-caption">Late arrivals</div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Half-day</span>
            <span class="stat-icon icon-blue"><i class="bi bi-hourglass-split"></i></span>
        </div>
        <div class="stat-value">{{ number_format($todayHalfDay) }}</div>
        <div class="stat-caption">Half-day attendance</div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>On leave</span>
            <span class="stat-icon icon-amber"><i class="bi bi-calendar2-check"></i></span>
        </div>
        <div class="stat-value">{{ number_format($todayOnLeave) }}</div>
        <div class="stat-caption">Marked on leave</div>
    </article>
</section>

{{-- LEAVE AND HOLIDAY OVERVIEW --}}
<div class="eyebrow mt-4 mb-3">LEAVE AND HOLIDAY MANAGEMENT</div>

<section class="dashboard-grid">
    <article class="panel">
        <div class="panel-heading">
            <div>
                <h2>Leave applications</h2>
                <p>Current leave application summary</p>
            </div>
            <a href="{{ route('leaves.index') }}" class="text-link">
                View all <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="stats-grid">
            <article class="stat-card">
                <div class="stat-top">
                    <span>Pending</span>
                    <span class="stat-icon icon-amber"><i class="bi bi-hourglass"></i></span>
                </div>
                <div class="stat-value">{{ number_format($pendingLeaves) }}</div>
                <div class="stat-caption">Awaiting a decision</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Approved</span>
                    <span class="stat-icon icon-green"><i class="bi bi-check-circle"></i></span>
                </div>
                <div class="stat-value">{{ number_format($approvedLeaves) }}</div>
                <div class="stat-caption">Approved applications</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Rejected</span>
                    <span class="stat-icon icon-blue"><i class="bi bi-x-circle"></i></span>
                </div>
                <div class="stat-value">{{ number_format($rejectedLeaves) }}</div>
                <div class="stat-caption">Rejected applications</div>
            </article>
        </div>
    </article>

    <article class="panel">
        <div class="panel-heading">
            <div>
                <h2>Upcoming holidays</h2>
                <p>{{ number_format($totalHolidays) }} holidays recorded in total</p>
            </div>
            <a href="{{ route('holidays.index') }}" class="text-link">
                Manage <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @forelse ($upcomingHolidays as $holiday)
            <div class="quick-action">
                <span class="quick-icon icon-purple">
                    <i class="bi bi-calendar-event"></i>
                </span>
                <span>
                    <strong>{{ $holiday->holiday_name }}</strong>
                    <small>
                        {{ $holiday->holiday_date->format('D, M j, Y') }}
                    </small>
                </span>
            </div>
        @empty
            <div class="empty-state">
                <span class="empty-icon"><i class="bi bi-calendar2"></i></span>
                <strong>No upcoming holidays</strong>
                <span>Add a holiday to display it here.</span>
                <a href="{{ route('holidays.create') }}" class="btn btn-primary btn-sm mt-3">
                    Add holiday
                </a>
            </div>
        @endforelse
    </article>
</section>

{{-- DEPARTMENT CHART AND QUICK ACTIONS --}}
<div class="eyebrow mt-4 mb-3">MANAGEMENT OVERVIEW</div>

<section class="dashboard-grid">
    <article class="panel chart-panel">
        <div class="panel-heading">
            <div>
                <h2>Department overview</h2>
                <p>Instructor distribution by department</p>
            </div>
            <span class="panel-menu-icon">
                <i class="bi bi-bar-chart-line"></i>
            </span>
        </div>

        @if ($departmentStats->isNotEmpty())
            <div class="chart-wrap">
                <canvas id="departmentChart"
                        aria-label="Instructor count by department"></canvas>
            </div>
        @else
            <div class="chart-empty">
                <span class="empty-icon"><i class="bi bi-bar-chart"></i></span>
                <strong>No department data yet</strong>
                <span>Add instructors to see the breakdown.</span>
            </div>
        @endif
    </article>

    <article class="panel quick-panel">
        <div class="panel-heading">
            <div>
                <h2>Quick actions</h2>
                <p>Common management tasks</p>
            </div>
        </div>

        <a href="{{ route('instructors.create') }}" class="quick-action">
            <span class="quick-icon icon-blue"><i class="bi bi-person-plus"></i></span>
            <span>
                <strong>Add an instructor</strong>
                <small>Create a new faculty profile</small>
            </span>
            <i class="bi bi-arrow-up-right"></i>
        </a>

        <a href="{{ route('staff.create') }}" class="quick-action">
            <span class="quick-icon icon-green"><i class="bi bi-person-workspace"></i></span>
            <span>
                <strong>Add staff member</strong>
                <small>Create an administrative staff profile</small>
            </span>
            <i class="bi bi-arrow-up-right"></i>
        </a>

        <a href="{{ route('attendance.index') }}" class="quick-action">
            <span class="quick-icon icon-purple"><i class="bi bi-calendar-check"></i></span>
            <span>
                <strong>Manage attendance</strong>
                <small>View and record employee attendance</small>
            </span>
            <i class="bi bi-arrow-up-right"></i>
        </a>

        <a href="{{ route('leaves.index') }}" class="quick-action">
            <span class="quick-icon icon-amber"><i class="bi bi-calendar2-check"></i></span>
            <span>
                <strong>Manage leave applications</strong>
                <small>Review employee leave requests</small>
            </span>
            <i class="bi bi-arrow-up-right"></i>
        </a>

        <a href="{{ route('holidays.index') }}" class="quick-action">
            <span class="quick-icon icon-blue"><i class="bi bi-calendar-event"></i></span>
            <span>
                <strong>Manage holidays</strong>
                <small>View and maintain the holiday calendar</small>
            </span>
            <i class="bi bi-arrow-up-right"></i>
        </a>
    </article>
</section>

{{-- RECENT INSTRUCTORS --}}
<section class="panel recent-panel">
    <div class="panel-heading">
        <div>
            <h2>Recently added instructors</h2>
            <p>Your latest instructor records</p>
        </div>
        <a href="{{ route('instructors.index') }}" class="text-link">
            View all <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    @if ($recentInstructors->isNotEmpty())
        <div class="table-responsive">
            <table class="table app-table recent-table mb-0">
                <thead>
                    <tr>
                        <th>INSTRUCTOR</th>
                        <th>DEPARTMENT</th>
                        <th>DESIGNATION</th>
                        <th>JOINED</th>
                        <th>STATUS</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentInstructors as $instructor)
                        <tr>
                            <td>
                                <div class="person-cell">
                                    <span class="person-avatar">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($instructor->name, 0, 1)) }}
                                    </span>
                                    <span>
                                        <strong>{{ $instructor->name }}</strong>
                                        <small>{{ $instructor->email }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>{{ $instructor->department }}</td>
                            <td>{{ $instructor->designation }}</td>
                            <td>
                                {{ $instructor->joining_date?->format('M j, Y') ?? '—' }}
                            </td>
                            <td>
                                <span class="status-badge status-{{ $instructor->status }}">
                                    {{ ucfirst($instructor->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="table-action"
                                   href="{{ route('instructors.show', $instructor) }}"
                                   aria-label="View {{ $instructor->name }}">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <span class="empty-icon"><i class="bi bi-person-plus"></i></span>
            <strong>Your instructor list starts here</strong>
            <span>Add the first instructor to populate your dashboard.</span>
            <a href="{{ route('instructors.create') }}" class="btn btn-primary btn-sm mt-3">
                Add instructor
            </a>
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

@if ($departmentStats->isNotEmpty())
<script>
    const departmentCanvas = document.getElementById('departmentChart');

    if (departmentCanvas) {
        new Chart(departmentCanvas, {
            type: 'bar',
            data: {
                labels: @json($departmentStats->pluck('department')),
                datasets: [{
                    label: 'Instructors',
                    data: @json($departmentStats->pluck('total')),
                    backgroundColor: '#637cf6',
                    hoverBackgroundColor: '#455fe0',
                    borderRadius: 6,
                    maxBarThickness: 36
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#727c91'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#727c91'
                        },
                        grid: {
                            color: '#eef0f5'
                        }
                    }
                }
            }
        });
    }
</script>
@endif
@endpush
