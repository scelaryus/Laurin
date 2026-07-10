<x-guest-layout>
    <div class="mb-8">
        <p class="laurin-kicker">Password help</p>
        <h1 class="mt-3 font-display text-3xl font-bold text-slate-950">Reset your password</h1>
        <p class="mt-2 text-sm font-semibold leading-6 text-slate-500">
            {{ __('Enter your email and we will send a secure password reset link.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 rounded-[1.75rem] border border-slate-800 bg-slate-950 p-5 text-white">
        <p class="text-xs font-black uppercase tracking-[0.2em] text-cyan-200">Reset flow</p>
        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            <div class="laurin-glass-tile p-4">
                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Step 1</p>
                <p class="mt-2 font-display text-xl font-bold">Email</p>
            </div>
            <div class="laurin-glass-tile p-4">
                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Step 2</p>
                <p class="mt-2 font-display text-xl font-bold">Secure link</p>
            </div>
            <div class="laurin-glass-tile p-4">
                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Step 3</p>
                <p class="mt-2 font-display text-xl font-bold">New key</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div class="laurin-tile rounded-3xl p-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-2 block w-full" type="email" name="email" :value="old('email')" required autofocus />
            <p class="mt-2 text-sm font-semibold text-slate-500">Use the same address you use to sign in to Laurin.</p>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="laurin-callout laurin-callout--info">
            <p class="text-sm font-black">Secure reset</p>
            <p class="mt-1 text-sm font-semibold leading-6">We will only send a link if the email belongs to an account, and the link expires automatically.</p>
        </div>

        <div class="flex justify-end pt-2">
            <x-primary-button class="w-full sm:w-auto">
                {{ __('Email reset link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
