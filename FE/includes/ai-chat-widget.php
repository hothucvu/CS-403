<?php
// Lắp 1 lần trong footer để xuất hiện trên mọi trang của ReUse.
$reuseAiToken = htmlspecialchars((string)($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<div id="reuse-ai-root" class="reuse-ai-root" data-csrf="<?= $reuseAiToken ?>">
    <aside class="reuse-ai-panel" id="reuse-ai-panel" role="dialog" aria-label="Trợ lý ReUse" aria-modal="false" hidden>
        <div class="reuse-ai-head">
            <div class="reuse-ai-avatar" aria-hidden="true">✦</div>
            <div class="reuse-ai-head-text">
                <strong>Trợ lý ReUse</strong>
                <span id="reuse-ai-mode">Hướng dẫn tự động · không dùng API</span>
            </div>
            <button type="button" id="reuse-ai-reset" class="reuse-ai-icon-btn" aria-label="Xóa lịch sử trò chuyện" title="Xóa cuộc trò chuyện">↺</button>
            <button type="button" id="reuse-ai-close" class="reuse-ai-icon-btn" aria-label="Đóng chatbox">×</button>
        </div>
        <div class="reuse-ai-messages" id="reuse-ai-messages" role="log" aria-live="polite" aria-relevant="additions text">
            <div class="reuse-ai-message reuse-ai-message--bot">Xin chào! Mình giúp bạn tìm sản phẩm, đăng bán, đặt mua và trao đổi đồ cũ tại ReUse. Bạn cần hỗ trợ gì?</div>
        </div>
        <div class="reuse-ai-suggestions" id="reuse-ai-suggestions">
            <button type="button" data-question="Cách đăng bán sản phẩm?">Đăng bán</button>
            <button type="button" data-question="Cách gửi yêu cầu trao đổi?">Trao đổi</button>
            <button type="button" data-question="Cách xem đơn mua của tôi?">Đơn hàng</button>
        </div>
        <form id="reuse-ai-form" class="reuse-ai-form">
            <label for="reuse-ai-input" class="reuse-ai-sr-only">Nhập câu hỏi cho trợ lý ReUse</label>
            <textarea id="reuse-ai-input" maxlength="600" rows="1" placeholder="Hỏi ReUse điều bạn cần..." required></textarea>
            <button type="submit" id="reuse-ai-send" aria-label="Gửi tin nhắn">➤</button>
        </form>
        <p class="reuse-ai-privacy">Không nhập mật khẩu, mã OTP hoặc thông tin thanh toán.</p>
    </aside>
    <button type="button" id="reuse-ai-fab" class="reuse-ai-fab" aria-controls="reuse-ai-panel" aria-expanded="false" aria-label="Mở trợ lý chat ReUse">
        <span aria-hidden="true">✦</span> <span>Hỏi ReUse</span>
    </button>
</div>
