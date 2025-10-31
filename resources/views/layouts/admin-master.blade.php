<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>@yield('title', 'Pharmacy Admin')</title>
</head>

<body class="bg-gray-100 min-h-screen">
    <!-- Mobile top bar -->
    <div class="lg:hidden sticky top-0 z-40 bg-blue-700 text-white">
        <div class="flex items-center justify-between px-4 py-3">
            <button id="openSidebar" class="p-2 -ml-2 rounded hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-white/60" aria-label="Open menu">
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
        class="fixed top-0 left-0 z-50 h-full w-64 bg-blue-700 text-white flex flex-col transform -translate-x-full transition-transform duration-300 lg:translate-x-0">
        <div class="px-6 py-4 text-2xl font-bold border-b border-blue-600 flex items-center justify-between">
            <span>Pharmacy IMS</span>
            <button id="closeSidebar" class="lg:hidden p-2 rounded hover:bg-blue-600" aria-label="Close menu">
                ✕
            </button>
        </div>
        <nav class="flex-1 px-5 py-6 space-y-3 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="block py-2 px-3 rounded hover:bg-blue-600">Dashboard</a>
            <a href="{{ route('admin.users') }}" class="block py-2 px-3 rounded hover:bg-blue-600">Users & Roles</a>
            <a href="{{ route('admin.inventory') }}" class="block py-2 px-3 rounded hover:bg-blue-600">Inventory</a>
            <a href="{{ route('admin.sales') }}" class="block py-2 px-3 rounded hover:bg-blue-600">Sales</a>
            <a href="{{ route('admin.reports') }}" class="block py-2 px-3 rounded hover:bg-blue-600">Reports</a>
            <a href="{{ route('admin.suppliers') }}" class="block py-2 px-3 rounded hover:bg-blue-600">Suppliers</a>
            <a href="{{ route('admin.settings') }}" class="block py-2 px-3 rounded hover:bg-blue-600">Settings</a>
        </nav>
        <a href="{{ route('admin.logout') }}" class="m-4 py-2 px-4 bg-red-500 text-center rounded hover:bg-red-600">Logout</a>
    </aside>

    <!-- Main -->
    <main class="lg:ml-64 p-4 sm:p-6">
        <!-- Topbar -->
        <header class="hidden lg:flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
        </header>

        @yield('content')
    </main>

    <!-- Sidebar JS -->
    <script>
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
    </script>

    @stack('scripts')
</body>

</html>