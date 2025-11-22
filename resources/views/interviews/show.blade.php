<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Interview Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h1 class="text-2xl font-bold">{{ $interview->interviewField->name }} Interview</h1>
                            <p class="text-gray-600 dark:text-gray-400">
                                @if($interview->interviewer_id === auth()->id())
                                    Interviewing: {{ $interview->interviewee->name }}
                                @else
                                    Interviewed by: {{ $interview->interviewer->name }}
                                @endif
                            </p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('interviews.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                                Back to Interviews
                            </a>
                            @if($interview->status === 'pending' && $interview->interviewer_id === auth()->id())
                                <form method="POST" action="{{ route('interviews.start', $interview) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                        Start Interview
                                    </button>
                                </form>
                            @elseif($interview->status === 'pending' && $interview->interviewee_id === auth()->id())
                                <a href="{{ route('interviews.video-call', $interview) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    Join Interview
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <h3 class="font-semibold mb-2">Interview Details</h3>
                            <div class="space-y-2">
                                <div>
                                    <span class="text-sm text-gray-500">Field:</span>
                                    <p class="font-medium">{{ $interview->interviewField->name }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Status:</span>
                                    <span class="px-2 py-1 rounded-full text-xs
                                        @if($interview->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($interview->status === 'active') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($interview->status) }}
                                    </span>
                                </div>
                                @if($interview->scheduled_at)
                                <div>
                                    <span class="text-sm text-gray-500">Scheduled:</span>
                                    <p class="font-medium">{{ $interview->scheduled_at->format('M d, Y \a\t g:i A') }}</p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <h3 class="font-semibold mb-2">Participants</h3>
                            <div class="space-y-2">
                                <div>
                                    <span class="text-sm text-gray-500">Interviewer:</span>
                                    <p class="font-medium">{{ $interview->interviewer->name }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Interviewee:</span>
                                    <p class="font-medium">{{ $interview->interviewee->name }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($interview->interviewer_id === auth()->id())
                        <div class="bg-blue-50 dark:bg-blue-900 p-6 rounded-lg mb-6">
                            <h3 class="font-semibold mb-4">Invitation Link</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                Share this link with the candidate to invite them to the interview:
                            </p>
                            @php
                                $invitation = $interview->invitations()->where('invitee_id', $interview->interviewee_id)->first();
                            @endphp
                            @if($invitation)
                                <div class="bg-white dark:bg-gray-800 p-4 rounded border">
                                    <div class="flex items-center space-x-2">
                                        <input type="text" 
                                               value="{{ route('invitations.show', $invitation->token) }}" 
                                               readonly 
                                               class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm bg-gray-50">
                                        <button onclick="copyToClipboard('{{ route('invitations.show', $invitation->token) }}')" 
                                                class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                                            Copy Link
                                        </button>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">
                                    Expires: {{ $invitation->expires_at->format('M d, Y \a\t g:i A') }}
                                </p>
                            @else
                                <p class="text-gray-500">No invitation found for this interview.</p>
                            @endif
                        </div>
                    @endif

                    @if($interview->status === 'active' || $interview->status === 'completed')
                        <div class="bg-green-50 dark:bg-green-900 p-6 rounded-lg">
                            <h3 class="font-semibold mb-4">Interview Session</h3>
                            @if($interview->status === 'active')
                                <p class="text-green-800 dark:text-green-200 mb-4">
                                    The interview is currently in progress. Choose your preferred mode:
                                </p>
                                <div class="flex space-x-4">
                                    <a href="{{ route('interviews.video-call', $interview) }}" 
                                       class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">
                                        Join Video Call
                                    </a>
                                </div>
                            @else
                                <p class="text-green-800 dark:text-green-200">
                                    This interview has been completed.
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Link copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}
</script>
</x-app-layout>
