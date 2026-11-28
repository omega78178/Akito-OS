@props(['stat'])

<div class="flex flex-col gap-4 xl:border-s xl:border-sky-400/15 xl:ps-6 xl:first:border-0 xl:first:ps-0">
    <div class="flex items-center gap-2">
        <x-system.icon-badge :icon="$stat['icon']" size="size-9" />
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
