<x-guest-layout>
    <div class="mb-8">
        <p class="laurin-kicker">Secure check</p>
        <h1 class="mt-3 font-display text-3xl font-bold text-slate-950">Confirm your password</h1>
        <p class="mt-2 text-sm font-semibold leading-6 text-slate-500">
            {{ __('This area needs one more password confirmation before continuing.') }}
        </p>
    </div>

    <div class="mb-6 rounded-[1.75rem] border border-slate-800 bg-slate-950 p-5 text-white">
        <p class="text-xs font-black uppercase tracking-[0.2em] text-violet-200">Sensitive area</p>
        <h2 class="mt-3 font-display text-2xl font-bold">One quick security check</h2>
        <p class="mt-2 text-sm font-semibold leading-6 text-slate-300">This protects account changes when your browser session is still active.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div class="laurin-tile rounded-3xl p-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-2 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="laurin-callout laurin-callout--info">
            <p class="text-sm font-black">Protected action</p>
            <p class="mt-1 text-sm font-semibold leading-6">Confirming your password keeps sensitive account actions private on shared devices.</p>
        </div>

        <div class="flex justify-end pt-2">
            <x-primary-button class="w-full sm:w-auto">
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
