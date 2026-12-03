<x-layouts::auth :title="__('Email verification')">
    <x-auth-header :title="__('Email verification')" :description="__('Please verify your email address by clicking on the link we just emailed to you.')" />

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status :status="__('A new verification link has been sent to the email address you provided during registration.')" />
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <x-lamma.button type="submit" class="w-full">{{ __('Resend verification email') }}</x-lamma.button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="self-center">
        @csrf
        <x-lamma.button type="submit" variant="link" data-test="logout-button">{{ __('Log out') }}</x-lamma.button>
    </form>
</x-layouts::auth>
