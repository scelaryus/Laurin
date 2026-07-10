<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="laurin-kicker">Smart matching</p>
            <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Matchmaking</h1>
            <p class="mt-2 max-w-2xl text-slate-600">Pick a track and role preference, then let Laurin find a complementary practice partner.</p>
        </div>
    </x-slot>

    <div class="laurin-page">
        <div class="grid gap-6 lg:grid-cols-[0.86fr_1fr]">
            <aside class="laurin-live-stage order-2 p-6 sm:p-8 lg:order-1">
                <div class="laurin-live-surface">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.24em] text-cyan-200">Matching cockpit</p>
                            <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-white">Find the right practice partner while the room warms up.</h2>
                        </div>
                        <span class="rounded-full border border-emerald-300/30 bg-emerald-300/15 px-3 py-1 text-xs font-black uppercase tracking-[0.18em] text-emerald-100">Live</span>
                    </div>

                    <div class="mt-7 grid gap-3 sm:grid-cols-3">
                        <div class="laurin-glass-tile p-4">
                            <p class="font-display text-3xl font-bold text-white">{{ $queueStats['active_fields'] }}</p>
                            <p class="mt-1 text-xs font-bold uppercase tracking-[0.18em] text-slate-300">Tracks</p>
                        </div>
                        <div class="laurin-glass-tile p-4">
                            <p class="font-display text-3xl font-bold text-white">{{ $queueStats['waiting_partners'] }}</p>
                            <p class="mt-1 text-xs font-bold uppercase tracking-[0.18em] text-slate-300">Queued</p>
                        </div>
                        <div class="laurin-glass-tile p-4">
                            <p class="font-display text-3xl font-bold text-white">{{ $queueStats['recent_matches'] }}</p>
                            <p class="mt-1 text-xs font-bold uppercase tracking-[0.18em] text-slate-300">This week</p>
                        </div>
                    </div>

                    <div class="mt-7 space-y-3">
                        @foreach([
                            ['label' => 'Track fit', 'value' => 'Choose the interview field you want to sharpen.', 'bar' => 'w-4/5'],
                            ['label' => 'Role balance', 'value' => 'Pick a role or stay flexible for faster pairing.', 'bar' => 'w-2/3'],
                            ['label' => 'Room handoff', 'value' => 'Matched users jump straight into a live interview.', 'bar' => 'w-11/12'],
                        ] as $step)
                            <div class="laurin-glass-tile p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <p class="font-bold text-white">{{ $step['label'] }}</p>
                                    <span class="h-2 w-2 rounded-full bg-cyan-300 shadow-[0_0_20px_rgba(103,232,249,0.75)]"></span>
                                </div>
                                <p class="mt-1 text-sm font-semibold leading-6 text-slate-300">{{ $step['value'] }}</p>
                                <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">
                                    <div class="h-full rounded-full bg-gradient-to-r from-cyan-300 via-violet-300 to-fuchsia-300 {{ $step['bar'] }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>

            <section class="order-1 space-y-6 lg:order-2">
                @if($existingQueue)
                    <div class="laurin-callout laurin-callout--info rounded-[2rem] p-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="laurin-kicker">Queue active</p>
                                <h2 class="mt-3 font-display text-2xl font-bold text-slate-950">Already in queue</h2>
                                <p class="mt-2 text-sm font-semibold leading-6 text-slate-700">
                                    You are already queued for <strong>{{ $existingQueue->interviewField->name }}</strong>.
                                </p>
                            </div>
                            <a href="{{ route('matchmaking.waiting-room') }}" class="laurin-action shrink-0 justify-center">Go to waiting room</a>
                        </div>
                    </div>
                @endif

                <div class="laurin-card rounded-[2rem] p-6 sm:p-8">
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="laurin-kicker">Queue setup</p>
                            <h2 class="mt-2 font-display text-2xl font-bold text-slate-950">Tune your match</h2>
                        </div>
                        <span class="laurin-chip laurin-chip--violet">~2 min wait</span>
                    </div>

                    <form method="POST" action="{{ route('matchmaking.join') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="interview_field_id" class="laurin-label">Interview field <span class="laurin-required">*</span></label>
                            <select name="interview_field_id" id="interview_field_id" required class="laurin-field mt-2 block w-full text-slate-900">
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
                                <p class="laurin-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <fieldset>
                            <legend class="laurin-label">Preferred role</legend>
                            <div class="mt-3 grid gap-3 md:grid-cols-3">
                                @foreach([
                                    'interviewer' => ['title' => 'Interviewer', 'body' => 'Ask questions and evaluate.'],
                                    'interviewee' => ['title' => 'Interviewee', 'body' => 'Answer questions and practice.'],
                                    'any' => ['title' => 'Any', 'body' => 'Stay flexible for faster matching.'],
                                ] as $value => $copy)
                                    <label class="group relative cursor-pointer">
                                        <input type="radio" name="preferred_role" value="{{ $value }}" {{ old('preferred_role', 'any') == $value ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block min-h-[9rem] h-full laurin-tile rounded-3xl p-5 transition duration-200 peer-checked:border-violet-300 peer-checked:bg-violet-50 peer-checked:shadow-card peer-focus-visible:ring-4 peer-focus-visible:ring-violet-200 group-hover:border-violet-200">
                                            <span class="block font-display text-xl font-bold text-slate-950">{{ $copy['title'] }}</span>
                                            <span class="mt-2 block text-sm font-semibold leading-6 text-slate-500">{{ $copy['body'] }}</span>
                                            <span class="mt-4 inline-flex rounded-full bg-slate-950/5 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-slate-500 transition group-hover:bg-slate-950 group-hover:text-white">Tap to choose</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('preferred_role')
                                <p class="laurin-error">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                            <a href="{{ route('dashboard') }}" class="laurin-ghost">Cancel</a>
                            <button type="submit" class="laurin-action">Join queue</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
