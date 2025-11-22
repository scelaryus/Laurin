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
            const switchRolesButton = document.getElementById('switchRolesButton');
            const startInterviewForm = document.getElementById('startInterviewForm');
            const waitingForParticipantsNotice = document.getElementById('waitingForParticipantsNotice');
            const waitingSection = document.getElementById('waitingSection');
            const activeInterviewSection = document.getElementById('activeInterviewSection');
            const joinVideoCallLink = document.getElementById('joinVideoCallLink');

            function capitalize(value) {
                if (!value || typeof value !== 'string') {
                    return '';
                }

                return value.charAt(0).toUpperCase() + value.slice(1);
            }

            if (switchRolesButton) {
                switchRolesButton.addEventListener('click', (event) => {
                    const nextRole = switchRolesButton.dataset.nextRole || 'interviewee';
                    const label = capitalize(nextRole);

                    if (!confirm(`Switch roles for the next round? This will make you the ${label || 'Interviewee'}.`)) {
                        event.preventDefault();
                    }
                });
            }

            const renderParticipant = (participant) => {
                const initial = participant.name ? participant.name.charAt(0).toUpperCase() : '?';
                const isOnline = participant.status === 'active';
                const statusColor = isOnline ? 'bg-green-500' : 'bg-gray-400';
                const statusLabelClass = isOnline ? 'text-green-600 dark:text-green-400' : 'text-gray-500 dark:text-gray-400';
                const statusText = isOnline ? 'Online' : 'Offline';

                return `
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-semibold">
                                ${initial}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 dark:text-gray-100">
                                    ${participant.name ?? 'Unknown User'}
                                </p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    ${capitalize(participant.role)}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 ${statusColor} rounded-full"></span>
                            <span class="text-sm ${statusLabelClass}">${statusText}</span>
                        </div>
                    </div>
                `;
            };

            const applySnapshot = (snapshot) => {
                if (!snapshot || typeof snapshot !== 'object') {
                    return;
                }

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

                        if (participantEmptyStateEl) {
                            participantEmptyStateEl.classList.add('hidden');
                        }
                    } else {
                        participantListEl.innerHTML = '';
                        participantListEl.classList.add('hidden');
                        participantListEl.classList.remove('space-y-3');

                        if (participantEmptyStateEl) {
                            participantEmptyStateEl.classList.remove('hidden');
                        }
                    }
                }

                if (roomStatusBadgeEl && snapshot.status) {
                    roomStatusBadgeEl.textContent = capitalize(snapshot.status);
                }

                if (roundBadgeEl) {
                    if (snapshot.status === 'active') {
                        roundBadgeEl.textContent = `Round ${snapshot.current_round}/${snapshot.total_rounds}`;
                        roundBadgeEl.classList.remove('hidden');
                    } else {
                        roundBadgeEl.classList.add('hidden');
                    }
                }

                if (roundSummaryEl) {
                    if (snapshot.status === 'active') {
                        roundSummaryEl.textContent = `Round ${snapshot.current_round} of ${snapshot.total_rounds}`;
                    } else {
                        roundSummaryEl.textContent = '';
                    }
                }

                const currentUser = participants.find((item) => item.user_id === userId);

                let currentUserRole = null;
                if (currentUser) {
                    currentUserRole = currentUser.role;

                    if (userRoleLabelEl) {
                        userRoleLabelEl.textContent = capitalize(currentUser.role);
                    }

                    if (waitingRoleLabelEl) {
                        waitingRoleLabelEl.textContent = capitalize(currentUser.role);
                    }

                    if (switchRolesButton) {
                        const nextRole = currentUser.role === 'interviewer' ? 'interviewee' : 'interviewer';
                        switchRolesButton.dataset.nextRole = nextRole;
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
                        if (!snapshot.allow_role_switching) {
                            notice = 'Role switching is disabled for this room.';
                        } else if (snapshot.current_round >= snapshot.total_rounds) {
                            notice = 'All scheduled rounds are complete.';
                        } else if (!isInterviewer) {
                            notice = 'Only the interviewer can switch roles after each round.';
                        }
                    }

                    switchRolesNotice.textContent = notice;

                    if (notice) {
                        switchRolesNotice.classList.remove('hidden');
                    } else {
                        switchRolesNotice.classList.add('hidden');
                    }
                }

                if (startInterviewForm && waitingForParticipantsNotice) {
                    const hasEnoughParticipants = activeParticipants.length >= 2;
                    startInterviewForm.classList.toggle('hidden', !hasEnoughParticipants);
                    waitingForParticipantsNotice.classList.toggle('hidden', hasEnoughParticipants);
                }

                // Toggle between waiting and active sections
                if (waitingSection && activeInterviewSection) {
                    if (snapshot.status === 'active') {
                        waitingSection.classList.add('hidden');
                        activeInterviewSection.classList.remove('hidden');
                    } else {
                        waitingSection.classList.remove('hidden');
                        activeInterviewSection.classList.add('hidden');
                    }
                }
            };

            const handleSnapshotEvent = (eventPayload) => {
                applySnapshot(eventPayload);
            };

            const fetchSnapshot = async () => {
                if (!snapshotUrl) {
                    return;
                }

                try {
                    const response = await fetch(snapshotUrl, {
                        headers: {
                            'Accept': 'application/json',
                        },
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();
                    applySnapshot(data);
                } catch (error) {
                    console.error('Error fetching room snapshot:', error);
                }
            };

            if (isParticipant && window.Echo) {
                window.Echo.private('public-room.{{ $room->id }}')
                    .listen('.participants-updated', handleSnapshotEvent);
            }

            if (isParticipant) {
                fetchSnapshot();
                setInterval(fetchSnapshot, 3000);
            }
        });
    </script>
@endpush

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Room: ') . $room->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Room Info -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">
                                {{ $room->name }}
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Created by {{ $room->creator ? $room->creator->name : 'Unknown User' }} • {{ $room->created_at ? $room->created_at->diffForHumans() : 'Recently' }}
                            </p>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                {{ $room->room_code }}
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Room Code</p>
                        </div>
                    </div>

                    @if($room->description)
                        <p class="text-gray-700 dark:text-gray-300 mb-4">
                            {{ $room->description }}
                        </p>
                    @endif

                    <div class="flex items-center space-x-4 text-sm">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full">
                            {{ $room->interviewField ? $room->interviewField->name : 'Unknown Field' }}
                        </span>
                        <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full" id="roomStatusBadge">
                            {{ ucfirst($room->status) }}
                        </span>
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full" id="participantCount">
                            Participants: {{ $activeParticipantsCount }}/{{ $room->max_participants }}
                        </span>
                        <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full {{ $room->status === 'active' ? '' : 'hidden' }}" id="roundBadge">
                            Round {{ $room->current_round }}/{{ $room->total_rounds }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Participants -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                        Participants
                    </h4>
                    
                    <div id="participantList" class="{{ $room->participants->count() > 0 ? 'space-y-3' : 'hidden' }}">
                        @foreach($room->participants as $participant)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-semibold">
                                        {{ substr($participant->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-gray-100">
                                            {{ $participant->user->name }}
                                        </p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ ucfirst($participant->role) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    @if($participant->status === 'active')
                                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                        <span class="text-sm text-green-600 dark:text-green-400">Online</span>
                                    @else
                                        <span class="w-2 h-2 bg-gray-400 rounded-full"></span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Offline</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p id="participantEmptyState" class="text-gray-500 dark:text-gray-400 text-center py-4 {{ $room->participants->count() > 0 ? 'hidden' : '' }}">
                        No participants yet
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($isParticipant)
                        @if($room->status === 'waiting')
                            @if($room->created_by === auth()->id())
                                <!-- Room Creator Actions -->
                                <div id="waitingSection" class="text-center">
                                    <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                                        You are the <span id="waitingRoleLabel">{{ $userRole ? ucfirst($userRole) : 'Interviewer' }}</span>
                                    </h4>
                                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                                        Share the room code <strong>{{ $room->room_code }}</strong> with others to invite them to join.
                                        You can start the interview when you have at least one participant.
                                    </p>
                                    
                                    <form id="startInterviewForm" action="{{ route('public-rooms.start', $room) }}" method="POST" class="{{ $activeParticipantsCount >= 2 ? 'inline' : 'hidden' }}">
                                        @csrf
                                        <button type="submit" 
                                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg text-lg font-semibold transition">
                                            Start Interview
                                        </button>
                                    </form>
                                    <div id="waitingForParticipantsNotice" class="bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4 {{ $activeParticipantsCount >= 2 ? 'hidden' : '' }}">
                                        <p class="text-yellow-800 dark:text-yellow-200">
                                            Waiting for more participants to join...
                                        </p>
                                    </div>
                                </div>
                            @else
                                <!-- Participant Actions -->
                                <div id="waitingSection" class="text-center">
                                    <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                                        You are the <span id="waitingRoleLabel">{{ $userRole ? ucfirst($userRole) : 'Interviewee' }}</span>
                                    </h4>
                                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                                        Waiting for the interviewer to start the session...
                                    </p>
                                    <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                                        <p class="text-blue-800 dark:text-blue-200">
                                            The interviewer will start the interview when ready.
                                        </p>
                                    </div>
                                </div>
                            @endif
                        @elseif($room->status === 'active')
                            <!-- Interview Active -->
                            <div id="activeInterviewSection" class="text-center {{ $room->status === 'active' ? '' : 'hidden' }}">
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                                    Interview is Active!
                                </h4>
                                
                                <!-- Current Round Info -->
                                <div class="bg-blue-50 dark:bg-blue-900 rounded-lg p-4 mb-4">
                                    <div class="text-sm text-blue-800 dark:text-blue-200 mb-2" id="roundSummary">
                                        Round {{ $room->current_round }} of {{ $room->total_rounds }}
                                    </div>
                                    <div class="text-lg font-semibold text-blue-900 dark:text-blue-100">
                                        You are the <span id="userRoleLabel">{{ $userRole ? ucfirst($userRole) : 'Participant' }}</span>
                                    </div>
                                </div>
                                
                                <div class="space-y-3">
                                    <a id="joinVideoCallLink" href="{{ route('public-rooms.video-call', $room) }}" 
                                       class="block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-lg font-semibold transition">
                                        Join Video Call
                                    </a>
                                    
                                    <form id="switchRolesForm" action="{{ route('public-rooms.switch-roles', $room) }}" method="POST" class="{{ ($room->allow_role_switching && $room->current_round < $room->total_rounds && $userRole === 'interviewer') ? 'inline' : 'hidden' }}">
                                        @csrf
                                        <button id="switchRolesButton" type="submit" 
                                                class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg text-lg font-semibold transition"
                                                data-next-role="{{ $userRole === 'interviewer' ? 'interviewee' : 'interviewer' }}">
                                            Switch Roles for Next Round
                                        </button>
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

                                    <p id="switchRolesNotice" class="text-sm text-gray-600 dark:text-gray-300 {{ $switchNotice ? '' : 'hidden' }}">
                                        {{ $switchNotice }}
                                    </p>
                                </div>
                            </div>
                        @else
                            <!-- Interview Completed -->
                            <div class="text-center">
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                                    Interview Completed
                                </h4>
                                <p class="text-gray-600 dark:text-gray-400">
                                    This interview session has ended.
                                </p>
                            </div>
                        @endif
                        
                        <!-- Leave Room -->
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <form action="{{ route('public-rooms.leave', $room) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition"
                                        onclick="return confirm('Are you sure you want to leave this room?')">
                                    Leave Room
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Not a Participant -->
                        <div class="text-center">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                                Join this Interview Room
                            </h4>
                            <p class="text-gray-600 dark:text-gray-400 mb-6">
                                This room is looking for participants to practice interviews.
                            </p>
                            
                            @if($room->isFull())
                                <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg p-4">
                                    <p class="text-red-800 dark:text-red-200">
                                        This room is full and not accepting new participants.
                                    </p>
                                </div>
                            @else
                                <form action="{{ route('public-rooms.join') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="room_code" value="{{ $room->room_code }}">
                                    <button type="submit" 
                                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg text-lg font-semibold transition">
                                        Join Room
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
