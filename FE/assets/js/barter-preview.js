(() => {
  'use strict';

  const fill = (template, values) =>
    Object.keys(values).reduce((text, name) => text.split('{' + name + '}').join(String(values[name])), template);

  for (const [selectId, previewId] of [['offered_product_id','offered-preview'],['requested_product_id','requested-preview']]) {
    const select = document.getElementById(selectId);
    const preview = document.getElementById(previewId);
    if (!select || !preview) continue;

    // Chuỗi chữ và định dạng số do PHP truyền qua data-* trên thẻ <form>.
    const form = select.form;
    let i18n = {};
    try { i18n = JSON.parse(form?.dataset.i18n || '{}'); } catch (_) { i18n = {}; }
    const t = (key, fallback) => i18n[key] || fallback;
    const money = new Intl.NumberFormat(form?.dataset.locale || 'vi-VN');

    const update = () => {
      const opt = select.selectedOptions[0];
      preview.replaceChildren();
      if (!opt?.value) { preview.hidden = true; return; }

      const image = document.createElement('img');
      image.src = opt.dataset.image || '';
      image.alt = opt.dataset.title || '';

      const info = document.createElement('div');
      const title = document.createElement('strong');
      title.textContent = opt.dataset.title || '';

      const price = document.createElement('p');
      price.textContent = money.format(Number(opt.dataset.price) || 0) + ' ' + t('currency', 'đ') + ' · '
        + fill(t('condition', '{n}% mới'), { n: opt.dataset.condition || '?' });

      const description = document.createElement('p');
      description.textContent = opt.dataset.description || t('no_desc', 'Không có mô tả');

      info.append(title, price, description);
      if (opt.dataset.owner) {
        const owner = document.createElement('p');
        owner.textContent = fill(t('owner', 'Chủ sản phẩm: {name}'), { name: opt.dataset.owner });
        info.append(owner);
      }
      preview.append(image, info);
      preview.hidden = false;
    };

    select.addEventListener('change', update);
    update();
  }
})();