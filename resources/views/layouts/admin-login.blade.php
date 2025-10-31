<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Login</title>
</head>

<body class="bg-gray-100 min-h-svh">
    <main class="container mx-auto px-4 sm:px-6 py-6 sm:py-10">
        <!-- Card -->
        <div class="mx-auto w-full max-w-sm sm:max-w-md md:max-w-3xl lg:max-w-4xl">
            <div class="grid grid-cols-1 md:grid-cols-2 overflow-hidden rounded-2xl shadow-md bg-white">

                <!-- Left brand / illustration (hidden on phones) -->
                <aside class="hidden md:flex flex-col justify-between bg-blue-600 text-white p-8">
                    <div>
                        <h1 class="text-2xl font-bold">Pharmacy IMS</h1>
                        <p class="mt-2 text-white/90">Secure admin access to your inventory system.</p>
                    </div>
                    <ul class="mt-8 space-y-3 text-sm text-white/90">
                        <li>• Role-based access</li>
                        <li>• Encrypted sessions</li>
                        <li>• Fast inventory updates</li>
                    </ul>
                    <p class="mt-10 text-xs text-white/80">© {{ date('Y') }} Pharmacy IMS</p>
                </aside>

                <!-- Right: form -->
                <section class="p-6 sm:p-8">
                    <h2 class="text-xl sm:text-2xl font-bold mb-2 text-center md:text-left">Admin Login</h2>
                    <p class="text-gray-500 text-sm mb-6 text-center md:text-left">Use your admin credentials to continue.</p>

                    @if(session('error'))
                    <div role="alert" aria-live="polite" class="bg-red-50 text-red-700 border border-red-200 rounded px-3 py-2 mb-4 text-sm">
                        {{ session('error') }}
                    </div>
                    @endif
                    @if(session('success'))
                    <div role="alert" aria-live="polite" class="bg-green-50 text-green-700 border border-green-200 rounded px-3 py-2 mb-4 text-sm">
                        {{ session('success') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="username" class="block text-gray-700 mb-1 text-sm">Admin Name</label>
                            <input
                                id="username"
                                name="username"
                                type="text"
                                autocomplete="username"
                                required
                                class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-sm sm:text-base" />
                        </div>

                        <div>
                            <label for="password" class="block text-gray-700 mb-1 text-sm">Password</label>
                            <div class="relative">
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                    class="w-full pr-20 px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-sm sm:text-base" />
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

                        <div class="flex items-center justify-between text-sm">
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="text-gray-700">Remember me</span>
                            </label>
                            <a href="#" class="text-blue-600 hover:underline">Forgot password?</a>
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-blue-600 text-white py-2.5 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 text-sm sm:text-base">
                            Login
                        </button>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <script>
        // Show/Hide password
        const pwd = document.getElementById('password');
        const toggle = document.getElementById('togglePwd');
        toggle?.addEventListener('click', () => {
            const isHidden = pwd.type === 'password';
            pwd.type = isHidden ? 'text' : 'password';
            toggle.textContent = isHidden ? 'Hide' : 'Show';
            toggle.setAttribute('aria-pressed', String(isHidden));
            toggle.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
            // Keep focus on the input for better UX
            pwd.focus({
                preventScroll: true
            });
        });
    </script>
</body>

</html>