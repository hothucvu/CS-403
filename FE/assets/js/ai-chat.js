(() => {
  'use strict';
  const root = document.getElementById('reuse-ai-root');
  if (!root) return;
  const panel = document.getElementById('reuse-ai-panel');
  const fab = document.getElementById('reuse-ai-fab');
  const closeBtn = document.getElementById('reuse-ai-close');
  const resetBtn = document.getElementById('reuse-ai-reset');
  const form = document.getElementById('reuse-ai-form');
  const input = document.getElementById('reuse-ai-input');
  const messages = document.getElementById('reuse-ai-messages');
  const modeLabel = document.getElementById('reuse-ai-mode');
  const sendBtn = document.getElementById('reuse-ai-send');
  let busy = false;
  const csrf = root.dataset.csrf || '';
  const endpoint = '../BE/api/ai-chat.php';
  const welcome = 'Xin chào! Mình giúp bạn tìm sản phẩm, đăng bán, đặt mua và trao đổi đồ cũ tại ReUse. Bạn cần hỗ trợ gì?';
  modeLabel.textContent = 'Hướng dẫn tự động · không dùng API';

  function show(open) {
    panel.hidden = !open;
    fab.hidden = open;
    fab.setAttribute('aria-expanded', String(open));
    fab.setAttribute('aria-label', open ? 'Trợ lý ReUse đang mở' : 'Mở trợ lý chat ReUse');
    if (open) { input.focus(); messages.scrollTop = messages.scrollHeight; }
    else fab.focus();
  }
  function bubble(text, type) {
    const item = document.createElement('div');
    item.className = 'reuse-ai-message reuse-ai-message--' + type;
    item.textContent = String(text); // KHÔNG render HTML do người dùng hoặc mô hình trả về.
    messages.appendChild(item);
    messages.scrollTop = messages.scrollHeight;
    return item;
  }
  async function post(body) {
    const response = await fetch(endpoint, {
      method: 'POST', credentials: 'same-origin', cache: 'no-store',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ ...body, csrf_token: csrf })
    });
    let payload;
    try { payload = await response.json(); }
    catch (_) { throw new Error('Máy chủ trả về phản hồi không hợp lệ.'); }
    if (!response.ok || !payload.ok) throw new Error(payload.error || 'Có lỗi khi kết nối.');
    return payload;
  }
  async function send(question) {
    const text = (question || '').trim();
    if (!text || busy) return;
    if (text.length > 600) { bubble('Tin nhắn tối đa 600 ký tự.', 'error'); return; }
    show(true);
    bubble(text, 'user');
    input.value = '';
    busy = true; sendBtn.disabled = true;
    const typing = bubble('Đang soạn câu trả lời…', 'typing');
    try {
      const result = await post({ action: 'send', message: text });
      typing.remove();
      bubble(result.reply || 'Chưa nhận được câu trả lời.', 'bot');
      modeLabel.textContent = result.mode === 'ai' ? 'AI đang kết nối' : 'Hướng dẫn tự động · không dùng API';
    } catch (err) {
      typing.remove();
      bubble(err.message || 'Không thể kết nối.', 'error');
    } finally {
      busy = false; sendBtn.disabled = false;
      input.focus();
    }
  }
  fab.addEventListener('click', () => show(panel.hidden));
  closeBtn.addEventListener('click', () => show(false));
  form.addEventListener('submit', e => { e.preventDefault(); void send(input.value); });
  input.addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); void send(input.value); }
  });
  document.querySelectorAll('#reuse-ai-suggestions [data-question]').forEach(btn => {
    btn.addEventListener('click', () => void send(btn.dataset.question || ''));
  });
  resetBtn.addEventListener('click', async () => {
    if (busy) return;
    try {
      await post({ action: 'reset' });
      messages.textContent = '';
      bubble(welcome, 'bot');
      modeLabel.textContent = 'Hướng dẫn tự động · không dùng API';
    } catch (err) { bubble(err.message || 'Không xóa được cuộc trò chuyện.', 'error'); }
  });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && !panel.hidden) show(false);
  });
})();
