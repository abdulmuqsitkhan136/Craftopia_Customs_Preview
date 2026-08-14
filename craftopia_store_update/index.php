<?php require_once 'auth/config.php'; ?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Craftopia Customs | Custom Apparel, DTF Printing & Embroidery in Edmonton</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css">
<!-- =========================
     FAVICON (All Browsers & Devices)
========================= -->

<!-- Standard favicon -->
<link rel="icon" href="./pic/favicon-logo.png" type="image/png" sizes="512x512">

<!-- 32x32 -->
<link rel="icon" type="image/png" sizes="32x32" href="./pic/favicon-logo.png">

<!-- 16x16 -->
<link rel="icon" type="image/png" sizes="16x16" href="./pic/favicon-logo.png">

<!-- Apple iPhone/iPad -->
<link rel="apple-touch-icon" sizes="180x180" href="./pic/favicon-logo.png">

<!-- Android -->
<link rel="icon" sizes="192x192" href="./pic/favicon-logo.png">
<link rel="icon" sizes="512x512" href="./pic/favicon-logo.png">

<!-- Theme -->
<meta name="theme-color" content="#B6E511">
<meta name="msapplication-TileColor" content="#B6E511">
</head>
<body>

<div class="announce">
  <div class="announce-track">
    <span class="announce-item">FREE LOCAL PICKUP IN EDMONTON</span>
    <span class="announce-sep">|</span>
    <span class="announce-item">NO MINIMUM ON GANG SHEETS</span>
    <span class="announce-sep">|</span>
    <span class="announce-item">BULK DISCOUNTS FOR TEAMS & BUSINESSES</span>
    <span class="announce-sep">|</span>
    <span class="announce-item">FREE LOCAL PICKUP IN EDMONTON</span>
    <span class="announce-sep">|</span>
    <span class="announce-item">NO MINIMUM ON GANG SHEETS</span>
    <span class="announce-sep">|</span>
    <span class="announce-item">BULK DISCOUNTS FOR TEAMS & BUSINESSES</span>
    <span class="announce-sep">|</span>
  </div>
</div>
<header>
  <div class="nav">
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
      <svg class="icon-burger" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
      <svg class="icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>

    <a href="#top" class="logo">
      <!-- Apna logo yahan lagayen: neeche src me apni logo image ka path/URL daal dein -->
      <img src="pic/pic.png" alt="Craftopia Customs" class="logo-img" onerror="this.style.display='none'">
    </a>

    <nav class="nav-links" id="navLinks">
      <a href="index.php">Home</a>
      <a href="store.php">Products</a>
      <a href="#about">About Us</a>
<a href="gangsheet.php" >
    Customize Now
</a>
      <a href="#services">Services</a>
      <a href="#builder" class="btn btn-lime nav-mobile-cta">Order Now</a>
    </nav>
    <div class="nav-backdrop" id="navBackdrop"></div>

    <div class="nav-icons">

      <div class="nav-icons">
  <!-- 👇 Naya User Icon + Dropdown -->
 <div class="user-menu">

<?php if (isset($_SESSION['user_id'])): ?>

    <?php
        // Show only the first name in the header pill, even if the
        // full name was saved during signup (e.g. "Muhammad Imran Khan" -> "Muhammad").
        $fullName  = $_SESSION['user_name'] ?? '';
        $firstName = trim(explode(' ', $fullName)[0] ?? '');
        if ($firstName === '') {
            $firstName = 'User';
        }
            $firstName = ucfirst(strtolower($firstName));

    ?>

  <div class="user-name-pill" id="userMenuToggle">
    <span><?php echo htmlspecialchars($firstName); ?></span>
</div>

    <div class="user-dropdown">
        <a href="auth/logout.php" class="user-drop-link">Logout</a>
    </div>

<?php else: ?>

    <button class="icon-btn user-toggle" id="openAuthModal" aria-label="Account">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
        </svg>
    </button>

    <div class="user-dropdown">
        <a href="#" class="user-drop-link" data-open-tab="login">Sign In</a>
        <a href="#" class="user-drop-link" data-open-tab="signup">Sign Up</a>
    </div>

<?php endif; ?>

</div>

</div>
      
      <a href="#cart" class="cart-link" aria-label="Cart">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1.5"/><circle cx="19" cy="21" r="1.5"/><path d="M2.5 3h2l2.7 12.6a2 2 0 002 1.6h8.9a2 2 0 002-1.6L21 8H6"/></svg>
        <span class="cart-count">0</span>
      </a>
      <a href="#builder" class="btn btn-lime btn-sm quote-btn">Get a Quote</a>
    </div>
  </div>
  <div class="cat-strip">
    <div class="cat-track" id="catTrack"></div>
  </div>
</header>

<main id="top">

<!-- VIDEO CAROUSEL -->
<section class="vcarousel">
  <div class="vcarousel-track" id="vcarouselTrack">

    <div class="vcarousel-slide active">
      <video class="vcarousel-video" muted loop playsinline poster="./pic/gang sheet builder pic.png">
        <source src="./pic/video1.mp4" type="video/mp4">
      </video>
      <div class="vcarousel-caption">
        <span class="eyebrow">DTF Printing</span>
        <h3>Watch Your Design Come To Life</h3>
      </div>
    </div>

    <div class="vcarousel-slide">
      <video class="vcarousel-video" muted loop playsinline poster="./pic/gang sheet builder pic.png">
        <source src="./pic/video2.mp4" type="video/mp4">
      </video>
      <div class="vcarousel-caption">
        <span class="eyebrow">Embroidery</span>
        <h3>Premium Stitch Quality</h3>
      </div>
    </div>

    <div class="vcarousel-slide">
      <video class="vcarousel-video" muted loop playsinline poster="./pic/gang sheet builder pic.png">
        <source src="./pic/video3.mp4" type="video/mp4">
      </video>
      <div class="vcarousel-caption">
        <span class="eyebrow">Uniforms</span>
        <h3>Built For Your Team</h3>
      </div>
    </div>

  </div>

  <button class="vcarousel-arrow prev" id="vcPrev" aria-label="Previous video">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
  </button>
  <button class="vcarousel-arrow next" id="vcNext" aria-label="Next video">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
  </button>

  <div class="vcarousel-dots" id="vcDots"></div>
</section>


  <!-- HERO -->
  <section class="hero" style="padding:0">
    <div class="wrap">
      <div class="hero-grid">
        <div class="hero-copy">
          <span class="eyebrow">Edmonton · DTF · Embroidery · Uniforms</span>
          <h1>High Quality Custom Apparel For Your Business</h1>
          <p>Easily design your prints and elevate your brand. Custom T-shirts, hoodies, uniforms, hats and gang sheets — printed locally in Edmonton, no big minimums.</p>
          <div class="hero-btns">
            <a href="#builder" class="btn btn-lime">Start Your Design</a>
            <a href="#categories" class="btn btn-outline-white">View Our Portfolio</a>
          </div>
        </div>
      </div>
    </div>
   <div class="hero-visual">
  <span class="hero-tag">5-Piece Minimum</span>
  <img src="pic/hero3.png" alt="DTF Transfers" class="hero-image">
</div>
  </section>

  <!-- PROMO TILES -->
<div class="promo-row">

    <div class="promo-tile">

        <div class="ptxt">
            <h3>100+ T-Shirts from $6.99 ea</h3>
            <p>Heavy cotton tees, one-side print, regular size design.</p>
            <a href="#builder" class="btn btn-outline btn-sm">Start Your Design</a>
        </div>

        <div class="picon">
            <img src="./pic/promo tile t-shirt.jpg" alt="Custom T-Shirts">
        </div>

    </div>

    <div class="promo-tile">

        <div class="ptxt">
            <h3>Custom Uniforms & Drinkware</h3>
            <p>Create your own team apparel, mugs and tumblers.</p>
            <a href="#builder" class="btn btn-outline btn-sm">Start Your Design</a>
        </div>

        <div class="picon">
            <img src="./pic/promo tile mug.jpg" alt="Custom Uniforms">
        </div>

    </div>

</div>

<div class="icon-strip">
  <div class="icon-item">
    <i class="fa-solid fa-truck-fast ic"></i>
    <div><h5>Fast Turnaround</h5><p>Local Edmonton production</p></div>
  </div>
  <div class="icon-item">
    <i class="fa-solid fa-shield-halved ic"></i>
    <div><h5>Secure Payment</h5><p>Your payment is protected</p></div>
  </div>
  <div class="icon-item">
    <i class="fa-solid fa-tags ic"></i>
    <div><h5>5-Piece Minimum</h5><p>Small runs, no big minimums</p></div>
  </div>
  <div class="icon-item">
    <i class="fa-solid fa-box-open ic"></i>
    <div><h5>Order Tracking</h5><p>Follow your order status</p></div>
  </div>
</div>

  <!-- CATEGORY TILES -->
  <section id="categories">
    <div class="wrap">
      <div class="section-head">
        <div>
          <span class="eyebrow">Shop By Industry</span>
          <h2>Trending Category</h2>
        </div>
        <p>Pick your category to see apparel curated for how your team works.</p>
      </div>
      <div class="tile-grid" id="tileGrid"></div>
    </div>
  </section>

  <!-- FEATURED PRODUCTS -->
  <section style="background:var(--bg-alt);padding-top:70px;padding-bottom:70px">
    <div class="wrap">
      <div class="section-head">
        <div>
          <span class="eyebrow">DTF &amp; UV DTF</span>
          <h2>Gang Sheets &amp; Transfers</h2>
        </div>
        <p>Build your own sheet, upload a ready file, or order a transfer by size.</p>
      </div>
      <div class="prod-grid" id="dtfGrid"></div>
    </div>
  </section>

  <!-- EXPRESS YOUR STYLE -->
<section id="services">
  <div class="wrap">
    <div class="express-band">
      <div>
        <span class="eyebrow">Why Craftopia</span>
        <h2>Express Your Style, Your Way</h2>
        <p>Customize your favourite brands on T-shirts, hoodies, sweatshirts, polos and more. From DTF prints to personalized aprons, hats and safety apparel — you design it, we print it in Edmonton.</p>
        <a href="#builder" class="btn btn-primary">Shop Featured Categories</a>
      </div>

      <div class="express-visual">
        <div class="sq">
          <img src="pic/pic3.png.jpg" alt="Custom T-Shirt">
        </div>

        <div class="sq">
          <img src="pic/pic4.png.jpg" alt="Custom Hoodie">
        </div>
 <div class="sq">
          <img src="pic/pic5.png" alt="Custom Hoodie">
        </div>
       
      </div>

    </div>
  </div>
</section>

<!-- HOW TO DESIGN VIDEO -->
<section id="how-to">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow">Watch &amp; Learn</span>
      <h2>See How Easy It Is To Design Your Shirt</h2>
      <p>Watch a quick walkthrough of the Gang Sheet Builder — upload your art, arrange it on the sheet, and get print-ready designs in minutes.</p>
    </div>
    <div class="video-frame">
      <video controls playsinline poster="./pic/gang sheet builder pic.png">
        <source src="./pic/gang sheet builder video.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>
    <div class="video-cta">
      <a href="#builder" class="btn btn-lime">Try The Builder Now</a>
    </div>
  </div>
</section>

  <!-- HOW IT WORKS -->
  <section>
    <div class="wrap">
      <div class="section-head center">
        <span class="eyebrow">Process</span>
        <h2>Ordering Custom Apparel Has Never Been Easier</h2>
      </div>
      <div class="steps" id="stepsGrid"></div>
    </div>
  </section>

  <!-- PRICING -->
  <section id="about" style="padding-top:0">
    <div class="wrap">
      <div class="pricing-wrap">
        <div class="pricing-left">
          <span class="eyebrow">Pricing</span>
          <h2 style="margin-top:14px;font-size:26px">Affordable Custom Apparel Printing</h2>
          <p style="color:var(--gray);margin-top:12px;font-size:14px">Every order is customized to your needs. Pricing depends on:</p>
          <ul class="price-list">
            <li>Garment type</li>
            <li>Quantity ordered</li>
            <li>Decoration method — DTF or embroidery</li>
            <li>Print size and number of locations</li>
          </ul>
        </div>
        <div class="pricing-right">
          <h3>Need uniforms for your team?</h3>
          <p>Ask about bulk pricing for businesses, schools, sports teams, construction companies and organizations.</p>
          <a href="#builder" class="btn btn-lime">Request Bulk Pricing</a>
          <p style="font-size:12px;color:#888;margin-top:14px">Minimum order: 5 pieces</p>
        </div>
      </div>
    </div>
  </section>

  <!-- REVIEWS -->
  <section style="background:var(--bg-alt)">
    <div class="wrap">
      <div class="section-head center">
        <span class="eyebrow">Reviews</span>
        <h2>Trusted by Businesses Across Edmonton</h2>
      </div>
      <div class="rev-grid" id="revGrid"></div>
    </div>
  </section>

  <!-- CTA -->
  <section>
    <div class="wrap">
      <div class="cta-band">
        <div>
          <h2>Ready to Create Professional Custom Apparel?</h2>
          <p>From business uniforms and embroidered polos to printed hoodies and branded workwear — Craftopia Customs is your trusted local partner in Edmonton.</p>
        </div>
        <div class="cta-btns">
          <a href="#builder" class="btn btn-primary">Get a Free Quote</a>
          <a href="tel:5877780189" class="btn btn-outline">Call Our Shop</a>
        </div>
      </div>
    </div>
  </section>

</main>

<footer>
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <div class="foot-logo">CRAFTOPIA<span style="color:var(--lime)">.</span></div>
        <p>Edmonton's custom apparel studio for T-shirt printing, embroidery, DTF printing, business uniforms, branded workwear, safety apparel, hoodies, hats and promotional clothing.</p>
      </div>
      <div>
        <h5>Services</h5>
        <a href="#">Custom T-Shirt Printing</a>
        <a href="#">Embroidery</a>
        <a href="#">DTF Printing</a>
        <a href="#">Company Uniforms</a>
        <a href="#">Safety Vest Printing</a>
      </div>
      <div>
        <h5>Areas We Serve</h5>
        <a href="#">Edmonton</a>
        <a href="#">Sherwood Park</a>
        <a href="#">St. Albert</a>
        <a href="#">Leduc</a>
        <a href="#">Spruce Grove</a>
      </div>
      <div>
        <h5>Contact</h5>
        <p>14827 123 Ave NW<br>Edmonton, Alberta</p>
        <p>587-778-0189</p>
        <p>craftopiacustoms5@gmail.com</p>
        <p>Instagram: @craftopia.customs</p>
      </div>
    </div>
    <div class="foot-bottom">
      <span>© 2026 Craftopia Customs. All rights reserved.</span>
      <span>Where Creativity Comes to Life Through Custom Apparel.</span>
    </div>
  </div>
</footer>

<!-- ORDER MODAL -->
<div class="modal-bg" id="modalBg">
  <div class="modal">
    <div class="check">✓</div>
    <h3>Gang Sheet Added to Order</h3>
    <p>Our team will generate print-ready, full-resolution files from your uploaded designs and follow up to confirm before printing.</p>
    <div class="msum" id="modalSummary"></div>
    <button class="btn btn-primary btn-block" id="modalClose">Continue</button>
  </div>
</div>



<div class="modal-bg" id="capModalBg">
  <div class="modal">
    <div class="check">!</div>
    <h3>Cap Size Limit</h3>
    <p>Maximum design size for caps is <b>2.5 inch max</b>. Please keep your artwork within this size for the best print result.</p>
    <div style="display:flex;gap:10px">
      <button class="btn btn-outline btn-block" id="capModalClose">Cancel</button>
      <button class="btn btn-primary btn-block" id="capModalOk">OK, Continue</button>
    </div>
  </div>
</div>
<div class="modal-bg" id="authModalBg">
<div class="modal auth-modal">

    <!-- Tabs -->
    <div class="auth-tabs">
        <button class="auth-tab active" data-tab="login">Sign In</button>
        <button class="auth-tab" data-tab="signup">Sign Up</button>
        <button class="auth-modal-close" id="authModalClose">&times;</button>
    </div>

    <div class="auth-scroll">

        <!-- ================= LOGIN ================= -->

        <form id="loginForm" class="auth-form active">

            <h2>Welcome Back </h2>
            <p class="auth-subtitle">Sign in to continue</p>

            <p class="auth-error" id="loginError"></p>

          
            <input
                type="email"
                name="email"
                placeholder="Email Address"
                required>

            <div class="password-box">

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    id="loginPassword"
                    required>

                <button
                    type="button"
                    class="toggle-password"
                    data-target="loginPassword">

                    <i class="fa-regular fa-eye"></i>

                </button>

            </div>

            <div class="auth-options">

                <label class="remember">

                    <input type="checkbox" name="remember">

                    <span>Remember Me</span>

                </label>

                <a href="auth/forgot-password.php">
                    Forgot Password?
                </a>

            </div>

            <button
                type="submit"
                class="btn btn-lime btn-block">

                Sign In

            </button>

            <p class="switch-text">

                Don't have an account?

                <a href="#" class="switch-link" data-tab="signup">

                    Sign Up

                </a>

            </p>

        </form>

        <!-- ================= SIGNUP ================= -->

        <form id="signupForm" class="auth-form">

            <h2>Create Account</h2>

            <p class="auth-subtitle">
                Create your free account
            </p>

            <p class="auth-error" id="signupError"></p>

          
            <input
                type="text"
                name="name"
                placeholder="Full Name"
                required>

            <input
                type="text"
                name="username"
                placeholder="Username"
                required>

            <input
                type="email"
                name="email"
                placeholder="Email Address"
                required>

            <div class="password-box">

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    id="signupPassword"
                    required>

                <button
                    type="button"
                    class="toggle-password"
                    data-target="signupPassword">

                    <i class="fa-regular fa-eye"></i>

                </button>

            </div>

            <div class="password-box">

                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm Password"
                    id="signupConfirmPassword"
                    required>

                <button
                    type="button"
                    class="toggle-password"
                    data-target="signupConfirmPassword">

                    <i class="fa-regular fa-eye"></i>

                </button>

            </div>

            <label class="terms">

                <input type="checkbox" required>

                <span>

                    I agree to the

                    <a href="#">Terms & Conditions</a>

                </span>

            </label>

            <button
                type="submit"
                class="btn btn-lime btn-block">

                Create Account

            </button>

            <p class="switch-text">

                Already have an account?

                <a href="#" class="switch-link" data-tab="login">

                    Sign In

                </a>

            </p>

        </form>

    </div>

</div>
</div>
<script src="js/script.js"></script>
</body>
</html>