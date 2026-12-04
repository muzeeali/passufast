<?php
  $page_title = 'Our Driving Courses &amp; Pricing';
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
        <img src="assets/images/courses1.webp" alt="Pass U Fast driving courses" fetchpriority="high" decoding="async" />
      </div>
    </div>
    <!-- Layer 2: Dark overlay for readability -->
    <div class="hero__overlay"></div>
    <div class="container">
      <div class="hero__content">
        <span class="section__label">Pricing &amp; Courses</span>
        <h1 class="hero__headline">
          Choose the right package for you
        </h1>
        <p class="hero__sub">
          Transparent pricing, DVSA approved instruction, and free pick-up — no hidden fees.
        </p>
      </div>

    </div>
  </section>

  <!-- ==========================================
       PRICING TABLE
       ========================================== -->
  <section class="section">
    <div class="container">
      <div class="services__header reveal">
        <span class="section__label">Our Courses</span>
        <h2 class="section__title">Transparent pricing, no surprises</h2>
        <p class="section__desc">
          All courses include DVSA approved instruction, pick-up from your location, and free cancellation.
        </p>
      </div>
      <div class="table-wrap table-wrap--courses reveal">
        <table class="course-table">
          <thead>
            <tr>
              <th>Course</th>
              <th>Duration</th>
              <th>Details</th>
              <th>Price</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($courses as $course): ?>
            <tr>
              <td>
                <strong><?= $course['name'] ?></strong>
                <?php if ($course['badge']): ?>
                  <span class="badge-pill <?= $course['badge_class'] ?>"><?= $course['badge'] ?></span>
                <?php endif; ?>
              </td>
              <td><?= $course['duration'] ?></td>
              <td><?= $course['details'] ?></td>
              <td class="price"><?= $course['price'] ?></td>
              <td><a href="index.php#contact" class="btn-sm"><?= $course['btn_text'] ?></a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="table-footnote">
        Free handouts provided on all subjects &middot; Progress card included &middot; No hidden fees
      </div>
    </div>
  </section>

  <!-- ==========================================
       PACKAGES WITH BOOKS
       ========================================== -->
  <section class="section section--alt">
    <div class="container reveal">
      <div class="services__header">
        <span class="section__label">Bundle &amp; Save</span>
        <h2 class="section__title">Packages with study materials</h2>
        <p class="section__desc">
          Add the official DVSA books and downloadable learning package to any course and save.
        </p>
      </div>
      <div class="services__grid services__grid--bundles">
        <div class="service-card bundle-card bundle-pop reveal-pop">
          <div class="service-card__icon"><?= icon('star') ?></div>
          <div class="service-card__title">10hr + Books Package</div>
          <div class="service-card__desc">10 hours tuition plus books and downloadable learning package — everything you need to get started.</div>
          <div class="bundle-card__price">£395</div>
        </div>
        <div class="service-card bundle-card bundle-pop reveal-pop">
          <div class="service-card__icon"><?= icon('star') ?></div>
          <div class="service-card__title">20hr + Books Package</div>
          <div class="service-card__desc">20 hours tuition with books and downloadable materials. Our most popular bundle for serious learners.</div>
          <div class="bundle-card__price">£750</div>
        </div>
        <div class="service-card bundle-card--featured bundle-pop reveal-pop">
          <div class="service-card__icon"><?= icon('award') ?></div>
          <div class="service-card__title">Complete Package</div>
          <div class="service-card__desc">35 hours tuition, official DVSA books, and one practical test fee included — everything you need from first lesson to test day.</div>
          <div class="bundle-card__price bundle-card__price--featured">£1,400</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       INTENSIVE COURSES INFO
       ========================================== -->
  <section class="section">
    <div class="container reveal">
      <div class="about__grid">
        <div class="intensive-panel">
          <span class="section__label">Fast Track</span>
          <h2 class="section-heading__title">Intensive Driving Courses</h2>
          <p class="about__text-p">
            For those who'd like to pass fast without compromising on quality. Our intensive courses 
            are tailored to your previous experience — whether you're a complete beginner or partly trained.
          </p>
          <ul class="check-list">
            <li><?= icon('check') ?> Bespoke to your experience level</li>
            <li><?= icon('check') ?> DVSA approved instructor</li>
            <li><?= icon('check') ?> Non-refundable deposit required</li>
            <li><?= icon('check') ?> DVSA test booking fee included</li>
          </ul>
          <a href="index.php#contact" class="btn btn-primary" style="margin-top:1.5rem;background:#FFFFFF;color:var(--primary);border:none;">Enquire About Intensive</a>
        </div>
        <div>
          <span class="section__label">Also Available</span>
          <h2 class="section-heading__title">Additional Services</h2>
          <div class="sidebar-grid">
            <div class="info-card">
              <div class="info-card__icon"><?= icon('book-open') ?></div>
              <div>
                <strong class="info-card__title">Books &amp; Downloadable Package</strong>
                <p class="info-card__desc">Official study materials — £38</p>
              </div>
            </div>
            <div class="info-card">
              <div class="info-card__icon"><?= icon('file-text') ?></div>
              <div>
                <strong class="info-card__title">Theory Test Support</strong>
                <p class="info-card__desc">Full theory and hazard perception preparation</p>
              </div>
            </div>
            <div class="info-card">
              <div class="info-card__icon"><?= icon('map-pin') ?></div>
              <div>
                <strong class="info-card__title">Test Day Hire</strong>
                <p class="info-card__desc">3 hours — warm-up drive + test car hire — £110</p>
              </div>
            </div>
          </div>
        </div>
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
      <h2>Not sure which course is right?</h2>
      <p>Get in touch and we'll help you choose the perfect package based on your experience and goals.</p>
      <a href="tel:<?= PHONE_RAW ?>" class="btn btn-primary btn--lg">
        <?= icon('phone') ?> Call <?= PHONE ?>
      </a>
    </div>
  </section>

<?php require 'includes/footer.php'; ?>
