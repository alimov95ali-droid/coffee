<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthecationController extends Controller
{
    public function register(Request $request){
        $formDate=[
        'name'=>$request->name,
        'email'=>$request->email,
        'passport'=>$request->passport,
        ];
        $formDate['password']= bcrypt($request->password);
      $user=User::create($formDate);
      return response()->json([ 
        'user' => $user, 
        'token' => $user->createToken('passportToken')->accessToken
    ], 200);
    }
    public function login(Request $request){
        $credentials = [
            'email'    => $request->email,
            'password' => $request->password
        ];
  
        if (Auth::attempt($credentials)) 
        {
            $token = Auth::user()->createToken('passportToken')->accessToken;
             
            return response()->json([
                'user' => Auth::user(), 
                'token' => $token
            ], 200);
        }
  
        return response()->json([
            'error' => 'Unauthorised'
        ], 401);
    }
}
