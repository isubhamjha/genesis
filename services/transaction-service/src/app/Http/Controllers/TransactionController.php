<?php

namespace App\Http\Controllers;

use App\Models\Outbox;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->attributes->get('user_id');
        return response()->json(
            Transaction::where('user_id', $userId)->orderBy('created_at', 'desc')->get()
        );
    }

    public function store(Request $request)
    {
        $userId = $request->attributes->get('user_id');

        $data = $request->validate([
            'fund_id' => 'required|string',
            'type'    => 'required|in:buy,sell',
            'amount'  => 'required|numeric|min:1',
            'units'   => 'required|numeric|min:0',
        ]);

        $txn = Transaction::create([
            'user_id'    => $userId,
            'fund_id'    => $data['fund_id'],
            'type'       => $data['type'],
            'amount'     => (float) $data['amount'],
            'units'      => (float) $data['units'],
            'status'     => 'placed',
        ]);

        Outbox::emit('transaction.events', 'transaction.created', [
            'id'      => (string) $txn->_id,
            'user_id' => $userId,
            'fund_id' => $txn->fund_id,
            'type'    => $txn->type,
            'amount'  => $txn->amount,
        ]);

        return response()->json($txn, 201);
    }
}
