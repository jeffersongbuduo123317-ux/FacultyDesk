@extends('layouts.app')

@section('title', 'Holiday Management')
@section('topbar', 'Holiday Management')

@section('content')

<div class="page-heading">
    <div>
        <div class="eyebrow">FACULTY OPERATIONS</div>
        <h1>Holiday Management</h1>
        <p>Manage official holidays and institutional non-working days.</p>
    </div>

    <div class="heading-actions">
        <a href="{{ route('holidays.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Add Holiday
        </a>
    </div>
</div>

{{-- Statistics --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-top">
            <span>Total Holidays</span>
            <span class="stat-icon icon-blue">
                <i class="bi bi-calendar-event"></i>
            </span>
        </div>
        <div class="stat-value">{{ $totalHolidays }}</div>
        <div class="stat-caption">All registered holidays</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span>Upcoming Holidays</span>
            <span class="stat-icon icon-green">
                <i class="bi bi-calendar-check"></i>
            </span>
        </div>
        <div class="stat-value">{{ $upcomingHolidays }}</div>
        <div class="stat-caption">Today and future dates</div>
    </div>

</div>

{{-- Holiday Directory --}}
<div class="panel recent-panel mt-4">

    <div class="panel-heading">
        <div>
            <h2>Holiday Directory</h2>
            <p>View and manage your institution's holiday calendar.</p>
        </div>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('holidays.index') }}"
          class="row g-2 mb-4">

        <div class="col-md-8">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search holiday name..."
                value="{{ request('search') }}">
        </div>

        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search me-1"></i> Search
            </button>

            <a href="{{ route('holidays.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>
        </div>

    </form>

    {{-- Holiday Table --}}
    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Holiday Name</th>
                    <th>Holiday Date</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($holidays as $holiday)

                    <tr>
                        <td>{{ $holidays->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>{{ $holiday->holiday_name }}</strong>
                        </td>

                        <td>
                            {{ $holiday->holiday_date->format('d M Y') }}
                        </td>

                        <td>
                            {{ $holiday->description ?: '—' }}
                        </td>

                        <td>
                            @if($holiday->holiday_date->isPast() &&
                                !$holiday->holiday_date->isToday())

                                <span class="badge bg-secondary">
                                    Passed
                                </span>

                            @elseif($holiday->holiday_date->isToday())

                                <span class="badge bg-success">
                                    Today
                                </span>

                            @else

                                <span class="badge bg-primary">
                                    Upcoming
                                </span>

                            @endif
                        </td>

                        <td class="text-end">

                            <a href="{{ route('holidays.edit', $holiday) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Edit holiday">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form
                                action="{{ route('holidays.destroy', $holiday) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this holiday?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Delete holiday">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-5">

                            <i class="bi bi-calendar-x fs-1 text-secondary"></i>

                            <h5 class="mt-3">No holiday records found</h5>

                            <p class="text-muted">
                                Add your institution's first holiday.
                            </p>

                            <a href="{{ route('holidays.create') }}"
                               class="btn btn-primary">
                                Add First Holiday
                            </a>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $holidays->links() }}
    </div>

</div>

@endsection
