<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>@yield('title', 'Pharmacy Admin')</title>
</head>

<body class="flex bg-gray-100 min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-blue-700 text-white flex flex-col">
        <div class="px-6 py-4 text-2xl font-bold border-b border-blue-600">Pharmacy IMS</div>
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
    <main class="flex-1 p-6">
        <!-- Topbar -->
        <header class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>

        </header>

        @yield('content')
    </main>
    @stack('scripts')
</body>

</html>