<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Question Details') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('questions.edit', $question) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Edit Question
                </a>
                <a href="{{ route('questions.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                    Back to Questions
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Question Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                {{ $question->interviewField->name }}
                            </h3>
                            <span class="px-3 py-1 text-sm font-medium rounded-full 
                                @if($question->difficulty_level === 'beginner') bg-green-100 text-green-800
                                @elseif($question->difficulty_level === 'intermediate') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($question->difficulty_level) }}
                            </span>
                            @if($question->is_active)
                                <span class="px-3 py-1 text-sm font-medium rounded-full bg-green-100 text-green-800">
                                    Active
                                </span>
                            @else
                                <span class="px-3 py-1 text-sm font-medium rounded-full bg-red-100 text-red-800">
                                    Inactive
                                </span>
                            @endif
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            
                            <form method="POST" action="{{ route('questions.destroy', $question) }}" 
                                  class="inline" 
                                  onsubmit="return confirm('Are you sure you want to delete this question?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 text-sm rounded-lg bg-red-100 text-red-800 hover:bg-red-200">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Question Content -->
                    <div class="space-y-6">
                        <!-- Question Text -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Question</h4>
                            <p class="text-gray-700 dark:text-gray-300 text-lg">{{ $question->question }}</p>
                        </div>

                        <!-- Answer Options -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">Answer Options</h4>
                            <div class="space-y-2">
                                @foreach($question->options as $index => $option)
                                    <div class="flex items-center space-x-3 p-3 rounded-lg 
                                        @if($option === $question->correct_answer) bg-green-100 dark:bg-green-900 border-2 border-green-300 dark:border-green-700
                                        @else bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600
                                        @endif">
                                        <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium
                                            @if($option === $question->correct_answer) bg-green-600 text-white
                                            @else bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300
                                            @endif">
                                            {{ chr(65 + $index) }}
                                        </span>
                                        <span class="flex-1 text-gray-700 dark:text-gray-300">{{ $option }}</span>
                                        @if($option === $question->correct_answer)
                                            <span class="text-green-600 font-medium">✓ Correct Answer</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Explanation -->
                        @if($question->explanation)
                            <div class="bg-blue-50 dark:bg-blue-900 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-2">Explanation</h4>
                                <p class="text-blue-800 dark:text-blue-200">{{ $question->explanation }}</p>
                            </div>
                        @endif

                        <!-- Question Metadata -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <h5 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Time Limit</h5>
                                <p class="text-gray-700 dark:text-gray-300">{{ $question->time_limit_seconds }} seconds</p>
                            </div>
                            
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <h5 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Created</h5>
                                <p class="text-gray-700 dark:text-gray-300">{{ $question->created_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>
                            
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <h5 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Last Updated</h5>
                                <p class="text-gray-700 dark:text-gray-300">{{ $question->updated_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>
                        </div>

                        <!-- Usage Statistics (if any) -->
                        @if($question->interviewSessions()->exists())
                            <div class="bg-yellow-50 dark:bg-yellow-900 rounded-lg p-4">
                                <h5 class="font-semibold text-yellow-900 dark:text-yellow-100 mb-2">Usage Information</h5>
                                <p class="text-yellow-800 dark:text-yellow-200">
                                    This question has been used in {{ $question->interviewSessions()->count() }} interview session(s).
                                    It cannot be deleted while in use.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

