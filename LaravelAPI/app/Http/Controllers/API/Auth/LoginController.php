<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Tymon\JWTAuth\Facades\JWTAuth;

class LoginController extends Controller
{
    public function customerLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $token = Auth::guard('api')->attempt($credentials);
        if (! $token) {
            return response()->json(['error' => 'Invadlid credential'], 401);
        }

        return $this->respondWithCookie($token);
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $token = Auth::guard('api')->attempt($credentials);
        if (! $token) {
            return response()->json(['error' => 'Invadlid credential'], 401);
        }

        $user = auth('api')->user();
        if($user->role!=='admin'){
            return response()->json(['Unauthorized access!'],403);
        }

        return $this->respondWithCookie($token);
    }

    protected function respondWithCookie($token)
    {
        $cookie = cookie(
            'jwt_token',
            $token,
            config('jwt.ttl'),
            '/',
            null,
            false,
            true,
            false,
            'Lax'
        );
        // Cookie parameters: name, value, minutes, path, domain, secure, httpOnly, sameSite
        /* $cookie = cookie(
            'jwt_token',               // Cookie name
            $token,                    // Token value
            $minutes,                  // Expiration in minutes
            '/',                       // Path
            null,                      // Domain (null for current domain)
            env('APP_ENV') !== 'local',// Secure (true in production for HTTPS)
            true,                      // HttpOnly (Cannot be accessed by JavaScript)
            false,                     // Raw
            'Lax'                      // SameSite policy ('Lax' or 'None' if frontend is on a different domain)
        );*/

        $user = auth('api')->user();

        return response()->json([
            'success' => true,
            'user' => new UserResource($user),
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
        ])->cookie($cookie);
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
        ]);
    }

    public function userInfo()
    {
        return response()->json(new UserResource(auth('api')->user()));
    }

    public function logout(Request $request)
    {
        $token = $request->cookie('jwt_token');
        $cookie = Cookie::forget('jwt_token');

        if (! $token) {
            return response()->json(['message' => 'Already logged out'])->cookie($cookie);
        }

        try {
            JWTAuth::setToken($token)->invalidate();
        } catch (Exception $e) {
            // Ignore exceptions like TokenExpiredException, we just want to clear the cookie
        }

        return response()->json(['message' => 'Successfully logged out'])->cookie($cookie);
    }

    public function refresh(Request $request)
    {
        $token = $request->cookie('jwt_token');
        if (! $token) {
            return response()->json(['error' => 'Token not provided'], 401);
        }

        try {
            $newToken = JWTAuth::setToken($token)->refresh();
            // $newToken = auth('api')->refresh();
            // $newToken = auth()->refresh(true, true);

            return response()->json(['status' => 'success'])
                ->withCookie(cookie(
                    'jwt_token',
                    $newToken,
                    config('jwt.ttl'),
                    '/',
                    null,
                    false, // Should be env('APP_ENV') !== 'local' in production
                    true,
                    false,
                    'Lax'
                ));
        } catch (Exception $e) {
            return response()->json(['error' => 'Could not refresh token', 'message' => $e->getMessage()], 401);
        }
    }
}
