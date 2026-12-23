<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->input('from', today()->toDateString());
        $to = $request->input('to', today()->toDateString());
        if ($from > $to) [$from, $to] = [$to, $from];
        $salesQuery = Sale::whereBetween('sold_at', [$from . ' 00:00:00', $to . ' 23:59:59']);
        $purchasesQuery = Purchase::whereBetween('purchased_at', [$from . ' 00:00:00', $to . ' 23:59:59']);
        $summary = [
            'sales_count' => (clone $salesQuery)->count(), 'sales_total' => (clone $salesQuery)->sum('total'),
            'sales_paid' => (clone $salesQuery)->sum('paid_amount'), 'purchases_count' => (clone $purchasesQuery)->count(),
            'purchases_total' => (clone $purchasesQuery)->sum('total'),
        ];
        $sales = (clone $salesQuery)->with('customer')->latest('sold_at')->paginate(15)->withQueryString();
        return view('reports.index', compact('from', 'to', 'summary', 'sales'));
    }
}
