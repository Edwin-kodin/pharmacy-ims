<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <title>Pharmacy Inventory Dashboard</title>
</head>

<body class="bg-gray-100 min-h-screen">
    <!-- Mobile top bar -->
    <div class="lg:hidden sticky top-0 z-40 bg-blue-700 text-white">
        <div class="flex items-center justify-between px-4 py-3">
            <button id="openSidebar" class="p-2 -ml-2 rounded hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-white/60" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="text-lg font-semibold">Pharmacy IMS</div>
            <a href="{{ route('admin.login') }}" class="flex items-center gap-2">
                <span class="text-white/90 text-sm">Hello, Admin</span>
                <img src="https://i.pinimg.com/736x/7b/8c/d8/7b8cd8b068e4b9f80b4bcf0928d7d499.jpg" alt="User" class="w-8 h-8 rounded-full border border-white/30" />
            </a>
        </div>
    </div>

    <!-- Backdrop for mobile off-canvas -->
    <div id="backdrop" class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 z-50 h-full w-64 bg-blue-700 text-white flex flex-col transform -translate-x-full transition-transform duration-300 lg:translate-x-0">
        <div class="px-6 py-4 text-2xl font-bold border-b border-blue-600 flex items-center justify-between">
            <span>Pharmacy IMS</span>
            <button id="closeSidebar" class="lg:hidden p-2 rounded hover:bg-blue-600" aria-label="Close menu">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <nav class="flex-1 px-5 py-6 space-y-3 overflow-y-auto">
            <a href="/dashboard" class="block py-2 px-3 rounded bg-blue-600">Dashboard</a>
            <a href="/inventory" class="block py-2 px-3 rounded hover:bg-blue-600">Inventory</a>
            <a href="/reports" class="block py-2 px-3 rounded hover:bg-blue-600">Reports</a>
            <a href="/settings" class="block py-2 px-3 rounded hover:bg-blue-600">Settings</a>
        </nav>
        <a href="/" class="m-4 py-2 px-4 bg-red-500 text-center rounded hover:bg-red-600">Logout</a>
    </aside>

    <!-- Main -->
    <main class="lg:ml-64 p-4 sm:p-6">
        <header class="hidden lg:flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.login') }}" class="text-gray-700 hover:underline">Hello, Admin</a>
                <img src="https://i.pinimg.com/736x/7b/8c/d8/7b8cd8b068e4b9f80b4bcf0928d7d499.jpg" alt="User" class="w-10 h-10 rounded-full border" />
            </div>
        </header>

        <!-- Cards -->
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

        <!-- Charts -->
        <section class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6 mb-6">
            <div class="bg-white p-4 sm:p-6 rounded shadow">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Stock Overview</h2>
                <div class="relative h-64 sm:h-72 lg:h-80">
                    <canvas id="stockChart" class="absolute inset-0"></canvas>
                </div>
            </div>
            <div class="bg-white p-4 sm:p-6 rounded shadow">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Category Distribution</h2>
                <div class="relative h-64 sm:h-72 lg:h-80">
                    <canvas id="categoryChart" class="absolute inset-0"></canvas>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6 mb-6">
            <div class="bg-white p-4 sm:p-6 rounded shadow">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Sales Overview</h2>
                <div class="relative h-64 sm:h-72 lg:h-80">
                    <canvas id="salesChart" class="absolute inset-0"></canvas>
                </div>
            </div>
            <div class="bg-white p-4 sm:p-6 rounded shadow">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Purchases Overview</h2>
                <div class="relative h-64 sm:h-72 lg:h-80">
                    <canvas id="purchaseChart" class="absolute inset-0"></canvas>
                </div>
            </div>
        </section>

        <!-- Top-selling + Notifications -->
        <section class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6 mb-6">
            <div class="bg-white p-4 sm:p-6 rounded shadow">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Top-Selling Products</h2>
                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <table class="min-w-[560px] sm:min-w-full border-collapse border border-gray-200 text-xs sm:text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-2 text-left">Drug</th>
                                <th class="border p-2 text-left">Category</th>
                                <th class="border p-2 text-right">Sold</th>
                            </tr>
                        </thead>
                        <tbody id="top-products-body"></tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white p-4 sm:p-6 rounded shadow">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">System Notifications</h2>
                <ul id="notifications" class="space-y-3 text-sm text-gray-700">
                    <!-- filled by JS -->
                </ul>
            </div>
        </section>
    </main>

    <!-- Scripts -->
    <script defer src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Sidebar controls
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

        // Money format
        const GHC = v => '₵' + Number(v ?? 0).toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        // Helper: safeFetch + chart factory
        const safeFetch = (url) =>
            fetch(url).then(r => (r.ok ? r.json() : null)).catch(() => null);

        const makeChart = (canvasId, cfg) => {
            const ctx = document.getElementById(canvasId)?.getContext('2d');
            if (!ctx || typeof Chart === 'undefined') return;
            return new Chart(ctx, {
                type: cfg.type,
                data: cfg.data,
                options: Object.assign({
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: cfg.legend ?? true
                        }
                    },
                    scales: cfg.scales
                }, cfg.options || {})
            });
        };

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
                            maxRotation: 25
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
            tb.innerHTML = rows.map(r => `
        <tr>
          <td class="border p-2">${r.drug}</td>
          <td class="border p-2">${r.category}</td>
          <td class="border p-2 text-right">${r.sold}</td>
        </tr>
      `).join('');
        });

        // Notifications
        safeFetch('/api/dashboard/notifications').then(n => {
            if (!n) return;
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