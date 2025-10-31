<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use App\Models\Contact;

class AuthController extends Controller
{
    public function showForm()
    {
        return view('login'); 
    }

    public function showRegister()
    {
        return view('register'); 
    }

    public function store(LoginRequest $request)
    {

    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();
        return redirect()->intended('/admin');
    }

    return back()->withErrors([
        'email' => 'メールアドレスかパスワードが間違っています。',
    ]);
}
}
