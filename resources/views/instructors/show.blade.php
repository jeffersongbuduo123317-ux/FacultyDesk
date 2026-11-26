 @extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Instructor Profile</h1>
            <p class="text-muted mb-0">View instructor information and employment details.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('instructors.index') }}" class="btn btn-outline-secondary">
                Back to Instructors
            </a>

            <a href="{{ route('instructors.edit', $instructor) }}" class="btn btn-primary">
                Edit Instructor
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Instructor Profile --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-4">

                <div class="col-md-3 text-center">
                    @if ($instructor->photo_path)
                        <img
                            src="{{ asset('storage/' . $instructor->photo_path) }}"
                            alt="{{ $instructor->name }}"
                            class="rounded-circle img-thumbnail"
                            style="width: 170px; height: 170px; object-fit: cover;"
                        >
                    @else
                        <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center mx-auto"
                             style="width: 170px; height: 170px;">
                            <span class="text-muted fs-1">
                                {{ strtoupper(substr($instructor->name, 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </div>

                <div class="col-md-9">
                    <h2 class="h3 mb-2">{{ $instructor->name }}</h2>

                    <p class="text-muted mb-2">
                        {{ $instructor->designation ?? 'Designation not specified' }}
                    </p>

                    <span class="badge {{ $instructor->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($instructor->status ?? 'Unknown') }}
                    </span>

                    <p class="mt-3 mb-1">
                        <strong>Department:</strong>
                        {{ $instructor->department ?? 'Not specified' }}
                    </p>

                    <p class="mb-0">
                        <strong>Qualification:</strong>
                        {{ $instructor->qualification ?? 'Not specified' }}
                    </p>
                </div>

            </div>
        </div>
    </div>

    {{-- Personal and Employment Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h3 class="h5 mb-0">Personal and Employment Information</h3>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <div class="text-muted small">Full Name</div>
                    <strong>{{ $instructor->name }}</strong>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Email Address</div>
                    <strong>{{ $instructor->email }}</strong>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Phone Number</div>
                    <strong>{{ $instructor->phone ?? 'Not provided' }}</strong>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Department</div>
                    <strong>{{ $instructor->department ?? 'Not specified' }}</strong>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Designation</div>
                    <strong>{{ $instructor->designation ?? 'Not specified' }}</strong>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Qualification</div>
                    <strong>{{ $instructor->qualification ?? 'Not specified' }}</strong>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Joining Date</div>
                    <strong>
                        {{ $instructor->joining_date
                            ? \Carbon\Carbon::parse($instructor->joining_date)->format('d M Y')
                            : 'Not specified' }}
                    </strong>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Account Status</div>
                    <strong>{{ ucfirst($instructor->status ?? 'Unknown') }}</strong>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Registration Date</div>
                    <strong>
                        {{ $instructor->created_at?->format('d M Y, h:i A') ?? 'Not available' }}
                    </strong>
                </div>

            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('instructors.edit', $instructor) }}" class="btn btn-primary">
            Edit Instructor
        </a>

        <a href="{{ route('instructors.index') }}" class="btn btn-outline-secondary">
            Back to Instructor List
        </a>
    </div>

</div>
@endsection