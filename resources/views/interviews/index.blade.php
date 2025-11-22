<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Interviews') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">Your Interviews</h3>
                        <a href="{{ route('interviews.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Create New Interview
                        </a>
                    </div>
                    
                    @if($interviews->count() > 0)
                        <div class="space-y-4">
                            @foreach($interviews as $interview)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-semibold">{{ $interview->interviewField->name }}</h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                                @if($interview->interviewer_id === auth()->id())
                                                    Interviewing: {{ $interview->interviewee->name }}
                                                @else
                                                    Interviewed by: {{ $interview->interviewer->name }}
                                                @endif
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                Status: <span class="capitalize">{{ $interview->status }}</span>
                                            </p>
                                        </div>
                                        <div class="flex space-x-2">
                                            <a href="{{ route('interviews.show', $interview) }}" class="text-blue-600 hover:text-blue-800">View</a>
    @if($interview->status === 'pending')
        @if($interview->isInterviewer())
            <form method="POST" action="{{ route('interviews.start', $interview) }}" class="inline">
                @csrf
                <button type="submit" class="text-green-600 hover:text-green-800">Start</button>
            </form>
        @else
            <a href="{{ route('interviews.video-call', $interview) }}" class="text-blue-600 hover:text-blue-800">Join</a>
        @endif
    @endif
    
                                            @if($interview->isInterviewer() && $interview->status !== 'active')
                                                <form method="POST" action="{{ route('interviews.destroy', $interview) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this interview?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        {{ $interviews->links() }}
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-gray-400">No interviews yet.</p>
                            <a href="{{ route('interviews.create') }}" class="text-blue-600 hover:text-blue-800">Create your first interview</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>