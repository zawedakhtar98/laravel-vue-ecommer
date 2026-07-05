<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Throwable;

class RegisterController extends Controller
{
    public function index(Request $request)
    {
        // $request->validate([
        // 'name' => 'required|string|max:255',
        // 'email' => 'required|email|unique:users,email',
        // 'password' => 'required'
        // ]);

        $validator = Validator::make($request->all(), 
        [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ],
        [
            'name.required'=>"Please enter your name",
            'name.string'=> 'Name should be string only',
            'name.max'=> 'Name should be 255 character only',
            
            'email.required'=> 'Please enter your email',
            'email.unique'=> 'This email already exist',
            'email.email'=> 'Please enter valid email id',

            'password.required'=>'Please enter your password',
            'password.min'=>'Password should be atleast 6 character'

        ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user =  User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password)
            ]);
            $token = Auth::guard('api')->login($user);
            return $this->respondWithToken($token);
        } catch (Throwable $e) {
            return  response()->json([
                'status' => false,
                'message' => 'Somthing went wrong!',
                'error' => $e->getMessage()
            ]);
        }
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60
        ]);
    }
}
