<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Live practice rooms</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Public interview rooms</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Join active rooms, enter a code, or create a polished practice space for others.</p>
            </div>
            <a href="{{ route('public-rooms.create') }}" class="laurin-action">Create room</a>
        </div>
    </x-slot>

    <div class="laurin-page">
        <section class="grid gap-6 lg:grid-cols-[1fr_0.42fr]">
            <div class="laurin-card rounded-[2rem] p-6 sm:p-8">
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-violet-600 px-3 py-1 text-xs font-black uppercase text-white shadow-lg shadow-violet-500/25">Random practice</span>
                    <span class="laurin-chip laurin-chip--violet">Role switching</span>
                    <span class="laurin-chip laurin-chip--violet">Real-time scoring</span>
                </div>
                <h2 class="mt-8 max-w-3xl font-display text-4xl font-bold leading-tight text-slate-950 sm:text-6xl">
                    Find a live practice room and start improving today.
                </h2>
                <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">
                    Public rooms are built for fast repetitions: join by code, review participants, and move into a focused interview session.
                </p>
            </div>

            <aside class="laurin-card rounded-[2rem] p-6">
                <p class="laurin-kicker">Join by code</p>
                <form action="{{ route('public-rooms.join') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <label for="room_code" class="laurin-label">Room code</label>
                    <input id="room_code" type="text" name="room_code" placeholder="ABC123" maxlength="6"
                           class="laurin-field block w-full font-mono text-lg uppercase tracking-widest text-slate-900"
                           style="text-transform: uppercase;">
                    <button type="submit" class="laurin-action w-full">Join room</button>
                </form>
            </aside>
        </section>

        <section class="mt-6">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="laurin-kicker">Available now</p>
                    <h2 class="mt-3 font-display text-3xl font-bold text-slate-950">Open rooms</h2>
                </div>
                <a href="{{ route('public-rooms.create') }}" class="laurin-ghost">Host a new room</a>
            </div>

            @if($rooms->count() > 0)
                <div class="mt-6 grid gap-5 lg:grid-cols-2">
                    @foreach($rooms as $room)
                        <article class="laurin-panel laurin-interactive rounded-[2rem] p-5">
                            <div class="flex flex-col gap-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="font-display text-2xl font-bold text-slate-950">{{ $room->name }}</h3>
                                            <span @class([
                                                'laurin-chip',
                                                'laurin-chip--emerald' => $room->status === 'active',
                                                'laurin-chip--violet' => $room->status === 'waiting',
                                            ])>
                                                {{ $room->status === 'active' ? 'Live now' : 'Open' }}
                                            </span>
                                        </div>
                                        <p class="mt-2 text-sm font-semibold text-slate-500">
                                            Hosted by {{ $room->creator ? $room->creator->name : 'Host unavailable' }}
                                            - {{ $room->created_at ? $room->created_at->diffForHumans() : 'Just now' }}
                                        </p>
                                    </div>
                                    <div class="rounded-2xl bg-slate-950 px-4 py-3 text-right text-white">
                                        <p class="text-xs font-black uppercase text-violet-200">Code</p>
                                        <p class="font-display text-2xl font-bold tracking-widest">{{ $room->room_code }}</p>
                                    </div>
                                </div>

                                @if($room->description)
                                    <p class="leading-7 text-slate-600">{{ Str::limit($room->description, 180) }}</p>
                                @endif

                                <div class="flex flex-wrap gap-2">
                                    <span class="laurin-chip laurin-chip--violet">
                                        {{ $room->interviewField ? $room->interviewField->name : 'Field archived' }}
                                    </span>
                                    <span class="laurin-chip laurin-chip--slate">
                                        {{ $room->current_participants }}/{{ $room->max_participants }} participants
                                    </span>
                                </div>

                                <a href="{{ route('public-rooms.show', $room) }}" class="laurin-action w-full">View room</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $rooms->links() }}
                </div>
            @else
                <div class="laurin-card laurin-empty mt-6 rounded-[2rem] p-10">
                    <div class="laurin-empty-icon mx-auto">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm5 5h8m-4-4v8" />
                        </svg>
                    </div>
                    <h3 class="mt-5 font-display text-3xl font-bold text-slate-950">No rooms available yet</h3>
                    <p class="mx-auto mt-2 max-w-md text-slate-600">Create the first public interview room and invite others to practice.</p>
                    <a href="{{ route('public-rooms.create') }}" class="laurin-action mt-6">Create first room</a>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
