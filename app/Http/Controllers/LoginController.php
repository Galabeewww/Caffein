<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //
    public function login() {
         return view('login');
     }

     public function proseslogin(Request $request){
        // if(Auth::attempt('username', 'password')) {
        //     return redirect('/');
        // }
        // Auth::attempt($request->only('name'), $request->only('password'))
        if(Auth::attempt($request->only('name', 'password'))) {
            return redirect('/admin');
        }
        return redirect('/login');
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('login');
    }

}