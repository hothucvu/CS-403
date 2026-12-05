<?php
// $cartItems, $cartTotal, $cartNotice and $cartError are provided by
// BE/cart-data.php, loaded before the header in FE/layout.php.
$currency = __('common.currency');
?>
<link rel="stylesheet" href="./assets/css/cart.css">
<section class="cart-page">
    <div class="cart-top">
        <div>
            <p class="cart-kicker"><?php _e('cart.kicker'); ?></p>
            <h1><?php _e('cart.title'); ?></h1>
            <p class="cart-muted"><?php _e('cart.subtitle'); ?></p>
        </div>
        <a class="pill-link" href="layout.php?page=home"><span class="pill-arrow pill-arrow--prev" aria-hidden="true">←</span> <?php _e('cart.continue'); ?></a>
    </div>

    <?php if ($cartNotice !== ''): ?>
        <p class="cart-alert cart-success" role="status"><?php echo e($cartNotice); ?></p>
    <?php endif; ?>
    <?php if ($cartError !== ''): ?>
        <p class="cart-alert cart-error" role="alert"><?php echo e($cartError); ?></p>
    <?php endif; ?>

    <?php if (empty($cartItems)): ?>
        <div class="cart-empty">
            <div class="cart-empty-icon" aria-hidden="true">🛒</div>
            <h2><?php _e('cart.empty_title'); ?></h2>
            <p><?php _e('cart.empty_text'); ?></p>
            <a class="cart-primary" href="layout.php?page=home"><?php _e('cart.view_products'); ?></a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-list">
                <?php foreach ($cartItems as $item): ?>
                    <article class="cart-item">
                        <div class="cart-item-media">
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="<?php echo e($item['image_url']); ?>" alt="<?php echo e($item['title']); ?>">
                            <?php else: ?>
                                <div class="cart-image-fallback" aria-hidden="true">🛍️</div>
                            <?php endif; ?>
                        </div>
                        <div class="cart-item-details">
                            <h2><?php echo e($item['title']); ?></h2>
                            <p class="cart-price"><?php echo number_format((float) $item['price'], 0, ',', '.'); ?> <?php echo e($currency); ?></p>
                            <p class="cart-muted"><?php _e('cart.quantity', ['n' => 1]); ?></p>
                        </div>
                        <form method="post" action="layout.php?page=cart" class="cart-remove-form">
                            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                            <input type="hidden" name="cart_action" value="remove">
                            <input type="hidden" name="product_id" value="<?php echo (int) $item['product_id']; ?>">
                            <button type="submit" class="cart-remove"><?php _e('cart.remove'); ?></button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
            <aside class="cart-summary">
                <h2><?php _e('cart.summary'); ?></h2>
                <div class="cart-summary-line"><span><?php _e('cart.item_count'); ?></span><strong><?php echo count($cartItems); ?></strong></div>
                <div class="cart-summary-line cart-summary-total"><span><?php _e('cart.total'); ?></span><strong><?php echo number_format($cartTotal, 0, ',', '.'); ?> <?php echo e($currency); ?></strong></div>
                <a class="cart-primary" href="layout.php?page=checkout"><?php _e('cart.checkout'); ?></a>
                <p class="cart-muted"><?php _e('cart.demo_note'); ?></p>
            </aside>
        </div>
    <?php endif; ?>
</section>