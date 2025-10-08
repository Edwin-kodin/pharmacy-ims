<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Pharmacy IMS - Reports</title>
</head>

<body class="bg-gray-100 min-h-screen">

    <aside class="fixed top-0 left-0 h-full w-64 bg-blue-700 text-white flex flex-col">
        <div class="px-6 py-4 text-2xl font-bold border-b border-blue-600">Pharmacy IMS</div>
        <nav class="flex-1 px-5 py-6 space-y-3 overflow-y-auto">
            <a href="/dashboard" class="block py-2 px-3 rounded hover:bg-blue-600">Dashboard</a>
            <a href="/inventory" class="block py-2 px-3 rounded hover:bg-blue-600">Inventory</a>
            <a href="/reports" class="block py-2 px-3 rounded bg-blue-600">Reports</a>
            <a href="/settings" class="block py-2 px-3 rounded hover:bg-blue-600">Settings</a>
        </nav>
        <a href="/" class="m-4 py-2 px-4 bg-red-500 text-center rounded hover:bg-red-600">Logout</a>
    </aside>


    <main class="ml-64 p-6 space-y-8">

        <header class="flex justify-start items-center space-x-4">
            <h1 class="text-2xl font-bold text-gray-800">Reports & Analytics</h1>
            <div class="flex space-x-2">
                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Export PDF</button>
                <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Export Excel</button>
                <button class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Export CSV</button>
            </div>
        </header>




        <section class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-semibold mb-4">Filter Reports</h2>
            <form id="filter-form" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input id="from" type="date" class="border rounded p-2 w-full" placeholder="From Date">
                <input id="to" type="date" class="border rounded p-2 w-full" placeholder="To Date">
                <select id="category" class="border rounded p-2 w-full">
                    <option>All Categories</option>
                    <option>Pain Relief</option>
                    <option>Antibiotics</option>
                    <option>Supplements</option>
                </select>
                <button type="submit" class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">Apply</button>
            </form>
        </section>


        <section class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-sm text-gray-600">Total Stock</h3>
                <p id="card-total-medicines" class="text-2xl font-bold text-blue-600"></p>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-sm text-gray-600">Low Stock</h3>
                <p id="card-oos" class="text-2xl font-bold text-yellow-600"></p>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-sm text-gray-600">Expired Items</h3>
                <p id="card-expiring" class="text-2xl font-bold text-red-600"></p>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-sm text-gray-600">Stock Value (₵)</h3>
                <p id="card-stock-value" class="text-2xl font-bold text-green-600"></p>
            </div>
        </section>


        <section class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-semibold mb-4">Inventory Report</h2>
            <table class="w-full border-collapse border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">Drug</th>
                        <th class="border p-2">Category</th>
                        <th class="border p-2">Stock</th>
                        <th class="border p-2">Expiry</th>
                        <th class="border p-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($drugs as $drug)

                    <tr class="hover:bg-gray-50">
                        <td class="border p-2">{{ $drug->drug_name}}</td>
                        <td class="border p-2">{{ $drug->category }}</td>
                        <td class="border p-2">{{ $drug->stock_quantity }}</td>
                        <td class="border p-2">{{ $drug->expiry_date }}</td>
                        <td class="border p-2 text-yellow-600 font-medium">
                            {{ $drug->stock_quantity < 10 ? 'low' : 'high' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>


        <section class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-semibold mb-4">Stock vs Expiry Trends</h2>
            <canvas id="trendChart"></canvas>
        </section>
    </main>


    <script>
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'bar',
            data: {
                labels: ['Paracetamol', 'Ibuprofen', 'Amoxicillin'],
                datasets: [{
                        label: 'Stock Levels',
                        data: [200, 10, 0],
                        backgroundColor: '#3b82f6'
                    },
                    {
                        label: 'Near Expiry',
                        data: [0, 5, 12],
                        backgroundColor: '#ef4444'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

    <script>
        let trendChart;

        function qs() {
            const from = document.getElementById('from')?.value || '';
            const to = document.getElementById('to')?.value || '';
            const category_id = document.getElementById('category')?.value || '';
            const p = new URLSearchParams();
            if (from) p.set('from', from);
            if (to) p.set('to', to);
            if (category_id) p.set('category_id', category_id);
            return p.toString();
        }

        async function loadCategories() {
            const res = await fetch('/api/reports/categories');
            const opts = await res.json();
            const sel = document.getElementById('category');
            sel.innerHTML = `<option value="">All Categories</option>` +
                opts.map(o => `<option value="${o.id}">${o.name}</option>`).join('');
        }

        async function loadCards() {
            const res = await fetch('/api/reports/cards?' + qs());
            const c = await res.json();
            document.getElementById('r-total').textContent = c.total_stock ?? 0;
            document.getElementById('r-low').textContent = c.low_stock ?? 0;
            document.getElementById('r-exp').textContent = c.expired_items ?? 0;
            document.getElementById('r-value').textContent = '₵' + Number(c.stock_value || 0).toLocaleString();
        }

        async function loadInventory() {
            const res = await fetch('/api/reports/inventory?' + qs());
            const rows = await res.json();
            const tb = document.getElementById('inventory-body');
            tb.innerHTML = rows.map(r => `
    <tr class="hover:bg-gray-50">
      <td class="border p-2">${r.drug}</td>
      <td class="border p-2">${r.category}</td>
      <td class="border p-2">${r.stock}</td>
      <td class="border p-2">${r.expiry}</td>
      <td class="border p-2 ${r.status==='Expired'?'text-red-600':r.status==='Low Stock'?'text-yellow-600':'text-green-600'} font-medium">${r.status}</td>
    </tr>
  `).join('');
        }

        async function loadTrends() {
            const res = await fetch('/api/reports/trends?' + qs());
            const d = await res.json();
            const ctx = document.getElementById('trendChart').getContext('2d');
            if (trendChart) trendChart.destroy();
            trendChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: d.labels,
                    datasets: [{
                            label: 'Stock Levels',
                            data: d.stock,
                            backgroundColor: '#3b82f6'
                        },
                        {
                            label: 'Near Expiry (≤30d)',
                            data: d.nearEx,
                            backgroundColor: '#ef4444'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        async function refresh() {
            await Promise.all([loadCards(), loadInventory(), loadTrends()]);
        }

        document.getElementById('filter-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            refresh();
        });

        // Export buttons (open new tab with current filters)
        document.querySelector('button.bg-blue-600')?.addEventListener('click', () => {
            window.open('/reports/export/pdf?' + qs(), '_blank');
        });
        document.querySelector('button.bg-green-600')?.addEventListener('click', () => {
            window.open('/reports/export/xlsx?' + qs(), '_blank');
        });
        document.querySelector('button.bg-gray-600')?.addEventListener('click', () => {
            window.open('/reports/export/csv?' + qs(), '_blank');
        });

        window.addEventListener('DOMContentLoaded', async () => {
            await loadCategories(); // fill dropdown
            await refresh(); // initial data
        });
    </script>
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

</body>

</html>