# HƯỚNG DẪN CẬP NHẬT REUSE – CS403

**Nguồn:** `CS-403-develop.zip` mà nhóm cung cấp. Bản này được chỉnh sửa trực tiếp từ mã nguồn đó.  
**Phiên bản:** 02/12/2026. **PHP:** >= 8.1; MySQL/MariaDB + InnoDB; Laragon hoặc XAMPP.  
**CẢNH BÁO:** chưa có cơ sở dữ liệu thật của nhóm trong môi trường kiểm thử, nên phải thử tích hợp trên máy nhóm trước khi coi là bản triển khai cuối.

## 1. Cài đặt không làm mất dữ liệu

1. **Sao lưu** toàn bộ thư mục `C:\laragon\www\CS-403` và **export database `cs403`** bằng HeidiSQL/phpMyAdmin trước khi chép file.
2. Để chắc chắn không đè code mới hơn trên máy, nên thử trước vào một bản sao dự án. FULL là bản hoàn chỉnh xây dựng từ file `develop` được gửi lần này; PATCH chỉ gồm file thay đổi/mới so với bản `develop` này.
3. Đưa nội dung thư mục `CS-403` trong bản FULL, hoặc các thư mục trong PATCH, vào thư mục dự án. Giữ nguyên ảnh người dùng tại `FE/assets/uploads`, `.git` và file `BE/ai-chat.local.php` riêng trên máy (nếu có).
4. **Không nhập lại `csdl.sql` trên database đang có dữ liệu**. Dùng các migration dưới đây.
5. Start Apache/MySQL ở Laragon, mở `http://localhost:8080/CS-403/FE/layout.php?page=home` (nếu cài Apache port 80, bỏ `:8080`). Nhấn Ctrl+F5.

## 2. SQL cần cập nhật

Mở HeidiSQL → chọn `cs403` → mở Query → chạy **theo thứ tự**, mỗi file một lần (hoặc bỏ qua file đã được chạy):

- `database/migrations/001_bao_features.sql` – bảng điểm và xác nhận trao đổi. Có thể không cần chạy lại nếu các bảng `wallet_transactions`, `barter_confirmations` đã có.
- `database/migrations/002_notifications_chat.sql` – bảng `notifications`, `barter_messages`.
- `database/migrations/003_password_reset.sql` – bảng `password_reset_tokens`.
- `database/migrations/004_order_barter_workflow.sql` – bổ sung trạng thái `review` (chờ Admin duyệt) cho `barter_requests`.

Với **database trống hoàn toàn**, import `csdl.sql` trước, sau đó chạy các migration. `001` có `CREATE TABLE IF NOT EXISTS` nên không xóa bảng cũ. `004` là `ALTER TABLE` enum trạng thái, sao lưu trước khi chạy.

## 3. Nghiệp vụ đã cập nhật

### Kiểm duyệt sản phẩm

- Admin chọn **Quản trị giao dịch → Duyệt tin đăng**. Danh sách có ảnh, mô tả và nút **Xem chi tiết** trước khi **Duyệt/Từ chối**.
- Không còn nút **Sửa sản phẩm** của Admin. Menu Admin điểm đã ẩn; trang Ví điểm cá nhân vẫn giữ.
- Sản phẩm mới/chỉnh sửa trở về trạng thái `pending` và không xuất hiện công khai cho tới khi được duyệt.

### Mua bán và giỏ hàng

- Với sản phẩm `transaction_type='both'`, khách thấy **Chọn mua** và **Trao đổi** đồng thời (kể cả sau khi dùng bộ lọc AJAX).
- **Thêm vào giỏ không giữ chỗ** và không làm ẩn tin. **Xác nhận đặt hàng** (Checkout) mới đánh dấu sản phẩm `sold`, ngừng xuất hiện trên Trang chủ. Nếu có giao dịch trao đổi đã được chấp nhận/chờ duyệt, Checkout từ chối mua trùng.
- Admin ở **Quản trị giao dịch** cập nhật `pending → shipping → completed` và ghi nhận **COD đã thu (mô phỏng)**. Chỉ khi đã ghi nhận COD và hoàn tất mới cộng điểm. Hủy đơn chưa thanh toán trả lại trạng thái `active` của sản phẩm.

### Trao đổi

1. Người gửi **chỉ chọn món mình sở hữu, được duyệt, còn active và cho phép barter**; sản phẩm muốn nhận phải thuộc một tài khoản khác.
2. Khi chọn hai món, giao diện hiển thị **ảnh, tên, giá, độ mới, mô tả, chủ sở hữu** trước khi gửi yêu cầu.
3. Người nhận bấm **Đồng ý** hoặc **Từ chối**. Khi đã chấp nhận, hai bên có thể mở **Chi tiết / Chat** để trao đổi trong luồng giao dịch.
4. **Cả hai bên** bấm **Tôi đồng ý trao đổi**. Trạng thái từ `accepted` chuyển sang `review`. Chỉ **Admin** mới có thể bấm **Duyệt hoàn tất** hoặc **Từ chối** ở phần quản trị.
5. Khi Admin duyệt, cập nhật `products.status='bartered'`, đổi chủ sở hữu trong CSDL, xóa khỏi giỏ, từ chối đề nghị khác còn cạnh tranh và **cộng 5 điểm cho mỗi bên**. Không hỗ trợ bù tiền/điểm trong luồng demo.

### Đơn hàng, tin đăng, điểm và thông báo

- Menu **Đơn hàng** thống nhất: lọc **Tất cả / Đơn mua / Đơn bán / Trao đổi / Tin đăng của tôi**. Mỗi đơn có **Chi tiết/trạng thái**. Tin đăng có **Xem/Sửa/Ẩn/Hiện/Xóa** nếu trạng thái và lịch sử giao dịch cho phép.
- Lúc đơn mua/bán `completed` và `payment_status='paid'`: người mua và người bán nhận `max(1, min(1000, floor(giá trị / 10.000)))` điểm. Đây là **điểm demo nội bộ**, không phải tiền hoặc tài sản thật. Mỗi đơn chỉ được tính khi chuyển trạng thái thành công, tránh cộng trùng.
- Thông báo về tin chờ duyệt, duyệt/từ chối, có người mua hàng, cập nhật đơn, thanh toán, có đề nghị trao đổi, trạng thái hai bên xác nhận, Admin duyệt và tin nhắn chat. Trang **Thông báo** có đánh dấu đã đọc.

### Đăng nhập và mật khẩu

- **Đăng nhập thành công chuyển thẳng về Trang chủ**; **Đăng ký thành công chuyển tới Đăng nhập**; không có màn hình/thông báo thành công trung gian.
- Mọi ô `type=password` trong Đăng nhập, Đăng ký, Đổi mật khẩu, Đặt lại mật khẩu có **nút con mắt** (Hiện/Ẩn).
- **Quên mật khẩu:** liên kết có thời hạn **30 phút**, dùng một lần, DB chỉ giữ SHA-256 của token. **Gửi mail thật cần cấu hình mail() hoặc dịch vụ SMTP**; Laragon thường chưa gửi mail ngay sau khi cài.
- Để thử trên **chính máy local**, không đăng link cho người khác: PowerShell từ thư mục dự án:

  ```powershell
  $env:REUSE_ALLOW_LOCAL_RESET_CLI = '1'
  $phpExe = (Get-ChildItem 'C:\laragon\bin\php' -Filter php.exe -Recurse | Select-Object -First 1).FullName
  & $phpExe tools\dev_reset_link.php email-cua-ban@example.com
  ```

  Công cụ chỉ hoạt động ở CLI, không thể mở qua trình duyệt; yêu cầu email tồn tại trong database local.

### Chatbox

- `AI/chatbox/ai-chat-core.php`: quy tắc hướng dẫn tự động, danh sách câu hỏi.
- `BE/api/ai-chat.php`: API AJAX dùng session/CSRF/rate limit.
- `FE/includes/ai-chat-widget.php`, `FE/assets/js/ai-chat.js`, `FE/assets/css/ai-chat.css`: giao diện, xử lý tin nhắn.
- **Chatbox chỉ chạy ở chế độ hướng dẫn tự động, không gọi API AI trả phí**, không cần API key. Có thể bổ sung AI tạo sinh sau nếu nhóm có hạn mức được quản lý an toàn.

## 4. Kịch bản kiểm tra thực tế trên Laragon

Cần ít nhất **3 tài khoản**: Hùng (user A), người dùng B, quản trị viên Admin. Trước khi bắt đầu, đảm bảo đã chạy đủ SQL và mỗi tài khoản có sản phẩm đã được duyệt.

1. **Đăng ký** user mới → tự sang Đăng nhập, không hiện thông báo “đăng ký thành công”; thử đúng/sai mật khẩu, nút mắt.
2. **Quên mật khẩu** → yêu cầu email và tạo link local bằng CLI (hoặc cấu hình mail thật), đổi mật khẩu, thử sử dụng lại token phải bị từ chối.
3. A **đăng món có hình thức `both`**, Admin xem chi tiết rồi duyệt → Trang chủ hiện **hai nút Mua / Trao đổi**.
4. B **thêm món vào giỏ** → A và B vẫn tìm thấy món trên Trang chủ; B làm **Checkout** → món không còn trên Trang chủ, A có thông báo người mua, B có đơn mua, A có đơn bán.
5. Admin chuyển **Đang giao → COD đã thu → Hoàn tất** → cả hai xem điểm thưởng trong Ví điểm; thử cập nhật Hoàn tất lần 2 phải bị chặn.
6. Chuẩn bị **hai món chưa bán** ở 2 tài khoản. A gửi barter bằng **sản phẩm của A**, B chấp nhận, A/B mở chat và gửi tin, cả hai xác nhận → trạng thái **Chờ Admin duyệt** trong Đơn hàng. Admin duyệt → trạng thái **Đã trao đổi**, mỗi người +5 điểm.
7. Thử người A gửi yêu cầu đổi bằng ID sản phẩm của B qua POST sửa tay → hệ thống phải từ chối.
8. Thử xóa sản phẩm đã có lịch sử giao dịch → hệ thống phải chặn, không xóa lịch sử.
9. Lọc sản phẩm bằng AJAX → tin `both` vẫn có hai lựa chọn.
10. Kiểm tra Thông báo và đánh dấu đã đọc ở tài khoản liên quan.

## 5. Kiểm tra tĩnh

Chạy từ gốc dự án:

```powershell
php tests\static_smoke.php
```

Trên máy có PHP CLI:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Các kiểm tra này **không** chứng minh được database thực tế, SMTP, đồng thời nhiều người dùng hay bảo đảm không có lỗi runtime. Cần chạy các kịch bản mục 4 trong Laragon trước khi nộp đồ án.

## 6. Bảo mật và Git

- **Không push** `BE/ai-chat.local.php`, `.env`, thông tin SMTP hay API key. Đã kèm `.gitignore` cho file bí mật.
- Đừng xóa thư mục `FE/assets/uploads` trên máy thật; FULL chỉ chứa `.gitignore` chứ không có ảnh upload cá nhân.
- Nếu push nhánh Hùng, hãy commit sau khi kiểm tra diff và chạy thử; nhánh nhóm hiện được biết là `feat/nhom3-hung-auth`. Không dùng `git push --force`.
- Chưa có cổng thanh toán thật, chưa gửi email thật nếu không cấu hình server, chưa chạy thử MySQL/Laragon của bạn trong môi trường này.
