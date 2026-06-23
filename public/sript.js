// ============================================================
// DATA STORE
// ============================================================
let waNumber = '+22990000000';
let waMessage = 'Bonjour Lysam SERVICES, je souhaite commander cet article : {produit}. Pouvez-vous me donner plus d\'informations ?';
let waClickCount = 127;
let cartItems = [];
let cartTotal = 0;

let products = [
  { id: 1, name: 'Pagne Wax Premium 6 yards', cat: 'Pagne', price: 18000, oldPrice: 24000, badge: 'Promo', emoji: '🪡', bg: 'product-img-1', stock: 15, desc: 'Pagne wax authentique 100% coton, impression premium' },
  { id: 2, name: 'Sac Cuir Rose Gold', cat: 'Sac', price: 32000, oldPrice: null, badge: 'Nouveau', emoji: '👜', bg: 'product-img-2', stock: 8, desc: 'Sac à main en cuir véritable, finition dorée' },
  { id: 3, name: 'Escarpins Bleus Nuit', cat: 'Chaussure', price: 22000, oldPrice: 28000, badge: 'Promo', emoji: '👠', bg: 'product-img-3', stock: 12, desc: 'Escarpins en cuir verni, talon 8cm' },
  { id: 4, name: 'Robe Bogolan Moderne', cat: 'Robe', price: 35000, oldPrice: null, badge: 'Nouveau', emoji: '👗', bg: 'product-img-4', stock: 6, desc: 'Robe en tissu bogolan, coupe moderne et élégante' },
  { id: 5, name: 'Collier Doré Africain', cat: 'Accessoire', price: 8500, oldPrice: 12000, badge: 'Promo', emoji: '📿', bg: 'product-img-5', stock: 25, desc: 'Collier artisanal africain, perles et métal doré' },
  { id: 6, name: 'Robe Kente Soirée', cat: 'Tendance', price: 45000, oldPrice: null, badge: 'Nouveau', emoji: '✨', bg: 'product-img-6', stock: 5, desc: 'Robe en tissu kente pour grandes occasions' },
  { id: 7, name: 'Sandales Compensées Or', cat: 'Chaussure', price: 16000, oldPrice: 20000, badge: 'Promo', emoji: '🥿', bg: 'product-img-7', stock: 10, desc: 'Sandales compensées dorées, très tendance' },
  { id: 8, name: 'Sac Raphia Naturel', cat: 'Sac', price: 14000, oldPrice: null, badge: 'Tendance', emoji: '🌿', bg: 'product-img-8', stock: 18, desc: 'Sac en raphia naturel, style boho chic' },
];
let nextId = 9;

// ============================================================
// RENDER PRODUCTS
// ============================================================
function renderProducts(filter = 'Tous') {
  const grid = document.getElementById('productsGrid');
  const filtered = filter === 'Tous' ? products : products.filter(p => p.cat === filter);
  
  if (!filtered.length) {
    grid.innerHTML = '<div class="col-12 text-center py-5" style="color:#aaa;font-size:0.9rem;">Aucun produit dans cette catégorie pour le moment.</div>';
    return;
  }
  
  grid.innerHTML = filtered.map(p => `
    <div class="col-6 col-md-4 col-lg-3 reveal product-item" data-cat="${p.cat}">
      <div class="product-card" onclick="openWhatsApp('${escHtml(p.name)}', event)">
        ${p.badge ? `<div class="${p.badge === 'Promo' ? 'badge-promo' : 'badge-new'}">${p.badge}</div>` : ''}
        <div class="product-img-wrap">
          <div class="product-img ${p.bg}">${p.emoji}</div>
          <div class="product-actions">
            <button class="action-btn" title="Aperçu" onclick="event.stopPropagation()"><i class="fas fa-eye"></i></button>
            <button class="action-btn" title="WhatsApp" onclick="event.stopPropagation();openWhatsApp('${escHtml(p.name)}', event)"><i class="fab fa-whatsapp"></i></button>
          </div>
        </div>
        <div class="product-info">
          <div class="product-category">${p.cat}</div>
          <div class="product-name">${p.name}</div>
          <div class="product-prices">
            <span class="product-price">${formatPrice(p.price)}</span>
            ${p.oldPrice ? `<span class="product-price-old">${formatPrice(p.oldPrice)}</span>` : ''}
          </div>
          <button class="btn-order" onclick="event.stopPropagation();openWhatsApp('${escHtml(p.name)}', event)">
            <i class="fab fa-whatsapp"></i> Commander
          </button>
        </div>
      </div>
    </div>
  `).join('');
  
  observeReveal();
}

function renderFlashSale() {
  const flashProds = products.filter(p => p.badge === 'Promo').slice(0, 4);
  const grid = document.getElementById('flashSaleGrid');
  const emojiBgs = ['flash-p-bg-1','flash-p-bg-2','flash-p-bg-3','flash-p-bg-4'];
  grid.innerHTML = flashProds.map((p, i) => {
    const disc = p.oldPrice ? Math.round((1 - p.price/p.oldPrice)*100) : 0;
    return `
      <div class="col-6 col-lg-3 reveal">
        <div class="flash-product-card">
          <div class="flash-product-img ${emojiBgs[i%4]}">${p.emoji}</div>
          <div style="position:absolute;top:12px;left:12px;background:linear-gradient(135deg,#FF4757,#FF6B81);color:white;border-radius:50px;padding:3px 10px;font-size:0.65rem;font-weight:700;">-${disc}%</div>
          <div class="flash-product-info">
            <div class="flash-product-name">${p.name}</div>
            <div class="flash-prices">
              <span class="flash-price">${formatPrice(p.price)}</span>
              ${p.oldPrice ? `<span class="flash-price-old">${formatPrice(p.oldPrice)}</span>` : ''}
            </div>
            <button class="btn-flash-order" onclick="openWhatsApp('${escHtml(p.name)}', event)">
              <i class="fab fa-whatsapp"></i> Commander
            </button>
          </div>
        </div>
      </div>
    `;
  }).join('');
  observeReveal();
}

function renderAdminTable() {
  const tbody = document.getElementById('adminProductBody');
  if (!tbody) return;
  tbody.innerHTML = products.map(p => `
    <tr>
      <td><div class="product-mini-img ${p.bg}">${p.emoji}</div></td>
      <td><strong style="font-size:0.85rem;">${p.name}</strong><br><span style="font-size:0.7rem;color:#aaa;">${p.desc ? p.desc.substring(0,40)+'...' : ''}</span></td>
      <td>${p.cat}</td>
      <td><strong style="color:var(--rose-dark)">${formatPrice(p.price)}</strong>${p.oldPrice ? `<br><s style="color:#aaa;font-size:0.75rem">${formatPrice(p.oldPrice)}</s>` : ''}</td>
      <td><span class="${p.stock > 5 ? 'badge-stock-ok' : 'badge-stock-low'}">${p.stock} unités</span></td>
      <td>${p.badge ? `<span class="badge-new" style="font-size:0.62rem;">${p.badge}</span>` : '<span style="color:#ccc;font-size:0.75rem">—</span>'}</td>
      <td>
        <button class="admin-action-btn" onclick="editProduct(${p.id})"><i class="fas fa-edit"></i> Modifier</button>
        <button class="admin-action-btn danger" onclick="deleteProduct(${p.id})"><i class="fas fa-trash"></i></button>
      </td>
    </tr>
  `).join('');
  document.getElementById('statProducts').textContent = products.length;
}

// ============================================================
// WHATSAPP
// ============================================================
function openWhatsApp(productName, e) {
  if (e) e.preventDefault();
  waClickCount++;
  const stat = document.getElementById('statClicks');
  if (stat) stat.textContent = waClickCount;
  
  const num = waNumber.replace(/\D/g, '');
  let msg = productName
    ? waMessage.replace('{produit}', productName)
    : 'Bonjour Lysam SERVICES, je souhaite voir vos produits disponibles. Pouvez-vous m\'aider ?';
  
  const url = `https://wa.me/${num}?text=${encodeURIComponent(msg)}`;
  window.open(url, '_blank');
}

function checkoutWhatsApp() {
  if (!cartItems.length) { showToast('⚠️ Votre panier est vide'); return; }
  const list = cartItems.map(i => `- ${i.name}: ${formatPrice(i.price)}`).join('\n');
  const msg = `Bonjour Lysam SERVICES, je souhaite commander les articles suivants :\n\n${list}\n\nTotal: ${formatPrice(cartTotal)}\n\nMerci !`;
  const num = waNumber.replace(/\D/g, '');
  window.open(`https://wa.me/${num}?text=${encodeURIComponent(msg)}`, '_blank');
}

// ============================================================
// CART
// ============================================================
function openCart() {
  document.getElementById('cartOverlay').classList.add('open');
  document.getElementById('cartDrawer').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeCart() {
  document.getElementById('cartOverlay').classList.remove('open');
  document.getElementById('cartDrawer').classList.remove('open');
  document.body.style.overflow = '';
}

// ============================================================
// FILTER PRODUCTS
// ============================================================
function filterProducts(cat, btn) {
  if (btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  }
  renderProducts(cat);
  const sec = document.getElementById('products');
  if (sec) sec.scrollIntoView({ behavior: 'smooth' });
}

// ============================================================
// HERO SLIDER
// ============================================================
let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.hero-dot');

function setSlide(n) {
  slides[currentSlide].classList.remove('active');
  dots[currentSlide].classList.remove('active');
  currentSlide = n;
  slides[currentSlide].classList.add('active');
  dots[currentSlide].classList.add('active');
}

setInterval(() => { setSlide((currentSlide + 1) % slides.length); }, 5000);

// ============================================================
// COUNTDOWN
// ============================================================
let countdownEnd = new Date().getTime() + (11 * 3600 + 44 * 60 + 29) * 1000;

function updateCountdown() {
  const now = new Date().getTime();
  const dist = countdownEnd - now;
  if (dist <= 0) { countdownEnd = new Date().getTime() + 24 * 3600 * 1000; return; }
  const h = Math.floor(dist / 3600000);
  const m = Math.floor((dist % 3600000) / 60000);
  const s = Math.floor((dist % 60000) / 1000);
  document.getElementById('cdHours').textContent = String(h).padStart(2,'0');
  document.getElementById('cdMins').textContent = String(m).padStart(2,'0');
  document.getElementById('cdSecs').textContent = String(s).padStart(2,'0');
}
setInterval(updateCountdown, 1000);
updateCountdown();

// ============================================================
// ADMIN
// ============================================================
function openAdminModal() {
  document.getElementById('adminOverlay').classList.add('open');
}
function closeAdminModal() {
  document.getElementById('adminOverlay').classList.remove('open');
}

function doAdminLogin() {
  const u = document.getElementById('adminUser').value.trim();
  const p = document.getElementById('adminPass').value.trim();
  if (u === 'admin' && p === 'lysam2024') {
    closeAdminModal();
    document.getElementById('mainSite').style.display = 'none';
    const dash = document.getElementById('adminDashboard');
    dash.classList.add('active');
    renderAdminTable();
    showToast('✅ Bienvenue dans le tableau de bord !');
  } else {
    document.getElementById('adminPass').style.borderColor = '#FF4757';
    showToast('❌ Identifiants incorrects');
    setTimeout(() => { document.getElementById('adminPass').style.borderColor = ''; }, 2000);
  }
}

function logoutAdmin() {
  document.getElementById('adminDashboard').classList.remove('active');
  document.getElementById('mainSite').style.display = 'block';
  showToast('👋 Déconnexion réussie');
}

function showAdminSection(id, btn) {
  document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));
  document.getElementById('section-' + id).classList.add('active');
  document.querySelectorAll('.admin-nav-item').forEach(i => i.classList.remove('active'));
  if (btn) btn.classList.add('active');
  const titles = { dashboard: 'Tableau de bord', produits: 'Gestion des Produits', ajouter: 'Ajouter un Produit', promos: 'Promotions', whatsapp: 'Config WhatsApp', site: 'Apparence du Site' };
  document.getElementById('adminPageTitle').textContent = titles[id] || 'Administration';
  if (id === 'produits') renderAdminTable();
}

function addProduct() {
  const name = document.getElementById('pName').value.trim();
  const price = parseInt(document.getElementById('pPrice').value);
  if (!name || !price) { showToast('⚠️ Veuillez remplir le nom et le prix'); return; }
  
  const prod = {
    id: nextId++,
    name,
    cat: document.getElementById('pCat').value,
    price,
    oldPrice: parseInt(document.getElementById('pOldPrice').value) || null,
    badge: document.getElementById('pBadge').value || null,
    emoji: document.getElementById('pEmoji').value || '📦',
    bg: document.getElementById('pBg').value,
    stock: parseInt(document.getElementById('pStock').value) || 0,
    desc: document.getElementById('pDesc').value
  };
  
  products.unshift(prod);
  clearProductForm();
  renderProducts();
  renderFlashSale();
  showToast('✅ Produit ajouté avec succès !');
}

function editProduct(id) {
  const p = products.find(x => x.id === id);
  if (!p) return;
  showAdminSection('ajouter', null);
  document.getElementById('pName').value = p.name;
  document.getElementById('pPrice').value = p.price;
  document.getElementById('pOldPrice').value = p.oldPrice || '';
  document.getElementById('pStock').value = p.stock;
  document.getElementById('pEmoji').value = p.emoji;
  document.getElementById('pDesc').value = p.desc || '';
  document.getElementById('pBadge').value = p.badge || '';
  document.getElementById('pCat').value = p.cat;
  document.getElementById('pBg').value = p.bg;
}

function deleteProduct(id) {
  if (!confirm('Supprimer ce produit ?')) return;
  products = products.filter(p => p.id !== id);
  renderAdminTable();
  renderProducts();
  renderFlashSale();
  showToast('🗑️ Produit supprimé');
}

function clearProductForm() {
  ['pName','pPrice','pOldPrice','pStock','pEmoji','pDesc'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.value = '';
  });
}

function saveWAConfig() {
  const num = document.getElementById('waNumber').value.trim();
  const msg = document.getElementById('waMessage').value.trim();
  if (num) waNumber = num;
  if (msg) waMessage = msg;
  document.getElementById('footerWaNum').textContent = waNumber;
  showToast('✅ Configuration WhatsApp sauvegardée !');
}

function savePromo() {
  const title = document.getElementById('promoTitle').value;
  const pct = document.getElementById('promoPercent').value;
  const cat = document.getElementById('promoCategory').value;
  const dur = parseInt(document.getElementById('promoDuration').value) || 24;
  
  if (!title || !pct) { showToast('⚠️ Veuillez remplir tous les champs'); return; }
  
  // Apply discount
  products.forEach(p => {
    if (cat === 'Tous' || p.cat === cat) {
      if (!p.oldPrice) p.oldPrice = p.price;
      p.price = Math.round(p.price * (1 - pct/100));
      p.badge = 'Promo';
    }
  });
  
  countdownEnd = new Date().getTime() + dur * 3600 * 1000;
  renderProducts();
  renderFlashSale();
  showToast(`🎉 Flash Sale "${title}" lancée ! -${pct}%`);
}

// ============================================================
// TOAST
// ============================================================
let toastTimeout;
function showToast(msg) {
  const t = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  t.classList.add('show');
  clearTimeout(toastTimeout);
  toastTimeout = setTimeout(() => t.classList.remove('show'), 3000);
}

// ============================================================
// HELPERS
// ============================================================
function formatPrice(n) {
  return new Intl.NumberFormat('fr-FR').format(n) + ' FCFA';
}
function escHtml(s) {
  return s.replace(/'/g, "\\'").replace(/"/g, '&quot;');
}

function loadMoreProducts() {
  showToast('⭐ Toute la collection est affichée !');
}

// ============================================================
// REVEAL ANIMATION
// ============================================================
function observeReveal() {
  const obs = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visible'), i * 80);
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal:not(.visible)').forEach(el => obs.observe(el));
}

// SCROLL LISTENER
window.addEventListener('scroll', () => {
  const nav = document.querySelector('.navbar-main');
  if (nav) nav.classList.toggle('scrolled', window.scrollY > 50);
  const btn = document.getElementById('scrollTopBtn');
  if (btn) btn.classList.toggle('visible', window.scrollY > 400);
});

// ============================================================
// INIT
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
  renderProducts();
  renderFlashSale();
  observeReveal();
});