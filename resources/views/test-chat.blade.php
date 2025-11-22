<!DOCTYPE html>
<html>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat Test</title>
</head>
<body>
    <h1>Chat Test for Interview {{ $interview->id }}</h1>
    <p>User: {{ auth()->user()->name }}</p>
    <p>Role: {{ $interview->getUserRole() }}</p>
    <p>Is Participant: {{ $interview->isParticipant() ? 'Yes' : 'No' }}</p>
    
    <div id="chatMessages" style="border: 1px solid #ccc; height: 200px; overflow-y: auto; padding: 10px; margin: 10px 0;">
        <div>Chat messages will appear here...</div>
    </div>
    
    <div>
        <input type="text" id="chatInput" placeholder="Type your message..." style="width: 300px; padding: 5px;">
        <button id="sendMessage">Send</button>
    </div>

    <script>
        const interviewId = {{ $interview->id }};
        const userName = '{{ auth()->user()->name }}';
        
        function sendMessage() {
            const message = document.getElementById('chatInput').value.trim();
            if (!message) return;
            
            console.log('Sending message:', message);
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(`/interviews/${interviewId}/chat/send`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message: message })
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    return response.text().then(text => {
                        console.error('Error response:', text);
                        throw new Error(`HTTP ${response.status}: ${text}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                console.log('Success:', data);
                addMessage(userName, message, true);
                document.getElementById('chatInput').value = '';
            })
            .catch(error => {
                console.error('Error:', error);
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
            
            messageDiv.innerHTML = `
                <strong>${sender}:</strong> ${message}
            `;
            
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        function loadMessages() {
            fetch(`/interviews/${interviewId}/chat/messages`)
            .then(response => response.json())
            .then(messages => {
                console.log('Loaded messages:', messages);
                messages.forEach(message => {
                    addMessage(message.sender, message.message, message.sender === userName);
                });
            })
            .catch(error => {
                console.error('Error loading messages:', error);
            });
        }
        
        // Event listeners
        document.getElementById('sendMessage').addEventListener('click', sendMessage);
        document.getElementById('chatInput').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });
        
        // Load existing messages
        loadMessages();
    </script>
</body>
</html>

