<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){
        $text="";
        $request->validate([
            'username'=>'required|string|unique:users',
            'password'=>'required|string|min:6',
        ]);
        $user=User::create([
            'username'=>$request->username,
            'password'=>Hash::make($request->password)
        ]);
        $token=$user->createToken('auth_token')->plainTextToken;
        return response()->json(['user'=>$user,'token'=>$token],201);
    }
}
