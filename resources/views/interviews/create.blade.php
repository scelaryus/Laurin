<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="laurin-kicker">New private session</p>
            <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Create interview</h1>
            <p class="mt-2 max-w-2xl text-slate-600">Pick a candidate, choose a practice track, and optionally schedule the session.</p>
        </div>
    </x-slot>

    <div class="laurin-page">
        <div class="grid gap-6 lg:grid-cols-[0.72fr_1fr]">
            <aside class="order-2 space-y-6 lg:order-1">
                <section class="laurin-live-stage p-6">
                    <div class="laurin-live-surface">
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Setup guide</p>
                        <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-white">Make the session feel intentional before it starts.</h2>
                        <p class="mt-3 text-sm font-semibold leading-6 text-slate-300">Private interviews become cleaner when the partner, field, and timing are all set before the room opens.</p>

                        <div class="laurin-glass-tile mt-6 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-200">Session preview</p>
                            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                                <div class="rounded-3xl bg-slate-950/45 p-4">
                                    <p class="font-display text-2xl font-bold">Interviewer</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-300">You guide the flow</p>
                                </div>
                                <div class="rounded-3xl bg-slate-950/45 p-4">
                                    <p class="font-display text-2xl font-bold">Candidate</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-300">Selected below</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="laurin-card rounded-[2rem] p-6">
                    <p class="laurin-kicker">Three steps</p>
                    <div class="mt-5 space-y-4">
                        @foreach([
                            ['number' => '1', 'title' => 'Select partner', 'body' => 'Choose who will be interviewed in this private session.'],
                            ['number' => '2', 'title' => 'Pick field', 'body' => 'Fields come from the seeded practice library.'],
                            ['number' => '3', 'title' => 'Start sharp', 'body' => 'Schedule now or create immediately and launch when ready.'],
                        ] as $step)
                            <div class="laurin-tile rounded-3xl p-4">
                                <div class="flex gap-4">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-slate-950 font-display text-lg font-bold text-white">{{ $step['number'] }}</span>
                                    <div>
                                        <p class="font-bold text-slate-950">{{ $step['title'] }}</p>
                                        <p class="mt-1 text-sm leading-6 text-slate-500">{{ $step['body'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </aside>

            <section class="laurin-card order-1 rounded-[2rem] p-6 sm:p-8 lg:order-2">
                <form method="POST" action="{{ route('interviews.store') }}" class="space-y-6"
                      x-data="{
                          candidate: '',
                          field: '',
                          scheduled: @js(old('scheduled_at', '')),
                          updateCandidate(event) {
                              this.candidate = event.target.selectedOptions[0]?.dataset.label || '';
                          },
                          updateField(event) {
                              this.field = event.target.selectedOptions[0]?.dataset.label || '';
                          }
                      }"
                      x-init="
                          updateCandidate({ target: document.getElementById('interviewee_id') });
                          updateField({ target: document.getElementById('interview_field_id') });
                      ">
                    @csrf

                    <div class="rounded-[1.75rem] border border-slate-200 bg-slate-950 p-5 text-white" role="status" aria-live="polite">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.2em] text-cyan-200">Private setup preview</p>
                                <h2 class="mt-2 font-display text-2xl font-bold">Ready-room snapshot</h2>
                            </div>
                            <span class="w-fit rounded-full border border-emerald-300/25 bg-emerald-300/15 px-3 py-1 text-xs font-black uppercase text-emerald-100">Draft</span>
                        </div>
                        <div class="mt-5 grid gap-3 sm:grid-cols-3">
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Candidate</p>
                                <p class="mt-2 break-words font-display text-xl font-bold" x-text="candidate || 'Choose a user'"></p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Track</p>
                                <p class="mt-2 break-words font-display text-xl font-bold" x-text="field || 'Choose a field'"></p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Timing</p>
                                <p class="mt-2 break-words font-display text-xl font-bold" x-text="scheduled ? 'Scheduled' : 'On demand'"></p>
                            </div>
                        </div>
                    </div>

                    <div class="laurin-tile rounded-3xl p-4">
                        <label for="interviewee_id" class="laurin-label">Select interviewee <span class="laurin-required">*</span></label>
                        <select name="interviewee_id" id="interviewee_id" @change="updateCandidate($event)" class="laurin-field mt-2 block w-full text-slate-900" required>
                            <option value="">Choose a user to interview</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" data-label="{{ $user->name }}" @selected(old('interviewee_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-sm font-semibold text-slate-500">The selected user joins as the candidate for this private session.</p>
                        @error('interviewee_id')
                            <p class="laurin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="laurin-tile rounded-3xl p-4">
                        <label for="interview_field_id" class="laurin-label">Interview field <span class="laurin-required">*</span></label>
                        <select name="interview_field_id" id="interview_field_id" @change="updateField($event)" class="laurin-field mt-2 block w-full text-slate-900" required>
                            <option value="">Choose interview field</option>
                            @foreach($interviewFields as $field)
                                <option value="{{ $field->id }}" data-label="{{ $field->name }} - {{ ucfirst($field->difficulty_level) }}" @selected(old('interview_field_id') == $field->id)>{{ $field->name }} ({{ ucfirst($field->difficulty_level) }})</option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-sm font-semibold text-slate-500">The field controls which question set appears during the session.</p>
                        @error('interview_field_id')
                            <p class="laurin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="laurin-tile rounded-3xl p-4">
                        <label for="scheduled_at" class="laurin-label">Schedule optional</label>
                        <input type="datetime-local" name="scheduled_at" id="scheduled_at" value="{{ old('scheduled_at') }}" x-model="scheduled" class="laurin-field mt-2 block w-full text-slate-900">
                        <p class="mt-2 text-sm font-semibold text-slate-500">Leave blank to create the interview immediately and start when ready.</p>
                        @error('scheduled_at')
                            <p class="laurin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="laurin-callout laurin-callout--accent p-5">
                        <h3 class="font-display text-xl font-bold text-slate-950">What happens after creation</h3>
                        <div class="mt-4 grid gap-3 sm:grid-cols-3">
                            @foreach([
                                'A private interview workspace is created.',
                                'Both users can open the session from their dashboard.',
                                'You can start the call when the round is ready.',
                            ] as $item)
                                <div class="rounded-2xl border border-white/70 bg-white/65 p-4">
                                    <p class="text-sm font-semibold leading-6 text-slate-600">{{ $item }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('interviews.index') }}" class="laurin-ghost w-full sm:w-auto">Cancel</a>
                        <button type="submit" class="laurin-action w-full sm:w-auto">Create interview</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
