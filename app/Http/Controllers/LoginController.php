<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;

class LoginController extends Controller
{
    //

    
public function showLogin()
{
    return view('auth.login');
}

public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if(Auth::attempt($request->only('email','password')))
    {
        $request->session()->regenerate();

        if(Auth::user()->role == 'superadmin'){
            return redirect()->route('superadmin.dashboard');
        }

        if(Auth::user()->role == 'admin'){
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('member.dashboard');
    }

    return back()->with('error','Invalid Credentials');
}

public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
}

protected function authenticated()
{
    if(auth()->user()->role == 'superadmin'){
        return redirect('/superadmin/dashboard');
    }

    if(auth()->user()->role == 'admin'){
        return redirect('/admin/dashboard');
    }

    return redirect('/member/dashboard');
}


}
