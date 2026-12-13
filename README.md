# ThaiHQDevShop

Website thương mại điện tử bán đồ công nghệ (điện thoại, laptop, máy tính bảng, phụ kiện, đồng hồ thông minh).

Dự án xây dựng bằng **Laravel 10 + Inertia.js + Vue 3**, áp dụng mô hình **MRC (Model - Repository - Controller) + Service layer**.

## Tính năng

### Khách hàng
- Trang chủ, danh sách sản phẩm, tìm kiếm / lọc theo danh mục - thương hiệu
- Chi tiết sản phẩm (ảnh, biến thể, thông số, bảo hành)
- Đăng ký / đăng nhập / đăng xuất
- Giỏ hàng (thêm, cập nhật số lượng, xóa) — cập nhật số lượng qua AJAX
- Đặt hàng (chọn địa chỉ Tỉnh/Quận/Phường) với 2 hình thức thanh toán: **COD** và **VNPay** + trang đặt hàng thành công
- Thanh toán trực tuyến qua cổng **VNPay** (sandbox), tự động cập nhật trạng thái thanh toán của đơn hàng
- Xem danh sách và chi tiết đơn hàng của mình (kèm trạng thái thanh toán, hình thức, mã giao dịch)

### Quản trị (Admin)
- Dashboard thống kê
- Quản lý danh mục (Category), danh mục con (SubCategory), thương hiệu (Brand)
- Quản lý sản phẩm (thêm/sửa/xóa, upload ảnh, biến thể)
- Quản lý đơn hàng (xem, cập nhật trạng thái)
- Quản lý người dùng

## Công nghệ sử dụng

| Thành phần | Công nghệ |
|---|---|
| Backend | PHP 8.2+, Laravel 10 |
| Frontend | Inertia.js, Vue 3 (`<script setup>`), TailwindCSS |
| Build tool | Vite |
| Database | MySQL |
| Thư viện UI | SweetAlert2, NProgress, Axios, moment, Ziggy, FontAwesome |

## Yêu cầu môi trường

- PHP >= 8.2 (khuyến nghị 8.3) với các extension: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`
- Composer 2
- Node.js >= 16 và npm
- MySQL 8 (hoặc MariaDB tương thích)

## Cài đặt

```bash
# 1. Cài dependency PHP
composer install

# 2. Cài dependency JS
npm install

# 3. Tạo file môi trường
copy .env.example .env        # Windows
# cp .env.example .env        # Linux/macOS

# 4. Sinh APP_KEY
php artisan key:generate
```

Cấu hình kết nối database trong `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sale_products
DB_USERNAME=root
DB_PASSWORD=
```

Tạo database `sale_products`, sau đó migrate và seed dữ liệu mẫu:

```bash
php artisan migrate --seed
```

Build asset frontend và chạy ứng dụng:

```bash
npm run build          # build production
# hoặc khi phát triển:
npm run dev            # vite dev server

php artisan serve
```

Mở trình duyệt tại `http://localhost:8000`.

## Thanh toán VNPay (sandbox)

Hệ thống hỗ trợ thanh toán trực tuyến qua cổng **VNPay** (môi trường sandbox để test).

Cấu hình trong `.env`:

```env
VNPAY_TMN_CODE=          # mã website (Terminal Code) do VNPay cấp
VNPAY_HASH_SECRET=       # chuỗi bí mật để tạo/kiểm tra chữ ký
VNPAY_URL=https://sandbox.vnpayment.vn/paymentv2/vpcpay.html
VNPAY_RETURN_URL="${APP_URL}/payment/vnpay/return"
VNPAY_IPN_URL="${APP_URL}/payment/vnpay/ipn"
```

- Đăng ký tài khoản test và lấy `VNPAY_TMN_CODE`, `VNPAY_HASH_SECRET` tại https://sandbox.vnpayment.vn.
- Nếu chưa cấu hình, khi chọn thanh toán VNPay hệ thống sẽ báo lỗi và yêu cầu liên hệ quản trị viên.

**Luồng thanh toán:**

1. Khách chọn hình thức **VNPay** ở trang thanh toán → tạo đơn hàng (`payment_status = unpaid`).
2. Hệ thống dựng URL thanh toán có chữ ký `HMAC-SHA512` và chuyển hướng sang cổng VNPay.
3. VNPay xử lý giao dịch rồi phản hồi về 2 đầu:
   - **Return** (`GET /payment/vnpay/return`) — chuyển hướng trình duyệt của khách về; xác thực chữ ký rồi cập nhật trạng thái và đưa khách tới trang chi tiết đơn hàng.
   - **IPN** (`GET /payment/vnpay/ipn`) — VNPay gọi server-to-server để xác nhận kết quả (kiểm tra chữ ký, số tiền, chống xác nhận trùng) và trả về `RspCode`.
4. Cập nhật vào bảng `orders`: `payment_status` (`unpaid` / `paid` / `failed`), `payment_transaction_no` (mã giao dịch VNPay) và `paid_at` (thời điểm thanh toán thành công).

**Thành phần liên quan:**

| Thành phần | Đường dẫn |
|---|---|
| Cấu hình | `config/vnpay.php` |
| Service xử lý VNPay | `app/Services/Contracts/VnpayService.php` |
| Controller nhận kết quả | `app/Http/Controllers/Shop/PaymentController.php` |
| Tạo đơn + chuyển hướng | `app/Http/Controllers/Shop/CheckoutController.php` |
| Routes | `routes/web.php` (nhóm `payment/vnpay`) |

> Số tiền VNPay yêu cầu nhân 100 (`vnp_Amount = total_amount * 100`). Khi test, dùng thông tin thẻ test do VNPay sandbox cung cấp.

## Tài khoản mặc định (sau khi seed)

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị viên | `thaipc0503@gmail.com` | `123456` |
| Khách hàng | `an@gmail.com` | `123456` |
| Khách hàng | `binh@gmail.com` | `123456` |

- Trang quản trị: `/admin` (yêu cầu đăng nhập bằng tài khoản admin)

## Cấu trúc mã nguồn (MRC + Service layer)

```
app/
├── Http/Controllers/     # Shop/ (khách hàng) và Admin/
├── Models/               # Eloquent models
├── Repositories/
│   ├── {Name}RepositoryInterface.php     # Interface repository
│   └── Contracts/{Name}Repository.php    # Implement (extends BaseRepository)
└── Services/
    ├── {Name}ServiceInterface.php        # Interface service
    └── Contracts/{Name}Service.php       # Implement (extends BaseService)

resources/js/
├── Pages/                # Vue pages (Shop, Admin, Auth, ...)
├── Layouts/              # ShopLayout, AdminLayout
├── composables/          # Composition API dùng chung
└── app.js                # Entry point Inertia
```

- `ResponseBuilder::Success($data, $message)` — trả về JSON API `{status, code, message, data}`
- `InertiaResponseBuilder::Success(...)` — render Inertia page

## Ghi chú

- Các thư mục `node_modules/`, `vendor/`, `public/build/`, `.env` được loại trừ khỏi git.
- Ảnh sản phẩm / danh mục mẫu nằm trong `public/images/products` và `public/images/categories`.
- Icon sử dụng FontAwesome đặt tại `public/vendors/fontawesome`.
