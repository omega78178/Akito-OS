@props([
    'icon',
    'color' => 'border-sky-400/30 bg-blue-500/10 text-sky-300',
    'size' => 'size-10',
    'iconSize' => 'size-5',
])

<div {{ $attributes->class("flex {$size} shrink-0 items-center justify-center rounded-md border {$color}") }}>
    <flux:icon :icon="$icon" class="{{ $iconSize }}" />
</div>
