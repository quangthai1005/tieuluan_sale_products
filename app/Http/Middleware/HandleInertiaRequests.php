<?php

namespace App\Http\Middleware;

use App\Services\CartServiceInterface;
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
        $user = $request->user();

        return array_merge(parent::share($request), [
            '$auth' => fn() => $user ? [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'roles' => $user->roles()->pluck('roles.name'),
            ] : null,
            '$roles' => fn() => $user ? $user->roles()->pluck('roles.name') : [],
            '$cartCount' => fn() => $user ? app(CartServiceInterface::class)->countItems($user->id) : 0,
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
