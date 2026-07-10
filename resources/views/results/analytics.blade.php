<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Deep analytics</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Performance analytics</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Understand trend, skill coverage, and where your practice is compounding.</p>
            </div>
            <a href="{{ route('results.dashboard') }}" class="laurin-ghost">Back to dashboard</a>
        </div>
    </x-slot>

    <div class="laurin-page">
        @php
            $userAverage = $comparativeData['user_average'] ?? 0;
            $overallAverage = $comparativeData['overall_average'] ?? 0;
            $averageDelta = round($userAverage - $overallAverage, 1);
            $deltaTone = $averageDelta >= 0
                ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                : 'border-amber-200 bg-amber-50 text-amber-800';
        @endphp

        <section class="laurin-live-stage p-6 sm:p-8">
            <div class="laurin-live-surface grid gap-6 lg:grid-cols-[1fr_0.42fr] lg:items-end">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Analytics snapshot</p>
                    <h2 class="mt-3 max-w-3xl font-display text-4xl font-bold leading-tight text-white sm:text-5xl">
                        Your practice curve, compared and ready to act on.
                    </h2>
                    <p class="mt-4 max-w-2xl text-sm font-semibold leading-6 text-slate-300">
                        Use these trends to spot consistency, choose the next field, and turn completed interviews into sharper reps.
                    </p>
                </div>
                <div class="laurin-glass-tile p-5">
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-emerald-200">Percentile</p>
                    <p class="mt-3 font-display text-6xl font-bold">{{ $comparativeData['percentile'] ?? 0 }}%</p>
                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">
                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-300 via-violet-300 to-fuchsia-300" style="width: {{ min($comparativeData['percentile'] ?? 0, 100) }}%"></div>
                    </div>
                    <p class="mt-3 text-sm font-semibold text-slate-300">Compared against completed sessions in the workspace.</p>
                </div>
            </div>
        </section>

        <div class="mt-6 grid gap-5 md:grid-cols-3">
            <div class="laurin-metric laurin-metric--violet">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-400">Your average</p>
                <p class="mt-3 font-display text-5xl font-bold text-violet-700">{{ $comparativeData['user_average'] ?? 0 }}%</p>
                <p class="mt-2 text-sm font-semibold text-slate-500">Across your completed interviews</p>
            </div>
            <div class="laurin-metric laurin-metric--blue">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-400">Platform average</p>
                <p class="mt-3 font-display text-5xl font-bold text-slate-950">{{ $comparativeData['overall_average'] ?? 0 }}%</p>
                <p class="mt-2 text-sm font-semibold text-slate-500">Workspace comparison baseline</p>
            </div>
            <div class="laurin-metric laurin-metric--emerald">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-400">Percentile</p>
                <p class="mt-3 font-display text-5xl font-bold text-emerald-700">{{ $comparativeData['percentile'] ?? 0 }}%</p>
                <p class="mt-2 text-sm font-semibold text-slate-500">Higher is stronger</p>
            </div>
        </div>

        <section class="mt-6 rounded-[2rem] border p-5 {{ $deltaTone }}">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.2em] opacity-70">Comparison insight</p>
                    <h2 class="mt-2 font-display text-2xl font-bold">
                        @if($averageDelta >= 0)
                            You are {{ abs($averageDelta) }} points above the platform average.
                        @else
                            You are {{ abs($averageDelta) }} points below the platform average.
                        @endif
                    </h2>
                </div>
                <span class="laurin-chip {{ $averageDelta >= 0 ? 'laurin-chip--emerald' : 'laurin-chip--amber' }} text-sm">
                    {{ $averageDelta >= 0 ? '+' : '' }}{{ $averageDelta }} pts
                </span>
            </div>
        </section>

        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_0.72fr]">
            <section class="laurin-card overflow-hidden rounded-[2rem] p-0">
                <div class="border-b border-slate-200/80 p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="laurin-kicker">Trend line</p>
                        <h2 class="font-display text-2xl font-bold text-slate-950">Performance over time</h2>
                        <p class="mt-1 text-sm font-semibold text-slate-500">Grouped by selected period.</p>
                    </div>
                    <div class="grid gap-2 sm:flex sm:flex-wrap" role="group" aria-label="Analytics period">
                        @foreach(['weekly', 'monthly', 'yearly'] as $period)
                            <a href="{{ route('results.analytics', ['period' => $period]) }}"
                               @if(request('period', 'monthly') === $period) aria-current="page" @endif
                               class="inline-flex min-h-11 items-center justify-center rounded-2xl border border-slate-200 px-4 py-2 text-sm font-black capitalize transition hover:border-violet-200 focus:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 {{ request('period', 'monthly') === $period ? 'bg-slate-950 text-white' : 'bg-white text-slate-700' }}">
                                {{ $period }}
                            </a>
                        @endforeach
                    </div>
                </div>
                </div>

                <div class="space-y-3 p-5 sm:p-6">
                    @forelse($performanceOverTime as $label => $item)
                        <div class="laurin-tile rounded-3xl p-4">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-bold text-slate-950">{{ $label }}</p>
                                    <p class="text-xs font-semibold text-slate-500">{{ $item['interviews'] }} interviews - Best {{ $item['best_score'] }}%</p>
                                </div>
                                <div class="min-w-52">
                                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500" style="width: {{ min($item['average_score'], 100) }}%"></div>
                                    </div>
                                    <p class="mt-2 text-right font-display text-2xl font-bold text-violet-700">{{ $item['average_score'] }}%</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="laurin-empty rounded-3xl p-8">
                            <h3 class="font-display text-2xl font-bold text-slate-950">No trend data yet</h3>
                            <p class="mx-auto mt-2 max-w-md text-sm font-semibold text-slate-500">Complete an interview and this timeline will fill with score movement.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <aside class="overflow-hidden rounded-[2rem] border border-slate-800 bg-slate-950 text-white shadow-2xl shadow-slate-950/25">
                <div class="p-6">
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-violet-200">Coverage map</p>
                    <h2 class="mt-3 font-display text-2xl font-bold">Skill breakdown</h2>
                    <p class="mt-2 text-sm font-semibold leading-6 text-slate-300">See which tracks are compounding and where the next practice rep should go.</p>
                </div>
                <div class="space-y-3 border-t border-white/10 p-5">
                    @forelse($skillBreakdown as $skill)
                        <div class="laurin-glass-tile p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-bold text-white">{{ $skill['field_name'] }}</p>
                                    <p class="text-xs font-semibold {{ $skill['improvement_trend'] >= 0 ? 'text-emerald-200' : 'text-red-200' }}">{{ $skill['improvement_trend'] >= 0 ? '+' : '' }}{{ $skill['improvement_trend'] }} trend</p>
                                </div>
                                <span class="font-display text-xl font-bold text-white">{{ $skill['average_score'] }}%</span>
                            </div>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/10">
                                <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500" style="width: {{ min($skill['average_score'], 100) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="laurin-glass-tile p-6 text-center">
                            <p class="text-sm font-bold text-white">Skill analysis unlocks with variety.</p>
                            <p class="mt-1 text-sm font-semibold text-slate-300">Complete interviews across fields to compare strengths and gaps.</p>
                        </div>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
