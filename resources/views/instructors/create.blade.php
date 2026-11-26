@extends('layouts.app')

@section('title', 'Create instructor')
@section('topbar', 'Instructors / Create instructor')

@section('content')

    {{-- Breadcrumbs --}}
    <div class="breadcrumbs">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <i class="bi bi-chevron-right"></i>

        <a href="{{ route('instructors.index') }}">Instructors</a>
        <i class="bi bi-chevron-right"></i>

        <span>Create instructor</span>
    </div>

    {{-- Page Heading --}}
    <div class="page-heading form-page-heading">
        <div>
            <div class="eyebrow">NEW RECORD</div>

            <h1>Create instructor</h1>

            <p class="page-subtitle">
                Add a new instructor to the FacultyDesk management system.
                Enter the instructor's personal and employment information below.
            </p>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger form-alert" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>

            Please review the highlighted fields and try again.

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    {{-- Instructor Form --}}
    <section class="panel form-panel">

        <div class="form-panel-heading">

            <span class="form-section-icon">
                <i class="bi bi-person-vcard"></i>
            </span>

            <div>
                <h2>Instructor information</h2>

                <p>
                    Fields marked with
                    <span class="required-mark">*</span>
                    are required.
                </p>
            </div>

        </div>

        <form
            method="POST"
            action="{{ route('instructors.store') }}"
            enctype="multipart/form-data"
        >

            @csrf
            @include('instructors._form')

        </form>

    </section>

@endsection