<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Invitation Processed') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 text-center">
                    <div class="mb-8">
                        <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                            Invitation Already Processed
                        </h1>
                        <p class="text-lg text-gray-600 dark:text-gray-400">
                            This interview invitation has already been {{ $invitation->status }}.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg mb-8">
                        <div class="space-y-3">
                            <div>
                                <span class="font-medium">Interview Field:</span>
                                <span class="ml-2">{{ $invitation->interview->interviewField->name }}</span>
                            </div>
                            <div>
                                <span class="font-medium">Interviewer:</span>
                                <span class="ml-2">{{ $invitation->inviter->name }}</span>
                            </div>
                            <div>
                                <span class="font-medium">Status:</span>
                                <span class="ml-2 capitalize px-2 py-1 rounded-full text-sm
                                    @if($invitation->status === 'accepted') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ $invitation->status }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-center space-x-4">
                        @if($invitation->status === 'accepted')
                            <a href="{{ route('interviews.video-call', $invitation->interview) }}" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold">
                                Join Interview
                            </a>
                        @endif
                        <a href="{{ route('dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold">
                            Go to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
