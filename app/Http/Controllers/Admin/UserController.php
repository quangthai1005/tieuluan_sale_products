<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\RoleServiceInterface;
use App\Services\UserServiceInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;
    protected $roleService;

    public function __construct(UserServiceInterface $userService, RoleServiceInterface $roleService)
    {
        $this->userService = $userService;
        $this->roleService = $roleService;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->get('search');

            $users = $search
                ? $this->userService->search($search, 10, ['name', 'email', 'phone'])
                : $this->userService->get([], 10, ['roles'], ['id' => 'desc']);

            return InertiaResponseBuilder::Success('Admin/Users/Index', [
                'users' => $users,
                'search' => $search,
                'roles' => $this->roleService->all(['id', 'name', 'slug']),
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'UserController@index');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6|confirmed',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
                'roles' => 'nullable|array',
                'roles.*' => 'exists:roles,id',
            ]);

            $user = $this->userService->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            if (!empty($data['roles'])) {
                $user->roles()->attach($data['roles']);
            }

            return InertiaResponseBuilder::Success(null, null, 'Thêm người dùng thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'UserController@store');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function toggleActive($id)
    {
        try {
            $user = $this->userService->show($id);

            $this->userService->update(['is_active' => !$user->is_active], $id);

            return InertiaResponseBuilder::Success(null, null, 'Cập nhật trạng thái người dùng thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'UserController@toggleActive');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }
}
