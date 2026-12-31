<?php
session_start();
require_once __DIR__ . '/data/store.php';

$brandColors = [
    ['name' => 'Midnight Blue', 'hex' => '#0B1F44', 'traits' => 'Professional, Trust, Stability'],
    ['name' => 'Nova Blue', 'hex' => '#3B82F6', 'traits' => 'Innovation, Technology, Creativity'],
    ['name' => 'Soft Orange', 'hex' => '#FF8A3D', 'traits' => 'Energy, Spirit, New Opportunities'],
    ['name' => 'Light Gray', 'hex' => '#E5E7EB', 'traits' => 'Balance, Modern, Flexibility'],
    ['name' => 'Charcoal', 'hex' => '#1F2937', 'traits' => 'Strength, Elegance, Seriousness'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FERNOVA STORE // TEMPLATES &amp; MODULES MARKETPLACE</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230B1F44'/%3E%3Cpath d='M9 24C10 15 16 9 24 7C21 12 18 14 13 15C16 16 19 16 21 15C18 19 14 21 9 24Z' fill='%233B82F6'/%3E%3Ccircle cx='19' cy='21' r='2.5' fill='%23FF8A3D'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="brand.css" />
</head>
<body>
  <canvas id="fnBgCanvas" class="fn-bg-canvas" aria-hidden="true"></canvas>
  <div id="storeToast" class="store-toast" role="status" aria-live="polite"></div>
  <!-- SHOPEE-STYLE FERNOVA STORE HEADER -->
  <header class="fn-topbar store-topbar">
    <div class="fn-brand-mini">
      <svg width="28" height="28" viewBox="0 0 200 200" fill="none" aria-hidden="true">
        <path d="M36 142 C42 96, 86 52, 168 30 C150 68, 120 92, 74 102 C62 105, 50 118, 36 142 Z" fill="#3B82F6" />
        <path d="M32 168 C42 132, 68 112, 134 100 C118 128, 92 142, 56 150 C46 152, 38 158, 32 168 Z" fill="#FF8A3D" />
        <path d="M126 132 L132 148 L148 154 L132 160 L126 176 L120 160 L104 154 L120 148 Z" fill="#3B82F6" />
      </svg>
      <span>FERNOVA</span>
      <span class="fn-est">STORE</span>
    </div>

    <div class="store-search-wrap">
      <input type="search" id="storeSearch" placeholder="Search templates, PHP modules, game HUDs..." aria-label="Search products" />
      <button type="button" id="searchClearBtn" title="Clear search">SEARCH</button>
    </div>

    <div class="store-header-actions">
      <button type="button" class="store-icon-btn" id="openOrdersBtn">
        <span>ORDERS</span>
        <span class="badge-pill" id="ordersCountBadge">0</span>
      </button>
      <button type="button" class="store-icon-btn primary-cart" id="openCartBtn">
        <span>CART</span>
        <span class="badge-pill" id="cartCountBadge">0</span>
      </button>
      <a href="../index.php" class="fn-back-link">[ &lt;- PORTFOLIO ]</a>
    </div>
  </header>

  <main class="fn-container">
    <!-- PROMO & BRAND HERO BANNER -->
    <section class="fn-section">
      <div class="fn-hero store-hero">
        <div>
          <p class="fn-kicker">FERNOVA DIGITAL MARKETPLACE &bull; IDEAS &bull; CRAFT &bull; EVOLVE</p>
          <h1>TEMPLATES &amp; MODULES</h1>
          <p class="fn-quote">
            "More Than Just a Store — Instant Digital Delivery, Verified Source Code &amp; Lifetime Updates."
          </p>
          <div class="voucher-strip">
            <span>VOUCHERS:</span>
            <button type="button" class="voucher-chip" data-copy-voucher="FERNOVA10">FERNOVA10 (10% OFF)</button>
            <button type="button" class="voucher-chip" data-copy-voucher="CYBER25">CYBER25 (Rp 25.000 OFF)</button>
          </div>
        </div>

        <div class="flash-sale-box">
          <div class="flash-head">
            <span class="flash-title">FLASH SALE</span>
            <span class="flash-timer" id="flashTimer">02:45:19</span>
          </div>
          <p class="flash-sub">Modules from <strong>Rp 25.000</strong> &bull; Web Templates from <strong>Rp 99.000</strong>. Instant download after checkout!</p>
          <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
            <button type="button" class="fn-btn primary" id="filterFlashBtn">[ VIEW_FLASH_DEALS ]</button>
            <a href="https://wa.me/6281234567890?text=Halo%20Fernova%2C%20saya%20mau%20tanya%20tentang%20template%20dan%20modul." target="_blank" rel="noopener noreferrer" class="fn-btn secondary">[ ASK_VIA_WHATSAPP ]</a>
          </div>
        </div>
      </div>

      <!-- 3-STEP INSTANT DELIVERY BAR -->
      <div class="how-it-works">
        <div class="hiw-step">
          <span class="hiw-num">01</span>
          <div><strong>Test Live Demo</strong><span>Preview every template &amp; module before buying.</span></div>
        </div>
        <div class="hiw-step">
          <span class="hiw-num">02</span>
          <div><strong>Pick License &amp; Pay</strong><span>Choose Personal or Commercial license via QRIS.</span></div>
        </div>
        <div class="hiw-step">
          <span class="hiw-num">03</span>
          <div><strong>Instant Download</strong><span>Get your package &amp; license key immediately.</span></div>
        </div>
      </div>
    </section>

    <!-- CATEGORY TABS & SORT BAR -->
    <section class="fn-section" id="catalog">
      <div class="store-toolbar">
        <div class="category-tabs" role="tablist" aria-label="Product Categories">
          <?php foreach ($storeCategories as $key => $label): ?>
            <button type="button" class="cat-tab <?= $key === 'all' ? 'active' : '' ?>" data-category="<?= htmlspecialchars($key) ?>">
              <?= htmlspecialchars($label) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="sort-wrap">
          <label for="sortSelect">SORT:</label>
          <select id="sortSelect">
            <option value="popular">Best Selling</option>
            <option value="price_asc">Price: Low to High</option>
            <option value="price_desc">Price: High to Low</option>
            <option value="rating">Highest Rating</option>
          </select>
        </div>
      </div>

      <!-- SHOPEE-STYLE PRODUCT GRID -->
      <div class="product-grid" id="productGrid">
        <?php foreach ($storeProducts as $prod): ?>
          <?php $discountPct = (int)round((1 - ($prod['price'] / $prod['original_price'])) * 100); ?>
          <article
            class="product-card"
            data-id="<?= htmlspecialchars($prod['id']) ?>"
            data-category="<?= htmlspecialchars($prod['category']) ?>"
            data-title="<?= htmlspecialchars(strtolower($prod['title'] . ' ' . implode(' ', $prod['tags']))) ?>"
            data-price="<?= (int)$prod['price'] ?>"
            data-rating="<?= (float)$prod['rating'] ?>"
            data-sold="<?= (int)$prod['sold'] ?>"
            data-flash="<?= $prod['flash_sale'] ? '1' : '0' ?>"
          >
            <div class="product-thumb">
              <span class="discount-badge">-<?= $discountPct ?>%</span>
              <span class="top-badge"><?= htmlspecialchars($prod['badge']) ?></span>

              <div class="thumb-anim thumb-<?= htmlspecialchars(strtolower($prod['id'])) ?>" aria-hidden="true">
                <?php if ($prod['id'] === 'FN-TPL-02'): ?>
                  <div class="mini-invite">
                    <div class="mi-title"></div>
                    <div class="mi-cd"><span></span><span></span><span></span></div>
                    <div class="mi-btn"></div>
                  </div>
                <?php elseif ($prod['id'] === 'FN-TPL-01'): ?>
                  <div class="mini-shop">
                    <div class="ms-cards"><span></span><span></span><span></span></div>
                    <div class="ms-wa">WA ORDER</div>
                  </div>
                <?php elseif ($prod['id'] === 'FN-TPL-03'): ?>
                  <div class="mini-agency">
                    <div class="ma-hero"></div>
                    <div class="ma-cols"><span></span><span></span><span></span></div>
                  </div>
                <?php elseif ($prod['id'] === 'FN-MOD-01'): ?>
                  <div class="mini-dock-scene">
                    <div class="md-win"></div>
                    <div class="md-dock"><i></i><i></i><i></i><i></i></div>
                  </div>
                <?php elseif ($prod['id'] === 'FN-MOD-02'): ?>
                  <div class="mini-sidebar-scene">
                    <div class="msb-rail"><span></span><span></span><span></span></div>
                    <div class="msb-main"><div></div><div></div></div>
                  </div>
                <?php elseif ($prod['id'] === 'FN-MOD-03'): ?>
                  <div class="mini-mega-scene">
                    <div class="mm-bar"><span></span><span></span></div>
                    <div class="mm-drop"><i></i><i></i><i></i></div>
                  </div>
                <?php elseif ($prod['id'] === 'FN-MOD-04'): ?>
                  <div class="mini-cmd-scene">
                    <div class="mc-box">
                      <div class="mc-input">Ctrl+K</div>
                      <div class="mc-row"></div>
                      <div class="mc-row active"></div>
                    </div>
                  </div>
                <?php else: ?>
                  <div class="mini-bundle-scene">
                    <div class="mb-card c1"></div>
                    <div class="mb-card c2"></div>
                    <div class="mb-card c3">7-IN-1</div>
                  </div>
                <?php endif; ?>
              </div>

              <div class="thumb-meta-bar">
                <span><?= htmlspecialchars($prod['id']) ?></span>
                <span><?= htmlspecialchars($prod['version']) ?></span>
              </div>
            </div>

            <div class="product-body">
              <h3 class="product-title"><?= htmlspecialchars($prod['title']) ?></h3>
              <div class="product-tags">
                <?php foreach ($prod['tags'] as $tag): ?>
                  <span><?= htmlspecialchars($tag) ?></span>
                <?php endforeach; ?>
              </div>

              <div class="product-pricing">
                <span class="price-now"><?= formatRupiah($prod['price']) ?></span>
                <span class="price-old"><?= formatRupiah($prod['original_price']) ?></span>
              </div>

              <div class="product-meta">
                <span class="rating-star">&#9733; <?= number_format($prod['rating'], 1) ?></span>
                <span class="sold-count"><?= (int)$prod['sold'] ?>+ sold</span>
              </div>

              <div class="product-actions">
                <a href="<?= htmlspecialchars($prod['preview_url']) ?>" target="_blank" rel="noopener noreferrer" class="fn-btn secondary">LIVE DEMO</a>
                <button type="button" class="fn-btn primary add-cart-btn" data-id="<?= htmlspecialchars($prod['id']) ?>">+ CART</button>
              </div>
              <button type="button" class="fn-btn secondary inspect-product-btn" data-id="<?= htmlspecialchars($prod['id']) ?>" style="margin-top:0.5rem; width:100%; justify-content:center; padding:0.4rem;">SPECS &amp; FEATURES</button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- BUYER FAQ & LICENSE GUIDE -->
    <section class="fn-section" id="faq">
      <div class="fn-section-head">
        <span class="fn-section-code">FERNOVA // BUYER_GUIDE</span>
        <h2>LICENSING &amp; FAQ</h2>
      </div>
      <div class="fn-grid-2">
        <div class="fn-panel">
          <h3 style="font-family:var(--font-display); font-size:1rem; margin-bottom:0.4rem;">Personal vs Commercial License</h3>
          <p style="color:var(--fn-muted); font-size:0.92rem;">
            <strong>Personal (1x):</strong> Use for 1 personal or learning project.<br />
            <strong>Commercial (2x):</strong> Use for client projects and commercial websites (source code resale is not permitted).
          </p>
        </div>
        <div class="fn-panel">
          <h3 style="font-family:var(--font-display); font-size:1rem; margin-bottom:0.4rem;">Hosting &amp; Setup Support</h3>
          <p style="color:var(--fn-muted); font-size:0.92rem;">
            All templates and modules are lightweight and ready for standard cPanel shared hosting or Vercel/Node environments. Need setup help? Reach out via WhatsApp anytime.
          </p>
        </div>
      </div>
    </section>

    <!-- BRAND IDENTITY FOOTER SUMMARY (KEPT ISOLATED IN /fernova) -->
    <section class="fn-section" id="brand">
      <div class="fn-section-head">
        <span class="fn-section-code">FERNOVA // BRAND_SYSTEM (EST. 2025)</span>
        <h2>OFFICIAL BRAND PALETTE</h2>
      </div>
      <div class="fn-palette-grid">
        <?php foreach ($brandColors as $color): ?>
          <div class="fn-swatch-card">
            <div class="fn-swatch-color" style="background: <?= htmlspecialchars($color['hex']) ?>;"></div>
            <strong><?= htmlspecialchars($color['name']) ?></strong>
            <div class="fn-swatch-hex"><?= htmlspecialchars($color['hex']) ?></div>
            <p class="fn-swatch-traits"><?= htmlspecialchars($color['traits']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <!-- PRODUCT DETAIL MODAL -->
  <div class="store-modal" id="productModal" aria-hidden="true" role="dialog" aria-labelledby="pmTitle">
    <div class="modal-backdrop" id="pmBackdrop"></div>
    <div class="fn-panel modal-box">
      <div class="modal-head">
        <span class="fn-section-code" id="pmId">FN-TPL-01</span>
        <button type="button" class="modal-close-btn" id="pmClose">[ X ]</button>
      </div>
      <h2 id="pmTitle">Product Title</h2>
      <p id="pmDesc" style="color: var(--fn-muted); margin: 0.65rem 0 1rem;"></p>
      <ul class="pm-features" id="pmFeatures"></ul>
      <div class="license-picker" role="radiogroup" aria-label="License Tier">
        <button type="button" class="lic-btn active" data-license="personal">Personal (1x Price)</button>
        <button type="button" class="lic-btn" data-license="commercial">Commercial / Client (2x Price)</button>
      </div>
      <div class="pm-footer">
        <div>
          <span class="price-now" id="pmPrice">Rp 0</span>
          <span class="price-old" id="pmOldPrice">Rp 0</span>
        </div>
        <div style="display:flex; gap:0.5rem;">
          <a href="#" target="_blank" rel="noopener noreferrer" class="fn-btn secondary" id="pmPreviewLink">[ LIVE_DEMO ]</a>
          <button type="button" class="fn-btn primary" id="pmAddCartBtn">[ ADD_TO_CART ]</button>
        </div>
      </div>
    </div>
  </div>

  <!-- SLIDE-OVER CART & CHECKOUT DRAWER -->
  <aside class="cart-drawer" id="cartDrawer" aria-hidden="true" aria-label="Shopping Cart">
    <div class="drawer-backdrop" id="cartBackdrop"></div>
    <div class="drawer-panel">
      <div class="drawer-head">
        <h3>SHOPPING CART</h3>
        <button type="button" class="modal-close-btn" id="closeCartBtn">[ X ]</button>
      </div>

      <div class="drawer-body" id="cartItemsList">
        <p class="empty-msg">Your cart is empty.</p>
      </div>

      <div class="drawer-footer">
        <div class="voucher-row">
          <input type="text" id="voucherInput" placeholder="Voucher code (FERNOVA10 / CYBER25)" />
          <button type="button" class="fn-btn secondary" id="applyVoucherBtn">APPLY</button>
        </div>
        <div class="voucher-status" id="voucherStatus"></div>

        <div class="cart-summary">
          <div><span>Subtotal</span><span id="cartSubtotal">Rp 0</span></div>
          <div><span>Discount</span><span id="cartDiscount" style="color: var(--fn-orange);">-Rp 0</span></div>
          <div class="summary-total"><span>Total</span><span id="cartTotal">Rp 0</span></div>
        </div>

        <form id="checkoutForm" class="checkout-form">
          <input type="text" id="buyerName" placeholder="Your Full Name" required />
          <input type="email" id="buyerEmail" placeholder="Email for Digital Delivery" required />
          <select id="paymentMethod">
            <option value="QRIS Instant">QRIS Instant (Auto-Unlock)</option>
            <option value="Bank Transfer">Bank Transfer (Manual Verify)</option>
            <option value="E-Wallet">E-Wallet (Dana / OVO / GoPay)</option>
          </select>
          <button type="submit" class="fn-btn primary" style="width: 100%; justify-content: center;">
            [ CHECKOUT_NOW ]
          </button>
        </form>
      </div>
    </div>
  </aside>

  <!-- ORDERS & INSTANT DOWNLOADS MODAL -->
  <div class="store-modal" id="ordersModal" aria-hidden="true" role="dialog" aria-labelledby="ordersTitle">
    <div class="modal-backdrop" id="ordersBackdrop"></div>
    <div class="fn-panel modal-box orders-box">
      <div class="modal-head">
        <h3 id="ordersTitle">MY ORDERS &amp; DIGITAL DOWNLOADS</h3>
        <button type="button" class="modal-close-btn" id="closeOrdersBtn">[ X ]</button>
      </div>
      <div class="orders-list" id="ordersList">
        <p class="empty-msg">No orders placed yet.</p>
      </div>
    </div>
  </div>

  <footer class="fn-footer">
    <span>FERNOVA DIGITAL STORE // PHP <?= phpversion() ?></span>
    <span>IDEAS &bull; CRAFT &bull; EVOLVE &bull; hello@fernova.id</span>
  </footer>

  <script>
    window.FERNOVA_PRODUCTS = <?= json_encode($storeProducts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  </script>
  <script src="store.js"></script>
</body>
</html>
