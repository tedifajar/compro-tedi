<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function actionLogin(Request $request)
    {
        $validate = $request->validate([
            'email'=> 'required|email', //email sebagai jenis datanya berupa email
            'password' => 'required|min:8' // min:8 berarti minimal length nya 8 karakter
        ]);

        // Jika email dan password benar
        if(Auth::attempt($validate)){
            return redirect()->intended('admin/dashboard');
        }

        // return redirect()->to('login');
        return back()->withErrors(['email'=>'Please check your email or password!'])->withInput();
        //sama kaya yg di atas
    }

    public function logout(){
        Auth::logout();
        return redirect()->to('login');
    }
}
