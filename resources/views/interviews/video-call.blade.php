<x-app-layout>
    @php
        $isInterviewer = $interview->isInterviewer();
        $yourRole = $isInterviewer ? __('Interviewer') : __('Interviewee');
        $otherRole = $isInterviewer ? __('Interviewee') : __('Interviewer');
        $otherParticipant = $isInterviewer ? $interview->interviewee : $interview->interviewer;
    @endphp
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Interview Session') }} - {{ $interview->interviewField->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Video Call Interface -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-2 bg-blue-50 dark:bg-blue-900/40 border border-blue-200 dark:border-blue-800 rounded-full px-4 py-2">
                                <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                                <span class="text-sm font-semibold text-blue-700 dark:text-blue-200">{{ Auth::user()->name }}</span>
                                <span class="text-xs uppercase tracking-wide text-blue-500 dark:text-blue-300">{{ $yourRole }}</span>
                            </div>
                            <i class="fas fa-exchange-alt text-gray-400"></i>
                            <div class="flex items-center gap-2 bg-emerald-50 dark:bg-emerald-900/40 border border-emerald-200 dark:border-emerald-800 rounded-full px-4 py-2">
                                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                <span class="text-sm font-semibold text-emerald-700 dark:text-emerald-200">{{ $otherParticipant->name }}</span>
                                <span class="text-xs uppercase tracking-wide text-emerald-500 dark:text-emerald-300">{{ $otherRole }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                                <i class="fas fa-clock mr-2"></i>
                                {{ __('Started at:') }} {{ optional($interview->started_at)->format('M j, g:i A') ?? __('Pending') }}
                            </span>
                            <span @class([
                                    'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium',
                                    'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200' => $interview->status === 'active',
                                    'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-200' => $interview->status !== 'active',
                                ])>
                                <i class="fas fa-signal mr-2"></i>
                                {{ __('Status: :status', ['status' => ucfirst($interview->status)]) }}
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
                                    <div class="text-xs uppercase tracking-wide text-blue-200">{{ $yourRole }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Remote Video -->
                        <div class="relative">
                            <div class="bg-gray-900 rounded-lg overflow-hidden aspect-video">
                                <video id="remoteVideo" autoplay class="w-full h-full object-cover"></video>
                                <div class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white px-3 py-2 rounded-lg backdrop-blur-sm">
                                    <div class="text-sm font-semibold">{{ $otherParticipant->name }}</div>
                                    <div class="text-xs uppercase tracking-wide text-emerald-200">{{ $otherRole }}</div>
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
                                Interview Questions
                                @if($interview->isInterviewer())
                                    <span class="text-sm text-blue-600">(You are the Interviewer)</span>
                                @else
                                    <span class="text-sm text-green-600">(You are the Candidate)</span>
                                @endif
                            </h3>
                            <div class="flex items-center space-x-4">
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
                            @if($interview->isInterviewer())
                                <!-- Interviewer Controls -->
                                <button id="startQuestionsBtn" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                                    Start Questions
                                </button>
                                <button id="nextQuestionBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg" style="display: none;">
                                    Next Question
                                </button>
                                <button id="endQuestionsBtn" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg" style="display: none;">
                                    End Questions
                                </button>
                            @else
                                <!-- Candidate Controls -->
                                <div class="text-center text-gray-600 dark:text-gray-400">
                                    <p>Wait for the interviewer to start the questions...</p>
                                </div>
                            @endif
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

            <!-- Question Panel (Side by side with video) -->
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

                <!-- Interview Info -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Interview Details</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm text-gray-500">Field:</span>
                                <p class="font-medium">{{ $interview->interviewField->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Interviewee:</span>
                                <p class="font-medium">{{ $interview->interviewee->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Status:</span>
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">
                                    {{ ucfirst($interview->status) }}
                                </span>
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
                    
                    // Initialize Laravel Echo for real-time communication
                    this.initializeEcho();
                    
                    // Initialize WebRTC peer connection
                    this.setupPeerConnection();
                    
                    // Update UI
                    this.updateConnectionStatus('Camera and microphone ready', 'green');
                    
                } catch (error) {
                    console.error('Error accessing media devices:', error);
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
                // In production, you'd use Laravel Echo with Pusher or WebSockets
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
                    console.log('Polling for signals...');
                }
            }

            simulateRemoteConnection() {
                // Simulate remote video after 3 seconds
                setTimeout(() => {
                    const remoteVideo = document.getElementById('remoteVideo');
                    remoteVideo.style.background = 'linear-gradient(45deg, #667eea 0%, #764ba2 100%)';
                    remoteVideo.innerHTML = '<div class="flex items-center justify-center h-full text-white text-2xl">Remote User Connected</div>';
                    this.updateConnectionStatus('Connected to remote user', 'green');
                }, 3000);
            }

            // Add simulation controls for testing
            addSimulationControls() {
                const controls = document.createElement('div');
                controls.className = 'fixed top-4 right-4 bg-white p-4 rounded-lg shadow-lg z-50';
                controls.innerHTML = `
                    <h3 class="font-semibold mb-2">Testing Controls</h3>
                    <button id="simulateRemoteBtn" class="bg-blue-600 text-white px-3 py-1 rounded text-sm mr-2">
                        Simulate Remote
                    </button>
                    <button id="resetRemoteBtn" class="bg-gray-600 text-white px-3 py-1 rounded text-sm">
                        Reset Remote
                    </button>
                `;
                document.body.appendChild(controls);

                document.getElementById('simulateRemoteBtn').addEventListener('click', () => {
                    this.simulateRemoteConnection();
                });

                document.getElementById('resetRemoteBtn').addEventListener('click', () => {
                    const remoteVideo = document.getElementById('remoteVideo');
                    remoteVideo.style.background = '';
                    remoteVideo.innerHTML = '';
                    this.updateConnectionStatus('Waiting for remote user...', 'yellow');
                });
            }

            // Chat functionality
            initializeChat() {
                const chatInput = document.getElementById('chatInput');
                const sendButton = document.getElementById('sendMessage');

                if (!chatInput || !sendButton) {
                    console.error('Chat elements not found');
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
                console.log('Attempting to send message:', message);
                console.log('User:', '{{ auth()->user()->name }}');
                console.log('Interview ID:', {{ $interview->id }});
                
                // Send to server first
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                console.log('CSRF Token:', csrfToken);
                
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
                    console.log('Response status:', response.status);
                    console.log('Response headers:', response.headers);
                    if (!response.ok) {
                        return response.text().then(text => {
                            console.error('Error response:', text);
                            throw new Error(`HTTP error! status: ${response.status} - ${text}`);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Message sent successfully:', data);
                    // Add to local chat after successful send
                    this.addChatMessage('{{ auth()->user()->name }}', message, true);
                }).catch(error => {
                    console.error('Error sending message:', error);
                    alert('Failed to send message: ' + error.message);
                });
            }

            // Add chat message to UI
            addChatMessage(sender, message, isOwn = false) {
                const chatMessages = document.getElementById('chatMessages');
                
                // Clear placeholder if it exists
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
                
                // Scroll to bottom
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

                // Send via Laravel Echo or polling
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
                        console.log('Loaded messages:', messages);
                        messages.forEach(message => {
                            this.addChatMessage(message.sender, message.message, message.sender === '{{ auth()->user()->name }}');
                            this.lastMessageId = Math.max(this.lastMessageId || 0, message.id);
                        });
                    })
                    .catch(error => {
                        console.error('Error loading messages:', error);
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
                    .catch(error => {
                        console.log('Could not check for new messages:', error);
                    });
            }

            // Add method to simulate camera for testing
            simulateCameraForTesting() {
                // This method can be called from browser console for testing
                console.log('Simulating camera for testing...');
                const localVideo = document.getElementById('localVideo');
                localVideo.style.background = 'linear-gradient(45deg, #4f46e5 0%, #7c3aed 100%)';
                localVideo.innerHTML = '<div class="flex items-center justify-center h-full text-white text-2xl">Local Camera (Testing)</div>';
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
                    console.log('Connection state:', this.peerConnection.connectionState);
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
                    'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full' :
                    'bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-full';
            }

            updateVideoButton() {
                const btn = document.getElementById('videoBtn');
                btn.className = this.isVideoOn ? 
                    'bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-full' :
                    'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full';
            }

            showRetryButton() {
                const status = document.getElementById('connectionStatus');
                status.innerHTML = `
                    <div class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></div>
                    <span id="errorMessage">Camera/microphone access failed</span>
                    <button onclick="location.reload()" class="ml-4 bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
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
                    questionsToggleBtn.innerHTML = `
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                        </svg>
                        Hide Questions
                    `;
                    questionsToggleBtn.classList.remove('bg-purple-600', 'hover:bg-purple-700');
                    questionsToggleBtn.classList.add('bg-gray-600', 'hover:bg-gray-700');
                } else {
                    questionDisplay.style.display = 'none';
                    questionsToggleBtn.innerHTML = `
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                        </svg>
                        Show Questions
                    `;
                    questionsToggleBtn.classList.remove('bg-gray-600', 'hover:bg-gray-700');
                    questionsToggleBtn.classList.add('bg-purple-600', 'hover:bg-purple-700');
                    this.endQuestions();
                }
            }

            startQuestions() {
                // Only interviewers can start questions
                if (!this.isInterviewer) {
                    alert('Only the interviewer can start questions.');
                    return;
                }
                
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
                this.currentQuestion = currentQuestion;
                const questionDisplay = document.getElementById('currentQuestion');
                const questionCounter = document.getElementById('questionCounter');
                const questionProgress = document.getElementById('questionProgress');

                const stepIndicatorsHtml = this.questions.map((question, index) => {
                    const answerRecord = this.answers.find(answer => answer.questionId === question.id);
                    let baseClass = 'bg-gray-300 dark:bg-gray-600';

                    if (answerRecord) {
                        if (answerRecord.timeout) {
                            baseClass = 'bg-amber-500 dark:bg-amber-400';
                        } else if (answerRecord.isCorrect) {
                            baseClass = 'bg-emerald-500 dark:bg-emerald-400';
                        } else {
                            baseClass = 'bg-red-500 dark:bg-red-400';
                        }
                    } else if (index === this.currentQuestionIndex) {
                        baseClass = 'bg-blue-600 dark:bg-blue-400 animate-pulse';
                    } else if (index < this.currentQuestionIndex) {
                        baseClass = 'bg-blue-300 dark:bg-blue-600';
                    }

                    return `<span class="w-2.5 h-2.5 rounded-full ${baseClass}"></span>`;
                }).join('');
                
                questionDisplay.innerHTML = `
                    <div class="mb-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-lg font-semibold mb-1">${currentQuestion.question}</h4>
                                <div class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                    {{ __('Difficulty') }}: <span class="font-semibold text-gray-700 dark:text-gray-200">${currentQuestion.difficulty_level}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <span id="questionInlineTimer" class="font-semibold text-blue-600 dark:text-blue-300">
                                    ${currentQuestion.time_limit_seconds}s
                                </span>
                                <div class="w-28 h-2 bg-blue-100 dark:bg-blue-900/40 rounded-full overflow-hidden">
                                    <div id="timeProgressBar" class="h-full bg-blue-500 dark:bg-blue-400 rounded-full transition-all duration-200" style="width: 100%"></div>
                                </div>
                            </div>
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
                                    <div class="flex-shrink-0">
                                        <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                                        </svg>
                                    </div>
                                </div>
                            </button>
                        `).join('')}
                    </div>
                    <div class="mt-6 grid gap-4 md:grid-cols-2" id="answerMeta">
                        <div>
                            <label for="confidenceSlider" class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400 flex items-center justify-between">
                                <span>{{ __('Confidence Level') }}</span>
                                <span class="font-semibold text-blue-600 dark:text-blue-300"><span id="confidenceValue">3</span> / 5</span>
                            </label>
                            <input type="range" min="1" max="5" value="3" id="confidenceSlider" class="mt-2 w-full accent-blue-600">
                        </div>
                        <div>
                            <label for="difficultySlider" class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400 flex items-center justify-between">
                                <span>{{ __('Perceived Difficulty') }}</span>
                                <span class="font-semibold text-purple-600 dark:text-purple-300"><span id="difficultyValue">3</span> / 5</span>
                            </label>
                            <input type="range" min="1" max="5" value="3" id="difficultySlider" class="mt-2 w-full accent-purple-600">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label for="answerNotes" class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Notes for the interviewer (optional)') }}</label>
                        <textarea id="answerNotes" rows="2" class="mt-2 w-full border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="{{ __('Add context about your answer or follow-up questions...') }}"></textarea>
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
                targetElement.classList.add('bg-blue-100', 'border-blue-500', 'ring-2', 'ring-blue-300');
                targetElement.classList.remove('border-gray-300', 'dark:border-gray-600');
                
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
                if (typeof isCorrect === 'undefined') {
                    // Fallback: recalculate if not provided
                    const correctIndex = Number(this.questions[this.currentQuestionIndex].correct_answer);
                    const selectedNum = Number(selectedIndex);
                    isCorrect = selectedNum === correctIndex;
                }
                
                // Add feedback message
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
                
                // Color-code all options
                document.querySelectorAll('.answer-option').forEach((btn, index) => {
                    if (index == correctIndex) {
                        btn.classList.add('bg-green-100', 'border-green-500', 'ring-2', 'ring-green-300');
                        btn.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
                    } else if (index == selectedIndex && index != correctIndex) {
                        btn.classList.add('bg-red-100', 'border-red-500', 'ring-2', 'ring-red-300');
                        btn.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
                    } else {
                        btn.classList.add('bg-gray-100', 'border-gray-400');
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
                            timerElement.className = 'text-sm font-bold text-red-600 dark:text-red-400';
                        } else if (this.timeRemaining <= 30) {
                            timerElement.className = 'text-sm font-bold text-yellow-600 dark:text-yellow-400';
                        } else {
                            timerElement.className = 'text-sm text-gray-600 dark:text-gray-400';
                        }
                    }

                    if (inlineTimerElement) {
                        inlineTimerElement.textContent = `${this.timeRemaining}s`;
                    }

                    if (timeProgressBar) {
                        const progressPercent = Math.max(0, Math.min(100, (this.timeRemaining / timeLimit) * 100));
                        timeProgressBar.style.width = `${progressPercent}%`;
                        timeProgressBar.classList.remove('bg-blue-500', 'bg-yellow-500', 'bg-red-500', 'dark:bg-blue-400', 'dark:bg-yellow-400', 'dark:bg-red-400');
                        if (progressPercent <= 20) {
                            timeProgressBar.classList.add('bg-red-500', 'dark:bg-red-400');
                        } else if (progressPercent <= 50) {
                            timeProgressBar.classList.add('bg-yellow-500', 'dark:bg-yellow-400');
                        } else {
                            timeProgressBar.classList.add('bg-blue-500', 'dark:bg-blue-400');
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
                    timeProgressBar.classList.remove('bg-blue-500', 'bg-yellow-500', 'bg-red-500', 'dark:bg-blue-400', 'dark:bg-yellow-400', 'dark:bg-red-400');
                    timeProgressBar.classList.add('bg-red-500', 'dark:bg-red-400');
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
                
                // Disable all answer buttons
                document.querySelectorAll('.answer-option').forEach(btn => {
                    btn.disabled = true;
                    btn.classList.add('cursor-not-allowed', 'opacity-50');
                });
                
                // Show correct answer
                document.querySelectorAll('.answer-option').forEach((btn, index) => {
                    if (index == this.questions[this.currentQuestionIndex].correct_answer) {
                        btn.classList.add('bg-green-100', 'border-green-500', 'ring-2', 'ring-green-300');
                        btn.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
                    }
                });
            }

            nextQuestion() {
                // Only interviewers can navigate questions
                if (!this.isInterviewer) {
                    alert('Only the interviewer can navigate questions.');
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
                    scoreDisplay.className = 'text-sm font-semibold text-green-600 dark:text-green-400';
                } else if (this.score.percentage >= 60) {
                    scoreDisplay.className = 'text-sm font-semibold text-yellow-600 dark:text-yellow-400';
                } else {
                    scoreDisplay.className = 'text-sm font-semibold text-red-600 dark:text-red-400';
                }
            }

            endQuestions() {
                // Only interviewers can end questions
                if (!this.isInterviewer) {
                    alert('Only the interviewer can end questions.');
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
                            <h4 class="text-2xl font-bold mb-2">Interview Questions Completed!</h4>
                            <div class="text-4xl font-bold ${this.score.percentage >= 80 ? 'text-green-600' : this.score.percentage >= 60 ? 'text-yellow-600' : 'text-red-600'}">
                                ${this.score.percentage}%
                            </div>
                            <p class="text-lg text-gray-600 dark:text-gray-400">
                                ${this.score.correct} out of ${this.score.total} questions correct
                            </p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-blue-600">${this.score.correct}</div>
                                <div class="text-sm text-blue-800 dark:text-blue-200">Correct Answers</div>
                            </div>
                            <div class="bg-red-50 dark:bg-red-900 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-red-600">${this.score.total - this.score.correct}</div>
                                <div class="text-sm text-red-800 dark:text-red-200">Incorrect Answers</div>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-gray-600">${this.answers.length}</div>
                                <div class="text-sm text-gray-800 dark:text-gray-200">Total Questions</div>
                            </div>
                        </div>
                        
                        <div class="text-left">
                            <h5 class="font-semibold mb-3">Performance Summary:</h5>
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
                        <div class="flex justify-between items-center p-2 bg-gray-50 dark:bg-gray-700 rounded">
                            <span class="capitalize font-medium">${difficulty} Level:</span>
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
                    'bg-blue-600', 'dark:bg-blue-400', 'animate-pulse',
                    'bg-blue-300', 'dark:bg-blue-600',
                    'bg-emerald-500', 'dark:bg-emerald-400',
                    'bg-red-500', 'dark:bg-red-400',
                    'bg-amber-500', 'dark:bg-amber-400',
                    'bg-gray-300', 'dark:bg-gray-600'
                );

                switch (status) {
                    case 'correct':
                        currentIndicator.classList.add('bg-emerald-500', 'dark:bg-emerald-400');
                        break;
                    case 'incorrect':
                        currentIndicator.classList.add('bg-red-500', 'dark:bg-red-400');
                        break;
                    case 'timeout':
                        currentIndicator.classList.add('bg-amber-500', 'dark:bg-amber-400');
                        break;
                    default:
                        currentIndicator.classList.add('bg-blue-300', 'dark:bg-blue-600');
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
            
            // Add simulation controls for testing
            videoCall.addSimulationControls();
            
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


