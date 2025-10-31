@extends('layouts.admin-master')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    {{-- Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6 mb-6">
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 text-center min-w-0">
            <h2 class="text-sm sm:text-base font-semibold text-gray-700">Total Medicines</h2>
            <p id="card-total-medicines" aria-live="polite" class="mt-4 sm:mt-6 text-2xl sm:text-3xl font-bold text-blue-600">—</p>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 text-center min-w-0">
            <h2 class="text-sm sm:text-base font-semibold text-gray-700">Stock Value</h2>
            <p id="card-stock-value" aria-live="polite" class="mt-4 sm:mt-6 text-2xl sm:text-3xl font-bold text-green-600">—</p>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 text-center min-w-0">
            <h2 class="text-sm sm:text-base font-semibold text-gray-700">Expiring Soon</h2>
            <p id="card-expiring" aria-live="polite" class="mt-4 sm:mt-6 text-2xl sm:text-3xl font-bold text-yellow-500">—</p>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 text-center min-w-0">
            <h2 class="text-sm sm:text-base font-semibold text-gray-700">Out of Stock</h2>
            <p id="card-oos" aria-live="polite" class="mt-4 sm:mt-6 text-2xl sm:text-3xl font-bold text-red-500">—</p>
        </div>
    </section>

    {{-- Charts: Stock + Category --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6 mb-6">
        <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Stock Overview</h2>
            <div class="relative h-64 sm:h-72 lg:h-80">
                <canvas id="stockChart" class="absolute inset-0"></canvas>
            </div>
        </div>
        <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Category Distribution</h2>
            <div class="relative h-64 sm:h-72 lg:h-80">
                <canvas id="categoryChart" class="absolute inset-0"></canvas>
            </div>
        </div>
    </section>

    {{-- Charts: Sales + Purchases --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6 mb-6">
        <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Sales Overview</h2>
            <div class="relative h-64 sm:h-72 lg:h-80">
                <canvas id="salesChart" class="absolute inset-0"></canvas>
            </div>
        </div>
        <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Purchases Overview</h2>
            <div class="relative h-64 sm:h-72 lg:h-80">
                <canvas id="purchaseChart" class="absolute inset-0"></canvas>
            </div>
        </div>
    </section>

    {{-- Top selling + Notifications --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6 mb-6">
        <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Top-Selling Products</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse border border-gray-200 text-xs sm:text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-2 text-left">Drug</th>
                            <th class="border p-2 text-left">Category</th>
                            <th class="border p-2 text-right">Sold</th>
                        </tr>
                    </thead>
                    <tbody id="top-products-body">
                        <tr>
                            <td class="border p-2">Paracetamol</td>
                            <td class="border p-2">Pain Relief</td>
                            <td class="border p-2 text-right">500</td>
                        </tr>
                        <tr>
                            <td class="border p-2">Vitamin C</td>
                            <td class="border p-2">Supplement</td>
                            <td class="border p-2 text-right">300</td>
                        </tr>
                        <tr>
                            <td class="border p-2">Ibuprofen</td>
                            <td class="border p-2">Anti-inflammatory</td>
                            <td class="border p-2 text-right">250</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">System Notifications</h2>
            <ul id="notifications" class="space-y-3 text-sm text-gray-700">
                <li class="p-2 bg-yellow-50 border-l-4 border-yellow-400">⚠️ 5 products are running low</li>
                <li class="p-2 bg-red-50 border-l-4 border-red-400">❌ 2 products are out of stock</li>
                <li class="p-2 bg-blue-50 border-l-4 border-blue-400">📦 Pending supplier delivery</li>
                <li class="p-2 bg-green-50 border-l-4 border-green-400">✅ Last backup completed successfully</li>
            </ul>
        </div>
    </section>
</div>
@endsection

@push('scripts')
{{-- Load Chart.js non-blocking --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script>
    // Wait until Chart.js is loaded (because we used defer)
    window.addEventListener('DOMContentLoaded', () => {
        const GHC = v => '₵' + Number(v ?? 0).toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        // Small helper to reduce repetition and ensure responsive charts
        const makeChart = (canvasId, cfg) => {
            const ctx = document.getElementById(canvasId)?.getContext('2d');
            if (!ctx) return;
            const base = {
                type: cfg.type || 'bar',
                data: cfg.data,
                options: Object.assign({
                    responsive: true,
                    maintainAspectRatio: false, // key for fluid height based on parent
                    plugins: {
                        legend: {
                            display: cfg.legend ?? false
                        }
                    },
                    scales: cfg.scales
                }, cfg.options || {})
            };
            return new Chart(ctx, base);
        };

        // Handle errors gracefully
        const safeFetch = (url) =>
            fetch(url).then(r => {
                if (!r.ok) throw new Error(`HTTP ${r.status}`);
                return r.json();
            }).catch(err => {
                console.error('Fetch error:', url, err);
                return null;
            });

        // Cards
        safeFetch('/api/dashboard/cards').then(c => {
            if (!c) return;
            document.getElementById('card-total-medicines').textContent = c.total_medicines ?? '—';
            document.getElementById('card-stock-value').textContent = GHC(c.stock_value);
            document.getElementById('card-expiring').textContent = c.expiring_soon ?? '—';
            document.getElementById('card-oos').textContent = c.out_of_stock ?? '—';
        });

        // Stock Overview
        safeFetch('/api/dashboard/stock-overview').then(d => {
            if (!d) return;
            makeChart('stockChart', {
                type: 'bar',
                data: {
                    labels: d.labels,
                    datasets: [{
                        label: 'Stock Quantity',
                        data: d.data
                    }]
                },
                legend: false,
                scales: {
                    x: {
                        ticks: {
                            maxRotation: 25,
                            minRotation: 0
                        }
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            });
        });

        // Category Distribution
        safeFetch('/api/dashboard/category-distribution').then(d => {
            if (!d) return;
            makeChart('categoryChart', {
                type: 'pie',
                data: {
                    labels: d.labels,
                    datasets: [{
                        data: d.data
                    }]
                },
                legend: true
            });
        });

        // Sales Overview
        safeFetch('/api/dashboard/sales-overview').then(d => {
            if (!d) return;
            makeChart('salesChart', {
                type: 'line',
                data: {
                    labels: d.labels,
                    datasets: [{
                        label: 'Sales (₵)',
                        data: d.data,
                        fill: false,
                        tension: 0.3
                    }]
                },
                legend: true
            });
        });

        // Purchases Overview
        safeFetch('/api/dashboard/purchases-overview').then(d => {
            if (!d) return;
            makeChart('purchaseChart', {
                type: 'line',
                data: {
                    labels: d.labels,
                    datasets: [{
                        label: 'Purchases (₵)',
                        data: d.data,
                        fill: false,
                        tension: 0.3
                    }]
                },
                legend: true
            });
        });

        // Top-selling table
        safeFetch('/api/dashboard/top-products').then(rows => {
            if (!rows) return;
            const tb = document.getElementById('top-products-body');
            if (!tb) return;
            tb.innerHTML = rows.map(r => `
        <tr>
          <td class="border p-2">${r.drug}</td>
          <td class="border p-2">${r.category}</td>
          <td class="border p-2 text-right">${r.sold}</td>
        </tr>`).join('');
        });

        // Notifications
        safeFetch('/api/dashboard/notifications').then(n => {
            if (!n) return;
            const el = document.getElementById('notifications');
            if (!el) return;
            el.innerHTML = `
        <li class="p-2 bg-yellow-50 border-l-4 border-yellow-400">⚠️ ${n.low_stock} products are running low</li>
        <li class="p-2 bg-red-50 border-l-4 border-red-400">❌ ${n.out_of_stock} products are out of stock</li>
        <li class="p-2 bg-blue-50 border-l-4 border-blue-400">📦 ${n.pending_deliveries} pending supplier delivery(ies)</li>
        <li class="p-2 bg-green-50 border-l-4 border-green-400">✅ Last backup ${n.backup_ok ? 'completed successfully' : 'needs attention'}</li>
      `;
        });
    });
</script>
@endpush