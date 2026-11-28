@props(['priority'])

<span @class([
    'rounded border px-2 py-0.5 font-[family-name:var(--font-system)] text-xs font-semibold uppercase tracking-wider',
    'border-red-400/40 bg-red-500/15 text-red-300' => $priority === 'high',
    'border-amber-400/40 bg-amber-500/15 text-amber-300' => $priority === 'medium',
    'border-slate-400/30 bg-slate-500/10 text-slate-400' => $priority === 'low',
])>{{ $priority }}</span>
