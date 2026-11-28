@props(['goal'])

@php($area = \App\Enums\Area::meta($goal->area))

<tr {{ $attributes->class('transition hover:bg-blue-500/5') }}>
    <td class="px-6 py-4 font-medium text-slate-100">{{ $goal->title }}</td>
    <td class="px-6 py-4">
        <span class="rounded border px-2 py-0.5 text-xs font-medium {{ $area['color'] }}">{{ $area['label'] }}</span>
    </td>
    <td class="min-w-56 px-6 py-4">
        <div class="flex items-center gap-3">
            <x-system.progress-bar :value="$goal->progress()" class="grow" />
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
