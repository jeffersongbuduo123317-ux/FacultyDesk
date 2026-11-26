<div class="form-grid">

    {{-- Full Name --}}
    <div class="form-field">
        <label for="name">
            Full name <span class="required-mark">*</span>
        </label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $instructor->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="e.g. Dr. Maya Patel"
            required
            maxlength="255"
            autocomplete="name"
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Email Address --}}
    <div class="form-field">
        <label for="email">
            Email address <span class="required-mark">*</span>
        </label>
        <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email', $instructor->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="name@institution.edu"
            required
            maxlength="255"
            autocomplete="email"
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Phone Number --}}
    <div class="form-field">
        <label for="phone">Phone number</label>
        <input
            id="phone"
            name="phone"
            type="tel"
            value="{{ old('phone', $instructor->phone ?? '') }}"
            class="form-control @error('phone') is-invalid @enderror"
            placeholder="+1 (555) 000-0000"
            maxlength="25"
            autocomplete="tel"
        >
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Department --}}
    <div class="form-field">
        <label for="department">
            Department <span class="required-mark">*</span>
        </label>
        <input
            id="department"
            name="department"
            type="text"
            value="{{ old('department', $instructor->department ?? '') }}"
            class="form-control @error('department') is-invalid @enderror"
            placeholder="e.g. Computer Science"
            required
            maxlength="255"
        >
        @error('department')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Designation --}}
    <div class="form-field">
        <label for="designation">
            Designation <span class="required-mark">*</span>
        </label>
        <input
            id="designation"
            name="designation"
            type="text"
            value="{{ old('designation', $instructor->designation ?? '') }}"
            class="form-control @error('designation') is-invalid @enderror"
            placeholder="e.g. Associate Professor"
            required
            maxlength="255"
        >
        @error('designation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Educational Qualification --}}
    <div class="form-field">
        <label for="qualification">Educational qualification</label>
        <input
            id="qualification"
            name="qualification"
            type="text"
            value="{{ old('qualification', $instructor->qualification ?? '') }}"
            class="form-control @error('qualification') is-invalid @enderror"
            placeholder="e.g. Ph.D. in Computer Science"
            maxlength="255"
        >
        @error('qualification')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Joining Date --}}
    <div class="form-field">
        <label for="joining_date">
            Joining date <span class="required-mark">*</span>
        </label>
        <input
            id="joining_date"
            name="joining_date"
            type="date"
            value="{{ old('joining_date', isset($instructor) && $instructor->joining_date ? $instructor->joining_date->format('Y-m-d') : '') }}"
            class="form-control @error('joining_date') is-invalid @enderror"
            required
        >
        @error('joining_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Employment Status --}}
    <div class="form-field">
        <label for="status">
            Employment status <span class="required-mark">*</span>
        </label>
        <select
            id="status"
            name="status"
            class="form-select @error('status') is-invalid @enderror"
            required
        >
            <option
                value="active"
                @selected(old('status', $instructor->status ?? 'active') === 'active')
            >
                Active
            </option>
            <option
                value="inactive"
                @selected(old('status', $instructor->status ?? 'active') === 'inactive')
            >
                Inactive
            </option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Instructor Photo Upload --}}
    <div class="form-field">
        <label for="photo">Instructor photo</label>

        @if(isset($instructor) && $instructor->photo_path)
            <div style="margin-bottom: 12px;">
                <img
                    src="{{ asset('storage/' . $instructor->photo_path) }}"
                    alt="Photo of {{ $instructor->name }}"
                    style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #e5e7eb;"
                >
            </div>
            <p class="text-muted">
                Choose a new photo only if you want to replace the current one.
            </p>
        @endif

        <input
            id="photo"
            name="photo"
            type="file"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('photo') is-invalid @enderror"
        >

        <small class="text-muted">
            Accepted formats: JPG, JPEG, PNG, or WEBP. Maximum size: 2 MB.
        </small>

        @error('photo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

{{-- Form Actions --}}
<div class="form-actions">
    <a
        href="{{ isset($instructor) ? route('instructors.show', $instructor) : route('instructors.index') }}"
        class="btn btn-light-outline"
    >
        Cancel
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2 me-2"></i>
        {{ isset($instructor) ? 'Save changes' : 'Create instructor' }}
    </button>
</div>
