<?php

use App\Models\Task;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dashboard')] class extends Component
{
    /** Label, icoon en kleur per gebied */
    public function area(?string $key): array
    {
        return match ($key) {
            'school' => ['label' => 'School', 'icon' => 'academic-cap', 'color' => 'border-blue-400/40 bg-blue-500/15 text-blue-300'],
            'piano' => ['label' => 'Piano', 'icon' => 'musical-note', 'color' => 'border-violet-400/40 bg-violet-500/15 text-violet-300'],
            'fitness' => ['label' => 'Fitness', 'icon' => 'fire', 'color' => 'border-orange-400/40 bg-orange-500/15 text-orange-300'],
            'development' => ['label' => 'Development', 'icon' => 'code-bracket', 'color' => 'border-emerald-400/40 bg-emerald-500/15 text-emerald-300'],
            'finance' => ['label' => 'Finance', 'icon' => 'banknotes', 'color' => 'border-amber-400/40 bg-amber-500/15 text-amber-300'],
            'productivity' => ['label' => 'Productivity', 'icon' => 'check-circle', 'color' => 'border-sky-400/40 bg-sky-500/15 text-sky-300'],
            default => ['label' => ucfirst((string) $key), 'icon' => 'squares-2x2', 'color' => 'border-slate-400/40 bg-slate-500/15 text-slate-300'],
        };
    }

    /** Taken van vandaag + openstaande taken die te laat zijn */
    #[Computed]
    public function todayTasks()
    {
        return auth()->user()->tasks()
            ->with('goal')
            ->where(fn ($q) => $q->whereDate('due_date', today())
                ->orWhere(fn ($q) => $q->whereDate('due_date', '<', today())->whereNull('completed_at')))
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->get();
    }

    #[Computed]
    public function activeGoals()
    {
        return auth()->user()->goals()
            ->where('status', 'active')
            ->orderBy('deadline')
            ->get();
    }

    /** De 4 cijfers bovenaan (Daily Task Overview) */
    #[Computed]
    public function stats(): array
    {
        $user = auth()->user();
        $tasks = $this->todayTasks;

        $doneToday = $tasks->whereNotNull('completed_at')->count();
        $overdue = $tasks->filter(fn ($t) => ! $t->completed_at && $t->due_date?->lt(today()))->count();

        $thisWeek = $user->tasks()->where('completed_at', '>=', now()->startOfWeek())->count();
        $lastWeek = $user->tasks()->whereBetween('completed_at', [
            now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek(),
        ])->count();

        $change = $lastWeek > 0 ? round(($thisWeek - $lastWeek) / $lastWeek * 100, 1) : null;

        return [
            [
                'label' => 'Taken vandaag',
                'icon' => 'clipboard-document-check',
                'value' => $doneToday.' / '.$tasks->count(),
                'change' => null,
                'sub' => $tasks->count() ? round($doneToday / $tasks->count() * 100).'% afgerond' : 'Niets gepland',
            ],
            [
                'label' => 'Deze week',
                'icon' => 'chart-bar',
                'value' => $thisWeek,
                'change' => $change,
                'sub' => 'Vorige week: '.$lastWeek,
            ],
            [
                'label' => 'Te laat',
                'icon' => 'exclamation-triangle',
                'value' => $overdue,
                'change' => null,
                'sub' => $overdue ? 'Pak deze eerst op' : 'Alles bijgewerkt',
                'bad' => $overdue > 0,
            ],
            [
                'label' => 'Streak',
                'icon' => 'fire',
                'value' => $this->streak().' dagen',
                'change' => null,
                'sub' => 'Op rij minstens 1 taak af',
            ],
        ];
    }

    /** Overview & Insights */
    #[Computed]
    public function insights(): array
    {
        $user = auth()->user();

        $week = $user->tasks()->whereBetween('due_date', [
            now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString(),
        ]);
        $weekTotal = (clone $week)->count();
        $weekDone = (clone $week)->whereNotNull('completed_at')->count();

        $minutes = (int) $this->todayTasks->whereNull('completed_at')->sum('estimated_minutes');

        return [
            'completed_week' => $user->tasks()->where('completed_at', '>=', now()->startOfWeek())->count(),
            'planned_time' => $minutes >= 60 ? intdiv($minutes, 60).'u '.($minutes % 60).'m' : $minutes.'m',
            'open_tasks' => $user->tasks()->whereNull('completed_at')->count(),
            'active_goals' => $this->activeGoals->count(),
            'goal_progress' => (int) round($this->activeGoals->avg(fn ($g) => $g->progress()) ?? 0),
            'week_score' => $weekTotal ? (int) round($weekDone / $weekTotal * 100) : 0,
            'week_done' => $weekDone,
            'week_total' => $weekTotal,
        ];
    }

    /** Afgeronde taken per dag, afgelopen 7 dagen */
    #[Computed]
    public function lastSevenDays(): array
    {
        $counts = auth()->user()->tasks()
            ->where('completed_at', '>=', today()->subDays(6))
            ->pluck('completed_at')
            ->countBy(fn ($date) => $date->toDateString());

        $days = collect(range(6, 0))->map(fn ($i) => today()->subDays($i));
        $max = max(1, $counts->max() ?? 0);

        return $days->map(fn ($day) => [
            'label' => $day->locale('nl')->minDayName,
            'count' => $counts[$day->toDateString()] ?? 0,
            'height' => round(($counts[$day->toDateString()] ?? 0) / $max * 100),
            'today' => $day->isToday(),
        ])->all();
    }

    /** Taken per gebied: totaal en afgerond */
    #[Computed]
    public function perArea()
    {
        return auth()->user()->tasks()
            ->selectRaw('area, count(*) as total, sum(case when completed_at is not null then 1 else 0 end) as done')
            ->groupBy('area')
            ->orderByDesc('done')
            ->limit(4)
            ->get();
    }

    /** Aantal dagen op rij met minstens 1 afgeronde taak */
    public function streak(): int
    {
        $days = auth()->user()->tasks()
            ->where('completed_at', '>=', now()->subDays(60))
            ->pluck('completed_at')
            ->map(fn ($date) => $date->toDateString())
            ->flip();

        // Nog niets gedaan vandaag? Dan tellen we vanaf gisteren
        $day = $days->has(today()->toDateString()) ? today() : today()->subDay();
        $streak = 0;

        while ($days->has($day->toDateString())) {
            $streak++;
            $day = $day->subDay();
        }

        return $streak;
    }

    public function toggleTask(Task $task): void
    {
        abort_unless($task->user_id === auth()->id(), 403);

        $task->update(['completed_at' => $task->completed_at ? null : now()]);
    }
};
?>

@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Goedemorgen' : ($hour < 18 ? 'Goedemiddag' : 'Goedenavond');
    $insights = $this->insights;
    $openToday = $this->todayTasks->whereNull('completed_at')->count();
    $questComplete = $this->todayTasks->isNotEmpty() && $openToday === 0;
@endphp

<div class="mx-auto w-full max-w-[1280px] space-y-6">
    {{-- System-melding --}}
    <div class="system-panel flex flex-wrap items-center justify-between gap-4 px-6 py-5">
        <div class="flex items-center gap-4">
            <div class="flex size-11 items-center justify-center rounded-md border border-sky-400/50 bg-sky-400/10 text-sky-300 shadow-[0_0_14px_rgb(56_189_248/0.35)]">
                <flux:icon.exclamation-circle class="size-6" />
            </div>
            <div>
                <span class="system-label">[ System ]</span>
                <h1 class="system-title text-2xl">{{ $greeting }}, {{ str(auth()->user()->name)->before(' ') }}</h1>
                <p class="text-slate-400">
                    @if ($openToday)
                        Je hebt nog <span class="font-semibold text-sky-300">{{ $openToday }}</span> {{ $openToday === 1 ? 'quest' : 'quests' }} open vandaag.
                    @else
                        Geen openstaande quests vandaag.
                    @endif
                </p>
            </div>
        </div>
        <p class="font-[family-name:var(--font-system)] text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">
            {{ now()->locale('nl')->translatedFormat('l j F Y') }}
        </p>
    </div>

    {{-- Daily Task Overview --}}
    <div class="system-panel p-6">
        <span class="system-label">[ Status ]</span>
        <div class="mt-4 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($this->stats as $stat)
                <div class="flex flex-col gap-4 xl:border-s xl:border-sky-400/15 xl:ps-6 xl:first:border-0 xl:first:ps-0">
                    <div class="flex items-center gap-2">
                        <div class="flex size-9 items-center justify-center rounded-md border border-sky-400/30 bg-blue-500/10 text-sky-300">
                            <flux:icon :icon="$stat['icon']" class="size-5" />
                        </div>
                        <h5 class="font-[family-name:var(--font-system)] text-lg font-semibold uppercase tracking-wider text-slate-200">{{ $stat['label'] }}</h5>
                    </div>
                    <div>
                        <div @class([
                            'system-number text-3xl',
                            '!text-red-400 ![text-shadow:0_0_12px_rgb(248_113_113/0.5)]' => $stat['bad'] ?? false,
                        ])>{{ $stat['value'] }}</div>
                        <div class="flex items-center gap-2 text-sm font-semibold">
                            @if ($stat['change'] !== null)
                                <span @class([
                                    'inline-flex items-center gap-1',
                                    'text-emerald-400' => $stat['change'] >= 0,
                                    'text-red-400' => $stat['change'] < 0,
                                ])>
                                    <flux:icon :icon="$stat['change'] >= 0 ? 'arrow-up' : 'arrow-down'" variant="micro" />
                                    {{ abs($stat['change']) }}%
                                </span>
                            @endif
                            <span class="font-medium text-slate-500">{{ $stat['sub'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="flex flex-col gap-6 md:flex-row xl:flex-col">
            {{-- My Tasks --}}
            <div class="system-panel flex grow flex-col md:w-1/2 xl:w-auto">
                <div class="flex items-start justify-between gap-2 px-6 pt-6">
                    <div>
                        <span class="system-label">[ Daily Quest ]</span>
                        <h4 class="system-title text-xl">My Tasks</h4>
                    </div>
                    <span class="rounded border border-sky-400/40 bg-blue-600/20 px-2.5 py-1 font-[family-name:var(--font-system)] text-sm font-semibold uppercase tracking-wider text-sky-300">
                        {{ $openToday }} open
                    </span>
                </div>

                @if ($questComplete)
                    <div class="mx-6 mt-4 rounded-md border border-emerald-400/40 bg-emerald-500/10 px-4 py-3 text-center">
                        <p class="system-title text-sm !text-emerald-300 ![text-shadow:0_0_10px_rgb(52_211_153/0.6)]">Daily Quest voltooid</p>
                    </div>
                @endif

                <ul class="flex grow flex-col gap-4 p-6">
                    @forelse ($this->todayTasks as $task)
                        @php
                            $area = $this->area($task->area);
                            $isOverdue = ! $task->completed_at && $task->due_date?->lt(today());
                        @endphp
                        <li wire:key="task-{{ $task->id }}" class="flex items-center gap-3">
                            <button
                                type="button"
                                wire:click="toggleTask({{ $task->id }})"
                                @class([
                                    'flex size-6 shrink-0 items-center justify-center rounded border transition',
                                    'border-sky-400 bg-sky-400/20 text-sky-300 shadow-[0_0_10px_rgb(56_189_248/0.5)]' => $task->completed_at,
                                    'border-slate-500 text-transparent hover:border-sky-400 hover:shadow-[0_0_8px_rgb(56_189_248/0.4)]' => ! $task->completed_at,
                                ])
                                aria-label="{{ $task->completed_at ? 'Markeer als open' : 'Markeer als klaar' }}"
                            >
                                <flux:icon.check variant="micro" />
                            </button>

                            <div class="min-w-0 grow">
                                <h6 @class([
                                    'truncate font-medium',
                                    'text-slate-500 line-through' => $task->completed_at,
                                    'text-slate-100' => ! $task->completed_at,
                                ])>{{ $task->title }}</h6>
                                <div @class([
                                    'flex items-center gap-1 text-sm',
                                    'text-red-400' => $isOverdue,
                                    'text-slate-500' => ! $isOverdue,
                                ])>
                                    <flux:icon :icon="$area['icon']" variant="micro" />
                                    <span>
                                        {{ $area['label'] }} ·
                                        @if ($task->due_date?->isToday())
                                            Vandaag
                                        @elseif ($task->due_date)
                                            Te laat · {{ $task->due_date->locale('nl')->translatedFormat('j M') }}
                                        @endif
                                        @if ($task->estimated_minutes) · {{ $task->estimated_minutes }} min @endif
                                    </span>
                                </div>
                            </div>

                            <span @class([
                                'rounded border px-2 py-0.5 font-[family-name:var(--font-system)] text-xs font-semibold uppercase tracking-wider',
                                'border-red-400/40 bg-red-500/15 text-red-300' => $task->priority === 'high',
                                'border-amber-400/40 bg-amber-500/15 text-amber-300' => $task->priority === 'medium',
                                'border-slate-400/30 bg-slate-500/10 text-slate-400' => $task->priority === 'low',
                            ])>{{ $task->priority }}</span>
                        </li>
                    @empty
                        <li class="flex grow flex-col items-center justify-center gap-2 py-6 text-center">
                            <flux:icon.sparkles class="size-8 text-sky-400 drop-shadow-[0_0_8px_rgb(56_189_248/0.7)]" />
                            <p class="system-title text-sm">Geen quests vandaag</p>
                            <p class="text-sm text-slate-500">Geniet ervan, of plan iets nieuws.</p>
                        </li>
                    @endforelse
                </ul>
            </div>

            {{-- Per gebied --}}
            <div class="system-panel md:w-1/2 xl:w-auto">
                <div class="px-6 pt-6">
                    <span class="system-label">[ Stats ]</span>
                    <h4 class="system-title text-lg">Per gebied</h4>
                </div>

                <ul class="flex flex-col gap-4 p-6">
                    @forelse ($this->perArea as $row)
                        @php($area = $this->area($row->area))
                        <li wire:key="area-{{ $row->area }}" class="space-y-2">
                            <div class="flex items-center gap-3">
                                <div class="flex size-10 shrink-0 items-center justify-center rounded-md border {{ $area['color'] }}">
                                    <flux:icon :icon="$area['icon']" class="size-5" />
                                </div>
                                <p class="grow font-[family-name:var(--font-system)] font-semibold uppercase tracking-wider text-slate-200">{{ $area['label'] }}</p>
                                <div>
                                    <span class="system-number text-lg">{{ $row->done }}</span>
                                    <span class="text-sm text-slate-500">/{{ $row->total }}</span>
                                </div>
                            </div>
                            <div class="system-bar"><div style="width: {{ $row->total ? round($row->done / $row->total * 100) : 0 }}%"></div></div>
                        </li>
                    @empty
                        <li class="py-4 text-center text-sm text-slate-500">Nog geen taken</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Overview & Insights --}}
        <div class="system-panel flex flex-col gap-6 p-6 xl:col-span-2">
            <div class="flex w-full items-start gap-6 max-md:flex-col">
                <div class="flex grow flex-col gap-6 max-md:w-full">
                    <div>
                        <span class="system-label">[ Analysis ]</span>
                        <h2 class="system-title text-xl">Overview & Insights</h2>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="flex size-12 items-center justify-center rounded-md border border-sky-400/50 bg-gradient-to-br from-blue-600 to-blue-900 text-white shadow-[0_0_18px_rgb(37_99_235/0.6)]">
                            <x-app-logo-icon class="size-6 fill-current" />
                        </div>
                        <div>
                            <h3 class="system-title text-xl">{{ config('app.name') }}</h3>
                            <p class="text-slate-400">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ([
                            ['label' => 'Afgerond deze week', 'value' => $insights['completed_week'], 'icon' => 'arrow-trending-up', 'color' => 'border-amber-400/40 bg-amber-500/15 text-amber-300'],
                            ['label' => 'Geplande tijd vandaag', 'value' => $insights['planned_time'], 'icon' => 'clock', 'color' => 'border-emerald-400/40 bg-emerald-500/15 text-emerald-300'],
                            ['label' => 'Actieve doelen', 'value' => $insights['active_goals'], 'icon' => 'flag', 'color' => 'border-sky-400/40 bg-sky-500/15 text-sky-300'],
                            ['label' => 'Open taken', 'value' => $insights['open_tasks'], 'icon' => 'inbox-stack', 'color' => 'border-violet-400/40 bg-violet-500/15 text-violet-300'],
                        ] as $box)
                            <div class="system-box flex gap-4 px-4 py-3">
                                <div class="flex size-11 shrink-0 items-center justify-center rounded-md border {{ $box['color'] }}">
                                    <flux:icon :icon="$box['icon']" class="size-6" />
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-slate-400">{{ $box['label'] }}</span>
                                    <span class="system-number text-xl">{{ $box['value'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Doelvoortgang (radiaal) --}}
                <div class="system-box flex justify-center p-5 max-md:w-full">
                    <div class="space-y-4">
                        <h3 class="system-title text-center text-lg">Doelvoortgang</h3>
                        <div class="relative mx-auto size-44">
                            <svg viewBox="0 0 36 36" class="size-full -rotate-90 drop-shadow-[0_0_8px_rgb(56_189_248/0.6)]">
                                <circle cx="18" cy="18" r="15.9" fill="none" stroke-width="2.6" class="stroke-blue-950" />
                                <circle cx="18" cy="18" r="15.9" fill="none" stroke-width="2.6" stroke-linecap="round"
                                    pathLength="100" stroke-dasharray="{{ $insights['goal_progress'] }} 100"
                                    class="stroke-sky-400" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="system-number text-4xl">{{ $insights['goal_progress'] }}%</span>
                                <span class="system-label !text-[0.65rem] !text-slate-500">gemiddeld</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-6">
                            <span class="text-slate-400">Actieve doelen</span>
                            <span class="system-number text-2xl">{{ $insights['active_goals'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Weekscore + laatste 7 dagen --}}
            <div class="system-box flex gap-8 p-6 max-md:flex-col">
                <div class="shrink-0 space-y-3">
                    <h3 class="system-title text-base">Weekscore</h3>
                    <div class="system-number text-7xl">{{ $insights['week_score'] }}%</div>
                    <p class="text-slate-400">{{ $insights['week_done'] }} van {{ $insights['week_total'] }} taken deze week af</p>
                </div>

                <div class="flex grow flex-col gap-5">
                    <div>
                        <h3 class="system-title text-base">Afgelopen 7 dagen</h3>
                        <p class="text-slate-400">Hoeveel taken je per dag hebt afgerond.</p>
                    </div>

                    <div class="flex h-32 items-end gap-3">
                        @foreach ($this->lastSevenDays as $day)
                            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <span class="text-xs font-medium text-slate-400">{{ $day['count'] }}</span>
                                <div
                                    @class([
                                        'w-full rounded-sm',
                                        'bg-gradient-to-t from-blue-700 to-sky-400 shadow-[0_0_12px_rgb(56_189_248/0.6)]' => $day['today'],
                                        'bg-blue-700/40 border border-sky-400/20' => ! $day['today'],
                                    ])
                                    style="height: {{ max(4, $day['height']) }}%"
                                ></div>
                                <span @class([
                                    'font-[family-name:var(--font-system)] text-xs font-semibold uppercase',
                                    'text-sky-300' => $day['today'],
                                    'text-slate-500' => ! $day['today'],
                                ])>{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Active Goals --}}
    <div class="system-panel w-full pb-2">
        <div class="px-6 pt-6">
            <span class="system-label">[ Quests ]</span>
            <h4 class="system-title text-xl">Active Goals</h4>
        </div>

        <div class="mt-2 overflow-x-auto">
            <table class="w-full text-start text-sm">
                <thead>
                    <tr class="border-b border-sky-400/20 font-[family-name:var(--font-system)] text-xs uppercase tracking-[0.2em] text-sky-400/80">
                        <th class="px-6 py-3 text-start font-semibold">Doel</th>
                        <th class="px-6 py-3 text-start font-semibold">Gebied</th>
                        <th class="px-6 py-3 text-start font-semibold">Voortgang</th>
                        <th class="px-6 py-3 text-start font-semibold">Deadline</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-400/10">
                    @forelse ($this->activeGoals as $goal)
                        @php($area = $this->area($goal->area))
                        <tr wire:key="goal-{{ $goal->id }}" class="transition hover:bg-blue-500/5">
                            <td class="px-6 py-4 font-medium text-slate-100">{{ $goal->title }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded border px-2 py-0.5 text-xs font-medium {{ $area['color'] }}">{{ $area['label'] }}</span>
                            </td>
                            <td class="min-w-56 px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="system-bar grow"><div style="width: {{ $goal->progress() }}%"></div></div>
                                    <span class="w-24 text-xs text-slate-400">
                                        {{ $goal->current_value }}/{{ $goal->target_value }} {{ $goal->unit }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-400">
                                @if ($goal->deadline)
                                    {{ $goal->deadline->locale('nl')->translatedFormat('j M Y') }}
                                    <span @class([
                                        'ms-1 text-xs',
                                        'text-red-400' => $goal->deadline->isPast(),
                                        'text-slate-500' => ! $goal->deadline->isPast(),
                                    ])>
                                        ({{ $goal->deadline->isPast() ? 'verlopen' : 'nog '.(int) today()->diffInDays($goal->deadline).' dagen' }})
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-500">Nog geen actieve doelen</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <footer class="pb-2 text-center font-[family-name:var(--font-system)] text-xs uppercase tracking-[0.3em] text-slate-600">
        {{ config('app.name') }} · System
    </footer>
</div>
