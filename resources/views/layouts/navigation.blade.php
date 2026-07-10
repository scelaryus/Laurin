<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-white/70 bg-white/72 shadow-lg shadow-violet-950/5 backdrop-blur-2xl">
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-violet-300/60 to-transparent"></div>
    <div class="mx-auto w-[min(100%-2rem,80rem)]">
        <div class="flex min-h-20 items-center justify-between gap-4">
            <div class="flex min-w-0 items-center">
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('dashboard') }}" class="rounded-2xl text-slate-950 transition-colors hover:text-violet-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-violet-200">
                        <x-application-logo class="block h-10 w-auto" />
                    </a>
                </div>

                <div class="hidden items-center gap-2 xl:ms-10 xl:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('interviews.index')" :active="request()->routeIs('interviews.*') && ! request()->routeIs('interviews.video-call-lab')">
                        {{ __('Interviews') }}
                    </x-nav-link>
                    <x-nav-link :href="route('public-rooms.index')" :active="request()->routeIs('public-rooms.*')">
                        {{ __('Public Rooms') }}
                    </x-nav-link>
                    <x-nav-link :href="route('questions.index')" :active="request()->routeIs('questions.*')">
                        {{ __('Questions') }}
                    </x-nav-link>
                    <x-nav-link :href="route('results.dashboard')" :active="request()->routeIs('results.*')">
                        {{ __('Results') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden items-center gap-3 xl:flex">
                <a href="{{ route('matchmaking.form') }}" class="laurin-ghost !min-h-11 !rounded-full !px-4">
                    {{ __('Find Match') }}
                </a>
                <a href="{{ route('public-rooms.create') }}" class="laurin-action !min-h-11 !rounded-full !px-4">
                    {{ __('New Room') }}
                </a>
            </div>

            <div class="hidden xl:flex xl:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-violet-100 bg-white/82 px-3 py-2 text-sm font-bold leading-4 text-slate-700 shadow-sm shadow-violet-950/5 transition duration-200 hover:-translate-y-0.5 hover:border-violet-200 hover:bg-white hover:text-violet-700 active:translate-y-0 focus:outline-none focus-visible:ring-4 focus-visible:ring-violet-200">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-violet-600 to-pink-500 text-xs font-black text-white shadow-lg shadow-violet-500/20">
                                {{ Str::of(Auth::user()->name)->substr(0, 1)->upper() }}
                            </span>
                            <div class="max-w-32 truncate">{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="h-4 w-4 fill-current transition duration-200" :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center xl:hidden">
                <button type="button" @click="open = ! open" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-2xl border border-violet-100 bg-white/72 text-slate-600 shadow-sm shadow-violet-950/5 transition duration-200 hover:-translate-y-0.5 hover:bg-white hover:text-violet-700 active:translate-y-0 focus:outline-none focus-visible:ring-4 focus-visible:ring-violet-200" aria-label="Toggle navigation" :aria-expanded="open.toString()">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-white/70 px-4 pb-4 xl:hidden">
        <div class="space-y-2 pt-3">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('interviews.index')" :active="request()->routeIs('interviews.*') && ! request()->routeIs('interviews.video-call-lab')">
                {{ __('Interviews') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('public-rooms.index')" :active="request()->routeIs('public-rooms.*')">
                {{ __('Public Rooms') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('questions.index')" :active="request()->routeIs('questions.*')">
                {{ __('Questions') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('results.dashboard')" :active="request()->routeIs('results.*')">
                {{ __('Results') }}
            </x-responsive-nav-link>
        </div>

        <div class="mt-3 grid gap-2">
            <a href="{{ route('matchmaking.form') }}" class="laurin-ghost w-full">Find Match</a>
            <a href="{{ route('public-rooms.create') }}" class="laurin-action w-full">New Room</a>
        </div>

        <div class="mt-3 border-t border-violet-100 pt-4">
            <div class="px-4">
                <div class="text-base font-bold text-slate-900">{{ Auth::user()->name }}</div>
                <div class="text-sm font-semibold text-slate-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-2">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
