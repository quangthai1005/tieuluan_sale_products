<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        return InertiaResponseBuilder::Success('Auth/Login');
    }

    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (!Auth::guard('customer')->attempt($credentials, $request->boolean('remember'))) {
                throw ValidationException::withMessages([
                    'email' => 'Email hoặc mật khẩu không chính xác.',
                ]);
            }

            if (!Auth::guard('customer')->user()->is_active) {
                Auth::guard('customer')->logout();
                throw ValidationException::withMessages([
                    'email' => 'Tài khoản của bạn đã bị khoá.',
                ]);
            }

            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'LoginController@login');
            throw $th;
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
