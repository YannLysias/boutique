<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Emmanuel BOUTIQUE – Mode Féminine Premium</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Cormorant+Garamond:wght@300;400;500;600&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- TOAST NOTIFICATION -->
<div class="toast-notification" id="toast">
  <i class="fas fa-check-circle"></i>
  <span id="toastMsg">Action effectuée</span>
</div>

<!-- WHATSAPP FLOAT -->
<a href="#" class="whatsapp-float" id="waFloatBtn" onclick="openWhatsApp('', event)">
  <i class="fab fa-whatsapp"></i>
  <span class="whatsapp-tooltip">Commandez via WhatsApp</span>
</a>

<!-- SCROLL TOP -->
<button class="scroll-top-btn" id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})">
  <i class="fas fa-chevron-up"></i>
</button>

<!-- CART OVERLAY + DRAWER -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-drawer" id="cartDrawer">
  <div class="cart-header">
    <h3>Mon Panier</h3>
    <button class="cart-close" onclick="closeCart()"><i class="fas fa-times"></i></button>
  </div>
  <div class="cart-body" id="cartBody">
    <div class="cart-empty">
      <i class="fas fa-shopping-bag d-block"></i>
      <p>Votre panier est vide</p>
      <p style="font-size:0.75rem;margin-top:8px;color:#bbb;">Ajoutez des articles pour commencer</p>
    </div>
  </div>
  <div class="cart-footer">
    <div class="cart-total">
      <span>Total estimé</span>
      <strong id="cartTotal">0 FCFA</strong>
    </div>
    <button class="btn-checkout" onclick="checkoutWhatsApp()">
      <i class="fab fa-whatsapp"></i> Commander via WhatsApp
    </button>
  </div>
</div>

<!-- ADMIN LOGIN MODAL -->
<div class="admin-overlay" id="adminOverlay">
  <div class="admin-modal">
    <button class="admin-close-btn" onclick="closeAdminModal()"><i class="fas fa-times"></i></button>
    <div class="admin-modal-header">
      <div class="admin-emblem"><i class="fas fa-crown"></i></div>
      <div class="admin-modal-title">Administration</div>
      <div class="admin-modal-sub">Emmanuel BOUTIQUE — Accès sécurisé</div>
    </div>
    <div class="admin-form-group">
      <label class="admin-label">Identifiant</label>
      <input type="text" class="admin-input" id="adminUser" placeholder="admin" autocomplete="off">
    </div>
    <div class="admin-form-group">
      <label class="admin-label">Mot de passe</label>
      <input type="password" class="admin-input" id="adminPass" placeholder="••••••••" onkeydown="if(event.key==='Enter')doAdminLogin()">
    </div>
    <button class="btn-admin-login" onclick="doAdminLogin()">
      <i class="fas fa-unlock-alt"></i> &nbsp;Accéder au tableau de bord
    </button>
    <p style="font-size:0.7rem;color:#aaa;text-align:center;margin-top:14px;">Démo : admin / emmanuel2026</p>
  </div>
</div>

<!-- ============================================================ -->
<!-- MAIN SITE -->
<!-- ============================================================ -->
<div id="mainSite">

<!-- NAVBAR -->
<nav class="navbar-main">
  <div class="container-fluid px-4">
    <div class="d-flex align-items-center justify-content-between w-100">
      <!-- LOGO -->
      <a class="navbar-brand-wrap" href="#">
        <!-- REDIMENTINER MOI CE LOGO  -->
        <div class="logo-emblem d-flex align-items-center justify-content-center">
          <img src="img/logo Emma.jpeg" width="70" height="70" alt="Logo">
        </div>
        <div class="logo-text">
          <span class="brand-name">EMMANUEL</span>
          <span class="brand-sub">boutique</span>
        </div>
      </a>
      <!-- NAV LINKS (desktop) -->
      <div class="d-none d-lg-flex align-items-center">
        <a href="#" class="nav-link-custom" onclick="scrollTo(0,0);return false;">Accueil</a>
        <a href="#products" class="nav-link-custom">Boutique</a>
        <a href="#flash-sale" class="nav-link-custom">Promotions</a>
        <a href="#products" class="nav-link-custom">Nouveautés</a>
        <a href="#categories" class="nav-link-custom">Catégories</a>
        <a href="#" class="nav-link-custom btn-wa-nav ms-2" onclick="openWhatsApp('',event)"><i class="fab fa-whatsapp me-1"></i>WhatsApp</a>
        <a href="#" class="nav-link-custom btn-admin-nav ms-2" onclick="openAdminModal();return false;"><i class="fas fa-lock me-1"></i>Admin</a>
      </div>
      <!-- ICONS -->
      <div class="nav-icons">
        <div class="search-bar-wrap d-none d-md-block">
          <input type="text" class="search-input" placeholder="Rechercher...">
          <button class="search-btn"><i class="fas fa-search"></i></button>
        </div>
        <button class="nav-icon-btn" onclick="openCart()">
          <i class="fas fa-shopping-bag"></i>
          <span class="cart-badge" id="cartCount">0</span>
        </button>
        <button class="nav-icon-btn d-lg-none" onclick="openAdminModal()">
          <i class="fas fa-user"></i>
        </button>
      </div>
    </div>
  </div>
</nav>

<!-- ========== HERO SECTION ========== -->
<section class="hero-section" id="home">
  <div class="hero-slider">
    <div class="hero-slide hero-slide-1 active"></div>
    <div class="hero-slide hero-slide-2"></div>
    <div class="hero-slide hero-slide-3"></div>
  </div>
  <div class="hero-decor"></div>
  <div class="container-fluid px-4 px-lg-5" style="position:relative;z-index:10;">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <div class="hero-content">
          <div class="hero-badge">
            <span class="dot"></span>
            Nouvelle collection disponible
          </div>
          <h1 class="hero-title">
            Découvrez<br>
            <em>l'élégance</em><br>
            <span class="line-accent">Féminine Africaine</span>
          </h1>
          <div class="hero-cta-group">
            <a href="#products" class="btn-hero-primary">
              <i class="fas fa-shopping-bag"></i> Commander maintenant
            </a>
            <a href="#categories" class="btn-hero-secondary">
              <i class="fas fa-star"></i> Voir les nouveautés
            </a>
          </div>
          <div class="hero-stats">
            <div class="hero-stat">
              <span class="number">15+</span>
              <span class="label">Produits</span>
            </div>
            <div class="hero-stat">
              <span class="number">2K+</span>
              <span class="label">Clientes</span>
            </div>
            <div class="hero-stat">
              <span class="number">100%</span>
              <span class="label">Authentique</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block">
        <div class="hero-right-panel">
          <div class="hero-product-card">
            <div class="hero-floating-badge">⭐ Coup de cœur</div>
            <div class="hero-product-img"><img src="img/WhatsApp Image 2026-06-10 at 11.07.31.jpeg" style="width:100%;height:100%;object-fit:cover;" alt="Robe Bogolan Premium"></div>
            <div style="color:white">
              <div style="font-size:0.65rem;letter-spacing:2px;color:rgba(255,255,255,0.5);text-transform:uppercase;margin-bottom:6px;">Nouveauté</div>
              <div style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:600;margin-bottom:8px;">Robe Bogolan Premium</div>
              <div style="display:flex;justify-content:space-between;align-items:center">
                <span style="font-family:'Playfair Display',serif;font-size:1.2rem;color:#C9A96E;font-weight:700;">25 000 FCFA</span>
                <button onclick="openWhatsApp('Robe Bogolan Premium', event)" style="background:linear-gradient(135deg,#C96A89,#C9A96E);border:none;border-radius:50px;color:white;padding:7px 16px;font-size:0.7rem;font-weight:700;letter-spacing:1px;cursor:pointer;transition:all 0.3s">Commander</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="hero-dots">
    <div class="hero-dot active" onclick="setSlide(0)"></div>
    <div class="hero-dot" onclick="setSlide(1)"></div>
    <div class="hero-dot" onclick="setSlide(2)"></div>
  </div>
</section>

<!-- PROMO MARQUEE -->
<div class="promo-banner">
  <div class="promo-marquee" id="promoMarquee">
    <div class="promo-item"><i class="fas fa-star"></i> Pagne Wax Authentique</div>
    <div class="promo-item"><i class="fas fa-gem"></i> Sacs Cuir Premium</div>
    <div class="promo-item"><i class="fas fa-tag"></i> -30% sur les Robes</div>
    <div class="promo-item"><i class="fas fa-shipping-fast"></i> Livraison Disponible</div>
    <div class="promo-item"><i class="fas fa-star"></i> Chaussures Tendance</div>
    <div class="promo-item"><i class="fas fa-heart"></i> Accessoires Exclusifs</div>
    <div class="promo-item"><i class="fas fa-crown"></i> Collection Luxe 2025</div>
    <!-- Duplicate for seamless loop -->
    <div class="promo-item"><i class="fas fa-star"></i> Pagne Wax Authentique</div>
    <div class="promo-item"><i class="fas fa-gem"></i> Sacs Cuir Premium</div>
    <div class="promo-item"><i class="fas fa-tag"></i> -30% sur les Robes</div>
    <div class="promo-item"><i class="fas fa-shipping-fast"></i> Livraison Disponible</div>
    <div class="promo-item"><i class="fas fa-star"></i> Chaussures Tendance</div>
    <div class="promo-item"><i class="fas fa-heart"></i> Accessoires Exclusifs</div>
    <div class="promo-item"><i class="fas fa-crown"></i> Collection Luxe 2025</div>
  </div>
</div>

<!-- ========== CATEGORIES ========== -->
<section class="categories-section" id="categories">
  <div class="container-fluid px-4 px-lg-5">
    <div class="section-header reveal">
      <div class="section-eyebrow">Nos collections</div>
      <h2 class="section-title">Explorez nos <em>Catégories</em></h2>
      <p class="section-subtitle">Des pièces soigneusement sélectionnées pour sublimer votre élégance</p>
      <div class="title-ornament"></div>
    </div>
    <div class="row g-4">
      <div class="col-6 col-lg-4 reveal">
        <div class="category-card" onclick="filterProducts('Pagne')">
          <div class="category-bg cat-bg-1"><span></span></div>
          <div class="category-overlay">
            <div class="category-name">Pagne & Tissu</div>
            <div class="category-count">Africain • Wax • Kente</div>
            <a href="#products" class="btn-category"><i class="fas fa-arrow-right"></i> Explorer</a>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-4 reveal">
        <div class="category-card" onclick="filterProducts('Sac')">
          <div class="category-bg cat-bg-2"><span>👜</span></div>
          <div class="category-overlay">
            <div class="category-name">Sacs à Main</div>
            <div class="category-count">Cuir • Tendance • Luxe</div>
            <a href="#products" class="btn-category"><i class="fas fa-arrow-right"></i> Explorer</a>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-4 reveal">
        <div class="category-card" onclick="filterProducts('Chaussure')">
          <div class="category-bg cat-bg-3"><span>👠</span></div>
          <div class="category-overlay">
            <div class="category-name">Chaussures</div>
            <div class="category-count">Sandales • Talons • Escarpins</div>
            <a href="#products" class="btn-category"><i class="fas fa-arrow-right"></i> Explorer</a>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-4 reveal">
        <div class="category-card" onclick="filterProducts('Robe')">
          <div class="category-bg cat-bg-4"><span>👗</span></div>
          <div class="category-overlay">
            <div class="category-name">Robes</div>
            <div class="category-count">Africaine • Moderne • Soirée</div>
            <a href="#products" class="btn-category"><i class="fas fa-arrow-right"></i> Explorer</a>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-4 reveal">
        <div class="category-card" onclick="filterProducts('Accessoire')">
          <div class="category-bg cat-bg-5"><span>💍</span></div>
          <div class="category-overlay">
            <div class="category-name">Accessoires</div>
            <div class="category-count">Bijoux • Ceintures • Foulards</div>
            <a href="#products" class="btn-category"><i class="fas fa-arrow-right"></i> Explorer</a>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-4 reveal">
        <div class="category-card" onclick="filterProducts('Tendance')">
          <div class="category-bg" style="background:linear-gradient(135deg,#2E1A3E,#6B21A8,#E8A0B4)"><span>✨</span></div>
          <div class="category-overlay">
            <div class="category-name">Articles Tendance</div>
            <div class="category-count">Nouveautés • Hot • Viral</div>
            <a href="#products" class="btn-category"><i class="fas fa-arrow-right"></i> Explorer</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== PRODUCTS SECTION ========== -->
<section class="products-section" id="products">
  <div class="container-fluid px-4 px-lg-5">
    <div class="section-header reveal">
      <div class="section-eyebrow">Boutique en ligne</div>
      <h2 class="section-title">Nos <em>Produits Tendance</em></h2>
      <p class="section-subtitle">Découvrez notre sélection exclusive de mode féminine africaine et internationale</p>
      <div class="title-ornament"></div>
    </div>
    <!-- FILTER BUTTONS -->
    <div class="products-filter reveal" id="filterBtns">
      <button class="filter-btn active" onclick="filterProducts('Tous', this)">Tous</button>
      <button class="filter-btn" onclick="filterProducts('Pagne', this)">Pagne</button>
      <button class="filter-btn" onclick="filterProducts('Sac', this)">Sacs</button>
      <button class="filter-btn" onclick="filterProducts('Chaussure', this)">Chaussures</button>
      <button class="filter-btn" onclick="filterProducts('Robe', this)">Robes</button>
      <button class="filter-btn" onclick="filterProducts('Accessoire', this)">Accessoires</button>
      <button class="filter-btn" onclick="filterProducts('Tendance', this)">Tendance</button>
    </div>
    <!-- PRODUCTS GRID -->
    <div class="row g-4" id="productsGrid">
      <!-- Products injected by JS -->
    </div>
    <div class="text-center mt-5 reveal">
      <a href="#" onclick="loadMoreProducts();return false;" class="btn-hero-primary" style="display:inline-flex;">
        <i class="fas fa-plus"></i> Voir plus de produits
      </a>
    </div>
  </div>
</section>

<!-- ========== FLASH SALE ========== -->
<section class="flash-sale-section" id="flash-sale">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row align-items-center mb-5">
      <div class="col-lg-6 reveal">
        <span class="flash-badge"><i class="fas fa-bolt"></i> Flash Sale</span>
        <h2 class="flash-title">Offres <span>Spéciales</span><br>du Moment</h2>
        <p class="flash-sub">Profitez de réductions exclusives avant épuisement du stock</p>
        <div class="countdown-wrap" id="countdownWrap">
          <div class="countdown-block">
            <span class="countdown-num" id="cdHours">00</span>
            <span class="countdown-label">Heures</span>
          </div>
          <div class="countdown-sep">:</div>
          <div class="countdown-block">
            <span class="countdown-num" id="cdMins">00</span>
            <span class="countdown-label">Minutes</span>
          </div>
          <div class="countdown-sep">:</div>
          <div class="countdown-block">
            <span class="countdown-num" id="cdSecs">00</span>
            <span class="countdown-label">Secondes</span>
          </div>
        </div>
      </div>
    </div>
    <div class="row g-4" id="flashSaleGrid">
      <!-- Flash products injected by JS -->
    </div>
  </div>
</section>

<!-- ========== FEATURES ========== -->
<section class="features-strip">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row g-3 align-items-center justify-content-around">
      <div class="col-6 col-md-auto">
        <div class="feature-item">
          <div class="feature-icon"><i class="fas fa-truck-fast"></i></div>
          <div>
            <div class="feature-title">Livraison Rapide</div>
            <div class="feature-desc">Disponible sur Cotonou</div>
          </div>
        </div>
      </div>
      <div class="col-auto d-none d-md-block"><div class="feature-divider"></div></div>
      <div class="col-6 col-md-auto">
        <div class="feature-item">
          <div class="feature-icon"><i class="fab fa-whatsapp"></i></div>
          <div>
            <div class="feature-title">Commande WhatsApp</div>
            <div class="feature-desc">Simple et rapide</div>
          </div>
        </div>
      </div>
      <div class="col-auto d-none d-md-block"><div class="feature-divider"></div></div>
      <div class="col-6 col-md-auto">
        <div class="feature-item">
          <div class="feature-icon"><i class="fas fa-shield-halved"></i></div>
          <div>
            <div class="feature-title">Produits Authentiques</div>
            <div class="feature-desc">100% garanti qualité</div>
          </div>
        </div>
      </div>
      <div class="col-auto d-none d-md-block"><div class="feature-divider"></div></div>
      <div class="col-6 col-md-auto">
        <div class="feature-item">
          <div class="feature-icon"><i class="fas fa-crown"></i></div>
          <div>
            <div class="feature-title">Mode Premium</div>
            <div class="feature-desc">Sélection exclusive</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== TESTIMONIALS ========== -->
<!-- <section class="testimonials-section" id="testimonials">
  <div class="container-fluid px-4 px-lg-5">
    <div class="section-header reveal">
      <div class="section-eyebrow">Témoignages</div>
      <h2 class="section-title">Ce que disent nos <em>Clientes</em></h2>
      <p class="section-subtitle">Des milliers de femmes nous font confiance chaque jour</p>
      <div class="title-ornament"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal">
        <div class="testimonial-card">
          <div class="testimonial-avatar av-1">👩🏾</div>
          <div class="stars">★★★★★</div>
          <p class="testimonial-text">"J'ai commandé un pagne wax et une robe bogolan. La qualité est exceptionnelle ! Livraison rapide et service impeccable. Je recommande vivement Lysam SERVICES !"</p>
          <div class="testimonial-author">Fatima Diallo</div>
          <div class="testimonial-city">Cotonou, Bénin</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="testimonial-card">
          <div class="testimonial-avatar av-2">👩🏽</div>
          <div class="stars">★★★★★</div>
          <p class="testimonial-text">"Les sacs sont magnifiques et très bien faits. Le prix est raisonnable pour la qualité. Je suis une cliente régulière maintenant. Merci Lysam pour ces belles pièces !"</p>
          <div class="testimonial-author">Aïcha Koné</div>
          <div class="testimonial-city">Lomé, Togo</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="testimonial-card">
          <div class="testimonial-avatar av-3">👩🏿</div>
          <div class="stars">★★★★★</div>
          <p class="testimonial-text">"Commander via WhatsApp est tellement pratique ! En quelques messages, ma commande est confirmée. Les chaussures sont tendance et confortables. Bravo !"</p>
          <div class="testimonial-author">Mariame Touré</div>
          <div class="testimonial-city">Abidjan, Côte d'Ivoire</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="testimonial-card">
          <div class="testimonial-avatar av-4">👩🏾</div>
          <div class="stars">★★★★★</div>
          <p class="testimonial-text">"Ma robe de cérémonie était tout simplement parfaite. Coupure impeccable, tissu de qualité premium. J'ai reçu des compliments toute la soirée. Merci infiniment !"</p>
          <div class="testimonial-author">Blessing Adeyemi</div>
          <div class="testimonial-city">Lagos, Nigeria</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="testimonial-card">
          <div class="testimonial-avatar av-5">👩🏽</div>
          <div class="stars">★★★★★</div>
          <p class="testimonial-text">"Les accessoires sont haut de gamme pour un prix très accessible. Bijoux, foulards, tout est beau. C'est désormais ma boutique préférée pour mes tenues africaines !"</p>
          <div class="testimonial-author">Nathalie Gomis</div>
          <div class="testimonial-city">Dakar, Sénégal</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="testimonial-card">
          <div class="testimonial-avatar av-6">👩🏾</div>
          <div class="stars">★★★★★</div>
          <p class="testimonial-text">"Service client exceptionnel ! Réponse rapide sur WhatsApp, conseils personnalisés. J'ai reçu ma commande dans les délais. La robe est exactement comme sur les photos !"</p>
          <div class="testimonial-author">Amina Ba</div>
          <div class="testimonial-city">Bamako, Mali</div>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- ========== FOOTER ========== -->
<footer class="footer-main">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row g-5">
      <!-- BRAND -->
      <div class="col-lg-3 col-md-6">
        <div class="footer-logo-area">
          <div class="footer-logo-text">Emmanuel</div>
          <div class="footer-logo-sub">Services — Mode Premium</div>
        </div>
        <p class="footer-desc">Votre boutique de mode féminine africaine et internationale. Qualité, élégance et authenticité à chaque commande.</p>
        <div class="social-links">
          <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
          <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
          <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
        </div>
      </div>
      <!-- LIENS -->
      <div class="col-lg-2 col-md-6">
        <div class="footer-heading">Boutique</div>
        <ul class="footer-links">
          <li><a href="#categories">Pagne & Tissu</a></li>
          <li><a href="#categories">Sacs à Main</a></li>
          <li><a href="#categories">Chaussures</a></li>
          <li><a href="#categories">Robes</a></li>
          <li><a href="#categories">Accessoires</a></li>
          <li><a href="#flash-sale">Promotions</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-6">
        <div class="footer-heading">Information</div>
        <ul class="footer-links">
          <li><a href="#">À propos</a></li>
          <li><a href="#">Conditions générales</a></li>
          <li><a href="#">Politique retour</a></li>
          <li><a href="#">Livraison</a></li>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>
      <!-- CONTACT -->
      <div class="col-lg-3 col-md-6">
        <div class="footer-heading">Contact</div>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="fab fa-whatsapp"></i></div>
          <div class="footer-contact-text">
            <strong>WhatsApp</strong>
            <span id="footerWaNum">+2290196001550</span>
          </div>
        </div>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="fas fa-location-dot"></i></div>
          <div class="footer-contact-text">
            <strong>Adresse</strong>
            Cotonou, Bénin
          </div>
        </div>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="fas fa-clock"></i></div>
          <div class="footer-contact-text">
            <strong>Horaires</strong>
            Lun – Sam : 8h00 – 20h00<br>Dim : 10h00 – 18h00
          </div>
        </div>
      </div>
      <!-- NEWSLETTER -->
      <div class="col-lg-2 col-md-6">
        <div class="footer-heading">Newsletter</div>
        <p style="font-size:0.75rem;color:rgba(255,255,255,0.35);line-height:1.6;margin-bottom:14px;">Recevez nos offres exclusives et nouveautés en avant-première.</p>
        <div class="newsletter-form">
          <div class="newsletter-input-wrap">
            <input type="email" class="newsletter-input" placeholder="Votre email">
            <button class="newsletter-btn"><i class="fas fa-paper-plane"></i></button>
          </div>
        </div>
      </div>
    </div>
    <!-- FOOTER BOTTOM -->
    <div class="footer-bottom">
      <div class="footer-copy">© 2026 <span>Emmanuel</span>. Tous droits réservés.</div>
      <div class="footer-payments">
        <span class="payment-badge">MTN MoMo</span>
        <span class="payment-badge">Moov Money</span>
        <span class="payment-badge">Cash</span>
      </div>
    </div>
  </div>
</footer>
</div><!-- END mainSite -->

<!-- ============================================================ -->
<!-- ADMIN DASHBOARD -->
<!-- ============================================================ -->
<div class="admin-dashboard" id="adminDashboard">
  <!-- SIDEBAR -->
  <div class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-header">
      <div class="admin-sidebar-logo">E</div>
      <div>
        <div class="admin-sidebar-brand">
          Emmanuel Admin
          <small>Panel de gestion</small>
        </div>
      </div>
    </div>
    <div class="admin-nav">
      <div class="admin-nav-section">Principal</div>
      <div class="admin-nav-item active" onclick="showAdminSection('dashboard', this)">
        <i class="fas fa-chart-pie"></i> Tableau de bord
      </div>
      <div class="admin-nav-section">Catalogue</div>
      <div class="admin-nav-item" onclick="showAdminSection('produits', this)">
        <i class="fas fa-box-open"></i> Produits
      </div>
      <div class="admin-nav-item" onclick="showAdminSection('ajouter', this)">
        <i class="fas fa-plus-circle"></i> Ajouter produit
      </div>
      <div class="admin-nav-section">Marketing</div>
      <div class="admin-nav-item" onclick="showAdminSection('promos', this)">
        <i class="fas fa-tag"></i> Promotions
      </div>
      <div class="admin-nav-section">Paramètres</div>
      <div class="admin-nav-item" onclick="showAdminSection('whatsapp', this)">
        <i class="fab fa-whatsapp"></i> WhatsApp
      </div>
      <div class="admin-nav-item" onclick="showAdminSection('site', this)">
        <i class="fas fa-paint-brush"></i> Apparence site
      </div>
    </div>
    <button class="admin-logout-btn" onclick="logoutAdmin()">
      <i class="fas fa-right-from-bracket"></i> Se déconnecter
    </button>
  </div>

  <!-- CONTENT -->
  <div class="admin-content">
    <!-- TOPBAR -->
    <div class="admin-topbar">
      <div class="admin-page-title" id="adminPageTitle">Tableau de bord</div>
      <div class="admin-user">
        <span>Administrateur</span>
        <div class="admin-avatar">A</div>
        <button onclick="document.getElementById('adminSidebar').classList.toggle('open')" class="d-lg-none" style="background:none;border:none;font-size:1.2rem;cursor:pointer;"><i class="fas fa-bars"></i></button>
      </div>
    </div>

    <!-- DASHBOARD SECTION -->
    <div class="admin-section active" id="section-dashboard">
      <div class="admin-stats-grid">
        <div class="admin-stat-card">
          <div class="admin-stat-icon stat-icon-1"><i class="fas fa-box-open"></i></div>
          <div class="admin-stat-num" id="statProducts">8</div>
          <div class="admin-stat-label">Produits actifs</div>
          <div class="admin-stat-change change-up"><i class="fas fa-arrow-up"></i> +3 ce mois</div>
        </div>
        <div class="admin-stat-card">
          <div class="admin-stat-icon stat-icon-2"><i class="fas fa-tag"></i></div>
          <div class="admin-stat-num">4</div>
          <div class="admin-stat-label">Promotions actives</div>
          <div class="admin-stat-change change-up"><i class="fas fa-arrow-up"></i> Flash sale</div>
        </div>
        <div class="admin-stat-card">
          <div class="admin-stat-icon stat-icon-3"><i class="fab fa-whatsapp"></i></div>
          <div class="admin-stat-num" id="statClicks">127</div>
          <div class="admin-stat-label">Clics WhatsApp</div>
          <div class="admin-stat-change change-up"><i class="fas fa-arrow-up"></i> +18% semaine</div>
        </div>
        <div class="admin-stat-card">
          <div class="admin-stat-icon stat-icon-4"><i class="fas fa-users"></i></div>
          <div class="admin-stat-num">2.1K</div>
          <div class="admin-stat-label">Visites ce mois</div>
          <div class="admin-stat-change change-up"><i class="fas fa-arrow-up"></i> +24%</div>
        </div>
      </div>
      <!-- Quick actions -->
      <div class="row g-3">
        <div class="col-md-6">
          <div style="background:linear-gradient(135deg,#1A0A14,#2C1A2E);border-radius:16px;padding:24px;">
            <h5 style="color:white;font-family:'Playfair Display',serif;font-size:1.1rem;margin-bottom:16px;">Actions rapides</h5>
            <div style="display:flex;flex-direction:column;gap:10px;">
              <button class="btn-add-product" onclick="showAdminSection('ajouter', null)" style="width:fit-content;"><i class="fas fa-plus"></i> Nouveau produit</button>
              <button class="btn-add-product" onclick="showAdminSection('promos', null)" style="width:fit-content;background:linear-gradient(135deg,#FF4757,#FF6B81);"><i class="fas fa-bolt"></i> Créer une promo</button>
              <button class="btn-add-product" onclick="showAdminSection('whatsapp', null)" style="width:fit-content;background:linear-gradient(135deg,#25D366,#128C7E);"><i class="fab fa-whatsapp"></i> Config WhatsApp</button>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div style="background:white;border-radius:16px;padding:24px;border:1px solid rgba(0,0,0,0.05);">
            <h5 style="font-family:'Playfair Display',serif;font-size:1.1rem;margin-bottom:16px;">Dernières commandes WhatsApp</h5>
            <div id="recentOrders" style="font-size:0.8rem;color:#666;line-height:1.8;">
              <div>📦 Robe Bogolan Premium — il y a 2h</div>
              <div>👜 Sac Cuir Rose Gold — il y a 3h</div>
              <div><img src="img/logo Emma.jpeg" width="170" height="170" alt="Logo"> Pagne Wax 6 yards — il y a 5h</div>
              <div>👠 Escarpins Dorés — il y a 7h</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- PRODUITS SECTION -->
    <div class="admin-section" id="section-produits">
      <div class="admin-section-title">
        Gestion des Produits
        <button class="btn-add-product" onclick="showAdminSection('ajouter', null)"><i class="fas fa-plus"></i> Nouveau</button>
      </div>
      <div style="overflow-x:auto;">
        <table class="admin-table" id="adminProductTable">
          <thead>
            <tr>
              <th>Photo</th>
              <th>Nom du produit</th>
              <th>Catégorie</th>
              <th>Prix</th>
              <th>Stock</th>
              <th>Promo</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="adminProductBody">
            <!-- injected by JS -->
          </tbody>
        </table>
      </div>
    </div>

    <!-- AJOUTER PRODUIT -->
    <div class="admin-section" id="section-ajouter">
      <div class="admin-section-title">Ajouter / Modifier un Produit</div>
      <div class="admin-form-grid">
        <div>
          <label class="admin-form-label">Nom du produit</label>
          <input type="text" class="admin-form-input" id="pName" placeholder="Ex: Robe Bogolan Premium">
        </div>
        <div>
          <label class="admin-form-label">Catégorie</label>
          <select class="admin-form-select" id="pCat">
            <option value="Pagne">Pagne & Tissu</option>
            <option value="Sac">Sacs à Main</option>
            <option value="Chaussure">Chaussures</option>
            <option value="Robe">Robes</option>
            <option value="Accessoire">Accessoires</option>
            <option value="Tendance">Articles Tendance</option>
          </select>
        </div>
        <div>
          <label class="admin-form-label">Prix (FCFA)</label>
          <input type="number" class="admin-form-input" id="pPrice" placeholder="Ex: 25000">
        </div>
        <div>
          <label class="admin-form-label">Ancien prix (si promo)</label>
          <input type="number" class="admin-form-input" id="pOldPrice" placeholder="Ex: 35000">
        </div>
        <div>
          <label class="admin-form-label">Stock disponible</label>
          <input type="number" class="admin-form-input" id="pStock" placeholder="Ex: 10">
        </div>
        <div>
          <label class="admin-form-label">Badge</label>
          <select class="admin-form-select" id="pBadge">
            <option value="">Aucun</option>
            <option value="Nouveau">Nouveau</option>
            <option value="Promo">Promo</option>
            <option value="Tendance">Tendance</option>
          </select>
        </div>
        <div>
          <label class="admin-form-label">Emoji / Icône</label>
          <input type="text" class="admin-form-input" id="pEmoji" placeholder="Ex: 👗">
        </div>
        <div>
          <label class="admin-form-label">Couleur fond (classe)</label>
          <select class="admin-form-select" id="pBg">
            <option value="product-img-1">Doré chaud</option>
            <option value="product-img-2">Rose</option>
            <option value="product-img-3">Bleu</option>
            <option value="product-img-4">Vert</option>
            <option value="product-img-5">Rouge</option>
            <option value="product-img-6">Violet</option>
          </select>
        </div>
        <div class="admin-form-full">
          <label class="admin-form-label">Description</label>
          <textarea class="admin-form-textarea" id="pDesc" placeholder="Description détaillée du produit..."></textarea>
        </div>
      </div>
      <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap;">
        <button class="btn-save-admin" onclick="addProduct()"><i class="fas fa-save"></i> Enregistrer le produit</button>
        <button class="btn-add-product" style="background:rgba(0,0,0,0.07);color:#333;box-shadow:none;" onclick="clearProductForm()"><i class="fas fa-times"></i> Annuler</button>
      </div>
    </div>

    <!-- PROMOS SECTION -->
    <div class="admin-section" id="section-promos">
      <div class="admin-section-title">Gestion des Promotions</div>
      <div style="background:rgba(255,71,87,0.05);border:1px solid rgba(255,71,87,0.15);border-radius:14px;padding:20px;margin-bottom:24px;">
        <h5 style="color:#FF4757;font-size:0.9rem;font-weight:700;margin-bottom:14px;display:flex;align-items:center;gap:8px;"><i class="fas fa-bolt"></i> Créer une Flash Sale</h5>
        <div class="admin-form-grid">
          <div>
            <label class="admin-form-label">Titre de la promo</label>
            <input type="text" class="admin-form-input" id="promoTitle" placeholder="Ex: Soldes d'été -30%">
          </div>
          <div>
            <label class="admin-form-label">Durée (heures)</label>
            <input type="number" class="admin-form-input" id="promoDuration" placeholder="Ex: 24">
          </div>
          <div>
            <label class="admin-form-label">% de réduction</label>
            <input type="number" class="admin-form-input" id="promoPercent" placeholder="Ex: 30">
          </div>
          <div>
            <label class="admin-form-label">Catégorie concernée</label>
            <select class="admin-form-select" id="promoCategory">
              <option value="Tous">Toutes catégories</option>
              <option value="Pagne">Pagne</option>
              <option value="Sac">Sacs</option>
              <option value="Robe">Robes</option>
            </select>
          </div>
        </div>
        <button class="btn-save-admin" style="margin-top:14px;background:linear-gradient(135deg,#FF4757,#FF6B81);" onclick="savePromo()"><i class="fas fa-bolt"></i> Lancer la promotion</button>
      </div>
    </div>

    <!-- WHATSAPP CONFIG -->
    <div class="admin-section" id="section-whatsapp">
      <div class="admin-section-title">Configuration WhatsApp</div>
      <div class="wa-config-wrap">
        <h5><i class="fab fa-whatsapp"></i> Paramètres de contact WhatsApp</h5>
        <div class="admin-form-grid">
          <div>
            <label class="admin-form-label">Numéro WhatsApp</label>
            <input type="text" class="admin-form-input" id="waNumber" placeholder="Ex: +22990000000" value="+2290196001550">
          </div>
          <div>
            <label class="admin-form-label">Clics totaux</label>
            <input type="text" class="admin-form-input" value="127" readonly style="background:#e8f5e9;color:#25D366;font-weight:700;">
          </div>
          <div class="admin-form-full">
            <label class="admin-form-label">Message automatique</label>
            <textarea class="admin-form-textarea" id="waMessage" style="min-height:70px;">Bonjour, je souhaite commander cet article : {produit}. Pouvez-vous me donner plus d'informations ?</textarea>
          </div>
        </div>
        <button class="btn-save-admin" style="margin-top:14px;" onclick="saveWAConfig()"><i class="fas fa-save"></i> Sauvegarder</button>
      </div>
    </div>

    <!-- SITE CONFIG -->
    <div class="admin-section" id="section-site">
      <div class="admin-section-title">Apparence du Site</div>
      <div class="admin-form-grid">
        <div>
          <label class="admin-form-label">Nom du site</label>
          <input type="text" class="admin-form-input" value="Lysam SERVICES">
        </div>
        <div>
          <label class="admin-form-label">Couleur principale</label>
          <input type="color" class="admin-form-input" id="colorRose" value="#C96A89" style="height:42px;padding:4px 8px;" onchange="document.documentElement.style.setProperty('--rose-dark', this.value)">
        </div>
        <div>
          <label class="admin-form-label">Couleur dorée</label>
          <input type="color" class="admin-form-input" id="colorGold" value="#C9A96E" style="height:42px;padding:4px 8px;" onchange="document.documentElement.style.setProperty('--gold', this.value)">
        </div>
        <div>
          <label class="admin-form-label">Texte du bandeau promo</label>
          <input type="text" class="admin-form-input" id="promoBanner" placeholder="Texte du bandeau promo">
        </div>
        <div class="admin-form-full">
          <label class="admin-form-label">Texte Hero principal</label>
          <input type="text" class="admin-form-input" value="Découvrez l'élégance Féminine Africaine">
        </div>
      </div>
      <button class="btn-save-admin" style="margin-top:14px;" onclick="showToast('✅ Apparence sauvegardée !')"><i class="fas fa-paint-brush"></i> Sauvegarder l'apparence</button>
    </div>

  </div><!-- end admin-content -->
</div><!-- end admin-dashboard -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
// ============================================================
// DATA STORE
// ============================================================
let waNumber = '+2290196001550';
let waMessage = 'Bonjour, je souhaite commander cet article : {produit}. Pouvez-vous me donner plus d\'informations ?';
let waClickCount = 127;
let cartItems = [];
let cartTotal = 0;

let products = [
  { id: 1, name: 'Pagne Wax ', cat: 'Pagne', price: 18000, oldPrice: 24000, badge: 'Promo',  emoji: 'img/WhatsApp Image 2026-06-10 at 11.07.29 (1).jpeg', bg: 'product-img-1', stock: 15, desc: 'Pagne wax authentique 100% coton, impression premium' },
  { id: 2, name: 'Sac Cuir Rose Gold', cat: 'Sac', price: 32000, oldPrice: null, badge: 'Nouveau', emoji: 'img/WhatsApp Image 2026-06-10 at 11.07.29 (2).jpeg', bg: 'product-img-2', stock: 8, desc: 'Sac à main en cuir véritable, finition dorée' },
  { id: 3, name: 'Escarpins Bleus Nuit', cat: 'Chaussure', price: 22000, oldPrice: 28000, badge: 'Promo', emoji: 'img/WhatsApp Image 2026-06-10 at 11.07.29 (3).jpeg', bg: 'product-img-3', stock: 12, desc: 'Escarpins en cuir verni, talon 8cm' },
  { id: 4, name: 'Robe Bogolan Moderne', cat: 'Robe', price: 35000, oldPrice: null, badge: 'Nouveau', emoji: 'img/WhatsApp Image 2026-06-10 at 11.07.29.jpeg', bg: 'product-img-4', stock: 6, desc: 'Robe en tissu bogolan, coupe moderne et élégante' },
  { id: 5, name: 'Collier Doré Africain', cat: 'Accessoire', price: 8500, oldPrice: 12000, badge: 'Promo', emoji: 'img/WhatsApp Image 2026-06-10 at 11.07.32 (4).jpeg', bg: 'product-img-5', stock: 25, desc: 'Collier artisanal africain, perles et métal doré' },
  { id: 6, name: 'Robe Kente Soirée', cat: 'Tendance', price: 45000, oldPrice: null, badge: 'Nouveau', emoji: 'img/WhatsApp Image 2026-06-10 at 11.07.31.jpeg', bg: 'product-img-6', stock: 5, desc: 'Robe en tissu kente pour grandes occasions' },
  { id: 7, name: 'Sandales Compensées Or', cat: 'Chaussure', price: 16000, oldPrice: 20000, badge: 'Promo', emoji: 'img/WhatsApp Image 2026-06-10 at 11.07.32.jpeg', bg: 'product-img-7', stock: 10, desc: 'Sandales compensées dorées, très tendance' },
  { id: 8, name: 'Sac Raphia Naturel', cat: 'Sac', price: 14000, oldPrice: null, badge: 'Tendance', emoji: 'img/WhatsApp Image 2026-06-10 at 11.07.33.jpeg', bg: 'product-img-8', stock: 18, desc: 'Sac en raphia naturel, style boho chic' },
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
          <div class="product-img">
            <img src="${p.emoji}" alt="${p.name}">
          </div>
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

  grid.innerHTML = flashProds.map((p) => {
    const disc = p.oldPrice
      ? Math.round((1 - p.price / p.oldPrice) * 100)
      : 0;

    return `
      <div class="col-6 col-lg-3 reveal">
        <div class="flash-product-card">

          <div class="flash-product-img">
            <img src="${p.emoji}" alt="${p.name}">
          </div>

          <div style="position:absolute;top:12px;left:12px;background:linear-gradient(135deg,#FF4757,#FF6B81);color:white;border-radius:50px;padding:3px 10px;font-size:0.65rem;font-weight:700;">
            -${disc}%
          </div>

          <div class="flash-product-info">
            <div class="flash-product-name">${p.name}</div>

            <div class="flash-prices">
              <span class="flash-price">${formatPrice(p.price)}</span>
              ${p.oldPrice ? `<span class="flash-price-old">${formatPrice(p.oldPrice)}</span>` : ''}
            </div>

            <button class="btn-flash-order"
              onclick="openWhatsApp('${escHtml(p.name)}', event)">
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
    : 'Bonjour Emmanuel, je souhaite voir vos produits disponibles. Pouvez-vous m\'aider ?';

  const url = `https://wa.me/${num}?text=${encodeURIComponent(msg)}`;
  window.open(url, '_blank');
}

function checkoutWhatsApp() {
  if (!cartItems.length) { showToast('⚠️ Votre panier est vide'); return; }
  const list = cartItems.map(i => `- ${i.name}: ${formatPrice(i.price)}`).join('\n');
  const msg = `Bonjour, je souhaite commander les articles suivants :\n\n${list}\n\nTotal: ${formatPrice(cartTotal)}\n\nMerci !`;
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
  if (u === 'admin' && p === 'admin123') {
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
</script>
</body>
</html>
