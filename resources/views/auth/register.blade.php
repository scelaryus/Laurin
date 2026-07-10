<x-guest-layout>
    <div class="mb-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="laurin-kicker">Create account</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950">Join Laurin</h1>
                <p class="mt-2 text-sm font-semibold leading-6 text-slate-500">Build your interview practice workspace in a minute.</p>
            </div>
            <span class="laurin-chip laurin-chip--violet w-fit">New workspace</span>
        </div>
    </div>

    <div class="mb-6 rounded-[1.75rem] border border-slate-800 bg-slate-950 p-5 text-white">
        <p class="text-xs font-black uppercase tracking-[0.2em] text-cyan-200">Account preview</p>
        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            <div class="laurin-glass-tile p-4">
                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Practice rooms</p>
                <p class="mt-2 font-display text-3xl font-bold">Live</p>
            </div>
            <div class="laurin-glass-tile p-4">
                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Question bank</p>
                <p class="mt-2 font-display text-3xl font-bold">Ready</p>
            </div>
            <div class="laurin-glass-tile p-4">
                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Analytics</p>
                <p class="mt-2 font-display text-3xl font-bold">On</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div class="laurin-tile rounded-3xl p-4">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="mt-2 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <p class="mt-2 text-sm font-semibold text-slate-500">This appears in rooms, dashboards, and shared interview sessions.</p>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="laurin-tile rounded-3xl p-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-2 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <p class="mt-2 text-sm font-semibold text-slate-500">Use an address you can access for sign-in and recovery.</p>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="laurin-tile rounded-3xl p-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-2 block w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="laurin-tile rounded-3xl p-4">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="mt-2 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="laurin-callout laurin-callout--accent">
            <p class="text-sm font-black">What you get next</p>
            <div class="mt-3 grid gap-2 sm:grid-cols-3">
                <p class="rounded-2xl border border-white/70 bg-white/65 p-3 text-sm font-semibold leading-6">Seeded practice rooms ready to explore.</p>
                <p class="rounded-2xl border border-white/70 bg-white/65 p-3 text-sm font-semibold leading-6">Question tracks for focused drills.</p>
                <p class="rounded-2xl border border-white/70 bg-white/65 p-3 text-sm font-semibold leading-6">Performance dashboards from day one.</p>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
            <a class="inline-flex min-h-11 items-center justify-center rounded-2xl px-4 py-2 text-sm font-bold text-slate-500 transition hover:bg-slate-100 hover:text-violet-700" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="w-full sm:w-auto">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
