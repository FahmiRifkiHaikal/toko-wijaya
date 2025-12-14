<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'productCount' => Product::count(),
            'transactionCount' => Transaction::count(),
            'income' => Transaction::sum('total_price')
        ]);
    }
}
