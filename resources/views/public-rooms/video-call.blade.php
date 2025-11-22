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
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Public Interview: ') . $room->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Video Call Interface -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-2 bg-indigo-50 dark:bg-indigo-900/40 border border-indigo-200 dark:border-indigo-800 rounded-full px-4 py-2">
                                <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                                <span class="text-sm font-semibold text-indigo-700 dark:text-indigo-200">{{ Auth::user()->name }}</span>
                                <span class="text-xs uppercase tracking-wide text-indigo-500 dark:text-indigo-300">{{ $yourRoleLabel }}</span>
                            </div>
                            <i class="fas fa-users text-gray-400"></i>
                            <div class="flex items-center gap-2 bg-emerald-50 dark:bg-emerald-900/40 border border-emerald-200 dark:border-emerald-800 rounded-full px-4 py-2">
                                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                <span class="text-sm font-semibold text-emerald-700 dark:text-emerald-200">{{ $otherParticipant?->user?->name ?? __('Waiting for participant') }}</span>
                                <span class="text-xs uppercase tracking-wide text-emerald-500 dark:text-emerald-300">{{ $otherRoleLabel }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                                <i class="fas fa-hashtag mr-2"></i>
                                {{ __('Room code: :code', ['code' => $room->room_code]) }}
                            </span>
                            <span @class([
                                'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium',
                                'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200' => $room->status === 'active',
                                'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-200' => $room->status !== 'active',
                            ])>
                                <i class="fas fa-signal mr-2"></i>
                                {{ __('Status: :status', ['status' => ucfirst($room->status)]) }}
                            </span>
                        </div>
                    </div>
                    <!-- Video Container -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <!-- Local Video -->
                        <div class="relative">
                            <div class="bg-gray-900 rounded-lg overflow-hidden aspect-video">
                                <video id="localVideo" autoplay muted class="w-full h-full object-cover"></video>
                                <div class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white px-3 py-2 rounded-lg backdrop-blur-sm">
                                    <div class="text-sm font-semibold">{{ __('You') }}</div>
                                    <div class="text-xs uppercase tracking-wide text-indigo-200">{{ $yourRoleLabel }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Remote Video -->
                        <div class="relative">
                            <div class="bg-gray-900 rounded-lg overflow-hidden aspect-video">
                                <video id="remoteVideo" autoplay class="w-full h-full object-cover"></video>
                                <div class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white px-3 py-2 rounded-lg backdrop-blur-sm">
                                    <div class="text-sm font-semibold">{{ $otherParticipant?->user?->name ?? __('Waiting...') }}</div>
                                    <div class="text-xs uppercase tracking-wide text-emerald-200">{{ $otherRoleLabel }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Call Controls -->
                    <div class="flex justify-center space-x-4 mb-6">
                        <button id="muteBtn" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-full">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9.383 3.076A1 1 0 0110 4v12a1 1 0 01-1.617.793L5.5 14H3a1 1 0 01-1-1V7a1 1 0 011-1h2.5l2.883-2.793a1 1 0 011.617.793zM12.293 7.293a1 1 0 011.414 0L15 8.586l1.293-1.293a1 1 0 111.414 1.414L16.414 10l1.293 1.293a1 1 0 01-1.414 1.414L15 11.414l-1.293 1.293a1 1 0 01-1.414-1.414L13.586 10l-1.293-1.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                        
                        <button id="videoBtn" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-full">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path>
                            </svg>
                        </button>
                        
                        <button id="questionsToggleBtn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-full">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                        
                        <button id="endCallBtn" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Chat Section -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Interview Chat</h3>
                        
                        <!-- Chat Messages -->
                        <div id="chatMessages" class="bg-white dark:bg-gray-800 rounded-lg p-4 h-64 overflow-y-auto mb-4">
                            <div class="text-center text-gray-500 dark:text-gray-400">
                                Chat messages will appear here...
                            </div>
                        </div>
                        
                        <!-- Chat Input -->
                        <div class="flex space-x-2">
                            <input type="text" id="chatInput" placeholder="Type your message..." 
                                   class="flex-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <button id="sendMessage" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                                Send
                            </button>
                        </div>
                    </div>

                    <!-- Question Display Section (Hidden by default) -->
                    <div id="questionDisplay" class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6" style="display: none;">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                Interview Questions - {{ $room->interviewField->name }}
                                <span class="text-sm text-blue-600">(Public Room)</span>
                            </h3>
                            <div class="flex items-center space-x-4">
                                <span id="roundInfo" class="text-sm font-semibold text-purple-600 dark:text-purple-400">
                                    Round {{ $room->current_round }}/{{ $room->total_rounds }}
                                </span>
                                <span id="questionTimer" class="text-sm text-gray-600 dark:text-gray-400">Time: 0s</span>
                                <span id="questionCounter" class="text-sm text-gray-600 dark:text-gray-400">Question 1 of 5</span>
                                <span id="scoreDisplay" class="text-sm font-semibold text-blue-600 dark:text-blue-400">Score: 0/0 (0%)</span>
                            </div>
                        </div>
                        
                        <!-- Current Question -->
                        <div id="currentQuestion" class="bg-white dark:bg-gray-800 rounded-lg p-4 mb-4">
                            <div class="text-center text-gray-500 dark:text-gray-400">
                                Click "Start Questions" to begin
                            </div>
                        </div>
                        
                        <!-- Question Controls -->
                        <div class="flex justify-center space-x-4">
                            <button id="startQuestionsBtn" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                                Start Questions
                            </button>
                            <button id="nextQuestionBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg" style="display: none;">
                                Next Question
                            </button>
                            <button id="endQuestionsBtn" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg" style="display: none;">
                                End Questions
                            </button>
                            <button id="switchRolesBtn" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg" style="display: none;">
                                Switch Roles
                            </button>
                        </div>
                        
                        <!-- Question Progress -->
                        <div class="mt-4">
                            <div class="bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                                <div id="questionProgress" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Connection Status -->
                    <div class="text-center">
                        <div id="connectionStatus" class="inline-flex items-center px-4 py-2 rounded-full text-sm">
                            <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2 animate-pulse"></div>
                            Requesting camera and microphone access...
                        </div>
                    </div>

                    <!-- Camera Permission Notice -->
                    <div id="permissionNotice" class="mt-4 p-4 bg-blue-50 dark:bg-blue-900 rounded-lg text-center" style="display: none;">
                        <p class="text-blue-800 dark:text-blue-200 text-sm">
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
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Current Question</h3>
                            <div id="questionCard" class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                                <p class="text-gray-700 dark:text-gray-300">Waiting for interview to start...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Room Info -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Room Details</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm text-gray-500">Room:</span>
                                <p class="font-medium">{{ $room->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Field:</span>
                                <p class="font-medium">{{ $room->interviewField->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Code:</span>
                                <p class="font-medium">{{ $room->room_code }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Participants:</span>
                                <p class="font-medium">{{ $room->current_participants }}/{{ $room->max_participants }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Laravel Echo and Pusher -->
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
                    console.error('Error accessing media devices:', error);
                    this.updateConnectionStatus('Error accessing camera/microphone', 'red');
                    // Hide permission notice even on error
                    document.getElementById('permissionNotice').style.display = 'none';
                }
            }

            simulateRemoteConnection() {
                const remoteVideo = document.getElementById('remoteVideo');
                remoteVideo.style.background = 'linear-gradient(45deg, #667eea 0%, #764ba2 100%)';
                remoteVideo.innerHTML = '<div class="flex items-center justify-center h-full text-white text-2xl">Other Participant Connected</div>';
                this.updateConnectionStatus('Connected to other participant', 'green');
            }

            // Chat functionality
            initializeChat() {
                const chatInput = document.getElementById('chatInput');
                const sendButton = document.getElementById('sendMessage');

                if (!chatInput || !sendButton) {
                    console.error('Chat elements not found');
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
                    console.error('Failed to initialize chat:', error);
                    // Still set up subscriptions even if loading fails
                    this.setupChatSubscriptions();
                });
            }

            sendChatMessage(message) {
                if (!message || !message.trim()) {
                    console.warn('Attempted to send empty message');
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const chatInput = document.getElementById('chatInput');
                const sendButton = document.getElementById('sendMessage');

                if (!csrfToken) {
                    console.error('CSRF token not found');
                    alert('Security token missing. Please refresh the page.');
                    return;
                }

                console.log('Sending message:', message.trim(), 'to room:', this.roomId);

                // Disable input while sending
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
                    console.log('Response status:', response.status, response.statusText);
                    
                    let data = null;
                    const responseText = await response.text();
                    
                    try {
                        data = JSON.parse(responseText);
                    } catch (error) {
                        console.error('Failed to parse response:', error, 'Response text:', responseText);
                        throw new Error('Invalid response from server');
                    }

                    if (!response.ok) {
                        const errorMessage = data?.message || data?.error || `HTTP error! status: ${response.status}`;
                        console.error('Server error:', errorMessage, data);
                        throw new Error(errorMessage);
                    }

                    if (!data || data.status !== 'success') {
                        const errorMessage = data?.message || 'Unknown error';
                        console.error('Message send failed:', errorMessage, data);
                        throw new Error(errorMessage);
                    }

                    console.log('Message sent successfully:', data);
                    const isOwn = Number(data.user_id) === Number(this.userId);
                    this.addChatMessage(data.sender || 'You', data.message, isOwn);
                    this.lastMessageId = Math.max(this.lastMessageId || 0, data.id || 0);
                })
                .catch(error => {
                    console.error('Error sending message:', error);
                    alert('Failed to send message: ' + (error.message || 'Unknown error'));
                })
                .finally(() => {
                    // Re-enable input after sending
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
                    console.error('Chat messages container not found');
                    return;
                }
                
                console.log('Adding chat message:', { sender, message, isOwn });
                
                if (chatMessages.children.length === 1 && chatMessages.children[0].textContent.includes('Chat messages will appear here')) {
                    chatMessages.innerHTML = '';
                }

                const messageDiv = document.createElement('div');
                messageDiv.className = `mb-3 ${isOwn ? 'text-right' : 'text-left'}`;
                
                const messageContent = document.createElement('div');
                messageContent.className = `inline-block max-w-xs px-4 py-2 rounded-lg ${
                    isOwn 
                        ? 'bg-blue-600 text-white' 
                        : 'bg-gray-200 dark:bg-gray-600 text-gray-900 dark:text-gray-100'
                }`;
                
                messageContent.innerHTML = `
                    <div class="text-xs opacity-75 mb-1">${sender}</div>
                    <div>${message}</div>
                `;
                
                messageDiv.appendChild(messageContent);
                chatMessages.appendChild(messageDiv);
                
                chatMessages.scrollTop = chatMessages.scrollHeight;
                console.log('Message added to DOM, total messages:', chatMessages.children.length);
            }

            async loadExistingMessages() {
                try {
                    const response = await fetch(`/public-rooms/${this.roomId}/chat/messages`);
                    if (!response.ok) {
                        console.error('Failed to load messages:', response.status, response.statusText);
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const messages = await response.json();
                    console.log('Loaded messages:', messages);
                    
                    if (messages && messages.length > 0) {
                        messages.forEach(message => {
                            const isOwn = Number(message.user_id) === Number(this.userId);
                            this.addChatMessage(message.sender, message.message, isOwn);
                            this.lastMessageId = Math.max(this.lastMessageId || 0, message.id || 0);
                        });
                    }
                } catch (error) {
                    console.error('Error loading messages:', error);
                }
            }

            setupChatSubscriptions() {
                if (window.Echo) {
                    try {
                        const channel = window.Echo.private(`public-room.${this.roomId}`);
                        console.log('Echo channel created:', `public-room.${this.roomId}`);
                        
                        channel.listen('.chat-message', (event) => {
                            console.log('Received chat message via Echo:', event);
                            this.handleIncomingChat(event);
                        });
                        
                        channel.subscribed(() => {
                            console.log('Successfully subscribed to chat channel');
                        });
                        
                        channel.error((error) => {
                            console.error('Echo channel error:', error);
                        });
                    } catch (error) {
                        console.error('Failed to subscribe via Echo:', error);
                    }
                } else {
                    console.warn('Laravel Echo is not available. Using polling for chat messages.');
                }
                
                // Always start polling as a fallback (runs every 3 seconds)
                this.startChatPollingFallback();
            }

            handleIncomingChat(event) {
                if (!event) {
                    console.warn('Received empty chat event');
                    return;
                }

                const senderId = Number(event.user_id ?? event.userId ?? 0);
                const messageId = Number(event.id ?? 0);
                const isOwn = senderId === Number(this.userId);

                console.log('Handling incoming chat:', { messageId, senderId, isOwn, sender: event.sender });

                // Only process if we haven't seen this message yet
                if (messageId > (this.lastMessageId || 0)) {
                    // Add the message (we might have missed our own if page was reloaded)
                    this.addChatMessage(event.sender || 'Unknown', event.message || '', isOwn);
                    this.lastMessageId = Math.max(this.lastMessageId || 0, messageId);
                    console.log('Added message to chat, new lastMessageId:', this.lastMessageId);
                } else {
                    console.log('Skipping message, already seen:', messageId, 'lastMessageId:', this.lastMessageId);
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
                                this.addChatMessage(message.sender || 'Unknown', message.message || '', isOwn);
                                this.lastMessageId = Math.max(this.lastMessageId || 0, messageId);
                            }
                        });
                    })
                    .catch(error => {
                        console.warn('Could not poll chat messages:', error);
                    });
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
                        console.log('Loaded questions:', this.questions);
                    }
                } catch (error) {
                    console.error('Error loading questions:', error);
                }
            }

            toggleQuestions() {
                const questionDisplay = document.getElementById('questionDisplay');
                const questionsToggleBtn = document.getElementById('questionsToggleBtn');
                
                this.questionsVisible = !this.questionsVisible;
                
                if (this.questionsVisible) {
                    questionDisplay.style.display = 'block';
                    questionsToggleBtn.innerHTML = 'Hide Questions';
                    questionsToggleBtn.classList.remove('bg-purple-600', 'hover:bg-purple-700');
                    questionsToggleBtn.classList.add('bg-gray-600', 'hover:bg-gray-700');
                } else {
                    questionDisplay.style.display = 'none';
                    questionsToggleBtn.innerHTML = 'Show Questions';
                    questionsToggleBtn.classList.remove('bg-gray-600', 'hover:bg-gray-700');
                    questionsToggleBtn.classList.add('bg-purple-600', 'hover:bg-purple-700');
                }
            }

            startQuestions() {
                if (this.questions.length === 0) {
                    alert('No questions available for this interview field.');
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
                        <h4 class="text-lg font-semibold mb-2">${currentQuestion.question}</h4>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            Difficulty: ${currentQuestion.difficulty_level} | Time: ${currentQuestion.time_limit_seconds}s
                        </div>
                    </div>
                    <div class="space-y-3">
                        ${currentQuestion.options.map((option, index) => `
                            <button class="w-full text-left p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg hover:border-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900 transition-all duration-200 answer-option group" data-answer="${index}">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-8 h-8 bg-gray-200 dark:bg-gray-700 rounded-full flex items-center justify-center text-sm font-semibold text-gray-600 dark:text-gray-300 group-hover:bg-blue-200 group-hover:text-blue-800 transition-colors">
                                        ${String.fromCharCode(65 + index)}
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">${option}</p>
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
                
                console.log('Answer selected:', {
                    selected: selectedAnswerNum,
                    correct: correctAnswerNum,
                    isCorrect: isCorrect,
                    question: currentQuestion.question
                });
                
                // Track the answer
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
                targetElement.classList.add('bg-blue-100', 'border-blue-500', 'ring-2', 'ring-blue-300');
                
                // Show feedback
                this.showAnswerFeedback(selectedAnswerNum, isCorrect);
                
                // Auto-advance after showing feedback
                setTimeout(() => {
                    this.nextQuestion();
                }, 3000);
            }

            showAnswerFeedback(selectedIndex, isCorrect) {
                // Use the isCorrect value passed from selectAnswer to ensure consistency
                if (typeof isCorrect === 'undefined') {
                    // Fallback: recalculate if not provided
                    const correctIndex = Number(this.questions[this.currentQuestionIndex].correct_answer);
                    const selectedNum = Number(selectedIndex);
                    isCorrect = selectedNum === correctIndex;
                }
                
                const feedbackDiv = document.createElement('div');
                feedbackDiv.className = `mt-4 p-4 rounded-lg ${isCorrect ? 'bg-green-100 border-green-300' : 'bg-red-100 border-red-300'} border-2`;
                feedbackDiv.innerHTML = `
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            ${isCorrect ? 
                                '<svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' :
                                '<svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>'
                            }
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium ${isCorrect ? 'text-green-800' : 'text-red-800'}">
                                ${isCorrect ? 'Correct!' : 'Incorrect!'}
                            </p>
                            <p class="text-sm ${isCorrect ? 'text-green-700' : 'text-red-700'}">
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
                timeoutDiv.className = 'mt-4 p-4 rounded-lg bg-yellow-100 border-yellow-300 border-2';
                timeoutDiv.innerHTML = `
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-yellow-800">Time's Up!</p>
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
                    scoreDisplay.className = 'text-sm font-semibold text-green-600 dark:text-green-400';
                } else if (this.score.percentage >= 60) {
                    scoreDisplay.className = 'text-sm font-semibold text-yellow-600 dark:text-yellow-400';
                } else {
                    scoreDisplay.className = 'text-sm font-semibold text-red-600 dark:text-red-400';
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

            switchRoles() {
                if (this.userRole !== 'interviewer') {
                    alert('Only the interviewer can switch roles after finishing the round.');
                    return;
                }

                if (!this.roundCompleted) {
                    alert('Please complete the current round before switching roles.');
                    return;
                }

                if (this.currentRound >= this.totalRounds) {
                    alert('All rounds have been completed!');
                    return;
                }

                if (confirm('Switch roles for the next round? This will make you the ' + (this.userRole === 'interviewer' ? 'interviewee' : 'interviewer') + '.')) {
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
                            const message = data?.message || 'Unknown error';
                            alert('Error switching roles: ' + message);
                            return;
                        }

                        window.location.reload();
                    })
                    .catch(error => {
                        console.error('Error switching roles:', error);
                        alert('Error switching roles. Please try again.');
                    });
                }
            }

            showFinalResults() {
                const resultsHtml = `
                    <div class="text-center">
                        <div class="mb-6">
                            <h4 class="text-2xl font-bold mb-2">Interview Questions Completed!</h4>
                            <div class="text-4xl font-bold ${this.score.percentage >= 80 ? 'text-green-600' : this.score.percentage >= 60 ? 'text-yellow-600' : 'text-red-600'}">
                                ${this.score.percentage}%
                            </div>
                            <p class="text-lg text-gray-600 dark:text-gray-400">
                                ${this.score.correct} out of ${this.score.total} questions correct
                            </p>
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
                    'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full' :
                    'bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-full';
            }

            updateVideoButton() {
                const btn = document.getElementById('videoBtn');
                btn.className = this.isVideoOn ? 
                    'bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-full' :
                    'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full';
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