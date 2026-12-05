<?php
$flash=bao_pull_flash();
$noteText=static function(string $note):string{
    $patterns=[
        '/^Thưởng mua đơn #(\d+) hoàn tất$/u'=>'wallet.note_buy',
        '/^Thưởng bán đơn #(\d+) hoàn tất$/u'=>'wallet.note_sell',
        '/^Thưởng trao đổi #(\d+) thành công$/u'=>'wallet.note_barter',
    ];
    foreach($patterns as $pattern=>$key){
        if(preg_match($pattern,$note,$match))return __($key,['id'=>$match[1]]);
    }
    return $note;
};
?>
<link rel="stylesheet" href="./assets/css/bao.css"><link rel="stylesheet" href="./assets/css/list-cards.css">
<section class="bao-page">
<?php include __DIR__ . '/../includes/list-icons.php'; ?>
<div class="bao-page-heading"><div><p class="bao-eyebrow"><?php _e('wallet.eyebrow'); ?></p><h1><?php _e('wallet.title'); ?></h1><p><?php _e('wallet.subtitle'); ?></p></div></div>
<?php if($flash):?><p class="bao-alert"><?=e($flash['message'])?></p><?php endif;?>
<?php if($walletError):?><p class="bao-alert bao-error"><?=e($walletError)?></p><?php endif;?>

<div class="lc-grid">
  <section class="lc-card lc-span-2" aria-labelledby="lc-balance-title">
    <header class="lc-head">
      <span class="lc-icon lc-icon--orange"><svg class="lc-ico" aria-hidden="true"><use href="#lc-wallet"/></svg></span>
      <h2 id="lc-balance-title"><?php _e('wallet.balance_title'); ?></h2>
    </header>
    <div class="lc-balance"><strong class="lc-balance-num"><?=e(reuse_number((float)$walletBalance))?></strong><span class="lc-balance-unit"><?php _e('wallet.unit'); ?></span></div>
    <p class="lc-note"><?php _e('wallet.balance_note'); ?></p>
  </section>

  <section class="lc-card lc-span-2" aria-labelledby="lc-history-title">
    <header class="lc-head">
      <span class="lc-icon lc-icon--green"><svg class="lc-ico" aria-hidden="true"><use href="#lc-wallet"/></svg></span>
      <h2 id="lc-history-title"><?php _e('wallet.history_title'); ?></h2><span class="lc-count"><?=count($walletRows)?></span>
    </header>
    <?php if(!$walletRows):?>
    <div class="lc-empty">
      <span class="lc-empty-art"><svg class="lc-ico" aria-hidden="true"><use href="#lc-wallet"/></svg></span>
      <p class="lc-empty-title"><?php _e('wallet.empty'); ?></p>
      <a class="lc-empty-link" href="layout.php?page=home"><?php _e('wallet.empty_link'); ?> <span class="lc-arrow" aria-hidden="true">→</span></a>
    </div>
    <?php else:?>
    <div class="lc-table-wrap"><table class="lc-table">
      <thead><tr><th scope="col"><?php _e('wallet.col_date'); ?></th><th scope="col" class="is-num"><?php _e('wallet.col_change'); ?></th><th scope="col" class="is-num"><?php _e('wallet.col_balance'); ?></th><th scope="col"><?php _e('wallet.col_note'); ?></th></tr></thead>
      <tbody>
      <?php foreach($walletRows as $row): $delta=(int)$row['change_amount'];?>
      <tr>
        <td><?=e(date('d/m/Y H:i',strtotime((string)$row['created_at'])))?></td>
        <td class="is-num"><span class="lc-delta <?=$delta>0?'lc-delta--up':'lc-delta--down'?>"><?=($delta>0?'+':'').e(reuse_number((float)$delta))?></span></td>
        <td class="is-num"><?=e(reuse_number((float)$row['balance_after']))?></td>
        <td><?=e($noteText((string)$row['note']))?></td>
      </tr>
      <?php endforeach;?>
      </tbody></table></div>
    <?php endif;?>
  </section>
</div>
</section>