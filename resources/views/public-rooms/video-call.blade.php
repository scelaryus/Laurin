<x-app-layout>
    @php
        $room->loadMissing('participants.user');
        $currentUserId = Auth::id();
        $currentParticipant = $room->participants->firstWhere('user_id', $currentUserId);
        $userRole = $currentParticipant?->role ?? 'participant';
        $yourRoleLabel = $userRole ? ucfirst($userRole) : __('Participant');
        $otherParticipant = $room->participants->first(function ($participant) use ($currentUserId) {
            return $participant->user_id !== $currentUserId && $participant->status === 'active';
        });
        $otherRoleLabel = $otherParticipant?->role ? ucfirst($otherParticipant->role) : __('Awaiting participant');
    @endphp
    <x-slot name="header">
        <div>
            <p class="laurin-kicker">Public live room</p>
            <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">
                {{ __('Public Interview: ') . $room->name }}
            </h1>
        </div>
    </x-slot>

    <div class="laurin-page">
        <div id="callToastRail" class="laurin-toast-rail" aria-live="polite" aria-atomic="true"></div>
        <div id="roleSwitchDialog" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/45 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-[2rem] border border-white/70 bg-white p-6 shadow-2xl shadow-slate-950/25">
                <p class="laurin-kicker">Next round</p>
                <h2 class="mt-2 font-display text-2xl font-bold text-slate-950">Switch roles?</h2>
                <p id="roleSwitchMessage" class="mt-3 text-sm font-semibold leading-6 text-slate-600"></p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" id="cancelRoleSwitch" class="laurin-ghost">Cancel</button>
                    <button type="button" id="confirmRoleSwitch" class="laurin-action">Switch roles</button>
                </div>
            </div>
        </div>
        <div class="mx-auto max-w-7xl">
            <div class="laurin-live-stage p-5 sm:p-6">
                <div class="laurin-live-surface">
                    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="laurin-chip laurin-chip--glass">
                                <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                                <span class="text-sm font-semibold">{{ Auth::user()->name }}</span>
                                <span class="text-xs uppercase tracking-wide text-indigo-200">{{ $yourRoleLabel }}</span>
                            </div>
                            <svg class="h-5 w-5 text-white/45" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11a4 4 0 10-8 0m8 0a4 4 0 11-8 0m8 0c2.21 0 4 1.79 4 4v2H4v-2c0-2.21 1.79-4 4-4" />
                            </svg>
                            <div class="laurin-chip laurin-chip--glass">
                                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                <span class="text-sm font-semibold">{{ $otherParticipant?->user?->name ?? __('Awaiting participant') }}</span>
                                <span class="text-xs uppercase tracking-wide text-emerald-200">{{ $otherRoleLabel }}</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="laurin-chip laurin-chip--glass">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3L7 21M17 3l-2 18M4 8h16M3 16h16" />
                                </svg>
                                {{ __('Room code: :code', ['code' => $room->room_code]) }}
                            </span>
                            <span @class([
                                'laurin-chip',
                                'border-emerald-300/25 bg-emerald-300/15 text-emerald-100' => $room->status === 'active',
                                'border-amber-300/25 bg-amber-300/15 text-amber-100' => $room->status !== 'active',
                            ])>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 18h2m4 0h2m4 0h4M5 14a11 11 0 0114 0M8 10a6 6 0 018 0" />
                                </svg>
                                {{ __('Status: :status', ['status' => ucfirst($room->status)]) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <div class="laurin-video-frame">
                                <video id="localVideo" autoplay muted class="w-full h-full object-cover"></video>
                                <div class="laurin-video-label">
                                    <div class="text-sm font-semibold">{{ __('You') }}</div>
                                    <div class="text-xs uppercase tracking-wide text-indigo-200">{{ $yourRoleLabel }}</div>
                                </div>
                        </div>
                        
                        <div class="laurin-video-frame">
                                <video id="remoteVideo" autoplay class="w-full h-full object-cover"></video>
                                <div class="laurin-video-label">
                                    <div class="text-sm font-semibold">{{ $otherParticipant?->user?->name ?? __('Awaiting participant') }}</div>
                                    <div class="text-xs uppercase tracking-wide text-emerald-200">{{ $otherRoleLabel }}</div>
                                </div>
                        </div>
                    </div>

                    <div class="mb-6 flex justify-center gap-4">
                        <button id="muteBtn" class="laurin-call-button bg-white/10" type="button" aria-label="Toggle microphone" title="Toggle microphone">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9.383 3.076A1 1 0 0110 4v12a1 1 0 01-1.617.793L5.5 14H3a1 1 0 01-1-1V7a1 1 0 011-1h2.5l2.883-2.793a1 1 0 011.617.793zM12.293 7.293a1 1 0 011.414 0L15 8.586l1.293-1.293a1 1 0 111.414 1.414L16.414 10l1.293 1.293a1 1 0 01-1.414 1.414L15 11.414l-1.293 1.293a1 1 0 01-1.414-1.414L13.586 10l-1.293-1.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                        
                        <button id="videoBtn" class="laurin-call-button bg-white/10" type="button" aria-label="Toggle camera" title="Toggle camera">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path>
                            </svg>
                        </button>
                        
                        <button id="questionsToggleBtn" class="laurin-call-button bg-violet-600" type="button" aria-label="Show interview questions" title="Show interview questions" aria-expanded="false" aria-controls="questionDisplay">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                        
                        <button id="endCallBtn" class="laurin-call-button bg-red-600" type="button" aria-label="End call" title="End call">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="laurin-glass-tile mb-6 p-4">
                        <h3 class="mb-4 font-display text-xl font-bold">Interview Chat</h3>
                        
                        <div id="chatMessages" class="mb-4 h-64 overflow-y-auto rounded-3xl border border-white/12 bg-slate-950/32 p-4" role="log" aria-live="polite" aria-relevant="additions text">
                            <div class="text-center text-sm font-semibold text-white/60">
                                Chat messages will appear here...
                            </div>
                        </div>
                        
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <label for="chatInput" class="sr-only">Message</label>
                            <input type="text" id="chatInput" placeholder="Type your message..." 
                                   class="laurin-field flex-1 text-slate-900" autocomplete="off">
                            <button id="sendMessage" class="laurin-action" type="button">
                                Send
                            </button>
                        </div>
                    </div>

                    <div id="questionDisplay" class="laurin-glass-tile mb-6 p-4" style="display: none;">
                        <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                            <h3 class="font-display text-xl font-bold">
                                Interview Questions - {{ $room->interviewField->name }}
                                <span class="laurin-chip laurin-chip--blue normal-case">{{ __('Public Room') }}</span>
                            </h3>
                            <div class="flex flex-wrap items-center gap-3">
                                <span id="roundInfo" class="text-sm font-black text-purple-200">
                                    Round {{ $room->current_round }}/{{ $room->total_rounds }}
                                </span>
                                <span id="questionTimer" class="text-sm font-bold text-white/75">Time: 0s</span>
                                <span id="questionCounter" class="text-sm font-bold text-white/75">Question 1 of 5</span>
                                <span id="scoreDisplay" class="text-sm font-black text-blue-200">Score: 0/0 (0%)</span>
                            </div>
                        </div>
                        
                        <!-- Current Question -->
                        <div id="currentQuestion" class="laurin-tile mb-4 rounded-3xl p-4 text-slate-900">
                            <div class="text-center text-sm font-semibold text-slate-500">
                                Click "Start Questions" to begin
                            </div>
                        </div>
                        
                        <!-- Question Controls -->
                        <div class="flex flex-wrap justify-center gap-3">
                            <button id="startQuestionsBtn" type="button" class="laurin-action">
                                Start Questions
                            </button>
                            <button id="nextQuestionBtn" type="button" class="laurin-action" style="display: none;">
                                Next Question
                            </button>
                            <button id="endQuestionsBtn" type="button" class="laurin-danger" style="display: none;">
                                End Questions
                            </button>
                            <button id="switchRolesBtn" type="button" class="laurin-ghost" style="display: none;">
                                Switch Roles
                            </button>
                        </div>
                        
                        <!-- Question Progress -->
                        <div class="mt-4">
                            <div class="h-2 overflow-hidden rounded-full bg-white/15">
                                <div id="questionProgress" class="h-full rounded-full bg-gradient-to-r from-cyan-300 via-violet-300 to-fuchsia-300 transition-all duration-300" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <div id="connectionStatus" class="laurin-chip laurin-chip--glass">
                            <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2 animate-pulse"></div>
                            Requesting camera and microphone access...
                        </div>
                    </div>

                    <div id="permissionNotice" class="laurin-glass-tile mt-4 p-4 text-center" style="display: none;">
                        <p class="text-sm font-semibold text-blue-100">
                            <strong>Please allow camera and microphone access</strong><br>
                            Your browser will ask for permission to use your camera and microphone for the video call.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Room Info -->
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Current Question -->
                <div class="lg:col-span-2">
                    <div class="laurin-panel rounded-[2rem] p-6">
                            <h3 class="mb-4 font-display text-2xl font-bold text-slate-950">Current Question</h3>
                            <div id="questionCard" class="laurin-empty rounded-3xl p-6">
                                <p class="font-semibold text-slate-700">Waiting for interview to start...</p>
                            </div>
                    </div>
                </div>

                <!-- Room Info -->
                <div class="laurin-panel rounded-[2rem] p-6">
                        <h3 class="mb-4 font-display text-2xl font-bold text-slate-950">Room Details</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-black uppercase tracking-[0.18em] text-slate-400">Room:</span>
                                <p class="font-bold text-slate-950">{{ $room->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm font-black uppercase tracking-[0.18em] text-slate-400">Field:</span>
                                <p class="font-bold text-slate-950">{{ $room->interviewField->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm font-black uppercase tracking-[0.18em] text-slate-400">Code:</span>
                                <p class="font-bold text-slate-950">{{ $room->room_code }}</p>
                            </div>
                            <div>
                                <span class="text-sm font-black uppercase tracking-[0.18em] text-slate-400">Participants:</span>
                                <p class="font-bold text-slate-950">{{ $room->current_participants }}/{{ $room->max_participants }}</p>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Realtime Echo and Pusher -->
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>
    
    <!-- WebRTC Script -->
    <script>
        class PublicVideoCallManager {
            constructor() {
                this.localStream = null;
                this.peerConnection = null;
                this.isMuted = false;
                this.isVideoOn = true;
                this.roomId = '{{ $room->id }}';
                this.userId = '{{ auth()->id() }}';
                this.roomCode = '{{ $room->room_code }}';
                this.echo = null;
                this.questionsVisible = false;
                this.currentQuestionIndex = 0;
                this.questions = [];
                this.questionTimer = null;
                this.timeRemaining = 0;
                this.answers = [];
                this.score = { correct: 0, total: 0, percentage: 0 };
                this.currentRound = {{ $room->current_round }};
                this.totalRounds = {{ $room->total_rounds }};
                this.userRole = '{{ $userRole }}';
                this.roundCompleted = false;
                this.lastMessageId = 0;
                this.chatPollingInterval = null;
                
                this.initializeCall();
            }

            notify(message, tone = 'info') {
                const rail = document.getElementById('callToastRail');
                if (!rail) return;

                const styles = ['info', 'success', 'warning', 'danger'];
                const toneClass = styles.includes(tone) ? tone : 'info';

                const toast = document.createElement('div');
                toast.className = `laurin-toast laurin-toast--${toneClass}`;
                toast.setAttribute('role', toneClass === 'danger' ? 'alert' : 'status');

                const content = document.createElement('div');
                content.className = 'flex items-start gap-3';

                const dot = document.createElement('span');
                dot.className = 'mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-current opacity-80';

                const text = document.createElement('p');
                text.className = 'leading-6';
                text.textContent = message;

                const dismiss = document.createElement('button');
                dismiss.type = 'button';
                dismiss.className = '-me-2 ms-auto inline-flex min-h-11 min-w-11 items-center justify-center rounded-full text-lg leading-none opacity-70 transition hover:bg-black/5 hover:opacity-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-current/20';
                dismiss.setAttribute('aria-label', 'Dismiss notification');
                dismiss.textContent = '×';
                dismiss.addEventListener('click', () => toast.remove());

                content.append(dot, text, dismiss);
                toast.appendChild(content);
                rail.appendChild(toast);

                setTimeout(() => {
                    toast.classList.add('opacity-0', 'transition', 'duration-300');
                    setTimeout(() => toast.remove(), 320);
                }, 4200);
            }

            confirmRoleSwitch(nextRole) {
                const dialog = document.getElementById('roleSwitchDialog');
                const message = document.getElementById('roleSwitchMessage');
                const cancel = document.getElementById('cancelRoleSwitch');
                const confirm = document.getElementById('confirmRoleSwitch');

                if (!dialog || !message || !cancel || !confirm) {
                    return Promise.resolve(false);
                }

                message.textContent = `The next round will make you the ${nextRole}. Your current round score stays saved.`;
                dialog.classList.remove('hidden');
                dialog.classList.add('flex');

                return new Promise((resolve) => {
                    const close = (value) => {
                        dialog.classList.add('hidden');
                        dialog.classList.remove('flex');
                        cancel.removeEventListener('click', onCancel);
                        confirm.removeEventListener('click', onConfirm);
                        dialog.removeEventListener('click', onBackdrop);
                        resolve(value);
                    };
                    const onCancel = () => close(false);
                    const onConfirm = () => close(true);
                    const onBackdrop = (event) => {
                        if (event.target === dialog) close(false);
                    };

                    cancel.addEventListener('click', onCancel);
                    confirm.addEventListener('click', onConfirm);
                    dialog.addEventListener('click', onBackdrop);
                });
            }

            async initializeCall() {
                // Always initialize chat and questions, regardless of media access
                this.initializeChat();
                this.initializeQuestions();
                
                try {
                    // Show permission notice
                    document.getElementById('permissionNotice').style.display = 'block';
                    
                    // Get user media
                    this.localStream = await navigator.mediaDevices.getUserMedia({
                        video: { 
                            width: { ideal: 1280 },
                            height: { ideal: 720 },
                            facingMode: 'user'
                        },
                        audio: {
                            echoCancellation: true,
                            noiseSuppression: true
                        }
                    });
                    
                    // Hide permission notice
                    document.getElementById('permissionNotice').style.display = 'none';
                    
                    // Set the local video stream
                    const localVideo = document.getElementById('localVideo');
                    localVideo.srcObject = this.localStream;
                    localVideo.muted = true;
                    
                    // Update UI
                    this.updateConnectionStatus('Camera and microphone ready', 'green');
                    
                    // Simulate remote connection after 3 seconds
                    setTimeout(() => {
                        this.simulateRemoteConnection();
                    }, 3000);
                    
                } catch (error) {
                    this.updateConnectionStatus('Error accessing camera/microphone', 'red');
                    // Hide permission notice even on error
                    document.getElementById('permissionNotice').style.display = 'none';
                }
            }

            simulateRemoteConnection() {
                const remoteVideo = document.getElementById('remoteVideo');
                remoteVideo.style.background = 'linear-gradient(135deg, #0f172a 0%, #7c3aed 52%, #14b8a6 100%)';
                remoteVideo.innerHTML = '<div class="flex items-center justify-center h-full text-white text-2xl">Other Participant Connected</div>';
                this.updateConnectionStatus('Connected to other participant', 'green');
            }

            // Chat functionality
            initializeChat() {
                const chatInput = document.getElementById('chatInput');
                const sendButton = document.getElementById('sendMessage');

                if (!chatInput || !sendButton) {
                    return;
                }

                // Ensure inputs are enabled
                chatInput.disabled = false;
                sendButton.disabled = false;

                const sendMessage = () => {
                    const message = chatInput.value.trim();
                    if (message) {
                        this.sendChatMessage(message);
                        chatInput.value = '';
                    }
                };

                sendButton.addEventListener('click', sendMessage);
                chatInput.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        sendMessage();
                    }
                });

                // Load existing messages
                this.loadExistingMessages().then(() => {
                    this.setupChatSubscriptions();
                }).catch(error => {
                    // Still set up subscriptions even if loading fails
                    this.setupChatSubscriptions();
                });
            }

            sendChatMessage(message) {
                if (!message || !message.trim()) {
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const chatInput = document.getElementById('chatInput');
                const sendButton = document.getElementById('sendMessage');

                if (!csrfToken) {
                    this.notify('Security token missing. Please refresh the page.', 'danger');
                    return;
                }

                if (chatInput) chatInput.disabled = true;
                if (sendButton) sendButton.disabled = true;

                fetch(`/public-rooms/${this.roomId}/chat/send`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ message: message.trim() })
                })
                .then(async (response) => {
                    let data = null;
                    const responseText = await response.text();
                    
                    try {
                        data = JSON.parse(responseText);
                    } catch (error) {
                        throw new Error('Invalid response from server');
                    }

                    if (!response.ok) {
                        const errorMessage = data?.message || data?.error || `HTTP error! status: ${response.status}`;
                        throw new Error(errorMessage);
                    }

                    if (!data || data.status !== 'success') {
                        const errorMessage = data?.message || 'Something went wrong';
                        throw new Error(errorMessage);
                    }

                    const isOwn = Number(data.user_id) === Number(this.userId);
                    this.addChatMessage(data.sender || 'You', data.message, isOwn);
                    this.lastMessageId = Math.max(this.lastMessageId || 0, data.id || 0);
                })
                .catch(error => {
                    this.notify('Failed to send message: ' + (error.message || 'Something went wrong'), 'danger');
                })
                .finally(() => {
                    if (chatInput) {
                        chatInput.disabled = false;
                        chatInput.focus();
                    }
                    if (sendButton) sendButton.disabled = false;
                });
            }

            addChatMessage(sender, message, isOwn = false) {
                const chatMessages = document.getElementById('chatMessages');
                
                if (!chatMessages) {
                    return;
                }

                if (chatMessages.children.length === 1 && chatMessages.children[0].textContent.includes('Chat messages will appear here')) {
                    chatMessages.innerHTML = '';
                }

                const messageDiv = document.createElement('div');
                messageDiv.className = `mb-4 flex ${isOwn ? 'justify-end' : 'justify-start'}`;
                
                const messageContent = document.createElement('div');
                messageContent.className = `max-w-[min(78%,32rem)] rounded-3xl px-4 py-3 text-sm font-semibold leading-6 shadow-sm ${
                    isOwn 
                        ? 'bg-slate-950 text-white' 
                        : 'border border-slate-200 bg-white text-slate-900'
                }`;
                
                messageContent.innerHTML = `
                    <div class="mb-1 text-xs font-black uppercase tracking-[0.16em] opacity-60">${sender}</div>
                    <div>${message}</div>
                `;
                
                messageDiv.appendChild(messageContent);
                chatMessages.appendChild(messageDiv);
                
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            async loadExistingMessages() {
                try {
                    const response = await fetch(`/public-rooms/${this.roomId}/chat/messages`);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const messages = await response.json();
                    
                    if (messages && messages.length > 0) {
                        messages.forEach(message => {
                            const isOwn = Number(message.user_id) === Number(this.userId);
                            this.addChatMessage(message.sender, message.message, isOwn);
                            this.lastMessageId = Math.max(this.lastMessageId || 0, message.id || 0);
                        });
                    }
                } catch (error) {
                }
            }

            setupChatSubscriptions() {
                if (window.Echo) {
                    try {
                        const channel = window.Echo.private(`public-room.${this.roomId}`);
                        
                        channel.listen('.chat-message', (event) => {
                            this.handleIncomingChat(event);
                        });
                        
                        channel.error((error) => {
                        });
                    } catch (error) {
                    }
                }
                
                // Always start polling as a fallback (runs every 3 seconds)
                this.startChatPollingFallback();
            }

            handleIncomingChat(event) {
                if (!event) {
                    return;
                }

                const senderId = Number(event.user_id ?? event.userId ?? 0);
                const messageId = Number(event.id ?? 0);
                const isOwn = senderId === Number(this.userId);

                if (messageId > (this.lastMessageId || 0)) {
                    this.addChatMessage(event.sender || 'Participant', event.message || '', isOwn);
                    this.lastMessageId = Math.max(this.lastMessageId || 0, messageId);
                }
            }

            startChatPollingFallback() {
                if (this.chatPollingInterval) {
                    clearInterval(this.chatPollingInterval);
                }

                // Poll every 3 seconds for new messages
                this.chatPollingInterval = setInterval(() => {
                    this.checkForChatMessages();
                }, 3000);
            }

            checkForChatMessages() {
                fetch(`/public-rooms/${this.roomId}/chat/messages`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(messages => {
                        if (!messages || !Array.isArray(messages)) {
                            return;
                        }

                        messages.forEach(message => {
                            const messageId = Number(message.id || 0);
                            const senderId = Number(message.user_id || 0);
                            const isOwn = senderId === Number(this.userId);

                            // Only process messages we haven't seen yet
                            if (messageId > (this.lastMessageId || 0)) {
                                // Add all new messages, whether from us or others
                                // (we might have missed our own if page was reloaded)
                                this.addChatMessage(message.sender || 'Participant', message.message || '', isOwn);
                                this.lastMessageId = Math.max(this.lastMessageId || 0, messageId);
                            }
                        });
                    })
                    .catch(() => {});
            }

            // Question functionality
            initializeQuestions() {
                this.loadQuestions();
            }

            async loadQuestions() {
                try {
                    const response = await fetch(`/public-rooms/{{ $room->id }}/questions`);
                    if (response.ok) {
                        this.questions = await response.json();
                    }
                } catch (error) {
                }
            }

            toggleQuestions() {
                const questionDisplay = document.getElementById('questionDisplay');
                const questionsToggleBtn = document.getElementById('questionsToggleBtn');
                
                this.questionsVisible = !this.questionsVisible;
                
                if (this.questionsVisible) {
                    questionDisplay.style.display = 'block';
                    questionsToggleBtn.setAttribute('aria-expanded', 'true');
                    questionsToggleBtn.setAttribute('aria-label', 'Hide interview questions');
                    questionsToggleBtn.setAttribute('title', 'Hide interview questions');
                    questionsToggleBtn.innerHTML = 'Hide Questions';
                    questionsToggleBtn.classList.remove('bg-violet-600', 'hover:bg-violet-700');
                    questionsToggleBtn.classList.add('bg-slate-800', 'hover:bg-slate-950');
                } else {
                    questionDisplay.style.display = 'none';
                    questionsToggleBtn.setAttribute('aria-expanded', 'false');
                    questionsToggleBtn.setAttribute('aria-label', 'Show interview questions');
                    questionsToggleBtn.setAttribute('title', 'Show interview questions');
                    questionsToggleBtn.innerHTML = 'Show Questions';
                    questionsToggleBtn.classList.remove('bg-slate-800', 'hover:bg-slate-950');
                    questionsToggleBtn.classList.add('bg-violet-600', 'hover:bg-violet-700');
                }
            }

            startQuestions() {
                if (this.questions.length === 0) {
                    this.notify('No questions available for this interview field.', 'warning');
                    return;
                }
                
                this.currentQuestionIndex = 0;
                this.showCurrentQuestion();
                this.startQuestionTimer();
                this.updateQuestionControls();
            }

            showCurrentQuestion() {
                const currentQuestion = this.questions[this.currentQuestionIndex];
                const questionDisplay = document.getElementById('currentQuestion');
                const questionCounter = document.getElementById('questionCounter');
                const questionProgress = document.getElementById('questionProgress');
                
                questionDisplay.innerHTML = `
                    <div class="mb-4">
                        <h4 class="mb-2 font-display text-2xl font-bold text-slate-950">${currentQuestion.question}</h4>
                        <div class="mb-4 text-sm font-semibold text-slate-500">
                            Difficulty: ${currentQuestion.difficulty_level} | Time: ${currentQuestion.time_limit_seconds}s
                        </div>
                    </div>
                    <div class="space-y-3">
                        ${currentQuestion.options.map((option, index) => `
                            <button type="button" class="answer-option laurin-answer-option group" data-answer="${index}">
                                <div class="flex items-center">
                                    <div class="laurin-answer-option-marker">
                                        ${String.fromCharCode(65 + index)}
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm font-bold text-slate-950">${option}</p>
                                    </div>
                                </div>
                            </button>
                        `).join('')}
                    </div>
                `;
                
                questionCounter.textContent = `Question ${this.currentQuestionIndex + 1} of ${this.questions.length}`;
                questionProgress.style.width = `${((this.currentQuestionIndex + 1) / this.questions.length) * 100}%`;
                
                // Add click handlers for answer options
                questionDisplay.querySelectorAll('.answer-option').forEach(button => {
                    button.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        const answerIndex = button.dataset.answer || e.currentTarget.dataset.answer;
                        this.selectAnswer(answerIndex, button);
                    });
                });
            }

            selectAnswer(answerIndex, targetElement) {
                const currentQuestion = this.questions[this.currentQuestionIndex];
                
                // Convert both to numbers for proper comparison
                const selectedAnswerNum = Number(answerIndex);
                const correctAnswerNum = Number(currentQuestion.correct_answer);
                const isCorrect = selectedAnswerNum === correctAnswerNum;
                
                this.answers.push({
                    questionId: currentQuestion.id,
                    question: currentQuestion.question,
                    selectedAnswer: selectedAnswerNum,
                    correctAnswer: correctAnswerNum,
                    isCorrect: isCorrect,
                    timeRemaining: this.timeRemaining,
                    difficulty: currentQuestion.difficulty_level,
                    timestamp: new Date().toISOString()
                });
                
                this.score.total++;
                if (isCorrect) {
                    this.score.correct++;
                }
                this.score.percentage = Math.round((this.score.correct / this.score.total) * 100);
                
                this.updateScoreDisplay();
                
                // Disable all answer buttons
                document.querySelectorAll('.answer-option').forEach(btn => {
                    btn.disabled = true;
                    btn.classList.add('cursor-not-allowed', 'opacity-75');
                });
                
                // Highlight selected answer
                targetElement.classList.add('bg-violet-50', 'border-violet-500', 'ring-4', 'ring-violet-100');
                targetElement.classList.remove('border-slate-200');
                
                // Show feedback
                this.showAnswerFeedback(selectedAnswerNum, isCorrect);
                
                // Auto-advance after showing feedback
                setTimeout(() => {
                    this.nextQuestion();
                }, 3000);
            }

            showAnswerFeedback(selectedIndex, isCorrect) {
                // Use the isCorrect value passed from selectAnswer to ensure consistency
                const correctIndex = Number(this.questions[this.currentQuestionIndex].correct_answer);
                if (typeof isCorrect === 'undefined') {
                    const selectedNum = Number(selectedIndex);
                    isCorrect = selectedNum === correctIndex;
                }
                
                const feedbackDiv = document.createElement('div');
                feedbackDiv.className = `laurin-callout mt-4 p-4 ${isCorrect ? 'laurin-callout--success' : 'laurin-callout--danger'}`;
                feedbackDiv.innerHTML = `
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            ${isCorrect ? 
                                '<svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' :
                                '<svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>'
                            }
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-black ${isCorrect ? 'text-emerald-800' : 'text-red-800'}">
                                ${isCorrect ? 'Correct!' : 'Incorrect!'}
                            </p>
                            <p class="text-sm font-semibold ${isCorrect ? 'text-emerald-700' : 'text-red-700'}">
                                ${this.questions[this.currentQuestionIndex].explanation || 'No explanation provided.'}
                            </p>
                        </div>
                    </div>
                `;
                
                document.getElementById('currentQuestion').appendChild(feedbackDiv);
            }

            startQuestionTimer() {
                const timeLimit = this.questions[this.currentQuestionIndex].time_limit_seconds;
                this.timeRemaining = timeLimit;
                
                this.questionTimer = setInterval(() => {
                    this.timeRemaining--;
                    document.getElementById('questionTimer').textContent = `Time: ${this.timeRemaining}s`;
                    
                    if (this.timeRemaining <= 0) {
                        clearInterval(this.questionTimer);
                        this.handleTimeout();
                    }
                }, 1000);
            }

            handleTimeout() {
                this.answers.push({
                    questionId: this.questions[this.currentQuestionIndex].id,
                    question: this.questions[this.currentQuestionIndex].question,
                    selectedAnswer: null,
                    correctAnswer: this.questions[this.currentQuestionIndex].correct_answer,
                    isCorrect: false,
                    timeRemaining: 0,
                    difficulty: this.questions[this.currentQuestionIndex].difficulty_level,
                    timestamp: new Date().toISOString(),
                    timeout: true
                });
                
                this.score.total++;
                this.score.percentage = Math.round((this.score.correct / this.score.total) * 100);
                
                this.updateScoreDisplay();
                this.showTimeoutMessage();
                
                setTimeout(() => {
                    this.nextQuestion();
                }, 2000);
            }

            showTimeoutMessage() {
                const timeoutDiv = document.createElement('div');
                timeoutDiv.className = 'mt-4 rounded-3xl border-2 border-amber-200 bg-amber-50 p-4';
                timeoutDiv.innerHTML = `
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-bold text-yellow-800">Time's Up!</p>
                            <p class="text-sm text-yellow-700">No answer was selected within the time limit.</p>
                        </div>
                    </div>
                `;
                
                document.getElementById('currentQuestion').appendChild(timeoutDiv);
            }

            nextQuestion() {
                if (this.questionTimer) {
                    clearInterval(this.questionTimer);
                }
                
                this.currentQuestionIndex++;
                
                if (this.currentQuestionIndex < this.questions.length) {
                    this.showCurrentQuestion();
                    this.startQuestionTimer();
                } else {
                    this.endQuestions();
                }
                
                this.updateQuestionControls();
            }

            updateScoreDisplay() {
                const scoreDisplay = document.getElementById('scoreDisplay');
                scoreDisplay.textContent = `Score: ${this.score.correct}/${this.score.total} (${this.score.percentage}%)`;
                
                if (this.score.percentage >= 80) {
                    scoreDisplay.className = 'text-sm font-semibold text-green-600';
                } else if (this.score.percentage >= 60) {
                    scoreDisplay.className = 'text-sm font-semibold text-yellow-600';
                } else {
                    scoreDisplay.className = 'text-sm font-semibold text-red-600';
                }
            }

            endQuestions() {
                if (this.questionTimer) {
                    clearInterval(this.questionTimer);
                }
                
                this.roundCompleted = true;
                this.showFinalResults();
                this.updateQuestionControls();
            }

            async switchRoles() {
                if (this.userRole !== 'interviewer') {
                    this.notify('Only the interviewer can switch roles after finishing the round.', 'warning');
                    return;
                }

                if (!this.roundCompleted) {
                    this.notify('Please complete the current round before switching roles.', 'warning');
                    return;
                }

                if (this.currentRound >= this.totalRounds) {
                    this.notify('All rounds have been completed.', 'success');
                    return;
                }

                const nextRole = this.userRole === 'interviewer' ? 'interviewee' : 'interviewer';
                if (await this.confirmRoleSwitch(nextRole)) {
                    fetch(`/public-rooms/${this.roomId}/switch-roles`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify({ source: 'video-call' })
                    })
                    .then(async response => {
                        let data = null;
                        try {
                            data = await response.json();
                        } catch (error) {
                            // ignore JSON parse errors
                        }

                        if (!response.ok || !data || !data.success) {
                            const message = data?.message || 'Something went wrong';
                            this.notify('Error switching roles: ' + message, 'danger');
                            return;
                        }

                        window.location.reload();
                    })
                    .catch(error => {
                        this.notify('Error switching roles. Please try again.', 'danger');
                    });
                }
            }

            showFinalResults() {
                const resultsHtml = `
                    <div class="text-center">
                        <div class="mb-6">
                            <h4 class="mb-2 font-display text-3xl font-bold text-slate-950">Interview Questions Completed</h4>
                            <div class="font-display text-6xl font-bold ${this.score.percentage >= 80 ? 'text-emerald-600' : this.score.percentage >= 60 ? 'text-amber-600' : 'text-red-600'}">
                                ${this.score.percentage}%
                            </div>
                            <p class="mt-2 text-lg font-semibold text-slate-500">
                                ${this.score.correct} out of ${this.score.total} questions correct
                            </p>
                        </div>
                        <div class="grid gap-4 md:grid-cols-3">
                            <div class="laurin-metric laurin-metric--emerald">
                                <div class="font-display text-3xl font-bold text-emerald-700">${this.score.correct}</div>
                                <div class="text-sm font-black uppercase text-emerald-700">Correct</div>
                            </div>
                            <div class="laurin-metric laurin-metric--amber">
                                <div class="font-display text-3xl font-bold text-amber-700">${this.score.total - this.score.correct}</div>
                                <div class="text-sm font-black uppercase text-amber-700">Review</div>
                            </div>
                            <div class="laurin-metric laurin-metric--violet">
                                <div class="font-display text-3xl font-bold text-violet-700">${this.currentRound}/${this.totalRounds}</div>
                                <div class="text-sm font-black uppercase text-violet-700">Round</div>
                            </div>
                        </div>
                    </div>
                `;
                
                document.getElementById('currentQuestion').innerHTML = resultsHtml;
            }

            updateQuestionControls() {
                const startBtn = document.getElementById('startQuestionsBtn');
                const nextBtn = document.getElementById('nextQuestionBtn');
                const endBtn = document.getElementById('endQuestionsBtn');
                const switchBtn = document.getElementById('switchRolesBtn');
                
                if (this.currentQuestionIndex === 0) {
                    startBtn.style.display = this.userRole === 'interviewer' ? 'inline-block' : 'none';
                    nextBtn.style.display = 'none';
                    endBtn.style.display = 'none';
                    switchBtn.style.display = 'none';
                } else if (this.currentQuestionIndex < this.questions.length) {
                    startBtn.style.display = 'none';
                    nextBtn.style.display = this.userRole === 'interviewer' ? 'inline-block' : 'none';
                    endBtn.style.display = this.userRole === 'interviewer' ? 'inline-block' : 'none';
                    switchBtn.style.display = 'none';
                } else {
                    startBtn.style.display = 'none';
                    nextBtn.style.display = 'none';
                    endBtn.style.display = this.userRole === 'interviewer' ? 'inline-block' : 'none';
                    
                    // Show role switching button if round is completed and more rounds available
                    if (this.roundCompleted && this.currentRound < this.totalRounds && this.userRole === 'interviewer') {
                        switchBtn.style.display = 'inline-block';
                    } else {
                        switchBtn.style.display = 'none';
                    }
                }
            }

            toggleMute() {
                this.isMuted = !this.isMuted;
                if (this.localStream) {
                    this.localStream.getAudioTracks().forEach(track => {
                        track.enabled = !this.isMuted;
                    });
                }
                this.updateMuteButton();
            }

            toggleVideo() {
                this.isVideoOn = !this.isVideoOn;
                if (this.localStream) {
                    this.localStream.getVideoTracks().forEach(track => {
                        track.enabled = this.isVideoOn;
                    });
                }
                this.updateVideoButton();
            }

            updateMuteButton() {
                const btn = document.getElementById('muteBtn');
                btn.className = this.isMuted ? 
                    'laurin-call-button bg-red-600' :
                    'laurin-call-button bg-white/10';
            }

            updateVideoButton() {
                const btn = document.getElementById('videoBtn');
                btn.className = this.isVideoOn ? 
                    'laurin-call-button bg-white/10' :
                    'laurin-call-button bg-red-600';
            }

            updateConnectionStatus(message, color) {
                const status = document.getElementById('connectionStatus');
                if (!status) {
                    return;
                }

                const pulseClass = color === 'green' ? '' : ' animate-pulse';
                status.innerHTML = `
                    <div class="w-2 h-2 bg-${color}-500 rounded-full mr-2${pulseClass}"></div>
                    ${message}
                `;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const manager = new PublicVideoCallManager();

            const questionsToggleBtn = document.getElementById('questionsToggleBtn');
            if (questionsToggleBtn) {
                questionsToggleBtn.addEventListener('click', () => manager.toggleQuestions());
            }

            const startQuestionsBtn = document.getElementById('startQuestionsBtn');
            if (startQuestionsBtn) {
                startQuestionsBtn.addEventListener('click', () => manager.startQuestions());
            }

            const nextQuestionBtn = document.getElementById('nextQuestionBtn');
            if (nextQuestionBtn) {
                nextQuestionBtn.addEventListener('click', () => manager.nextQuestion());
            }

            const endQuestionsBtn = document.getElementById('endQuestionsBtn');
            if (endQuestionsBtn) {
                endQuestionsBtn.addEventListener('click', () => manager.endQuestions());
            }

            const switchRolesBtn = document.getElementById('switchRolesBtn');
            if (switchRolesBtn) {
                switchRolesBtn.addEventListener('click', () => manager.switchRoles());
            }

            const muteBtn = document.getElementById('muteBtn');
            if (muteBtn) {
                muteBtn.addEventListener('click', () => manager.toggleMute());
            }

            const videoBtn = document.getElementById('videoBtn');
            if (videoBtn) {
                videoBtn.addEventListener('click', () => manager.toggleVideo());
            }

            const endCallBtn = document.getElementById('endCallBtn');
            if (endCallBtn) {
                endCallBtn.addEventListener('click', () => {
                    window.location.href = '{{ route('public-rooms.show', $room) }}';
                });
            }
        });
    </script>
</x-app-layout>
