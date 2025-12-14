<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        return view('transactions.index', [
            'transactions' => Transaction::with('product')->get()
        ]);
    }

    public function create()
    {
        return view('transactions.create', [
            'products' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        $product = Product::find($request->product_id);
        $total = $product->price * $request->quantity;

        Transaction::create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'total_price' => $total
        ]);

        $product->decrement('stock', $request->quantity);

        return redirect('/transactions');
    }
}
