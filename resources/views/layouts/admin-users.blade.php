@extends('layouts.admin-master')

@section('title', 'Users & Roles')
@section('page-title', 'Users & Roles')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-lg sm:text-xl font-bold mb-1">Manage Users</h2>
        <p class="text-gray-600 text-sm sm:text-base">Add, edit, and manage roles for staff.</p>

        @if(session('success'))
        <div role="alert" aria-live="polite" class="bg-green-50 text-green-700 border border-green-200 rounded px-3 py-2 mt-4 text-sm">
            {{ session('success') }}
        </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('admin.users.store') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @csrf

            <div>
                <label for="name" class="block text-sm text-gray-700 mb-1">Name</label>
                <input id="name" name="name" placeholder="Name" required
                    class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-sm sm:text-base" />
            </div>

            <div>
                <label for="email" class="block text-sm text-gray-700 mb-1">Email</label>
                <input id="email" name="email" type="email" placeholder="Email" required
                    class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-sm sm:text-base" />
            </div>

            <div>
                <label for="password" class="block text-sm text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <input id="password" name="password" type="password" placeholder="Password" required
                        class="w-full pr-24 px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-sm sm:text-base" />
                    <button type="button" id="togglePwd"
                        class="absolute right-2 top-1/2 -translate-y-1/2 text-xs sm:text-sm px-2 py-1 rounded border border-gray-300 hover:bg-gray-50"
                        aria-pressed="false" aria-label="Show password">
                        Show
                    </button>
                </div>
            </div>

            <div>
                <label for="role" class="block text-sm text-gray-700 mb-1">Role</label>
                <input id="role" name="role" placeholder="Role" required
                    class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-sm sm:text-base" />
            </div>

            <div class="sm:col-span-2 lg:col-span-4">
                <button class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Save User
                </button>
            </div>
        </form>

        {{-- Table --}}
        <div class="mt-6 -mx-4 sm:mx-0 overflow-x-auto">
            <table class="min-w-[720px] md:min-w-full w-full border-collapse border border-gray-200 text-xs sm:text-sm">
                <thead class="bg-gray-100 sticky top-0 z-10">
                    <tr class="text-left">
                        <th class="p-2 border">Name</th>
                        <th class="p-2 border">Role</th>
                        <th class="p-2 border hidden sm:table-cell">Email</th>
                        <th class="p-2 border w-40 sm:w-48">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="p-2 border font-medium">{{ $user->name }}</td>
                        <td class="p-2 border">{{ $user->role }}</td>
                        <td class="p-2 border hidden sm:table-cell break-all">{{ $user->email }}</td>
                        <td class="p-2 border">
                            <div class="flex flex-col xs:flex-row gap-2">
                                <a href="{{ route('admin.users.edit', $user->id ?? null) }}"
                                    class="inline-block text-center bg-blue-600 text-white px-3 py-1.5 rounded hover:bg-blue-700">
                                    Edit
                                </a>

                                <a href="{{ route('admin.users.destroy', $user->id) }}"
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