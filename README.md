# PHP Blog Project

## 1. Giới thiệu
Đây là dự án Blog đơn giản viết bằng PHP & MySQL, hỗ trợ:
- Đăng ký / đăng nhập người dùng
- Viết, chỉnh sửa, xóa bài viết
- Comment và reply nhiều cấp (tối đa 3 cấp)
- Quản lý admin & role system
- Phân trang và tìm kiếm
- Admin panel để quản lý user, post, comment

---

## 2. Yêu cầu hệ thống
- PHP >= 7.4
- MySQL / MariaDB
- Web server (Apache / Nginx)
- Composer (không bắt buộc nhưng nếu muốn dùng package)

---

## 3. Cài đặt

### Bước 1: Copy dự án
- Sao chép toàn bộ folder `blog` vào thư mục web root.
C:\xampp\htdocs\blog

r
Sao chép mã

### Bước 2: Cấu hình database
1. Tạo database `blog` trong phpMyAdmin hoặc MySQL:
 ```sql
 CREATE DATABASE blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
Import file database.sql vào database blog.

Chỉnh sửa file cấu hình database config/database.php nếu cần:

php
Sao chép mã
$host = 'localhost';
$db   = 'blog';
$user = 'root';
$pass = '';
Bước 3: Khởi động server
Mở XAMPP / WAMP

Start Apache + MySQL

Truy cập vào: http://localhost/blog

4. Tài khoản mẫu
Admin
Username: admin

Password: 123456

Users
user1 / 123456

user2 / 123456

user3 / 123456

user4 / 123456

Lưu ý: Tất cả mật khẩu mẫu đều là 123456.

5. Cấu trúc dự án
css
Sao chép mã
blog/
│
├─ config/
│   └─ database.php        # Cấu hình kết nối DB
│
├─ includes/
│   ├─ header.php
│   ├─ footer.php
│   └─ auth.php            # Hàm kiểm tra đăng nhập / admin
│
├─ posts/
│   ├─ view.php
│   ├─ edit.php
│   └─ ...
│
├─ admin/
│   ├─ index.php
│   ├─ posts.php
│   ├─ users.php
│   └─ comments.php
│
├─ register.php
├─ login.php
├─ search.php
└─ index.php
