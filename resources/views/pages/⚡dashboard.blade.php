<?php

use App\Models\Task;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dashboard')] class extends Component
{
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

@php($openToday = $this->todayTasks->whereNull('completed_at')->count())

<div class="mx-auto w-full max-w-[1280px] space-y-6">
    <x-dashboard.greeting :open-today="$openToday" />

    <x-dashboard.status-overview :stats="$this->stats" />

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="flex flex-col gap-6 md:flex-row xl:flex-col">
            <x-dashboard.tasks.list :tasks="$this->todayTasks" :open-today="$openToday" class="md:w-1/2 xl:w-auto" />
            <x-dashboard.area-stats :rows="$this->perArea" class="md:w-1/2 xl:w-auto" />
        </div>

        <x-dashboard.insights.panel :insights="$this->insights" :days="$this->lastSevenDays" class="xl:col-span-2" />
    </div>

    <x-dashboard.goals.table :goals="$this->activeGoals" />

    <footer class="pb-2 text-center font-[family-name:var(--font-system)] text-xs uppercase tracking-[0.3em] text-slate-600">
        {{ config('app.name') }} · System
    </footer>
</div>
