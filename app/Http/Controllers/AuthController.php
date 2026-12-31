<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomUser;

class AuthController extends Controller
{
    /*
    | LOGIN PROSES
    */
    public function loginProses(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = CustomUser::where('username', $request->username)->first();

        if ($user && $request->password === $user->password) { // Temporary plain check
            session([
                'is_login' => true,
                'username' => $user->username
            ]);

            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Username atau Password salah');
    }

    /*
    | LOGOUT
    */
    public function logout(Request $request)
    {
        session()->flush();
        return redirect('/login')->with('message', 'Logout berhasil');
    }

    /*
    | DASHBOARD
    */
    public function dashboard()
    {
        if (!session('is_login')) {
            return redirect()->route('login');
        }

        return view('admin.dashboard');
    }
}
