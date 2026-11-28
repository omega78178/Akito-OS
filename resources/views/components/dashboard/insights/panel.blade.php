@props(['insights', 'days' => []])

<div {{ $attributes->class('system-panel flex flex-col gap-6 p-6') }}>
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
                <x-dashboard.insights.box label="Afgerond deze week" :value="$insights['completed_week']" icon="arrow-trending-up" color="border-amber-400/40 bg-amber-500/15 text-amber-300" />
                <x-dashboard.insights.box label="Geplande tijd vandaag" :value="$insights['planned_time']" icon="clock" color="border-emerald-400/40 bg-emerald-500/15 text-emerald-300" />
                <x-dashboard.insights.box label="Actieve doelen" :value="$insights['active_goals']" icon="flag" color="border-sky-400/40 bg-sky-500/15 text-sky-300" />
                <x-dashboard.insights.box label="Open taken" :value="$insights['open_tasks']" icon="inbox-stack" color="border-violet-400/40 bg-violet-500/15 text-violet-300" />
            </div>
        </div>

        <x-dashboard.insights.goal-progress :progress="$insights['goal_progress']" :active-goals="$insights['active_goals']" />
    </div>

    <x-dashboard.insights.week-score
        :score="$insights['week_score']"
        :done="$insights['week_done']"
        :total="$insights['week_total']"
        :days="$days"
    />
</div>
