const PRODUCTS = [
  { id: 'FN-TPL-01', title: 'CyberHUD Portfolio Pro (PHP 8)', price: 149000, version: 'v2.4.0' },
  { id: 'FN-MOD-01', title: 'PHP Secure Auth & Role Guard Module', price: 99000, version: 'v1.8.2' },
  { id: 'FN-HUD-01', title: 'Neon Arena Game UI & Inventory Kit', price: 129000, version: 'v1.3.0' },
  { id: 'FN-MOD-02', title: 'QRIS & Webhook Payment Bridge (PHP)', price: 179000, version: 'v2.1.0' },
  { id: 'FN-UI-01', title: 'Fernova SaaS & Admin Dashboard UI Kit', price: 119000, version: 'v3.0.1' },
  { id: 'FN-TPL-02', title: 'Esports Tournament & Clan Portal', price: 159000, version: 'v1.5.0' }
];

const VOUCHERS = {
  FERNOVA10: { type: 'percent', value: 10, label: '10% OFF' },
  CYBER25: { type: 'fixed', value: 25000, label: 'Rp 25.000 OFF' }
};

function parseCookies(req) {
  const raw = req.headers.cookie || '';
  const out = {};
  raw.split(';').forEach((part) => {
    const idx = part.indexOf('=');
    if (idx > 0) {
      out[part.slice(0, idx).trim()] = decodeURIComponent(part.slice(idx + 1).trim());
    }
  });
  return out;
}

function buildCartState(cartMap, voucherCode) {
  const items = [];
  let subtotal = 0;
  let count = 0;

  for (const [pid, qtyRaw] of Object.entries(cartMap || {})) {
    const prod = PRODUCTS.find((p) => p.id === pid);
    if (!prod) continue;
    const qty = Math.max(1, Number(qtyRaw) || 1);
    subtotal += prod.price * qty;
    count += qty;
    items.push({ id: prod.id, title: prod.title, price: prod.price, qty, line_total: prod.price * qty, version: prod.version });
  }

  let discount = 0;
  let voucherLabel = '';
  if (voucherCode && VOUCHERS[voucherCode] && subtotal > 0) {
    const v = VOUCHERS[voucherCode];
    voucherLabel = v.label;
    discount = v.type === 'percent' ? Math.round(subtotal * (v.value / 100)) : Math.min(subtotal, v.value);
  }

  return { items, count, subtotal, voucher: voucherCode || '', voucher_label: voucherLabel, discount, total: Math.max(0, subtotal - discount) };
}

export default function handler(req, res) {
  const cookies = parseCookies(req);
  let state = { cart: {}, voucher: '', orders: [] };
  try {
    if (cookies.fn_store) state = { ...state, ...JSON.parse(cookies.fn_store) };
  } catch {}

  const body = typeof req.body === 'string' ? JSON.parse(req.body || '{}') : (req.body || {});
  const action = String(body.action || req.query?.action || '');

  const saveAndSend = (payload, status = 200) => {
    const encoded = encodeURIComponent(JSON.stringify(state));
    res.setHeader('Set-Cookie', `fn_store=${encoded}; Path=/; Max-Age=86400; SameSite=Lax`);
    return res.status(status).json(payload);
  };

  if (action === 'get_state') {
    return saveAndSend({ ok: true, cart: buildCartState(state.cart, state.voucher), orders: [...state.orders].reverse() });
  }

  if (action === 'add_to_cart') {
    const pid = String(body.product_id || '').trim();
    if (!PRODUCTS.find((p) => p.id === pid)) return saveAndSend({ ok: false, error: 'Product not found.' }, 404);
    state.cart[pid] = (state.cart[pid] || 0) + 1;
    return saveAndSend({ ok: true, cart: buildCartState(state.cart, state.voucher) });
  }

  if (action === 'update_qty') {
    const pid = String(body.product_id || '').trim();
    const delta = Number(body.delta || 0);
    if (state.cart[pid]) {
      const next = state.cart[pid] + delta;
      if (next <= 0) delete state.cart[pid];
      else state.cart[pid] = next;
    }
    return saveAndSend({ ok: true, cart: buildCartState(state.cart, state.voucher) });
  }

  if (action === 'apply_voucher') {
    const code = String(body.code || '').trim().toUpperCase();
    if (!code) {
      state.voucher = '';
      return saveAndSend({ ok: true, message: 'Voucher cleared.', cart: buildCartState(state.cart, state.voucher) });
    }
    if (!VOUCHERS[code]) return saveAndSend({ ok: false, error: 'Invalid voucher code. Try FERNOVA10 or CYBER25.' }, 400);
    state.voucher = code;
    return saveAndSend({ ok: true, message: `Voucher ${code} applied!`, cart: buildCartState(state.cart, state.voucher) });
  }

  if (action === 'checkout') {
    const cart = buildCartState(state.cart, state.voucher);
    if (!cart.items.length) return saveAndSend({ ok: false, error: 'Your cart is empty.' }, 400);

    const buyerName = String(body.buyer_name || '').trim();
    const buyerEmail = String(body.buyer_email || '').trim();
    const paymentMethod = String(body.payment_method || 'QRIS Instant').trim();
    if (!buyerName || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(buyerEmail)) {
      return saveAndSend({ ok: false, error: 'Please enter a valid name and email.' }, 400);
    }

    const order = {
      order_id: 'FN-' + Math.random().toString(16).slice(2, 8).toUpperCase(),
      created_at: new Date().toISOString().slice(0, 19).replace('T', ' '),
      buyer_name: buyerName,
      buyer_email: buyerEmail,
      payment_method: paymentMethod,
      items: cart.items,
      subtotal: cart.subtotal,
      discount: cart.discount,
      total: cart.total,
      status: paymentMethod === 'QRIS Instant' ? 'PAID_UNLOCKED' : 'AWAITING_VERIFY'
    };

    state.orders.push(order);
    state.cart = {};
    state.voucher = '';
    return saveAndSend({ ok: true, order, cart: buildCartState(state.cart, state.voucher), orders: [...state.orders].reverse() });
  }

  if (action === 'approve_order') {
    const oid = String(body.order_id || '').trim();
    state.orders = state.orders.map((o) => (o.order_id === oid ? { ...o, status: 'PAID_UNLOCKED' } : o));
    return saveAndSend({ ok: true, orders: [...state.orders].reverse() });
  }

  return saveAndSend({ ok: false, error: 'Unknown action.' }, 400);
}
