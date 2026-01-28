# Flash Messages System Documentation

## Tổng Quan
Hệ thống flash message được xây dựng để hiển thị thông báo tạm thời (success/error/warning/info) sau khi thực hiện các hành động CRUD. Thông báo sẽ tự động biến mất sau 5 giây.

## Cấu Trúc Hoạt Động

### 1. **Flash Helper** (`helpers/flash.php`)
- `set_flash($type, $message)` - Lưu thông báo vào SESSION
- `get_flash($type)` - Lấy và xóa thông báo từ SESSION
- `has_flash($type)` - Kiểm tra thông báo có tồn tại
- `get_all_flash()` - Lấy tất cả thông báo

### 2. **Post-Redirect-Get Pattern (PRG)**
```
POST Request (Form Submit)
    ↓
Process Data (Add/Edit/Delete)
    ↓
Set Flash Message
    ↓
Redirect (Location Header)
    ↓
GET Request (Mới)
    ↓
Display Flash Message
    ↓
Auto Remove after 5 seconds
```

### 3. **Controller Actions**
Các action trong `ProductController.php` đều theo pattern PRG:

#### Add Product
```php
public function add() {
    if ($_POST) {
        // Validate
        // Upload & Create
        set_flash('success', '✅ Thêm sản phẩm thành công!');
        header("Location: index.php");
        exit;
    }
    require 'views/products/add.php';
}
```

#### Edit Product
```php
public function edit() {
    if ($_POST) {
        // Validate
        // Update
        set_flash('success', '✅ Cập nhật sản phẩm thành công!');
        header("Location: index.php?page=".$_GET['page']);
        exit;
    }
    require 'views/products/edit.php';
}
```

#### Delete Product
```php
public function delete() {
    $id = (int)$_GET['id'];
    // Validate & Delete
    set_flash('success', '✅ Xóa sản phẩm thành công!');
    header("Location: index.php?page=$page");
    exit;
}
```

## Message Types & Icons

| Type | Icon | Color | Usage |
|------|------|-------|-------|
| `success` | ✅ check-circle | Green (#28a745) | Hành động thành công |
| `error` | ⚠️ exclamation-circle | Red (#dc3545) | Lỗi xảy ra |
| `warning` | ⚠️ exclamation-triangle | Yellow (#ffc107) | Cảnh báo |
| `info` | ℹ️ info-circle | Blue (#17a2b8) | Thông tin |

## Giao Diện & Animation

### CSS Features
- **Slide-in animation**: Thông báo trượt vào từ phải
- **Progress bar**: Thanh tiến trình tự động mất sau 5s
- **Auto-dismiss**: Tự động biến mất sau 5 giây
- **Manual close**: Có nút X để đóng thủ công
- **Responsive**: Hiển thị đúp trên màn hình nhỏ

### HTML Structure
```html
<div class="alert-container" id="alertContainer"></div>

<!-- Alert Message -->
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i>
    <span>Message content</span>
    <button class="alert-close">×</button>
</div>
```

## Cách Sử Dụng

### Set Flash Message
```php
require_once 'helpers/flash.php';

// Success
set_flash('success', 'Thành công!');

// Error
set_flash('error', 'Có lỗi xảy ra!');

// Warning
set_flash('warning', 'Hãy chú ý!');

// Info
set_flash('info', 'Thông tin quan trọng');
```

### Display Flash Message
```php
<?php
require_once 'helpers/flash.php';

$flashes = get_all_flash();
foreach ($flashes as $type => $message):
    // Render alert...
endforeach;
?>
```

## Tránh Submit Lại (PRG Pattern)

### ❌ Sai (F5 sẽ submit lại)
```php
if ($_POST) {
    // Process
    require 'view.php';
}
```

### ✅ Đúng (F5 chỉ reload trang, không submit)
```php
if ($_POST) {
    // Process
    header("Location: index.php");
    exit;
}
require 'view.php';
```

## Flow Chart

```
User submits form (POST)
        ↓
[ProductController]
- Validate input
- Process action (Add/Edit/Delete)
- Upload file if needed
        ↓
    SUCCESS?
    ↙      ↘
   YES     NO
    ↓       ↓
   Set Flash   Set Flash
   SUCCESS    ERROR
    ↓         ↓
  Redirect   Redirect
    ↓         ↓
Browser makes GET request
    ↓
[View renders]
    ↓
get_all_flash() returns messages
    ↓
Display alerts with animation
    ↓
Auto-remove after 5 seconds
```

## Session Cleanup
- Flash messages được lưu tại `$_SESSION['flash']`
- Sau khi lấy, message tự động bị xóa
- Session cleanup xảy ra tự động

## Best Practices

1. **Luôn validate trước khi process**
2. **Luôn set flash message trước khi redirect**
3. **Luôn exit sau redirect**
4. **Xử lý lỗi upload file cẩn thận**
5. **Sanitize user input** (htmlspecialchars)
6. **Xóa file cũ khi update ảnh**

## Testing

1. Thêm sản phẩm → Xem alert success
2. Edit sản phẩm → Xem alert success
3. Xóa sản phẩm → Xem alert success
4. F5 sau thêm → Không submit lại
5. Upload ảnh sai → Xem alert error
6. Close alert → Tập trung vào form
7. Chờ 5 giây → Alert tự mất
