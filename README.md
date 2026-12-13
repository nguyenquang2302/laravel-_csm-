# CiCi Gaming – Chuẩn hóa dữ liệu

Nhánh Admin độc lập: Laravel 13, Filament 5. Chỉ có trang Chuẩn hóa dữ liệu và đăng nhập/đăng xuất dành cho Admin.

## Cài đặt

1. Dùng database riêng cho ứng dụng Admin; không trỏ vào database Production CiCi Billing. Cấu hình .env từ .env.example.
2. composer install
3. php artisan key:generate (chỉ với .env mới)
4. php artisan migrate
5. php artisan make:filament-user
6. Cấp role admin cho đúng tài khoản vừa tạo bằng php artisan tinker:
   App\Models\User::where('email', 'email-admin-cua-ban')->update(['role' => 'admin']);
7. php artisan optimize:clear
8. php artisan serve

Truy cập /admin. Không chạy migrate:fresh hoặc rollback trên database đang dùng.

## Phạm vi

- Mô phỏng khung giờ 08:00–22:00 bằng dữ liệu mẫu cố định, giữ nguyên thời lượng đến micro giây.
- Không kết nối, chỉnh sửa, nhập hoặc xuất lịch sử phiên thật.
- Không còn route bán key, đơn hàng, webhook MB, Telegram hay resource nhật ký cũ.
- Các bảng tồn tại từ phiên bản cũ không bị xóa; việc gỡ migration cũ chỉ áp dụng cho source nhánh này.
- Các dependency cũ còn trong lockfile để tránh thay đổi dependency ngoài phạm vi.

## Kiểm thử

php artisan test
