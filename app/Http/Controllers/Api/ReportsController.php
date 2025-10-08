<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function __construct(private ReportService $svc) {}

    // GET /api/reports/cards
    public function cards(Request $request)
    {
        $f = $request->only(['from', 'to', 'category_id']);
        return response()->json($this->svc->cards($f));
    }

    // GET /api/reports/inventory
    public function inventory(Request $request)
    {
        $f = $request->only(['from', 'to', 'category_id']);
        return response()->json($this->svc->inventory($f));
    }

    // GET /api/reports/trends
    public function trends(Request $request)
    {
        $f = $request->only(['from', 'to', 'category_id']);
        return response()->json($this->svc->trends($f));
    }

    // GET /api/reports/categories
    public function categories()
    {
        return response()->json($this->svc->categories());
    }
}
