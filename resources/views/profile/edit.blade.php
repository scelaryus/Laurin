<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="laurin-kicker">Account settings</p>
            <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Profile</h1>
            <p class="mt-2 max-w-2xl text-slate-600">Manage your account details, password, and access controls.</p>
        </div>
    </x-slot>

    @php
        $user = Auth::user();
        $joinedLabel = optional($user->created_at)->format('M Y') ?? 'Recently';
    @endphp

    <div class="laurin-page">
        <div class="grid gap-6 lg:grid-cols-[0.4fr_1fr]">
            <aside class="space-y-6">
                <section class="laurin-live-stage p-6">
                    <div class="laurin-live-surface">
                        <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-white/12 text-2xl font-black text-white shadow-lg shadow-slate-950/20">
                            {{ Str::of($user->name)->substr(0, 1)->upper() }}
                        </div>
                        <h2 class="mt-5 font-display text-3xl font-bold text-white">{{ $user->name }}</h2>
                        <p class="mt-1 font-semibold text-slate-300">{{ $user->email }}</p>

                        <div class="mt-6 grid gap-3">
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.2em] text-violet-200">Member since</p>
                                <p class="mt-2 font-display text-2xl font-bold">{{ $joinedLabel }}</p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-200">Account status</p>
                                <p class="mt-2 font-display text-2xl font-bold">Ready</p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.2em] text-cyan-200">Workspace</p>
                                <p class="mt-2 font-display text-2xl font-bold">Laurin</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="laurin-card rounded-[2rem] p-6">
                    <p class="laurin-kicker">Settings flow</p>
                    <div class="mt-5 space-y-3">
                        <div class="flex items-center gap-3 laurin-tile rounded-3xl p-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-violet-100 text-sm font-black text-violet-700">1</span>
                            <span class="font-bold text-slate-800">Profile identity</span>
                        </div>
                        <div class="flex items-center gap-3 laurin-tile rounded-3xl p-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-emerald-100 text-sm font-black text-emerald-700">2</span>
                            <span class="font-bold text-slate-800">Password security</span>
                        </div>
                        <div class="laurin-callout laurin-callout--danger flex items-center gap-3 !p-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-red-50 text-sm font-black text-red-700 shadow-lg shadow-red-500/10">3</span>
                            <span class="font-bold">Account removal</span>
                        </div>
                    </div>
                </section>
            </aside>

            <div class="space-y-6">
                <section class="laurin-card rounded-[2rem] p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </section>

                <section class="laurin-card rounded-[2rem] p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </section>

                <section class="laurin-card rounded-[2rem] border-red-100 p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
