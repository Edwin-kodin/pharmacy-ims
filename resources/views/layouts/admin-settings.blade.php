@extends('layouts.admin-master')

@section('title', 'Settings')
@section('page-title', 'System Settings')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Settings</h2>
    <p class="text-gray-600">Update system preferences and admin profile.</p>

    <form class="mt-4 space-y-4">
        <div>
            <label class="block mb-1">Admin Name:</label>
            <input type="text" class="w-full border p-2 rounded" value="Admin User">
        </div>

        <div>
            <label class="block mb-1">Email:</label>
            <input type="email" class="w-full border p-2 rounded" value="admin@pharmacy.com">
        </div>

        <div>
            <label class="block mb-1">Password:</label>
            <input type="password" class="w-full border p-2 rounded" placeholder="New Password">
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Save Changes</button>
    </form>
</div>
@endsection