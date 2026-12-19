<?php

namespace App\Providers;

use App\Repositories\BaseRepositoryInterface;
use App\Repositories\Contracts\BaseRepository;
use App\Repositories\BrandRepositoryInterface;
use App\Repositories\Contracts\BrandRepository;
use App\Repositories\CartDetailRepositoryInterface;
use App\Repositories\Contracts\CartDetailRepository;
use App\Repositories\CartRepositoryInterface;
use App\Repositories\Contracts\CartRepository;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\Contracts\CategoryRepository;
use App\Repositories\ContactRepositoryInterface;
use App\Repositories\Contracts\ContactRepository;
use App\Repositories\CustomerRepositoryInterface;
use App\Repositories\Contracts\CustomerRepository;
use App\Repositories\DistrictRepositoryInterface;
use App\Repositories\Contracts\DistrictRepository;
use App\Repositories\FavoriteProductRepositoryInterface;
use App\Repositories\Contracts\FavoriteProductRepository;
use App\Repositories\PasswordResetCodeRepositoryInterface;
use App\Repositories\Contracts\PasswordResetCodeRepository;
use App\Repositories\OrderDetailRepositoryInterface;
use App\Repositories\Contracts\OrderDetailRepository;
use App\Repositories\OrderRepositoryInterface;
use App\Repositories\Contracts\OrderRepository;
use App\Repositories\ProductImageRepositoryInterface;
use App\Repositories\Contracts\ProductImageRepository;
use App\Repositories\ProductRepositoryInterface;
use App\Repositories\Contracts\ProductRepository;
use App\Repositories\ProvinceRepositoryInterface;
use App\Repositories\Contracts\ProvinceRepository;
use App\Repositories\ReviewRepositoryInterface;
use App\Repositories\Contracts\ReviewRepository;
use App\Repositories\RoleRepositoryInterface;
use App\Repositories\Contracts\RoleRepository;
use App\Repositories\ShippingAddressRepositoryInterface;
use App\Repositories\Contracts\ShippingAddressRepository;
use App\Repositories\SubCategoryRepositoryInterface;
use App\Repositories\Contracts\SubCategoryRepository;
use App\Repositories\UserRepositoryInterface;
use App\Repositories\Contracts\UserRepository;
use App\Repositories\VariantRepositoryInterface;
use App\Repositories\Contracts\VariantRepository;
use App\Repositories\WardRepositoryInterface;
use App\Repositories\Contracts\WardRepository;
use App\Repositories\WarehouseDetailRepositoryInterface;
use App\Repositories\Contracts\WarehouseDetailRepository;
use App\Repositories\WarehouseRepositoryInterface;
use App\Repositories\Contracts\WarehouseRepository;
use App\Services\BaseServiceInterface;
use App\Services\Contracts\BaseService;
use App\Services\BrandServiceInterface;
use App\Services\Contracts\BrandService;
use App\Services\CartDetailServiceInterface;
use App\Services\Contracts\CartDetailService;
use App\Services\CartServiceInterface;
use App\Services\Contracts\CartService;
use App\Services\CategoryServiceInterface;
use App\Services\Contracts\CategoryService;
use App\Services\ContactServiceInterface;
use App\Services\Contracts\ContactService;
use App\Services\CustomerServiceInterface;
use App\Services\Contracts\CustomerService;
use App\Services\DistrictServiceInterface;
use App\Services\Contracts\DistrictService;
use App\Services\FavoriteProductServiceInterface;
use App\Services\Contracts\FavoriteProductService;
use App\Services\PasswordResetServiceInterface;
use App\Services\Contracts\PasswordResetService;
use App\Services\OrderDetailServiceInterface;
use App\Services\Contracts\OrderDetailService;
use App\Services\OrderServiceInterface;
use App\Services\Contracts\OrderService;
use App\Services\ProductImageServiceInterface;
use App\Services\Contracts\ProductImageService;
use App\Services\ProductServiceInterface;
use App\Services\Contracts\ProductService;
use App\Services\ProvinceServiceInterface;
use App\Services\Contracts\ProvinceService;
use App\Services\ReviewServiceInterface;
use App\Services\Contracts\ReviewService;
use App\Services\RoleServiceInterface;
use App\Services\Contracts\RoleService;
use App\Services\ShippingAddressServiceInterface;
use App\Services\Contracts\ShippingAddressService;
use App\Services\SubCategoryServiceInterface;
use App\Services\Contracts\SubCategoryService;
use App\Services\UserServiceInterface;
use App\Services\Contracts\UserService;
use App\Services\VariantServiceInterface;
use App\Services\Contracts\VariantService;
use App\Services\VnpayServiceInterface;
use App\Services\Contracts\VnpayService;
use App\Services\WardServiceInterface;
use App\Services\Contracts\WardService;
use App\Services\WarehouseDetailServiceInterface;
use App\Services\Contracts\WarehouseDetailService;
use App\Services\WarehouseServiceInterface;
use App\Services\Contracts\WarehouseService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(BaseServiceInterface::class, BaseService::class);
        $this->app->bind(BaseRepositoryInterface::class, BaseRepository::class);

        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);

        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(CustomerServiceInterface::class, CustomerService::class);

        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(RoleServiceInterface::class, RoleService::class);

        $this->app->bind(ProvinceRepositoryInterface::class, ProvinceRepository::class);
        $this->app->bind(ProvinceServiceInterface::class, ProvinceService::class);

        $this->app->bind(DistrictRepositoryInterface::class, DistrictRepository::class);
        $this->app->bind(DistrictServiceInterface::class, DistrictService::class);

        $this->app->bind(WardRepositoryInterface::class, WardRepository::class);
        $this->app->bind(WardServiceInterface::class, WardService::class);

        $this->app->bind(ShippingAddressRepositoryInterface::class, ShippingAddressRepository::class);
        $this->app->bind(ShippingAddressServiceInterface::class, ShippingAddressService::class);

        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(CategoryServiceInterface::class, CategoryService::class);

        $this->app->bind(ContactRepositoryInterface::class, ContactRepository::class);
        $this->app->bind(ContactServiceInterface::class, ContactService::class);

        $this->app->bind(SubCategoryRepositoryInterface::class, SubCategoryRepository::class);
        $this->app->bind(SubCategoryServiceInterface::class, SubCategoryService::class);

        $this->app->bind(BrandRepositoryInterface::class, BrandRepository::class);
        $this->app->bind(BrandServiceInterface::class, BrandService::class);

        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(ProductServiceInterface::class, ProductService::class);

        $this->app->bind(ProductImageRepositoryInterface::class, ProductImageRepository::class);
        $this->app->bind(ProductImageServiceInterface::class, ProductImageService::class);

        $this->app->bind(VariantRepositoryInterface::class, VariantRepository::class);
        $this->app->bind(VariantServiceInterface::class, VariantService::class);

        $this->app->bind(ReviewRepositoryInterface::class, ReviewRepository::class);
        $this->app->bind(ReviewServiceInterface::class, ReviewService::class);

        $this->app->bind(FavoriteProductRepositoryInterface::class, FavoriteProductRepository::class);
        $this->app->bind(FavoriteProductServiceInterface::class, FavoriteProductService::class);

        $this->app->bind(PasswordResetCodeRepositoryInterface::class, PasswordResetCodeRepository::class);
        $this->app->bind(PasswordResetServiceInterface::class, PasswordResetService::class);

        $this->app->bind(CartRepositoryInterface::class, CartRepository::class);
        $this->app->bind(CartServiceInterface::class, CartService::class);

        $this->app->bind(CartDetailRepositoryInterface::class, CartDetailRepository::class);
        $this->app->bind(CartDetailServiceInterface::class, CartDetailService::class);

        $this->app->bind(OrderRepositoryInterface::class, OrderRepository::class);
        $this->app->bind(OrderServiceInterface::class, OrderService::class);

        $this->app->bind(OrderDetailRepositoryInterface::class, OrderDetailRepository::class);
        $this->app->bind(OrderDetailServiceInterface::class, OrderDetailService::class);

        $this->app->bind(VnpayServiceInterface::class, VnpayService::class);

        $this->app->bind(WarehouseRepositoryInterface::class, WarehouseRepository::class);
        $this->app->bind(WarehouseServiceInterface::class, WarehouseService::class);

        $this->app->bind(WarehouseDetailRepositoryInterface::class, WarehouseDetailRepository::class);
        $this->app->bind(WarehouseDetailServiceInterface::class, WarehouseDetailService::class);
    }
}
