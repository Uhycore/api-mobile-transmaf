<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class JwtMiddleware
{
    public function handle($request, Closure $next)
    {
        $header = $request->header('Authorization');

        if (! $header || ! str_starts_with($header, 'Bearer ')) {
            return response()->json(['message' => 'Token missing'], 401);
        }

        $token = substr($header, 7);

        try {
            $decoded = JWT::decode($token, new Key(env('JWT_SECRET'), 'HS256'));

            $uid = $decoded->uid ?? null;

            if (! $uid) {
                return response()->json(['message' => 'Invalid token'], 401);
            }

            $user = User::find($uid);

            if (! $user) {
                return response()->json(['message' => 'User not found'], 401);
            }

            Auth::setUser($user);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Token error', 'error' => $e->getMessage()], 401);
        }

        return $next($request);
    }
}
