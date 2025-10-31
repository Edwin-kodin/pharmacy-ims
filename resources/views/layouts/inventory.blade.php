<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <title>Pharmacy Inventory</title>
</head>

<body class="bg-gray-100 min-h-screen">
    <!-- Mobile top bar -->
    <div class="lg:hidden sticky top-0 z-40 bg-blue-700 text-white">
        <div class="flex items-center justify-between px-4 py-3">
            <button id="openSidebar" class="p-2 -ml-2 rounded hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-white/60" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="text-lg font-semibold">Pharmacy IMS</div>
            <span class="w-5"></span>
        </div>
    </div>

    <!-- Backdrop for mobile off-canvas -->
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
            <a href="/inventory" class="block py-2 px-3 rounded bg-blue-600">Inventory</a>
            <a href="/reports" class="block py-2 px-3 rounded hover:bg-blue-600">Reports</a>
            <a href="/settings" class="block py-2 px-3 rounded hover:bg-blue-600">Settings</a>
        </nav>
        <a href="/" class="m-4 py-2 px-4 bg-red-500 text-center rounded hover:bg-red-600">Logout</a>
    </aside>

    <!-- Main -->
    <main class="lg:ml-64 p-4 sm:p-6">
        <!-- Topbar (desktop) -->
        <header class="hidden lg:flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Inventory</h1>
            <button onclick="openModal('addProductModal')"
                class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
                <i class="fa fa-plus mr-2"></i> Add New Drug
            </button>
        </header>

        <!-- Topbar (mobile button) -->
        <div class="lg:hidden mb-4">
            <button onclick="openModal('addProductModal')"
                class="w-full bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
                <i class="fa fa-plus mr-2"></i> Add New Drug
            </button>
        </div>

        <!-- Inventory Table -->
        <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
            <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-2">All Medicines</h2>
            <div class="text-gray-600 text-sm sm:text-base">Browse and manage stock, pricing, and expiry dates.</div>

            <div class="mt-4 -mx-4 sm:mx-0 overflow-x-auto">
                <table class="min-w-[960px] md:min-w-full w-full border-collapse border border-gray-200 text-xs sm:text-sm">
                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr>
                            <th class="border p-2 text-left">#</th>
                            <th class="border p-2 text-left">Drug Name</th>
                            <th class="border p-2 text-left hidden sm:table-cell">Category</th>
                            <th class="border p-2 text-left hidden md:table-cell">Supplier</th>
                            <th class="border p-2 text-left hidden lg:table-cell">Batch No.</th>
                            <th class="border p-2 text-left hidden lg:table-cell">Mfg Date</th>
                            <th class="border p-2 text-left hidden sm:table-cell">Expiry Date</th>
                            <th class="border p-2 text-right">Stock</th>
                            <th class="border p-2 text-right hidden sm:table-cell">Cost Price (₵)</th>
                            <th class="border p-2 text-right">Selling Price (₵)</th>
                            <th class="border p-2 text-left">Status</th>
                            <th class="border p-2 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($drugs as $drug)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-2">{{ $drug->id }}</td>
                            <td class="border p-2 font-medium">{{ $drug->drug_name }}</td>
                            <td class="border p-2 hidden sm:table-cell">{{ $drug->category }}</td>
                            <td class="border p-2 hidden md:table-cell">{{ $drug->supplier }}</td>
                            <td class="border p-2 hidden lg:table-cell">{{ $drug->batch_no }}</td>
                            <td class="border p-2 hidden lg:table-cell whitespace-nowrap">{{ $drug->manufacturing_date }}</td>
                            <td class="border p-2 hidden sm:table-cell whitespace-nowrap">{{ $drug->expiry_date }}</td>
                            <td class="border p-2 text-right">{{ $drug->stock_quantity }}</td>
                            <td class="border p-2 text-right hidden sm:table-cell">{{ $drug->cost_price }}</td>
                            <td class="border p-2 text-right">{{ $drug->selling_price }}</td>
                            <td class="border p-2">
                                <span class="px-2 py-1 text-[11px] sm:text-xs bg-green-100 text-green-700 rounded">In Stock</span>
                            </td>
                            <td class="border p-2 text-center">
                                <div class="flex flex-col xs:flex-row items-center justify-center gap-2">
                                    <button class="text-blue-600 hover:underline" title="Edit">
                                        <i class="fa fa-pen"></i><span class="sr-only"> Edit</span>
                                    </button>
                                    <a href="{{ route('public.destroy', $drug->id) }}"
                                        class="inline-block text-center bg-red-600 text-white px-3 py-1.5 rounded hover:bg-red-700">
                                        Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Analytics (Reports Placeholder) -->
        <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Reports & Analytics</h2>
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6">
                <div class="bg-gray-50 p-4 rounded shadow text-center">📊 Stock Movement Report (Inflow vs Outflow)</div>
                <div class="bg-gray-50 p-4 rounded shadow text-center">⏰ Expiry Alerts (Near-expiry &amp; Expired Drugs)</div>
            </div>
        </section>
    </main>

    <!-- Add Product Modal -->
    <div id="addProductModal"
        class="hidden fixed inset-0 z-50 bg-black/50 flex-1 items-center justify-center p-4"
        role="dialog" aria-modal="true" aria-labelledby="addDrugTitle"
        onclick="closeModal('addProductModal')">
        <div class="bg-white rounded-lg w-full max-w-2xl p-4 sm:p-6 shadow-xl max-h-[90vh] overflow-y-auto"
            onclick="event.stopPropagation()">
            <h2 id="addDrugTitle" class="text-lg sm:text-xl font-bold mb-4">Add New Drug</h2>
            <form action="{{ route('store-drug') }}" method="post" class="space-y-3">
                @csrf


                <input name="drug_name" type="text" placeholder="Drug Name" class="w-full border p-2 rounded">
                <input name="category" type="text" placeholder="Category" class="w-full border p-2 rounded">



                <input name="supplier" type="text" placeholder="Supplier" class="w-full border p-2 rounded">
                <input name="batch_no" type="text" placeholder="Batch No." class="w-full border p-2 rounded">


                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input name="manufacturing_date" type="date" class="border p-2 rounded">
                    <input name="expiry_date" type="date" class="border p-2 rounded">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input name="cost_price" type="number" step="0.01" placeholder="Cost Price (₵)" class="border p-2 rounded">
                    <input name="selling_price" type="number" step="0.01" placeholder="Selling Price (₵)" class="border p-2 rounded">
                </div>

                <input name="stock_quantity" type="number" placeholder="Stock Quantity" class="w-full border p-2 rounded">

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('addProductModal')"
                        class="w-full sm:w-auto bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">Cancel</button>
                    <button type="submit"
                        class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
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
            if (e.key === 'Escape') {
                closeSidebarFn();
                closeModal('addProductModal');
            }
        });

        // Modal helpers
        function openModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.remove('hidden');
            const first = el.querySelector('input, select, textarea, button');
            if (first) setTimeout(() => first.focus(), 50);
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.add('hidden');
        }
    </script>
</body>

</html>