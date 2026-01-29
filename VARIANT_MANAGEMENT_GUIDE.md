# Hướng dẫn Sử dụng Quản Lý Biến Thể Sản Phẩm Admin

## Giới Thiệu

Hệ thống quản lý biến thể sản phẩm đã được tích hợp hoàn toàn vào bảng điều khiển admin. Bạn có thể thêm, sửa, xóa và xem chi tiết các biến thể sản phẩm từ giao diện quản trị.

## Truy Cập Admin Panel

### URL:

```
http://127.0.0.1:8000/admin/products
```

## Các Tính Năng

### 1. Quản Lý Sản Phẩm

- **Liệt kê sản phẩm**: `/admin/products`
- **Thêm sản phẩm**: `/admin/products/create`
- **Sửa sản phẩm**: `/admin/products/{id}/edit`
- **Xem chi tiết sản phẩm**: `/admin/products/{id}`

### 2. Quản Lý Biến Thể Sản Phẩm

#### Liệt Kê Biến Thể

- URL: `/admin/products/{id}/variants`
- Hiển thị tất cả biến thể của một sản phẩm
- Các thông tin hiển thị:
    - STT
    - Tên biến thể
    - SKU (mã sản phẩm)
    - Màu sắc (với preview màu)
    - Kích cỡ (XS, S, M, L, XL, XXL)
    - Chênh lệch giá
    - Số lượng kho
    - Trạng thái (Kích hoạt/Vô hiệu)
    - Hành động (Sửa, Xóa)

#### Thêm Biến Thể Mới

- URL: `/admin/products/{id}/variants/create`
- Form nhập các thông tin:
    - **Tên biến thể** (bắt buộc)
    - **SKU** (bắt buộc, phải unique)
    - **Màu sắc** (tùy chọn, với color picker)
    - **Kích cỡ** (tùy chọn)
    - **Chất liệu** (tùy chọn)
    - **Chênh lệch giá** (bắt buộc)
    - **Số lượng kho** (bắt buộc)
    - **URL Hình ảnh** (tùy chọn)
    - **Kích hoạt** (checkbox)

#### Sửa Biến Thể

- URL: `/admin/products/{id}/variants/{variant_id}/edit`
- Cập nhật thông tin biến thể hiện tại

#### Xem Chi Tiết Biến Thể

- URL: `/admin/products/{id}/variants/{variant_id}`
- Hiển thị toàn bộ thông tin chi tiết:
    - Thông tin biến thể (tên, SKU, màu, kích cỡ, chất liệu)
    - Thông tin giá cả (giá cơ bản, chênh lệch, giá cuối cùng)
    - Thông tin kho (số lượng, trạng thái)
    - Hình ảnh biến thể (nếu có)
    - Thời gian tạo/cập nhật

#### Xóa Biến Thể

- Xóa từ danh sách hoặc trong form edit
- Yêu cầu xác nhận trước khi xóa

## Cấu Trúc File

```
resources/views/
├── layouts/
│   └── admin/
│       └── app.blade.php          # Layout admin chính
├── admin/
│   ├── products/
│   │   ├── index.blade.php        # Liệt kê sản phẩm
│   │   ├── create.blade.php       # Thêm sản phẩm
│   │   ├── edit.blade.php         # Sửa sản phẩm
│   │   └── show.blade.php         # Chi tiết sản phẩm
│   └── variants/
│       ├── index.blade.php        # Liệt kê biến thể
│       ├── create.blade.php       # Thêm biến thể
│       ├── edit.blade.php         # Sửa biến thể
│       └── show.blade.php         # Chi tiết biến thể

app/Http/Controllers/
├── ProductController.php           # Xử lý sản phẩm
└── ProductVariantController.php    # Xử lý biến thể

app/Models/
├── Product.php                     # Model sản phẩm
└── ProductVariant.php              # Model biến thể

routes/
└── web.php                         # Định tuyến ứng dụng

database/migrations/
└── 2026_01_29_051926_create_product_variants_table.php
```

## Mô Hình Dữ Liệu

### Bảng Products

| Cột         | Kiểu    | Mô Tả          |
| ----------- | ------- | -------------- |
| id          | INT     | Khóa chính     |
| name        | VARCHAR | Tên sản phẩm   |
| slug        | VARCHAR | URL slug       |
| description | TEXT    | Mô tả sản phẩm |
| price       | DECIMAL | Giá cơ bản     |
| sku         | VARCHAR | Mã sản phẩm    |
| stock       | INT     | Số lượng tổng  |
| is_active   | BOOLEAN | Trạng thái     |

### Bảng Product Variants

| Cột              | Kiểu    | Mô Tả                |
| ---------------- | ------- | -------------------- |
| id               | INT     | Khóa chính           |
| product_id       | INT     | FK tới products      |
| name             | VARCHAR | Tên biến thể         |
| sku              | VARCHAR | Mã biến thể (unique) |
| color            | VARCHAR | Màu sắc              |
| size             | VARCHAR | Kích cỡ              |
| material         | VARCHAR | Chất liệu            |
| price_difference | DECIMAL | Chênh lệch giá       |
| stock            | INT     | Số lượng biến thể    |
| image_url        | VARCHAR | URL hình ảnh         |
| is_active        | BOOLEAN | Trạng thái           |

## Route Naming Convention

Tất cả các route sử dụng quy ước đặt tên với prefix `admin.`:

### Product Routes

- `admin.products.index` - Danh sách sản phẩm
- `admin.products.create` - Form thêm sản phẩm
- `admin.products.store` - Lưu sản phẩm mới
- `admin.products.show` - Chi tiết sản phẩm
- `admin.products.edit` - Form sửa sản phẩm
- `admin.products.update` - Cập nhật sản phẩm
- `admin.products.destroy` - Xóa sản phẩm

### Variant Routes

- `admin.variants.index` - Danh sách biến thể (của sản phẩm)
- `admin.variants.create` - Form thêm biến thể
- `admin.variants.store` - Lưu biến thể mới
- `admin.variants.show` - Chi tiết biến thể
- `admin.variants.edit` - Form sửa biến thể
- `admin.variants.update` - Cập nhật biến thể
- `admin.variants.destroy` - Xóa biến thể

## Validation Rules

### Product Variant Validation

**Create/Store:**

- `name` - required|string|max:255
- `sku` - required|string|unique:product_variants
- `color` - nullable|string
- `size` - nullable|string
- `material` - nullable|string
- `price_difference` - required|numeric
- `stock` - required|integer|min:0
- `image_url` - nullable|url
- `is_active` - nullable|boolean

**Update:**

- `sku` - required|string|unique:product_variants,sku,{variant_id}
- Các trường khác tương tự như create

## Tính Năng Tính Toán Giá

Hệ thống tự động tính giá cuối cùng của biến thể:

```
Giá Cuối Cùng = Giá Sản Phẩm + Chênh Lệch Giá
```

Ví dụ:

- Giá sản phẩm: 100.000đ
- Chênh lệch giá: +20.000đ
- Giá cuối cùng: 120.000đ

Chênh lệch giá có thể âm (giảm giá) hoặc dương (tăng giá).

## Giao Diện Admin

### Sidebar Navigation

- **Quản Lý**
    - Sản phẩm (link đến danh sách sản phẩm)
    - Quay lại Sản phẩm (xuất hiện khi đang xem biến thể)
- **Khác**
    - Trang chủ (về trang web chính)

### Topbar

- Tiêu đề trang hiện tại
- Link "Xem trang web" (đến trang chủ)
- Menu người dùng (Hồ sơ, Đăng xuất)

### Features

- Responsive design (mobile-friendly)
- Color-coded badges (trạng thái, số lượng)
- Loading animation cho hành động
- Breadcrumb navigation
- Xác nhận xóa với modal dialog

## Cách Sử Dụng - Step by Step

### 1. Tạo Sản Phẩm Mới

1. Truy cập `/admin/products`
2. Click "Thêm sản phẩm"
3. Điền thông tin sản phẩm
4. Click "Lưu sản phẩm"

### 2. Thêm Biến Thể cho Sản Phẩm

1. Truy cập danh sách sản phẩm
2. Click vào sản phẩm (hoặc button "Biến thể")
3. Tại chi tiết sản phẩm, click "Quản lý biến thể"
4. Click "Thêm biến thể"
5. Điền thông tin biến thể
6. Click "Lưu biến thể"

### 3. Sửa Biến Thể

1. Truy cập danh sách biến thể của sản phẩm
2. Click icon sửa (bút chì) ở hàng biến thể
3. Cập nhật thông tin
4. Click "Cập nhật biến thể"

### 4. Xóa Biến Thể

1. Truy cập danh sách biến thể
2. Click icon xóa (thùng rác)
3. Xác nhận xóa
4. Biến thể được xóa khỏi hệ thống

## Lưu Ý

- **SKU phải unique**: Mỗi biến thể phải có SKU khác nhau
- **Giá chênh lệch**: Có thể âm (giảm giá) hoặc dương (tăng giá)
- **Kích hoạt**: Chỉ những biến thể kích hoạt mới hiển thị ở front-end
- **Hình ảnh**: Nhập URL đầy đủ của hình ảnh (ví dụ: https://example.com/image.jpg)

## Troubleshooting

### Lỗi: "This route does not exist"

- Kiểm tra URL có đúng định dạng không
- Đảm bảo ID sản phẩm/biến thể tồn tại

### Lỗi: "SKU has already been taken"

- SKU phải unique, thử nhập SKU khác
- Hoặc kiểm tra xem SKU đã tồn tại ở sản phẩm khác

### Lỗi: Biến thể không hiển thị

- Kiểm tra checkbox "Kích hoạt" có được chọn không
- Kiểm tra database có dữ liệu không

## Phát Triển Tiếp

Các tính năng có thể phát triển tiếp:

- [ ] Upload hình ảnh trực tiếp (thay vì URL)
- [ ] Bulk edit/delete biến thể
- [ ] Search/filter biến thể theo tiêu chí
- [ ] Export/import biến thể (CSV)
- [ ] Lịch sử thay đổi (audit log)
- [ ] Quản lý tồn kho theo từng kho
