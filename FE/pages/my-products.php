<?php
$statusText = [];
foreach (['active', 'hidden', 'sold', 'bartered'] as $key) {
    $statusText[$key] = __('listing.st_' . $key);
}
$moderationText = [];
foreach (['pending', 'approved', 'rejected'] as $key) {
    $moderationText[$key] = __('listing.mod_' . $key);
}
$money = static fn(float $value): string => reuse_number($value) . ' ' . __('common.currency');
?>
<link rel="stylesheet" href="./assets/css/marketplace.css">
<section class="mp-page">
  <div class="mp-heading"><div><p class="mp-eyebrow"><?php _e('myprod.eyebrow'); ?></p><h1><?php _e('myprod.title'); ?></h1><p><?php _e('myprod.subtitle'); ?></p></div><a class="mp-primary mp-button-link" href="layout.php?page=create-product"><?php _e('orders.post_link'); ?></a></div>
  <?php if ($myProductsNotice !== ''): ?><p class="mp-alert mp-success" role="status"><?php echo e($myProductsNotice); ?></p><?php endif; ?>
  <?php if ($myProductsError !== ''): ?><p class="mp-alert mp-error" role="alert"><?php echo e($myProductsError); ?></p><?php endif; ?>
  <?php if (empty($myListings)): ?>
    <div class="mp-panel mp-empty"><h2><?php _e('myprod.empty_title'); ?></h2><p><?php _e('myprod.empty_text'); ?></p><a class="mp-primary mp-button-link" href="layout.php?page=create-product"><?php _e('myprod.empty_cta'); ?></a></div>
  <?php else: ?>
    <div class="mp-listings">
    <?php foreach ($myListings as $item): ?>
      <article class="mp-listing">
        <img src="<?php echo e($item['image_url'] ?: './assets/image/ban-phim-co.png'); ?>" alt="<?php echo e($item['title']); ?>">
        <div class="mp-listing-info"><h2><?php echo e($item['title']); ?></h2><strong><?php echo e($money((float)$item['price'])); ?></strong>
          <p class="mp-hint"><?php echo e(__('myprod.status_line', [
              'status' => $statusText[$item['status']] ?? $item['status'],
              'mod' => $moderationText[$item['moderation_status']] ?? $item['moderation_status'],
          ])); ?></p></div>
        <div class="mp-actions"><a class="mp-secondary" href="layout.php?page=create-product&amp;id=<?php echo (int)$item['id']; ?>"><?php _e('myprod.edit'); ?></a>
          <?php if (in_array($item['status'], ['active', 'hidden'], true)): ?>
          <form method="post" action="layout.php?page=my-products"><input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>"><input type="hidden" name="product_id" value="<?php echo (int)$item['id']; ?>"><input type="hidden" name="listing_action" value="<?php echo $item['status'] === 'active' ? 'hide' : 'activate'; ?>"><button type="submit" class="mp-secondary"><?php _e($item['status'] === 'active' ? 'myprod.hide' : 'myprod.show'); ?></button></form>
          <?php if ((int) $item['has_history']): ?>
            <button type="button" class="mp-danger" disabled title="<?php echo e(__('myprod.cannot_delete_tip')); ?>"><?php _e('myprod.cannot_delete'); ?></button>
          <?php else: ?>
          <form method="post" action="layout.php?page=my-products" onsubmit="return confirm(<?php echo e(json_encode(__('myprod.confirm_delete'))); ?>);">
            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
            <input type="hidden" name="product_id" value="<?php echo (int)$item['id']; ?>">
            <input type="hidden" name="listing_action" value="delete">
            <button type="submit" class="mp-danger"><?php _e('myprod.delete'); ?></button>
          </form>
          <?php endif; ?>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>