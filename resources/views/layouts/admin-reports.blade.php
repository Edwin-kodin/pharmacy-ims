@extends('layouts.admin-master')

@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')

@section('content')
<div class="space-y-8">
  <section class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Filter Reports</h2>
    <form class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <input type="date" class="border rounded p-2 w-full">
      <input type="date" class="border rounded p-2 w-full">
      <select class="border rounded p-2 w-full">
        <option>All Categories</option>
        <option>Pain Relief</option>
        <option>Antibiotics</option>
        <option>Supplements</option>
      </select>
      <button type="submit" class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">Apply</button>
    </form>
  </section>

  <section class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white p-4 rounded shadow text-center">
      <h2 class="text-lg font-semibold text-gray-700">Total Medicines</h2>
      <p id="card-total-medicines" class="mt-6 text-2xl font-bold text-blue-600"></p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
      <h2 class="text-lg font-semibold text-gray-700">Stock Value</h2>
      <p id="card-stock-value" class="mt-6 text-2xl font-bold text-green-600"></p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
      <h2 class="text-lg font-semibold text-gray-700">Expiring Soon</h2>
      <p id="card-expiring" class="mt-6 text-2xl font-bold text-yellow-500"></p>
    </div>
    <div class="bg-white p-4 rounded shadow text-center">
      <h2 class="text-lg font-semibold text-gray-700">Out of Stock</h2>
      <p id="card-oos" class="mt-6 text-2xl font-bold text-red-500"></p>
    </div>
  </section>

  <section class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Inventory Report</h2>
    <table class="w-full border-collapse border border-gray-200">
      <thead class="bg-gray-100">
        <tr>
          <th class="border p-2">Drug</th>
          <th class="border p-2">Category</th>
          <th class="border p-2">Stock</th>
          <th class="border p-2">Expiry</th>
          <th class="border p-2">Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($drugs as $drug)

        <tr class="hover:bg-gray-50">
          <td class="border p-2">{{ $drug->drug_name}}</td>
          <td class="border p-2">{{ $drug->category }}</td>
          <td class="border p-2">{{ $drug->stock_quantity }}</td>
          <td class="border p-2">{{ $drug->expiry_date }}</td>
          <td class="border p-2 text-yellow-600 font-medium">
            {{ $drug->stock_quantity < 10 ? 'low' : 'high' }}
          </td>
        </tr>
        @endforeach

      </tbody>
    </table>
  </section>

  <section class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Stock vs Expiry Trends</h2>
    <canvas id="trendChart"></canvas>
  </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const trendCtx = document.getElementById('trendChart').getContext('2d');
  new Chart(trendCtx, {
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
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  });
</script>
<script>
  const GHC = v => '₵' + Number(v).toLocaleString(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });

  // Cards
  fetch('/api/dashboard/cards').then(r => r.json()).then(c => {
    document.getElementById('card-total-medicines').textContent = c.total_medicines;
    document.getElementById('card-stock-value').textContent = GHC(c.stock_value);
    document.getElementById('card-expiring').textContent = c.expiring_soon;
    document.getElementById('card-oos').textContent = c.out_of_stock;
  });
</script>
@endpush