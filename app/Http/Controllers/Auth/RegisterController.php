<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\RoleServiceInterface;
use App\Services\UserServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    protected $userService;
    protected $roleService;

    public function __construct(UserServiceInterface $userService, RoleServiceInterface $roleService)
    {
        $this->userService = $userService;
        $this->roleService = $roleService;
    }

    public function show()
    {
        return InertiaResponseBuilder::Success('Auth/Register');
    }

    public function register(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6|confirmed',
                'phone' => 'nullable|string|max:20',
            ]);

            $user = $this->userService->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'phone' => $data['phone'] ?? null,
                'is_active' => true,
            ]);

            $role = $this->roleService->get([['slug', '=', 'customer']])->first();
            if ($role) {
                $user->roles()->attach($role->id);
            }

            Auth::login($user);

            return redirect()->route('home');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'RegisterController@register');
            throw $th;
        }
    }
}
