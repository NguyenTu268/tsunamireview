# TsunamiReview

Mã nguồn của trang web **[tsunamireviews.com](https://tsunamireviews.com)** — một website WordPress cung cấp các bài đánh giá (review) và bài viết chuyên sâu, kết hợp WooCommerce cho các tính năng thương mại điện tử liên quan.

## Website

🔗 https://tsunamireviews.com

## Công nghệ sử dụng

- **CMS:** WordPress
- **E-commerce:** WooCommerce
- **Plugin/Tool nổi bật:** WP Rocket (cache/performance), Rank Math (SEO), Jetpack, Really Simple Security, Elementor (page builder)
- **Ngôn ngữ:** PHP, MySQL

## Cấu trúc thư mục

```
.
├── wp-admin/       # Lõi quản trị của WordPress (core, không chỉnh sửa)
├── wp-includes/    # Lõi WordPress (core, không chỉnh sửa)
├── wp-content/
│   ├── themes/     # Giao diện của site
│   ├── plugins/    # Các plugin đang sử dụng
│   ├── uploads/    # Media do người dùng/quản trị tải lên (không đưa vào git)
│   └── cache/      # Cache sinh ra tự động (không đưa vào git)
├── wp-config-sample.php  # Mẫu cấu hình — copy thành wp-config.php và điền thông tin thật
└── .gitignore
```

## Yêu cầu môi trường

- PHP >= 7.4
- MySQL/MariaDB
- Web server (Apache/Nginx) hỗ trợ `.htaccess` / rewrite rules

## Cài đặt local

1. Clone repo này vào thư mục web server (ví dụ `htdocs/`, `www/`).
2. Tạo database MySQL mới.
3. Copy `wp-config-sample.php` thành `wp-config.php` và điền:
   - Tên database, user, password
   - `AUTH_KEY`, `SECURE_AUTH_KEY`, ... (lấy tại https://api.wordpress.org/secret-key/1.1/salt/)
4. Import dữ liệu database (nếu có file backup `.sql`).
5. Truy cập site qua trình duyệt để hoàn tất/kiểm tra cài đặt WordPress.

> **Lưu ý bảo mật:** `wp-config.php` chứa thông tin đăng nhập database và các khóa bí mật nên **không** được commit lên git. File này đã được thêm vào `.gitignore`.

## Ghi chú

Thư mục `wp-content/uploads/` và `wp-content/cache/` không được đưa vào repository vì đây là nội dung/cache sinh ra trong quá trình vận hành, không phải mã nguồn.
