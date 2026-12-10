<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AuthController extends Controller
{
    public function index()
    {
        return $this->showLogin();
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        if (View::exists('auth-login')) {
            return view('auth-login');
        }

        // Fallback agar tidak tampil putih kosong jika view auth-login belum terbaca di deployment
        $loginAction = route('login.process');
        $csrfField = csrf_field();
        $errorHtml = '';

        if ($errors = session('errors')) {
            $firstError = $errors->first();
            if ($firstError) {
                $errorHtml = '<div style="background:#ffe4ec;color:#9d174d;padding:10px 12px;border-radius:8px;margin-bottom:14px;font-size:14px;">'
                    . e($firstError) . '</div>';
            }
        }

        $oldUsername = e(old('username', ''));

        $html = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Absensi</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fdf2f8;
            color: #1f2937;
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .card {
            width: 100%;
            max-width: 380px;
            background: #ffffff;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(219, 39, 119, 0.12);
            border: 1px solid #fbcfe8;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 20px;
            color: #be185d;
        }
        p.sub {
            margin: 0 0 18px;
            font-size: 13px;
            color: #6b7280;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            margin-bottom: 14px;
            border: 1px solid #f9a8d4;
            border-radius: 8px;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 8px;
            background: #db2777;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #be185d;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Login Absensi</h1>
        <p class="sub">Silakan masuk menggunakan akun Anda.</p>
        {$errorHtml}
        <form method="POST" action="{$loginAction}">
            {$csrfField}
            <label for="username">Username atau Email</label>
            <input id="username" type="text" name="username" value="{$oldUsername}" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>
HTML;

        return response($html, 200);
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($request->input('username'));
        $password = $request->input('password');
        $authenticated = false;

        if (Schema::hasColumn('users', 'username')) {
            $authenticated = Auth::attempt([
                'username' => $loginInput,
                'password' => $password,
            ]);
        }

        if (!$authenticated && filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $authenticated = Auth::attempt([
                'email' => $loginInput,
                'password' => $password,
            ]);
        }

        if ($authenticated) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'username' => 'Username atau password yang dimasukkan salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}