<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Jwt;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
            'name'     => 'required|string',
        ]);

        if (User::where('email', $data['email'])->exists()) {
            return response()->json(['error' => 'email_taken'], 409);
        }

        $user = User::create([
            'email'         => $data['email'],
            'name'          => $data['name'],
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
        ]);

        return response()->json([
            'token' => Jwt::issue((string) $user->_id, $user->email),
            'user'  => ['id' => (string) $user->_id, 'email' => $user->email, 'name' => $user->name],
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user || ! password_verify($data['password'], $user->password_hash)) {
            return response()->json(['error' => 'invalid_credentials'], 401);
        }

        return response()->json([
            'token' => Jwt::issue((string) $user->_id, $user->email),
            'user'  => ['id' => (string) $user->_id, 'email' => $user->email, 'name' => $user->name],
        ]);
    }

    public function me(Request $request)
    {
        $user = User::find($request->attributes->get('user_id'));
        if (! $user) return response()->json(['error' => 'not_found'], 404);
        return response()->json([
            'id'    => (string) $user->_id,
            'email' => $user->email,
            'name'  => $user->name,
        ]);
    }
}
