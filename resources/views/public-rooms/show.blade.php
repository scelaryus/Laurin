@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const userId = @json(Auth::id());
            const isParticipant = @json($isParticipant);
            const snapshotUrl = isParticipant ? '{{ route('public-rooms.snapshot', $room) }}' : null;

            const participantCountEl = document.getElementById('participantCount');
            const participantListEl = document.getElementById('participantList');
            const participantEmptyStateEl = document.getElementById('participantEmptyState');
            const roomStatusBadgeEl = document.getElementById('roomStatusBadge');
            const roundBadgeEl = document.getElementById('roundBadge');
            const userRoleLabelEl = document.getElementById('userRoleLabel');
            const waitingRoleLabelEl = document.getElementById('waitingRoleLabel');
            const switchRolesForm = document.getElementById('switchRolesForm');
            const switchRolesNotice = document.getElementById('switchRolesNotice');
            const roundSummaryEl = document.getElementById('roundSummary');
            const startInterviewForm = document.getElementById('startInterviewForm');
            const waitingForParticipantsNotice = document.getElementById('waitingForParticipantsNotice');
            const waitingSection = document.getElementById('waitingSection');
            const activeInterviewSection = document.getElementById('activeInterviewSection');
            const rosterConnectionLabelEl = document.getElementById('rosterConnectionLabel');
            const rosterConnectionDotEl = document.getElementById('rosterConnectionDot');
            const rosterUpdatedAtEl = document.getElementById('rosterUpdatedAt');
            const rosterErrorEl = document.getElementById('rosterError');
            let snapshotInterval = null;

            function capitalize(value) {
                if (!value || typeof value !== 'string') return '';
                return value.charAt(0).toUpperCase() + value.slice(1);
            }

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, (character) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;',
                })[character]);
            }

            function updateRosterConnection(isConnected, message = '') {
                if (rosterConnectionLabelEl) {
                    rosterConnectionLabelEl.textContent = isConnected ? 'Live roster is synced' : 'Reconnecting roster';
                }

                if (rosterConnectionDotEl) {
                    rosterConnectionDotEl.className = isConnected
                        ? 'h-2.5 w-2.5 rounded-full bg-emerald-500 shadow-[0_0_18px_rgba(16,185,129,0.55)]'
                        : 'h-2.5 w-2.5 rounded-full bg-amber-500 shadow-[0_0_18px_rgba(245,158,11,0.55)]';
                }

                if (rosterUpdatedAtEl && isConnected) {
                    rosterUpdatedAtEl.textContent = `Updated ${new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}`;
                }

                if (rosterErrorEl) {
                    rosterErrorEl.textContent = message;
                    rosterErrorEl.classList.toggle('hidden', !message);
                }
            }

            const renderParticipant = (participant) => {
                const participantName = escapeHtml(participant.name || 'Participant');
                const participantRole = escapeHtml(capitalize(participant.role));
                const initial = participant.name ? escapeHtml(participant.name.charAt(0).toUpperCase()) : '?';
                const isOnline = participant.status === 'active';
                const statusColor = isOnline ? 'bg-emerald-500' : 'bg-slate-400';
                const statusLabelClass = isOnline ? 'text-emerald-700' : 'text-slate-500';
                const statusText = isOnline ? 'Online' : 'Offline';

                return `
                    <div class="flex items-center justify-between laurin-tile rounded-3xl p-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 to-pink-500 text-sm font-black text-white shadow-lg shadow-violet-500/20">
                                ${initial}
                            </div>
                            <div>
                                <p class="font-bold text-slate-950">${participantName}</p>
                                <p class="text-sm font-semibold text-slate-500">${participantRole}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full ${statusColor}"></span>
                            <span class="text-sm font-bold ${statusLabelClass}">${statusText}</span>
                        </div>
                    </div>
                `;
            };

            const applySnapshot = (snapshot) => {
                if (!snapshot || typeof snapshot !== 'object') return;

                const participants = snapshot.participants ?? [];
                const activeParticipants = participants.filter((participant) => participant.status === 'active');

                if (participantCountEl) {
                    const total = snapshot.max_participants ?? activeParticipants.length;
                    participantCountEl.textContent = `Participants: ${activeParticipants.length}/${total}`;
                }

                if (participantListEl) {
                    if (participants.length) {
                        participantListEl.innerHTML = participants.map(renderParticipant).join('');
                        participantListEl.classList.remove('hidden');
                        participantListEl.classList.add('space-y-3');
                        participantEmptyStateEl?.classList.add('hidden');
                    } else {
                        participantListEl.innerHTML = '';
                        participantListEl.classList.add('hidden');
                        participantListEl.classList.remove('space-y-3');
                        participantEmptyStateEl?.classList.remove('hidden');
                    }
                }

                if (roomStatusBadgeEl && snapshot.status) roomStatusBadgeEl.textContent = capitalize(snapshot.status);

                if (roundBadgeEl) {
                    if (snapshot.status === 'active') {
                        roundBadgeEl.textContent = `Round ${snapshot.current_round}/${snapshot.total_rounds}`;
                        roundBadgeEl.classList.remove('hidden');
                    } else {
                        roundBadgeEl.classList.add('hidden');
                    }
                }

                if (roundSummaryEl) {
                    roundSummaryEl.textContent = snapshot.status === 'active'
                        ? `Round ${snapshot.current_round} of ${snapshot.total_rounds}`
                        : '';
                }

                const currentUser = participants.find((item) => item.user_id === userId);
                const switchRolesButton = document.getElementById('switchRolesButton');
                let currentUserRole = null;

                if (currentUser) {
                    currentUserRole = currentUser.role;
                    if (userRoleLabelEl) userRoleLabelEl.textContent = capitalize(currentUser.role);
                    if (waitingRoleLabelEl) waitingRoleLabelEl.textContent = capitalize(currentUser.role);
                    if (switchRolesButton) {
                        switchRolesButton.dataset.nextRole = currentUser.role === 'interviewer' ? 'interviewee' : 'interviewer';
                    }
                } else if (switchRolesButton) {
                    switchRolesButton.dataset.nextRole = 'interviewee';
                }

                const isInterviewer = currentUserRole === 'interviewer';

                if (switchRolesForm && switchRolesNotice) {
                    const canSwitch = snapshot.status === 'active'
                        && snapshot.allow_role_switching
                        && snapshot.current_round < snapshot.total_rounds
                        && isInterviewer;

                    switchRolesForm.classList.toggle('hidden', !canSwitch);

                    let notice = '';
                    if (snapshot.status === 'active') {
                        if (!snapshot.allow_role_switching) notice = 'Role switching is disabled for this room.';
                        else if (snapshot.current_round >= snapshot.total_rounds) notice = 'All scheduled rounds are complete.';
                        else if (!isInterviewer) notice = 'Only the interviewer can switch roles after each round.';
                    }

                    switchRolesNotice.textContent = notice;
                    switchRolesNotice.classList.toggle('hidden', !notice);
                }

                if (startInterviewForm && waitingForParticipantsNotice) {
                    const hasEnoughParticipants = activeParticipants.length >= 2;
                    startInterviewForm.classList.toggle('hidden', !hasEnoughParticipants);
                    waitingForParticipantsNotice.classList.toggle('hidden', hasEnoughParticipants);
                }

                if (waitingSection && activeInterviewSection) {
                    waitingSection.classList.toggle('hidden', snapshot.status === 'active');
                    activeInterviewSection.classList.toggle('hidden', snapshot.status !== 'active');
                }
            };

            const fetchSnapshot = async () => {
                if (!snapshotUrl) return;

                try {
                    const response = await fetch(snapshotUrl, { headers: { 'Accept': 'application/json' } });
                    if (!response.ok) {
                        updateRosterConnection(false, 'Roster updates are temporarily unavailable. We will keep trying.');
                        return;
                    }
                    applySnapshot(await response.json());
                    updateRosterConnection(true);
                } catch (error) {
                    updateRosterConnection(false, 'Roster updates are temporarily unavailable. We will keep trying.');
                }
            };

            if (isParticipant && window.Echo) {
                window.Echo.private('public-room.{{ $room->id }}').listen('.participants-updated', applySnapshot);
            }

            if (isParticipant) {
                fetchSnapshot();
                snapshotInterval = setInterval(fetchSnapshot, 3000);
                window.addEventListener('beforeunload', () => {
                    if (snapshotInterval) clearInterval(snapshotInterval);
                }, { once: true });
            }
        });
    </script>
@endpush

<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Public room</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">{{ $room->name }}</h1>
                <p class="mt-2 max-w-2xl text-slate-600">
                    Created by {{ $room->creator ? $room->creator->name : 'Host unavailable' }} - {{ $room->created_at ? $room->created_at->diffForHumans() : 'Just now' }}
                </p>
            </div>
            <a href="{{ route('public-rooms.index') }}" class="laurin-ghost">Back to rooms</a>
        </div>
    </x-slot>

    <div class="laurin-page">
        <section class="laurin-live-stage p-6 sm:p-8">
            <div class="laurin-live-surface">
                <div class="grid gap-6 lg:grid-cols-[1fr_0.36fr] lg:items-stretch">
                    <div class="flex min-h-[22rem] flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap gap-2">
                                <span class="laurin-chip laurin-chip--glass text-cyan-100">
                                    {{ $room->interviewField ? $room->interviewField->name : 'Field archived' }}
                                </span>
                                <span id="roomStatusBadge" class="laurin-chip laurin-chip--glass">
                                    {{ ucfirst($room->status) }}
                                </span>
                                <span id="participantCount" class="laurin-chip laurin-chip--glass text-emerald-100">
                                    Participants: {{ $activeParticipantsCount }}/{{ $room->max_participants }}
                                </span>
                                <span id="roundBadge" class="rounded-full border border-pink-300/30 bg-pink-300/15 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-pink-100 {{ $room->status === 'active' ? '' : 'hidden' }}">
                                    Round {{ $room->current_round }}/{{ $room->total_rounds }}
                                </span>
                            </div>

                            <h2 class="mt-8 max-w-3xl font-display text-4xl font-bold leading-tight text-white sm:text-5xl">
                                {{ $room->name }}
                            </h2>

                            @if($room->description)
                                <p class="mt-5 max-w-3xl text-lg font-semibold leading-8 text-slate-300">{{ $room->description }}</p>
                            @else
                                <p class="mt-5 max-w-3xl text-lg font-semibold leading-8 text-slate-300">No description was added for this room yet.</p>
                            @endif
                        </div>

                        <div class="mt-8 grid gap-3 sm:grid-cols-3">
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">Round</p>
                                <p class="mt-2 font-display text-3xl font-bold text-white">{{ $room->current_round }}/{{ $room->total_rounds }}</p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">Capacity</p>
                                <p class="mt-2 font-display text-3xl font-bold text-white">{{ $activeParticipantsCount }}/{{ $room->max_participants }}</p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">Roles</p>
                                <p class="mt-2 font-display text-3xl font-bold text-white">{{ $room->allow_role_switching ? 'Flex' : 'Fixed' }}</p>
                            </div>
                        </div>
                    </div>

                    <aside class="laurin-glass-tile flex flex-col justify-between p-5">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Room code</p>
                            <p class="mt-4 break-all font-display text-5xl font-bold tracking-widest">{{ $room->room_code }}</p>
                            <p class="mt-4 text-sm font-semibold leading-6 text-slate-300">
                                Share this code with participants. Live roster updates refresh automatically.
                            </p>
                        </div>
                        <div class="laurin-glass-tile mt-8 p-4">
                            <div class="flex items-center justify-between gap-4">
                                <p class="font-bold text-white">Session status</p>
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-300 shadow-[0_0_24px_rgba(110,231,183,0.85)]"></span>
                            </div>
                            <p class="mt-2 font-display text-3xl font-bold">{{ ucfirst($room->status) }}</p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section class="mt-6 grid gap-6 lg:grid-cols-[0.62fr_0.38fr]">
            <div class="laurin-card rounded-[2rem] p-6">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                    <div>
                        <p class="laurin-kicker">Participants</p>
                        <h2 class="mt-3 font-display text-3xl font-bold text-slate-950">Room roster</h2>
                    </div>
                    @if($isParticipant)
                        <div class="laurin-tile rounded-3xl px-4 py-3 text-sm font-bold text-slate-600" role="status" aria-live="polite">
                            <div class="flex items-center gap-2">
                                <span id="rosterConnectionDot" class="h-2.5 w-2.5 rounded-full bg-emerald-500 shadow-[0_0_18px_rgba(16,185,129,0.55)]"></span>
                                <span id="rosterConnectionLabel">Live roster is synced</span>
                            </div>
                            <p id="rosterUpdatedAt" class="mt-1 text-xs font-black uppercase tracking-[0.16em] text-slate-400">Updating now</p>
                        </div>
                    @endif
                </div>

                <p id="rosterError" class="laurin-callout laurin-callout--info mt-4 hidden text-sm font-bold" role="alert"></p>

                <div id="participantList" class="mt-6 {{ $room->participants->count() > 0 ? 'space-y-3' : 'hidden' }}">
                    @foreach($room->participants as $participant)
                        <div class="flex items-center justify-between laurin-tile rounded-3xl p-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 to-pink-500 text-sm font-black text-white shadow-lg shadow-violet-500/20">
                                    {{ substr($participant->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-950">{{ $participant->user->name }}</p>
                                    <p class="text-sm font-semibold text-slate-500">{{ ucfirst($participant->role) }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($participant->status === 'active')
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                    <span class="text-sm font-bold text-emerald-700">Online</span>
                                @else
                                    <span class="h-2.5 w-2.5 rounded-full bg-slate-400"></span>
                                    <span class="text-sm font-bold text-slate-500">Offline</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div id="participantEmptyState" class="laurin-empty mt-6 rounded-[1.75rem] p-8 {{ $room->participants->count() > 0 ? 'hidden' : '' }}">
                    <h3 class="font-display text-2xl font-bold text-slate-950">No participants yet</h3>
                    <p class="mt-2 text-slate-600">Share the room code to invite people into this practice room.</p>
                </div>
            </div>

            <div class="laurin-card rounded-[2rem] p-6">
                <p class="laurin-kicker">Actions</p>
                <div class="mt-6">
                    @if($isParticipant)
                        @if($room->status === 'waiting')
                            <div id="waitingSection" class="space-y-5">
                                <div class="laurin-tile rounded-3xl p-5">
                                    <p class="text-sm font-black uppercase text-slate-500">Your role</p>
                                    <p class="mt-2 font-display text-3xl font-bold text-slate-950" id="waitingRoleLabel">{{ $userRole ? ucfirst($userRole) : ($room->created_by === auth()->id() ? 'Interviewer' : 'Interviewee') }}</p>
                                </div>

                                @if($room->created_by === auth()->id())
                                    <p class="text-sm font-semibold leading-6 text-slate-600">Start the interview once another participant joins.</p>
                                    <form id="startInterviewForm" action="{{ route('public-rooms.start', $room) }}" method="POST" class="{{ $activeParticipantsCount >= 2 ? '' : 'hidden' }}">
                                        @csrf
                                        <button type="submit" class="laurin-action w-full">Start interview</button>
                                    </form>
                                    <div id="waitingForParticipantsNotice" class="laurin-callout laurin-callout--info p-4 {{ $activeParticipantsCount >= 2 ? 'hidden' : '' }}">
                                        <p class="text-sm font-bold text-amber-800">Waiting for more participants to join.</p>
                                    </div>
                                @else
                                    <div class="laurin-empty rounded-3xl p-5">
                                        <p class="text-sm font-bold text-slate-700">Waiting for the interviewer to start the session.</p>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div id="activeInterviewSection" class="space-y-5 {{ $room->status === 'active' ? '' : 'hidden' }}">
                            <div class="laurin-metric laurin-metric--blue">
                                <p class="text-sm font-black uppercase text-blue-700" id="roundSummary">Round {{ $room->current_round }} of {{ $room->total_rounds }}</p>
                                <p class="mt-2 font-display text-3xl font-bold text-blue-950">You are the <span id="userRoleLabel">{{ $userRole ? ucfirst($userRole) : 'Participant' }}</span></p>
                            </div>
                            <a id="joinVideoCallLink" href="{{ route('public-rooms.video-call', $room) }}" class="laurin-action w-full">Join video call</a>
                            <form id="switchRolesForm" action="{{ route('public-rooms.switch-roles', $room) }}" method="POST" x-data="{ confirming: false }" class="space-y-3 {{ ($room->allow_role_switching && $room->current_round < $room->total_rounds && $userRole === 'interviewer') ? '' : 'hidden' }}">
                                @csrf
                                <button id="switchRolesButton" type="button" x-show="! confirming" @click="confirming = true" class="laurin-ghost w-full" data-next-role="{{ $userRole === 'interviewer' ? 'interviewee' : 'interviewer' }}">Switch roles next round</button>
                                <div x-show="confirming" class="laurin-confirm laurin-confirm--accent">
                                    <p class="text-sm font-bold text-violet-900">Switch roles for the next round?</p>
                                    <div class="mt-3 flex gap-2">
                                        <button type="submit" class="laurin-action flex-1 text-sm">Confirm</button>
                                        <button type="button" @click="confirming = false" class="laurin-soft flex-1 text-sm">Cancel</button>
                                    </div>
                                </div>
                            </form>
                            @php
                                $switchNotice = '';
                                if ($room->status === 'active') {
                                    if (! $room->allow_role_switching) {
                                        $switchNotice = 'Role switching is disabled for this room.';
                                    } elseif ($room->current_round >= $room->total_rounds) {
                                        $switchNotice = 'All scheduled rounds are complete.';
                                    } elseif ($userRole !== 'interviewer') {
                                        $switchNotice = 'Only the interviewer can switch roles after each round.';
                                    }
                                }
                            @endphp
                            <p id="switchRolesNotice" class="text-sm font-semibold text-slate-500 {{ $switchNotice ? '' : 'hidden' }}">{{ $switchNotice }}</p>
                        </div>

                        @if($room->status !== 'waiting' && $room->status !== 'active')
                            <div class="laurin-tile rounded-3xl p-5 text-center">
                                <h3 class="font-display text-2xl font-bold text-slate-950">Interview completed</h3>
                                <p class="mt-2 text-sm font-semibold text-slate-500">This interview session has ended.</p>
                            </div>
                        @endif

                        <form action="{{ route('public-rooms.leave', $room) }}" method="POST" x-data="{ confirming: false }" class="mt-6 space-y-3 border-t border-slate-200 pt-6">
                            @csrf
                            <button type="button" x-show="! confirming" @click="confirming = true" class="laurin-danger w-full">Leave room</button>
                            <div x-show="confirming" class="laurin-confirm laurin-confirm--danger">
                                <p class="text-sm font-bold text-red-800">Leave this room now?</p>
                                <div class="mt-3 flex gap-2">
                                    <button type="submit" class="laurin-danger flex-1 text-sm">Confirm leave</button>
                                    <button type="button" @click="confirming = false" class="laurin-soft flex-1 text-sm">Cancel</button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="text-center">
                            <h3 class="font-display text-3xl font-bold text-slate-950">Join this room</h3>
                            <p class="mt-2 text-sm font-semibold leading-6 text-slate-500">This room is looking for participants to practice interviews.</p>
                            @if($room->isFull())
                                <div class="laurin-confirm laurin-confirm--danger mt-6">
                                    <p class="text-sm font-bold text-red-700">This room is full and not accepting new participants.</p>
                                </div>
                            @else
                                <form action="{{ route('public-rooms.join') }}" method="POST" class="mt-6">
                                    @csrf
                                    <input type="hidden" name="room_code" value="{{ $room->room_code }}">
                                    <button type="submit" class="laurin-action w-full">Join room</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
