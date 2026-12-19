<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\CustomerServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    protected $customerService;

    public function __construct(CustomerServiceInterface $customerService)
    {
        $this->customerService = $customerService;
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
                'email' => 'required|email|unique:customers,email',
                'password' => 'required|string|min:6|confirmed',
                'phone' => 'nullable|string|max:20',
            ]);

            $customer = $this->customerService->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'phone' => $data['phone'] ?? null,
                'is_active' => true,
            ]);

            Auth::guard('customer')->login($customer);

            return redirect()->route('home');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'RegisterController@register');
            throw $th;
        }
    }
}
