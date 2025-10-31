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
    <!-- Mobile top bar -->
    <div class="lg:hidden sticky top-0 z-40 bg-blue-700 text-white">
        <div class="flex items-center justify-between px-4 py-3">
            <button id="openSidebar" class="p-2 -ml-2 rounded hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-white/60" aria-label="Open menu">
                <!-- hamburger -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <div class="text-lg font-semibold">Pharmacy IMS</div>
            <span class="w-5"></span>
        </div>
    </div>

    <!-- Backdrop (mobile only) -->
    <div id="backdrop" class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 h-full w-64 bg-blue-700 text-white flex flex-col transform -translate-x-full transition-transform duration-300 z-50 lg:translate-x-0">
        <div class="px-6 py-4 text-2xl font-bold border-b border-blue-600 flex items-center justify-between">
            <span>Pharmacy IMS</span>
            <button id="closeSidebar" class="lg:hidden p-2 rounded hover:bg-blue-600" aria-label="Close menu">✕</button>
        </div>
        <nav class="flex-1 px-5 py-6 space-y-3 overflow-y-auto">
            <a href="/dashboard" class="block py-2 px-3 rounded hover:bg-blue-600">Dashboard</a>
            <a href="/inventory" class="block py-2 px-3 rounded hover:bg-blue-600">Inventory</a>
            <a href="/reports" class="block py-2 px-3 rounded bg-blue-600">Reports</a>
            <a href="/settings" class="block py-2 px-3 rounded hover:bg-blue-600">Settings</a>
        </nav>
        <a href="/" class="m-4 py-2 px-4 bg-red-500 text-center rounded hover:bg-red-600">Logout</a>
    </aside>

    <!-- Main -->
    <main class="lg:ml-64 p-4 sm:p-6 space-y-8">
        <!-- Header -->
        <header class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Reports &amp; Analytics</h1>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 w-full md:w-auto">
                <button id="btnExportPdf" class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Export PDF</button>
                <button id="btnExportXlsx" class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Export Excel</button>
                <button id="btnExportCsv" class="w-full bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Export CSV</button>
            </div>
        </header>

        <!-- Filters -->
        <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4">Filter Reports</h2>
            <form id="filter-form" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
                <input id="from" type="date" class="border rounded p-2 w-full" placeholder="From Date">
                <input id="to" type="date" class="border rounded p-2 w-full" placeholder="To Date">
                <select id="category" class="border rounded p-2 w-full">
                    <option value="">All Categories</option>
                    <option>Pain Relief</option>
                    <option>Antibiotics</option>
                    <option>Supplements</option>
                </select>
                <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">Apply</button>
            </form>
        </section>

        <!-- KPI Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6 mb-6">
            <div class="bg-white p-4 rounded shadow text-center">
                <h2 class="text-sm sm:text-base font-semibold text-gray-700">Total Medicines</h2>
                <p id="card-total-medicines" aria-live="polite" class="mt-4 sm:mt-6 text-2xl font-bold text-blue-600"></p>
            </div>
            <div class="bg-white p-4 rounded shadow text-center">
                <h2 class="text-sm sm:text-base font-semibold text-gray-700">Stock Value</h2>
                <p id="card-stock-value" aria-live="polite" class="mt-4 sm:mt-6 text-2xl font-bold text-green-600"></p>
            </div>
            <div class="bg-white p-4 rounded shadow text-center">
                <h2 class="text-sm sm:text-base font-semibold text-gray-700">Expiring Soon</h2>
                <p id="card-expiring" aria-live="polite" class="mt-4 sm:mt-6 text-2xl font-bold text-yellow-500"></p>
            </div>
            <div class="bg-white p-4 rounded shadow text-center">
                <h2 class="text-sm sm:text-base font-semibold text-gray-700">Out of Stock</h2>
                <p id="card-oos" aria-live="polite" class="mt-4 sm:mt-6 text-2xl font-bold text-red-500"></p>
            </div>
        </section>

        <!-- Inventory Table -->
        <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4">Inventory Report</h2>
            <div class="overflow-x-auto -mx-4 sm:mx-0">
                <table class="min-w-[720px] md:min-w-full w-full border-collapse border border-gray-200 text-xs sm:text-sm">
                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr>
                            <th class="border p-2 text-left">Drug</th>
                            <th class="border p-2 text-left hidden sm:table-cell">Category</th>
                            <th class="border p-2 text-right">Stock</th>
                            <th class="border p-2 text-left hidden md:table-cell">Expiry</th>
                            <th class="border p-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody id="inventory-body">
                        @foreach ($drugs as $drug)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-2">{{ $drug->drug_name }}</td>
                            <td class="border p-2 hidden sm:table-cell">{{ $drug->category }}</td>
                            <td class="border p-2 text-right">{{ $drug->stock_quantity }}</td>
                            <td class="border p-2 hidden md:table-cell">{{ $drug->expiry_date }}</td>
                            <td class="border p-2 {{ $drug->stock_quantity < 10 ? 'text-yellow-600' : 'text-green-600' }} font-medium">
                                {{ $drug->stock_quantity < 10 ? 'low' : 'high' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Trend Chart -->
        <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4">Stock vs Expiry Trends</h2>
            <div class="relative h-64 sm:h-72 lg:h-96">
                <canvas id="trendChart" class="absolute inset-0"></canvas>
            </div>
        </section>
    </main>

    <script>
        const GHC = v => '₵' + Number(v ?? 0).toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        // Cards
        fetch('/api/dashboard/cards').then(r => r.json()).then(c => {
            document.getElementById('card-total-medicines').textContent = c.total_medicines ?? '—';
            document.getElementById('card-stock-value').textContent = GHC(c.stock_value);
            document.getElementById('card-expiring').textContent = c.expiring_soon ?? '—';
            document.getElementById('card-oos').textContent = c.out_of_stock ?? '—';
        });
    </script>

    <!-- Scripts -->
    <script>
        // --------- Sidebar controls (mobile) ---------
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('backdrop');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        function openSidebarFn() {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeSidebarFn() {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
        openBtn?.addEventListener('click', openSidebarFn);
        closeBtn?.addEventListener('click', closeSidebarFn);
        backdrop?.addEventListener('click', closeSidebarFn);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeSidebarFn();
        });

        // --------- Helpers ---------
        let trendChart;

        const qs = () => {
            const from = document.getElementById('from')?.value || '';
            const to = document.getElementById('to')?.value || '';
            const category_id = document.getElementById('category')?.value || '';
            const p = new URLSearchParams();
            if (from) p.set('from', from);
            if (to) p.set('to', to);
            if (category_id) p.set('category_id', category_id);
            return p.toString();
        };

        const safeFetch = (url) =>
            fetch(url).then(r => r.ok ? r.json() : null).catch(() => null);

        // --------- Data loaders ---------
        async function loadCategories() {
            const opts = await safeFetch('/api/reports/categories');
            if (!opts) return;
            const sel = document.getElementById('category');
            sel.innerHTML = `<option value="">All Categories</option>` +
                opts.map(o => `<option value="${o.id}">${o.name}</option>`).join('');
        }

        async function loadCards() {
            const c = await safeFetch('/api/reports/cards?' + qs());
            if (!c) return;
            document.getElementById('card-total-medicines"').textContent = c.total_stock ?? 0;
            document.getElementById('card-oos').textContent = c.low_stock ?? 0;
            document.getElementById('card-expiring').textContent = c.expired_items ?? 0;
            document.getElementById('card-stock-value').textContent = '₵' + Number(c.stock_value || 0).toLocaleString();
        }

        async function loadInventory() {
            const rows = await safeFetch('/api/reports/inventory?' + qs());
            if (!rows) return;
            const tb = document.getElementById('inventory-body');
            tb.innerHTML = rows.map(r => `
        <tr class="hover:bg-gray-50">
          <td class="border p-2">${r.drug}</td>
          <td class="border p-2 hidden sm:table-cell">${r.category}</td>
          <td class="border p-2 text-right">${r.stock}</td>
          <td class="border p-2 hidden md:table-cell">${r.expiry}</td>
          <td class="border p-2 ${(r.status==='Expired')?'text-red-600':(r.status==='Low Stock')?'text-yellow-600':'text-green-600'} font-medium">${r.status}</td>
        </tr>
      `).join('');
        }

        async function loadTrends() {
            const d = await safeFetch('/api/reports/trends?' + qs());
            if (!d) return;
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
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        async function refresh() {
            await Promise.all([loadCards(), loadInventory(), loadTrends()]);
        }

        // Filters
        document.getElementById('filter-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            refresh();
        });

        // Exports
        document.getElementById('btnExportPdf')?.addEventListener('click', () => window.open('/reports/export/pdf?' + qs(), '_blank'));
        document.getElementById('btnExportXlsx')?.addEventListener('click', () => window.open('/reports/export/xlsx?' + qs(), '_blank'));
        document.getElementById('btnExportCsv')?.addEventListener('click', () => window.open('/reports/export/csv?' + qs(), '_blank'));

        // Init
        window.addEventListener('DOMContentLoaded', async () => {
            await loadCategories();
            await refresh();
        });
    </script>
</body>

</html>