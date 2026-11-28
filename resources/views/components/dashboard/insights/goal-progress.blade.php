@props(['progress' => 0, 'activeGoals' => 0])

<div class="system-box flex justify-center p-5 max-md:w-full">
    <div class="space-y-4">
        <h3 class="system-title text-center text-lg">Doelvoortgang</h3>
        <div class="relative mx-auto size-44">
            <svg viewBox="0 0 36 36" class="size-full -rotate-90 drop-shadow-[0_0_8px_rgb(56_189_248/0.6)]">
                <circle cx="18" cy="18" r="15.9" fill="none" stroke-width="2.6" class="stroke-blue-950" />
                <circle cx="18" cy="18" r="15.9" fill="none" stroke-width="2.6" stroke-linecap="round"
                    pathLength="100" stroke-dasharray="{{ $progress }} 100"
                    class="stroke-sky-400" />
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="system-number text-4xl">{{ $progress }}%</span>
                <span class="system-label !text-[0.65rem] !text-slate-500">gemiddeld</span>
            </div>
        </div>
        <div class="flex items-center justify-between gap-6">
            <span class="text-slate-400">Actieve doelen</span>
            <span class="system-number text-2xl">{{ $activeGoals }}</span>
        </div>
    </div>
</div>
