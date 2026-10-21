<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-dashboard.stat-card
                label="Monthly revenue"
                value="$48,204"
                previous="$42,910"
                change="12.4%"
                trend="up"
                tone="good"
            >
                <div class="h-10">
                    <canvas
                        id="revenue-trend-sparkline"
                        role="img"
                        aria-label="Sparkline showing monthly revenue trending upward over the last six months"
                    ></canvas>
                </div>
            </x-dashboard.stat-card>

            <x-dashboard.stat-card
                label="Active customers"
                value="2,318"
                previous="2,227"
                change="4.1%"
                trend="up"
                tone="good"
            />

            <x-dashboard.stat-card
                label="Churn rate"
                value="1.8%"
                previous="2.1%"
                change="2.6%"
                trend="down"
                tone="bad"
            />
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            @include('dashboard.revenue-trend')
            @include('dashboard.orders-by-status')
        </div>

        @include('dashboard.recent-orders')
    </div>

    @include('dashboard.scripts')
</x-layouts::app>
