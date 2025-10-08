@extends('layouts.admin-master')

@section('title', 'Inventory')
@section('page-title', 'Inventory Management')

@section('content')
<header class="flex items-center mb-6">
    <!-- Top-left trigger button -->
    <button
        type="button"
        onclick="openModal('addProductModal')"
        class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <i class="fa fa-plus mr-2"></i> Add New Drug
    </button>
</header>

<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Medicine Inventory</h2>
    <p class="text-gray-600">Track medicines, stock levels, and expiry dates.</p>

    <table class="w-full mt-4 border-collapse text-sm">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2 border">#</th>
                <th class="p-2 border">Medicine</th>
                <th class="p-2 border">Category</th>
                <th class="p-2 border">Supplier</th>
                <th class="p-2 border">Batch No.</th>
                <th class="p-2 border">Mfg Date</th>
                <th class="p-2 border">Expiry Date</th>
                <th class="p-2 border">Stock</th>
                <th class="p-2 border">Cost (₵)</th>
                <th class="p-2 border">Price (₵)</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($drugs as $drug)
            <php?
                echo $drug;>
                </php>

                <tr>
                    <td class="border p-2">{{ $drug->id }}</td>
                    <td class="border p-2">{{$drug->drug_name }}</td>
                    <td class="border p-2">{{$drug->category}}</td>
                    <td class="border p-2">{{$drug->supplier }}</td>
                    <td class="border p-2">{{$drug->batch_no}}</td>
                    <td class="border p-2">{{$drug->manufacturing_date}}</td>
                    <td class="border p-2">{{$drug->expiry_date}}</td>
                    <td class="border p-2">{{$drug->stock_quantity}}</td>
                    <td class="border p-2">{{$drug->cost_price}}</td>
                    <td class="border p-2">{{$drug->selling_price}}</td>

                    <td class="border p-2">
                        <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">In Stock</span>
                    </td>
                    <td class="border p-2 text-center space-x-2">
                        <button class="text-blue-600 hover:underline"><i class="fa fa-pen"></i></button>
                        <button class="text-red-600 hover:underline"><i class="fa fa-trash"></i></button>

                    </td>
                </tr>
                @endforeach

        </tbody>
    </table>
</div>

<!-- Modal -->
<div
    id="addProductModal"
    class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="addDrugTitle"
    onclick="closeModal('addProductModal')">
    <!-- Modal box (stop outside-close when clicking inside) -->
    <div
        class="bg-white rounded-lg w-full max-w-2xl p-6 shadow-xl"
        onclick="event.stopPropagation()">
        <div class="flex items-start justify-between mb-4">
            <h2 id="addDrugTitle" class="text-xl font-bold">Add New Drug</h2>
            <button
                type="button"
                class="text-gray-500 hover:text-gray-700"
                onclick="closeModal('addProductModal')"
                aria-label="Close">
                ✕
            </button>
        </div>

        <form action="{{ route('admin.inventory') }}" method="post" class="space-y-3">
            @csrf


            <input name="drug_name" type="text" placeholder="Drug Name" class="border p-2 rounded w-full">
            <input name="category" type="text" placeholder="Category" class="border p-2 rounded w-full">



            <input name="supplier" type="text" placeholder="Supplier" class="border p-2 rounded w-full">
            <input name="batch_no" type="text" placeholder="Batch No." class="border p-2 rounded w-full">


            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <input name="manufacturing_date" type="date" class="border p-2 rounded w-full">
                <input name="expiry_date" type="date" class="border p-2 rounded w-full">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <input name="cost_price" type="number" step="0.01" placeholder="Cost Price (₵)" class="border p-2 rounded w-full">
                <input name="selling_price" type="number" step="0.01" placeholder="Selling Price (₵)" class="border p-2 rounded w-full">
            </div>

            <input name="stock_quantity" type="number" placeholder="Stock Quantity" class="border p-2 rounded w-full">

            <div class="flex justify-end gap-2 pt-2">
                <button type="button"
                    onclick="closeModal('addProductModal')"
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
        // focus the first focusable input for better UX
        const firstInput = el.querySelector('input, select, textarea, button');
        if (firstInput) setTimeout(() => firstInput.focus(), 50);
        // enable ESC to close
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
            closeModal('addProductModal');
        }
    }
</script>
@endpush