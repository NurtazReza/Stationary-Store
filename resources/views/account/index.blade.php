@extends('layouts.app')

@section('title', 'My account')

@section('content')

<section class="content-page">

    <span class="eyebrow" style="font-size: 11px;">YOUR SPACE</span>

    <h1>Hello, {{ auth()->user()->name }}.</h1>

    <p class="muted" style="font-size: 17px;">Here are your recent orders.</p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="font-size: 13px;">Order</th>
                    <th style="font-size: 13px;">Date</th>
                    <th style="font-size: 13px;">Total</th>
                    <th style="font-size: 13px;">Status</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>৳{{ number_format($order->total, 2) }}</td>
                        <td>
                            <span class="status">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order) }}">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="font-size: 14px;">
                            No orders yet.
                            <a href="{{ route('shop') }}">Start exploring.</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links() }}

    {{-- Change Password Section --}}

    <div class="change-password-section" style="margin-top: 70px; max-width: 520px;">

        <span class="eyebrow" style="font-size: 11px;">ACCOUNT SECURITY</span>

        <h2 style="margin-top: 8px;">Change Password</h2>

        <p class="muted" style="font-size: 17px;">
            Keep your account secure by updating your password.
        </p>

        @if(session('success'))
            <p style="color: #27834a; margin: 15px 0;">
                {{ session('success') }}
            </p>
        @endif

        @if($errors->any())
            <div style="color: #c0392b; margin: 15px 0;">
                @foreach($errors->all() as $error)
                    <p style="margin: 5px 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('account.password.update') }}">
            @csrf
            @method('PUT')

            <label style="display: block; margin-bottom: 18px;">
                Current Password

                <div class="password-input-wrap" style="position: relative; margin-top: 7px;">
                    <input
                        type="password"
                        name="current_password"
                        id="account-current-password"
                        required
                        autocomplete="current-password"
                        style="width: 100%; padding-right: 48px;"
                    >

                    <button type="button" class="password-toggle" aria-label="Show password"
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

            <label style="display: block; margin-bottom: 18px;">
                New Password

                <div class="password-input-wrap" style="position: relative; margin-top: 7px;">
                    <input
                        type="password"
                        name="password"
                        id="account-new-password"
                        required
                        autocomplete="new-password"
                        style="width: 100%; padding-right: 48px;"
                    >

                    <button type="button" class="password-toggle" aria-label="Show password"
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

            <label style="display: block; margin-bottom: 22px;">
                Confirm New Password

                <div class="password-input-wrap" style="position: relative; margin-top: 7px;">
                    <input
                        type="password"
                        name="password_confirmation"
                        id="account-confirm-password"
                        required
                        autocomplete="new-password"
                        style="width: 100%; padding-right: 48px;"
                    >

                    <button type="button" class="password-toggle" aria-label="Show password"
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

            <button type="submit" class="btn btn-dark" style="font-size: 15px;">
                Update Password
            </button>

        </form>
    </div>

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