<x-app-layout>
    @php
        $isInterviewer = $interview->isInterviewer();
        $yourRole = $isInterviewer ? __('Interviewer') : __('Interviewee');
        $otherRole = $isInterviewer ? __('Interviewee') : __('Interviewer');
        $otherParticipant = $isInterviewer ? $interview->interviewee : $interview->interviewer;
    @endphp
    <x-slot name="header">
        <div>
            <p class="laurin-kicker">Live interview</p>
            <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">
                {{ __('Interview Session') }} - {{ $interview->interviewField->name }}
            </h1>
        </div>
    </x-slot>

    <div class="laurin-page">
        <div id="callToastRail" class="laurin-toast-rail" aria-live="polite" aria-atomic="true"></div>
        <div class="mx-auto max-w-7xl">
            <div class="laurin-live-stage p-5 sm:p-6">
                <div class="laurin-live-surface">
                    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="laurin-chip laurin-chip--glass">
                                <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                                <span class="text-sm font-semibold">{{ Auth::user()->name }}</span>
                                <span class="text-xs uppercase tracking-wide text-blue-200">{{ $yourRole }}</span>
                            </div>
                            <svg class="h-5 w-5 text-white/45" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h11m0 0l-3-3m3 3l-3 3M17 17H6m0 0l3 3m-3-3l3-3" />
                            </svg>
                            <div class="laurin-chip laurin-chip--glass">
                                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                <span class="text-sm font-semibold">{{ $otherParticipant->name }}</span>
                                <span class="text-xs uppercase tracking-wide text-emerald-200">{{ $otherRole }}</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="laurin-chip laurin-chip--glass">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2M12 22a10 10 0 100-20 10 10 0 000 20z" />
                                </svg>
                                {{ __('Started at:') }} {{ optional($interview->started_at)->format('M j, g:i A') ?? __('Pending') }}
                            </span>
                            <span @class([
                                    'laurin-chip',
                                    'border-emerald-300/25 bg-emerald-300/15 text-emerald-100' => $interview->status === 'active',
                                    'border-amber-300/25 bg-amber-300/15 text-amber-100' => $interview->status !== 'active',
                                ])>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 18h2m4 0h2m4 0h4M5 14a11 11 0 0114 0M8 10a6 6 0 018 0" />
                                </svg>
                                {{ __('Status: :status', ['status' => ucfirst($interview->status)]) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <div class="laurin-video-frame">
                                <video id="localVideo" autoplay muted class="w-full h-full object-cover"></video>
                                <div class="laurin-video-label">
                                    <div class="text-sm font-semibold">{{ __('You') }}</div>
                                    <div class="text-xs uppercase tracking-wide text-blue-200">{{ $yourRole }}</div>
                                </div>
                        </div>
                        
                        <div class="laurin-video-frame">
                                <video id="remoteVideo" autoplay class="w-full h-full object-cover"></video>
                                <div class="laurin-video-label">
                                    <div class="text-sm font-semibold">{{ $otherParticipant->name }}</div>
                                    <div class="text-xs uppercase tracking-wide text-emerald-200">{{ $otherRole }}</div>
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
                                Interview Questions
                                @if($interview->isInterviewer())
                                    <span class="laurin-chip laurin-chip--blue normal-case">{{ __('You are the Interviewer') }}</span>
                                @else
                                    <span class="laurin-chip laurin-chip--emerald normal-case">{{ __('You are the Candidate') }}</span>
                                @endif
                            </h3>
                            <div class="flex flex-wrap items-center gap-3">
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
                            @if($interview->isInterviewer())
                                <!-- Interviewer Controls -->
                                <button id="startQuestionsBtn" type="button" class="laurin-action">
                                    Start Questions
                                </button>
                                <button id="nextQuestionBtn" type="button" class="laurin-action" style="display: none;">
                                    Next Question
                                </button>
                                <button id="endQuestionsBtn" type="button" class="laurin-danger" style="display: none;">
                                    End Questions
                                </button>
                            @else
                                <!-- Candidate Controls -->
                                <div class="text-center text-sm font-semibold text-slate-500">
                                    <p>Wait for the interviewer to start the questions...</p>
                                </div>
                            @endif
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

            <!-- Question Panel (Side by side with video) -->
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

                <!-- Interview Info -->
                <div class="laurin-panel rounded-[2rem] p-6">
                        <h3 class="mb-4 font-display text-2xl font-bold text-slate-950">Interview Details</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-black uppercase tracking-[0.18em] text-slate-400">Field:</span>
                                <p class="font-bold text-slate-950">{{ $interview->interviewField->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm font-black uppercase tracking-[0.18em] text-slate-400">Interviewee:</span>
                                <p class="font-bold text-slate-950">{{ $interview->interviewee->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-slate-500">Status:</span>
                                <span class="laurin-chip laurin-chip--emerald">
                                    {{ ucfirst($interview->status) }}
                                </span>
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
        class VideoCallManager {
            constructor() {
                this.localStream = null;
                this.peerConnection = null;
                this.isMuted = false;
                this.isVideoOn = true;
                this.roomId = '{{ $interview->id }}';
                this.userId = '{{ auth()->id() }}';
                this.otherUserId = null;
                this.echo = null;
                this.userRole = '{{ $interview->getUserRole() }}';
                this.isInterviewer = this.userRole === 'interviewer';
                this.isInterviewee = this.userRole === 'interviewee';
                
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

            async initializeCall() {
                try {
                    // Show permission notice
                    document.getElementById('permissionNotice').style.display = 'block';
                    
                    // Check if getUserMedia is supported
                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        throw new Error('getUserMedia is not supported in this browser');
                    }

                    // Get user media with better error handling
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
                    localVideo.muted = true; // Mute local video to prevent echo
                    
                    // Initialize Echo for real-time communication
                    this.initializeEcho();
                    
                    // Initialize WebRTC peer connection
                    this.setupPeerConnection();
                    
                    // Update UI
                    this.updateConnectionStatus('Camera and microphone ready', 'green');
                    
                } catch (error) {
                    let errorMessage = 'Error accessing camera/microphone';
                    
                    // Hide permission notice
                    document.getElementById('permissionNotice').style.display = 'none';
                    
                    if (error.name === 'NotAllowedError') {
                        errorMessage = 'Camera/microphone access denied. Please allow access and refresh the page.';
                    } else if (error.name === 'NotFoundError') {
                        errorMessage = 'No camera/microphone found. Please connect a camera and microphone.';
                    } else if (error.name === 'NotSupportedError') {
                        errorMessage = 'Camera/microphone not supported in this browser.';
                    }
                    
                    this.updateConnectionStatus(errorMessage, 'red');
                    
                    // Show a button to retry
                    this.showRetryButton();
                }
            }

            initializeEcho() {
                // For now, we'll use polling to simulate real-time communication
                // In production, use Echo with Pusher or WebSockets
                this.startPolling();
            }

            startPolling() {
                // Poll for new signals every 2 seconds
                setInterval(() => {
                    this.checkForSignals();
                }, 2000);
                
                // Poll for chat messages every 1 second
                setInterval(() => {
                    this.checkForChatMessages();
                }, 1000);
            }

            async checkForSignals() {
                try {
                    const response = await fetch(`/interviews/${this.roomId}/participants`);
                    const participants = await response.json();
                    
                    // Simulate receiving a signal from the other participant
                    if (participants.interviewer.id !== this.userId && participants.interviewer.is_online) {
                        this.simulateRemoteConnection();
                    } else if (participants.interviewee.id !== this.userId && participants.interviewee.is_online) {
                        this.simulateRemoteConnection();
                    }
                } catch (error) {
                    // The other participant may not be available yet.
                }
            }

            simulateRemoteConnection() {
                // Simulate remote video after 3 seconds
                setTimeout(() => {
                    const remoteVideo = document.getElementById('remoteVideo');
                    remoteVideo.style.background = 'linear-gradient(135deg, #0f172a 0%, #7c3aed 52%, #14b8a6 100%)';
                    remoteVideo.innerHTML = '<div class="flex items-center justify-center h-full text-white text-2xl">Remote User Connected</div>';
                    this.updateConnectionStatus('Connected to remote user', 'green');
                }, 3000);
            }

            // Chat functionality
            initializeChat() {
                const chatInput = document.getElementById('chatInput');
                const sendButton = document.getElementById('sendMessage');

                if (!chatInput || !sendButton) {
                    return;
                }

                // Send message function
                const sendMessage = () => {
                    const message = chatInput.value.trim();
                    if (message) {
                        this.sendChatMessage(message);
                        chatInput.value = '';
                    }
                };

                // Event listeners
                sendButton.addEventListener('click', sendMessage);
                chatInput.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        sendMessage();
                    }
                });

                // Load existing messages
                this.loadExistingMessages();
                
                // Start polling for new messages
                this.startChatPolling();
            }

            // Send chat message
            sendChatMessage(message) {
                // Send to server first
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                fetch(`/interviews/{{ $interview->id }}/chat/send`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || ''
                    },
                    body: JSON.stringify({
                        message: message
                    })
                }).then(response => {
                    if (!response.ok) {
                        return response.text().then(text => {
                            throw new Error(`HTTP error! status: ${response.status} - ${text}`);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    this.addChatMessage('{{ auth()->user()->name }}', message, true);
                }).catch(error => {
                    this.notify('Failed to send message: ' + error.message, 'danger');
                });
            }

            addChatMessage(sender, message, isOwn = false) {
                const chatMessages = document.getElementById('chatMessages');
                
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

            // Send chat signal via WebRTC
            sendChatSignal(message) {
                const signalData = {
                    type: 'chat',
                    message: message,
                    sender: '{{ auth()->user()->name }}',
                    timestamp: new Date().toISOString()
                };

                // Store in localStorage for cross-window communication
                const storageKey = `chat_{{ $interview->id }}`;
                const messages = JSON.parse(localStorage.getItem(storageKey) || '[]');
                messages.push({
                    sender: '{{ auth()->user()->name }}',
                    message: message,
                    timestamp: Date.now()
                });
                localStorage.setItem(storageKey, JSON.stringify(messages));

                // Send via Echo or polling
                this.sendSignal('chat', signalData);
            }

            // Handle incoming chat messages
            handleChatMessage(data) {
                if (data.sender !== '{{ auth()->user()->name }}') {
                    this.addChatMessage(data.sender, data.message, false);
                }
            }

            // Load existing messages from database
            loadExistingMessages() {
                fetch(`/interviews/{{ $interview->id }}/chat/messages`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(messages => {
                        messages.forEach(message => {
                            this.addChatMessage(message.sender, message.message, message.sender === '{{ auth()->user()->name }}');
                            this.lastMessageId = Math.max(this.lastMessageId || 0, message.id);
                        });
                    })
                    .catch(error => {
                    });
            }

            // Start polling for new messages
            startChatPolling() {
                setInterval(() => {
                    this.checkForChatMessages();
                }, 2000);
            }

            // Check for new messages from database
            checkForChatMessages() {
                fetch(`/interviews/{{ $interview->id }}/chat/messages`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(messages => {
                        const newMessages = messages.filter(msg => 
                            msg.id > (this.lastMessageId || 0) && msg.sender !== '{{ auth()->user()->name }}'
                        );
                        
                        newMessages.forEach(message => {
                            this.addChatMessage(message.sender, message.message, false);
                            this.lastMessageId = Math.max(this.lastMessageId || 0, message.id);
                        });
                    })
                    .catch(() => {});
            }

            setupPeerConnection() {
                const configuration = {
                    iceServers: [
                        { urls: 'stun:stun.l.google.com:19302' },
                        { urls: 'stun:stun1.l.google.com:19302' }
                    ]
                };

                this.peerConnection = new RTCPeerConnection(configuration);

                // Add local stream to peer connection
                this.localStream.getTracks().forEach(track => {
                    this.peerConnection.addTrack(track, this.localStream);
                });

                // Handle remote stream
                this.peerConnection.ontrack = (event) => {
                    const remoteVideo = document.getElementById('remoteVideo');
                    remoteVideo.srcObject = event.streams[0];
                };

                // Handle ICE candidates
                this.peerConnection.onicecandidate = (event) => {
                    if (event.candidate) {
                        this.sendSignal('ice-candidate', event.candidate);
                    }
                };

                // Handle connection state changes
                this.peerConnection.onconnectionstatechange = () => {
                    if (this.peerConnection.connectionState === 'connected') {
                        this.updateConnectionStatus('Connected to remote user', 'green');
                    }
                };
            }

            async handleSignalingMessage(event) {
                if (event.userId === this.userId) return; // Ignore our own signals

                const { type, data } = event;

                switch (type) {
                    case 'offer':
                        await this.handleOffer(data);
                        break;
                    case 'answer':
                        await this.handleAnswer(data);
                        break;
                    case 'ice-candidate':
                        await this.handleIceCandidate(data);
                        break;
                }
            }

            async handleOffer(offer) {
                await this.peerConnection.setRemoteDescription(offer);
                const answer = await this.peerConnection.createAnswer();
                await this.peerConnection.setLocalDescription(answer);
                this.sendSignal('answer', answer);
            }

            async handleAnswer(answer) {
                await this.peerConnection.setRemoteDescription(answer);
            }

            async handleIceCandidate(candidate) {
                await this.peerConnection.addIceCandidate(candidate);
            }

            async initiateCall() {
                const offer = await this.peerConnection.createOffer();
                await this.peerConnection.setLocalDescription(offer);
                this.sendSignal('offer', offer);
            }

            sendSignal(type, data) {
                fetch('{{ route("interviews.signal", $interview) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ type, data })
                });
            }

            updateConnectionStatus(message, color) {
                const status = document.getElementById('connectionStatus');
                status.innerHTML = `
                    <div class="w-2 h-2 bg-${color}-500 rounded-full mr-2 ${color === 'green' ? '' : 'animate-pulse'}"></div>
                    ${message}
                `;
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
                    'min-h-12 rounded-full bg-red-600 px-4 py-2 text-white shadow-lg shadow-red-500/20 transition hover:bg-red-700' :
                    'min-h-12 rounded-full bg-slate-800 px-4 py-2 text-white shadow-lg shadow-slate-950/20 transition hover:bg-slate-950';
            }

            updateVideoButton() {
                const btn = document.getElementById('videoBtn');
                btn.className = this.isVideoOn ? 
                    'min-h-12 rounded-full bg-slate-800 px-4 py-2 text-white shadow-lg shadow-slate-950/20 transition hover:bg-slate-950' :
                    'min-h-12 rounded-full bg-red-600 px-4 py-2 text-white shadow-lg shadow-red-500/20 transition hover:bg-red-700';
            }

            showRetryButton() {
                const status = document.getElementById('connectionStatus');
                status.innerHTML = `
                    <div class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></div>
                    <span id="errorMessage">Camera/microphone access failed</span>
                    <button type="button" onclick="location.reload()" class="laurin-action ml-4">
                        Retry
                    </button>
                `;
            }

            // Question Display Management
            initializeQuestions() {
                this.questionsVisible = false;
                this.currentQuestionIndex = 0;
                this.questions = [];
                this.questionTimer = null;
                this.timeRemaining = 0;
                this.currentQuestion = null;
                this.answers = []; // Track all answers
                this.score = { correct: 0, total: 0, percentage: 0 };
                
                // Load questions from the interview field
                this.loadQuestions();
            }

            async loadQuestions() {
                try {
                    const response = await fetch(`/interviews/{{ $interview->id }}/questions`);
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
                    questionsToggleBtn.innerHTML = `
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                        </svg>
                        Hide Questions
                    `;
                    questionsToggleBtn.classList.remove('bg-violet-600', 'hover:bg-violet-700');
                    questionsToggleBtn.classList.add('bg-slate-800', 'hover:bg-slate-950');
                } else {
                    questionDisplay.style.display = 'none';
                    questionsToggleBtn.setAttribute('aria-expanded', 'false');
                    questionsToggleBtn.setAttribute('aria-label', 'Show interview questions');
                    questionsToggleBtn.setAttribute('title', 'Show interview questions');
                    questionsToggleBtn.innerHTML = `
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                        </svg>
                        Show Questions
                    `;
                    questionsToggleBtn.classList.remove('bg-slate-800', 'hover:bg-slate-950');
                    questionsToggleBtn.classList.add('bg-violet-600', 'hover:bg-violet-700');
                    this.endQuestions();
                }
            }

            startQuestions() {
                // Only interviewers can start questions
                if (!this.isInterviewer) {
                    this.notify('Only the interviewer can start questions.', 'warning');
                    return;
                }
                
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
                this.currentQuestion = currentQuestion;
                const questionDisplay = document.getElementById('currentQuestion');
                const questionCounter = document.getElementById('questionCounter');
                const questionProgress = document.getElementById('questionProgress');

                const stepIndicatorsHtml = this.questions.map((question, index) => {
                    const answerRecord = this.answers.find(answer => answer.questionId === question.id);
                    let baseClass = 'bg-slate-300';

                    if (answerRecord) {
                        if (answerRecord.timeout) {
                            baseClass = 'bg-amber-500';
                        } else if (answerRecord.isCorrect) {
                            baseClass = 'bg-emerald-500';
                        } else {
                            baseClass = 'bg-red-500';
                        }
                    } else if (index === this.currentQuestionIndex) {
                        baseClass = 'bg-violet-600 animate-pulse';
                    } else if (index < this.currentQuestionIndex) {
                        baseClass = 'bg-violet-300';
                    }

                    return `<span class="w-2.5 h-2.5 rounded-full ${baseClass}"></span>`;
                }).join('');
                
                questionDisplay.innerHTML = `
                    <div class="mb-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="mb-1 font-display text-2xl font-bold text-slate-950">${currentQuestion.question}</h4>
                                <div class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">
                                    {{ __('Difficulty') }}: <span class="text-slate-700">${currentQuestion.difficulty_level}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <span id="questionInlineTimer" class="font-black text-violet-600">
                                    ${currentQuestion.time_limit_seconds}s
                                </span>
                                <div class="h-2 w-28 overflow-hidden rounded-full bg-violet-100">
                                    <div id="timeProgressBar" class="h-full rounded-full bg-violet-500 transition-all duration-200" style="width: 100%"></div>
                                </div>
                            </div>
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
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-slate-300 transition-colors group-hover:text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                                        </svg>
                                    </div>
                                </div>
                            </button>
                        `).join('')}
                    </div>
                    <div class="mt-6 grid gap-4 md:grid-cols-2" id="answerMeta">
                        <div>
                            <label for="confidenceSlider" class="flex items-center justify-between text-xs font-black uppercase tracking-[0.2em] text-slate-400">
                                <span>{{ __('Confidence Level') }}</span>
                                <span class="text-violet-600"><span id="confidenceValue">3</span> / 5</span>
                            </label>
                            <input type="range" min="1" max="5" value="3" id="confidenceSlider" class="mt-2 w-full accent-violet-600">
                        </div>
                        <div>
                            <label for="difficultySlider" class="flex items-center justify-between text-xs font-black uppercase tracking-[0.2em] text-slate-400">
                                <span>{{ __('Perceived Difficulty') }}</span>
                                <span class="text-fuchsia-600"><span id="difficultyValue">3</span> / 5</span>
                            </label>
                            <input type="range" min="1" max="5" value="3" id="difficultySlider" class="mt-2 w-full accent-fuchsia-600">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label for="answerNotes" class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">{{ __('Notes for the interviewer (optional)') }}</label>
                        <textarea id="answerNotes" rows="2" class="laurin-field mt-2 w-full resize-y text-sm text-slate-900" placeholder="{{ __('Add context about your answer or follow-up questions...') }}"></textarea>
                    </div>
                    <div class="flex items-center gap-2 mt-4" id="questionStepIndicators">
                        ${stepIndicatorsHtml}
                    </div>
                `;
                
                questionCounter.textContent = `Question ${this.currentQuestionIndex + 1} of ${this.questions.length}`;
                questionProgress.style.width = `${((this.currentQuestionIndex + 1) / this.questions.length) * 100}%`;
                
                // Add click handlers for answer options
                questionDisplay.querySelectorAll('.answer-option').forEach(button => {
                    button.addEventListener('click', () => this.selectAnswer(button.dataset.answer, button));
                });

                const confidenceSlider = document.getElementById('confidenceSlider');
                const confidenceValue = document.getElementById('confidenceValue');
                if (confidenceSlider && confidenceValue) {
                    confidenceSlider.addEventListener('input', () => {
                        confidenceValue.textContent = confidenceSlider.value;
                    });
                }

                const difficultySlider = document.getElementById('difficultySlider');
                const difficultyValue = document.getElementById('difficultyValue');
                if (difficultySlider && difficultyValue) {
                    difficultySlider.addEventListener('input', () => {
                        difficultyValue.textContent = difficultySlider.value;
                    });
                }
            }

            selectAnswer(answerIndex, targetElement) {
                // Prevent multiple selections
                if (this.currentQuestion.answered) {
                    return;
                }

                if (this.questionTimer) {
                    clearInterval(this.questionTimer);
                    this.questionTimer = null;
                }
                
                const currentQuestion = this.questions[this.currentQuestionIndex];
                // Convert both to numbers for proper comparison
                const selectedAnswerNum = Number(answerIndex);
                const correctAnswerNum = Number(currentQuestion.correct_answer);
                const isCorrect = selectedAnswerNum === correctAnswerNum;
                
                const confidenceSlider = document.getElementById('confidenceSlider');
                const difficultySlider = document.getElementById('difficultySlider');
                const notesField = document.getElementById('answerNotes');
                const confidenceLevel = confidenceSlider ? parseInt(confidenceSlider.value, 10) : null;
                const difficultyRating = difficultySlider ? parseInt(difficultySlider.value, 10) : null;
                const notes = notesField ? notesField.value.trim() : null;
                const timeTaken = Math.max(0, currentQuestion.time_limit_seconds - this.timeRemaining);
                
                // Track the answer
                const answerData = {
                    questionId: currentQuestion.id,
                    question: currentQuestion.question,
                    selectedAnswer: selectedAnswerNum,
                    correctAnswer: correctAnswerNum,
                    isCorrect: isCorrect,
                    timeRemaining: this.timeRemaining,
                    timeTaken: timeTaken,
                    difficulty: currentQuestion.difficulty_level,
                    timestamp: new Date().toISOString(),
                    confidence_level: confidenceLevel,
                    difficulty_rating: difficultyRating,
                    notes: notes,
                };
                
                this.answers.push(answerData);
                this.score.total++;
                if (isCorrect) {
                    this.score.correct++;
                }
                this.score.percentage = Math.round((this.score.correct / this.score.total) * 100);
                
                this.currentQuestion.answered = true;
                this.currentQuestion.selectedAnswer = answerIndex;
                this.currentQuestion.isCorrect = isCorrect;
                
                // Update score display and step status
                this.setStepIndicatorStatus(isCorrect ? 'correct' : 'incorrect');
                this.updateScoreDisplay();
                
                // Disable all answer buttons
                document.querySelectorAll('.answer-option').forEach(btn => {
                    btn.disabled = true;
                    btn.classList.add('cursor-not-allowed', 'opacity-75');
                });
                
                // Highlight selected answer
                targetElement.classList.add('bg-violet-50', 'border-violet-500', 'ring-4', 'ring-violet-100');
                targetElement.classList.remove('border-slate-200');
                
                // Show feedback immediately
                this.showAnswerFeedback(selectedAnswerNum, isCorrect);
                
                // Auto-advance after showing feedback
                setTimeout(() => {
                    if (this.isInterviewer) {
                        this.nextQuestion();
                    }
                }, 3000);
            }

            showAnswerFeedback(selectedIndex, isCorrect) {
                // Use the isCorrect value passed from selectAnswer to ensure consistency
                const correctIndex = Number(this.questions[this.currentQuestionIndex].correct_answer);
                if (typeof isCorrect === 'undefined') {
                    const selectedNum = Number(selectedIndex);
                    isCorrect = selectedNum === correctIndex;
                }
                
                // Add feedback message
                const feedbackDiv = document.createElement('div');
                feedbackDiv.className = `mt-4 rounded-3xl border-2 p-4 ${isCorrect ? 'border-emerald-200 bg-emerald-50' : 'border-red-200 bg-red-50'}`;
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
                
                // Color-code all options
                document.querySelectorAll('.answer-option').forEach((btn, index) => {
                    if (index == correctIndex) {
                        btn.classList.add('bg-emerald-50', 'border-emerald-500', 'ring-4', 'ring-emerald-100');
                        btn.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
                    } else if (index == selectedIndex && index != correctIndex) {
                        btn.classList.add('bg-red-50', 'border-red-500', 'ring-4', 'ring-red-100');
                        btn.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
                    } else {
                        btn.classList.add('bg-slate-50', 'border-slate-300');
                    }
                });
            }

            startQuestionTimer() {
                const timeLimit = this.questions[this.currentQuestionIndex].time_limit_seconds;
                this.timeRemaining = timeLimit;

                const timerElement = document.getElementById('questionTimer');
                const inlineTimerElement = document.getElementById('questionInlineTimer');
                const timeProgressBar = document.getElementById('timeProgressBar');

                const setTimerDisplay = () => {
                    if (timerElement) {
                        timerElement.textContent = `Time: ${this.timeRemaining}s`;
                        if (this.timeRemaining <= 10) {
                            timerElement.className = 'text-sm font-bold text-red-600';
                        } else if (this.timeRemaining <= 30) {
                            timerElement.className = 'text-sm font-bold text-yellow-600';
                        } else {
                            timerElement.className = 'text-sm font-bold text-slate-600';
                        }
                    }

                    if (inlineTimerElement) {
                        inlineTimerElement.textContent = `${this.timeRemaining}s`;
                    }

                    if (timeProgressBar) {
                        const progressPercent = Math.max(0, Math.min(100, (this.timeRemaining / timeLimit) * 100));
                        timeProgressBar.style.width = `${progressPercent}%`;
                        timeProgressBar.classList.remove('bg-blue-500', 'bg-yellow-500', 'bg-red-500');
                        if (progressPercent <= 20) {
                            timeProgressBar.classList.add('bg-red-500');
                        } else if (progressPercent <= 50) {
                            timeProgressBar.classList.add('bg-yellow-500');
                        } else {
                            timeProgressBar.classList.add('bg-blue-500');
                        }
                    }
                };

                setTimerDisplay();

                this.questionTimer = setInterval(() => {
                    this.timeRemaining--;
                    setTimerDisplay();

                    if (this.timeRemaining <= 0) {
                        clearInterval(this.questionTimer);
                        this.handleTimeout();
                    }
                }, 1000);
            }

            handleTimeout() {
                // Mark as not answered
                const currentQuestion = this.questions[this.currentQuestionIndex];
                this.timeRemaining = 0;

                const inlineTimerElement = document.getElementById('questionInlineTimer');
                if (inlineTimerElement) {
                    inlineTimerElement.textContent = '0s';
                }
                const timeProgressBar = document.getElementById('timeProgressBar');
                if (timeProgressBar) {
                    timeProgressBar.style.width = '0%';
                    timeProgressBar.classList.remove('bg-blue-500', 'bg-yellow-500', 'bg-red-500');
                    timeProgressBar.classList.add('bg-red-500');
                }

                const confidenceSlider = document.getElementById('confidenceSlider');
                const difficultySlider = document.getElementById('difficultySlider');
                const notesField = document.getElementById('answerNotes');
                const confidenceLevel = confidenceSlider ? parseInt(confidenceSlider.value, 10) : null;
                const difficultyRating = difficultySlider ? parseInt(difficultySlider.value, 10) : null;
                const notes = notesField ? notesField.value.trim() : null;
                
                // Track the answer
                const answerData = {
                    questionId: currentQuestion.id,
                    question: currentQuestion.question,
                    selectedAnswer: null,
                    correctAnswer: currentQuestion.correct_answer,
                    isCorrect: false,
                    timeRemaining: 0,
                    timeTaken: currentQuestion.time_limit_seconds,
                    difficulty: currentQuestion.difficulty_level,
                    timestamp: new Date().toISOString(),
                    timeout: true,
                    confidence_level: confidenceSlider ? parseInt(confidenceSlider.value, 10) : null,
                    difficulty_rating: difficultySlider ? parseInt(difficultySlider.value, 10) : null,
                    notes: notesField ? notesField.value.trim() : null,
                };
                
                this.answers.push(answerData);
                this.score.total++;
                this.score.percentage = Math.round((this.score.correct / this.score.total) * 100);
                
                this.setStepIndicatorStatus('timeout');
                
                // Show timeout message
                this.showTimeoutMessage();
                this.updateScoreDisplay();
                
                // Auto-advance after showing timeout
                setTimeout(() => {
                    if (this.isInterviewer) {
                        this.nextQuestion();
                    }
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
                
                // Disable all answer buttons
                document.querySelectorAll('.answer-option').forEach(btn => {
                    btn.disabled = true;
                    btn.classList.add('cursor-not-allowed', 'opacity-50');
                });
                
                // Show correct answer
                document.querySelectorAll('.answer-option').forEach((btn, index) => {
                    if (index == this.questions[this.currentQuestionIndex].correct_answer) {
                        btn.classList.add('bg-emerald-50', 'border-emerald-500', 'ring-4', 'ring-emerald-100');
                        btn.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
                    }
                });
            }

            nextQuestion() {
                // Only interviewers can navigate questions
                if (!this.isInterviewer) {
                    this.notify('Only the interviewer can navigate questions.', 'warning');
                    return;
                }
                
                if (this.questionTimer) {
                    clearInterval(this.questionTimer);
                    this.questionTimer = null;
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
                
                // Color-code based on performance
                if (this.score.percentage >= 80) {
                    scoreDisplay.className = 'text-sm font-semibold text-green-600';
                } else if (this.score.percentage >= 60) {
                    scoreDisplay.className = 'text-sm font-semibold text-yellow-600';
                } else {
                    scoreDisplay.className = 'text-sm font-semibold text-red-600';
                }
            }

            endQuestions() {
                // Only interviewers can end questions
                if (!this.isInterviewer) {
                    this.notify('Only the interviewer can end questions.', 'warning');
                    return;
                }
                
                if (this.questionTimer) {
                    clearInterval(this.questionTimer);
                    this.questionTimer = null;
                }
                
                this.showFinalResults();
                this.updateQuestionControls();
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
                        
                        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="laurin-metric laurin-metric--emerald">
                                <div class="font-display text-3xl font-bold text-emerald-700">${this.score.correct}</div>
                                <div class="text-sm font-black uppercase tracking-[0.16em] text-emerald-700">Correct</div>
                            </div>
                            <div class="laurin-metric laurin-metric--amber">
                                <div class="font-display text-3xl font-bold text-red-700">${this.score.total - this.score.correct}</div>
                                <div class="text-sm font-black uppercase tracking-[0.16em] text-red-700">Review</div>
                            </div>
                            <div class="laurin-tile rounded-3xl p-5">
                                <div class="font-display text-3xl font-bold text-slate-950">${this.answers.length}</div>
                                <div class="text-sm font-black uppercase tracking-[0.16em] text-slate-500">Total</div>
                            </div>
                        </div>
                        
                        <div class="text-left">
                            <h5 class="mb-3 font-display text-xl font-bold text-slate-950">Performance summary</h5>
                            <div class="space-y-2">
                                ${this.getPerformanceSummary()}
                            </div>
                        </div>
                    </div>
                `;
                
                document.getElementById('currentQuestion').innerHTML = resultsHtml;
            }

            getPerformanceSummary() {
                const difficultyStats = {};
                this.answers.forEach(answer => {
                    if (!difficultyStats[answer.difficulty]) {
                        difficultyStats[answer.difficulty] = { correct: 0, total: 0 };
                    }
                    difficultyStats[answer.difficulty].total++;
                    if (answer.isCorrect) {
                        difficultyStats[answer.difficulty].correct++;
                    }
                });
                
                return Object.entries(difficultyStats).map(([difficulty, stats]) => {
                    const percentage = Math.round((stats.correct / stats.total) * 100);
                    return `
                        <div class="laurin-tile flex items-center justify-between rounded-2xl p-3">
                            <span class="font-bold capitalize">${difficulty} Level:</span>
                            <span class="font-semibold ${percentage >= 80 ? 'text-green-600' : percentage >= 60 ? 'text-yellow-600' : 'text-red-600'}">
                                ${stats.correct}/${stats.total} (${percentage}%)
                            </span>
                        </div>
                    `;
                }).join('');
            }

            updateQuestionControls() {
                const startBtn = document.getElementById('startQuestionsBtn');
                const nextBtn = document.getElementById('nextQuestionBtn');
                const endBtn = document.getElementById('endQuestionsBtn');
                
                if (this.currentQuestionIndex === 0) {
                    startBtn.style.display = 'inline-block';
                    nextBtn.style.display = 'none';
                    endBtn.style.display = 'none';
                } else if (this.currentQuestionIndex < this.questions.length) {
                    startBtn.style.display = 'none';
                    nextBtn.style.display = 'inline-block';
                    endBtn.style.display = 'inline-block';
                } else {
                    startBtn.style.display = 'none';
                    nextBtn.style.display = 'none';
                    endBtn.style.display = 'inline-block';
                }
            }

            endCall() {
                if (this.localStream) {
                    this.localStream.getTracks().forEach(track => track.stop());
                }
                if (this.peerConnection) {
                    this.peerConnection.close();
                }
                if (this.echo) {
                    this.echo.disconnect();
                }
                window.location.href = '{{ route("interviews.show", $interview) }}';
            }

            setStepIndicatorStatus(status) {
                const indicators = document.querySelectorAll('#questionStepIndicators span');
                const currentIndicator = indicators[this.currentQuestionIndex];
                if (!currentIndicator) {
                    return;
                }

                currentIndicator.classList.remove(
                    'bg-violet-600', 'animate-pulse',
                    'bg-violet-300',
                    'bg-emerald-500',
                    'bg-red-500',
                    'bg-amber-500',
                    'bg-slate-300'
                );

                switch (status) {
                    case 'correct':
                        currentIndicator.classList.add('bg-emerald-500');
                        break;
                    case 'incorrect':
                        currentIndicator.classList.add('bg-red-500');
                        break;
                    case 'timeout':
                        currentIndicator.classList.add('bg-amber-500');
                        break;
                    default:
                        currentIndicator.classList.add('bg-violet-300');
                        break;
                }
            }
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', () => {
            const videoCall = new VideoCallManager();
            
            // Event listeners with null checks
            const muteBtn = document.getElementById('muteBtn');
            const videoBtn = document.getElementById('videoBtn');
            const endCallBtn = document.getElementById('endCallBtn');
            const questionsToggleBtn = document.getElementById('questionsToggleBtn');
            const startQuestionsBtn = document.getElementById('startQuestionsBtn');
            const nextQuestionBtn = document.getElementById('nextQuestionBtn');
            const endQuestionsBtn = document.getElementById('endQuestionsBtn');
            
            if (muteBtn) muteBtn.addEventListener('click', () => videoCall.toggleMute());
            if (videoBtn) videoBtn.addEventListener('click', () => videoCall.toggleVideo());
            if (endCallBtn) endCallBtn.addEventListener('click', () => videoCall.endCall());
            if (questionsToggleBtn) questionsToggleBtn.addEventListener('click', () => videoCall.toggleQuestions());
            if (startQuestionsBtn) startQuestionsBtn.addEventListener('click', () => videoCall.startQuestions());
            if (nextQuestionBtn) nextQuestionBtn.addEventListener('click', () => videoCall.nextQuestion());
            if (endQuestionsBtn) endQuestionsBtn.addEventListener('click', () => videoCall.endQuestions());
            
            // Initialize chat and questions
            videoCall.initializeChat();
            videoCall.initializeQuestions();
            
            // Start the call after a short delay to ensure everything is initialized
            setTimeout(() => {
                videoCall.initiateCall();
            }, 1000);
        });
    </script>
</x-app-layout>


