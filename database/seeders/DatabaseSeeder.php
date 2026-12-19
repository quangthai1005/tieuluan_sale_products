<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Customer;
use App\Models\District;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Province;
use App\Models\Role;
use App\Models\SubCategory;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->seedRoles();
        $admin = $this->seedUsers();
        $locations = $this->seedLocations();
        $this->seedCatalog();
        $this->seedProducts();
        $this->seedOrders($admin, $locations);
    }

    private function seedRoles()
    {
        Role::create(['name' => 'Quản trị viên', 'slug' => 'admin']);
        Role::create(['name' => 'Khách hàng', 'slug' => 'customer']);
        Role::create(['name' => 'Quản lý đơn hàng', 'slug' => 'order_manager']);
        Role::create(['name' => 'Quản lý sản phẩm', 'slug' => 'product_manager']);
        Role::create(['name' => 'Quản lý danh mục', 'slug' => 'category_manager']);
    }

    private function seedUsers()
    {
        $roles = Role::pluck('id', 'slug');

        // Nhân viên / quản trị (bảng users)
        $staff = [
            ['name' => 'Quản trị viên', 'email' => 'thaipc0503@gmail.com', 'phone' => '0900000001', 'role' => 'admin'],
            ['name' => 'Quản lý đơn hàng', 'email' => 'order@gmail.com', 'phone' => '0900000011', 'role' => 'order_manager'],
            ['name' => 'Quản lý sản phẩm', 'email' => 'product@gmail.com', 'phone' => '0900000012', 'role' => 'product_manager'],
            ['name' => 'Quản lý danh mục', 'email' => 'category@gmail.com', 'phone' => '0900000013', 'role' => 'category_manager'],
        ];

        $admin = null;

        foreach ($staff as $item) {
            $user = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => '123456',
                'phone' => $item['phone'],
                'is_active' => true,
                'address' => '123 Lê Lợi, Quận 1',
            ]);
            $user->roles()->attach($roles[$item['role']]);

            if ($item['role'] === 'admin') {
                $admin = $user;
            }
        }

        // Khách hàng (bảng customers)
        $customers = [
            ['name' => 'Nguyễn Văn An', 'email' => 'an@gmail.com', 'phone' => '0900000002'],
            ['name' => 'Trần Thị Bình', 'email' => 'binh@gmail.com', 'phone' => '0900000003'],
        ];

        foreach ($customers as $item) {
            $customer = Customer::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => '123456',
                'phone' => $item['phone'],
                'is_active' => true,
                'address' => '456 Nguyễn Huệ, Quận 1',
            ]);
            Cart::create(['customer_id' => $customer->id]);
        }

        return $admin;
    }

    private function seedLocations()
    {
        $provinces = [
            ['code' => '01', 'name' => 'Hà Nội'],
            ['code' => '79', 'name' => 'TP. Hồ Chí Minh'],
            ['code' => '48', 'name' => 'Đà Nẵng'],
            ['code' => '92', 'name' => 'Cần Thơ'],
            ['code' => '31', 'name' => 'Hải Phòng'],
        ];

        $result = [];

        foreach ($provinces as $item) {
            $province = Province::create([
                'code' => $item['code'],
                'type' => 'Thành phố Trung ương',
                'name' => $item['name'],
                'full_name' => 'Thành phố ' . $item['name'],
                'region_code' => $item['code'],
                'region_name' => 'Vùng ' . $item['name'],
                'is_active' => true,
            ]);

            $districts = [];

            for ($i = 1; $i <= 3; $i++) {
                $district = District::create([
                    'province_id' => $province->id,
                    'code' => $item['code'] . $i,
                    'type' => 'Quận',
                    'name' => 'Quận ' . $i,
                    'full_name' => 'Quận ' . $i . ', ' . $item['name'],
                    'city_code' => $item['code'],
                    'is_active' => true,
                ]);

                $wards = [];

                for ($j = 1; $j <= 3; $j++) {
                    $wards[] = Ward::create([
                        'district_id' => $district->id,
                        'code' => $item['code'] . $i . $j,
                        'type' => 'Phường',
                        'name' => 'Phường ' . $j,
                        'full_name' => 'Phường ' . $j . ', Quận ' . $i . ', ' . $item['name'],
                        'city_code' => $district->code,
                        'is_active' => true,
                    ]);
                }

                $districts[] = ['district' => $district, 'wards' => $wards];
            }

            $result[] = ['province' => $province, 'districts' => $districts];
        }

        return $result;
    }

    private function seedCatalog()
    {
        $categories = [
            'Điện thoại' => ['iPhone', 'Samsung', 'Xiaomi'],
            'Laptop' => ['MacBook', 'Dell', 'Asus'],
            'Máy tính bảng' => ['iPad', 'Galaxy Tab'],
            'Phụ kiện' => ['Tai nghe', 'Sạc dự phòng'],
            'Đồng hồ thông minh' => ['Apple Watch', 'Galaxy Watch'],
        ];

        foreach ($categories as $categoryName => $subCategories) {
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'status' => true,
                'sort' => 0,
            ]);
            $category->update(['image' => '/images/categories/cat-' . $category->id . '.jpg']);

            foreach ($subCategories as $subCategoryName) {
                $sub = SubCategory::create([
                    'name' => $subCategoryName,
                    'slug' => Str::slug($subCategoryName),
                    'status' => true,
                ]);
                $category->subCategories()->attach($sub->id);
            }
        }

        $brands = ['Apple', 'Samsung', 'Xiaomi', 'Dell', 'Asus', 'Sony'];
        foreach ($brands as $brand) {
            Brand::create([
                'name' => $brand,
                'slug' => Str::slug($brand),
                'status' => true,
            ]);
        }
    }

    private function seedProducts()
    {
        $products = [
            ['iPhone 15 Pro Max', 'Điện thoại', 'iPhone', 'Apple', 29990000, true],
            ['iPhone 14', 'Điện thoại', 'iPhone', 'Apple', 19990000, false],
            ['Samsung Galaxy S24 Ultra', 'Điện thoại', 'Samsung', 'Samsung', 27990000, true],
            ['Samsung Galaxy A55', 'Điện thoại', 'Samsung', 'Samsung', 9990000, false],
            ['Xiaomi 14', 'Điện thoại', 'Xiaomi', 'Xiaomi', 15990000, true],
            ['MacBook Pro 14 M3', 'Laptop', 'MacBook', 'Apple', 49990000, true],
            ['MacBook Air 13 M2', 'Laptop', 'MacBook', 'Apple', 26990000, false],
            ['Dell XPS 13', 'Laptop', 'Dell', 'Dell', 32990000, false],
            ['Asus ROG Strix G16', 'Laptop', 'Asus', 'Asus', 35990000, true],
            ['iPad Pro 11 M2', 'Máy tính bảng', 'iPad', 'Apple', 21990000, true],
            ['Samsung Galaxy Tab S9', 'Máy tính bảng', 'Galaxy Tab', 'Samsung', 19990000, false],
            ['AirPods Pro 2', 'Phụ kiện', 'Tai nghe', 'Apple', 5990000, true],
            ['Sony WH-1000XM5', 'Phụ kiện', 'Tai nghe', 'Sony', 7990000, false],
            ['Sạc dự phòng Anker 20000mAh', 'Phụ kiện', 'Sạc dự phòng', 'Sony', 1290000, false],
            ['Apple Watch Series 9', 'Đồng hồ thông minh', 'Apple Watch', 'Apple', 10990000, true],
            ['Samsung Galaxy Watch 6', 'Đồng hồ thông minh', 'Galaxy Watch', 'Samsung', 6990000, false],
        ];

        foreach ($products as $index => $item) {
            [$title, $categoryName, $subName, $brandName, $price, $featured] = $item;

            $category = Category::where('name', $categoryName)->first();
            $subCategory = SubCategory::where('name', $subName)->first();
            $brand = Brand::where('name', $brandName)->first();

            $product = Product::create([
                'category_id' => $category->id ?? null,
                'sub_category_id' => $subCategory->id ?? null,
                'brand_id' => $brand->id ?? null,
                'title' => $title,
                'slug' => Str::slug($title),
                'description' => $title . ' chính hãng, bảo hành đầy đủ, hiệu năng vượt trội và thiết kế sang trọng.',
                'original_price' => $price,
                'is_featured' => $featured,
                'product_type' => 'new',
                'sku' => 'SKU' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'barcode' => '893' . rand(1000000, 9999999),
                'qty' => rand(10, 100),
                'specifications' => 'Màn hình cao cấp, pin bền bỉ, camera chất lượng cao.',
                'warranty_period' => '12 tháng',
                'warranty_policy' => 'Bảo hành chính hãng 12 tháng, 1 đổi 1 trong 30 ngày đầu.',
            ]);

            for ($i = 1; $i <= 2; $i++) {
                $product->images()->create([
                    'image' => '/images/products/sp-' . $product->id . '-' . $i . '.jpg',
                    'type' => 'gallery',
                    'sort_order' => $i,
                ]);
            }

            $product->variants()->create([
                'variant_name' => 'Tiêu chuẩn',
                'price' => $price,
                'original_price' => $price,
                'discount_percentage' => 0,
                'sku' => $product->sku . '-STD',
                'qty' => 50,
            ]);

            if (in_array($categoryName, ['Điện thoại', 'Laptop', 'Máy tính bảng'])) {
                $product->variants()->create([
                    'variant_name' => 'Cao cấp',
                    'price' => $price + 3000000,
                    'original_price' => $price + 4000000,
                    'discount_percentage' => 5,
                    'sku' => $product->sku . '-PRO',
                    'qty' => 20,
                ]);
            }
        }
    }

    private function seedOrders(User $admin, array $locations)
    {
        $customer = Customer::where('email', 'an@gmail.com')->first();
        $products = Product::with('variants')->limit(3)->get();
        $province = $locations[1]['province'];
        $district = $locations[1]['districts'][0]['district'];
        $ward = $locations[1]['districts'][0]['wards'][0];

        $order = Order::create([
            'customer_id' => $customer->id,
            'user_id' => $admin->id,
            'province_id' => $province->id,
            'district_id' => $district->id,
            'ward_id' => $ward->id,
            'order_code' => 'ORD' . now()->format('YmdHis') . '01',
            'billing_full_name' => $customer->name,
            'billing_email' => $customer->email,
            'billing_address' => '456 Nguyễn Huệ, Quận 1',
            'billing_telephone' => $customer->phone,
            'payment_method' => 'cod',
            'note' => 'Giao hàng trong giờ hành chính',
            'shipping_fee' => 30000,
            'total_amount' => 0,
            'status' => 'pending',
        ]);

        $total = 0;
        foreach ($products as $product) {
            $variant = $product->variants->first();
            $price = $variant->price ?? $product->original_price;
            $qty = 1;
            $lineTotal = $price * $qty;
            $total += $lineTotal;

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'variant_id' => $variant->id ?? null,
                'product_name' => $product->title,
                'price' => $price,
                'quantity' => $qty,
                'total_price' => $lineTotal,
            ]);
        }

        $order->update(['total_amount' => $total + $order->shipping_fee]);
    }
}
