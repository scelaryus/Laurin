<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Matchmaking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if($existingQueue)
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-6 mb-6">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100">Already in Queue</h3>
                            <p class="text-blue-700 dark:text-blue-300 mt-1">
                                You are already in the matchmaking queue for <strong>{{ $existingQueue->interviewField->name }}</strong>.
                            </p>
                            <a href="{{ route('matchmaking.waiting-room') }}" class="inline-block mt-3 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
                                Go to Waiting Room
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                            Find Your Interview Match
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Select your preferred interview field and role. We'll match you with another user for a practice interview session.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('matchmaking.join') }}">
                        @csrf

                        <!-- Interview Field -->
                        <div class="mb-6">
                            <label for="interview_field_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Interview Field <span class="text-red-500">*</span>
                            </label>
                            <select name="interview_field_id" id="interview_field_id" required
                                    class="w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-200 dark:focus:ring-indigo-800 rounded-xl shadow-sm px-4 py-3 text-base font-medium transition-all duration-200">
                                <option value="">Select an interview field</option>
                                @foreach($interviewFields as $field)
                                    <option value="{{ $field->id }}" {{ old('interview_field_id') == $field->id ? 'selected' : '' }}>
                                        {{ $field->name }} 
                                        @if($field->difficulty_level)
                                            ({{ ucfirst($field->difficulty_level) }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('interview_field_id')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Preferred Role -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                                Preferred Role
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <label class="relative flex items-center p-4 border-2 border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:border-indigo-400 dark:hover:border-indigo-500 transition-colors">
                                    <input type="radio" name="preferred_role" value="interviewer" {{ old('preferred_role', 'any') == 'interviewer' ? 'checked' : '' }} class="sr-only">
                                    <div class="flex-1">
                                        <div class="font-semibold text-gray-900 dark:text-gray-100">Interviewer</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Ask questions and evaluate</div>
                                    </div>
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400 ml-2 hidden peer-checked:block" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </label>

                                <label class="relative flex items-center p-4 border-2 border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:border-indigo-400 dark:hover:border-indigo-500 transition-colors">
                                    <input type="radio" name="preferred_role" value="interviewee" {{ old('preferred_role', 'any') == 'interviewee' ? 'checked' : '' }} class="sr-only">
                                    <div class="flex-1">
                                        <div class="font-semibold text-gray-900 dark:text-gray-100">Interviewee</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Answer questions and practice</div>
                                    </div>
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400 ml-2 hidden peer-checked:block" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </label>

                                <label class="relative flex items-center p-4 border-2 border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:border-indigo-400 dark:hover:border-indigo-500 transition-colors">
                                    <input type="radio" name="preferred_role" value="any" {{ old('preferred_role', 'any') == 'any' ? 'checked' : '' }} class="sr-only">
                                    <div class="flex-1">
                                        <div class="font-semibold text-gray-900 dark:text-gray-100">Any</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Flexible with either role</div>
                                    </div>
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400 ml-2 hidden peer-checked:block" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </label>
                            </div>
                            @error('preferred_role')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('dashboard') }}" class="px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                Cancel
                            </a>
                            <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition-colors shadow-lg hover:shadow-xl">
                                Join Matchmaking Queue
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Section -->
            <div class="mt-6 bg-gray-50 dark:bg-gray-700/50 rounded-xl p-6">
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-3 flex items-center">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    How It Works
                </h4>
                <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                    <li class="flex items-start">
                        <span class="text-indigo-600 dark:text-indigo-400 mr-2">•</span>
                        Select your interview field and preferred role
                    </li>
                    <li class="flex items-start">
                        <span class="text-indigo-600 dark:text-indigo-400 mr-2">•</span>
                        We'll match you with another user looking for the opposite role
                    </li>
                    <li class="flex items-start">
                        <span class="text-indigo-600 dark:text-indigo-400 mr-2">•</span>
                        Once matched, you'll be redirected to start your interview
                    </li>
                    <li class="flex items-start">
                        <span class="text-indigo-600 dark:text-indigo-400 mr-2">•</span>
                        If no match is found immediately, you'll wait in the queue
                    </li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>

