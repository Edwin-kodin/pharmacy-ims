@extends('layouts.admin-master')

@section('title', 'Sales')
@section('page-title', 'Sales')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-lg sm:text-xl font-bold mb-2">Sales Overview</h2>
        <p class="text-gray-600 text-sm sm:text-base">Track sales by date, product, and category.</p>

        <!-- Responsive chart wrapper -->
        <div class="mt-4 sm:mt-6 relative h-64 sm:h-80 lg:h-96">
            <canvas id="salesDaily" class="absolute inset-0"></canvas>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Guard for when the script loads before the canvas
    document.addEventListener('DOMContentLoaded', () => {
        const el = document.getElementById('salesDaily');
        if (!el || typeof Chart === 'undefined') return;

        new Chart(el.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Sales (₵)',
                    data: [500, 700, 1200, 800, 950, 1300, 1450],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.08)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 2,
                    pointHoverRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // key for the fixed-height wrapper
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` Sales: ₵${Number(ctx.parsed.y).toLocaleString()}`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: v => '₵' + Number(v).toLocaleString()
                        }
                    }
                }
            }
        });
    });
</script>
@endpush