<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    function index()
    {
        return view('login');
    }

    function login(Request $request)
    {
        $request->validate([
            'user_email' => ['required', 'email'],
            'user_password' => ['required', 'min:6']
        ], [
            'user_email.required' => 'Email address must be filled !',
            'user_email.email' => 'Email address must be valid !',
            'user_password.required' => 'Password must be filled !',
            'user_password.min' =>  'Password must be at least 6 character !',
        ]);

        $infologin = [
            'user_email' => $request->user_email,
            'password' => $request->user_password,
        ];

        if (Auth::attempt($infologin)) {
            echo 'sukses';

            return redirect()->route('home');
        } else {
            return back()->withErrors(['error' => 'Email or password wrong. Please try again !'])->withInput();
        }
    }

    function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
