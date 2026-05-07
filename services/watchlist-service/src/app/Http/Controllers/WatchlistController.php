<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->attributes->get('user_id');
        $wl = Watchlist::where('user_id', $userId)->first();

        return response()->json([
            'user_id'  => $userId,
            'fund_ids' => $wl?->fund_ids ?? [],
        ]);
    }

    public function add(Request $request, string $fundId)
    {
        $userId = $request->attributes->get('user_id');
        $wl = Watchlist::firstOrNew(['user_id' => $userId]);
        $ids = $wl->fund_ids ?? [];
        if (! in_array($fundId, $ids, true)) $ids[] = $fundId;
        $wl->fund_ids = array_values($ids);
        $wl->save();

        return response()->json(['user_id' => $userId, 'fund_ids' => $wl->fund_ids]);
    }

    public function remove(Request $request, string $fundId)
    {
        $userId = $request->attributes->get('user_id');
        $wl = Watchlist::where('user_id', $userId)->first();
        if ($wl) {
            $wl->fund_ids = array_values(array_filter($wl->fund_ids ?? [], fn ($f) => $f !== $fundId));
            $wl->save();
        }
        return response()->json(['user_id' => $userId, 'fund_ids' => $wl?->fund_ids ?? []]);
    }
}
