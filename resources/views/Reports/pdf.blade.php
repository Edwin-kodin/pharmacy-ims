```html
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Inventory Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800 text-sm">
    <div class="max-w-5xl mx-auto p-6 bg-white shadow rounded-lg">
        <!-- Header -->
        <h1 class="text-2xl font-bold mb-2">Pharmacy IMS — Inventory Report</h1>

        <!-- Meta Info -->
        <div class="mb-6 space-y-1">
            <div class="text-gray-500">
                Filters:
                @if(!empty($f['from'])) From {{ $f['from'] }} @endif
                @if(!empty($f['to'])) To {{ $f['to'] }} @endif
                @if(!empty($f['category_id'])) | Category #{{ $f['category_id'] }} @endif
            </div>
            <div class="text-gray-700 font-medium">
                <span><strong>Total Stock:</strong> {{ $cards['total_stock'] }}</span>
                <span class="mx-2">|</span>
                <span><strong>Low Stock:</strong> {{ $cards['low_stock'] }}</span>
                <span class="mx-2">|</span>
                <span><strong>Expired Items:</strong> {{ $cards['expired_items'] }}</span>
                <span class="mx-2">|</span>
                <span><strong>Stock Value:</strong> ₵{{ number_format($cards['stock_value'],2) }}</span>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="px-4 py-2 border-b text-gray-600">Drug</th>
                        <th class="px-4 py-2 border-b text-gray-600">Category</th>
                        <th class="px-4 py-2 border-b text-gray-600">Stock</th>
                        <th class="px-4 py-2 border-b text-gray-600">Expiry</th>
                        <th class="px-4 py-2 border-b text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($rows as $r)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $r['drug'] }}</td>
                        <td class="px-4 py-2">{{ $r['category'] }}</td>
                        <td class="px-4 py-2">{{ $r['stock'] }}</td>
                        <td class="px-4 py-2">{{ $r['expiry'] }}</td>
                        <td class="px-4 py-2">{{ $r['status'] }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-400">No data.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
```