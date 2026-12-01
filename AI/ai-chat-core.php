<?php
/**
 * Trợ lý ReUse. Chế độ hướng dẫn chạy nội bộ; tùy chọn gọi Responses API.
 * Không thay thế hỗ trợ của người bán, không tự đặt hàng/trao đổi.
 */

declare(strict_types=1);

function reuse_chat_normalize(string $value): string {
    // Viet hoa/thuong va bo dau tieng Viet khong phu thuoc extension iconv.
    // Mot so ban PHP Windows khong bat iconv nen truoc day 'đơn mua'
    // khong khop voi tu khoa 'don mua', khien chatbot chi tra loi chung.
    $accentGroups = [
        'a' => 'àáạảãâầấậẩẫăằắặẳẵÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴ',
        'e' => 'èéẹẻẽêềếệểễÈÉẸẺẼÊỀẾỆỂỄ',
        'i' => 'ìíịỉĩÌÍỊỈĨ',
        'o' => 'òóọỏõôồốộổỗơờớợởỡÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠ',
        'u' => 'ùúụủũưừứựửữÙÚỤỦŨƯỪỨỰỬỮ',
        'y' => 'ỳýỵỷỹỲÝỴỶỸ',
        'd' => 'đĐ'
    ];
    $map = [];
    foreach ($accentGroups as $latin => $letters) {
        $chars = preg_split('//u', $letters, -1, PREG_SPLIT_NO_EMPTY);
        if (is_array($chars)) {
            foreach ($chars as $letter) $map[$letter] = $latin;
        }
    }
    $value = strtolower(strtr(trim($value), $map));
    $value = preg_replace('/[^a-z0-9\s]/', ' ', $value) ?? $value;
    return trim(preg_replace('/\s+/', ' ', $value) ?? $value);
}

function reuse_chat_length(string $value): int {
    if (function_exists('mb_strlen')) return mb_strlen($value, 'UTF-8');
    if (function_exists('iconv_strlen')) return (int)iconv_strlen($value, 'UTF-8');
    return strlen($value);
}

function reuse_chat_slice(string $value, int $length): string {
    if (function_exists('mb_substr')) return mb_substr($value, 0, $length, 'UTF-8');
    if (function_exists('iconv_substr')) return (string)iconv_substr($value, 0, $length, 'UTF-8');
    return substr($value, 0, $length);
}

function reuse_chat_has(string $message, array $needles): bool {
    foreach ($needles as $needle) {
        if (str_contains($message, $needle)) return true;
    }
    return false;
}

/** Chỉ lấy tin công khai, không trả thông tin liên hệ của người bán. */
function reuse_chat_product_suggestions(string $message, int $limit = 4): array {
    $db = __DIR__ . '/db.php';
    if (!is_file($db) || !class_exists('mysqli')) return [];
    try {
        require $db;
        if (!isset($conn) || !($conn instanceof mysqli)) return [];
        $search = trim(preg_replace('/[?!.,:;]+/u', ' ', $message) ?? $message);
        $search = trim(preg_replace('/\b(tìm|kiếm|mua|sản phẩm|giúp|mình|tôi|có|bán|không|cho|xem|với)\b/iu', ' ', $search) ?? $search);
        if ($search === '' || reuse_chat_length($search) < 2) return [];
        $like = '%' . $search . '%';
        $stmt = $conn->prepare("SELECT id, title, price, transaction_type FROM products
          WHERE status = 'active' AND moderation_status = 'approved'
            AND (title LIKE ? OR description LIKE ?)
          ORDER BY created_at DESC, id DESC LIMIT 4");
        $stmt->bind_param('ss', $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        $items = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return array_slice($items, 0, $limit);
    } catch (Throwable $error) {
        error_log('ReUse AI product suggestion error: ' . $error->getMessage());
        return [];
    }
}

function reuse_chat_local_answer(string $question): string {
    $q = reuse_chat_normalize($question);
    if (reuse_chat_has($q, ['xin chao', 'hello', 'chao ban', 'hi ', 'hey '])) {
        return 'Chào bạn! Mình là trợ lý ReUse. Bạn có thể hỏi cách đăng bán, mua hàng, trao đổi đồ cũ, tìm sản phẩm hoặc theo dõi đơn hàng.';
    }
    if (reuse_chat_has($q, ['dang ban', 'dang san pham', 'ban do', 'ban hang', 'tao san pham'])) {
        return "Để đăng bán: (1) Đăng nhập → (2) Chọn ‘Đăng bán’ trên menu → (3) Nhập tên, mô tả, danh mục, giá, tình trạng và hình ảnh → (4) Gửi tin. Nếu sản phẩm đang ‘Chờ duyệt’, quản trị viên cần duyệt trước khi sản phẩm xuất hiện ở trang chủ. Bạn có thể kiểm tra tại ‘Tin của tôi’.";
    }
    if (reuse_chat_has($q, ['trao doi', 'barter', 'doi do', 'doi hang'])) {
        return "Để trao đổi: mở ‘Trao đổi’, chọn món của bạn và món muốn nhận, rồi gửi yêu cầu. Trong danh sách yêu cầu, bạn có thể xem trạng thái, trò chuyện, xem sản phẩm và hồ sơ công khai của đối tác. Chấp nhận yêu cầu chưa đồng nghĩa giao dịch đã hoàn tất; hai bên cần xác nhận bàn giao theo quy trình của hệ thống.";
    }
    if (reuse_chat_has($q, ['gio hang', 'them vao gio', 'mua hang', 'dat mua', 'thanh toan', 'checkout'])) {
        return "Để mua hàng: mở trang chủ → chọn sản phẩm đang bán → ‘Thêm vào giỏ’ → mở ‘Giỏ hàng’ → ‘Thanh toán/Đặt hàng’. Bạn có thể theo dõi tại ‘Đơn mua’. Không thể mua món do chính mình đăng hoặc món chỉ dành để trao đổi.";
    }
    if (reuse_chat_has($q, ['don hang', 'don mua', 'don ban', 'giao hang', 'xem don', 'theo doi don', 'trang thai don'])) {
        return "Bạn đăng nhập rồi chọn ‘Đơn mua’ trên thanh menu, để xem các đơn đã đặt, giá tiền và trạng thái. Nếu là người bán, chọn ‘Đơn bán’ . Mình chỉ hướng dẫn thao tác, không tự xem hoặc sửa đơn hàng riêng của bạn.";
    }
    if (reuse_chat_has($q, ['thong bao', 'tin nhan', 'tro chuyen', 'chat'])) {
        return "Bạn mở ‘🔔 Thông báo’ để xem sự kiện mua hàng, yêu cầu trao đổi và tin nhắn mới. Để trò chuyện với người muốn đổi đồ, vào ‘Trao đổi’ → chọn yêu cầu → ‘Trò chuyện’.";
    }
    if (reuse_chat_has($q, ['tai khoan', 'dang ky', 'dang nhap', 'mat khau', 'ho so'])) {
        return "Để có tài khoản: chọn ‘Đăng ký’, dùng email chưa được đăng ký và mật khẩu riêng. Sau đó đăng nhập. Trong ‘Tài khoản’, bạn có thể cập nhật thông tin hồ sơ. Đừng chia sẻ mật khẩu hoặc mã xác minh qua chat.";
    }
    if (reuse_chat_has($q, ['tim', 'kiem', 'san pham', 'ban phim', 'tai nghe', 'dien tu', 'gia'])) {
        $items = reuse_chat_product_suggestions($question);
        if ($items) {
            $lines = ["Mình tìm thấy các tin đăng đã duyệt sau trên ReUse:"];
            foreach ($items as $i) {
                $price = number_format((float)$i['price'], 0, ',', '.');
                $lines[] = "• {$i['title']} — {$price}đ (trang chi tiết: layout.php?page=product-detail&id={$i['id']})";
            }
            $lines[] = 'Giá và trạng thái có thể thay đổi; hãy xem chi tiết trước khi quyết định.';
            return implode("\n", $lines);
        }
        return "Bạn có thể tìm ở thanh tìm kiếm trên trang chủ, dùng bộ lọc danh mục, giá, hình thức mua/trao đổi và sắp xếp. Mình chưa tìm thấy món trùng khớp trực tiếp; hãy thử từ khóa ngắn hơn.";
    }
    if (reuse_chat_has($q, ['ai', 'tri tue nhan tao', 'bot'])) {
        return 'Đây là chatbox ReUse. Nếu quản trị viên chưa cấu hình API, mình trả lời theo các hướng dẫn và tin đăng công khai. Khi kết nối API thành công, mình có thể trao đổi linh hoạt hơn. Không nên nhập thông tin nhạy cảm.';
    }
    return "Mình có thể hỗ trợ các chủ đề: đăng bán, tìm sản phẩm, giỏ hàng/Checkout, trao đổi, thông báo, tin nhắn và tài khoản. Hãy hỏi cụ thể hơn nhé. (Hiện là chế độ hướng dẫn tự động, chưa kết nối AI qua API.)";
}

function reuse_chat_config(): array {
    $cfg = ['api_key' => trim((string)(getenv('OPENAI_API_KEY') ?: '')),
            'model' => trim((string)(getenv('OPENAI_MODEL') ?: 'gpt-4.1-mini'))];
    // File cấu hình local PHẢI được gitignore, KHÔNG đẩy API key lên GitHub.
    $local = __DIR__ . '/ai-chat.local.php';
    if (is_file($local)) {
        $loaded = require $local;
        if (is_array($loaded)) {
            if (!empty($loaded['api_key'])) $cfg['api_key'] = trim((string)$loaded['api_key']);
            if (!empty($loaded['model'])) $cfg['model'] = trim((string)$loaded['model']);
        }
    }
    return $cfg;
}

/** @throws RuntimeException when an upstream error occurs. */
/** Các thông báo được phép hiển thị, không chứa khóa hoặc chi tiết response nhạy cảm. */
class ReuseChatPublicException extends RuntimeException {}

function reuse_chat_openai_answer(string $message, array $history, array $config): string {
    if (!function_exists('curl_init')) {
        throw new ReuseChatPublicException('PHP cURL chưa được bật trong môi trường chạy website.');
    }
    $key = trim((string)($config['api_key'] ?? ''));
    if (strlen($key) < 16 || preg_match('/API_KEY_HOP_LE|YOUR_API_KEY|PASTE|SK_TEST/i', $key)) {
        throw new ReuseChatPublicException('API key đang trống hoặc vẫn là khóa mẫu. Kiểm tra BE/ai-chat.local.php.');
    }
    $instructions = 'Bạn là trợ lý AI ReUse, một website mua bán và trao đổi đồ cũ của đồ án CS403. '
        . 'Trả lời bằng tiếng Việt ngắn gọn, rõ ràng, thân thiện. Các trang: Trang chủ (page=home), Đăng bán (page=create-product), '
        . 'Giỏ hàng (page=cart), Trao đổi (page=barter), Đơn mua (page=my-orders), Đơn bán (page=seller-orders), '
        . 'Tin của tôi (page=my-products), Thông báo (page=notifications), Tài khoản (page=profile). '
        . 'Tin đăng mới có thể phải chờ admin duyệt. Trao đổi đồ cần cả hai phía xác nhận bàn giao; trạng thái chấp nhận chưa là hoàn tất. '
        . 'Không được tự nhận đã đặt hàng, chuyển tiền, thay đổi dữ liệu hoặc kiểm tra tài khoản. '
        . 'Không khẳng định biết tình trạng đơn, hàng tồn hoặc giá nếu không có dữ liệu. '
        . 'Không yêu cầu mật khẩu, OTP, số thẻ, địa chỉ nhà hay thông tin riêng tư. '
        . 'Không được hướng dẫn giao dịch ngoài hệ thống hoặc những cách né bảo vệ người dùng. '
        . 'Nêu rõ khi cần người dùng tự kiểm tra trên website hoặc liên hệ quản trị viên.';
    $input = [];
    foreach (array_slice($history, -8) as $turn) {
        if (!is_array($turn)) continue;
        if (!in_array($turn['role'] ?? '', ['user','assistant'], true)) continue;
        $txt = trim((string)($turn['content'] ?? ''));
        if ($txt === '') continue;
        $input[] = ['role'=>$turn['role'], 'content'=>reuse_chat_slice($txt, 1300)];
    }
    $input[] = ['role'=>'user', 'content'=>$message];
    $payload = json_encode([
        'model'=>$config['model'], 'instructions'=>$instructions,
        'input'=>$input, 'max_output_tokens'=>350, 'store'=>false
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $ch = curl_init('https://api.openai.com/v1/responses');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $config['api_key'],
            'Content-Type: application/json'
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT => 35,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);
    $body = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlNumber = (int) curl_errno($ch);
    curl_close($ch);
    if ($body === false || $httpCode === 0) {
        // Chỉ ghi mã lỗi cURL, không ghi token, payload hoặc dữ liệu người dùng.
        error_log('ReUse AI transport error: curl_errno=' . $curlNumber . ' http=' . $httpCode);
        throw new ReuseChatPublicException('Không kết nối được API (mã cURL ' . $curlNumber . '). Kiểm tra SSL, proxy và PHP cURL trên Apache.');
    }
    if ($httpCode < 200 || $httpCode >= 300) {
        $errData = json_decode((string)$body, true);
        $errCode = is_array($errData) ? (string)($errData['error']['code'] ?? $errData['error']['type'] ?? 'unknown') : 'unknown';
        $errCode = preg_replace('/[^a-zA-Z0-9_.-]/', '', $errCode) ?: 'unknown';
        // Chỉ ghi HTTP và loại lỗi; tuyệt đối không ghi response đầy đủ hay khóa API.
        error_log('ReUse AI upstream error: http=' . $httpCode . ' code=' . $errCode);
        $public = match ($httpCode) {
            400 => 'API từ chối yêu cầu (HTTP 400): kiểm tra model và cấu trúc request.',
            401 => 'API key không hợp lệ (HTTP 401). Kiểm tra khóa trong ai-chat.local.php.',
            403 => 'API không cho phép truy cập (HTTP 403): kiểm tra quyền dự án/model.',
            404 => 'Không tìm thấy model hoặc API (HTTP 404). Kiểm tra tên model.',
            429 => 'API đang bị giới hạn hoặc tài khoản chưa có hạn mức (HTTP 429). Kiểm tra Usage/Billing.',
            default => $httpCode >= 500
                ? 'Dịch vụ AI đang gặp lỗi tạm thời (HTTP ' . $httpCode . ').'
                : 'AI trả về lỗi HTTP ' . $httpCode . ' (mã: ' . $errCode . ').'
        };
        throw new ReuseChatPublicException($public);
    }
    $json = json_decode($body, true);
    if (!is_array($json)) throw new RuntimeException('Phản hồi AI không hợp lệ.');
    $parts = [];
    foreach (($json['output'] ?? []) as $item) {
        if (($item['type'] ?? '') !== 'message') continue;
        foreach (($item['content'] ?? []) as $content) {
            if (($content['type'] ?? '') === 'output_text' && isset($content['text'])) {
                $parts[] = (string)$content['text'];
            }
        }
    }
    $text = trim(implode("\n", $parts));
    if ($text === '') throw new RuntimeException('AI chưa trả lời được câu hỏi này. Hãy thử hỏi ngắn hơn.');
    return reuse_chat_slice($text, 2500);
}
