<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

// If you installed these, keep the use lines; otherwise remove PDF/XLSX methods.
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportExportController extends Controller
{
    public function __construct(private ReportService $svc) {}

    // GET /reports/export/csv
    public function csv(Request $request): StreamedResponse
    {
        $f = $request->only(['from', 'to', 'category_id']);
        $rows = $this->svc->inventory($f);

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename=inventory_report.csv',
        ];

        return response()->stream(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Drug', 'Category', 'Stock', 'Expiry', 'Status']);
            foreach ($rows as $r) {
                fputcsv($out, [$r['drug'], $r['category'], $r['stock'], $r['expiry'], $r['status']]);
            }
            fclose($out);
        }, 200, $headers);
    }

    // GET /reports/export/pdf
    public function pdf(Request $request)
    {
        $f = $request->only(['from', 'to', 'category_id']);
        $cards = $this->svc->cards($f);
        $rows  = $this->svc->inventory($f);

        $pdf = Pdf::loadView('reports.pdf', compact('cards', 'rows', 'f'));
        return $pdf->download('inventory_report.pdf');
    }

    // GET /reports/export/xlsx
    public function xlsx(Request $request)
    {
        $f = $request->only(['from', 'to', 'category_id']);
        $rows = $this->svc->inventory($f)->values()->all(); // plain array

        $export = new \App\Exports\InventoryExport($rows);
        return Excel::download($export, 'inventory_report.xlsx');
    }
}
