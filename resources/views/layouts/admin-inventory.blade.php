@extends('layouts.admin-master')

@section('title', 'Inventory')
@section('page-title', 'Inventory Management')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <header class="flex items-center justify-between gap-3 mb-4 sm:mb-6">
        <button
            type="button"
            onclick="openModal('addProductModal')"
            class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 sm:py-2.5 rounded-lg shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <i class="fa fa-plus"></i>
            <span class="text-sm sm:text-base">Add New Drug</span>
        </button>
    </header>

    {{-- Card container --}}
    <div class="bg-white p-4 sm:p-6 rounded-lg shadow border border-gray-100">
        <h2 class="text-lg sm:text-xl font-bold mb-1 sm:mb-2">Medicine Inventory</h2>
        <p class="text-gray-600 text-sm sm:text-base">Track medicines, stock levels, and expiry dates.</p>

        {{-- Responsive table wrapper --}}
        <div class="mt-4 -mx-4 sm:mx-0 overflow-x-auto">
            <div class="inline-block min-w-full align-middle">
                <table class="min-w-[720px] md:min-w-full table-auto border-collapse text-xs sm:text-sm">
                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr class="text-left">
                            <th class="p-2 border w-12">#</th>
                            <th class="p-2 border">Medicine</th>

                            {{-- Hide some columns on phones for breathing room --}}
                            <th class="p-2 border hidden sm:table-cell">Category</th>
                            <th class="p-2 border hidden md:table-cell">Supplier</th>
                            <th class="p-2 border hidden lg:table-cell">Batch No.</th>
                            <th class="p-2 border hidden lg:table-cell">Mfg Date</th>
                            <th class="p-2 border hidden sm:table-cell">Expiry Date</th>

                            <th class="p-2 border text-right">Stock</th>
                            <th class="p-2 border text-right hidden sm:table-cell">Cost (₵)</th>
                            <th class="p-2 border text-right">Price (₵)</th>
                            <th class="p-2 border">Status</th>
                            <th class="p-2 border text-center w-24">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @foreach($drugs as $drug)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-2 whitespace-nowrap">{{ $drug->id }}</td>
                            <td class="border p-2 font-medium">{{ $drug->drug_name }}</td>

                            <td class="border p-2 hidden sm:table-cell">{{ $drug->category }}</td>
                            <td class="border p-2 hidden md:table-cell">{{ $drug->supplier }}</td>
                            <td class="border p-2 hidden lg:table-cell">{{ $drug->batch_no }}</td>
                            <td class="border p-2 hidden lg:table-cell">{{ $drug->manufacturing_date }}</td>
                            <td class="border p-2 hidden sm:table-cell">{{ $drug->expiry_date }}</td>

                            <td class="border p-2 text-right">{{ $drug->stock_quantity }}</td>
                            <td class="border p-2 text-right hidden sm:table-cell">{{ $drug->cost_price }}</td>
                            <td class="border p-2 text-right">{{ $drug->selling_price }}</td>

                            <td class="border p-2">
                                @php
                                $isExpired = isset($drug->expiry_date) && \Carbon\Carbon::parse($drug->expiry_date)->isPast();
                                $lowStock = isset($drug->stock_quantity) && $drug->stock_quantity <= 5;
                                    @endphp
                                    @if($isExpired)
                                    <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">Expired</span>
                                    @elseif($lowStock)
                                    <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded">Low</span>
                                    @else
                                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">In Stock</span>
                                    @endif
                            </td>

                            <td class="border p-2 text-center">
                                <div class="inline-flex items-center gap-3">
                                    <button class="text-blue-600 hover:underline" title="Edit">
                                        <i class="fa fa-pen" aria-hidden="true"></i>
                                        <span class="sr-only">Edit</span>
                                    </button>
                                    <a href="{{ route('admin.inventory.destroy', $drug->id) }}"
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
        </div>
    </div>
</div>

{{-- Modal --}}
<div
    id="addProductModal"
    class="hidden fixed inset-0 z-50 bg-black/50 flex-1 items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="addDrugTitle"
    onclick="closeModal('addProductModal')">

    {{-- Modal box --}}
    <div
        class="bg-white rounded-lg w-full max-w-2xl p-4 sm:p-6 shadow-xl max-h-[90vh] overflow-y-auto"
        onclick="event.stopPropagation()">
        <div class="flex items-start justify-between mb-4">
            <h2 id="addDrugTitle" class="text-lg sm:text-xl font-bold">Add New Drug</h2>
            <button
                type="button"
                class="text-gray-500 hover:text-gray-700 p-1"
                onclick="closeModal('addProductModal')"
                aria-label="Close">
                ✕
            </button>
        </div>

        <form action="{{ route('admin.inventory.store') }}" method="post" class="space-y-3">
            @csrf

            <input name="drug_name" type="text" placeholder="Drug Name" class="border p-2 rounded w-full">
            <input name="category" type="text" placeholder="Category" class="border p-2 rounded w-full">



            <input name="supplier" type="text" placeholder="Supplier" class="border p-2 rounded w-full">


            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <input name="manufacturing_date" type="date" class="border p-2 rounded w-full">
                <input name="expiry_date" type="date" class="border p-2 rounded w-full">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <input name="cost_price" type="number" step="0.01" placeholder="Cost Price (₵)" class="border p-2 rounded w-full">
                <input name="selling_price" type="number" step="0.01" placeholder="Selling Price (₵)" class="border p-2 rounded w-full">
            </div>

            <input name="stock_quantity" type="number" placeholder="Stock Quantity" class="border p-2 rounded w-full">

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2">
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