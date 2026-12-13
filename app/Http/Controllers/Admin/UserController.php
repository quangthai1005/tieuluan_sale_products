<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\UserServiceInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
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
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'UserController@index');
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
