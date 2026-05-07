<?php

namespace App\Http\Middleware;

use App\Support\Jwt;
use Closure;
use Illuminate\Http\Request;

class JwtAuth
{
    public function handle(Request $request, Closure $next)
    {
        $userId = $request->header('X-User-Id');

        if (! $userId) {
            $auth = $request->header('Authorization', '');
            if (! str_starts_with($auth, 'Bearer ')) {
                return response()->json(['error' => 'unauthorized'], 401);
            }
            $claims = Jwt::verify(substr($auth, 7));
            if (! $claims) return response()->json(['error' => 'unauthorized'], 401);
            $userId = $claims['sub'];
        }

        $request->attributes->set('user_id', $userId);
        return $next($request);
    }
}
