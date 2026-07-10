<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Question library</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Edit question</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Refine the prompt, answer set, scoring context, and pacing.</p>
            </div>
            <a href="{{ route('questions.index') }}" class="laurin-ghost">Back to questions</a>
        </div>
    </x-slot>

    <div class="laurin-page">
        <div class="grid gap-6 lg:grid-cols-[0.7fr_1fr]">
            <aside class="order-2 space-y-6 lg:order-1">
                <section class="laurin-live-stage p-6">
                    <div class="laurin-live-surface">
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Current setup</p>
                        <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-white">{{ $question->interviewField->name ?? 'Interview field' }}</h2>
                        <p class="mt-3 text-sm font-semibold leading-6 text-slate-300">Refine this prompt without losing sight of how it appears during a live interview.</p>

                        <div class="laurin-glass-tile mt-6 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-200">Prompt preview</p>
                            <p class="mt-3 font-display text-2xl font-bold leading-tight">{{ Str::limit($question->question, 120) }}</p>
                            <div class="mt-5 grid gap-2">
                                @foreach(array_slice($question->options ?? [], 0, 3) as $option)
                                    <div @class([
                                        'rounded-2xl px-4 py-3 text-sm font-semibold',
                                        'bg-emerald-300/15 text-emerald-100 font-black' => $option === $question->correct_answer,
                                        'bg-white/10 text-white' => $option !== $question->correct_answer,
                                    ])>{{ $option }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>

                <section class="laurin-card rounded-[2rem] p-6">
                    <p class="laurin-kicker">Question status</p>
                    <div class="mt-6 grid gap-3">
                        <div class="laurin-tile rounded-3xl p-5">
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-400">Difficulty</p>
                            <p class="mt-2 text-lg font-bold capitalize text-slate-950">{{ $question->difficulty_level }}</p>
                        </div>
                        <div class="laurin-tile rounded-3xl p-5">
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-400">Time limit</p>
                            <p class="mt-2 text-lg font-bold text-slate-950">{{ $question->time_limit_seconds }} seconds</p>
                        </div>
                        <div class="rounded-3xl bg-slate-950 p-5 text-white">
                            <p class="text-sm font-semibold text-violet-200">Status</p>
                            <p class="mt-2 text-xl font-bold">{{ $question->is_active ? 'Active in interviews' : 'Draft question' }}</p>
                        </div>
                    </div>
                </section>
            </aside>

            <section class="laurin-card order-1 rounded-[2rem] p-6 sm:p-8 lg:order-2">
                <form method="POST" action="{{ route('questions.update', $question) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="laurin-tile rounded-3xl p-4">
                        <label for="interview_field_id" class="laurin-label">Interview field <span class="laurin-required">*</span></label>
                        <select name="interview_field_id" id="interview_field_id" required class="laurin-field mt-2 block w-full text-slate-900">
                            <option value="">Select an interview field</option>
                            @foreach($interviewFields as $field)
                                <option value="{{ $field->id }}" {{ (old('interview_field_id', $question->interview_field_id) == $field->id) ? 'selected' : '' }}>{{ $field->name }}</option>
                            @endforeach
                        </select>
                        @error('interview_field_id')
                            <p class="laurin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="laurin-tile rounded-3xl p-4">
                        <label for="question" class="laurin-label">Question <span class="laurin-required">*</span></label>
                        <textarea name="question" id="question" rows="4" required
                                  placeholder="Enter your interview question..."
                                  class="laurin-field mt-2 block min-h-32 w-full resize-y text-slate-900">{{ old('question', $question->question) }}</textarea>
                        @error('question')
                            <p class="laurin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="laurin-tile rounded-3xl p-4">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <label class="laurin-label">Answer options <span class="laurin-required">*</span></label>
                                <p class="mt-1 text-sm font-semibold text-slate-500">Keep at least two strong choices. The correct answer list updates as you type.</p>
                            </div>
                            <span id="option-count-label" class="laurin-chip laurin-chip--violet">{{ count($question->options) }} options</span>
                        </div>
                        <div id="options-container" class="mt-2 space-y-3">
                            @foreach($question->options as $index => $option)
                                <div class="option-row flex flex-col gap-2 sm:flex-row sm:items-center">
                                    <input type="text" name="options[]" placeholder="Option {{ $index + 1 }}" required
                                           value="{{ old('options.' . $index, $option) }}"
                                           class="laurin-field flex-1 text-slate-900">
                                    <button type="button" onclick="removeOption(this)"
                                            class="{{ count($question->options) <= 2 ? 'hidden' : '' }} laurin-danger-ghost text-sm">
                                        Remove
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <p id="option-builder-status" class="laurin-callout mt-3 text-sm font-bold" role="status" aria-live="polite">
                            Answer options are ready. Choose the correct answer below.
                        </p>
                        <button type="button" onclick="addOption()" class="laurin-ghost mt-3">Add option</button>
                        @error('options')
                            <p class="laurin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="laurin-tile rounded-3xl p-4">
                        <label for="correct_answer" class="laurin-label">Correct answer <span class="laurin-required">*</span></label>
                        <select name="correct_answer" id="correct_answer" required class="laurin-field mt-2 block w-full text-slate-900">
                            <option value="">Select the correct answer</option>
                        </select>
                        @error('correct_answer')
                            <p class="laurin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="laurin-tile rounded-3xl p-4">
                        <label for="explanation" class="laurin-label">Explanation</label>
                        <textarea name="explanation" id="explanation" rows="3"
                                  placeholder="Explain why the correct answer is right."
                                  class="laurin-field mt-2 block min-h-28 w-full resize-y text-slate-900">{{ old('explanation', $question->explanation) }}</textarea>
                        @error('explanation')
                            <p class="laurin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="laurin-tile rounded-3xl p-4">
                            <label for="difficulty_level" class="laurin-label">Difficulty <span class="laurin-required">*</span></label>
                            <select name="difficulty_level" id="difficulty_level" required class="laurin-field mt-2 block w-full text-slate-900">
                                <option value="">Select difficulty level</option>
                                @foreach($difficultyLevels as $level)
                                    <option value="{{ $level }}" {{ (old('difficulty_level', $question->difficulty_level) == $level) ? 'selected' : '' }}>{{ ucfirst($level) }}</option>
                                @endforeach
                            </select>
                            @error('difficulty_level')
                                <p class="laurin-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="laurin-tile rounded-3xl p-4">
                            <label for="time_limit_seconds" class="laurin-label">Time limit <span class="laurin-required">*</span></label>
                            <input type="number" name="time_limit_seconds" id="time_limit_seconds"
                                   min="30" max="600" value="{{ old('time_limit_seconds', $question->time_limit_seconds) }}" required
                                   class="laurin-field mt-2 block w-full text-slate-900">
                            <p class="mt-2 text-sm font-semibold text-slate-500">30 seconds to 10 minutes.</p>
                            @error('time_limit_seconds')
                                <p class="laurin-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <label for="is_active" class="laurin-tile flex cursor-pointer items-center justify-between gap-4 rounded-3xl p-4">
                        <span class="text-sm font-bold text-slate-700">Make this question active for interviews</span>
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                               {{ old('is_active', $question->is_active) ? 'checked' : '' }}
                               class="sr-only">
                        <span class="laurin-switch" aria-hidden="true"></span>
                    </label>

                    <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                        <a href="{{ route('questions.index') }}" class="laurin-ghost">Cancel</a>
                        <button type="submit" class="laurin-action">Update question</button>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <script>
        let optionCount = {{ count($question->options) }};

        function addOption() {
            const container = document.getElementById('options-container');
            const optionRow = document.createElement('div');
            optionRow.className = 'option-row flex flex-col gap-2 sm:flex-row sm:items-center';
            optionRow.innerHTML = `
                <input type="text" name="options[]" placeholder="Option ${optionCount + 1}" required class="laurin-field flex-1 text-slate-900">
                <button type="button" onclick="removeOption(this)" class="laurin-danger-ghost text-sm">Remove</button>
            `;
            container.appendChild(optionRow);
            optionCount++;
            optionRow.querySelector('input').addEventListener('input', updateCorrectAnswerOptions);
            updateCorrectAnswerOptions();
            optionRow.querySelector('input').focus();
        }

        function removeOption(button) {
            const rows = document.querySelectorAll('.option-row');
            if (rows.length <= 2) {
                announceOptionStatus('Keep at least two answer options.');
                return;
            }

            button.closest('.option-row').remove();
            updateCorrectAnswerOptions();
        }

        function announceOptionStatus(message) {
            const status = document.getElementById('option-builder-status');
            if (status) status.textContent = message;
        }

        function updateRemoveButtons() {
            const rows = document.querySelectorAll('.option-row');
            rows.forEach((row) => {
                const button = row.querySelector('button');
                if (!button) return;
                const canRemove = rows.length > 2;
                button.classList.toggle('hidden', !canRemove);
                button.disabled = !canRemove;
                button.setAttribute('aria-disabled', String(!canRemove));
            });
        }

        function updateCorrectAnswerOptions() {
            const correctAnswerSelect = document.getElementById('correct_answer');
            const optionInputs = document.querySelectorAll('input[name="options[]"]');
            const previousValue = correctAnswerSelect.value;
            const countLabel = document.getElementById('option-count-label');

            correctAnswerSelect.innerHTML = '<option value="">Select the correct answer</option>';

            optionInputs.forEach((input) => {
                if (input.value.trim()) {
                    const option = document.createElement('option');
                    option.value = input.value;
                    option.textContent = input.value;
                    if (input.value === previousValue) {
                        option.selected = true;
                    }
                    correctAnswerSelect.appendChild(option);
                }
            });

            const filledOptions = Array.from(optionInputs).filter((input) => input.value.trim()).length;
            if (countLabel) countLabel.textContent = `${optionInputs.length} options`;
            correctAnswerSelect.disabled = filledOptions === 0;
            updateRemoveButtons();

            if (filledOptions === 0) {
                announceOptionStatus('Add option text to choose the correct answer.');
            } else if (filledOptions < 2) {
                announceOptionStatus('Add one more answer option before saving.');
            } else {
                announceOptionStatus(`${filledOptions} answer options are ready. Choose the correct answer below.`);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('input[name="options[]"]').forEach(input => {
                input.addEventListener('input', updateCorrectAnswerOptions);
            });

            const correctAnswer = @json(old('correct_answer', $question->correct_answer));
            updateCorrectAnswerOptions();

            setTimeout(() => {
                if (correctAnswer) {
                    document.getElementById('correct_answer').value = correctAnswer;
                }
            }, 100);
        });
    </script>
</x-app-layout>
