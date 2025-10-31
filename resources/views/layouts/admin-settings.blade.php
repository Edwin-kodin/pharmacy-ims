@extends('layouts.admin-master')

@section('title', 'Settings')
@section('page-title', 'System Settings')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 max-w-3xl mx-auto">
        <h2 class="text-lg sm:text-xl font-bold mb-1">Settings</h2>
        <p class="text-gray-600 text-sm sm:text-base">Update system preferences and admin profile.</p>

        <form class="mt-4 space-y-4">
            <!-- Row 1: Name & Email (stack on mobile, 2-col on md+) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="admin_name" class="block mb-1 text-sm text-gray-700">Admin Name</label>
                    <input
                        id="admin_name"
                        type="text"
                        class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 text-sm sm:text-base"
                        value="Admin User">
                </div>

                <div>
                    <label for="admin_email" class="block mb-1 text-sm text-gray-700">Email</label>
                    <input
                        id="admin_email"
                        type="email"
                        class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 text-sm sm:text-base"
                        value="admin@pharmacy.com">
                </div>
            </div>

            <!-- Row 2: Password -->
            <div>
                <label for="password" class="block mb-1 text-sm text-gray-700">Password</label>
                <div class="relative">
                    <input
                        id="password"
                        type="password"
                        placeholder="New Password"
                        class="w-full pr-24 px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 text-sm sm:text-base">
                    <button
                        type="button"
                        id="togglePwd"
                        class="absolute right-2 top-1/2 -translate-y-1/2 text-xs sm:text-sm px-2 py-1 rounded border border-gray-300 hover:bg-gray-50"
                        aria-pressed="false"
                        aria-label="Show password">
                        Show
                    </button>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-2 sm:justify-end pt-2">
                <button type="button" class="w-full sm:w-auto bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">Cancel</button>
                <button type="submit" class="w-full sm:w-auto bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Save Changes</button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
    // Show/Hide password toggle
    const pwd = document.getElementById('password');
    const toggle = document.getElementById('togglePwd');
    toggle?.addEventListener('click', () => {
        const isHidden = pwd.type === 'password';
        pwd.type = isHidden ? 'text' : 'password';
        toggle.textContent = isHidden ? 'Hide' : 'Show';
        toggle.setAttribute('aria-pressed', String(isHidden));
        toggle.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        pwd.focus({
            preventScroll: true
        });
    });
</script>
@endpush