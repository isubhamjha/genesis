<?php

namespace App\Http\Controllers;

use App\Models\Amc;
use Illuminate\Http\Request;

class AmcController extends Controller
{
    public function index(Request $request)
    {
        $q = Amc::query();
        if ($request->filled('ids')) $q->whereIn('_id', explode(',', $request->query('ids')));
        return response()->json($q->get());
    }

    public function show(string $id)
    {
        $amc = Amc::find($id);
        return $amc ? response()->json($amc) : response()->json(['error' => 'not_found'], 404);
    }
}
