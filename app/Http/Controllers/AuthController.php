<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginView(Request $request)
    {
        if (Auth::check()){
            return back();
        }
        return view('pages.auth.login');
    }

public function login(Request $request)
{
    
    if (Auth::check()) {
        return back();
    }

    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
        'role' => ['required', 'in:admin,user'],
    ]);

if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
    $request->session()->regenerate();

    $user = Auth::user();

    //dd($user->getRoleNames()->toArray());


    // Cek apakah role yang dipilih cocok
    if (
        ($credentials['role'] === 'admin' && $user->hasRole('admin')) ||
        ($credentials['role'] === 'user' && $user->hasRole('user'))
    ) {
        // Redirect sesuai role
        return $credentials['role'] === 'admin'
            ? redirect()->intended('/')
            : redirect()->intended('/loans');
    } else {
        Auth::logout();
        return back()->withErrors([
            'role' => 'Role yang dipilih tidak sesuai dengan role akun Anda.',
        ])->onlyInput('email');
    }
}


}



    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
