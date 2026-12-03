(() => {
  'use strict';
  for (const [selectId, previewId] of [['offered_product_id','offered-preview'],['requested_product_id','requested-preview']]) {
    const select = document.getElementById(selectId);
    const preview = document.getElementById(previewId);
    if (!select || !preview) continue;
    function update() {
      const opt = select.selectedOptions[0];
      preview.replaceChildren();
      if (!opt?.value) { preview.hidden = true; return; }
      const image = document.createElement('img'); image.src = opt.dataset.image || ''; image.alt = opt.dataset.title || '';
      const info = document.createElement('div');
      const title = document.createElement('strong');title.textContent=opt.dataset.title || '';
      const price = document.createElement('p');price.textContent=new Intl.NumberFormat('vi-VN').format(Number(opt.dataset.price)||0)+' đ · '+(opt.dataset.condition||'?')+'% mới';
      const description = document.createElement('p');description.textContent=opt.dataset.description || 'Không có mô tả';
      info.append(title, price, description);
      if(opt.dataset.owner){const owner=document.createElement('p');owner.textContent='Chủ sản phẩm: '+opt.dataset.owner;info.append(owner);}
      preview.append(image,info);preview.hidden=false;
    }
    select.addEventListener('change',update);update();
  }
})();
