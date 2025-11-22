<!DOCTYPE html>
<html>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Debug Chat</title>
</head>
<body>
    <h1>Debug Chat for {{ auth()->user()->name }}</h1>
    <p>Interview ID: {{ $interview->id }}</p>
    <p>User ID: {{ auth()->id() }}</p>
    <p>Is Participant: {{ $interview->isParticipant() ? 'Yes' : 'No' }}</p>
    <p>User Role: {{ $interview->getUserRole() }}</p>
    
    <div id="debug-info" style="background: #f0f0f0; padding: 10px; margin: 10px 0;">
        <h3>Debug Info:</h3>
        <div id="debug-output"></div>
    </div>
    
    <div id="chatMessages" style="border: 1px solid #ccc; height: 200px; overflow-y: auto; padding: 10px; margin: 10px 0;">
        <div>Chat messages will appear here...</div>
    </div>
    
    <div>
        <input type="text" id="chatInput" placeholder="Type your message..." style="width: 300px; padding: 5px;">
        <button id="sendMessage">Send</button>
        <button id="testConnection">Test Connection</button>
    </div>

    <script>
        const interviewId = {{ $interview->id }};
        const userId = {{ auth()->id() }};
        const userName = '{{ auth()->user()->name }}';
        
        function log(message) {
            const debugOutput = document.getElementById('debug-output');
            debugOutput.innerHTML += '<div>' + new Date().toLocaleTimeString() + ': ' + message + '</div>';
            console.log(message);
        }
        
        function testConnection() {
            log('Testing connection...');
            fetch(`/interviews/${interviewId}/participants`)
            .then(response => {
                log('Participants response status: ' + response.status);
                return response.json();
            })
            .then(data => {
                log('Participants data: ' + JSON.stringify(data));
            })
            .catch(error => {
                log('Connection test error: ' + error.message);
            });
        }
        
        function sendMessage() {
            const message = document.getElementById('chatInput').value.trim();
            if (!message) {
                log('No message to send');
                return;
            }
            
            log('Attempting to send message: ' + message);
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            log('CSRF Token: ' + csrfToken);
            
            fetch(`/interviews/${interviewId}/chat/send`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message: message })
            })
            .then(response => {
                log('Response status: ' + response.status);
                if (!response.ok) {
                    return response.text().then(text => {
                        log('Error response: ' + text);
                        throw new Error(`HTTP ${response.status}: ${text}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                log('Success: ' + JSON.stringify(data));
                addMessage(userName, message, true);
                document.getElementById('chatInput').value = '';
            })
            .catch(error => {
                log('Error: ' + error.message);
                alert('Error: ' + error.message);
            });
        }
        
        function addMessage(sender, message, isOwn = false) {
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages.children.length === 1 && chatMessages.children[0].textContent.includes('Chat messages will appear here')) {
                chatMessages.innerHTML = '';
            }
            
            const messageDiv = document.createElement('div');
            messageDiv.style.marginBottom = '10px';
            messageDiv.style.padding = '5px';
            messageDiv.style.backgroundColor = isOwn ? '#e3f2fd' : '#f5f5f5';
            messageDiv.style.borderRadius = '5px';
            
            messageDiv.innerHTML = `<strong>${sender}:</strong> ${message}`;
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        function loadMessages() {
            log('Loading messages...');
            fetch(`/interviews/${interviewId}/chat/messages`)
            .then(response => {
                log('Messages response status: ' + response.status);
                return response.json();
            })
            .then(messages => {
                log('Loaded ' + messages.length + ' messages');
                messages.forEach(message => {
                    addMessage(message.sender, message.message, message.sender === userName);
                });
            })
            .catch(error => {
                log('Error loading messages: ' + error.message);
            });
        }
        
        // Event listeners
        document.getElementById('sendMessage').addEventListener('click', sendMessage);
        document.getElementById('testConnection').addEventListener('click', testConnection);
        document.getElementById('chatInput').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });
        
        // Initialize
        log('Page loaded for user: ' + userName);
        loadMessages();
    </script>
</body>
</html>

