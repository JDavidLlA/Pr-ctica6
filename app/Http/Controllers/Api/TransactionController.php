<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->transactions()->with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('type')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('type', $request->type);
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('transaction_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('transaction_date', '<=', $request->to);
        }

        return $query->latest()->get();
    }

    public function store(StoreTransactionRequest $request)
    {
        $category = auth()->user()
            ->categories()
            ->findOrFail($request->category_id);

        $transaction = auth()->user()->transactions()->create([
            'category_id' => $category->id,
            'amount' => $request->amount,
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
        ]);

        return response()->json($transaction->load('category'), 201);
    }

    public function show($id)
    {
        $transaction = auth()->user()
            ->transactions()
            ->with('category')
            ->findOrFail($id);

        return response()->json($transaction);
    }

    public function update(StoreTransactionRequest $request, $id)
    {
        $transaction = auth()->user()->transactions()->findOrFail($id);

        $category = auth()->user()
            ->categories()
            ->findOrFail($request->category_id);

        $transaction->update([
            'category_id' => $category->id,
            'amount' => $request->amount,
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
        ]);

        return response()->json($transaction->load('category'));
    }

    public function destroy($id)
    {
        $transaction = auth()->user()->transactions()->findOrFail($id);
        $transaction->delete();

        return response()->json(null, 204);
    }
}