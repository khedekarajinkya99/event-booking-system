<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $user = User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>bcrypt($request->password),
        'role'=>'customer'
        ]);

        return response()->json($user,201);
    }

    public function login(Request $request)
    {
        if(!Auth::attempt($request->only('email','password')))
            return response()->json(['msg'=>'Invalid'],401);

        $token=auth()->user()
                ->createToken('api')->plainTextToken;

        return ['token'=>$token];
    }

    public function logout(Request $request)
    {
        $request->user()
        ->currentAccessToken()
        ->delete();

        return response()->json(['msg'=>'Logout']);
    }

    public function me(Request $request)
    {
        return $request->user();
    }
}
