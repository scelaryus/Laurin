<x-guest-layout>
    <div class="mb-8">
        <div class="laurin-kicker">Welcome back</div>
        <h1 class="mt-4 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Sign in to your interview cockpit</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">
            Use the demo accounts seeded locally, or continue with your own account.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-2" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="john@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="mt-2"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="password123" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="remember_me" class="laurin-tile inline-flex min-h-11 cursor-pointer items-center gap-3 rounded-2xl px-3 py-2">
                <input id="remember_me" type="checkbox" class="sr-only" name="remember">
                <span class="laurin-switch scale-75" aria-hidden="true"></span>
                <span class="text-sm font-bold text-slate-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex flex-col-reverse gap-4 pt-1 sm:flex-row sm:items-center sm:justify-between">
            @if (Route::has('password.request'))
                <a class="inline-flex min-h-11 items-center rounded-2xl px-1 text-sm font-bold text-slate-500 transition hover:text-violet-700" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="w-full sm:w-auto">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <div class="laurin-callout laurin-callout--accent mt-8 grid gap-3 text-sm sm:grid-cols-2">
        <div>
            <p class="font-black">Interviewer demo</p>
            <p>john@example.com</p>
        </div>
        <div>
            <p class="font-black">Candidate demo</p>
            <p>sarah@example.com</p>
        </div>
        <p class="sm:col-span-2"><span class="font-black">Password:</span> password123</p>
    </div>
</x-guest-layout>
