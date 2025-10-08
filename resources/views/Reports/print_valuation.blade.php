<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Inventory Valuation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            color: #333;
        }

        h1 {
            margin: 0 0 12px;
        }

        table {
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px 14px;
        }

        th {
            background: #f3f4f6;
            text-align: left;
        }

        .no-print {
            margin-bottom: 12px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="no-print" style="text-align:right;">
        <button onclick="window.print()">Print / Save as PDF</button>
    </div>
    <h1>Inventory Valuation</h1>
    <table>
        <thead>
            <tr>
                <th>Method</th>
                <th>Value (₵)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>FIFO</td>
                <td>₵{{ number_format($v['fifo'],2) }}</td>
            </tr>
            <tr>
                <td>LIFO</td>
                <td>₵{{ number_format($v['lifo'],2) }}</td>
            </tr>
            <tr>
                <td>Weighted Avg</td>
                <td>₵{{ number_format($v['wac'],2) }}</td>
            </tr>
        </tbody>
    </table>
    <p style="color:#666;margin-top:8px;">Note: values are based on current remaining batches; methods may match if layers are identical.</p>
</body>

</html>