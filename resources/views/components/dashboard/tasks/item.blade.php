@props(['task'])

@php
    $area = \App\Enums\Area::meta($task->area);
    $isOverdue = ! $task->completed_at && $task->due_date?->lt(today());
@endphp

<li {{ $attributes->class('flex items-center gap-3') }}>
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

    <x-dashboard.tasks.priority-badge :priority="$task->priority" />
</li>
