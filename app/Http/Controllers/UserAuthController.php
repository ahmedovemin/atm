<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAuthController extends Controller
{
    /*
     *  Registration
     */
    public function registration(Request $request){
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'balance' => 'required|min:2',
            'admin' => 'required|in:1,0'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'balance' => $request->balance,
            'admin' => $request->admin
        ]);

        return response()->json([
            'token' => $user->createToken($request->name)->plainTextToken,
            'user' => $user,
        ]);
    }

    /*
     *  Login
     */
    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = Auth::user();
        return response()->json([
            'token' => $user->createToken($user->name)->plainTextToken,
            'user' => $user,
        ]);
    }
/*
 * Logout
 */
    public function logout(Request $request){
        if ($request->user()) {
            $request->user()->tokens()->delete();
            return response()->json(['message' => 'Logged out successfully']);
        }else{
            dd($request->user());
            return response()->json(['message' => 'Unauthorized'], 401);
        }

    }

}
