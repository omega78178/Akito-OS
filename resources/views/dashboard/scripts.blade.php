<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
<script>
    (() => {
        const revenueTrendSparklineCanvas = document.getElementById('revenue-trend-sparkline')
        const revenueTrendLineChartCanvas = document.getElementById('revenue-trend-line-chart')
        const orderStatusDonutChartCanvas = document.getElementById('order-status-donut-chart')
        const revenueRangeButtons = document.querySelectorAll('[data-revenue-range]')

        const revenueRangesByPeriod = {
            '6m': {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                values: [28000, 34000, 31000, 39000, 42000, 48000],
            },
            '12m': {
                labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                values: [19000, 21500, 20000, 23500, 25000, 27000, 28000, 34000, 31000, 39000, 42000, 48000],
            },
        }

        new Chart(revenueTrendSparklineCanvas, {
            type: 'line',
            data: {
                labels: revenueRangesByPeriod['6m'].labels,
                datasets: [
                    {
                        data: revenueRangesByPeriod['6m'].values,
                        borderColor: '#10b981',
                        borderWidth: 2,
                        pointRadius: 0,
                        tension: 0.35,
                        fill: false,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: false },
                },
                scales: {
                    x: { display: false },
                    y: { display: false },
                },
            },
        })

        const revenueTrendChartContext = revenueTrendLineChartCanvas.getContext('2d')
        const revenueTrendFillGradient = revenueTrendChartContext.createLinearGradient(0, 0, 0, 256)

        revenueTrendFillGradient.addColorStop(0, 'rgba(79, 70, 229, 0.25)')
        revenueTrendFillGradient.addColorStop(1, 'rgba(79, 70, 229, 0)')

        const revenueTrendLineChart = new Chart(revenueTrendLineChartCanvas, {
            type: 'line',
            data: {
                labels: revenueRangesByPeriod['6m'].labels,
                datasets: [
                    {
                        label: 'Revenue',
                        data: revenueRangesByPeriod['6m'].values,
                        borderColor: '#4f46e5',
                        backgroundColor: revenueTrendFillGradient,
                        borderWidth: 2,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#4f46e5',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 2,
                        tension: 0.35,
                        fill: true,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (tooltipItem) => `$${tooltipItem.formattedValue}`,
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#9ca3af' },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(156, 163, 175, 0.2)' },
                        ticks: {
                            color: '#9ca3af',
                            callback: (tickValue) => `$${Number(tickValue) / 1000}k`,
                        },
                    },
                },
            },
        })

        revenueRangeButtons.forEach((revenueRangeButton) => {
            revenueRangeButton.addEventListener('click', () => {
                const selectedRange = revenueRangeButton.dataset.revenueRange

                revenueRangeButtons.forEach((otherRangeButton) => {
                    const isSelectedButton = otherRangeButton === revenueRangeButton

                    otherRangeButton.setAttribute('aria-pressed', String(isSelectedButton))
                    otherRangeButton.classList.toggle('bg-gray-100', isSelectedButton)
                    otherRangeButton.classList.toggle('dark:bg-zinc-700', isSelectedButton)
                    otherRangeButton.classList.toggle('text-gray-900', isSelectedButton)
                    otherRangeButton.classList.toggle('dark:text-white', isSelectedButton)
                    otherRangeButton.classList.toggle('text-gray-600', !isSelectedButton)
                    otherRangeButton.classList.toggle('dark:text-gray-400', !isSelectedButton)
                })

                revenueTrendLineChart.data.labels = revenueRangesByPeriod[selectedRange].labels
                revenueTrendLineChart.data.datasets[0].data = revenueRangesByPeriod[selectedRange].values
                revenueTrendLineChart.update()
            })
        })

        new Chart(orderStatusDonutChartCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Paid', 'Pending', 'Refunded'],
                datasets: [
                    {
                        data: [68, 22, 10],
                        backgroundColor: ['#10b981', '#f59e0b', '#f43f5e'],
                        hoverBackgroundColor: ['#059669', '#d97706', '#e11d48'],
                        borderColor: 'transparent',
                        borderWidth: 2,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#9ca3af' },
                    },
                    tooltip: {
                        callbacks: {
                            label: (tooltipItem) => `${tooltipItem.label}: ${tooltipItem.formattedValue}%`,
                        },
                    },
                },
            },
        })
    })()
</script>
