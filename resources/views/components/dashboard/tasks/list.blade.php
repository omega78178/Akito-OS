@props(['tasks', 'openToday' => 0])

@php($questComplete = $tasks->isNotEmpty() && $openToday === 0)

<div {{ $attributes->class('system-panel flex grow flex-col') }}>
    <x-system.panel-header label="Daily Quest" title="My Tasks" class="px-6 pt-6">
        <span class="rounded border border-sky-400/40 bg-blue-600/20 px-2.5 py-1 font-[family-name:var(--font-system)] text-sm font-semibold uppercase tracking-wider text-sky-300">
            {{ $openToday }} open
        </span>
    </x-system.panel-header>

    @if ($questComplete)
        <div class="mx-6 mt-4 rounded-md border border-emerald-400/40 bg-emerald-500/10 px-4 py-3 text-center">
            <p class="system-title text-sm !text-emerald-300 ![text-shadow:0_0_10px_rgb(52_211_153/0.6)]">Daily Quest voltooid</p>
        </div>
    @endif

    <ul class="flex grow flex-col gap-4 p-6">
        @forelse ($tasks as $task)
            <x-dashboard.tasks.item :$task wire:key="task-{{ $task->id }}" />
        @empty
            <li class="flex grow flex-col items-center justify-center gap-2 py-6 text-center">
                <flux:icon.sparkles class="size-8 text-sky-400 drop-shadow-[0_0_8px_rgb(56_189_248/0.7)]" />
                <p class="system-title text-sm">Geen quests vandaag</p>
                <p class="text-sm text-slate-500">Geniet ervan, of plan iets nieuws.</p>
            </li>
        @endforelse
    </ul>
</div>
