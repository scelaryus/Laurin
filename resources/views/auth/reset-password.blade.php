<x-guest-layout>
    <div class="mb-8">
        <p class="laurin-kicker">New password</p>
        <h1 class="mt-3 font-display text-3xl font-bold text-slate-950">Choose a fresh password</h1>
        <p class="mt-2 text-sm font-semibold text-slate-500">Set a secure password for your Laurin account.</p>
    </div>

    <div class="mb-6 rounded-[1.75rem] border border-emerald-100 bg-emerald-50/80 p-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="laurin-kicker text-emerald-700">Recovery mode</p>
                <h2 class="mt-3 font-display text-2xl font-bold text-emerald-950">Create a stronger account key</h2>
                <p class="mt-2 text-sm font-semibold leading-6 text-emerald-800">After saving, you can return to your interview workspace with the new password.</p>
            </div>
            <span class="laurin-chip laurin-chip--emerald w-fit">Secure</span>
        </div>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="laurin-tile rounded-3xl p-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-2 block w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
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
            <p class="text-sm font-black">Password checklist</p>
            <div class="mt-3 grid gap-2 sm:grid-cols-2">
                <p class="rounded-2xl border border-white/70 bg-white/65 p-3 text-sm font-semibold leading-6">Use at least 8 characters.</p>
                <p class="rounded-2xl border border-white/70 bg-white/65 p-3 text-sm font-semibold leading-6">Avoid passwords you already use elsewhere.</p>
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <x-primary-button class="w-full sm:w-auto">
                {{ __('Reset password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
