@extends('layouts.admin-master')

@section('title', 'Suppliers')
@section('page-title', 'Suppliers')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <header class="flex justify-start items-center mb-4 sm:mb-6">
        <button
            type="button"
            onclick="openModal('addSupplierModal')"
            class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 sm:py-2.5 rounded-lg shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <i class="fa fa-plus"></i>
            <span class="text-sm sm:text-base">Add New Supplier</span>
        </button>
    </header>

    {{-- Table card --}}
    <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-lg sm:text-xl font-bold mb-1">Suppliers</h2>
        <p class="text-gray-600 text-sm sm:text-base">Manage supplier details and orders.</p>

        <div class="mt-4 -mx-4 sm:mx-0 overflow-x-auto">
            <table class="min-w-[560px] md:min-w-full w-full border-collapse border border-gray-200 text-xs sm:text-sm">
                <thead class="bg-gray-100">
                    <tr class="text-left">
                        <th class="p-2 border">Name</th>
                        <th class="p-2 border">Contact</th>
                        <th class="p-2 border hidden sm:table-cell">Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suppliers as $S)
                    <tr class="hover:bg-gray-50">
                        <td class="p-2 border font-medium">{{ $S->name }}</td>
                        <td class="p-2 border whitespace-nowrap">{{ $S->phone }}</td>
                        <td class="p-2 border hidden sm:table-cell break-all">{{ $S->email }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Modal --}}
<div
    id="addSupplierModal"
    class="hidden fixed inset-0 z-50 bg-black/50 flex-1 items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="addSupplierTitle"
    onclick="closeModal('addSupplierModal')">

    <div
        class="bg-white rounded-lg w-full max-w-xl p-4 sm:p-6 shadow-xl max-h-[90vh] overflow-y-auto"
        onclick="event.stopPropagation()">
        <div class="flex items-start justify-between mb-4">
            <h2 id="addSupplierTitle" class="text-lg sm:text-xl font-bold">Add New Supplier</h2>
            <button
                type="button"
                class="text-gray-500 hover:text-gray-700 p-1"
                onclick="closeModal('addSupplierModal')"
                aria-label="Close">✕</button>
        </div>

        <form action="{{ route('admin.suppliers.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm text-gray-700 mb-1">Supplier Name</label>
                <input name="supplier_name" type="text" placeholder="Supplier Name" required
                    class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm text-gray-700 mb-1">Contact</label>
                    <input name="contact" type="tel" placeholder="+233..." required
                        class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-sm text-gray-700 mb-1">Email</label>
                    <input name="email" type="email" placeholder="email@example.com" required
                        class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2">
                <button type="button"
                    onclick="closeModal('addSupplierModal')"
                    class="w-full sm:w-auto bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">
                    Cancel
                </button>
                <button type="submit"
                    class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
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
        if (e.key === 'Escape') closeModal('addSupplierModal');
    }
</script>
@endpush