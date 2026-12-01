<?php
/** Kiểm tra tĩnh và test chatbot offline, không sửa MySQL. Chạy CLI. */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
$root = dirname(__DIR__);
$fail = [];
$pass = [];
function check_qa(bool $ok, string $message): void {
    global $pass, $fail;
    if ($ok) $pass[] = $message; else $fail[] = $message;
}
$layout = file_get_contents($root.'/FE/layout.php');
preg_match_all("/'[a-z-]+'\\s*=>\\s*\\['file'\\s*=>\\s*'([^']+)'/", $layout, $matches);
$files = $matches[1] ?? [];
check_qa(count($files)>=20, 'Có đầy đủ route nội bộ');
foreach ($files as $relative) check_qa(is_file($root.'/FE/'.$relative), 'Trang '.$relative);
foreach (['BE/checkout-data.php','BE/barter-data.php','BE/barter-detail-data.php',
'BE/api/barter-messages.php','BE/api/ai-chat.php','BE/admin-products-data.php',
'BE/compat.php','FE/pages/help.php','database/migrations/001_bao_features.sql',
'database/migrations/002_notifications_chat.sql','database/seed_categories.sql'] as $required) {
    check_qa(is_file($root.'/'.$required), 'File '.$required);
}
check_qa(!is_file($root.'/BE/ai-chat.local.php'), 'Gói phát hành không chứa khóa API riêng');
$gitignore = file_get_contents($root.'/.gitignore');
check_qa(str_contains($gitignore, 'BE/ai-chat.local.php'), 'Không đẩy cấu hình API lên Git');
check_qa(str_contains($gitignore, '/FE/assets/uploads/'), 'Không tự đẩy ảnh cá nhân đã tải lên');
$sql = file_get_contents($root.'/csdl.sql');
check_qa(!str_contains($sql,'INT INT'), 'SQL không còn lỗi INT INT');
check_qa(!preg_match('/\\b(?:DROP\\s+DATABASE|DROP\\s+TABLE|TRUNCATE\\s+TABLE)\\b/i',$sql), 'Schema không có lệnh xóa bảng');
$checkout = file_get_contents($root.'/BE/checkout-data.php');
check_qa(str_contains($checkout, 'FROM products p WHERE p.id IN') && str_contains($checkout, 'ORDER BY p.id FOR UPDATE'), 'Checkout khóa sản phẩm trước khi bán');
$register = file_get_contents($root.'/FE/pages/register.php');
check_qa(str_contains($register,'name="csrf_token"'),'Form đăng ký chứa CSRF token');
require $root.'/BE/compat.php';
check_qa(mb_strlen('Tiếng Việt','UTF-8')===10, 'Tương thích xử lý Unicode');
require $root.'/FE/includes/helpers.php';
check_qa(reuse_image_src('https://example.com/hack.png') === './assets/image/ban-phim-co.png', 'Không nhận đường dẫn ảnh ngoài');
require $root.'/BE/ai-chat-core.php';
foreach (['Cách đăng bán sản phẩm?' => 'Đăng bán',
          'Cách gửi yêu cầu trao đổi?' => 'Trao đổi',
          'Cách xem đơn mua của tôi?' => 'Đơn mua',
          'Cách xem thông báo?' => 'Thông báo',
          'Cách đăng ký tài khoản?' => 'Đăng ký'] as $question=>$expected) {
    check_qa(str_contains(reuse_chat_local_answer($question), $expected), 'Chat offline: '.$question);
}
echo 'Kết quả: '.count($pass).' đạt, '.count($fail).' lỗi'.PHP_EOL;
foreach ($fail as $bad) fwrite(STDERR, 'FAIL: '.$bad.PHP_EOL);
exit(count($fail) ? 1 : 0);
