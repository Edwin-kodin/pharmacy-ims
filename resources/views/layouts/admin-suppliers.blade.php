@extends('layouts.admin-master')

@section('title', 'Suppliers')
@section('page-title', 'Suppliers')

@section('content')
<header class="flex justify-start items-center mb-6">
    <button
        type="button"
        onclick="openModal('addSupplierModal')"
        class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <i class="fa fa-plus mr-2"></i> Add New Supplier
    </button>
</header>

<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Suppliers</h2>
    <p class="text-gray-600">Manage supplier details and orders.</p>

    <table class="w-full mt-4 border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Contact</th>
                <th class="p-2 border">Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($suppliers as $S)
            <php?
                echo $S>
                </php>

                <tr>
                    <td class="p-2 border">{{ $S->name }}</td>
                    <td class="p-2 border">{{ $S->phone }}</td>
                    <td class="p-2 border">{{ $S->email }}</td>
                </tr>


                @endforeach

        </tbody>
    </table>
</div>


<div
    id="addSupplierModal"
    class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="addSupplierTitle"
    onclick="closeModal('addSupplierModal')">

    <div
        class="bg-white rounded-lg w-full max-w-xl p-6 shadow-xl"
        onclick="event.stopPropagation()">
        <div class="flex items-start justify-between mb-4">
            <h2 id="addSupplierTitle" class="text-xl font-bold">Add New Supplier</h2>
            <button
                type="button"
                class="text-gray-500 hover:text-gray-700"
                onclick="closeModal('addSupplierModal')"
                aria-label="Close">✕</button>
        </div>


        <form action="{{ route('admin.suppliers.store')}}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm text-gray-700 mb-1">Supplier Name</label>
                <input name="supplier_name" type="text" placeholder="Supplier Name" required
                    class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm text-gray-700 mb-1">Contact</label>
                    <input name="contact" type="tel" placeholder="+233..." required
                        class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400">
                </div>
                <div>
                    <label class="block text-sm text-gray-700 mb-1">Email</label>
                    <input name="email" type="email" placeholder="email@example.com" required
                        class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button"
                    onclick="closeModal('addSupplierModal')"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">
                    Cancel
                </button>
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');


        const firstInput = el.querySelector('input, select, textarea, button');
        if (firstInput) setTimeout(() => firstInput.focus(), 50);


        document.addEventListener('keydown', escHandler);
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        document.removeEventListener('keydown', escHandler);
    }

    function escHandler(e) {
        if (e.key === 'Escape') {
            closeModal('addSupplierModal');
        }
    }
</script>
@endpush