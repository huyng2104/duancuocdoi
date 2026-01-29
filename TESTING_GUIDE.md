# 🧪 Testing Guide - Quản Lý Biến Thể Sản Phẩm Admin

## Giới Thiệu

Hướng dẫn chi tiết để kiểm tra và sử dụng hệ thống quản lý biến thể sản phẩm trong bảng điều khiển admin.

---

## 🚀 Khởi Động Ứng Dụng

### 1. Bắt Đầu Server

```bash
cd c:\laragon\www\duantotnghiep-main
php artisan serve --host=127.0.0.1 --port=8000
```

### 2. Truy Cập Admin

```
URL: http://127.0.0.1:8000/admin/products
```

---

## ✅ Test Cases - Quản Lý Sản Phẩm

### Test 1: Tạo Sản Phẩm Mới

1. Truy cập: `http://127.0.0.1:8000/admin/products`
2. Click button "Thêm sản phẩm" (xanh)
3. Điền thông tin:
    - **Tên sản phẩm**: "Áo thun nam"
    - **Slug**: "ao-thun-nam"
    - **Mô tả**: "Áo thun chất lượng cao"
    - **Giá**: 150000
    - **SKU**: "AO-001"
    - **Số lượng tồn kho**: 100
4. Chọn "Kích hoạt"
5. Click "Lưu sản phẩm"
6. **Expected**:
    - ✅ Redirect về danh sách sản phẩm
    - ✅ Thông báo "Sản phẩm đã được thêm thành công!"
    - ✅ Sản phẩm hiển thị trong danh sách

### Test 2: Sửa Sản Phẩm

1. Từ danh sách sản phẩm, click icon sửa (bút chì)
2. Cập nhật:
    - **Tên**: "Áo thun nam cao cấp"
    - **Giá**: 180000
3. Click "Cập nhật sản phẩm"
4. **Expected**:
    - ✅ Thông báo thành công
    - ✅ Dữ liệu được cập nhật

### Test 3: Xem Chi Tiết Sản Phẩm

1. Từ danh sách, click vào tên sản phẩm
2. **Expected**:
    - ✅ Hiển thị toàn bộ thông tin sản phẩm
    - ✅ Button "Quản lý biến thể"
    - ✅ Button sửa và xóa

---

## ✅ Test Cases - Quản Lý Biến Thể

### Test 4: Tạo Biến Thể Sản Phẩm

1. Từ danh sách sản phẩm, chọn sản phẩm "Áo thun nam"
2. Click button "Quản lý biến thể"
3. Click button "Thêm biến thể" (xanh)
4. Điền thông tin:
    - **Tên biến thể**: "Áo thun - Size M - Màu Xanh"
    - **SKU**: "AO-001-M-XANH"
    - **Chọn màu**: Click color picker → Chọn xanh dương (#0066cc)
    - **Kích cỡ**: Chọn "M"
    - **Chất liệu**: "Cotton 100%"
    - **Chênh lệch giá**: 0
    - **Số lượng kho**: 50
    - **URL hình ảnh**: "https://example.com/image1.jpg"
5. Chọn "Kích hoạt"
6. Click "Lưu biến thế"
7. **Expected**:
    - ✅ Redirect về danh sách biến thể
    - ✅ Thông báo "Biến thể sản phẩm đã được thêm thành công!"
    - ✅ Biến thể hiển thị trong danh sách

### Test 5: Kiểm Tra Validation - SKU Unique

1. Tạo biến thể thứ 2 với cùng SKU như biến thể 1
2. **Expected**:
    - ❌ Hiển thị lỗi: "SKU has already been taken"
    - ✅ Form không submit

### Test 6: Kiểm Tra Validation - Required Fields

1. Tạo biến thể nhưng bỏ trống:
    - Tên biến thể (required)
    - SKU (required)
    - Chênh lệch giá (required)
    - Số lượng kho (required)
2. Click "Lưu biến thể"
3. **Expected**:
    - ❌ Hiển thị lỗi validation cho từng trường
    - ✅ Fields highlight màu đỏ

### Test 7: Xem Danh Sách Biến Thể

1. Truy cập danh sách biến thể của sản phẩm
2. **Expected**:
    - ✅ Bảng hiển thị tất cả biến thể
    - ✅ Hiển thị: STT, Tên, SKU, Màu (preview), Kích cỡ, Chênh lệch giá, Kho, Trạng thái
    - ✅ Color preview box hiển thị màu chính xác
    - ✅ Stock badges: xanh (>10), vàng (1-10), đỏ (0)
    - ✅ Phân trang nếu >15 items

### Test 8: Xem Chi Tiết Biến Thể

1. Từ danh sách biến thể, click tên biến thể
2. **Expected**:
    - ✅ Hiển thị "Thông tin biến thể":
        - Tên, SKU (badge), Màu (color box + name), Kích cỡ, Chất liệu
    - ✅ Hiển thị "Thông tin giá và kho":
        - Giá cơ bản, Chênh lệch giá, Giá cuối cùng, Số lượng, Trạng thái
    - ✅ Giá cuối cùng = Giá sản phẩm + Chênh lệch (150000 + 0 = 150000đ)
    - ✅ Hiển thị hình ảnh (nếu có)
    - ✅ Hiển thị timestamps (Tạo lúc, Cập nhật lúc)

### Test 9: Sửa Biến Thể

1. Từ danh sách biến thể, click icon sửa
2. Cập nhật:
    - **Kích cỡ**: Thay từ "M" thành "L"
    - **Chênh lệch giá**: Thay từ 0 thành 20000
    - **Số lượng kho**: Thay từ 50 thành 35
3. Click "Cập nhật biến thể"
4. **Expected**:
    - ✅ Redirect về danh sách
    - ✅ Thông báo "Biến thể sản phẩm đã được cập nhật thành công!"
    - ✅ Dữ liệu cập nhật hiển thị đúng

### Test 10: Kiểm Tra Tính Toán Giá

1. Tạo biến thể với chênh lệch giá = +50000
    - Giá sản phẩm: 150000
    - Chênh lệch: +50000
2. Xem chi tiết biến thể
3. **Expected**:
    - ✅ Giá cuối cùng = 200000đ (150000 + 50000)

### Test 11: Xóa Biến Thể

1. Từ danh sách biến thể, click icon xóa (thùng rác)
2. **Expected**:
    - ✅ Popup xác nhận: "Bạn chắc chắn muốn xóa?"
3. Click OK
4. **Expected**:
    - ✅ Redirect về danh sách
    - ✅ Thông báo "Biến thể sản phẩm đã được xóa thành công!"
    - ✅ Biến thể không còn trong danh sách

### Test 12: Xóa Biến Thể từ Form Edit

1. Từ danh sách, mở form sửa biến thể
2. Scroll xuống, click button xóa (đỏ)
3. **Expected**:
    - ✅ Popup xác nhận
    - ✅ Xóa thành công

### Test 13: Phân Trang

1. Tạo 16+ biến thể
2. Xem danh sách biến thể
3. **Expected**:
    - ✅ Chỉ 15 items hiển thị trên trang 1
    - ✅ Pagination links xuất hiện
    - ✅ Click trang tiếp theo → hiển thị items 16-30

---

## 🎨 Test Cases - UI/UX

### Test 14: Responsive Design - Desktop

1. Truy cập bất kỳ trang nào
2. **Expected**:
    - ✅ Sidebar 250px cố định bên trái
    - ✅ Topbar header
    - ✅ Content area responsive
    - ✅ Layout đẹp, không bị lệch

### Test 15: Responsive Design - Tablet (768px)

1. Zoom trình duyệt về 70%
2. **Expected**:
    - ✅ Sidebar vẫn hiển thị
    - ✅ Bảng có thể scroll ngang
    - ✅ Buttons vẫn dùng được

### Test 16: Navigation - Sidebar

1. Truy cập danh sách biến thể
2. **Expected**:
    - ✅ "Sản phẩm" link ở sidebar active
    - ✅ "Quay lại Sản phẩm" link xuất hiện
    - ✅ Click "Quay lại Sản phẩm" → về danh sách sản phẩm

### Test 17: Color Preview

1. Tạo biến thể với màu #FF0000 (đỏ)
2. Xem danh sách
3. **Expected**:
    - ✅ Color box hiển thị màu đỏ
    - ✅ Tên màu hiển thị cạnh box

### Test 18: Status Badges

1. Tạo 3 biến thể với stock khác nhau:
    - Biến thể 1: 50 (>10)
    - Biến thể 2: 5 (1-10)
    - Biến thể 3: 0 (=0)
2. Xem danh sách
3. **Expected**:
    - ✅ Badge 50: xanh (bg-success)
    - ✅ Badge 5: vàng (bg-warning)
    - ✅ Badge 0: đỏ (bg-danger)

---

## 🔗 Test Cases - Routing

### Test 19: Route Names Validation

1. Kiểm tra file `routes/web.php`
2. **Expected**:
    - ✅ Routes có prefix `admin.`
    - ✅ Variants routes có name `admin.variants.*`
    - ✅ Product routes có name `admin.products.*`

### Test 20: Model Binding

1. Truy cập URL không hợp lệ: `/admin/products/999/variants`
2. **Expected**:
    - ✅ Hiển thị 404 error (product không tồn tại)

### Test 21: Relationship Validation

1. Tạo variant cho product A (ID=1)
2. Thử truy cập: `/admin/products/2/variants/1/edit`
    - (Variant ID=1 không phải của product ID=2)
3. **Expected**:
    - ✅ Hiển thị 404 error

---

## 📊 Test Cases - Database

### Test 22: Data Persistence

1. Tạo sản phẩm và biến thể
2. Tắt browser, khởi động lại
3. Truy cập danh sách
4. **Expected**:
    - ✅ Dữ liệu vẫn tồn tại
    - ✅ Không mất dữ liệu

### Test 23: Database Integrity

1. Xóa sản phẩm có biến thể
2. **Expected**:
    - ✅ Sản phẩm được xóa
    - ✅ (Foreign key behavior: cascade delete hoặc restrict)

---

## 🐛 Bug Testing

### Test 24: XSS Prevention

1. Tạo biến thể với tên: `<script>alert('XSS')</script>`
2. **Expected**:
    - ✅ Script không chạy
    - ✅ HTML escape hiển thị text raw

### Test 25: SQL Injection Prevention

1. Tạo biến thể với SKU: `'; DROP TABLE product_variants;--`
2. **Expected**:
    - ✅ SKU được escape
    - ✅ Table không bị drop
    - ✅ Validation reject hoặc treat as string

---

## 📋 Checklist Hoàn Chỉnh

### ✅ Functionality

- [ ] Tạo sản phẩm mới
- [ ] Sửa sản phẩm
- [ ] Xem chi tiết sản phẩm
- [ ] Xóa sản phẩm
- [ ] Tạo biến thể mới
- [ ] Sửa biến thể
- [ ] Xem chi tiết biến thể
- [ ] Xóa biến thể
- [ ] Phân trang hoạt động
- [ ] Tính toán giá tự động

### ✅ Validation

- [ ] SKU unique validation
- [ ] Required fields validation
- [ ] URL format validation
- [ ] Error messages display
- [ ] Form highlight errors

### ✅ UI/UX

- [ ] Sidebar navigation
- [ ] Responsive design
- [ ] Color preview
- [ ] Status badges
- [ ] Active links
- [ ] Buttons work
- [ ] Icons display
- [ ] Notifications show

### ✅ Security

- [ ] XSS prevention
- [ ] SQL injection prevention
- [ ] CSRF token present
- [ ] Model binding validation
- [ ] Relationship validation

### ✅ Performance

- [ ] Page load fast
- [ ] No console errors
- [ ] Pagination efficient
- [ ] Images load properly

---

## 🚨 Troubleshooting

### Issue 1: 404 on Routes

- **Giải pháp**: Check `routes/web.php` có route không
- **Command**: `php artisan route:list | grep variants`

### Issue 2: View Not Found

- **Giải pháp**: Check file tồn tại ở `resources/views/admin/variants/`
- **Kiểm tra**: File names case-sensitive

### Issue 3: Model Binding Fails

- **Giải pháp**: Check model parameter binding ở controller
- **Verify**: Route model binding active

### Issue 4: Validation Fails

- **Giải pháp**: Check validation rules ở controller
- **Verify**: Database column names match

### Issue 5: SKU Already Exists Error

- **Giải pháp**: Use different SKU
- **Or**: Change existing variant SKU

---

## 🎓 Useful Commands

```bash
# Check routes
php artisan route:list | grep admin

# Run migrations
php artisan migrate --force

# Clear cache
php artisan cache:clear

# Seed database (if seeder created)
php artisan db:seed

# View database
mysql -h 127.0.0.1 -u root -p laravel
SELECT * FROM product_variants;

# Watch for changes (if using vite)
npm run dev
```

---

## 📝 Notes

- Tất cả SKU phải unique
- Giá chênh lệch có thể âm (giảm giá)
- Chỉ biến thể active mới hiển thị frontend
- Color picker tự động save hex color
- Timestamps tự động set (created_at, updated_at)

---

**Kiểm tra hoàn toàn: Tất cả tests nên pass ✅**
