/* ============================================================
   Battery Australia — app.js
   ============================================================ */

const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
const HEADERS = {
  'Content-Type': 'application/json',
  'X-CSRF-TOKEN': CSRF,
  'X-Requested-With': 'XMLHttpRequest',
  'Accept': 'application/json',
};

// ── Cart Count ─────────────────────────────────────────────
async function updateCartCount() {
  try {
    const r = await fetch('/cart/count');
    const d = await r.json();
    document.querySelectorAll('#cart-count, .cart-count').forEach(el => {
      el.textContent = d.count || 0;
      el.style.display = d.count > 0 ? 'flex' : 'none';
    });
  } catch(e) {}
}

// ── Add to Cart ────────────────────────────────────────────
async function addToCart(productId, btn) {
  const original = btn ? btn.textContent : '';
  if (btn) { btn.textContent = 'Adding...'; btn.disabled = true; }

  try {
    const r = await fetch('/cart/add', {
      method: 'POST',
      headers: HEADERS,
      body: JSON.stringify({ product_id: productId, quantity: 1 }),
    });
    const d = await r.json();

    if (d.success) {
      updateCartCount();
      openCartDrawer(d.cart);
      showToast('Added to cart!', 'success');
    }
  } catch(e) {
    showToast('Error adding to cart', 'error');
  } finally {
    if (btn) { btn.textContent = original; btn.disabled = false; }
  }
}

// ── Cart Drawer ────────────────────────────────────────────
function openCartDrawer(cart) {
  const drawer  = document.getElementById('cart-drawer');
  const overlay = document.getElementById('cart-drawer-overlay');
  if (!drawer) return;

  // Render items
  const itemsEl = document.getElementById('drawer-items');
  if (cart && cart.items && cart.items.length > 0) {
    itemsEl.innerHTML = cart.items.map(item => `
      <div style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid #eee">
        <img src="${item.product.image_url}" alt="${item.product.name}"
             style="width:56px;height:56px;object-fit:contain;border:1px solid #eee;border-radius:4px;background:#f8f8f8">
        <div style="flex:1;min-width:0">
          <div style="font-size:13px;font-weight:600;line-height:1.3;margin-bottom:4px">${item.product.name}</div>
          <div style="font-size:13px;color:#666">Qty: ${item.quantity} × $${item.unit_price}</div>
          <div style="font-size:14px;font-weight:700;color:#ab0000">$${item.subtotal}</div>
        </div>
        <button onclick="removeFromDrawer(${item.id})" style="color:#999;font-size:18px;padding:4px;background:none;border:none;cursor:pointer">✕</button>
      </div>
    `).join('');
  } else {
    itemsEl.innerHTML = '<p class="cart-empty-msg">Your cart is empty.</p>';
  }

  document.getElementById('drawer-count').textContent = cart?.item_count || 0;
  document.getElementById('drawer-total').textContent  = '$' + (cart?.total || '0.00');

  drawer.classList.add('open');
  overlay.classList.add('show');
  drawer.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}

function closeCartDrawer() {
  const drawer  = document.getElementById('cart-drawer');
  const overlay = document.getElementById('cart-drawer-overlay');
  if (!drawer) return;
  drawer.classList.remove('open');
  overlay.classList.remove('show');
  drawer.setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
}

async function removeFromDrawer(itemId) {
  try {
    const r = await fetch(`/cart/remove/${itemId}`, {
      method: 'DELETE',
      headers: HEADERS
    });
    const d = await r.json();
    if (d.success) {
      openCartDrawer(d.cart);
      updateCartCount();
    }
  } catch(e) {}
}

// ── Toast Notification ─────────────────────────────────────
function showToast(message, type = 'success') {
  const toast = document.createElement('div');
  toast.style.cssText = `
    position:fixed;bottom:80px;right:20px;z-index:9999;
    background:${type === 'success' ? '#16a34a' : '#ab0000'};
    color:#fff;padding:12px 20px;border-radius:8px;
    font-family:Barlow,sans-serif;font-size:14px;font-weight:600;
    box-shadow:0 4px 16px rgba(0,0,0,.2);
    animation:slideIn .3s ease;
  `;
  toast.textContent = message;
  document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 3000);
}

// ── Navigation ─────────────────────────────────────────────
const hamburger = document.getElementById('hamburger');
const navMenu   = document.getElementById('nav-menu');
const overlay   = document.getElementById('nav-overlay');

if (hamburger) {
  hamburger.addEventListener('click', () => {
    const open = navMenu.classList.toggle('open');
    hamburger.classList.toggle('open');
    hamburger.setAttribute('aria-expanded', open);
    if (overlay) overlay.style.display = open ? 'block' : 'none';
  });
}

if (overlay) {
  overlay.addEventListener('click', () => {
    navMenu?.classList.remove('open');
    hamburger?.classList.remove('open');
    overlay.style.display = 'none';
  });
}

// Mobile dropdown accordion
document.querySelectorAll('.has-dropdown > a').forEach(link => {
  link.addEventListener('click', e => {
    if (window.innerWidth <= 768) {
      e.preventDefault();
      const dropdown = link.nextElementSibling;
      if (dropdown) dropdown.classList.toggle('open');
    }
  });
});

// ── Cart drawer events ─────────────────────────────────────
document.getElementById('cart-drawer-close')?.addEventListener('click', closeCartDrawer);
document.getElementById('cart-drawer-overlay')?.addEventListener('click', closeCartDrawer);

// ── Flash auto-dismiss ─────────────────────────────────────
document.querySelectorAll('.flash').forEach(el => {
  setTimeout(() => el.style.opacity = '0', 3000);
  setTimeout(() => el.remove(), 3300);
});

// ── Cart page: qty update ──────────────────────────────────
document.querySelectorAll('.qty-input').forEach(input => {
  let timer;
  input.addEventListener('change', () => {
    clearTimeout(timer);
    timer = setTimeout(async () => {
      const itemId = input.dataset.itemId;
      const qty    = parseInt(input.value);
      const r = await fetch(`/cart/update/${itemId}`, {
        method: 'PATCH',
        headers: HEADERS,
        body: JSON.stringify({ quantity: qty }),
      });
      const d = await r.json();
      if (d.success) location.reload();
    }, 600);
  });
});

// ── Shipping estimate ──────────────────────────────────────
const shippingCalcBtn = document.getElementById('calc-shipping-btn');
if (shippingCalcBtn) {
  shippingCalcBtn.addEventListener('click', async () => {
    const postcode = document.getElementById('shipping-postcode')?.value;
    const method   = document.querySelector('input[name="shipping_method"]:checked')?.value || 'standard';
    const r = await fetch(`/cart/shipping-estimate?postcode=${postcode}&method=${method}`);
    const d = await r.json();
    const el = document.getElementById('shipping-result');
    if (el) el.textContent = d.free ? 'FREE' : `$${d.cost}`;
  });
}

// ── Coupon form ────────────────────────────────────────────
const couponForm = document.getElementById('coupon-form');
if (couponForm) {
  couponForm.addEventListener('submit', async e => {
    e.preventDefault();
    const code = couponForm.querySelector('input[name="coupon_code"]').value;
    const r = await fetch('/cart/coupon', {
      method: 'POST',
      headers: HEADERS,
      body: JSON.stringify({ coupon_code: code }),
    });
    const d = await r.json();
    showToast(d.message, d.success ? 'success' : 'error');
    if (d.success) setTimeout(() => location.reload(), 1000);
  });
}

// ── Product gallery tabs ───────────────────────────────────
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const target = btn.dataset.tab;
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-' + target)?.classList.add('active');
  });
});

// ── Sticky ATC bar (product page) ─────────────────────────
const mainAtc    = document.querySelector('.main-add-to-cart');
const stickyAtc  = document.querySelector('.sticky-atc');
if (mainAtc && stickyAtc) {
  const obs = new IntersectionObserver(entries => {
    stickyAtc.style.display = entries[0].isIntersecting ? 'none' : 'flex';
  }, { threshold: 0 });
  obs.observe(mainAtc);
}

// ── Service booking form ───────────────────────────────────
const bookingForm = document.getElementById('service-booking-form');
if (bookingForm) {
  bookingForm.addEventListener('submit', async e => {
    e.preventDefault();
    const btn = bookingForm.querySelector('[type="submit"]');
    const originalText = btn.textContent;
    btn.textContent = 'Sending...'; btn.disabled = true;

    const data = Object.fromEntries(new FormData(bookingForm));
    const r = await fetch('/book-service', {
      method: 'POST',
      headers: HEADERS,
      body: JSON.stringify(data),
    });
    const d = await r.json();

    if (d.success) {
      showToast(d.message, 'success');
      bookingForm.reset();
    } else {
      showToast('Error — please call us directly on 0492 979 067', 'error');
    }
    btn.textContent = originalText; btn.disabled = false;
  });
}

// ── CSS animation for toast ────────────────────────────────
const style = document.createElement('style');
style.textContent = '@keyframes slideIn { from { transform: translateX(100px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }';
document.head.appendChild(style);

// ── Init ───────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();
});
