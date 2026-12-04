<?php $flash=bao_pull_flash(); ?>
<link rel="stylesheet" href="./assets/css/bao.css"><link rel="stylesheet" href="./assets/css/list-cards.css">
<section class="bao-page">
<?php include __DIR__ . '/../includes/list-icons.php'; ?>
<div class="bao-page-heading"><div><p class="bao-eyebrow">REUSE / BARTER TOKEN</p><h1>Ví điểm của tôi</h1><p>Điểm quy đổi nội bộ dùng cho mô phỏng đồ án, không phải tiền thật.</p></div></div>
<?php if($flash):?><p class="bao-alert"><?=e($flash['message'])?></p><?php endif;?>
<?php if($walletError):?><p class="bao-alert bao-error"><?=e($walletError)?></p><?php endif;?>

<div class="lc-grid">
  <section class="lc-card lc-span-2" aria-labelledby="lc-balance-title">
    <header class="lc-head">
      <span class="lc-icon lc-icon--orange"><svg class="lc-ico" aria-hidden="true"><use href="#lc-wallet"/></svg></span>
      <h2 id="lc-balance-title">Số dư hiện tại</h2>
    </header>
    <div class="lc-balance"><strong class="lc-balance-num"><?=number_format($walletBalance,0,',','.')?></strong><span class="lc-balance-unit">điểm</span></div>
    <p class="lc-note">Chưa tích hợp quy đổi/chi trả tiền thực tế.</p>
  </section>

  <section class="lc-card lc-span-2" aria-labelledby="lc-history-title">
    <header class="lc-head">
      <span class="lc-icon lc-icon--green"><svg class="lc-ico" aria-hidden="true"><use href="#lc-wallet"/></svg></span>
      <h2 id="lc-history-title">Lịch sử thay đổi điểm</h2><span class="lc-count"><?=count($walletRows)?></span>
    </header>
    <?php if(!$walletRows):?>
    <div class="lc-empty">
      <span class="lc-empty-art"><svg class="lc-ico" aria-hidden="true"><use href="#lc-wallet"/></svg></span>
      <p class="lc-empty-title">Chưa có giao dịch điểm nào</p>
      <a class="lc-empty-link" href="layout.php?page=home">Mua sắm để tích điểm <span class="lc-arrow" aria-hidden="true">→</span></a>
    </div>
    <?php else:?>
    <div class="lc-table-wrap"><table class="lc-table">
      <thead><tr><th scope="col">Ngày</th><th scope="col" class="is-num">Biến động</th><th scope="col" class="is-num">Số dư</th><th scope="col">Ghi chú</th></tr></thead>
      <tbody>
      <?php foreach($walletRows as $row): $delta=(int)$row['change_amount'];?>
      <tr>
        <td><?=e(date('d/m/Y H:i',strtotime((string)$row['created_at'])))?></td>
        <td class="is-num"><span class="lc-delta <?=$delta>0?'lc-delta--up':'lc-delta--down'?>"><?=($delta>0?'+':'').$delta?></span></td>
        <td class="is-num"><?=(int)$row['balance_after']?></td>
        <td><?=e($row['note'])?></td>
      </tr>
      <?php endforeach;?>
      </tbody></table></div>
    <?php endif;?>
  </section>
</div>
</section>