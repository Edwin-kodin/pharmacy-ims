@extends('layouts.admin-master')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<section class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white p-4 rounded shadow text-center">
        <h2 class="text-lg font-semibold text-gray-700">Total Medicines</h2>
        <p id="card-total-medicines" class="mt-6 text-2xl font-bold text-blue-600">-</p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
        <h2 class="text-lg font-semibold text-gray-700">Stock Value</h2>
        <p id="card-stock-value" class="mt-6 text-2xl font-bold text-green-600">—</p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
        <h2 class="text-lg font-semibold text-gray-700">Expiring Soon</h2>
        <p id="card-expiring" class="mt-6 text-2xl font-bold text-yellow-500">—</p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
        <h2 class="text-lg font-semibold text-gray-700">Out of Stock</h2>
        <p id="card-oos" class="mt-6 text-2xl font-bold text-red-500">—</p>
    </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Stock Overview</h2>
        <canvas id="stockChart"></canvas>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Category Distribution</h2>
        <canvas id="categoryChart"></canvas>
    </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Sales Overview</h2>
        <canvas id="salesChart"></canvas>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Purchases Overview</h2>
        <canvas id="purchaseChart"></canvas>
    </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Top-Selling Products</h2>
        <table class="w-full border-collapse border border-gray-200 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Drug</th>
                    <th class="border p-2">Category</th>
                    <th class="border p-2">Sold</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="border p-2">Paracetamol</td>
                    <td class="border p-2">Pain Relief</td>
                    <td class="border p-2">500</td>
                </tr>
                <tr>
                    <td class="border p-2">Vitamin C</td>
                    <td class="border p-2">Supplement</td>
                    <td class="border p-2">300</td>
                </tr>
                <tr>
                    <td class="border p-2">Ibuprofen</td>
                    <td class="border p-2">Anti-inflammatory</td>
                    <td class="border p-2">250</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold text-gray-800 mb-4">System Notifications</h2>
        <ul class="space-y-3 text-sm text-gray-700">
            <li class="p-2 bg-yellow-50 border-l-4 border-yellow-400">⚠️ 5 products are running low</li>
            <li class="p-2 bg-red-50 border-l-4 border-red-400">❌ 2 products are out of stock</li>
            <li class="p-2 bg-blue-50 border-l-4 border-blue-400">📦 Pending supplier delivery</li>
            <li class="p-2 bg-green-50 border-l-4 border-green-400">✅ Last backup completed successfully</li>
        </ul>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const GHC = v => '₵' + Number(v).toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    // Cards
    fetch('/api/dashboard/cards').then(r => r.json()).then(c => {
        document.getElementById('card-total-medicines').textContent = c.total_medicines;
        document.getElementById('card-stock-value').textContent = GHC(c.stock_value);
        document.getElementById('card-expiring').textContent = c.expiring_soon;
        document.getElementById('card-oos').textContent = c.out_of_stock;
    });

    // Stock Overview
    fetch('/api/dashboard/stock-overview').then(r => r.json()).then(d => {
        new Chart(document.getElementById('stockChart'), {
            type: 'bar',
            data: {
                labels: d.labels,
                datasets: [{
                    label: 'Stock Quantity',
                    data: d.data
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });

    // Category Distribution
    fetch('/api/dashboard/category-distribution').then(r => r.json()).then(d => {
        new Chart(document.getElementById('categoryChart'), {
            type: 'pie',
            data: {
                labels: d.labels,
                datasets: [{
                    data: d.data
                }]
            }
        });
    });

    // Sales Overview
    fetch('/api/dashboard/sales-overview').then(r => r.json()).then(d => {
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: d.labels,
                datasets: [{
                    label: 'Sales (₵)',
                    data: d.data,
                    fill: false
                }]
            }
        });
    });

    // Purchases Overview
    fetch('/api/dashboard/purchases-overview').then(r => r.json()).then(d => {
        new Chart(document.getElementById('purchaseChart'), {
            type: 'line',
            data: {
                labels: d.labels,
                datasets: [{
                    label: 'Purchases (₵)',
                    data: d.data,
                    fill: false
                }]
            }
        });
    });

    // Top-selling table
    fetch('/api/dashboard/top-products').then(r => r.json()).then(rows => {
        const tb = document.getElementById('top-products-body');
        tb.innerHTML = rows.map(r => `
          <tr>
            <td class="border p-2">${r.drug}</td>
            <td class="border p-2">${r.category}</td>
            <td class="border p-2">${r.sold}</td>
          </tr>`).join('');
    });

    // Notifications
    fetch('/api/dashboard/notifications').then(r => r.json()).then(n => {
        const el = document.getElementById('notifications');
        el.innerHTML = `
          <li class="p-2 bg-yellow-50 border-l-4 border-yellow-400">⚠️ ${n.low_stock} products are running low</li>
          <li class="p-2 bg-red-50 border-l-4 border-red-400">❌ ${n.out_of_stock} products are out of stock</li>
          <li class="p-2 bg-blue-50 border-l-4 border-blue-400">📦 ${n.pending_deliveries} pending supplier delivery(ies)</li>
          <li class="p-2 bg-green-50 border-l-4 border-green-400">✅ Last backup ${n.backup_ok ? 'completed successfully' : 'needs attention'}</li>
        `;
    });
</script>

@endpush