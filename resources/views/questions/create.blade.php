<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Question builder</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Create question</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Add a polished, reusable prompt to the practice library.</p>
            </div>
            <a href="{{ route('questions.index') }}" class="laurin-ghost">Back to questions</a>
        </div>
    </x-slot>

    <div class="laurin-page">
        <div class="grid gap-6 lg:grid-cols-[0.72fr_1fr]">
            <aside class="order-2 space-y-6 lg:order-1">
                <section class="laurin-live-stage p-6">
                    <div class="laurin-live-surface">
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Authoring tips</p>
                        <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-white">Write questions that produce useful practice data.</h2>
                        <p class="mt-3 text-sm font-semibold leading-6 text-slate-300">Great prompts create clear choices, useful answer review, and better interview pacing.</p>

                        <div class="laurin-glass-tile mt-6 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-200">Prompt preview</p>
                            <p class="mt-3 font-display text-2xl font-bold leading-tight">Explain how you would prevent layout shifts in a dashboard.</p>
                            <div class="mt-5 grid gap-2">
                                <div class="rounded-2xl bg-white/10 px-4 py-3 text-sm font-semibold">Use stable dimensions before data arrives</div>
                                <div class="rounded-2xl bg-white/10 px-4 py-3 text-sm font-semibold">Wait for all images to load</div>
                                <div class="rounded-2xl bg-emerald-300/15 px-4 py-3 text-sm font-black text-emerald-100">Reserve chart and card space</div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="laurin-card rounded-[2rem] p-6">
                    <p class="laurin-kicker">Question recipe</p>
                    <div class="mt-6 space-y-4">
                        <div class="laurin-tile rounded-3xl p-5">
                            <p class="font-bold text-slate-950">Keep prompts specific</p>
                            <p class="mt-1 text-sm leading-6 text-slate-500">A focused question creates clearer scoring and better review notes.</p>
                        </div>
                        <div class="laurin-tile rounded-3xl p-5">
                            <p class="font-bold text-slate-950">Use plausible distractors</p>
                            <p class="mt-1 text-sm leading-6 text-slate-500">Options should test understanding, not only memorization.</p>
                        </div>
                        <div class="rounded-3xl bg-slate-950 p-5 text-white">
                            <p class="text-sm font-semibold text-violet-200">Timebox</p>
                            <p class="mt-2 font-bold">30-120 seconds is ideal for most interview drills.</p>
                        </div>
                    </div>
                </section>
            </aside>

            <section class="laurin-card order-1 rounded-[2rem] p-6 sm:p-8 lg:order-2">
                <form method="POST" action="{{ route('questions.store') }}" class="space-y-6">
                    @csrf

                    <div class="laurin-tile rounded-3xl p-4">
                        <label for="interview_field_id" class="laurin-label">Interview field <span class="laurin-required">*</span></label>
                        <select name="interview_field_id" id="interview_field_id" required class="laurin-field mt-2 block w-full text-slate-900">
                            <option value="">Select an interview field</option>
                            @foreach($interviewFields as $field)
                                <option value="{{ $field->id }}" {{ old('interview_field_id') == $field->id ? 'selected' : '' }}>{{ $field->name }}</option>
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
                                  class="laurin-field mt-2 block min-h-32 w-full resize-y text-slate-900">{{ old('question') }}</textarea>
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
                            <span id="option-count-label" class="laurin-chip laurin-chip--violet">2 options</span>
                        </div>
                        <div id="options-container" class="mt-2 space-y-3">
                            @foreach([0, 1] as $index)
                                <div class="option-row flex flex-col gap-2 sm:flex-row sm:items-center">
                                    <input type="text" name="options[]" placeholder="Option {{ $index + 1 }}" required
                                           class="laurin-field flex-1 text-slate-900"
                                           value="{{ old('options.' . $index) }}">
                                    <button type="button" onclick="removeOption(this)" class="laurin-danger-ghost hidden text-sm">Remove</button>
                                </div>
                            @endforeach
                        </div>
                        <p id="option-builder-status" class="laurin-callout mt-3 text-sm font-bold" role="status" aria-live="polite">
                            Add option text to choose the correct answer.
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
                                  class="laurin-field mt-2 block min-h-28 w-full resize-y text-slate-900">{{ old('explanation') }}</textarea>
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
                                    <option value="{{ $level }}" {{ old('difficulty_level') == $level ? 'selected' : '' }}>{{ ucfirst($level) }}</option>
                                @endforeach
                            </select>
                            @error('difficulty_level')
                                <p class="laurin-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="laurin-tile rounded-3xl p-4">
                            <label for="time_limit_seconds" class="laurin-label">Time limit <span class="laurin-required">*</span></label>
                            <input type="number" name="time_limit_seconds" id="time_limit_seconds"
                                   min="30" max="600" value="{{ old('time_limit_seconds', 60) }}" required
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
                               {{ old('is_active', true) ? 'checked' : '' }}
                               class="sr-only">
                        <span class="laurin-switch" aria-hidden="true"></span>
                    </label>

                    <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                        <a href="{{ route('questions.index') }}" class="laurin-ghost">Cancel</a>
                        <button type="submit" class="laurin-action">Create question</button>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <script>
        let optionCount = 2;

        function optionInputClass() {
            return 'laurin-field flex-1 text-slate-900';
        }

        function addOption() {
            const container = document.getElementById('options-container');
            const optionRow = document.createElement('div');
            optionRow.className = 'option-row flex flex-col gap-2 sm:flex-row sm:items-center';
            optionRow.innerHTML = `
                <input type="text" name="options[]" placeholder="Option ${optionCount + 1}" required class="${optionInputClass()}">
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

            @if(old('options'))
                const oldOptions = @json(old('options'));
                const optionInputs = document.querySelectorAll('input[name="options[]"]');
                oldOptions.forEach((option, index) => {
                    if (optionInputs[index]) {
                        optionInputs[index].value = option;
                    }
                });
            @endif

            updateCorrectAnswerOptions();
            const previousCorrectAnswer = @json(old('correct_answer'));
            if (previousCorrectAnswer) {
                document.getElementById('correct_answer').value = previousCorrectAnswer;
            }
        });
    </script>
</x-app-layout>
