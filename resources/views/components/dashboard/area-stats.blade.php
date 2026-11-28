@props(['rows'])

<div {{ $attributes->class('system-panel') }}>
    <x-system.panel-header label="Stats" title="Per gebied" size="text-lg" class="px-6 pt-6" />

    <ul class="flex flex-col gap-4 p-6">
        @forelse ($rows as $row)
            @php($area = \App\Enums\Area::meta($row->area))
            <li wire:key="area-{{ $row->area }}" class="space-y-2">
                <div class="flex items-center gap-3">
                    <x-system.icon-badge :icon="$area['icon']" :color="$area['color']" />
                    <p class="grow font-[family-name:var(--font-system)] font-semibold uppercase tracking-wider text-slate-200">{{ $area['label'] }}</p>
                    <div>
                        <span class="system-number text-lg">{{ $row->done }}</span>
                        <span class="text-sm text-slate-500">/{{ $row->total }}</span>
                    </div>
                </div>
                <x-system.progress-bar :value="$row->total ? round($row->done / $row->total * 100) : 0" />
            </li>
        @empty
            <li class="py-4 text-center text-sm text-slate-500">Nog geen taken</li>
        @endforelse
    </ul>
</div>
