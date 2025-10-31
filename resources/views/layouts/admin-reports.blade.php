@extends('layouts.admin-master')

@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
  {{-- Filters --}}
  <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
    <h2 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4">Filter Reports</h2>
    <form class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
      <label class="block">
        <span class="block text-sm text-gray-600 mb-1">Start date</span>
        <input type="date" class="border rounded p-2 w-full" />
      </label>
      <label class="block">
        <span class="block text-sm text-gray-600 mb-1">End date</span>
        <input type="date" class="border rounded p-2 w-full" />
      </label>
      <label class="block sm:col-span-2 xl:col-span-1">
        <span class="block text-sm text-gray-600 mb-1">Category</span>
        <select class="border rounded p-2 w-full">
          <option>All Categories</option>
          <option>Pain Relief</option>
          <option>Antibiotics</option>
          <option>Supplements</option>
        </select>
      </label>
      <div class="sm:col-span-2 xl:col-span-1 flex items-end">
        <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">Apply</button>
      </div>
    </form>
  </section>

  {{-- KPI cards --}}
  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 text-center">
      <h3 class="text-sm sm:text-base font-semibold text-gray-700">Total Medicines</h3>
      <p id="card-total-medicines" aria-live="polite" class="mt-4 sm:mt-6 text-2xl font-bold text-blue-600"></p>
    </div>
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 text-center">
      <h3 class="text-sm sm:text-base font-semibold text-gray-700">Stock Value</h3>
      <p id="card-stock-value" aria-live="polite" class="mt-4 sm:mt-6 text-2xl font-bold text-green-600"></p>
    </div>
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 text-center">
      <h3 class="text-sm sm:text-base font-semibold text-gray-700">Expiring Soon</h3>
      <p id="card-expiring" aria-live="polite" class="mt-4 sm:mt-6 text-2xl font-bold text-yellow-500"></p>
    </div>
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 text-center">
      <h3 class="text-sm sm:text-base font-semibold text-gray-700">Out of Stock</h3>
      <p id="card-oos" aria-live="polite" class="mt-4 sm:mt-6 text-2xl font-bold text-red-500"></p>
    </div>
  </section>

  {{-- Inventory table --}}
  <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
    <h2 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4">Inventory Report</h2>

    <div class="overflow-x-auto -mx-4 sm:mx-0">
      <table class="min-w-[720px] md:min-w-full w-full border-collapse border border-gray-200 text-xs sm:text-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="border p-2 text-left">Drug</th>
            <th class="border p-2 text-left hidden sm:table-cell">Category</th>
            <th class="border p-2 text-right">Stock</th>
            <th class="border p-2 text-left hidden md:table-cell">Expiry</th>
            <th class="border p-2 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($drugs as $drug)
          @php
          $status = $drug->stock_quantity < 10 ? 'Low' : 'Adequate' ;
            $statusClass=$drug->stock_quantity < 10
              ? 'bg-yellow-100 text-yellow-700'
              : 'bg-green-100 text-green-700' ;
              @endphp
              <tr class="hover:bg-gray-50">
              <td class="border p-2 font-medium whitespace-nowrap">{{ $drug->drug_name }}</td>
              <td class="border p-2 hidden sm:table-cell">{{ $drug->category }}</td>
              <td class="border p-2 text-right whitespace-nowrap">{{ $drug->stock_quantity }}</td>
              <td class="border p-2 hidden md:table-cell whitespace-nowrap">{{ $drug->expiry_date }}</td>
              <td class="border p-2">
                <span class="px-2 py-1 text-[11px] sm:text-xs rounded {{ $statusClass }}">{{ $status }}</span>
              </td>
              </tr>
              @endforeach
        </tbody>
      </table>
    </div>
  </section>

  {{-- Trend chart --}}
  <section class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
    <h2 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4">Stock vs Expiry Trends</h2>
    <div class="relative h-64 sm:h-72 lg:h-96">
      <canvas id="trendChart" class="absolute inset-0"></canvas>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Trend chart (fluid)
  const el = document.getElementById('trendChart');
  if (el && window.Chart) {
    new Chart(el, {
      type: 'bar',
      data: {
        labels: ['Paracetamol', 'Ibuprofen', 'Amoxicillin'],
        datasets: [{
            label: 'Stock Levels',
            data: [200, 10, 0],
            backgroundColor: '#3b82f6'
          },
          {
            label: 'Near Expiry',
            data: [0, 5, 12],
            backgroundColor: '#ef4444'
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false, // key for the fixed-height container
        plugins: {
          legend: {
            position: 'bottom'
          }
        },
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  }
</script>

<script>
  const GHC = v => '₵' + Number(v ?? 0).toLocaleString(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });

  // Cards
  fetch('/api/dashboard/cards').then(r => r.json()).then(c => {
    document.getElementById('card-total-medicines').textContent = c.total_medicines ?? '—';
    document.getElementById('card-stock-value').textContent = GHC(c.stock_value);
    document.getElementById('card-expiring').textContent = c.expiring_soon ?? '—';
    document.getElementById('card-oos').textContent = c.out_of_stock ?? '—';
  });
</script>
@endpush