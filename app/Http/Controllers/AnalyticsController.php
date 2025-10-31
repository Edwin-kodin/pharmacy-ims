<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AnalyticsService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsController extends Controller
{
    public function __construct(private AnalyticsService $svc) {}

    // Stock Level -> CSV
    public function stockCsv(Request $request): StreamedResponse
    {
        $d = $this->svc->stockLevel($request->integer('category_id') ?: null);
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename=stock_level.csv',
        ];
        return response()->stream(function () use ($d) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Status', 'Count']);
            fputcsv($out, ['In Stock',  $d['in_stock']]);
            fputcsv($out, ['Low Stock', $d['low_stock']]);
            fputcsv($out, ['Out of Stock', $d['out_of_stock']]);
            fclose($out);
        }, 200, $headers);
    }

    // Inventory Valuation -> print-friendly HTML (use browser "Save as PDF")
    public function valuationPrint(Request $request)
    {
        $v = $this->svc->valuation($request->integer('category_id') ?: null);
        return view('reports.print_valuation', ['v' => $v]);
    }

    // Sales -> HTML-as-Excel (opens in Excel)
    public function salesXls(Request $request)
    {
        $m = $this->svc->monthlySales($request->integer('year') ?: null);
        $html = view('reports.xls_sales', ['m' => $m])->render();
        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="sales_monthly.xls"',
        ]);
    }
}
