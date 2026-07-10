<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Private interview</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">{{ $interview->interviewField->name }} Interview</h1>
                <p class="mt-2 max-w-2xl text-slate-600">
                    @if($interview->interviewer_id === auth()->id())
                        Interviewing {{ $interview->interviewee->name }}
                    @else
                        Interviewed by {{ $interview->interviewer->name }}
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('interviews.index') }}" class="laurin-ghost">Back</a>
                @if($interview->status === 'pending' && $interview->interviewer_id === auth()->id())
                    <form method="POST" action="{{ route('interviews.start', $interview) }}">
                        @csrf
                        <button type="submit" class="laurin-action">Start interview</button>
                    </form>
                @elseif($interview->status === 'pending' && $interview->interviewee_id === auth()->id())
                    <a href="{{ route('interviews.video-call', $interview) }}" class="laurin-action">Join interview</a>
                @elseif($interview->status === 'active')
                    <a href="{{ route('interviews.session', $interview) }}" class="laurin-ghost">Guided session</a>
                    <a href="{{ route('interviews.video-call', $interview) }}" class="laurin-action">Join call</a>
                @endif
            </div>
        </div>
    </x-slot>

    @php
        $statusClass = match($interview->status) {
            'pending' => 'border-amber-100 bg-amber-50 text-amber-700',
            'active' => 'border-emerald-100 bg-emerald-50 text-emerald-700',
            'completed' => 'border-slate-200 bg-slate-100 text-slate-700',
            default => 'border-slate-200 bg-white/70 text-slate-600',
        };

        $scheduledLabel = $interview->scheduled_at?->format('M d, Y g:i A') ?? 'Flexible start';
        $durationLabel = $interview->duration_minutes ? $interview->duration_minutes . ' min' : ($interview->settings['time_limit'] ?? 45) . ' min';
        $questionCount = $interview->settings['question_count'] ?? 8;
        $timeline = [
            ['label' => 'Scheduled', 'value' => $scheduledLabel, 'active' => true],
            ['label' => 'Started', 'value' => $interview->started_at?->format('M d, Y g:i A') ?? 'Waiting', 'active' => in_array($interview->status, ['active', 'completed'])],
            ['label' => 'Completed', 'value' => $interview->completed_at?->format('M d, Y g:i A') ?? 'Not yet', 'active' => $interview->status === 'completed'],
        ];
    @endphp

    <div class="laurin-page">
        <div id="interviewToastRail" class="laurin-toast-rail"></div>
        <section class="laurin-live-stage p-6 sm:p-8">
            <div class="laurin-live-surface">
                <div class="grid gap-7 lg:grid-cols-[1fr_0.38fr] lg:items-stretch">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="laurin-chip laurin-chip--glass text-cyan-100">{{ $interview->interviewField->name }}</span>
                            <span class="laurin-chip laurin-chip--glass">{{ ucfirst($interview->status) }}</span>
                            <span class="laurin-chip laurin-chip--glass text-violet-100">{{ $scheduledLabel }}</span>
                        </div>

                        <h2 class="mt-8 max-w-4xl font-display text-4xl font-bold leading-tight text-white sm:text-5xl">
                            {{ $interview->interviewField->name }} briefing room
                        </h2>
                        <p class="mt-5 max-w-3xl text-lg font-semibold leading-8 text-slate-300">
                            A private practice session between {{ $interview->interviewer->name }} and {{ $interview->interviewee->name }}, tuned for focused feedback and a clean live-call handoff.
                        </p>

                        <div class="mt-8 grid gap-3 sm:grid-cols-3">
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">Questions</p>
                                <p class="mt-2 font-display text-3xl font-bold text-white">{{ $questionCount }}</p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">Duration</p>
                                <p class="mt-2 font-display text-3xl font-bold text-white">{{ $durationLabel }}</p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">Mode</p>
                                <p class="mt-2 font-display text-3xl font-bold text-white">Private</p>
                            </div>
                        </div>
                    </div>

                    <aside class="laurin-glass-tile flex flex-col justify-between p-5">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Current state</p>
                            <p class="mt-4 font-display text-5xl font-bold">{{ ucfirst($interview->status) }}</p>
                            <p class="mt-4 text-sm font-semibold leading-6 text-slate-300">
                                @if($interview->status === 'active')
                                    The interview is live. Join the call to keep the session moving.
                                @elseif($interview->status === 'completed')
                                    The session has wrapped. Review feedback and results when available.
                                @else
                                    The session is queued and ready for the interviewer to start.
                                @endif
                            </p>
                        </div>
                        <div class="mt-8 space-y-3">
                            @if($interview->status === 'active')
                                <a href="{{ route('interviews.session', $interview) }}" class="laurin-ghost w-full">Open guided session</a>
                                <a href="{{ route('interviews.video-call', $interview) }}" class="laurin-action w-full">Join video call</a>
                            @elseif($interview->status === 'pending' && $interview->interviewer_id === auth()->id())
                                <form method="POST" action="{{ route('interviews.start', $interview) }}">
                                    @csrf
                                    <button type="submit" class="laurin-action w-full">Start interview</button>
                                </form>
                            @elseif($interview->status === 'pending' && $interview->interviewee_id === auth()->id())
                                <a href="{{ route('interviews.video-call', $interview) }}" class="laurin-action w-full">Join interview</a>
                            @endif
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_0.42fr]">
            <section class="laurin-card rounded-[2rem] p-6 sm:p-8">
                <p class="laurin-kicker">Participants</p>
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    @foreach([
                        ['role' => 'Interviewer', 'user' => $interview->interviewer, 'tone' => 'from-violet-600 to-pink-500'],
                        ['role' => 'Interviewee', 'user' => $interview->interviewee, 'tone' => 'from-cyan-500 to-emerald-500'],
                    ] as $participant)
                        <div class="laurin-tile rounded-[1.75rem] p-5">
                            <div class="flex items-center gap-4">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $participant['tone'] }} text-lg font-black text-white shadow-lg shadow-violet-500/20">
                                    {{ Str::of($participant['user']->name)->substr(0, 1)->upper() }}
                                </div>
                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">{{ $participant['role'] }}</p>
                                    <p class="mt-1 font-display text-2xl font-bold text-slate-950">{{ $participant['user']->name }}</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-500">{{ $participant['user']->email }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($interview->interviewer_id === auth()->id())
                    <div class="laurin-callout laurin-callout--info mt-6 p-5">
                        <h2 class="font-display text-2xl font-bold text-blue-950">Invitation link</h2>
                        <p class="mt-2 text-sm font-semibold leading-6 text-slate-700">Share this link with the candidate to invite them to the interview.</p>
                        @php
                            $invitation = $interview->invitations()->where('invitee_id', $interview->interviewee_id)->first();
                        @endphp
                        @if($invitation)
                            <div class="laurin-callout mt-4 flex flex-col gap-3 p-3 sm:flex-row">
                                <input type="text" value="{{ route('invitations.show', $invitation->token) }}" readonly class="laurin-field flex-1 text-sm text-slate-700">
                                <button type="button" onclick="copyToClipboard('{{ route('invitations.show', $invitation->token) }}')" class="laurin-action">Copy</button>
                            </div>
                            <p class="mt-2 text-xs font-bold uppercase text-blue-700">Expires {{ $invitation->expires_at->format('M d, Y g:i A') }}</p>
                        @else
                            <p class="mt-4 text-sm font-semibold text-blue-800">No invitation found for this interview.</p>
                        @endif
                    </div>
                @endif
            </section>

            <aside class="space-y-6">
                <div class="laurin-card rounded-[2rem] p-6">
                    <p class="laurin-kicker">Timeline</p>
                    <div class="mt-6 space-y-4">
                        @foreach($timeline as $item)
                            <div class="flex gap-3">
                                <span class="mt-1 h-3 w-3 shrink-0 rounded-full {{ $item['active'] ? 'bg-violet-600 shadow-[0_0_18px_rgba(124,58,237,0.55)]' : 'bg-slate-300' }}"></span>
                                <div>
                                    <p class="font-bold text-slate-950">{{ $item['label'] }}</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-500">{{ $item['value'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="laurin-card rounded-[2rem] p-6">
                    <p class="text-sm font-black uppercase text-slate-500">Field focus</p>
                    <p class="mt-2 text-lg font-bold text-slate-950">{{ $interview->interviewField->description ?? 'Practice questions and feedback for this selected field.' }}</p>
                </div>
            </aside>
        </div>
    </div>

    <script>
        function showInterviewToast(message, tone = 'success') {
            const rail = document.getElementById('interviewToastRail');
            if (!rail) return;

            const styles = ['success', 'danger'];
            const toneClass = styles.includes(tone) ? tone : 'success';

            const toast = document.createElement('div');
            toast.className = `laurin-toast laurin-toast--${toneClass}`;
            toast.textContent = message;
            rail.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('opacity-0', 'transition', 'duration-300');
                setTimeout(() => toast.remove(), 320);
            }, 3600);
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                showInterviewToast('Link copied to clipboard.');
            }, function() {
                showInterviewToast('Could not copy the link.', 'danger');
            });
        }
    </script>
</x-app-layout>
