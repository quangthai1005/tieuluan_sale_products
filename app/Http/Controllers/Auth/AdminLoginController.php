<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminLoginController extends Controller
{
    /**
     * Các role được phép truy cập khu vực quản trị.
     */
    const STAFF_ROLES = ['admin', 'order_manager', 'product_manager', 'category_manager'];

    public function show()
    {
        return InertiaResponseBuilder::Success('Auth/AdminLogin');
    }

    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (!Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
                throw ValidationException::withMessages([
                    'email' => 'Email hoặc mật khẩu không chính xác.',
                ]);
            }

            $user = Auth::guard('web')->user();

            if (!$user->is_active) {
                Auth::guard('web')->logout();
                throw ValidationException::withMessages([
                    'email' => 'Tài khoản của bạn đã bị khoá.',
                ]);
            }

            if (!$user->hasRole(self::STAFF_ROLES)) {
                Auth::guard('web')->logout();
                throw ValidationException::withMessages([
                    'email' => 'Tài khoản này không có quyền truy cập trang quản trị.',
                ]);
            }

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'AdminLoginController@login');
            throw $th;
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
