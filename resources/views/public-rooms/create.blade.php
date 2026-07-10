<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Public practice</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Create room</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Host a live practice room with a shareable code, focused tracks, and role switching.</p>
            </div>
            <a href="{{ route('public-rooms.index') }}" class="laurin-ghost">Back to rooms</a>
        </div>
    </x-slot>

    <div class="laurin-page">
        <div class="grid gap-6 lg:grid-cols-[0.72fr_1fr]">
            <aside class="order-2 space-y-6 lg:order-1">
                <section class="laurin-live-stage p-6">
                    <div class="laurin-live-surface">
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Room flow</p>
                        <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-white">Design a practice space people can join instantly.</h2>
                        <p class="mt-3 text-sm font-semibold leading-6 text-slate-300">Public rooms work best when the code, focus, and participant shape are clear before anyone arrives.</p>

                        <div class="laurin-glass-tile mt-6 p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-200">Generated code</p>
                                    <p class="mt-2 font-display text-4xl font-bold tracking-widest">WOW101</p>
                                </div>
                                <span class="rounded-full border border-emerald-300/25 bg-emerald-300/15 px-3 py-1 text-xs font-black uppercase text-emerald-100">Open</span>
                            </div>
                            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                                <div class="rounded-3xl bg-slate-950/45 p-4">
                                    <p class="font-display text-2xl font-bold">Host</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-300">Starts the room</p>
                                </div>
                                <div class="rounded-3xl bg-slate-950/45 p-4">
                                    <p class="font-display text-2xl font-bold">Guest</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-300">Joins by code</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="laurin-card rounded-[2rem] p-6">
                    <p class="laurin-kicker">Room recipe</p>
                    <div class="mt-5 space-y-4">
                        <div class="laurin-tile rounded-3xl p-5">
                            <p class="font-bold text-slate-950">Shareable code</p>
                            <p class="mt-1 text-sm leading-6 text-slate-500">Every room gets a short code for quick entry.</p>
                        </div>
                        <div class="laurin-tile rounded-3xl p-5">
                            <p class="font-bold text-slate-950">Live roles</p>
                            <p class="mt-1 text-sm leading-6 text-slate-500">Participants can practice as interviewer or candidate depending on room settings.</p>
                        </div>
                        <div class="laurin-tile rounded-3xl p-5">
                            <p class="font-bold text-slate-950">Focused fields</p>
                            <p class="mt-1 text-sm leading-6 text-slate-500">Choose a seeded interview track so questions stay relevant.</p>
                        </div>
                    </div>
                </section>
            </aside>

            <section class="laurin-card order-1 rounded-[2rem] p-6 sm:p-8 lg:order-2">
                <form action="{{ route('public-rooms.store') }}" method="POST" class="space-y-6"
                      x-data="{
                          roomName: @js(old('name', 'Untitled practice room')),
                          fieldLabel: '',
                          participants: @js((string) old('max_participants', 2)),
                          updateField(event) {
                              this.fieldLabel = event.target.selectedOptions[0]?.dataset.label || '';
                          }
                      }"
                      x-init="updateField({ target: document.getElementById('interview_field_id') })">
                    @csrf

                    @if($interviewFields->isEmpty())
                        <div class="laurin-callout laurin-callout--info p-5" role="alert">
                            <h2 class="font-display text-2xl font-bold text-amber-950">No active interview fields yet</h2>
                            <p class="mt-2 text-sm font-semibold leading-6 text-amber-800">
                                Create or activate an interview field before hosting a public practice room.
                            </p>
                        </div>
                    @endif

                    <div class="laurin-tile rounded-3xl p-4">
                        <label for="name" class="laurin-label">Room name <span class="laurin-required">*</span></label>
                        <input type="text" name="name" id="name" required value="{{ old('name') }}"
                               x-model="roomName"
                               class="laurin-field mt-2 block w-full text-slate-900"
                               placeholder="JavaScript practice session">
                        <p class="mt-2 text-sm font-semibold text-slate-500">Use a name that tells people the topic, level, or format at a glance.</p>
                        @error('name')
                            <p class="laurin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="laurin-tile rounded-3xl p-4">
                        <label for="description" class="laurin-label">Description</label>
                        <textarea name="description" id="description" rows="4"
                                  class="laurin-field mt-2 block min-h-32 w-full resize-y text-slate-900"
                                  placeholder="Describe the focus, level, or expectations for this room.">{{ old('description') }}</textarea>
                        <p class="mt-2 text-sm font-semibold text-slate-500">Optional, but helpful for setting expectations before guests join.</p>
                        @error('description')
                            <p class="laurin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="laurin-tile rounded-3xl p-4">
                            <label for="interview_field_id" class="laurin-label">Interview field <span class="laurin-required">*</span></label>
                            <select name="interview_field_id" id="interview_field_id" required @change="updateField($event)" class="laurin-field mt-2 block w-full text-slate-900" {{ $interviewFields->isEmpty() ? 'disabled' : '' }}>
                                <option value="">Select an interview field</option>
                                @foreach($interviewFields as $field)
                                    <option value="{{ $field->id }}" data-label="{{ $field->name }} - {{ ucfirst($field->difficulty_level) }}" {{ old('interview_field_id') == $field->id ? 'selected' : '' }}>
                                        {{ $field->name }} ({{ ucfirst($field->difficulty_level) }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-sm font-semibold text-slate-500">This controls the question set guests will practice with.</p>
                            @error('interview_field_id')
                                <p class="laurin-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="laurin-tile rounded-3xl p-4">
                            <label for="max_participants" class="laurin-label">Maximum participants</label>
                            <select name="max_participants" id="max_participants" x-model="participants" class="laurin-field mt-2 block w-full text-slate-900">
                                <option value="2" {{ old('max_participants', 2) == 2 ? 'selected' : '' }}>2 - One-on-one</option>
                                <option value="3" {{ old('max_participants') == 3 ? 'selected' : '' }}>3 - Panel</option>
                                <option value="4" {{ old('max_participants') == 4 ? 'selected' : '' }}>4 - Group</option>
                                <option value="5" {{ old('max_participants') == 5 ? 'selected' : '' }}>5 - Large group</option>
                            </select>
                            <p class="mt-2 text-sm font-semibold text-slate-500">One-on-one is fastest; larger rooms are better for panels or group drills.</p>
                            @error('max_participants')
                                <p class="laurin-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="rounded-[1.75rem] border border-slate-200 bg-slate-950 p-5 text-white" role="status" aria-live="polite">
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-cyan-200">Live setup preview</p>
                        <div class="mt-4 grid gap-3 sm:grid-cols-3">
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Room</p>
                                <p class="mt-2 break-words font-display text-xl font-bold" x-text="roomName || 'Untitled practice room'"></p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Track</p>
                                <p class="mt-2 break-words font-display text-xl font-bold" x-text="fieldLabel || 'Choose a field'"></p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Capacity</p>
                                <p class="mt-2 font-display text-xl font-bold" x-text="participants + ' people'"></p>
                            </div>
                        </div>
                    </div>

                    <div class="laurin-callout laurin-callout--accent p-5">
                        <h3 class="font-display text-xl font-bold text-slate-950">How this room works</h3>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <p class="text-sm font-semibold leading-6 text-slate-600">You host the room and can start the session when enough participants join.</p>
                            <p class="text-sm font-semibold leading-6 text-slate-600">Others join using the generated room code.</p>
                            <p class="text-sm font-semibold leading-6 text-slate-600">Questions come from the selected interview field.</p>
                            <p class="text-sm font-semibold leading-6 text-slate-600">Role switching can happen during multi-round practice.</p>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                        <a href="{{ route('public-rooms.index') }}" class="laurin-ghost">Cancel</a>
                        <button type="submit" class="laurin-action" {{ $interviewFields->isEmpty() ? 'disabled' : '' }}>Create room</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
