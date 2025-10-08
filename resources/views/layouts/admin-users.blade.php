@extends('layouts.admin-master')

@section('title', 'Users & Roles')
@section('page-title', 'Users & Roles')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Manage Users</h2>
    <p class="text-gray-600">Add, edit, and manage roles for staff.</p>

    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 mt-4">
        @csrf
        <input name="name" placeholder="Name" class="border p-2 rounded" required>
        <input name="email" type="email" placeholder="Email" class="border p-2 rounded" required>
        <input name="password" type="password" placeholder="Password" class="border p-2 rounded" required>
        <input name="role" placeholder="Role" class="border p-2 rounded" required>
        <div class="md:col-span-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Save User</button>
        </div>
    </form>

    <table class="w-full mt-6 border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Role</th>
                <th class="p-2 border">Email</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user )
            <tr>
                <td class="p-2 border">{{$user->name}}</td>
                <td class="p-2 border">{{$user->role}}</td>
                <td class="p-2 border">{{$user->email}}</td>
                <td class="p-2 border">
                    <button class="bg-blue-500 text-white px-2 py-1 rounded">Edit</button>
                    <button class="bg-red-500 text-white px-2 py-1 rounded"><a href="{{ route('admin.users.destroy',$user->id) }}">Delete</a> </button>
                </td>
            </tr>
            @endforeach

        </tbody>
    </table>
</div>
@endsection