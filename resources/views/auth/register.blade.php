@extends('layouts.app')

@section('title', 'Create account')

@section('content')

<section class="auth-wrap">

    <div class="auth-decoration">
        <span class="eyebrow">A FRESH PAGE</span>

        <h1>
            Good things
            <br>
            <em>start here.</em>
        </h1>

        <p>Create an account to keep track of your orders and favourite finds.</p>

        <span class="auth-doodle">✎</span>
    </div>

    <form class="auth-card" method="POST" action="{{ route('register.store') }}">

        @csrf

        <h2>Create account</h2>

        <p class="muted">A little space for all your stationery needs.</p>

        <label>
            Your name
            <input name="name" value="{{ old('name') }}" required>
        </label>

        <label>
            Email address
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>

        <label>
            Phone (optional)
            <input name="phone" value="{{ old('phone') }}">
        </label>

        <label>
            Password

            <div class="password-input-wrap" style="position: relative; margin-top: 7px;">
                <input type="password"
                       name="password"
                       required
                       autocomplete="new-password"
                       style="width: 100%; padding-right: 48px;">

                <button type="button" class="password-toggle"
                        aria-label="Show password"
                        aria-pressed="false"
                        style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 5px; color: inherit;">

                    <svg data-eye-open viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>

                    <svg data-eye-closed viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" style="display: none;">
                        <path d="m3 3 18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                        <path d="M6.6 6.6C3.5 8.4 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"/>
                    </svg>

                </button>
            </div>
        </label>

        <label>
            Confirm password

            <div class="password-input-wrap" style="position: relative; margin-top: 7px;">
                <input type="password"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       style="width: 100%; padding-right: 48px;">

                <button type="button" class="password-toggle"
                        aria-label="Show password"
                        aria-pressed="false"
                        style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 5px; color: inherit;">

                    <svg data-eye-open viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>

                    <svg data-eye-closed viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" style="display: none;">
                        <path d="m3 3 18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                        <path d="M6.6 6.6C3.5 8.4 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"/>
                    </svg>

                </button>
            </div>
        </label>

        <button class="btn btn-dark full">Create my account</button>

        <p class="auth-switch">
            Already have an account?
            <a href="{{ route('login') }}">Sign in</a>
        </p>

    </form>

</section>

<script>
document.querySelectorAll('.password-toggle').forEach(function(button) {
    button.addEventListener('click', function() {
        const wrapper = button.closest('.password-input-wrap');
        const input = wrapper.querySelector('input');
        const eyeOpen = button.querySelector('[data-eye-open]');
        const eyeClosed = button.querySelector('[data-eye-closed]');

        const isPassword = input.type === 'password';

        input.type = isPassword ? 'text' : 'password';
        eyeOpen.style.display = isPassword ? 'none' : 'block';
        eyeClosed.style.display = isPassword ? 'block' : 'none';

        button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
    });
});
</script>

@endsection