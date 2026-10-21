<div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900 lg:col-span-2">
    <div class="flex items-center justify-between">
        <h2 class="text-sm font-medium text-gray-900 dark:text-white">Revenue trend</h2>

        <div class="inline-flex rounded-md border border-neutral-200 p-0.5 text-xs font-medium dark:border-neutral-700">
            <button
                type="button"
                data-revenue-range="6m"
                aria-pressed="true"
                class="rounded-sm bg-gray-100 px-2 py-1 text-gray-900 dark:bg-zinc-700 dark:text-white"
            >
                6M
            </button>

            <button
                type="button"
                data-revenue-range="12m"
                aria-pressed="false"
                class="rounded-sm px-2 py-1 text-gray-600 dark:text-gray-400"
            >
                12M
            </button>
        </div>
    </div>

    <div class="mt-4 h-64">
        <canvas
            id="revenue-trend-line-chart"
            role="img"
            aria-label="Line chart showing monthly revenue rising from $28,000 in January to $48,000 in June"
        ></canvas>
    </div>
</div>
