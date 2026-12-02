<?php
/** php tests/static_smoke.php -- kiểm tra cấu trúc và quy tắc, KHÔNG cần MySQL. */
if(PHP_SAPI!=='cli') {http_response_code(404);exit;}
$root=dirname(__DIR__);$ok=0;
function check(bool $condition,string $description):void {
    global $ok;
    if(!$condition) {fwrite(STDERR,'FAIL: '.$description."\n");exit(1);}
    $ok++;echo 'OK '.$ok.': '.$description."\n";
}
$routes=['home','login','register','forgot-password','reset-password','notifications','cart','barter','barter-detail','create-product','my-products','profile','checkout','my-orders','order-detail','wallet','admin-products','admin-orders','help'];
foreach($routes as $page)check(is_file($root.'/FE/pages/'.$page.'.php'),'Trang '.$page);
$files=['BE/checkout-data.php','BE/admin-orders-data.php','BE/admin-products-data.php','BE/wallet-data.php','BE/barter-finalize.php','BE/barter-data.php','BE/transaction-events.php','BE/notifications-lib.php','BE/notifications-data.php','BE/password-reset-data.php','BE/password-reset-lib.php','BE/api/barter-messages.php','FE/assets/js/password-toggle.js','FE/assets/js/barter-preview.js','FE/assets/js/barter-chat.js','FE/assets/js/home.js','FE/pages/productdetail.php','AI/chatbox/ai-chat-core.php','BE/api/ai-chat.php','database/migrations/001_bao_features.sql','database/migrations/002_notifications_chat.sql','database/migrations/003_password_reset.sql','database/migrations/004_order_barter_workflow.sql'];
foreach($files as $file)check(is_file($root.'/'.$file),'File '.$file);
function has(string $path,string $text):bool {global $root;return str_contains(file_get_contents($root.'/'.$path),$text);}
check(has('BE/login-data.php',"Location: layout.php?page=home"),'Login chuyển thẳng trang chủ');
check(has('BE/login-data.php','hash_equals'),'Login kiểm tra CSRF');
check(has('BE/register-data.php','hash_equals'),'Register kiểm tra CSRF');
check(has('BE/register-data.php',"Location: layout.php?page=login"),'Register chuyển thẳng đăng nhập');
check(has('FE/pages/login.php','forgot-password'),'Liên kết quên mật khẩu');
check(has('FE/assets/js/password-toggle.js','type = visible'), 'Nút hiện/ẩn mật khẩu');
check(has('BE/password-reset-data.php','hash(' . "'sha256'"),'Token reset chỉ lưu dạng hash');
check(has('BE/checkout-data.php',"status='sold'"),'Đánh dấu bán tại Checkout');
check(!has('BE/cart-data.php',"SET status='sold'"),'Thêm vào giỏ không bán sản phẩm');
check(has('FE/pages/home.php', '$canSwap') && has('FE/pages/home.php','$buyable'),'Trang chủ có cả nút mua và đổi');
check(has('FE/assets/js/home.js','item.transaction_type === "both"'),'Bộ lọc Ajax giữ nút trao đổi');
check(has('BE/barter-data.php','(int)$a[' . "'user_id'" . ']!==$senderId'),'Chỉ đổi sản phẩm chính chủ');
check(has('BE/barter-finalize.php',"status='review'"),'Hai bên đồng ý rồi chờ Admin');
check(has('BE/admin-orders-data.php',"barter_approve"),'Admin phê duyệt trao đổi');
check(has('BE/admin-orders-data.php','reuse_reward('),'Tự cộng điểm khi hoàn tất');
check(has('FE/pages/my-orders.php','Tin đăng của tôi'),'Lọc tin đăng cùng đơn hàng');
check(has('FE/pages/my-orders.php',"'barter'=>'Trao đổi'"),'Lọc giao dịch trao đổi');
check(!has('FE/pages/admin-products.php','admin_action" value="save"'),'Admin không có nút sửa sản phẩm');
check(has('FE/pages/admin-products.php','Xem chi tiết'),'Admin xem chi tiết trước khi duyệt');
check(!has('FE/header.php','Admin điểm'),'Menu không còn Admin điểm');
check(has('BE/checkout-data.php','reuse_event('),'Thông báo có đơn mua');
check(has('BE/admin-products-data.php','reuse_event('),'Thông báo duyệt sản phẩm');
check(has('BE/barter-data.php','reuse_event('),'Thông báo yêu cầu trao đổi');
check(has('FE/footer.php','ai-chat-widget.php'),'Chatbox hướng dẫn tự động có trong layout');
check(!is_file($root.'/BE/ai-chat.local.php'),'Không đóng gói API key cá nhân');
check(has('.gitignore','/BE/ai-chat.local.php'),'Gitignore khóa API');
require_once $root.'/AI/chatbox/ai-chat-core.php';
check(str_contains(reuse_chat_local_answer('Cách xem đơn hàng?'),'Đơn hàng'),'Chatbox cập nhật trang Đơn hàng');
check(str_contains(reuse_chat_local_answer('Điểm thưởng'),'Ví điểm'),'Chatbox hướng dẫn điểm thưởng');
echo "PASS: $ok kiểm tra cấu trúc và logic không cần DB.\n";
