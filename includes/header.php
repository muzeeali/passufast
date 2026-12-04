<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= isset($page_title) ? $page_title . ' · ' . SITE_NAME : SITE_NAME . ' · ' . SITE_TAGLINE ?></title>
  <meta name="description" content="<?= SITE_DESC ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
  <noscript>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
  </noscript>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="icon" type="image/webp" href="assets/images/logo-footer.webp" />
  <link rel="apple-touch-icon" href="assets/images/logo-footer.webp" />
</head>
<body>

  <!-- ==========================================
       NAVIGATION
       ========================================== -->
  <nav class="nav" id="navbar" role="navigation" aria-label="Main navigation">
    <div class="container">
      <a href="index.php" class="nav__logo">
        <img src="assets/images/logo-transparent.webp" alt="<?= SITE_NAME ?>" class="nav__logo-img" />
      </a>

      <button class="nav__toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>

      <div class="nav__links" id="navLinks">
        <a href="index.php" class="nav__link">Home</a>
        <a href="results.php" class="nav__link">Results</a>
        <a href="services.php" class="nav__link">Services</a>
        <a href="courses.php" class="nav__link">Courses</a>
        <a href="about.php" class="nav__link">About</a>
        <a href="contact.php" class="nav__link">Contact</a>
        <a href="test-loader.php" class="nav__link">Test Demo</a>
        <a href="contact.php" class="nav__link nav__cta-mobile btn btn-primary">Book Now</a>
      </div>
      <a href="contact.php" class="nav__link nav__cta btn btn-primary">Book Now</a>
    </div>
  </nav>
