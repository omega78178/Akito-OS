@php
    $statusClasses = [
        'Paid' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400',
        'Pending' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-400',
        'Refunded' => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400',
    ];

    $orders = [
        ['customer' => 'Nandor the Relentless', 'order' => '#3921', 'status' => 'Paid', 'amount' => '$412.00'],
        ['customer' => 'Laszlo Cravensworth', 'order' => '#3920', 'status' => 'Pending', 'amount' => '$128.50'],
        ['customer' => 'Nadja', 'order' => '#3919', 'status' => 'Paid', 'amount' => '$894.20'],
        ['customer' => 'Guillermo de la Cruz', 'order' => '#3918', 'status' => 'Refunded', 'amount' => '$56.00'],
    ];
@endphp

<div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-zinc-900">
    <h2 class="text-sm font-medium text-gray-900 dark:text-white">Recent orders</h2>

    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y-2 divide-neutral-200 dark:divide-neutral-700">
            <thead class="ltr:text-left rtl:text-right">
                <tr class="*:font-medium *:text-gray-900 dark:*:text-white">
                    <th class="px-3 py-2 whitespace-nowrap">Customer</th>
                    <th class="px-3 py-2 whitespace-nowrap">Order</th>
                    <th class="px-3 py-2 whitespace-nowrap">Status</th>
                    <th class="px-3 py-2 whitespace-nowrap">Amount</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @foreach ($orders as $order)
                    <tr class="*:text-gray-900 dark:*:text-gray-200 *:first:font-medium">
                        <td class="px-3 py-2 whitespace-nowrap">{{ $order['customer'] }}</td>
                        <td class="px-3 py-2 whitespace-nowrap">{{ $order['order'] }}</td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            <span class="rounded-full px-2.5 py-0.5 text-xs {{ $statusClasses[$order['status']] }}">
                                {{ $order['status'] }}
                            </span>
                        </td>
                        <td class="px-3 py-2 whitespace-nowrap">{{ $order['amount'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
