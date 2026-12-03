(() => {
  'use strict';
  const log = document.getElementById('reuse-chat-messages');
  if (!log) return;
  const requestId = Number(log.dataset.requestId);
  let lastId = Number(log.dataset.lastId) || 0;
  if (!Number.isInteger(requestId) || requestId < 1) return;
  const appendMessage = (message) => {
    if (document.getElementById('chat-msg-' + message.id)) return;
    document.querySelector('.reuse-chat-empty')?.remove();
    const article = document.createElement('article');
    article.className = 'reuse-chat-msg' + (message.mine ? ' mine' : '');
    article.id = 'chat-msg-' + message.id;
    const name = document.createElement('strong');
    name.textContent = message.sender_name;
    const body = document.createElement('p');
    body.textContent = message.body;
    body.style.whiteSpace = 'pre-wrap';
    const time = document.createElement('time');
    time.textContent = message.created_at;
    article.append(name,body,time);
    log.append(article);
  };
  const poll = async () => {
    if (document.visibilityState !== 'visible') return;
    try {
      const params = new URLSearchParams({request_id:String(requestId),since_id:String(lastId)});
      const response = await fetch('../BE/api/barter-messages.php?' + params.toString(),
        {credentials:'same-origin',cache:'no-store'});
      if (!response.ok) return;
      const data = await response.json();
      if (!Array.isArray(data.messages)) return;
      let newCount = 0;
      for (const msg of data.messages) {
        if (!Number.isInteger(msg.id) || msg.id <= lastId) continue;
        appendMessage(msg);lastId = msg.id;newCount += 1;
      }
      if (newCount) log.scrollTop = log.scrollHeight;
    } catch (_) { /* Kết nối tạm mất: tin nhắn cũ vẫn giữ nguyên. */ }
  };
  log.scrollTop = log.scrollHeight;
  setInterval(poll, 12000);
})();
