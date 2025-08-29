<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6'
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (auth()->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect('/')
                ->with('success', 'تم الدخول بنجاح');
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'بيانات الاعتماد هذه لا تتطابق مع سجلاتنا',
            ]);
    }

    public function logout()
    {
        auth()->logout();
        return redirect('/login')->with('success', 'Logged out successfully.');
    }
}
