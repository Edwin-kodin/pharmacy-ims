<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Monthly Sales</title>
</head>

<body>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead style="background:#f3f4f6;">
            <tr>
                <th colspan="14">Monthly Sales (₵) — Year {{ $m['y'] }}</th>
            </tr>
            <tr>
                @foreach($m['labels'] as $lab)
                <th>{{ $lab }}</th>
                @endforeach
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                @php $sum = 0; @endphp
                @foreach($m['data'] as $val)
                @php $sum += $val; @endphp
                <td>{{ number_format($val,2) }}</td>
                @endforeach
                <td><strong>{{ number_format($sum,2) }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>

</html>