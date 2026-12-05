<?php
require_once __DIR__ . '/../../BE/db.php';
$productId = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$product = null;
if ($productId && $productId > 0) {
    $stmt = $conn->prepare("SELECT p.id, p.user_id, p.title, p.description, p.image_url, p.price, p.condition_percent,
      p.transaction_type, p.moderation_status, p.status, p.created_at, u.fullname AS seller_name, u.reputation_score,
      c.name AS category_name
      FROM products p JOIN users u ON u.id = p.user_id JOIN categories c ON c.id = p.category_id
      WHERE p.id = ? AND ( (p.status = 'active' AND p.moderation_status = 'approved') OR p.user_id = ? OR ? = 1 ) LIMIT 1");
    $viewerId = (int)($_SESSION['user_id'] ?? 0);
    $isAdmin = (int)(($_SESSION['role'] ?? '') === 'admin');
    $stmt->bind_param('iii', $productId, $viewerId, $isAdmin);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$isOwner = $product && (int)$product['user_id'] === (int)($_SESSION['user_id'] ?? 0);
$isAvailable = $product && $product['status'] === 'active' && $product['moderation_status'] === 'approved';
$canBuy = $isAvailable && in_array($product['transaction_type'], ['sell', 'both'], true);
$canSwap = $isAvailable && in_array($product['transaction_type'], ['barter', 'both'], true);
$currency = __('common.currency');
$typeText = [
    'sell' => __('detail.type_sell'),
    'barter' => __('detail.type_barter'),
    'both' => __('detail.type_both'),
];
$priceText = $product
    ? (function_exists('reuse_number') ? reuse_number((float)$product['price']) : number_format((float)$product['price'], 0, ',', '.'))
    : '';

// Chuỗi cho product-detail.js (gợi ý giá & trao đổi).
$suggestLocale = reuse_languages()[reuse_current_lang()]['locale'];
$suggestI18n = ['currency' => $currency];
foreach (['loading', 'price', 'no_price', 'matches_title', 'match_item', 'no_matches', 'error'] as $key) {
    $suggestI18n[$key] = __('detail.js_' . $key);
}
?>
<link rel="stylesheet" href="./assets/css/product-detail.css">
<link rel="stylesheet" href="./assets/css/bao.css">

<div class="detail-page">

<a href="layout.php?page=home" class="detail-back"><?php _e('detail.back'); ?></a>

<?php if (!$product): ?>
<section class="detail-empty">
  <h1><?php _e('detail.not_found_title'); ?></h1>
  <p><?php _e('detail.not_found_text'); ?></p>
  <a href="layout.php?page=home"><?php _e('detail.see_others'); ?></a>
</section>
<?php else: ?>

<svg class="detail-sprite" aria-hidden="true" focusable="false">
  <symbol id="dt-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
</svg>

<section class="detail-wrap">
  <div class="detail-media">
    <img src="<?php echo e($product['image_url'] ?: './assets/image/ban-phim-co.png'); ?>" alt="<?php echo e($product['title']); ?>">
  </div>

  <div class="detail-info">
    <span class="detail-category"><?php echo e(__($product['category_name'])); ?></span>
    <h1><?php echo e($product['title']); ?></h1>
    <p class="detail-price"><?php echo e($priceText); ?> <?php echo e($currency); ?></p>

    <dl class="detail-meta">
      <div><dt><?php _e('detail.condition'); ?></dt><dd><?php echo (int)$product['condition_percent']; ?>%</dd></div>
      <div><dt><?php _e('detail.type'); ?></dt><dd><?php echo e($typeText[$product['transaction_type']] ?? $product['transaction_type']); ?></dd></div>
      <div><dt><?php _e('detail.seller'); ?></dt><dd><?php _e('detail.seller_line', ['name' => $product['seller_name'], 'n' => (int)$product['reputation_score']]); ?></dd></div>
      <div><dt><?php _e('detail.posted'); ?></dt><dd><?php echo e(date('d/m/Y', strtotime($product['created_at']))); ?></dd></div>
    </dl>

    <div class="detail-actions">
      <?php if ($isOwner): ?>
        <a href="layout.php?page=create-product&amp;id=<?php echo (int)$product['id']; ?>" class="detail-btn">
          <svg class="detail-ico" aria-hidden="true"><use href="#dt-edit"/></svg><?php _e('detail.edit_own'); ?>
        </a>
      <?php else: ?>
        <?php if ($canBuy): ?>
          <?php if (isset($_SESSION['user_id'])): ?>
            <form method="post" action="layout.php?page=cart">
              <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
              <input type="hidden" name="cart_action" value="add">
              <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
              <button type="submit" class="detail-btn"><svg class="detail-ico" aria-hidden="true"><use href="#ico-cart"/></svg><?php _e('detail.add_cart'); ?></button>
            </form>
          <?php else: ?>
            <a href="layout.php?page=login" class="detail-btn"><svg class="detail-ico" aria-hidden="true"><use href="#ico-user"/></svg><?php _e('detail.login_to_buy'); ?></a>
          <?php endif; ?>
        <?php endif; ?>
        <?php if ($canSwap): ?>
          <a href="layout.php?page=barter" class="detail-btn detail-outline"><svg class="detail-ico" aria-hidden="true"><use href="#ico-swap"/></svg><?php _e('detail.offer_swap'); ?></a>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="detail-description">
  <h2><?php _e('detail.info_title'); ?></h2>
  <p><?php echo nl2br(e($product['description'])); ?></p>
</section>

<section class="bao-panel" id="bao-suggestions"
         data-locale="<?php echo e($suggestLocale); ?>"
         data-i18n="<?php echo e(json_encode($suggestI18n, JSON_UNESCAPED_UNICODE)); ?>">
  <h2><?php _e('detail.suggest_title'); ?></h2>
  <p class="bao-muted"><?php _e('detail.suggest_note'); ?></p>
  <button type="button" class="bao-btn" id="bao-suggest-btn" data-id="<?php echo (int)$product['id']; ?>"><?php _e('detail.suggest_btn'); ?></button>
  <div id="bao-suggest-results" class="bao-muted" aria-live="polite"></div>
</section>

<?php endif; ?>

</div>
<?php if ($product): ?>
<script src="./assets/js/product-detail.js"></script>
<?php endif; ?>
