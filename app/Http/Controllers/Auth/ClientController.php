<?php

namespace App\Http\Controllers\Auth;
use App\Events\Event\LoginEvent;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\Client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class ClientController extends Controller
{
    public function showRegister(){
       return view("auth.register");
    }
    public function store(Request $request){
       
      $clients=Client::create([
        "name"=>$request->name,
        "email"=>$request->email,
        "password"=>bcrypt($request->password),
      ]);
      auth()->guard('client')->login($clients);
      return redirect()->route("clientsDashboard");
    }
    public function showLogin(){
        return view("auth.login");
    }
    public function logins(Request $request){
        $request->validate([
          "email"=>"required",
          "password"=>"required",
        ]);
       if (! auth()->guard('client')->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }
        return redirect()->route("clientsDashboard");
    }
    public function dashboard(){
        return view("clients.dashboard");
    }
    public function logout(){
    auth()->guard("client")->logout();
    return redirect()->route("clientsDashboard");
  }
}
