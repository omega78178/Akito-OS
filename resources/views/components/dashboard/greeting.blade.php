@props(['openToday' => 0])

@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Goedemorgen' : ($hour < 18 ? 'Goedemiddag' : 'Goedenavond');
@endphp

<div class="system-panel flex flex-wrap items-center justify-between gap-4 px-6 py-5">
    <div class="flex items-center gap-4">
        <x-system.icon-badge
            icon="exclamation-circle"
            size="size-11"
            icon-size="size-6"
            color="border-sky-400/50 bg-sky-400/10 text-sky-300 shadow-[0_0_14px_rgb(56_189_248/0.35)]"
        />
        <div>
            <span class="system-label">[ System ]</span>
            <h1 class="system-title text-2xl">{{ $greeting }}, {{ str(auth()->user()->name)->before(' ') }}</h1>
            <p class="text-slate-400">
                @if ($openToday)
                    Je hebt nog <span class="font-semibold text-sky-300">{{ $openToday }}</span> {{ $openToday === 1 ? 'quest' : 'quests' }} open vandaag.
                @else
                    Geen openstaande quests vandaag.
                @endif
            </p>
        </div>
    </div>
    <p class="font-[family-name:var(--font-system)] text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">
        {{ now()->locale('nl')->translatedFormat('l j F Y') }}
    </p>
</div>
