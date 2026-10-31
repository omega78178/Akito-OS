@props([
    'label',
    'value',
    'previous' => null,
    'change' => null,
    'trend' => null,
    'tone' => null,
])

@php
    // Bereken change/trend/tone automatisch als previous is meegegeven
    if ($change === null && is_numeric($value) && is_numeric($previous)) {
        $diff = $previous == 0 ? ($value > 0 ? 100 : 0) : ($value - $previous) / $previous * 100;
        $change = round(abs($diff), 1) . '%';
        $trend ??= $diff >= 0 ? 'up' : 'down';
        $tone ??= $diff >= 0 ? 'good' : 'bad';
    }

    $trend ??= 'up';
    $tone ??= 'good';

    $badgeClasses = $tone === 'good'
        ? 'bg-green-100 text-green-600 dark:bg-green-900/40 dark:text-green-400'
        : 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400';

    $trendPath = $trend === 'up'
        ? 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'
        : 'M13 17h8m0 0V9m0 8l-8-8-4 4-6-6';
@endphp

<article class="flex flex-col gap-4 rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
    @if ($change !== null)
        <div class="inline-flex gap-2 self-end rounded-sm p-1 {{ $badgeClasses }}">
            <svg
                aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg"
                class="size-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $trendPath }}" />
            </svg>

            <span class="sr-only">{{ $trend === 'up' ? 'Increase' : 'Decrease' }}: </span>

            <span class="text-xs font-medium">{{ $change }}</span>
        </div>
    @endif

    <div>
        <strong class="block text-sm font-medium text-gray-600 dark:text-gray-400">{{ $label }}</strong>

        <p>
            <span class="text-2xl font-medium text-gray-900 dark:text-white">{{ $value }}</span>

            @if ($previous !== null)
                <span class="text-xs text-gray-600 dark:text-gray-400">from {{ $previous }}</span>
            @endif
        </p>
    </div>

    {{ $slot }}
</article>
