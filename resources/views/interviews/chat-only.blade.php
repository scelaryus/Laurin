<!DOCTYPE html>
<html>
<head>
    <title>Interview Chat - {{ $interview->interviewField->name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4 max-w-4xl">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Interview Chat</h1>
                    <p class="text-gray-600">{{ $interview->interviewField->name }} - {{ $interview->status }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Interviewer: {{ $interview->interviewer->name }}</p>
                    <p class="text-sm text-gray-500">Interviewee: {{ $interview->interviewee->name }}</p>
                </div>
            </div>
        </div>

        <!-- Chat Interface -->
        <div class="bg-white rounded-lg shadow-sm">
            <!-- Chat Messages -->
            <div id="chatMessages" class="h-96 overflow-y-auto p-4 border-b">
                <div class="text-center text-gray-500 py-8">
                    <div class="text-4xl mb-4">💬</div>
                    <p>Start the conversation!</p>
                    <p class="text-sm">Type a message below to begin chatting.</p>
                </div>
            </div>
            
            <!-- Chat Input -->
            <div class="p-4">
                <div class="flex space-x-2">
                    <input type="text" id="chatInput" placeholder="Type your message..." 
                           class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <button id="sendMessage" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                        Send
                    </button>
                </div>
            </div>
        </div>

        <!-- Connection Status -->
        <div class="mt-4 text-center">
            <div id="connectionStatus" class="inline-flex items-center px-4 py-2 rounded-full text-sm bg-yellow-100 text-yellow-800">
                <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2 animate-pulse"></div>
                Connecting to chat...
            </div>
        </div>

        <!-- Debug Info -->
        <div class="mt-6 bg-blue-50 rounded-lg p-4">
            <h3 class="font-semibold text-blue-800 mb-2">Debug Information</h3>
            <div class="text-sm text-blue-700">
                <p><strong>Interview ID:</strong> {{ $interview->id }}</p>
                <p><strong>User:</strong> {{ auth()->user()->name }}</p>
                <p><strong>CSRF Token:</strong> {{ csrf_token() }}</p>
                <p><strong>Send URL:</strong> /interviews/{{ $interview->id }}/chat/send</p>
                <p><strong>Messages URL:</strong> /interviews/{{ $interview->id }}/chat/messages</p>
                <p><strong>Instructions:</strong> Open F12 → Console tab to see debug logs</p>
            </div>
        </div>

        <!-- Testing Instructions -->
        <div class="mt-6 bg-blue-50 rounded-lg p-4">
            <h3 class="font-semibold text-blue-800 mb-2">Testing Instructions</h3>
            <div class="text-sm text-blue-700 space-y-1">
                <p><strong>Test Real-time Chat:</strong></p>
                <ul class="list-disc list-inside ml-4 space-y-1">
                    <li>Open this page in 2 different browser windows</li>
                    <li>Login as different users (Admin + Candidate)</li>
                    <li>Type messages in one window</li>
                    <li>Messages should appear in the other window</li>
                </ul>
                <p class="mt-2"><strong>Mobile Testing:</strong> Use mobile + PC for real testing</p>
            </div>
        </div>
    </div>

    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        class ChatManager {
            constructor() {
                this.interviewId = {{ $interview->id }};
                this.userName = '{{ auth()->user()->name }}';
                this.isConnected = false;
                this.messageQueue = [];
                this.lastMessageId = 0;
                
                this.initializeChat();
                this.loadExistingMessages();
                this.initializePusher();
            }

            initializeChat() {
                const chatInput = document.getElementById('chatInput');
                const sendButton = document.getElementById('sendMessage');

                const sendMessage = () => {
                    const message = chatInput.value.trim();
                    if (message) {
                        this.sendMessage(message);
                        chatInput.value = '';
                    }
                };

                sendButton.addEventListener('click', sendMessage);
                chatInput.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        sendMessage();
                    }
                });
            }

            sendMessage(message) {
                console.log('Sending message:', message);
                
                // Send to server first
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                console.log('CSRF Token:', csrfToken);
                
                fetch(`/interviews/${this.interviewId}/chat/send`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || ''
                    },
                    body: JSON.stringify({
                        message: message
                    })
                }).then(response => {
                    console.log('Send response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Message sent successfully:', data);
                    // Add to local chat after successful send
                    this.addMessage(this.userName, message, true);
                }).catch(error => {
                    console.error('Error sending message:', error);
                    alert('Failed to send message: ' + error.message);
                });
            }

            addMessage(sender, message, isOwn = false) {
                const chatMessages = document.getElementById('chatMessages');
                
                // Clear placeholder
                if (chatMessages.children.length === 1 && chatMessages.children[0].textContent.includes('Start the conversation!')) {
                    chatMessages.innerHTML = '';
                }

                const messageDiv = document.createElement('div');
                messageDiv.className = `mb-4 ${isOwn ? 'text-right' : 'text-left'}`;
                
                const messageContent = document.createElement('div');
                messageContent.className = `inline-block max-w-xs px-4 py-2 rounded-lg ${
                    isOwn 
                        ? 'bg-blue-600 text-white' 
                        : 'bg-gray-200 text-gray-900'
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

            initializePusher() {
                // Use simple polling that actually works
                this.updateStatus('Connected to chat', 'green');
                this.startPollingFallback();
            }

            loadExistingMessages() {
                // Load existing messages from database
                fetch(`/interviews/${this.interviewId}/chat/messages`)
                    .then(response => response.json())
                    .then(messages => {
                        messages.forEach(message => {
                            this.addMessage(message.sender, message.message, message.sender === this.userName);
                            this.lastMessageId = Math.max(this.lastMessageId, message.id);
                        });
                    })
                    .catch(error => {
                        console.log('Could not load existing messages');
                    });
            }

            startPollingFallback() {
                // Poll for new messages every 2 seconds
                setInterval(() => {
                    this.checkForMessages();
                }, 2000);
            }

            checkForMessages() {
                // Check for new messages from database
                fetch(`/interviews/${this.interviewId}/chat/messages`)
                    .then(response => {
                        console.log('Messages response status:', response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(messages => {
                        console.log('Checking messages:', messages.length, 'total messages');
                        // Only show new messages
                        const newMessages = messages.filter(msg => 
                            msg.id > this.lastMessageId && msg.sender !== this.userName
                        );
                        
                        console.log('New messages found:', newMessages.length);
                        newMessages.forEach(message => {
                            console.log('Adding message from:', message.sender, ':', message.message);
                            this.addMessage(message.sender, message.message, false);
                            this.lastMessageId = Math.max(this.lastMessageId, message.id);
                        });
                    })
                    .catch(error => {
                        console.log('Could not check for new messages:', error);
                    });
            }

            updateStatus(message, color) {
                const status = document.getElementById('connectionStatus');
                const colorClasses = {
                    green: 'bg-green-100 text-green-800',
                    yellow: 'bg-yellow-100 text-yellow-800',
                    red: 'bg-red-100 text-red-800'
                };
                
                status.className = `inline-flex items-center px-4 py-2 rounded-full text-sm ${colorClasses[color]}`;
                status.innerHTML = `
                    <div class="w-2 h-2 bg-${color}-500 rounded-full mr-2 ${color === 'green' ? '' : 'animate-pulse'}"></div>
                    ${message}
                `;
            }
        }

        // Initialize chat when page loads
        document.addEventListener('DOMContentLoaded', () => {
            new ChatManager();
        });
    </script>
</body>
</html>
