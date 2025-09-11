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
    public function login(Request $request){
        $request->validate([
            'username'=>'required | string',
            'password'=>'required|string',
        ]);
        $user=User::where('username',$request->username)->first();
        if(!$user||!Hash::check($request->password, $user->password)){
            return response()->json(['message'=>"Invalid creditional"],401);
        }
        $token=$user->createToken('auth_token')->plainTextToken;
        return response()->json(['user'=>$user,'token'=>$token],200);
    }
   public function logout(Request $request){
    $request->user()->tokens()->delete();
    return response()->json(['message' => 'Logged out successfully'], 200);
}

}
