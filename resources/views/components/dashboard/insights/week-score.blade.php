@props(['score' => 0, 'done' => 0, 'total' => 0, 'days' => []])

<div class="system-box flex gap-8 p-6 max-md:flex-col">
    <div class="shrink-0 space-y-3">
        <h3 class="system-title text-base">Weekscore</h3>
        <div class="system-number text-7xl">{{ $score }}%</div>
        <p class="text-slate-400">{{ $done }} van {{ $total }} taken deze week af</p>
    </div>

    <div class="flex grow flex-col gap-5">
        <div>
            <h3 class="system-title text-base">Afgelopen 7 dagen</h3>
            <p class="text-slate-400">Hoeveel taken je per dag hebt afgerond.</p>
        </div>

        <div class="flex h-32 items-end gap-3">
            @foreach ($days as $day)
                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-medium text-slate-400">{{ $day['count'] }}</span>
                    <div
                        @class([
                            'w-full rounded-sm',
                            'bg-gradient-to-t from-blue-700 to-sky-400 shadow-[0_0_12px_rgb(56_189_248/0.6)]' => $day['today'],
                            'bg-blue-700/40 border border-sky-400/20' => ! $day['today'],
                        ])
                        style="height: {{ max(4, $day['height']) }}%"
                    ></div>
                    <span @class([
                        'font-[family-name:var(--font-system)] text-xs font-semibold uppercase',
                        'text-sky-300' => $day['today'],
                        'text-slate-500' => ! $day['today'],
                    ])>{{ $day['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
