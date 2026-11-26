<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create account · FacultyDesk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/ims.css') }}" rel="stylesheet">
</head>
<body class="login-page">
<main class="login-shell">
    <section class="login-aside" aria-label="FacultyDesk">
        <a class="brand login-brand" href="{{ route('register') }}">
            <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
            <span class="brand-name">Faculty<span>Desk</span><small>ADMINISTRATION</small></span>
        </a>
        <div class="login-aside-content">
            <span class="login-kicker"><i class="bi bi-stars"></i> YOUR FACULTY, IN FOCUS</span>
            <h1>Great teams<br>start with <span>great people.</span></h1>
            <p>One thoughtful space to support the people who make learning happen.</p>
        </div>
        <div class="login-aside-footer"><i class="bi bi-shield-check"></i> A secure space for your faculty team</div>
    </section>

    <section class="login-main">
        <div class="login-card register-card">
            <div class="login-mobile-brand">
                <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
                <span class="brand-name">Faculty<span>Desk</span></span>
            </div>
            <div class="login-eyebrow">JOIN FACULTYDESK</div>
            <h2>Create your account</h2>
            <p class="login-subtitle">Set up your account to manage your instructor workspace.</p>

            @if ($errors->any())
                <div class="alert alert-danger login-alert" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>Please check the highlighted fields and try again.
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="login-form">
                @csrf
                <div class="login-field">
                    <label for="name">Full name</label>
                    <div class="login-input-wrap @error('name') has-error @enderror">
                        <i class="bi bi-person"></i>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Your full name" autocomplete="name" maxlength="255" required autofocus>
                    </div>
                    @error('name')<span class="login-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="login-field">
                    <label for="email">Email address</label>
                    <div class="login-input-wrap @error('email') has-error @enderror">
                        <i class="bi bi-envelope"></i>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@institution.edu" autocomplete="username" maxlength="255" required>
                    </div>
                    @error('email')<span class="login-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="login-field">
                    <label for="password">Password <span class="password-hint">At least 12 characters</span></label>
                    <div class="login-input-wrap @error('password') has-error @enderror">
                        <i class="bi bi-lock"></i>
                        <input id="password" name="password" type="password" placeholder="Create a strong password" autocomplete="new-password" minlength="12" required>
                    </div>
                    @error('password')<span class="login-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="login-field">
                    <label for="password_confirmation">Confirm password</label>
                    <div class="login-input-wrap @error('password') has-error @enderror">
                        <i class="bi bi-shield-lock"></i>
                        <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Enter your password again" autocomplete="new-password" minlength="12" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary login-submit">Create account <i class="bi bi-arrow-right ms-2"></i></button>
            </form>

            <p class="register-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
            <div class="login-security"><i class="bi bi-shield-lock"></i><span>Your account is protected and encrypted.</span></div>
        </div>
        <footer class="login-footer">FacultyDesk <span>·</span> Instructor administration</footer>
    </section>
</main>
</body>
</html>
