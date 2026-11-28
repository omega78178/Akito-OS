@props(['goals'])

<div class="system-panel w-full pb-2">
    <x-system.panel-header label="Quests" title="Active Goals" class="px-6 pt-6" />

    <div class="mt-2 overflow-x-auto">
        <table class="w-full text-start text-sm">
            <thead>
                <tr class="border-b border-sky-400/20 font-[family-name:var(--font-system)] text-xs uppercase tracking-[0.2em] text-sky-400/80">
                    <th class="px-6 py-3 text-start font-semibold">Doel</th>
                    <th class="px-6 py-3 text-start font-semibold">Gebied</th>
                    <th class="px-6 py-3 text-start font-semibold">Voortgang</th>
                    <th class="px-6 py-3 text-start font-semibold">Deadline</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sky-400/10">
                @forelse ($goals as $goal)
                    <x-dashboard.goals.row :goal="$goal" wire:key="goal-{{ $goal->id }}" />
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Nog geen actieve doelen</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
