<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Create New Question') }}
            </h2>
            <a href="{{ route('questions.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                Back to Questions
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('questions.store') }}" class="space-y-6">
                        @csrf

                        <!-- Interview Field -->
                        <div>
                            <label for="interview_field_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Interview Field <span class="text-red-500">*</span>
                            </label>
                            <select name="interview_field_id" id="interview_field_id" required
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">Select an interview field</option>
                                @foreach($interviewFields as $field)
                                    <option value="{{ $field->id }}" {{ old('interview_field_id') == $field->id ? 'selected' : '' }}>
                                        {{ $field->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('interview_field_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Question Text -->
                        <div>
                            <label for="question" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Question <span class="text-red-500">*</span>
                            </label>
                            <textarea name="question" id="question" rows="4" required
                                      placeholder="Enter your question here..."
                                      class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('question') }}</textarea>
                            @error('question')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Answer Options -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Answer Options <span class="text-red-500">*</span>
                            </label>
                            <div id="options-container" class="space-y-3">
                                <div class="option-row flex items-center space-x-3">
                                    <input type="text" name="options[]" placeholder="Option 1" required
                                           class="flex-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                           value="{{ old('options.0') }}">
                                    <button type="button" onclick="removeOption(this)" class="text-red-600 hover:text-red-800 hidden">
                                        Remove
                                    </button>
                                </div>
                                <div class="option-row flex items-center space-x-3">
                                    <input type="text" name="options[]" placeholder="Option 2" required
                                           class="flex-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                           value="{{ old('options.1') }}">
                                    <button type="button" onclick="removeOption(this)" class="text-red-600 hover:text-red-800 hidden">
                                        Remove
                                    </button>
                                </div>
                            </div>
                            <button type="button" onclick="addOption()" class="mt-2 text-blue-600 hover:text-blue-800 text-sm">
                                + Add Another Option
                            </button>
                            @error('options')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Correct Answer -->
                        <div>
                            <label for="correct_answer" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Correct Answer <span class="text-red-500">*</span>
                            </label>
                            <select name="correct_answer" id="correct_answer" required
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">Select the correct answer</option>
                            </select>
                            @error('correct_answer')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Explanation -->
                        <div>
                            <label for="explanation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Explanation
                            </label>
                            <textarea name="explanation" id="explanation" rows="3"
                                      placeholder="Provide an explanation for the correct answer (optional)..."
                                      class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('explanation') }}</textarea>
                            @error('explanation')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Difficulty Level -->
                        <div>
                            <label for="difficulty_level" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Difficulty Level <span class="text-red-500">*</span>
                            </label>
                            <select name="difficulty_level" id="difficulty_level" required
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">Select difficulty level</option>
                                @foreach($difficultyLevels as $level)
                                    <option value="{{ $level }}" {{ old('difficulty_level') == $level ? 'selected' : '' }}>
                                        {{ ucfirst($level) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('difficulty_level')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Time Limit -->
                        <div>
                            <label for="time_limit_seconds" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Time Limit (seconds) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="time_limit_seconds" id="time_limit_seconds" 
                                   min="30" max="600" value="{{ old('time_limit_seconds', 60) }}" required
                                   class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <p class="mt-1 text-sm text-gray-500">Minimum 30 seconds, maximum 600 seconds (10 minutes)</p>
                            @error('time_limit_seconds')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Active Status -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" 
                                   {{ old('is_active', true) ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                                Make this question active (available for interviews)
                            </label>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('questions.index') }}" 
                               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                Create Question
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let optionCount = 2;

        function addOption() {
            const container = document.getElementById('options-container');
            const optionRow = document.createElement('div');
            optionRow.className = 'option-row flex items-center space-x-3';
            optionRow.innerHTML = `
                <input type="text" name="options[]" placeholder="Option ${optionCount + 1}" required
                       class="flex-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                <button type="button" onclick="removeOption(this)" class="text-red-600 hover:text-red-800">
                    Remove
                </button>
            `;
            container.appendChild(optionRow);
            optionCount++;
            updateCorrectAnswerOptions();
        }

        function removeOption(button) {
            const optionRow = button.parentElement;
            optionRow.remove();
            updateCorrectAnswerOptions();
        }

        function updateCorrectAnswerOptions() {
            const correctAnswerSelect = document.getElementById('correct_answer');
            const optionInputs = document.querySelectorAll('input[name="options[]"]');
            
            // Clear existing options
            correctAnswerSelect.innerHTML = '<option value="">Select the correct answer</option>';
            
            // Add options from input fields
            optionInputs.forEach((input, index) => {
                if (input.value.trim()) {
                    const option = document.createElement('option');
                    option.value = input.value;
                    option.textContent = input.value;
                    correctAnswerSelect.appendChild(option);
                }
            });
        }

        // Update correct answer options when input values change
        document.addEventListener('DOMContentLoaded', function() {
            const optionInputs = document.querySelectorAll('input[name="options[]"]');
            optionInputs.forEach(input => {
                input.addEventListener('input', updateCorrectAnswerOptions);
            });
            
            // Set old values if form was submitted with errors
            @if(old('options'))
                const oldOptions = @json(old('options'));
                oldOptions.forEach((option, index) => {
                    if (optionInputs[index]) {
                        optionInputs[index].value = option;
                    }
                });
                updateCorrectAnswerOptions();
            @endif
        });
    </script>
</x-app-layout>

