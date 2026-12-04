<?php
$flash=bao_pull_flash();
$orderStatusText=['pending'=>'Chờ xử lý','shipping'=>'Đang giao','completed'=>'Hoàn tất','cancelled'=>'Đã hủy'];
$tradeStatusText=['pending'=>'Chờ phản hồi','accepted'=>'Hai bên xác nhận','review'=>'Chờ Admin duyệt','rejected'=>'Đã từ chối','completed'=>'Đã trao đổi'];
$paymentText=['pending'=>'Chờ thanh toán','paid'=>'Đã thanh toán'];
$filters=['all'=>'Tất cả','buy'=>'Đơn mua','sell'=>'Đơn bán','barter'=>'Trao đổi','listings'=>'Tin đăng của tôi'];
$tabCounts=['buy'=>count($orderList),'sell'=>count($saleOrders),'barter'=>count($tradeOrders),'listings'=>count($listingRows)];
$spanFull=$selectedOrdersFilter!=='all'?' lc-span-2':'';
$fmtDate=static fn($value):string=>date('d/m/Y H:i',strtotime((string)$value));
?>
<link rel="stylesheet" href="./assets/css/bao.css"><link rel="stylesheet" href="./assets/css/marketplace.css"><link rel="stylesheet" href="./assets/css/orders.css"><link rel="stylesheet" href="./assets/css/list-cards.css">
<section class="bao-page">
<?php include __DIR__ . '/../includes/list-icons.php'; ?>
<div class="bao-page-heading"><div><p class="bao-eyebrow">REUSE / TÀI KHOẢN</p><h1>Đơn hàng</h1>
<p>Quản lý đơn đã mua, đã bán, trao đổi và tin đăng của chính bạn.</p></div><a class="bao-link" href="layout.php?page=create-product">+ Đăng sản phẩm</a></div>
<?php if($flash):?><p class="bao-alert"><?=e($flash['message'])?></p><?php endif;?>
<?php if($orderError):?><p class="bao-alert bao-error"><?=e($orderError)?></p><?php endif;?>

<nav class="reuse-order-filters" aria-label="Lọc đơn hàng">
<?php foreach($filters as $key=>$value): $isCurrent=$selectedOrdersFilter===$key; ?>
<a href="layout.php?page=my-orders&amp;filter=<?=e($key)?>" class="order-tab<?=$isCurrent?' is-active':''?>"<?=$isCurrent?' aria-current="page"':''?>><?=e($value)?><?php if($isCurrent&&isset($tabCounts[$key])):?><span class="order-tab-count"><?=(int)$tabCounts[$key]?></span><?php endif;?></a>
<?php endforeach;?></nav>

<div class="lc-grid">

<?php if(in_array($selectedOrdersFilter,['all','buy'],true)):?>
<section class="lc-card<?=$spanFull?>" aria-labelledby="lc-buy-title">
  <header class="lc-head">
    <span class="lc-icon lc-icon--green"><svg class="lc-ico" aria-hidden="true"><use href="#lc-bag"/></svg></span>
    <h2 id="lc-buy-title">Đơn tôi đã mua</h2><span class="lc-count"><?=count($orderList)?></span>
  </header>
  <?php if(!$orderList):?>
  <div class="lc-empty">
    <span class="lc-empty-art"><svg class="lc-ico" aria-hidden="true"><use href="#lc-bag"/></svg></span>
    <p class="lc-empty-title">Chưa có hoạt động mua sắm nào</p>
    <a class="lc-empty-link" href="layout.php?page=home">Dạo một vòng chợ đồ cũ <span class="lc-arrow" aria-hidden="true">→</span></a>
  </div>
  <?php else:?>
  <div class="lc-table-wrap"><table class="lc-table">
    <thead><tr><th scope="col">Đơn hàng</th><th scope="col" class="is-num">Tổng tiền</th><th scope="col">Trạng thái</th><th scope="col"><span class="visually-hidden">Thao tác</span></th></tr></thead>
    <tbody>
    <?php foreach($orderList as $row):?>
    <tr>
      <td><a class="lc-id" href="layout.php?page=order-detail&amp;id=<?=(int)$row['id']?>">#<?=(int)$row['id']?></a><span class="lc-sub"><?=e($fmtDate($row['created_at']))?></span></td>
      <td class="is-num"><?=bao_money((float)$row['total_amount'])?></td>
      <td><span class="lc-status lc-status--<?=e($row['order_status'])?>"><?=e($orderStatusText[$row['order_status']]??$row['order_status'])?></span><span class="lc-sub"><?=e($paymentText[$row['payment_status']]??$row['payment_status'])?> · <?=e($row['payment_method'])?></span></td>
      <td class="is-end"><a class="lc-row-link" href="layout.php?page=order-detail&amp;id=<?=(int)$row['id']?>">Chi tiết <span class="lc-arrow" aria-hidden="true">→</span></a></td>
    </tr>
    <?php endforeach;?>
    </tbody></table></div>
  <?php endif;?>
</section>
<?php endif;?>

<?php if(in_array($selectedOrdersFilter,['all','sell'],true)):?>
<section class="lc-card<?=$spanFull?>" aria-labelledby="lc-sell-title">
  <header class="lc-head">
    <span class="lc-icon lc-icon--orange"><svg class="lc-ico" aria-hidden="true"><use href="#lc-tag"/></svg></span>
    <h2 id="lc-sell-title">Đơn tôi đã bán</h2><span class="lc-count"><?=count($saleOrders)?></span>
  </header>
  <?php if(!$saleOrders):?>
  <div class="lc-empty">
    <span class="lc-empty-art"><svg class="lc-ico" aria-hidden="true"><use href="#lc-tag"/></svg></span>
    <p class="lc-empty-title">Chưa có đơn bán nào</p>
    <a class="lc-empty-link" href="layout.php?page=create-product">Đăng sản phẩm đầu tiên <span class="lc-arrow" aria-hidden="true">→</span></a>
  </div>
  <?php else:?>
  <div class="lc-table-wrap"><table class="lc-table">
    <thead><tr><th scope="col">Đơn hàng</th><th scope="col" class="is-num">Giá trị phần bán</th><th scope="col">Trạng thái</th><th scope="col"><span class="visually-hidden">Thao tác</span></th></tr></thead>
    <tbody>
    <?php foreach($saleOrders as $row):?>
    <tr>
      <td><a class="lc-id" href="layout.php?page=order-detail&amp;id=<?=(int)$row['id']?>">#<?=(int)$row['id']?></a><span class="lc-sub"><?=e($row['buyer'])?> · <?=e($fmtDate($row['created_at']))?></span></td>
      <td class="is-num"><?=bao_money((float)$row['seller_total'])?><span class="lc-sub"><?=(int)$row['item_count']?> sản phẩm</span></td>
      <td><span class="lc-status lc-status--<?=e($row['order_status'])?>"><?=e($orderStatusText[$row['order_status']]??$row['order_status'])?></span><span class="lc-sub"><?=e($paymentText[$row['payment_status']]??$row['payment_status'])?></span></td>
      <td class="is-end"><a class="lc-row-link" href="layout.php?page=order-detail&amp;id=<?=(int)$row['id']?>">Chi tiết <span class="lc-arrow" aria-hidden="true">→</span></a></td>
    </tr>
    <?php endforeach;?>
    </tbody></table></div>
  <?php endif;?>
</section>
<?php endif;?>

<?php if(in_array($selectedOrdersFilter,['all','barter'],true)):?>
<section class="lc-card lc-span-2" aria-labelledby="lc-barter-title">
  <header class="lc-head">
    <span class="lc-icon lc-icon--teal"><svg class="lc-ico" aria-hidden="true"><use href="#lc-swap"/></svg></span>
    <h2 id="lc-barter-title">Giao dịch trao đổi</h2><span class="lc-count"><?=count($tradeOrders)?></span>
  </header>
  <?php if(!$tradeOrders):?>
  <div class="lc-empty">
    <span class="lc-empty-art"><svg class="lc-ico" aria-hidden="true"><use href="#lc-swap"/></svg></span>
    <p class="lc-empty-title">Chưa có giao dịch trao đổi nào</p>
    <a class="lc-empty-link" href="layout.php?page=barter">Khám phá món đồ để trao đổi <span class="lc-arrow" aria-hidden="true">→</span></a>
  </div>
  <?php else:?>
  <div class="lc-table-wrap"><table class="lc-table">
    <thead><tr><th scope="col">Yêu cầu</th><th scope="col">Hai sản phẩm</th><th scope="col">Trạng thái</th><th scope="col"><span class="visually-hidden">Thao tác</span></th></tr></thead>
    <tbody>
    <?php foreach($tradeOrders as $row):?>
    <tr>
      <td><a class="lc-id" href="layout.php?page=barter-detail&amp;id=<?=(int)$row['id']?>">#<?=(int)$row['id']?></a><span class="lc-sub"><?=e($fmtDate($row['created_at']))?></span></td>
      <td><?=e($row['offered_title'])?> ↔ <?=e($row['requested_title'])?><span class="lc-sub"><?=e($row['sender_name'])?> → <?=e($row['receiver_name'])?></span></td>
      <td><span class="lc-status lc-status--<?=e($row['status'])?>"><?=e($tradeStatusText[$row['status']]??$row['status'])?></span></td>
      <td class="is-end"><a class="lc-row-link" href="layout.php?page=barter-detail&amp;id=<?=(int)$row['id']?>">Chi tiết / Chat <span class="lc-arrow" aria-hidden="true">→</span></a></td>
    </tr>
    <?php endforeach;?>
    </tbody></table></div>
  <?php endif;?>
</section>
<?php endif;?>

<?php if($selectedOrdersFilter==='listings'):?>
<section class="lc-card lc-span-2" aria-labelledby="lc-listing-title">
  <svg class="act-sprite" aria-hidden="true" focusable="false">
    <symbol id="act-detail" viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><polyline points="14 3 14 8 19 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/></symbol>
    <symbol id="act-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
    <symbol id="act-eye" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="act-eye-off" viewBox="0 0 24 24"><path d="M3 3l18 18"/><path d="M10.6 5.1A10.6 10.6 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.1 3.9"/><path d="M6.3 6.3A15 15 0 0 0 2 12s3.5 7 10 7a10 10 0 0 0 5.3-1.4"/><path d="M10 10a3 3 0 0 0 4 4"/></symbol>
    <symbol id="act-trash" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></symbol>
  </svg>
  <header class="lc-head">
    <span class="lc-icon lc-icon--green"><svg class="lc-ico" aria-hidden="true"><use href="#lc-box"/></svg></span>
    <h2 id="lc-listing-title">Tin đăng của tôi</h2><span class="lc-count"><?=count($listingRows)?></span>
  </header>
  <?php if(!$listingRows):?>
  <div class="lc-empty">
    <span class="lc-empty-art"><svg class="lc-ico" aria-hidden="true"><use href="#lc-box"/></svg></span>
    <p class="lc-empty-title">Bạn chưa có tin đăng nào</p>
    <a class="lc-empty-link" href="layout.php?page=create-product">Đăng sản phẩm đầu tiên <span class="lc-arrow" aria-hidden="true">→</span></a>
  </div>
  <?php else:?>
  <div class="mp-listings">
  <?php foreach($listingRows as $item):?>
  <?php $isActive=$item['status']==='active';$canManage=in_array($item['status'],['active','hidden'],true);?>
  <article class="mp-listing"><img src="<?=e(bao_image_src((string)$item['image_url']))?>" alt="<?=e($item['title'])?>">
  <div class="mp-listing-info"><h2><?=e($item['title'])?></h2><strong><?=bao_money((float)$item['price'])?></strong><p class="mp-hint">Đăng: <?=e($item['created_at'])?> · <?=e($item['moderation_status'])?> · <?=e($item['status'])?></p></div>
  <div class="mp-actions">
    <a class="act-btn act-detail" href="layout.php?page=product-detail&amp;id=<?=(int)$item['id']?>"><svg class="act-ico" aria-hidden="true"><use href="#act-detail"/></svg>Chi tiết</a>
    <?php if($canManage):?>
    <a class="act-btn act-edit" href="layout.php?page=create-product&amp;id=<?=(int)$item['id']?>"><svg class="act-ico" aria-hidden="true"><use href="#act-edit"/></svg>Sửa</a>
    <form action="layout.php?page=my-products" method="post">
      <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
      <input type="hidden" name="product_id" value="<?=(int)$item['id']?>">
      <button class="act-btn act-hide" name="listing_action" value="<?=$isActive?'hide':'activate'?>" type="submit"><svg class="act-ico" aria-hidden="true"><use href="#<?=$isActive?'act-eye-off':'act-eye'?>"/></svg><?=$isActive?'Ẩn':'Hiện'?></button>
    </form>
    <?php if(!(int)$item['has_history']):?>
    <form action="layout.php?page=my-products" method="post" onsubmit="return confirm('Xóa vĩnh viễn tin đăng này?')">
      <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
      <input type="hidden" name="product_id" value="<?=(int)$item['id']?>">
      <button class="act-btn act-delete" type="submit" name="listing_action" value="delete"><svg class="act-ico" aria-hidden="true"><use href="#act-trash"/></svg>Xóa</button>
    </form>
    <?php endif;?>
    <?php endif;?>
  </div></article>
  <?php endforeach;?></div>
  <?php endif;?>
</section>
<?php endif;?>

</div>
</section>