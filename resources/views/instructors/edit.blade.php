@extends('layouts.app')

@section('title', 'Edit instructor')
@section('topbar', 'Instructors / Edit instructor')

@section('content')
    <div class="breadcrumbs">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <i class="bi bi-chevron-right"></i>

        <a href="{{ route('instructors.index') }}">Instructors</a>
        <i class="bi bi-chevron-right"></i>

        <a href="{{ route('instructors.show', $instructor) }}">
            {{ $instructor->name }}
        </a>
        <i class="bi bi-chevron-right"></i>

        <span>Edit</span>
    </div>

    <div class="page-heading form-page-heading">
        <div>
            <div class="eyebrow">UPDATE RECORD</div>
            <h1>Edit instructor</h1>
            <p class="page-subtitle">
                Update the profile and employment information for
                {{ $instructor->name }}.
            </p>
        </div>
    </div>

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

    @if (session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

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
            action="{{ route('instructors.update', $instructor) }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            @include('instructors._form')

        </form>
    </section>
@endsection
