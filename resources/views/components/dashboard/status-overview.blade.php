@props(['stats' => []])

<div class="system-panel p-6">
    <span class="system-label">[ Status ]</span>
    <div class="mt-4 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <x-dashboard.status-stat :stat="$stat" />
        @endforeach
    </div>
</div>
