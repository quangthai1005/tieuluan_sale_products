# Mô tả các bảng & trường dữ liệu — CSDL `sale_products`

> Dự án: **ThaiHQDevShop** (website bán đồ công nghệ)
> Tài liệu giải thích từng bảng và ý nghĩa / công dụng của từng trường dữ liệu.

## Quy ước chung

| Ký hiệu | Ý nghĩa |
|---|---|
| `id` | Khóa chính, số nguyên tự tăng |
| `created_at` | Thời điểm bản ghi được tạo |
| `updated_at` | Thời điểm bản ghi được cập nhật lần cuối |
| `DECIMAL(15,2)` | Số thập phân tối đa 15 chữ số, 2 chữ số sau dấu phẩy (dùng cho tiền) |
| `foreign` (FK) | Khóa ngoại — tham chiếu tới bảng khác |
| `boolean` | Giá trị `true`/`false` (1/0) |
| `nullable` | Cho phép để trống (NULL) |

---

## 1. Nhóm địa lý hành chính

### 1.1. `provinces` — Tỉnh / Thành phố

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| code | string | Mã tỉnh/thành theo danh mục hành chính (dùng để đối chiếu) |
| type | string | Loại đơn vị: Tỉnh / Thành phố trực thuộc Trung ương |
| name | string | Tên ngắn (VD: "Cần Thơ") |
| full_name | string | Tên đầy đủ (VD: "Thành phố Cần Thơ") |
| description | text | Mô tả thêm (nếu có) |
| region_code | string | Mã vùng kinh tế (VD: vùng Đồng bằng sông Cửu Long) |
| region_name | string | Tên vùng kinh tế |
| is_active | boolean | Trạng thái sử dụng: `true` = đang dùng, `false` = ngừng dùng |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 1.2. `districts` — Quận / Huyện

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| province_id | bigint (FK) | Thuộc tỉnh/thành nào (`provinces.id`) |
| code | string | Mã quận/huyện |
| type | string | Loại đơn vị: Quận / Huyện / Thị xã / Thành phố thuộc tỉnh |
| name | string | Tên ngắn |
| full_name | string | Tên đầy đủ |
| description | text | Mô tả thêm |
| city_code | string | Mã tỉnh/thành mà quận huyện trực thuộc (dùng để đối chiếu, VD với đơn vị vận chuyển) |
| is_active | boolean | Trạng thái sử dụng |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 1.3. `wards` — Xã / Phường / Thị trấn

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| district_id | bigint (FK) | Thuộc quận/huyện nào (`districts.id`) |
| code | string | Mã xã/phường |
| type | string | Loại đơn vị: Xã / Phường / Thị trấn |
| name | string | Tên ngắn |
| full_name | string | Tên đầy đủ |
| description | text | Mô tả thêm |
| city_code | string | Mã tỉnh/thành mà xã phường trực thuộc |
| is_active | boolean | Trạng thái sử dụng |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

---

## 2. Nhóm xác thực & người dùng

### 2.1. `users` — Người dùng

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| province_id | bigint (FK) | Tỉnh/thành của người dùng (`provinces.id`) |
| district_id | bigint (FK) | Quận/huyện của người dùng (`districts.id`) |
| ward_id | bigint (FK) | Xã/phường của người dùng (`wards.id`) |
| name | string | Họ và tên |
| email | string | Email đăng nhập — **duy nhất** |
| password | string | Mật khẩu (đã được mã hóa/hash) |
| phone | string | Số điện thoại |
| is_active | boolean | Trạng thái tài khoản: `true` = hoạt động, `false` = bị khóa |
| address | string | Địa chỉ chi tiết (số nhà, đường) |
| birthday | date | Ngày sinh |
| remember_token | string | Token phục vụ chức năng "ghi nhớ đăng nhập" |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 2.2. `roles` — Vai trò

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| name | string | Tên vai trò (VD: "Quản trị viên", "Khách hàng") |
| slug | string | Định danh duy nhất dùng trong code (VD: `admin`, `customer`) |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 2.3. `user_roles` — Gán vai trò cho người dùng (bảng trung gian n–n)

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| user_id | bigint (FK) | Người dùng được gán vai trò (`users.id`) |
| role_id | bigint (FK) | Vai trò được gán (`roles.id`) |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

---

## 3. Nhóm danh mục & thương hiệu

### 3.1. `categories` — Danh mục (lớn)

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| name | string | Tên danh mục |
| slug | string | Định danh duy nhất dùng cho URL — **duy nhất** |
| status | boolean | Trạng thái hiển thị: `true` = hiện, `false` = ẩn |
| image | string | Đường dẫn ảnh đại diện danh mục |
| sort | int | Thứ tự sắp xếp khi hiển thị |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 3.2. `sub_categories` — Danh mục con

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| name | string | Tên danh mục con |
| slug | string | Định danh duy nhất dùng cho URL — **duy nhất** |
| status | boolean | Trạng thái hiển thị |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 3.3. `category_sub_category` — Liên kết danh mục ↔ danh mục con (n–n)

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| category_id | bigint (FK) | Danh mục (`categories.id`) |
| sub_category_id | bigint (FK) | Danh mục con (`sub_categories.id`) |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 3.4. `brands` — Thương hiệu

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| name | string | Tên thương hiệu |
| slug | string | Định danh duy nhất dùng cho URL — **duy nhất** |
| status | boolean | Trạng thái hiển thị |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

---

## 4. Nhóm sản phẩm

### 4.1. `products` — Sản phẩm

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| category_id | bigint (FK) | Thuộc danh mục nào (`categories.id`) |
| sub_category_id | bigint (FK) | Thuộc danh mục con nào (`sub_categories.id`) |
| brand_id | bigint (FK) | Thuộc thương hiệu nào (`brands.id`) |
| title | string | Tên sản phẩm |
| slug | string | Định danh duy nhất dùng cho URL — **duy nhất** |
| description | text | Mô tả sản phẩm |
| original_price | decimal(15,2) | Giá gốc của sản phẩm |
| is_featured | boolean | Sản phẩm nổi bật (hiển thị ở trang chủ) |
| product_type | string | Loại sản phẩm (phân loại nội bộ) |
| sku | string | Mã quản lý sản phẩm (Stock Keeping Unit) |
| barcode | string | Mã vạch sản phẩm |
| qty | int | Số lượng tồn kho hiển thị |
| specifications | text | Thông số kỹ thuật (dạng text/JSON) |
| warranty_period | string | Thời hạn bảo hành (VD: "12 tháng") |
| warranty_policy | text | Chính sách / nội dung bảo hành |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 4.2. `product_images` — Ảnh sản phẩm

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| product_id | bigint (FK) | Thuộc sản phẩm nào (`products.id`) |
| type | string | Loại ảnh (VD: ảnh chính, ảnh phụ, thumbnail) |
| image | string | Đường dẫn file ảnh |
| sort_order | int | Thứ tự hiển thị ảnh |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 4.3. `variants` — Biến thể sản phẩm

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| product_id | bigint (FK) | Thuộc sản phẩm nào (`products.id`) |
| variant_name | string | Tên biến thể (VD: "Đen - 256GB") |
| price | decimal(15,2) | Giá bán của biến thể |
| original_price | decimal(15,2) | Giá gốc của biến thể |
| discount_percentage | decimal(5,2) | Phần trăm giảm giá (%) |
| discount_start_date | date | Ngày bắt đầu giảm giá |
| discount_end_date | date | Ngày kết thúc giảm giá |
| sku | string | Mã quản lý của biến thể |
| qty | int | Số lượng tồn kho của biến thể |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

---

## 5. Nhóm kho

### 5.1. `warehouses` — Kho

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| user_id | bigint (FK) | Người phụ trách kho (`users.id`) |
| name | string | Tên kho |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 5.2. `warehouse_details` — Chi tiết tồn kho

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| warehouse_id | bigint (FK) | Thuộc kho nào (`warehouses.id`) |
| product_id | bigint (FK) | Sản phẩm lưu trong kho (`products.id`) |
| variant_id | bigint (FK) | Biến thể tương ứng (`variants.id`) |
| qty | int | Số lượng tồn trong kho |
| price | decimal(15,2) | Đơn giá (giá nhập/kho) |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

---

## 6. Nhóm tương tác người dùng

### 6.1. `favorite_products` — Sản phẩm yêu thích

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| user_id | bigint (FK) | Người dùng (`users.id`) |
| product_id | bigint (FK) | Sản phẩm được yêu thích (`products.id`) |
| variant_id | bigint (FK) | Biến thể được yêu thích (`variants.id`) |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 6.2. `reviews` — Đánh giá sản phẩm

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| product_id | bigint (FK) | Sản phẩm được đánh giá (`products.id`) |
| user_id | bigint (FK) | Người đánh giá (`users.id`) |
| comment | text | Nội dung bình luận / nhận xét |
| rating | tinyint | Số sao đánh giá (từ 1 đến 5, mặc định 5) |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

---

## 7. Nhóm giỏ hàng

### 7.1. `carts` — Giỏ hàng

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| user_id | bigint (FK) | Giỏ hàng của người dùng nào (`users.id`) |
| coupon_code | string | Mã giảm giá đang áp dụng cho giỏ |
| discount_amount | decimal(15,2) | Số tiền được giảm từ mã giảm giá |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 7.2. `cart_details` — Chi tiết giỏ hàng

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| cart_id | bigint (FK) | Thuộc giỏ hàng nào (`carts.id`) |
| product_id | bigint (FK) | Sản phẩm trong giỏ (`products.id`) |
| variant_id | bigint (FK) | Biến thể trong giỏ (`variants.id`) |
| qty | int | Số lượng sản phẩm |
| original_price | decimal(15,2) | Giá gốc tại thời điểm thêm vào giỏ |
| final_price | decimal(15,2) | Giá sau giảm tại thời điểm thêm vào giỏ |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

---

## 8. Nhóm đơn hàng

### 8.1. `shipping_addresses` — Địa chỉ giao hàng

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| user_id | bigint (FK) | Địa chỉ của người dùng nào (`users.id`) |
| province_id | bigint (FK) | Tỉnh/thành (`provinces.id`) |
| district_id | bigint (FK) | Quận/huyện (`districts.id`) |
| ward_id | bigint (FK) | Xã/phường (`wards.id`) |
| full_name | string | Tên người nhận |
| email | string | Email liên hệ |
| address | string | Địa chỉ chi tiết (số nhà, đường) |
| telephone | string | Số điện thoại người nhận |
| is_default | boolean | Địa chỉ mặc định: `true` = mặc định |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 8.2. `orders` — Đơn hàng

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| user_id | bigint (FK) | Người đặt hàng (`users.id`) |
| shipping_address_id | bigint (FK) | Địa chỉ giao hàng được chọn (`shipping_addresses.id`) |
| province_id | bigint (FK) | Tỉnh/thành giao hàng (`provinces.id`) |
| district_id | bigint (FK) | Quận/huyện giao hàng (`districts.id`) |
| ward_id | bigint (FK) | Xã/phường giao hàng (`wards.id`) |
| order_code | string | Mã đơn hàng — **duy nhất** (dùng để tra cứu) |
| billing_full_name | string | Tên người nhận (lưu tại thời điểm đặt) |
| billing_email | string | Email người nhận (lưu tại thời điểm đặt) |
| billing_address | string | Địa chỉ giao hàng (lưu tại thời điểm đặt) |
| billing_telephone | string | Số điện thoại người nhận (lưu tại thời điểm đặt) |
| payment_method | string | Hình thức thanh toán: `cod` (khi nhận hàng) / `vnpay` |
| payment_status | string | Trạng thái thanh toán: `unpaid` (chưa trả) / `paid` (đã trả) / `failed` (thất bại) |
| payment_transaction_no | string | Mã giao dịch trả về từ cổng thanh toán (VD: VNPay) |
| paid_at | timestamp | Thời điểm thanh toán thành công |
| note | text | Ghi chú của khách khi đặt hàng |
| shipping_fee | decimal(15,2) | Phí vận chuyển |
| total_amount | decimal(15,2) | Tổng tiền của đơn hàng |
| coupon_code | string | Mã giảm giá đã áp dụng cho đơn |
| status | string | Trạng thái đơn: `pending` / `confirmed` / `shipping` / `completed` / `cancelled` |
| cancel_reason | string | Lý do người dùng huỷ đơn (chỉ có giá trị khi đơn chuyển sang trạng thái `cancelled`) |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

### 8.3. `order_details` — Chi tiết đơn hàng

| Trường | Kiểu | Mô tả |
|---|---|---|
| id | bigint | Khóa chính |
| order_id | bigint (FK) | Thuộc đơn hàng nào (`orders.id`) |
| product_id | bigint (FK) | Sản phẩm (`products.id`) |
| variant_id | bigint (FK) | Biến thể (`variants.id`) |
| product_name | string | Tên sản phẩm (lưu tại thời điểm đặt — tránh sai lệch khi sản phẩm đổi tên) |
| price | decimal(15,2) | Đơn giá tại thời điểm đặt |
| quantity | int | Số lượng mua |
| total_price | decimal(15,2) | Thành tiền (= price × quantity) |
| created_at / updated_at | timestamp | Thời điểm tạo / cập nhật |

---

## Ghi chú

Ngoài 22 bảng nghiệp vụ ở trên, CSDL còn **1 bảng do Laravel sinh ra nhưng vẫn được dùng**:

- `sessions` — lưu phiên làm việc (session) của người dùng. Dự án cấu hình `SESSION_DRIVER=database` nên bảng này **đang được sử dụng** để duy trì trạng thái đăng nhập, **không được xóa**.

Hai bảng Laravel khác không dùng trong dự án đã được **gỡ bỏ**:

- `password_resets` — vốn dùng cho chức năng đặt lại mật khẩu qua email (dự án không có chức năng này).
- `failed_jobs` — vốn lưu các job xử lý nền thất bại (dự án dùng queue `sync`, không có job nền).

