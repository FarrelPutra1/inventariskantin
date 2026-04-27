<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['item','user'])
            ->latest()
            ->get();

        return view('admin.transactions.index', compact('transactions'));
    }
}