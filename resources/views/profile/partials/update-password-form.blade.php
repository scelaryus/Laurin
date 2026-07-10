<section>
    <header class="rounded-[1.75rem] border border-emerald-100 bg-emerald-50/70 p-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="laurin-kicker">Security</p>
                <h2 class="mt-3 font-display text-2xl font-bold text-slate-950">
                    {{ __('Update Password') }}
                </h2>

                <p class="mt-2 text-sm font-semibold leading-6 text-slate-600">
                    {{ __('Ensure your account is using a long, random password to stay secure.') }}
                </p>
            </div>
            <span class="laurin-chip laurin-chip--emerald w-fit">{{ __('Protected') }}</span>
        </div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div class="laurin-tile rounded-3xl p-4">
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="laurin-tile rounded-3xl p-4">
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="laurin-tile rounded-3xl p-4">
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="laurin-callout laurin-callout--accent">
            <p class="text-sm font-black">{{ __('Password checklist') }}</p>
            <div class="mt-3 grid gap-2 sm:grid-cols-3">
                <p class="rounded-2xl border border-white/70 bg-white/65 p-3 text-sm font-semibold leading-6">{{ __('Use at least 8 characters.') }}</p>
                <p class="rounded-2xl border border-white/70 bg-white/65 p-3 text-sm font-semibold leading-6">{{ __('Avoid reused passwords.') }}</p>
                <p class="rounded-2xl border border-white/70 bg-white/65 p-3 text-sm font-semibold leading-6">{{ __('Confirm before saving.') }}</p>
            </div>
        </div>

        <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
            <x-primary-button class="w-full sm:w-auto">{{ __('Update password') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="laurin-callout laurin-callout--success text-sm font-bold"
                    role="status"
                    aria-live="polite"
                >{{ __('Password updated successfully.') }}</p>
            @endif
        </div>
    </form>
</section>
