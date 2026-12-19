<?php

namespace App\Http\Middleware;

use App\Services\CartServiceInterface;
use App\Services\FavoriteProductServiceInterface;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Defines the props that are shared by default.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function share(Request $request): array
    {
        // Khu vực quản trị dùng guard web (nhân viên), khu vực shop dùng guard customer (khách).
        $isAdminArea = $request->is('admin') || $request->is('admin/*');
        $user = $request->user($isAdminArea ? 'web' : 'customer');

        $roles = [];
        if ($user) {
            $roles = $isAdminArea ? $user->roles()->pluck('roles.slug') : ['customer'];
        }

        return array_merge(parent::share($request), [
            '$auth' => fn() => $user ? [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'roles' => $roles,
            ] : null,
            '$roles' => fn() => $roles,
            '$cartCount' => fn() => $user && !$isAdminArea ? app(CartServiceInterface::class)->countItems($user->id) : 0,
            '$favoriteCount' => fn() => $user && !$isAdminArea ? app(FavoriteProductServiceInterface::class)->countItems($user->id) : 0,
            '$favorites' => fn() => $user && !$isAdminArea ? app(FavoriteProductServiceInterface::class)->productIds($user->id) : [],
            '$token' => fn() => $request->session()->get('token'),
            '$flash' => fn() => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
                'info' => $request->session()->get('info'),
                'warning' => $request->session()->get('warning'),
                'data' => $request->session()->get('data'),
            ],
        ]);
    }
}
