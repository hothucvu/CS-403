<link rel="stylesheet" href="./assets/css/marketplace.css">
<section class="mp-page">
  <div class="mp-heading">
    <div>
      <p class="mp-eyebrow"><?php _e('create.eyebrow'); ?></p>
      <h1><?php _e($editingId > 0 ? 'create.title_edit' : 'create.title_new'); ?></h1>
      <p><?php _e('create.subtitle'); ?></p>
    </div>
    <a class="pill-link" href="layout.php?page=my-orders&amp;filter=listings"><?php _e('create.orders_link'); ?> <span class="pill-arrow pill-arrow--next" aria-hidden="true">→</span></a>
  </div>

  <?php if ($listingError !== ''): ?><p class="mp-alert mp-error" role="alert"><?php echo e($listingError); ?></p><?php endif; ?>

  <?php if (!$listingCategories): ?>
  <div class="mp-panel"><?php _e('create.no_categories'); ?></div>
  <?php elseif ($editingId === 0 || ($editProduct && in_array($editProduct['status'], ['active', 'hidden'], true))): ?>
  <div class="mp-panel mp-form-panel">
    <form method="post" action="layout.php?page=create-product<?php echo $editingId > 0 ? '&amp;id=' . $editingId : ''; ?>" enctype="multipart/form-data" class="mp-form">
      <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">

      <label for="listing_title"><?php _e('create.f_title'); ?></label>
      <input id="listing_title" name="title" maxlength="200" minlength="5" required placeholder="<?php echo e(__('create.f_title_ph')); ?>" value="<?php echo e($listingForm['title']); ?>">

      <label for="listing_category"><?php _e('create.f_category'); ?></label>
      <select id="listing_category" name="category_id" required>
        <option value=""><?php _e('create.f_category_ph'); ?></option>
        <?php foreach ($listingCategories as $cat): ?>
          <option value="<?php echo (int)$cat['id']; ?>" <?php echo (int)$listingForm['category_id'] === (int)$cat['id'] ? 'selected' : ''; ?>><?php echo e($cat['name']); ?></option>
        <?php endforeach; ?>
      </select>

      <label for="listing_description"><?php _e('create.f_desc'); ?></label>
      <textarea id="listing_description" name="description" rows="5" maxlength="5000" minlength="10" required placeholder="<?php echo e(__('create.f_desc_ph')); ?>"><?php echo e($listingForm['description']); ?></textarea>

      <div class="mp-two-fields">
        <div>
          <label for="listing_price"><?php _e('create.f_price'); ?></label>
          <input id="listing_price" name="price" type="number" step="1000" min="0" max="999999999" value="<?php echo e($listingForm['price']); ?>" required>
        </div>
        <div>
          <label for="listing_condition"><?php _e('create.f_condition'); ?></label>
          <input id="listing_condition" name="condition_percent" type="number" min="1" max="100" value="<?php echo e($listingForm['condition_percent']); ?>" required>
        </div>
      </div>

      <label for="listing_type"><?php _e('create.f_type'); ?></label>
      <select id="listing_type" name="transaction_type" required>
        <option value="sell" <?php echo $listingForm['transaction_type'] === 'sell' ? 'selected' : ''; ?>><?php _e('create.type_sell'); ?></option>
        <option value="barter" <?php echo $listingForm['transaction_type'] === 'barter' ? 'selected' : ''; ?>><?php _e('create.type_barter'); ?></option>
        <option value="both" <?php echo $listingForm['transaction_type'] === 'both' ? 'selected' : ''; ?>><?php _e('create.type_both'); ?></option>
      </select>

      <label for="product_image"><?php echo e(__('create.f_image') . ' ' . ($editingId > 0 ? __('create.f_image_edit') : '*')); ?></label>
      <input id="product_image" name="product_image" type="file" accept="image/jpeg,image/png,image/webp" <?php echo $editingId === 0 ? 'required' : ''; ?>>
      <p class="mp-hint"><?php _e('create.image_hint'); ?></p>
      <?php if (!empty($editProduct['image_url'])): ?>
        <p class="mp-hint"><?php _e('create.image_current'); ?></p>
        <img class="mp-preview" src="<?php echo e($editProduct['image_url']); ?>" alt="<?php echo e(__('create.image_current_alt')); ?>">
      <?php endif; ?>

      <button type="submit" class="mp-primary"><?php _e($editingId > 0 ? 'create.submit_edit' : 'create.submit_new'); ?></button>
    </form>
  </div>
  <?php endif; ?>
</section>