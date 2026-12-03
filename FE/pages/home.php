<?php require_once __DIR__ . '/../../BE/home-data.php'; ?>
<link rel="stylesheet" href="./assets/css/home.css">

<section class="home-section"
         data-csrf="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>"
         data-user-id="<?php echo (int)($_SESSION['user_id'] ?? 0); ?>">

  <!-- ===== HERO ===== -->
  <div class="home-hero">
    <div class="home-hero-main">
      <p class="home-eyebrow">REUSE · CHỢ ĐỒ CŨ THÔNG MINH</p>
      <h1>Món đồ cũ, giá trị mới</h1>
      <p class="home-hero-text">Tìm kiếm, mua bán hoặc trao đổi sản phẩm đã qua sử dụng.</p>

      <div class="home-hero-actions">
        <a href="layout.php?page=create-product" class="home-sell">+ Đăng bán sản phẩm</a>
      </div>

      <?php if ($productCategories): ?>
        <div class="home-chips" aria-label="Danh mục nhanh">
          <?php foreach (array_slice($productCategories, 0, 6) as $chip): ?>
            <a class="home-chip" href="<?php echo e(page_url('home', ['category' => (int)$chip['id']])); ?>"><?php echo e($chip['name']); ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <aside class="hero-card" aria-label="Tổng quan cộng đồng">
      <div class="hero-card-top">
        <span class="hero-card-title">Cộng đồng ReUse</span>
        <span class="hero-card-badges">
          <span class="badge badge-sell">Bán</span>
          <span class="badge badge-swap">Trao đổi</span>
        </span>
      </div>
      <div class="hero-stat-grid">
        <div class="hero-stat">
          <strong id="homeStatTotal"><?php echo (int)$totalProducts; ?></strong>
          <span>món đồ phù hợp</span>
        </div>
        <div class="hero-stat is-swap">
          <strong><?php echo count($productCategories); ?></strong>
          <span>danh mục</span>
        </div>
      </div>
    </aside>
  </div>

  <!-- ===== TIÊU ĐỀ MỤC ===== -->
  <div class="home-header">
    <div>
      <h2>Khám phá sản phẩm</h2>
            <p class="home-muted" id="homeCount"><?php echo $totalProducts; ?> món đồ phù hợp</p>
    </div>
  </div>

  <!-- ===== BỘ LỌC ===== -->
  <form method="get" action="layout.php" class="home-filters" aria-label="Lọc sản phẩm">
    <input type="hidden" name="page" value="home">

    <div class="home-filter-wide">
      <label for="filter_q">Tìm kiếm</label>
      <div class="home-control">
        <svg class="home-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input id="filter_q" type="search" name="q" maxlength="120" value="<?php echo e($searchKeyword); ?>" placeholder="Tên, mô tả sản phẩm...">
      </div>
    </div>

    <div>
      <label for="filter_category">Danh mục</label>
      <div class="home-control">
        <svg class="home-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.2"/></svg>
        <select id="filter_category" name="category">
          <option value="0">Tất cả</option>
          <?php foreach ($productCategories as $category): ?>
            <option value="<?php echo (int)$category['id']; ?>" <?php echo $selectedCategory === (int)$category['id'] ? 'selected' : ''; ?>><?php echo e($category['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div>
      <label for="filter_type">Hình thức</label>
      <div class="home-control">
        <svg class="home-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
        <select id="filter_type" name="type">
          <option value="all" <?php echo $selectedType === 'all' ? 'selected' : ''; ?>>Tất cả</option>
          <option value="sell" <?php echo $selectedType === 'sell' ? 'selected' : ''; ?>>Có thể mua</option>
          <option value="barter" <?php echo $selectedType === 'barter' ? 'selected' : ''; ?>>Có thể trao đổi</option>
        </select>
      </div>
    </div>

    <div>
      <label for="filter_min_price">Giá từ (đ)</label>
      <div class="home-control">
        <svg class="home-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/></svg>
        <input id="filter_min_price" type="number" name="min_price" min="0" max="999999999" step="1000" value="<?php echo e($minPriceRaw); ?>" placeholder="0">
      </div>
    </div>

    <div>
      <label for="filter_max_price">Giá đến (đ)</label>
      <div class="home-control">
        <svg class="home-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/></svg>
        <input id="filter_max_price" type="number" name="max_price" min="0" max="999999999" step="1000" value="<?php echo e($maxPriceRaw); ?>" placeholder="Không giới hạn">
      </div>
    </div>

    <div>
      <label for="filter_sort">Sắp xếp</label>
      <div class="home-control">
        <svg class="home-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="14" y2="12"/><line x1="4" y1="18" x2="9" y2="18"/></svg>
        <select id="filter_sort" name="sort">
          <option value="newest" <?php echo $selectedSort === 'newest' ? 'selected' : ''; ?>>Mới đăng</option>
          <option value="price_asc" <?php echo $selectedSort === 'price_asc' ? 'selected' : ''; ?>>Giá tăng dần</option>
          <option value="price_desc" <?php echo $selectedSort === 'price_desc' ? 'selected' : ''; ?>>Giá giảm dần</option>
        </select>
      </div>
    </div>

    <button type="submit" class="visually-hidden">Lọc</button>
    <a href="layout.php?page=home" class="home-reset">Xóa lọc</a>
  </form>

  <div id="homeResults">
  <?php if ($statusMessage !== ''): ?>
    <p class="home-notice <?php echo $isError ? 'home-error' : ''; ?>"><?php echo e($statusMessage); ?></p>
  <?php endif; ?>
  <!-- ===== DANH SÁCH SẢN PHẨM ===== -->
  <?php if ($productList): ?>
  <div class="product-grid">
    <?php foreach ($productList as $product): ?>
      <?php
        $image   = $product['image_url'] ?: './assets/image/ban-phim-co.png';
        $isOwner = (int)($_SESSION['user_id'] ?? 0) === (int)$product['user_id'];
        $buyable = in_array($product['transaction_type'], ['sell', 'both'], true);
        $canSwap = in_array($product['transaction_type'], ['barter', 'both'], true);
        $detailUrl = 'layout.php?page=product-detail&amp;id=' . (int)$product['id'];
      ?>
      <article class="product-card">
        <a class="product-image-link" href="<?php echo $detailUrl; ?>">
          <img src="<?php echo e($image); ?>" alt="<?php echo e($product['title']); ?>" class="product-image" loading="lazy">
          <div class="product-badges">
            <div class="product-badges-type">
              <?php if ($buyable): ?><span class="badge badge-sell">Bán</span><?php endif; ?>
              <?php if ($canSwap): ?><span class="badge badge-swap">Trao đổi</span><?php endif; ?>
            </div>
            <span class="badge badge-condition"><?php echo (int)$product['condition_percent']; ?>% mới</span>
          </div>
        </a>

        <div class="product-body">
          <p class="product-category"><?php echo e($product['category_name']); ?></p>
          <h3 class="product-title"><a href="<?php echo $detailUrl; ?>"><?php echo e($product['title']); ?></a></h3>
          <p class="product-price"><?php echo number_format((float)$product['price'], 0, ',', '.'); ?> đ</p>
          <p class="product-desc"><?php echo e(mb_strimwidth($product['description'], 0, 110, '…', 'UTF-8')); ?></p>

          <div class="product-actions">
            <a href="<?php echo $detailUrl; ?>" class="product-secondary">Chi tiết</a>
            <?php if ($isOwner): ?>
              <span class="product-owned">Tin của bạn</span>
            <?php else: ?>
              <?php if ($buyable): ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                <form method="post" action="layout.php?page=cart">
                  <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                  <input type="hidden" name="cart_action" value="add">
                  <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                  <button class="product-primary" type="submit">🛒 Chọn mua</button>
                </form>
                <?php else: ?><a class="product-primary" href="layout.php?page=login">Đăng nhập để mua</a><?php endif; ?>
              <?php endif; ?>
              <?php if ($canSwap): ?><a class="product-primary is-swap" href="layout.php?page=barter&amp;requested=<?php echo (int)$product['id']; ?>">🔁 Trao đổi</a><?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <?php if ($totalPages > 1): ?>
  <nav class="home-pagination" aria-label="Chuyển trang">
    <?php if ($searchPage > 1): ?><a href="<?php echo e(page_url('home', $homeFilterParams + ['p' => $searchPage - 1])); ?>">← Trước</a><?php endif; ?>
    <span>Trang <?php echo $searchPage; ?> / <?php echo $totalPages; ?></span>
    <?php if ($searchPage < $totalPages): ?><a href="<?php echo e(page_url('home', $homeFilterParams + ['p' => $searchPage + 1])); ?>">Sau →</a><?php endif; ?>
  </nav>
  <?php endif; ?>
  <?php endif; ?>
  </div><!-- /homeResults -->
<script src="./assets/js/home.js"></script>
</section>