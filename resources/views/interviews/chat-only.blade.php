<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>Interview Chat - {{ $interview->interviewField->name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="laurin-shell font-sans text-slate-900">
    <a href="#chat-main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:inline-flex focus:min-h-11 focus:items-center focus:rounded-2xl focus:bg-slate-950 focus:px-4 focus:py-2 focus:text-sm focus:font-black focus:text-white focus:shadow-2xl focus:shadow-slate-950/30">
        Skip to chat
    </a>
    <div id="chatToastRail" class="laurin-toast-rail laurin-toast-rail--compact" aria-live="polite" aria-atomic="true"></div>
    <main id="chat-main" tabindex="-1" class="mx-auto flex min-h-screen w-full max-w-6xl flex-col gap-5 px-4 py-6 sm:px-6 lg:px-8">
        <header class="laurin-live-stage p-5 sm:p-6">
            <div class="laurin-live-surface">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Interview chat</p>
                        <h1 class="mt-3 font-display text-3xl font-bold text-white sm:text-4xl">{{ $interview->interviewField->name }}</h1>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="laurin-chip laurin-chip--glass">{{ ucfirst($interview->status) }}</span>
                            <span class="laurin-chip laurin-chip--glass text-cyan-100">Text room</span>
                        </div>
                    </div>
                    <div class="grid gap-3 text-sm sm:grid-cols-2">
                        <div class="laurin-glass-tile px-4 py-3">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-200">Interviewer</p>
                            <p class="mt-1 font-bold text-white">{{ $interview->interviewer->name }}</p>
                        </div>
                        <div class="laurin-glass-tile px-4 py-3">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-200">Interviewee</p>
                            <p class="mt-1 font-bold text-white">{{ $interview->interviewee->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <section class="laurin-card flex min-h-[560px] flex-1 flex-col overflow-hidden rounded-[2rem]" aria-labelledby="conversation-title">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 id="conversation-title" class="font-display text-xl font-bold text-slate-950">Conversation</h2>
                    <p class="text-sm font-semibold text-slate-500">Messages sync automatically.</p>
                </div>
                <div id="connectionStatus" class="laurin-chip laurin-chip--amber" role="status" aria-live="polite">
                    <div class="mr-2 h-2 w-2 animate-pulse rounded-full bg-yellow-500"></div>
                    Connecting to chat...
                </div>
            </div>

            <div id="chatMessages" class="min-h-0 flex-1 overflow-y-auto bg-slate-50/55 p-5" role="log" aria-live="polite" aria-relevant="additions text">
                <div class="flex h-full min-h-80 items-center justify-center text-center">
                    <div class="laurin-empty max-w-sm rounded-[2rem] p-6">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-100 text-violet-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 4v-4z"></path>
                            </svg>
                        </div>
                        <p class="mt-4 font-bold text-slate-950">Start the conversation</p>
                        <p class="mt-1 text-sm font-semibold text-slate-500">Type a message below to begin chatting.</p>
                    </div>
                </div>
            </div>

            <form id="chatForm" class="border-t border-white/80 bg-white/74 p-4 backdrop-blur-xl">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <label for="chatInput" class="sr-only">Message</label>
                    <input type="text" id="chatInput" placeholder="Type your message..."
                           class="laurin-field flex-1 text-slate-900" autocomplete="off">
                    <button id="sendMessage" type="submit" class="laurin-action">
                        Send
                    </button>
                </div>
            </form>
        </section>
    </main>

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

            notify(message, tone = 'info') {
                const rail = document.getElementById('chatToastRail');
                if (!rail) return;

                const styles = ['info', 'danger'];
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
                dismiss.textContent = 'x';
                dismiss.addEventListener('click', () => toast.remove());

                content.append(dot, text, dismiss);
                toast.appendChild(content);
                rail.appendChild(toast);

                setTimeout(() => {
                    toast.classList.add('opacity-0', 'transition', 'duration-300');
                    setTimeout(() => toast.remove(), 320);
                }, 4200);
            }

            initializeChat() {
                const chatInput = document.getElementById('chatInput');
                const sendButton = document.getElementById('sendMessage');
                const chatForm = document.getElementById('chatForm');

                const sendMessage = () => {
                    const message = chatInput.value.trim();
                    if (message) {
                        this.sendMessage(message);
                        chatInput.value = '';
                    }
                };

                chatForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    sendMessage();
                });
            }

            sendMessage(message) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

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
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(() => {
                    this.addMessage(this.userName, message, true);
                }).catch(error => {
                    this.notify('Failed to send message: ' + error.message, 'danger');
                });
            }

            addMessage(sender, message, isOwn = false) {
                const chatMessages = document.getElementById('chatMessages');

                if (chatMessages.textContent.includes('Start the conversation')) {
                    chatMessages.innerHTML = '';
                }

                const messageDiv = document.createElement('div');
                messageDiv.className = `mb-4 flex ${isOwn ? 'justify-end' : 'justify-start'}`;

                const messageContent = document.createElement('div');
                messageContent.className = `max-w-[min(78%,32rem)] rounded-3xl px-4 py-3 shadow-sm ${
                    isOwn
                        ? 'bg-slate-950 text-white'
                        : 'border border-slate-200 bg-white text-slate-900'
                }`;

                messageContent.innerHTML = `
                    <div class="mb-1 text-xs font-black uppercase tracking-[0.16em] opacity-60">${sender}</div>
                    <div class="text-sm font-semibold leading-6">${message}</div>
                `;

                messageDiv.appendChild(messageContent);
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            initializePusher() {
                this.updateStatus('Connected to chat', 'green');
                this.startPollingFallback();
            }

            loadExistingMessages() {
                fetch(`/interviews/${this.interviewId}/chat/messages`)
                    .then(response => response.json())
                    .then(messages => {
                        messages.forEach(message => {
                            this.addMessage(message.sender, message.message, message.sender === this.userName);
                            this.lastMessageId = Math.max(this.lastMessageId, message.id);
                        });
                    })
                    .catch(() => {});
            }

            startPollingFallback() {
                setInterval(() => {
                    this.checkForMessages();
                }, 2000);
            }

            checkForMessages() {
                fetch(`/interviews/${this.interviewId}/chat/messages`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(messages => {
                        const newMessages = messages.filter(msg =>
                            msg.id > this.lastMessageId && msg.sender !== this.userName
                        );

                        newMessages.forEach(message => {
                            this.addMessage(message.sender, message.message, false);
                            this.lastMessageId = Math.max(this.lastMessageId, message.id);
                        });
                    })
                    .catch(() => {});
            }

            updateStatus(message, color) {
                const status = document.getElementById('connectionStatus');
                const colorClasses = {
                    green: 'laurin-chip--emerald',
                    yellow: 'laurin-chip--amber',
                    red: 'laurin-chip--red'
                };
                const dotClasses = {
                    green: 'bg-green-500',
                    yellow: 'bg-yellow-500 animate-pulse',
                    red: 'bg-red-500 animate-pulse'
                };

                status.className = `laurin-chip ${colorClasses[color]}`;
                status.innerHTML = `
                    <div class="mr-2 h-2 w-2 rounded-full ${dotClasses[color]}"></div>
                    ${message}
                `;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            new ChatManager();
        });
    </script>
</body>
</html>
