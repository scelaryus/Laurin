<x-guest-layout>
    <div class="mb-8">
        <p class="laurin-kicker">Verify email</p>
        <h1 class="mt-3 font-display text-3xl font-bold text-slate-950">Check your inbox</h1>
        <p class="mt-2 text-sm font-semibold leading-6 text-slate-500">
            {{ __('Before getting started, verify your email address with the link we sent you. We can send another if it did not arrive.') }}
        </p>
    </div>

    <div class="mb-6 rounded-[1.75rem] border border-slate-800 bg-slate-950 p-5 text-white">
        <p class="text-xs font-black uppercase tracking-[0.2em] text-cyan-200">Verification status</p>
        <div class="mt-4 grid gap-3 sm:grid-cols-2">
            <div class="laurin-glass-tile p-4">
                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Inbox</p>
                <p class="mt-2 font-display text-2xl font-bold">Check link</p>
            </div>
            <div class="laurin-glass-tile p-4">
                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Access</p>
                <p class="mt-2 font-display text-2xl font-bold">Unlock app</p>
            </div>
        </div>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="laurin-callout laurin-callout--success mb-5 text-sm font-bold" role="status" aria-live="polite">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf
            <x-primary-button class="w-full sm:w-auto">
                {{ __('Resend verification email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="laurin-ghost w-full sm:w-auto">
                {{ __('Log out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
