<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->transactions()->with('category');

        if ($request->filled('from')) {
            $query->whereDate('transaction_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('transaction_date', '<=', $request->to);
        }

        $transactions = $query->get();

        $ingresos = $transactions
            ->where('category.type', 'ingreso')
            ->sum('amount');

        $egresos = $transactions
            ->where('category.type', 'egreso')
            ->sum('amount');

        return response()->json([
            'ingresos' => $ingresos,
            'egresos' => $egresos,
            'balance' => $ingresos - $egresos,
        ]);
    }
}