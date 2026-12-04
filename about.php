<?php
  $page_title = 'About Us';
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
        <img src="assets/images/about1.webp" alt="Pass U Fast driving instructor" fetchpriority="high" decoding="async" />
      </div>
    </div>
    <!-- Layer 2: Dark overlay for readability -->
    <div class="hero__overlay"></div>
    <div class="container">
      <div class="hero__content">
        <span class="section__label">About Us</span>
        <h1 class="hero__headline">
          Experienced and Qualified
        </h1>
        <p class="hero__sub">
          Over <?= INSTRUCTOR_EXP ?> of combined experience, hundreds of first-time passes, and a genuine passion for teaching.
        </p>
      </div>

    </div>
  </section>

  <!-- ==========================================
       INSTRUCTORS
       ========================================== -->
  <section class="section">
    <div class="container">
      <div class="services__header reveal">
        <span class="section__label">Meet the Team</span>
        <h2 class="section__title">Your driver</h2>
      </div>

      <div class="about__grid" style="margin-top:2.5rem;">
        <div class="about__image reveal-left">
          <img src="assets/images/instructor.webp" alt="Munawar Hussain — Driving Instructor" class="about__img" loading="lazy" decoding="async" />
        </div>
        <div class="about__text reveal-right">
          <span class="section__label">Driving Instructor | 3+ Years of Experience</span>
          <h3>Munawar Hussain</h3>
          <p>
            Munawar Hussain is a dedicated and professional driving instructor with over 3 years of teaching experience. He is passionate about helping learners become confident, safe and independent drivers.
          </p>
          <p>
            With a patient, friendly and supportive teaching approach, Munawar understands that every learner is different. He adapts his lessons to suit individual needs, creating a relaxed learning environment where students can develop their driving skills at their own pace.
          </p>
          <p>
            His focus is on building confidence, developing safe driving habits and preparing learners with the knowledge and skills they need to become responsible drivers.
          </p>
          <h4 style="margin-top:1.5rem;margin-bottom:0.75rem;">Experience &amp; Highlights</h4>
          <div class="about__checks">
            <span class="about__check"><?= icon('check') ?> 3+ Years of Teaching Experience</span>
            <span class="about__check"><?= icon('check') ?> Patient and Supportive Approach</span>
            <span class="about__check"><?= icon('check') ?> Focus on Safe and Confident Driving</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       OUR APPROACH
       ========================================== -->
  <section class="section about" id="approach">
    <div class="container">
      <div class="about__grid">
        <div class="about__image reveal-left">
          <img src="assets/images/img3.webp" alt="Pass U Fast learner on the road" class="about__img" loading="lazy" decoding="async" />
          <div class="about__badge">
            <span class="about__badge-icon"><?= icon('target') ?></span>
            <div class="about__badge-text">
              <strong>Structured</strong>
              <span>Every lesson builds on the last</span>
            </div>
          </div>
        </div>
        <div class="about__text reveal-right">
          <span class="section__label">Our Approach</span>
          <h3>How we teach</h3>
          <p>
            We want you to gain from each lesson — either by more knowledge or a better practical standard,
            or even better, both! Our approach is structured yet flexible, adapting to how you learn best.
          </p>
          <p>
            Every session is tailored to your skill level and confidence, so you're never rushed and never held back.
            You'll always know what we're working on, why we're working on it, and how far you've come — with a
            progress card to track every lesson and free handouts to support your learning between sessions.
          </p>
          <div class="about__checks">
            <span class="about__check"><?= icon('thumbs-up') ?> Relaxed but professional teaching style</span>
            <span class="about__check"><?= icon('layers') ?> Each lesson builds on the last</span>
            <span class="about__check"><?= icon('file-text') ?> Free handouts on all subjects</span>
            <span class="about__check"><?= icon('target') ?> Progress card to track every lesson</span>
          </div>
          <div style="margin-top:1.5rem;">
            <a href="contact.php" class="btn btn-primary" style="background:#FFFFFF;color:var(--primary);border:none;">
              Book a Lesson →
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       WHY CHOOSE US
       ========================================== -->
  <section class="section">
    <div class="container reveal">
      <div class="services__header">
        <span class="section__label">Why Choose Pass U Fast</span>
        <h2 class="section__title">What sets us apart</h2>
      </div>
      <div class="grid-auto feature-check-grid reveal-stagger">
        <span class="feature-check">
          <?= icon('shield') ?> DVSA Approved Instructor
        </span>
        <span class="feature-check">
          <?= icon('clock') ?> <?= INSTRUCTOR_EXP ?> Combined Experience
        </span>
        <span class="feature-check">
          <?= icon('star') ?> Hundreds of First-Time Passes
        </span>
        <span class="feature-check">
          <?= icon('file-text') ?> Free Handouts &amp; Progress Card
        </span>
        <span class="feature-check">
          <?= icon('sliders') ?> Early Morning &amp; Evening Slots
        </span>
        <span class="feature-check">
          <?= icon('cube') ?> Manual &amp; Automatic Options
        </span>
        <span class="feature-check">
          <?= icon('award') ?> Institute of Advanced Motorists
        </span>
        <span class="feature-check">
          <?= icon('map-pin') ?> Covering Nottingham &amp; surrounding areas
        </span>
      </div>
    </div>
  </section>

  <!-- ==========================================
       USEFUL INFO
       ========================================== -->
  <section class="section section--alt">
    <div class="container reveal">
      <div class="services__header">
        <span class="section__label">Useful Information</span>
        <h2 class="section__title">Helpful resources for learners</h2>
        <p class="section__desc">
          Whether you're preparing for your theory test, practical test, or just starting out — these resources will help.
        </p>
      </div>
      <div class="grid-auto reveal-stagger" style="margin-top:2rem;">
        <?php foreach ($useful_links as $link): ?>
        <?php $host = preg_replace('/^www\./', '', parse_url($link['url'], PHP_URL_HOST)); ?>
        <a href="<?= $link['url'] ?>" target="_blank" rel="noopener" class="link-card">
          <span class="link-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          </span>
          <span class="link-card__body">
            <span class="link-card__title"><?= $link['title'] ?></span>
            <span class="link-card__domain"><?= $host ?></span>
          </span>
          <span class="link-card__arrow">↗</span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php require 'includes/footer.php'; ?>
