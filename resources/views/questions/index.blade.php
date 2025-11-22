<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Question Bank') }}
            </h2>
            <a href="{{ route('questions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                Add New Question
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters and Search -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('questions.index') }}" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <!-- Search -->
                            <div>
                                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Search</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                       placeholder="Search questions..." 
                                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            </div>

                            <!-- Field Filter -->
                            <div>
                                <label for="field" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Field</label>
                                <select name="field" id="field" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="">All Fields</option>
                                    @foreach($interviewFields as $field)
                                        <option value="{{ $field->id }}" {{ request('field') == $field->id ? 'selected' : '' }}>
                                            {{ $field->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Difficulty Filter -->
                            <div>
                                <label for="difficulty" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Difficulty</label>
                                <select name="difficulty" id="difficulty" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="">All Levels</option>
                                    @foreach($difficultyLevels as $level)
                                        <option value="{{ $level }}" {{ request('difficulty') == $level ? 'selected' : '' }}>
                                            {{ ucfirst($level) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status Filter -->
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                                <select name="status" id="status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="">All Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-between">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                Apply Filters
                            </button>
                            <a href="{{ route('questions.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                                Clear Filters
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Questions List -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($questions->count() > 0)

                        <div class="space-y-4">
                            @foreach($questions as $question)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3 mb-2">
                                                <h4 class="font-semibold text-lg">{{ $question->interviewField->name }}</h4>
                                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ ucfirst($question->difficulty_level) }}</span>
                                                @if($question->is_active)
                                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Active</span>
                                                @else
                                                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Inactive</span>
                                                @endif
                                            </div>
                                            
                                            <p class="text-gray-700 dark:text-gray-300 mb-3">{{ Str::limit($question->question, 200) }}</p>
                                            
                                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                                <span>Time: {{ $question->time_limit_seconds }}s</span>
                                                <span>Options: {{ count($question->options) }}</span>
                                                <span>Created: {{ $question->created_at->format('M d, Y') }}</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-2 ml-4">
                                            <a href="{{ route('questions.show', $question) }}" 
                                               class="text-blue-600 hover:text-blue-800 text-sm">View</a>
                                            <a href="{{ route('questions.edit', $question) }}" 
                                               class="text-green-600 hover:text-green-800 text-sm">Edit</a>
                                            
                                            <form method="POST" action="{{ route('questions.destroy', $question) }}" 
                                                  class="inline" 
                                                  onsubmit="return confirm('Are you sure you want to delete this question?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $questions->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-gray-400 mb-4">No questions found.</p>
                            <a href="{{ route('questions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                Create Your First Question
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</x-app-layout>