<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:user,admin',
        ]);

        $insert = new User;
        $insert->name = $request->name;
        $insert->email = $request->email;
        $insert->password = Hash::make($request->password);
        $insert->role = $request->role;
        $insert->save();

        $token = $insert->createToken('Task')->plainTextToken;

        $insert->token = $token;

        return response()->json(['status'=>true,'message'=>'Register Successfully.','data'=>$insert]);
    }

    public function login(Request $request){
        $request->validate([
            'email' => 'required|exists:users,email',
            'password' => 'required',
        ]);

        $user = User::where('email',$request->email)->first();
        if(Hash::check($request->password, $user->password)){
            $token = $user->createToken('Task')->plainTextToken;
            $user->token = $token;
        return response()->json(['status'=>true,'message'=>'Login Successfully.','data'=>$user]);
        }else{
            return response()->json(['status'=>false,'message'=>'Incorrect Password.']);
        }
    }

    public function logout(Request $request){
        $request->user()->tokens()->delete();
        return response()->json(['status'=>true,'message'=>'Logged out successfully.' ]);
    }
}
