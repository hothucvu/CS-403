/* Hiện/ẩn mật khẩu cho Đăng nhập, Đăng ký, Đổi mật khẩu, Đặt lại mật khẩu.
   Nhãn theo ngôn ngữ trang (thuộc tính lang của <html>). */
(() => {
  'use strict';
  const LABELS = {
    'vi': { show: 'Hiện mật khẩu', hide: 'Ẩn mật khẩu' },
    'en': { show: 'Show password', hide: 'Hide password' },
    'zh-CN': { show: '显示密码', hide: '隐藏密码' }
  };
  const text = LABELS[document.documentElement.lang] || LABELS.vi;

  const eye = '<svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
  const eyeOff = '<svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18"/><path d="M10.6 5.1A10.6 10.6 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.1 3.9"/><path d="M6.3 6.3A15 15 0 0 0 2 12s3.5 7 10 7a10 10 0 0 0 5.3-1.4"/><path d="M10 10a3 3 0 0 0 4 4"/></svg>';

  function decorate(input) {
    if (input.dataset.reuseEye === '1' || input.disabled) return;
    input.dataset.reuseEye = '1';
    const wrap = document.createElement('div');
    wrap.className = 'reuse-password-field';
    input.parentNode.insertBefore(wrap, input);
    wrap.appendChild(input);
    const button = document.createElement('button');
    button.className = 'reuse-password-toggle';
    button.type = 'button';
    button.setAttribute('aria-label', text.show);
    button.setAttribute('title', text.show);
    button.setAttribute('aria-pressed', 'false');
    button.innerHTML = eye;
    button.addEventListener('click', () => {
      const visible = input.type === 'password';
      input.type = visible ? 'text' : 'password';
      button.innerHTML = visible ? eyeOff : eye;
      button.setAttribute('aria-label', visible ? text.hide : text.show);
      button.setAttribute('title', visible ? text.hide : text.show);
      button.setAttribute('aria-pressed', String(visible));
      input.focus({preventScroll: true});
    });
    wrap.appendChild(button);
  }
  const init = () => document.querySelectorAll('input[type="password"]').forEach(decorate);
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();