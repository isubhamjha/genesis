<?php

namespace App\Http\Controllers;

use App\Models\Fund;
use Illuminate\Http\Request;

class FundController extends Controller
{
    public function index(Request $request)
    {
        $q = Fund::query();
        if ($request->filled('amc_id'))   $q->where('amc_id', $request->query('amc_id'));
        if ($request->filled('category')) $q->where('category', $request->query('category'));
        if ($request->filled('ids'))      $q->whereIn('_id', explode(',', $request->query('ids')));
        return response()->json($q->get());
    }

    public function show(string $id)
    {
        $fund = Fund::find($id);
        return $fund ? response()->json($fund) : response()->json(['error' => 'not_found'], 404);
    }
}
