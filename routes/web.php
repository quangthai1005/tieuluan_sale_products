<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\UploadController as AdminUploadController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\FavoriteProductController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Shop\PageController;
use App\Http\Controllers\Shop\PaymentController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\ProfileController;
use App\Http\Controllers\Shop\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Shop (khách hàng)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::controller(ProductController::class)->group(function () {
    Route::get('/products', 'index')->name('products.index');
    Route::get('/products/{slug}', 'show')->name('products.show');
});

/*
|--------------------------------------------------------------------------
| Trang tĩnh (chính sách, liên hệ)
|--------------------------------------------------------------------------
*/

Route::controller(PageController::class)->group(function () {
    Route::get('/chinh-sach', 'policy')->name('policy');
    Route::get('/lien-he', 'contact')->name('contact');
    Route::post('/lien-he', 'sendContact')->name('contact.send');
});

/*
|--------------------------------------------------------------------------
| Thanh toán VNPay (VNPay gọi trực tiếp, không qua middleware auth)
|--------------------------------------------------------------------------
*/

Route::controller(PaymentController::class)->prefix('payment/vnpay')->name('payment.vnpay.')->group(function () {
    Route::get('/return', 'vnpayReturn')->name('return');
    Route::get('/ipn', 'vnpayIpn')->name('ipn');
});

/*
|--------------------------------------------------------------------------
| Xác thực khách hàng (guard: customer)
|--------------------------------------------------------------------------
*/

Route::middleware('guest:customer')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.forgot');
    Route::post('/forgot-password/send-code', [ForgotPasswordController::class, 'sendCode'])->name('password.sendCode');
    Route::post('/forgot-password/reset', [ForgotPasswordController::class, 'reset'])->name('password.reset');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth:customer');

/*
|--------------------------------------------------------------------------
| Xác thực nhân viên / quản trị (guard: web)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminLoginController::class, 'show'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.store');
});

Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Giỏ hàng, thanh toán, đơn hàng (yêu cầu đăng nhập khách hàng)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:customer')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/my-orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/my-orders/{id}/reorder', [OrderController::class, 'reorder'])->name('orders.reorder');

    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/favorites', [FavoriteProductController::class, 'index'])->name('favorites.index');
    Route::post('/favorites', [FavoriteProductController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites/{id}', [FavoriteProductController::class, 'destroy'])->name('favorites.destroy');

    Route::get('/change-password', [ChangePasswordController::class, 'show'])->name('password.change');
    Route::post('/change-password', [ChangePasswordController::class, 'update'])->name('password.update');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Quản trị (nhân viên + admin) — phân quyền theo role
|--------------------------------------------------------------------------
| Chỉ admin có full chức năng. Các role quản lý chỉ truy cập đúng phần của mình.
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])
        ->middleware('role:admin,order_manager,product_manager,category_manager')
        ->name('dashboard');

    // Tải ảnh lên từ máy tính (dùng cho sản phẩm, danh mục, ...)
    Route::middleware('role:admin,product_manager,category_manager')
        ->post('/uploads/image', [AdminUploadController::class, 'image'])
        ->name('uploads.image');

    // Danh mục, danh mục con, thương hiệu → admin + quản lý danh mục
    Route::middleware('role:admin,category_manager')->group(function () {
        Route::controller(CategoryController::class)->prefix('categories')->name('categories.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        Route::controller(SubCategoryController::class)->prefix('sub-categories')->name('sub-categories.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        Route::controller(BrandController::class)->prefix('brands')->name('brands.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
    });

    // Sản phẩm → admin + quản lý sản phẩm
    Route::middleware('role:admin,product_manager')
        ->controller(AdminProductController::class)->prefix('products')->name('products.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

    // Đơn hàng → admin + quản lý đơn hàng
    Route::middleware('role:admin,order_manager')
        ->controller(AdminOrderController::class)->prefix('orders')->name('orders.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}', 'show')->name('show');
            Route::put('/{id}/status', 'updateStatus')->name('updateStatus');
            Route::put('/{id}/info', 'updateInfo')->name('updateInfo');
        });

    // Người dùng → chỉ admin
    Route::middleware('role:admin')
        ->controller(AdminUserController::class)->prefix('users')->name('users.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}/toggle-active', 'toggleActive')->name('toggleActive');
        });
});
