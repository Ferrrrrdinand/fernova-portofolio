// ============================================================================
// FERNOVA DIGITAL STORE CLIENT LOGIC
// ============================================================================

const PRODUCTS = Array.isArray(window.FERNOVA_PRODUCTS) ? window.FERNOVA_PRODUCTS : [];
const formatRp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

// ----------------------------------------------------------------------------
// 0. FERNOVA ANIMATED PARTICLE BACKGROUND, SCROLL REVEAL & TOAST
// ----------------------------------------------------------------------------
function showToast(msg) {
  const toast = document.getElementById('storeToast');
  if (!toast) return;
  toast.textContent = msg;
  toast.classList.add('show');
  clearTimeout(toast._t);
  toast._t = setTimeout(() => toast.classList.remove('show'), 2400);
}

(function initFernovaCanvas() {
  const canvas = document.getElementById('fnBgCanvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  let w = 0, h = 0, dots = [];

  function resize() {
    w = canvas.width = window.innerWidth;
    h = canvas.height = window.innerHeight;
    const count = w <= 768 ? 22 : 42;
    dots = Array.from({ length: count }, (_, idx) => ({
      x: Math.random() * w,
      y: Math.random() * h,
      vx: (Math.random() - 0.5) * 0.38,
      vy: (Math.random() - 0.5) * 0.38,
      r: Math.random() * 1.8 + 1,
      color: idx % 3 === 0 ? '#FF8A3D' : '#3B82F6'
    }));
  }

  window.addEventListener('resize', resize);
  resize();

  function tick() {
    ctx.clearRect(0, 0, w, h);
    for (let i = 0; i < dots.length; i++) {
      const a = dots[i];
      a.x += a.vx;
      a.y += a.vy;
      if (a.x < 0 || a.x > w) a.vx *= -1;
      if (a.y < 0 || a.y > h) a.vy *= -1;

      ctx.fillStyle = a.color;
      ctx.globalAlpha = 0.45;
      ctx.beginPath();
      ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
      ctx.fill();

      for (let j = i + 1; j < dots.length; j++) {
        const b = dots[j];
        const d = Math.hypot(a.x - b.x, a.y - b.y);
        if (d < 140) {
          ctx.strokeStyle = '#3B82F6';
          ctx.globalAlpha = (1 - d / 140) * 0.16;
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.moveTo(a.x, a.y);
          ctx.lineTo(b.x, b.y);
          ctx.stroke();
        }
      }
    }
    requestAnimationFrame(tick);
  }
  tick();
})();

(function initScrollReveal() {
  const els = document.querySelectorAll('.product-card, .hiw-step, .fn-swatch-card');
  if (!('IntersectionObserver' in window)) return;
  els.forEach((el) => el.classList.add('fn-reveal'));
  const obs = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.02, rootMargin: '120px 0px' });
  els.forEach((el) => obs.observe(el));
  setTimeout(() => {
    els.forEach((el) => el.classList.add('in-view'));
  }, 600);
})();

// 3D subtle tilt on product cards (desktop pointer)
if (window.matchMedia('(pointer: fine)').matches) {
  document.querySelectorAll('.product-card').forEach((card) => {
    card.addEventListener('mousemove', (e) => {
      const r = card.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      card.style.transform = `perspective(800px) rotateX(${(-y * 5).toFixed(2)}deg) rotateY(${(x * 5).toFixed(2)}deg) translateY(-5px)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
    });
  });
}

// ----------------------------------------------------------------------------
// 1. FLASH SALE COUNTDOWN
// ----------------------------------------------------------------------------
(function initTimer() {
  const el = document.getElementById('flashTimer');
  if (!el) return;
  let secs = 2 * 3600 + 45 * 60 + 19;
  setInterval(() => {
    secs = secs > 0 ? secs - 1 : 3 * 3600;
    const h = String(Math.floor(secs / 3600)).padStart(2, '0');
    const m = String(Math.floor((secs % 3600) / 60)).padStart(2, '0');
    const s = String(secs % 60).padStart(2, '0');
    el.textContent = `${h}:${m}:${s}`;
  }, 1000);
})();

// ----------------------------------------------------------------------------
// 2. FILTERING, SEARCHING & SORTING
// ----------------------------------------------------------------------------
let activeCategory = 'all';
let flashOnly = false;
const searchInput = document.getElementById('storeSearch');
const sortSelect = document.getElementById('sortSelect');
const productGrid = document.getElementById('productGrid');

function applyCatalogFilters() {
  if (!productGrid) return;
  const query = (searchInput?.value || '').trim().toLowerCase();
  const cards = Array.from(productGrid.querySelectorAll('.product-card'));

  cards.forEach((card) => {
    const cat = card.getAttribute('data-category');
    const title = card.getAttribute('data-title') || '';
    const isFlash = card.getAttribute('data-flash') === '1';

    const matchCat = activeCategory === 'all' || cat === activeCategory;
    const matchQuery = !query || title.includes(query);
    const matchFlash = !flashOnly || isFlash;

    card.style.display = matchCat && matchQuery && matchFlash ? 'flex' : 'none';
  });

  const sortBy = sortSelect?.value || 'popular';
  cards.sort((a, b) => {
    if (sortBy === 'price_asc') return Number(a.dataset.price) - Number(b.dataset.price);
    if (sortBy === 'price_desc') return Number(b.dataset.price) - Number(a.dataset.price);
    if (sortBy === 'rating') return Number(b.dataset.rating) - Number(a.dataset.rating);
    return Number(b.dataset.sold) - Number(a.dataset.sold);
  });
  cards.forEach((c) => productGrid.appendChild(c));
}

document.querySelectorAll('.cat-tab').forEach((tab) => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.cat-tab').forEach((t) => t.classList.remove('active'));
    tab.classList.add('active');
    activeCategory = tab.getAttribute('data-category');
    flashOnly = false;
    applyCatalogFilters();
  });
});

document.getElementById('filterFlashBtn')?.addEventListener('click', () => {
  flashOnly = !flashOnly;
  applyCatalogFilters();
  document.getElementById('catalog')?.scrollIntoView({ behavior: 'smooth' });
});

searchInput?.addEventListener('input', applyCatalogFilters);
document.getElementById('searchClearBtn')?.addEventListener('click', applyCatalogFilters);
sortSelect?.addEventListener('change', applyCatalogFilters);

// ----------------------------------------------------------------------------
// 3. PRODUCT DETAIL MODAL
// ----------------------------------------------------------------------------
const productModal = document.getElementById('productModal');
let modalProductId = null;
let modalLicense = 'personal';

function updateModalPricing(prod) {
  if (!prod) return;
  const mult = modalLicense === 'commercial' ? 2 : 1;
  document.getElementById('pmPrice').textContent = formatRp(prod.price * mult);
  document.getElementById('pmOldPrice').textContent = formatRp(prod.original_price * mult);
}

function openProductModal(pid) {
  const prod = PRODUCTS.find((p) => p.id === pid);
  if (!prod) return;
  modalProductId = prod.id;
  modalLicense = 'personal';
  document.querySelectorAll('.lic-btn').forEach((b) => {
    b.classList.toggle('active', b.dataset.license === 'personal');
  });
  document.getElementById('pmId').textContent = `${prod.id} // ${prod.version}`;
  document.getElementById('pmTitle').textContent = prod.title;
  document.getElementById('pmDesc').textContent = prod.desc;
  updateModalPricing(prod);
  document.getElementById('pmFeatures').innerHTML = prod.features.map((f) => `<li>${f}</li>`).join('');
  const previewLink = document.getElementById('pmPreviewLink');
  if (previewLink && prod.preview_url) previewLink.href = prod.preview_url;
  productModal.classList.add('open');
  productModal.setAttribute('aria-hidden', 'false');
}

document.querySelectorAll('.lic-btn').forEach((btn) => {
  btn.addEventListener('click', () => {
    modalLicense = btn.dataset.license === 'commercial' ? 'commercial' : 'personal';
    document.querySelectorAll('.lic-btn').forEach((b) => b.classList.remove('active'));
    btn.classList.add('active');
    const prod = PRODUCTS.find((p) => p.id === modalProductId);
    updateModalPricing(prod);
  });
});

function closeProductModal() {
  if (document.activeElement instanceof HTMLElement && productModal.contains(document.activeElement)) {
    document.activeElement.blur();
  }
  productModal.classList.remove('open');
  productModal.setAttribute('aria-hidden', 'true');
}

document.querySelectorAll('.inspect-product-btn').forEach((btn) => {
  btn.addEventListener('click', () => openProductModal(btn.dataset.id));
});
document.getElementById('pmClose')?.addEventListener('click', closeProductModal);
document.getElementById('pmBackdrop')?.addEventListener('click', closeProductModal);

// ----------------------------------------------------------------------------
// 4. CART, VOUCHER, CHECKOUT & ORDERS (PHP API)
// ----------------------------------------------------------------------------
const cartDrawer = document.getElementById('cartDrawer');
const ordersModal = document.getElementById('ordersModal');

async function apiCall(payload) {
  const res = await fetch('api/store_api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });
  return res.json();
}

function renderCart(cart) {
  document.getElementById('cartCountBadge').textContent = cart.count || 0;
  document.getElementById('cartSubtotal').textContent = formatRp(cart.subtotal);
  document.getElementById('cartDiscount').textContent = '-' + formatRp(cart.discount);
  document.getElementById('cartTotal').textContent = formatRp(cart.total);

  const listEl = document.getElementById('cartItemsList');
  if (!cart.items || cart.items.length === 0) {
    listEl.innerHTML = '<p class="empty-msg">Your cart is empty.</p>';
    return;
  }

  listEl.innerHTML = cart.items.map((item) => `
    <div class="cart-item">
      <div>
        <div class="cart-item-title">${item.title}</div>
        <div style="font-family: var(--font-mono); font-size: 0.78rem; color: var(--fn-orange);">${formatRp(item.price)}</div>
      </div>
      <div class="cart-qty">
        <button type="button" data-qty-key="${item.key || item.id}" data-delta="-1">-</button>
        <span>${item.qty}</span>
        <button type="button" data-qty-key="${item.key || item.id}" data-delta="1">+</button>
      </div>
    </div>
  `).join('');

  listEl.querySelectorAll('[data-qty-key]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const data = await apiCall({ action: 'update_qty', product_key: btn.dataset.qtyKey, delta: Number(btn.dataset.delta) });
      if (data.ok) renderCart(data.cart);
    });
  });
}

function renderOrders(orders) {
  document.getElementById('ordersCountBadge').textContent = orders.length || 0;
  const listEl = document.getElementById('ordersList');
  if (!orders || orders.length === 0) {
    listEl.innerHTML = '<p class="empty-msg">No orders placed yet.</p>';
    return;
  }

  listEl.innerHTML = orders.map((o) => {
    const isPaid = o.status === 'PAID_UNLOCKED';
    return `
      <div class="order-card">
        <div class="order-top">
          <span><strong>${o.order_id}</strong> &bull; ${o.payment_method}</span>
          <span class="order-status ${isPaid ? 'paid' : ''}">${o.status}</span>
        </div>
        <div style="font-size: 0.85rem; color: var(--fn-muted); margin-bottom: 0.5rem;">
          ${o.buyer_name} (${o.buyer_email}) &bull; Total: <strong style="color:#fff;">${formatRp(o.total)}</strong>
        </div>
        ${o.items.map((item) => `
          <div class="order-item-row">
            <span>${item.title} (x${item.qty})</span>
            ${isPaid
              ? `<a href="download.php?order_id=${encodeURIComponent(o.order_id)}&product_id=${encodeURIComponent(item.id)}" class="fn-btn primary" style="padding:0.28rem 0.65rem; font-size:0.74rem;">DOWNLOAD</a>`
              : `<span style="font-family:var(--font-mono); font-size:0.74rem; color:var(--fn-muted);">LOCKED</span>`
            }
          </div>
        `).join('')}
        ${!isPaid ? `<div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-top:0.65rem;">
          <a href="https://wa.me/6281234567890?text=${encodeURIComponent(`Halo Fernova, saya mau konfirmasi pembayaran Order ${o.order_id} sebesar ${formatRp(o.total)}`)}" target="_blank" rel="noopener noreferrer" class="fn-btn primary" style="padding:0.35rem 0.75rem; font-size:0.75rem;">[ CONFIRM_VIA_WHATSAPP ]</a>
          <button type="button" class="fn-btn secondary approve-order-btn" data-order-id="${o.order_id}" style="padding:0.35rem 0.75rem; font-size:0.75rem;">[ ADMIN_VERIFY_PAYMENT ]</button>
        </div>` : ''}
      </div>
    `;
  }).join('');

  listEl.querySelectorAll('.approve-order-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const data = await apiCall({ action: 'approve_order', order_id: btn.dataset.orderId });
      if (data.ok) renderOrders(data.orders);
    });
  });
}

async function addToCart(pid, license = 'personal') {
  const data = await apiCall({ action: 'add_to_cart', product_id: pid, license });
  if (data.ok) {
    renderCart(data.cart);
    showToast(`Added to cart (${license})`);
    cartDrawer.classList.add('open');
    cartDrawer.setAttribute('aria-hidden', 'false');
  }
}

document.querySelectorAll('.add-cart-btn').forEach((btn) => {
  btn.addEventListener('click', () => addToCart(btn.dataset.id, 'personal'));
});

document.getElementById('pmAddCartBtn')?.addEventListener('click', () => {
  if (modalProductId) {
    const lic = modalLicense;
    closeProductModal();
    addToCart(modalProductId, lic);
  }
});

document.querySelectorAll('[data-copy-voucher]').forEach((btn) => {
  btn.addEventListener('click', () => {
    const code = btn.dataset.copyVoucher;
    document.getElementById('voucherInput').value = code;
    showToast(`Voucher ${code} ready in cart!`);
    cartDrawer.classList.add('open');
    cartDrawer.setAttribute('aria-hidden', 'false');
  });
});

document.getElementById('openCartBtn')?.addEventListener('click', () => {
  cartDrawer.classList.add('open');
  cartDrawer.setAttribute('aria-hidden', 'false');
});
const closeCart = () => {
  if (document.activeElement instanceof HTMLElement && cartDrawer.contains(document.activeElement)) {
    document.activeElement.blur();
  }
  cartDrawer.classList.remove('open');
  cartDrawer.setAttribute('aria-hidden', 'true');
};
document.getElementById('closeCartBtn')?.addEventListener('click', closeCart);
document.getElementById('cartBackdrop')?.addEventListener('click', closeCart);

document.getElementById('applyVoucherBtn')?.addEventListener('click', async () => {
  const code = document.getElementById('voucherInput').value.trim();
  const data = await apiCall({ action: 'apply_voucher', code });
  const statusEl = document.getElementById('voucherStatus');
  if (data.ok) {
    statusEl.textContent = data.message;
    renderCart(data.cart);
  } else {
    statusEl.textContent = data.error;
  }
});

document.getElementById('checkoutForm')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const data = await apiCall({
    action: 'checkout',
    buyer_name: document.getElementById('buyerName').value.trim(),
    buyer_email: document.getElementById('buyerEmail').value.trim(),
    payment_method: document.getElementById('paymentMethod').value
  });

  if (!data.ok) {
    document.getElementById('voucherStatus').textContent = data.error;
    return;
  }

  renderCart(data.cart);
  renderOrders(data.orders);
  e.target.reset();
  closeCart();
  ordersModal.classList.add('open');
  ordersModal.setAttribute('aria-hidden', 'false');
});

document.getElementById('openOrdersBtn')?.addEventListener('click', () => {
  ordersModal.classList.add('open');
  ordersModal.setAttribute('aria-hidden', 'false');
});
const closeOrders = () => {
  if (document.activeElement instanceof HTMLElement && ordersModal.contains(document.activeElement)) {
    document.activeElement.blur();
  }
  ordersModal.classList.remove('open');
  ordersModal.setAttribute('aria-hidden', 'true');
};
document.getElementById('closeOrdersBtn')?.addEventListener('click', closeOrders);
document.getElementById('ordersBackdrop')?.addEventListener('click', closeOrders);

// Initial state load
apiCall({ action: 'get_state' }).then((data) => {
  if (data.ok) {
    renderCart(data.cart);
    renderOrders(data.orders);
  }
});
