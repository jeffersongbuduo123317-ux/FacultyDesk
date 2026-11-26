@extends('layouts.app')

@section('title', 'Instructors')
@section('topbar', 'Instructors')

@section('content')
<div class="breadcrumbs">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <span>Instructors</span>
</div>

<div class="page-heading">
    <div>
        <div class="eyebrow">FACULTY DIRECTORY</div>
        <h1>Instructors</h1>
        <p class="page-subtitle">Manage instructor profiles across your departments.</p>
    </div>
    <div class="heading-actions">
        <a href="{{ route('instructors.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Add instructor
        </a>
    </div>
</div>

<section class="panel listing-panel">
    <form method="GET" action="{{ route('instructors.index') }}" class="filter-bar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search by name or email..."
                   aria-label="Search by name or email">
        </div>

        <select name="department" class="form-select filter-select" aria-label="Filter by department">
            <option value="">All departments</option>
            @foreach ($departments as $department)
                <option value="{{ $department }}" @selected(request('department') === $department)>
                    {{ $department }}
                </option>
            @endforeach
        </select>

        <select name="status" class="form-select filter-select" aria-label="Filter by employment status">
            <option value="">Any status</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>

        <button type="submit" class="btn btn-filter">
            <i class="bi bi-funnel me-2"></i>Filter
        </button>

        @if (request()->hasAny(['search', 'department', 'status']))
            <a href="{{ route('instructors.index') }}" class="clear-filters">Clear</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table app-table mb-0">
            <thead>
                <tr>
                    <th>INSTRUCTOR</th>
                    <th>PHONE</th>
                    <th>DEPARTMENT</th>
                    <th>DESIGNATION</th>
                    <th>JOINED</th>
                    <th>STATUS</th>
                    <th class="text-end">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($instructors as $instructor)
                    <tr>
                        <td>
                            <div class="person-cell">
                                <span class="person-avatar">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($instructor->name, 0, 1)) }}
                                </span>
                                <span>
                                    <a href="{{ route('instructors.show', $instructor) }}" class="person-name">
                                        {{ $instructor->name }}
                                    </a>
                                    <small>{{ $instructor->email }}</small>
                                </span>
                            </div>
                        </td>

                        <td>{{ $instructor->phone ?: '—' }}</td>
                        <td>{{ $instructor->department }}</td>
                        <td>{{ $instructor->designation }}</td>
                        <td>{{ $instructor->joining_date->format('M j, Y') }}</td>
                        <td>
                            <span class="status-badge status-{{ $instructor->status }}">
                                {{ ucfirst($instructor->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('instructors.show', $instructor) }}"
                                   class="table-action"
                                   aria-label="View {{ $instructor->name }}"
                                   title="View">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('instructors.edit', $instructor) }}"
                                   class="table-action"
                                   aria-label="Edit {{ $instructor->name }}"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form method="POST"
                                      action="{{ route('instructors.destroy', $instructor) }}"
                                      data-confirm-delete="Delete {{ $instructor->name }}? This action cannot be undone.">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="table-action action-delete"
                                            aria-label="Delete {{ $instructor->name }}"
                                            title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <span class="empty-icon">
                                    <i class="bi bi-search"></i>
                                </span>

                                <strong>
                                    {{ request()->hasAny(['search', 'department', 'status'])
                                        ? 'No instructors match these filters'
                                        : 'No instructors yet' }}
                                </strong>

                                <span>
                                    {{ request()->hasAny(['search', 'department', 'status'])
                                        ? 'Try adjusting your search or clearing the filters.'
                                        : 'Create an instructor profile to start building your directory.' }}
                                </span>

                                @if (request()->hasAny(['search', 'department', 'status']))
                                    <a href="{{ route('instructors.index') }}"
                                       class="btn btn-light-outline btn-sm mt-3">
                                        Clear filters
                                    </a>
                                @else
                                    <a href="{{ route('instructors.create') }}"
                                       class="btn btn-primary btn-sm mt-3">
                                        Add instructor
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($instructors->hasPages() || $instructors->total() > 0)
        <div class="table-pagination">
            <span>
                Showing
                <strong>{{ $instructors->firstItem() ?? 0 }}–{{ $instructors->lastItem() ?? 0 }}</strong>
                of
                <strong>{{ $instructors->total() }}</strong>
                instructors
            </span>

            {{ $instructors->links('pagination::bootstrap-5') }}
        </div>
    @endif
</section>
@endsection
