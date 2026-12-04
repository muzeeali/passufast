<?php
  $page_title = 'Our Driving Services';
  require 'includes/config.php';
  require 'includes/header.php';
?>

  <!-- ==========================================
       PAGE HERO
       ========================================== -->
  <section class="hero page-hero">
    <!-- Background image -->
    <div class="hero__carousel">
      <div class="hero__carousel-slide active">
        <img src="assets/images/services1.webp" alt="Pass U Fast driving services" fetchpriority="high" decoding="async" />
      </div>
    </div>
    <!-- Layer 2: Dark overlay for readability -->
    <div class="hero__overlay"></div>
    <div class="container">
      <div class="hero__content">
        <span class="section__label">What We Offer</span>
        <h1 class="hero__headline">
          Tailored tuition for every driver
        </h1>
        <p class="hero__sub">
          From complete beginners to qualified drivers — every session tailored to your skill level and goals.
        </p>
      </div>

    </div>
  </section>

  <!-- ==========================================
       NEW LEARNERS SECTION
       ========================================== -->
  <section class="section">
    <div class="container">
      <div class="section-heading reveal">
        <span class="badge-section badge-section--primary">For New Learners</span>
        <h2 class="section-heading__title">Starting from scratch?</h2>
        <p>We tailor our high quality lessons to each individual student, to help ensure you go from novice to competent driver in the shortest time possible.</p>
      </div>
      <div class="services__grid reveal-stagger">
        <?php $step = 1; foreach ($new_learner_services as $svc): ?>
        <div class="service-card">
          <span class="service-card__step"><?= $step++ ?></span>
          <div class="service-card__icon"><?= icon($svc['icon']) ?></div>
          <div class="service-card__title"><?= $svc['title'] ?></div>
          <div class="service-card__desc"><?= $svc['desc'] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ==========================================
       QUALIFIED DRIVERS SECTION
       ========================================== -->
  <section class="section section--alt section--qualified">
    <div class="container">
      <div class="section-heading reveal">
        <span class="badge-section badge-section--accent">For Qualified Drivers</span>
        <h2 class="section-heading__title">Already passed? Keep improving.</h2>
        <p>It's not always new drivers that come to us. Some recently passed drivers or existing drivers that have been off the road for a while might need some refresher lessons.</p>
      </div>
      <div class="services__grid reveal-stagger">
        <?php foreach ($qualified_driver_services as $svc): ?>
        <div class="service-card">
          <div class="service-card__icon"><?= icon($svc['icon']) ?></div>
          <div class="service-card__title"><?= $svc['title'] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ==========================================
       FAQ
       ========================================== -->
  <section class="section">
    <div class="container">
      <div class="services__header reveal">
        <span class="section__label">FAQ</span>
        <h2 class="section__title">Frequently asked questions</h2>
      </div>
      <div class="faq-list reveal-stagger">
        <?php foreach ($faqs as $faq): ?>
        <details class="faq-item">
          <summary class="faq-item__q">
            <span class="faq-item__q-text"><?= icon('help-circle') ?> <?= $faq['q'] ?></span>
          </summary>
          <div class="faq-item__a"><?= $faq['a'] ?></div>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ==========================================
       CTA
       ========================================== -->
  <section class="cta-final">
    <div class="cta-final__dots">
      <svg viewBox="0 0 800 400" preserveAspectRatio="xMidYMid slice" style="width:100%;height:100%;">
        <defs>
          <pattern id="dotGridCta" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
            <circle cx="20" cy="20" r="1.5" fill="#DCFCE7" opacity="0.2" />
          </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#dotGridCta)" />
      </svg>
    </div>
    <div class="cta-final__content reveal" style="position:relative;z-index:2;">
      <h2>Ready to start your driving journey?</h2>
      <p>Whether you're a complete beginner or looking to brush up, we have the perfect lesson for you.</p>
      <a href="tel:<?= PHONE_RAW ?>" class="btn btn-primary btn--lg">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="1em" height="1em"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg> Call <?= PHONE ?>
      </a>
    </div>
  </section>

<?php require 'includes/footer.php'; ?>
