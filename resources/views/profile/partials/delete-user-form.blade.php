<section class="space-y-6">
    <header class="rounded-[1.75rem] border border-red-100 bg-red-50/80 p-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="laurin-kicker text-red-700">Danger zone</p>
                <h2 class="mt-3 font-display text-2xl font-bold text-red-950">
                    {{ __('Delete Account') }}
                </h2>

                <p class="mt-2 text-sm font-semibold leading-6 text-red-800">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
                </p>
            </div>
            <span class="laurin-chip laurin-chip--red w-fit">{{ __('Permanent') }}</span>
        </div>
    </header>

    <div class="rounded-[1.75rem] border border-red-100 bg-white/70 p-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm font-semibold leading-6 text-slate-600">{{ __('This action requires password confirmation and cannot be undone.') }}</p>
            <x-danger-button
                x-data=""
                class="w-full sm:w-auto"
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            >{{ __('Delete Account') }}</x-danger-button>
        </div>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 sm:p-8">
            @csrf
            @method('delete')

            <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-red-50 text-red-700 shadow-lg shadow-red-500/10">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                    </svg>
                </div>
                <div>
                    <p class="laurin-kicker">Permanent action</p>
                    <h2 class="mt-3 font-display text-2xl font-bold text-slate-950">
                        {{ __('Are you sure you want to delete your account?') }}
                    </h2>

                    <p class="mt-2 text-sm font-semibold leading-6 text-slate-500">
                        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                    </p>
                </div>
            </div>

            <div class="laurin-callout laurin-callout--danger mt-7">
                <x-input-label for="password" value="{{ __('Confirm with your password') }}" class="text-red-900" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-2 block w-full"
                    placeholder="{{ __('Password') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <x-secondary-button class="w-full sm:w-auto" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="w-full sm:w-auto">
                    {{ __('Delete Account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
