<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Pharmacy IMS - Reports</title>
</head>

<body class="bg-gray-100 min-h-screen font-sans">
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
    <main class="lg:ml-64 p-4 sm:p-6">
        <header class="mb-4 sm:mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Reports &amp; Analytics</h1>
            <p class="text-gray-600 text-sm sm:text-base">Generate insights and export reports for better inventory decisions.</p>
        </header>

        <!-- Reports Grid -->
        <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6">
            <!-- Stock Level -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition flex flex-col">
                <h2 class="text-lg font-semibold mb-1">📊 Stock Level Report</h2>
                <p class="text-sm text-gray-600">View available quantities, low stock &amp; out of stock items.</p>
                <div class="relative mt-3 h-56 sm:h-64 lg:h-72">
                    <canvas id="stockChart" class="absolute inset-0"></canvas>
                </div>
                <button class="mt-3 w-full sm:w-auto self-center bg-yellow-600 text-white px-3 py-1.5 rounded text-sm hover:bg-yellow-700">
                    Export CSV
                </button>
            </div>

            <!-- Inventory Valuation -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition flex flex-col">
                <h2 class="text-lg font-semibold mb-1">💰 Inventory Valuation</h2>
                <p class="text-sm text-gray-600">Total value of stock by cost or method (FIFO/LIFO).</p>
                <div class="relative mt-3 h-56 sm:h-64 lg:h-72">
                    <canvas id="valueChart" class="absolute inset-0"></canvas>
                </div>
                <button class="mt-3 w-full sm:w-auto self-center bg-green-600 text-white px-3 py-1.5 rounded text-sm hover:bg-green-700">
                    Export PDF
                </button>
            </div>

            <!-- Sales Report -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition flex flex-col">
                <h2 class="text-lg font-semibold mb-1">🛒 Sales Report</h2>
                <p class="text-sm text-gray-600">Track sales by product, category, or date.</p>
                <div class="relative mt-3 h-56 sm:h-64 lg:h-72">
                    <canvas id="salesChart" class="absolute inset-0"></canvas>
                </div>
                <button class="mt-3 w-full sm:w-auto self-center bg-indigo-600 text-white px-3 py-1.5 rounded text-sm hover:bg-indigo-700">
                    Export Excel
                </button>
            </div>

            <!-- Expiry Report -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <h2 class="text-lg font-semibold mb-1">⏰ Expiry Report</h2>
                <p class="text-sm text-gray-600">List products close to expiry or already expired.</p>
                <ul class="mt-3 text-sm list-disc pl-5 text-red-600">
                    <li>Amoxicillin - Expired</li>
                    <li>Ibuprofen - Expires Soon</li>
                </ul>
                <button class="mt-3 w-full sm:w-auto bg-red-600 text-white px-3 py-1.5 rounded text-sm hover:bg-red-700">
                    Export CSV
                </button>
            </div>

            <!-- Damaged/Lost Stock -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <h2 class="text-lg font-semibold mb-1">⚠️ Damaged/Lost Stock</h2>
                <p class="text-sm text-gray-600">Track wastage, theft, or damaged drugs.</p>
                <div class="relative mt-3 h-56 sm:h-64 lg:h-72">
                    <canvas id="damageChart" class="absolute inset-0"></canvas>
                </div>
                <button class="mt-3 w-full sm:w-auto bg-yellow-600 text-white px-3 py-1.5 rounded text-sm hover:bg-yellow-700">
                    Export PDF
                </button>
            </div>

            <!-- Supplier Performance -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <h2 class="text-lg font-semibold mb-1">🚚 Supplier Performance</h2>
                <p class="text-sm text-gray-600">Evaluate suppliers on delivery &amp; cost efficiency.</p>
                <div class="relative mt-3 h-56 sm:h-64 lg:h-72">
                    <canvas id="supplierChart" class="absolute inset-0"></canvas>
                </div>
                <button class="mt-3 w-full sm:w-auto bg-purple-600 text-white px-3 py-1.5 rounded text-sm hover:bg-purple-700">
                    Export Excel
                </button>
            </div>
        </section>
    </main>

    <!-- Scripts -->
    <script>
        // Sidebar controls (mobile)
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

        // Charts (fluid via maintainAspectRatio:false + fixed-height wrappers)
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof Chart === 'undefined') return;

            // Stock
            new Chart(document.getElementById('stockChart'), {
                type: 'pie',
                data: {
                    labels: ['In Stock', 'Low Stock', 'Out of Stock'],
                    datasets: [{
                        data: [350, 45, 12],
                        backgroundColor: ['#22c55e', '#facc15', '#ef4444']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Inventory Valuation
            new Chart(document.getElementById('valueChart'), {
                type: 'bar',
                data: {
                    labels: ['FIFO', 'LIFO', 'Weighted Avg'],
                    datasets: [{
                        data: [12000, 11000, 11500],
                        backgroundColor: '#3b82f6'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Sales
            new Chart(document.getElementById('salesChart'), {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr'],
                    datasets: [{
                        label: 'Sales (₵)',
                        data: [5000, 7000, 6500, 9000],
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99,102,241,.08)',
                        fill: true,
                        tension: .3,
                        pointRadius: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Damaged/Lost
            new Chart(document.getElementById('damageChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Damaged', 'Lost'],
                    datasets: [{
                        data: [5, 2],
                        backgroundColor: ['#f59e0b', '#ef4444']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Supplier Performance
            new Chart(document.getElementById('supplierChart'), {
                type: 'bar',
                data: {
                    labels: ['Supplier A', 'Supplier B', 'Supplier C'],
                    datasets: [{
                        label: 'On-time %',
                        data: [95, 88, 76],
                        backgroundColor: '#8b5cf6'
                    }]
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
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        });
    </script>
</body>

</html>