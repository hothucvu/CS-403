<?php
$labels = [];
foreach (['pending', 'accepted', 'review', 'rejected', 'completed'] as $statusKey) {
    $labels[$statusKey] = __('barter.st_' . $statusKey);
}
$currency = __('common.currency');
$money = static fn(float $value): string => number_format($value, 0, ',', '.') . ' ' . $currency;

// Chuỗi cho barter-preview.js (khung xem trước món đồ).
$previewLocale = reuse_languages()[reuse_current_lang()]['locale'];
$previewI18n = [
    'currency' => $currency,
    'condition' => __('barter.js_condition'),
    'no_desc' => __('barter.js_no_desc'),
    'owner' => __('barter.js_owner'),
];

$sections = [
    ['title' => __('barter.incoming'), 'rows' => $incomingRequests, 'incoming' => true],
    ['title' => __('barter.outgoing'), 'rows' => $outgoingRequests, 'incoming' => false],
];
?>
<link rel="stylesheet" href="./assets/css/barter.css">
<link rel="stylesheet" href="./assets/css/notifications.css">

<section class="barter-page">
  <div class="barter-head">
    <div>
      <p class="barter-eyebrow"><?php _e('barter.eyebrow'); ?></p>
      <h1><?php _e('barter.title'); ?></h1>
      <p><?php _e('barter.subtitle'); ?></p>
    </div>
    <a class="barter-top-link" href="layout.php?page=my-orders&amp;filter=barter">
      <span><?php _e('barter.list_link'); ?></span>
    </a>
  </div>

  <?php if ($barterError): ?>
    <p class="barter-message barter-err" role="alert"><?= e($barterError) ?></p>
  <?php endif; ?>
  <?php if ($barterNotice): ?>
    <p class="barter-message barter-ok" role="status"><?= e($barterNotice) ?></p>
  <?php endif; ?>

  <!-- ===== KHỐI TẠO YÊU CẦU TRAO ĐỔI ===== -->
  <div class="barter-box barter-create-box">
    <div class="barter-box-head">
      <div class="barter-box-icon is-swap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
      </div>
      <h2><?php _e('barter.create_title'); ?></h2>
    </div>

    <?php if (!$myBarterProducts): ?>
      <div class="barter-empty-dashed">
        <div class="barter-empty-ico">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
        </div>
        <p class="barter-empty-text"><?php _e('barter.need_product'); ?></p>
        <a class="barter-btn" href="layout.php?page=create-product"><?php _e('barter.post_cta'); ?></a>
      </div>
    <?php elseif (!$otherBarterProducts): ?>
      <div class="barter-empty-dashed">
        <p class="barter-empty-text"><?php _e('barter.no_others'); ?></p>
      </div>
    <?php else: ?>
      <form class="barter-form" action="layout.php?page=barter" method="post"
            data-locale="<?= e($previewLocale) ?>" data-i18n="<?= e(json_encode($previewI18n, JSON_UNESCAPED_UNICODE)) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="barter_action" value="create">

        <div class="barter-form-grid">
          <div class="barter-field">
            <label for="offered_product_id"><?php _e('barter.f_offered'); ?></label>
            <select required id="offered_product_id" name="offered_product_id">
              <option value=""><?php _e('barter.offered_ph'); ?></option>
              <?php foreach ($myBarterProducts as $p): ?>
                <option value="<?= (int)$p['id'] ?>"
                        data-image="<?= e(bao_image_src((string)$p['image_url'])) ?>"
                        data-title="<?= e($p['title']) ?>"
                        data-price="<?= (float)$p['price'] ?>"
                        data-description="<?= e($p['description']) ?>"
                        data-condition="<?= (int)$p['condition_percent'] ?>">
                  <?= e($p['title']) ?> · <?= e($money((float)$p['price'])) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="reuse-product-preview" id="offered-preview" hidden></div>
          </div>

          <div class="barter-field">
            <label for="requested_product_id"><?php _e('barter.f_requested'); ?></label>
            <select required id="requested_product_id" name="requested_product_id">
              <option value=""><?php _e('barter.requested_ph'); ?></option>
              <?php foreach ($otherBarterProducts as $p): ?>
                <option value="<?= (int)$p['id'] ?>"
                        data-image="<?= e(bao_image_src((string)$p['image_url'])) ?>"
                        data-title="<?= e($p['title']) ?>"
                        data-price="<?= (float)$p['price'] ?>"
                        data-description="<?= e($p['description']) ?>"
                        data-owner="<?= e($p['owner_name']) ?>"
                        data-condition="<?= (int)$p['condition_percent'] ?>"
                        <?= ((int)($_GET['requested'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>>
                  <?= e($p['title']) ?> · <?= e($p['owner_name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="reuse-product-preview" id="requested-preview" hidden></div>
          </div>
        </div>

        <div class="barter-form-footer">
          <button class="barter-btn" type="submit"><?php _e('barter.submit'); ?></button>
        </div>
      </form>
    <?php endif; ?>

    <div class="barter-hint-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
      <span><?php _e('barter.hint'); ?></span>
    </div>
  </div>

  <!-- ===== DANH SÁCH YÊU CẦU ĐẾN & ĐÃ GỬI ===== -->
  <div class="barter-cols">
    <?php foreach ($sections as $section): ?>
      <div class="barter-box">
        <div class="barter-box-head">
          <div class="barter-box-icon <?= $section['incoming'] ? 'is-in' : 'is-out' ?>">
            <?php if ($section['incoming']): ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/></svg>
            <?php else: ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            <?php endif; ?>
          </div>
          <h2><?= e($section['title']) ?></h2>
          <span class="barter-count"><?= count($section['rows']) ?></span>
        </div>

        <?php if (!$section['rows']): ?>
          <div class="barter-empty-dashed is-compact">
            <p class="barter-empty-text"><?php _e('barter.no_requests'); ?></p>
          </div>
        <?php else: ?>
          <div class="barter-request-list">
            <?php foreach ($section['rows'] as $b): ?>
              <article class="barter-request">
                <div class="barter-request-top">
                  <p class="barter-pair">
                    <strong><?= e($b['offered_title']) ?></strong>
                    <span class="barter-pair-arrow">↔</span>
                    <strong><?= e($b['requested_title']) ?></strong>
                  </p>
                  <span class="barter-status st-<?= e($b['status']) ?>"><?= e($labels[$b['status']] ?? $b['status']) ?></span>
                </div>

                <p class="barter-partner">
                  <?= e($section['incoming'] ? $b['sender_name'] : $b['receiver_name']) ?>
                </p>

                <div class="barter-actions">
                  <a class="barter-btn barter-btn-outline" href="layout.php?page=barter-detail&amp;id=<?= (int)$b['id'] ?>"><?php _e('barter.view_detail'); ?></a>

                  <?php if ($section['incoming'] && $b['status'] === 'pending'): ?>
                    <?php foreach (['accept' => 'barter.accept', 'reject' => 'barter.reject'] as $value => $captionKey): ?>
                      <form method="post" action="layout.php?page=barter">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="request_id" value="<?= (int)$b['id'] ?>">
                        <button class="barter-btn <?= $value === 'reject' ? 'barter-btn-light' : '' ?>" name="barter_action" value="<?= e($value) ?>" type="submit"><?php _e($captionKey); ?></button>
                      </form>
                    <?php endforeach; ?>
                  <?php endif; ?>

                  <?php if ($b['status'] === 'accepted' && !(int)$b[$section['incoming'] ? 'receiver_confirmed' : 'sender_confirmed']): ?>
                    <form action="layout.php?page=barter" method="post">
                      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                      <input type="hidden" name="request_id" value="<?= (int)$b['id'] ?>">
                      <button class="barter-btn" name="barter_action" value="confirm" type="submit"><?php _e('barter.confirm'); ?></button>
                    </form>
                  <?php endif; ?>
                </div>

                <?php if ($b['status'] === 'accepted'): ?>
                  <p class="barter-confirm-note"><?php
                    $sStatus = (int)$b['sender_confirmed'] ? __('barter.confirmed') : __('barter.waiting');
                    $rStatus = (int)$b['receiver_confirmed'] ? __('barter.confirmed') : __('barter.waiting');
                    _e('barter.confirm_line', ['sender' => $sStatus, 'receiver' => $rStatus]);
                  ?></p>
                <?php endif; ?>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
  <script src="./assets/js/barter-preview.js" defer></script>
</section>
