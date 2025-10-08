@extends('layouts.admin-master')

@section('title', 'Sales')
@section('page-title', 'Sales')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Sales Overview</h2>
    <p class="text-gray-600">Track sales by date, product, and category.</p>
    <canvas id="salesDaily" class="mt-6"></canvas>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('salesDaily'), {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Sales (₵)',
                data: [500, 700, 1200, 800, 950, 1300, 1450],
                borderColor: '#2563eb',
                fill: false,
                tension: 0.3
            }]
        }
    });
</script>
@endpush