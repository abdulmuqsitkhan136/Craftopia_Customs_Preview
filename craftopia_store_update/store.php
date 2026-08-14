<?php require_once 'auth/config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shop All Products | Craftopia Customs</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css">

<link rel="icon" href="./pic/favicon-logo.png" type="image/png" sizes="512x512">
<link rel="icon" type="image/png" sizes="32x32" href="./pic/favicon-logo.png">
<link rel="icon" type="image/png" sizes="16x16" href="./pic/favicon-logo.png">
<link rel="apple-touch-icon" sizes="180x180" href="./pic/favicon-logo.png">
<link rel="icon" sizes="192x192" href="./pic/favicon-logo.png">
<link rel="icon" sizes="512x512" href="./pic/favicon-logo.png">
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

    <a href="index.php" class="logo">
      <img src="pic/pic.png" alt="Craftopia Customs" class="logo-img" onerror="this.style.display='none'">
    </a>

    <nav class="nav-links" id="navLinks">
      <a href="index.php">Home</a>
      <a href="store.php" class="active">Products</a>
      <a href="index.php#about">About Us</a>
      <a href="gangsheet.php">Customize Now</a>
      <a href="index.php#services">Services</a>
      <a href="#builder-cta" class="btn btn-lime nav-mobile-cta">Order Now</a>
    </nav>
    <div class="nav-backdrop" id="navBackdrop"></div>

    <div class="nav-icons">
      <div class="user-menu">
<?php if (isset($_SESSION['user_id'])): ?>
    <?php
        $fullName  = $_SESSION['user_name'] ?? '';
        $firstName = trim(explode(' ', $fullName)[0] ?? '');
        if ($firstName === '') { $firstName = 'User'; }
        $firstName = ucfirst(strtolower($firstName));
    ?>
  <div class="user-name-pill" id="userMenuToggle"><span><?php echo htmlspecialchars($firstName); ?></span></div>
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

      <a href="#cart" class="cart-link" aria-label="Cart">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1.5"/><circle cx="19" cy="21" r="1.5"/><path d="M2.5 3h2l2.7 12.6a2 2 0 002 1.6h8.9a2 2 0 002-1.6L21 8H6"/></svg>
        <span class="cart-count">0</span>
      </a>
      <a href="gangsheet.php" class="btn btn-lime btn-sm quote-btn">Get a Quote</a>
    </div>
  </div>
</header>

<main id="top">

  <!-- STORE HERO -->
  <section class="store-hero">
    <div class="wrap">
      <span class="eyebrow" style="color:var(--lime)">Full Catalogue</span>
      <h1>Shop Custom Apparel By Industry Or Product Type</h1>
      <p>Every garment we carry, organized the way you shop — by industry, or browse the full product department list. Every product ships from one of our two trusted blank-apparel suppliers and can be printed or embroidered with your logo.</p>

      <div class="store-search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        <input type="text" id="storeSearch" placeholder="Search products… e.g. hoodie, hi-vis, polo, apron">
      </div>
    </div>
  </section>

  <!-- MAIN SHOPPING BUTTONS -->
  <section class="store-buttons">
    <div class="wrap">
      <div class="btn-row" id="mainButtonRow"></div>
    </div>
  </section>

  <!-- DEPARTMENT CHIPS (shown under "More" / full Store view) -->
  <section class="store-depts" id="deptSection">
    <div class="wrap">
      <div class="section-head">
        <div>
          <span class="eyebrow">Store &amp; More</span>
          <h2 id="deptHeading">Browse All 15 Product Departments</h2>
        </div>
        <p>Already know what garment you need? Jump straight to its department.</p>
      </div>
      <div class="dept-chip-row" id="deptChipRow"></div>
    </div>
  </section>

  <!-- AUDIENCE FILTER + RESULTS -->
  <section class="store-results">
    <div class="wrap">
      <div class="results-toolbar">
        <div class="active-filter" id="activeFilterLabel">All Products</div>
        <div class="audience-pills" id="audienceRow"></div>
      </div>

      <div class="results-count" id="resultsCount"></div>

      <div class="store-grid" id="storeGrid"></div>
      <div class="store-empty" id="storeEmpty" style="display:none">
        No products match this filter yet — try clearing the search or picking a different category.
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section>
    <div class="wrap">
      <div class="cta-band" id="builder-cta">
        <div>
          <h2>Don't See The Exact Blank You Need?</h2>
          <p>We work with two major suppliers and can source almost any garment. Tell us the product and quantity and we'll quote it.</p>
        </div>
        <div class="cta-btns">
          <a href="gangsheet.php" class="btn btn-primary">Start A Custom Order</a>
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
        <a href="index.php#services">Custom T-Shirt Printing</a>
        <a href="index.php#services">Embroidery</a>
        <a href="index.php#services">DTF Printing</a>
        <a href="index.php#services">Company Uniforms</a>
        <a href="index.php#services">Safety Vest Printing</a>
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

<div class="modal-bg" id="authModalBg">
<div class="modal auth-modal">
    <div class="auth-tabs">
        <button class="auth-tab active" data-tab="login">Sign In</button>
        <button class="auth-tab" data-tab="signup">Sign Up</button>
        <button class="auth-modal-close" id="authModalClose">&times;</button>
    </div>
    <div class="auth-scroll">
        <form id="loginForm" class="auth-form active">
            <h2>Welcome Back </h2>
            <p class="auth-subtitle">Sign in to continue</p>
            <p class="auth-error" id="loginError"></p>
            <input type="email" name="email" placeholder="Email Address" required>
            <div class="password-box">
                <input type="password" name="password" placeholder="Password" id="loginPassword" required>
                <button type="button" class="toggle-password" data-target="loginPassword"><i class="fa-regular fa-eye"></i></button>
            </div>
            <div class="auth-options">
                <label class="remember"><input type="checkbox" name="remember"><span>Remember Me</span></label>
                <a href="auth/forgot-password.php">Forgot Password?</a>
            </div>
            <button type="submit" class="btn btn-lime btn-block">Sign In</button>
            <p class="switch-text">Don't have an account? <a href="#" class="switch-link" data-tab="signup">Sign Up</a></p>
        </form>

        <form id="signupForm" class="auth-form">
            <h2>Create Account</h2>
            <p class="auth-subtitle">Create your free account</p>
            <p class="auth-error" id="signupError"></p>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <div class="password-box">
                <input type="password" name="password" placeholder="Password" id="signupPassword" required>
                <button type="button" class="toggle-password" data-target="signupPassword"><i class="fa-regular fa-eye"></i></button>
            </div>
            <div class="password-box">
                <input type="password" name="confirm_password" placeholder="Confirm Password" id="signupConfirmPassword" required>
                <button type="button" class="toggle-password" data-target="signupConfirmPassword"><i class="fa-regular fa-eye"></i></button>
            </div>
            <label class="terms"><input type="checkbox" required><span>I agree to the <a href="#">Terms & Conditions</a></span></label>
            <button type="submit" class="btn btn-lime btn-block">Create Account</button>
            <p class="switch-text">Already have an account? <a href="#" class="switch-link" data-tab="login">Sign In</a></p>
        </form>
    </div>
</div>
</div>

<script src="js/script.js"></script>
<script src="js/products-data.js"></script>
<script src="js/store.js"></script>
</body>
</html>
