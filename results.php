<?php
  $page_title = 'Our Results &amp; Success Stories';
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
        <img src="assets/images/results1.webp" alt="Pass U Fast results and success" fetchpriority="high" decoding="async" />
      </div>
    </div>
    <!-- Layer 2: Dark overlay for readability -->
    <div class="hero__overlay"></div>
    <div class="container">
      <div class="hero__content">
        <span class="section__label">Our Track Record</span>
        <h1 class="hero__headline">
          Results that speak for themselves
        </h1>
        <p class="hero__sub">
          First-time pass rates well above the regional average. Every student matters.
        </p>
      </div>

    </div>
  </section>

  <!-- ==========================================
       KEY STATS
       ========================================== -->
  <section class="section">
    <div class="container">
      <div class="services__header reveal">
        <span class="section__label">Our Track Record</span>
        <h2 class="section__title">Numbers that speak for themselves</h2>
        <p class="section__desc">
          We take learning to drive very seriously. Our pass rates are well above the regional average, and we're proud of every student who succeeds with us.
        </p>
      </div>
      <div class="metrics__grid metrics__grid--auto">
        <?php foreach ($success_stats as $stat): ?>
        <?php
          $n = preg_replace('/[^0-9.]/', '', $stat['number']);
          $suffix = preg_replace('/[0-9.]/', '', $stat['number']);
          $decimals = strpos($n, '.') !== false ? 1 : 0;
        ?>
        <div class="metric-card reveal">
          <span class="metric-card__icon"><?= icon($stat['icon']) ?></span>
          <div class="metric-card__number" data-count="<?= $n ?>" data-decimals="<?= $decimals ?>" data-suffix="<?= $suffix ?>"><?= $stat['number'] ?></div>
          <div class="metric-card__label"><?= $stat['label'] ?></div>
          <div class="stat-desc"><?= $stat['desc'] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ==========================================
       RECENT PASSES
       ========================================== -->
  <section class="section section--alt section--green">
    <div class="container">
      <div class="services__header reveal">
        <span class="section__label">Latest Achievements</span>
        <h2 class="section__title">Recent successful passes</h2>
        <p class="section__desc">
          Every pass is a celebration. Here are some of our most recent successful learners.
        </p>
      </div>
      <div class="grid-auto reveal-stagger" style="gap:1.25rem;">
        <?php foreach ($recent_passes as $pass): ?>
        <div class="pass-card">
          <div class="pass-card__avatar"><?= substr($pass['name'], 0, 1) ?></div>
          <div>
            <div class="pass-card__name"><?= $pass['name'] ?></div>
            <div class="pass-card__meta"><?= $pass['type'] ?> — <?= $pass['date'] ?></div>
          </div>
          <span class="pass-card__badge">Passed</span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ==========================================
       TESTIMONIALS
       ========================================== -->
  <section class="section testimonials">
    <div class="container">
      <div class="testimonials__header reveal">
        <span class="section__label">Testimonials</span>
        <h2 class="section__title">What our learners say</h2>
        <p class="section__desc">
          Real reviews from real students who passed with us.
        </p>
      </div>
      <div class="testimonials__grid reveal-stagger">
        <?php foreach ($testimonials as $t): ?>
        <div class="testimonial-card">
          <div class="testimonial-card__stars">
            <?php for ($i = 0; $i < $t['stars']; $i++): ?>
              <?= icon('star') ?>
            <?php endfor; ?>
          </div>
          <p class="testimonial-card__text"><?= $t['text'] ?></p>
          <div class="testimonial-card__author">
            <div class="testimonial-card__avatar"><?= $t['initials'] ?></div>
            <div>
              <div class="testimonial-card__name"><?= $t['name'] ?></div>
              <div class="testimonial-card__title"><?= $t['date'] ?></div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ==========================================
       ACHIEVEMENTS & AWARDS
       ========================================== -->
  <!-- <section class="section">
    <div class="container reveal">
      <div class="services__header">
        <span class="section__label">Recognition</span>
        <h2 class="section__title">Awards &amp; achievements</h2>
      </div>
      <div class="grid-auto" style="gap:1.5rem;">
        <div class="award-card reveal-pop">
          <div class="award-card__icon">🏆</div>
          <h4>Institute of Advanced Motorists</h4>
          <p>Achieved a 1st within the I.A.M.</p>
        </div>
        <div class="award-card reveal-pop">
          <div class="award-card__icon">⭐</div>
          <h4>TMP Business Awards 2018</h4>
          <p>Nominated and shortlisted</p>
        </div>
        <div class="award-card reveal-pop">
          <div class="award-card__icon">🎓</div>
          <h4>500+ Learners &amp; Counting</h4>
          <p>Hundreds of first-time passes</p>
        </div>
      </div>
    </div>
  </section> -->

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
      <h2>Be our next success story</h2>
      <p>Join hundreds of learners who passed with us. Book your first lesson today.</p>
      <a href="tel:<?= PHONE_RAW ?>" class="btn btn-primary btn--lg">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="1em" height="1em"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg> Call <?= PHONE ?>
      </a>
    </div>
  </section>

<?php require 'includes/footer.php'; ?>
