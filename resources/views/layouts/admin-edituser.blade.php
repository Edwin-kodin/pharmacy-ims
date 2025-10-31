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
        <form method="POST" action="{{ route('admin.users.edit.store') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @csrf
            <input type="hidden" value="{{ $user->id }}" name="userId">
            <div>
                <label for="name" class="block text-sm text-gray-700 mb-1">Name</label>
                <input id="name" name="name" placeholder="Name" required value="{{ $user->name }}"
                    class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-sm sm:text-base" />
            </div>

            <div>
                <label for="email" class="block text-sm text-gray-700 mb-1">Email</label>
                <input id="email" name="email" type="email" placeholder="Email" required value="{{ $user->email }}"
                    class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-sm sm:text-base" />
            </div>



            <div>
                <label for="role" class="block text-sm text-gray-700 mb-1">Role</label>
                <input id="role" name="role" placeholder="Role" required value="{{ $user->role }}"
                    class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-sm sm:text-base" />
            </div>

            <div class="sm:col-span-2 lg:col-span-4">
                <button class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Update User
                </button>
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