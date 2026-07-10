<section>
    <header class="rounded-[1.75rem] border border-violet-100 bg-violet-50/70 p-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="laurin-kicker">Account</p>
                <h2 class="mt-3 font-display text-2xl font-bold text-slate-950">
                    {{ __('Profile Information') }}
                </h2>

                <p class="mt-2 text-sm font-semibold leading-6 text-slate-600">
                    {{ __("Update your account's profile information and email address.") }}
                </p>
            </div>
            <span class="laurin-chip laurin-chip--violet w-fit">{{ __('Identity') }}</span>
        </div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="laurin-tile rounded-3xl p-4">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <p class="mt-2 text-sm font-semibold text-slate-500">{{ __('This is shown across dashboards, rooms, and interview sessions.') }}</p>
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="laurin-tile rounded-3xl p-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <p class="mt-2 text-sm font-semibold text-slate-500">{{ __('Use an address you can access for verification and password recovery.') }}</p>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-2 text-sm font-semibold text-slate-700">
                        {{ __('Your email address is unverified.') }}

                        <button type="submit" form="send-verification" class="text-sm font-black text-violet-700 underline decoration-violet-300 underline-offset-4 transition hover:text-violet-900">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="laurin-callout laurin-callout--success mt-2 text-sm font-bold">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
            <x-primary-button class="w-full sm:w-auto">{{ __('Save profile') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="laurin-callout laurin-callout--success text-sm font-bold"
                    role="status"
                    aria-live="polite"
                >{{ __('Profile saved successfully.') }}</p>
            @endif
        </div>
    </form>
</section>
