@extends('layouts.app')

@section('title', 'Salary Management')
@section('topbar', 'Salary Management')

@section('content')
<div class="breadcrumbs">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('payroll.index') }}">Payroll</a>
    <i class="bi bi-chevron-right"></i>
    <span>Salary Management</span>
</div>

<div class="page-heading">
    <div>
        <div class="eyebrow">COMPENSATION</div>
        <h1>Instructor Salaries</h1>
        <p class="page-subtitle">
            Manage instructor salary rates, currencies, allowances and deductions.
        </p>
    </div>

    <div class="heading-actions">
        <a href="{{ route('payroll.index') }}" class="btn btn-light-outline">
            <i class="bi bi-arrow-left me-2"></i>Payroll
        </a>

       @if (auth()->user()->role === 'admin')
    <a href="{{ route('payroll.salary.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add salary
    </a>
@endif
    </div>
</div>

<section class="panel listing-panel">

    <div class="p-3 border-bottom">
        <strong>Salary records</strong>
        <p class="text-secondary small mb-0">
            Review current and previous salary arrangements.
        </p>
    </div>

    <div class="table-responsive">
        <table class="table app-table mb-0">

            <thead>
                <tr>
                    <th>INSTRUCTOR</th>
                    <th>BASIC SALARY</th>
                    <th>ALLOWANCES</th>
                    <th>DEDUCTIONS</th>
                    <th>CURRENCY</th>
                    <th>EFFECTIVE FROM</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($salaries as $salary)

                    <tr>
                        {{-- Instructor --}}
                        <td>
                            <div class="person-cell">
                                <span class="person-avatar">
                                    {{ \Illuminate\Support\Str::upper(
                                        \Illuminate\Support\Str::substr($salary->instructor->name, 0, 1)
                                    ) }}
                                </span>

                                <span>
                                    <span class="person-name">
                                        {{ $salary->instructor->name }}
                                    </span>

                                    <small>
                                        {{ $salary->instructor->department }}
                                    </small>
                                </span>
                            </div>
                        </td>

                        {{-- Basic Salary --}}
                        <td>
                            {{ $salary->currency }}
                            {{ number_format((float) $salary->basic_salary, 2) }}
                        </td>

                        {{-- Allowances --}}
                        <td>
                            {{ $salary->currency }}
                            {{ number_format((float) $salary->allowances, 2) }}
                        </td>

                        {{-- Deductions --}}
                        <td>
                            {{ $salary->currency }}
                            {{ number_format((float) $salary->deductions, 2) }}
                        </td>

                        {{-- Currency --}}
                        <td>{{ $salary->currency }}</td>

                        {{-- Effective Date --}}
                        <td>
                            {{ $salary->effective_from->format('M j, Y') }}
                        </td>

                        {{-- Status --}}
                        <td>
                            @if ($salary->is_active)
                                <span class="status-badge status-active">
                                    Active
                                </span>
                            @else
                                <span class="status-badge status-inactive">
                                    Inactive
                                </span>
                            @endif
                        </td>

                      {{-- Actions --}}
<td>
    @if ($salary->payrollRecords()->exists())

        <span class="text-secondary small"
              title="This salary has already been used for payroll">
            <i class="bi bi-lock-fill me-1"></i>
            Locked
        </span>

    @elseif (auth()->user()->role === 'admin')

        <a href="{{ route('payroll.salary.edit', $salary->id) }}"
           class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil-square me-1"></i>
            Edit
        </a>

    @else

        <span class="text-secondary small">View only</span>

    @endif
</td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8">
                            <div class="empty-state">

                                <span class="empty-icon">
                                    <i class="bi bi-cash-coin"></i>
                                </span>

                                <strong>No salary records yet</strong>

                                <span>
                                    Add an instructor salary before generating monthly payroll.
                                </span>

                               @if (auth()->user()->role === 'admin')
    <a href="{{ route('payroll.salary.create') }}"
       class="btn btn-primary btn-sm mt-3">
        Add first salary
    </a>
@endif

                            </div>
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    @if ($salaries->hasPages() || $salaries->total() > 0)

        <div class="table-pagination">

            <span>
                Showing
                <strong>
                    {{ $salaries->firstItem() ?? 0 }}–{{ $salaries->lastItem() ?? 0 }}
                </strong>
                of
                <strong>{{ $salaries->total() }}</strong>
                salary records
            </span>

            {{ $salaries->links('pagination::bootstrap-5') }}

        </div>

    @endif

</section>
@endsection
