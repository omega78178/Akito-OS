@props(['label', 'value', 'icon', 'color'])

<div class="system-box flex gap-4 px-4 py-3">
    <x-system.icon-badge :icon="$icon" :color="$color" size="size-11" icon-size="size-6" />
    <div class="flex flex-col">
        <span class="text-sm font-medium text-slate-400">{{ $label }}</span>
        <span class="system-number text-xl">{{ $value }}</span>
    </div>
</div>
