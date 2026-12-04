<?php require 'includes/config.php'; ?>
<?php require 'includes/header.php'; ?>

  <!-- ==========================================
       HERO
       ========================================== -->
  <section class="hero" id="hero">
    <!-- Background image -->
    <div class="hero__carousel">
      <div class="hero__carousel-slide active">
        <img src="assets/images/home1.webp" alt="Pass U Fast driving lesson" fetchpriority="high" decoding="async" />
      </div>
    </div>
    <!-- Layer 2: Dark overlay for readability -->
    <div class="hero__overlay"></div>
    <div class="container">
      <div class="hero__content">
        <div class="hero__badges">
          <span class="hero__badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            DVSA Approved
          </span>
          <span class="hero__badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Intensive Courses
          </span>
          <span class="hero__badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            5-Star Rated
          </span>
        </div>

        <h1 class="hero__headline">
          Pass your test with <em>confidence</em>. Local, trusted, DVSA approved.
        </h1>
        <p class="hero__sub">
          DVSA approved instructor with flexible lessons and intensive courses to get you test-ready.
        </p>

        <div class="hero__actions">
          <a href="#contact" class="btn btn-primary">Book Your First Lesson</a>
          <span class="hero__phone">
            <?= icon('phone') ?>
            <a href="tel:<?= PHONE_RAW ?>"><?= PHONE ?></a>
          </span>
        </div>
      </div>


    </div>
  </section>

  <!-- ==========================================
       METRICS
       ========================================== -->
  <section class="section metrics" id="metrics">
    <div class="container">
      <div class="services__header reveal">
        <span class="section__label">Our Results</span>
        <h2 class="section__title">Proven success, lesson after lesson</h2>
        <p class="section__desc">
          We're proud of our track record. Here's what we've achieved with our students.
        </p>
      </div>
      <div class="metrics__grid reveal-stagger">
        <div class="metric-card">
          <span class="metric-card__icon"><?= icon('award') ?></span>
          <div class="metric-card__number" data-count="85" data-suffix="%+"><?= PASS_RATE ?></div>
          <div class="metric-card__label">Pass Rate — First Time</div>
        </div>
        <div class="metric-card">
          <span class="metric-card__icon"><?= icon('star') ?></span>
          <div class="metric-card__number" data-count="4.9" data-decimals="1"><?= AVG_RATING ?></div>
          <div class="metric-card__label">Average Star Rating</div>
        </div>
        <div class="metric-card">
          <span class="metric-card__icon"><?= icon('users') ?></span>
          <div class="metric-card__number" data-count="500" data-suffix="+"><?= LEARNERS ?></div>
          <div class="metric-card__label">Happy Learners</div>
        </div>
      </div>
      <div class="reveal" style="text-align:center;margin-top:2rem;">
        <a href="results.php" class="btn btn-primary" style="background:transparent;color:var(--primary);border:2px solid var(--primary);">
          View Full Results &amp; Success Stories →
        </a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       EVERYTHING YOU NEED (integrations-style grid)
       ========================================== -->
  <section class="section integrations" id="resources">
    <div class="container">
      <div class="integrations__header reveal">
        <span class="section__label">Everything You Need</span>
        <h2 class="section__title">Resources &amp; tools to help you pass</h2>
        <p class="section__desc">
          Every lesson includes free learning materials, progress tracking, and full support — so you're never studying alone.
        </p>
      </div>

      <div class="integrations__grid reveal-stagger">
        <div class="integration-card">
          <div class="integration-card__icon"><?= icon('award') ?></div>
          <span class="integration-card__label">DVSA Approved</span>
        </div>
        <div class="integration-card">
          <div class="integration-card__icon"><?= icon('file-text') ?></div>
          <span class="integration-card__label">Progress Cards</span>
        </div>
        <div class="integration-card">
          <div class="integration-card__icon"><?= icon('book-open') ?></div>
          <span class="integration-card__label">Free Handouts</span>
        </div>
        <div class="integration-card">
          <div class="integration-card__icon"><?= icon('clock') ?></div>
          <span class="integration-card__label">Flexible Hours</span>
        </div>
        <div class="integration-card">
          <div class="integration-card__icon"><?= icon('sliders') ?></div>
          <span class="integration-card__label">Manual &amp; Auto</span>
        </div>
        <div class="integration-card">
          <div class="integration-card__icon"><?= icon('map-pin') ?></div>
          <span class="integration-card__label">Free Pick-up</span>
        </div>
        <div class="integration-card">
          <div class="integration-card__icon"><?= icon('target') ?></div>
          <span class="integration-card__label">Mock Tests</span>
        </div>
        <div class="integration-card">
          <div class="integration-card__icon"><?= icon('star') ?></div>
          <span class="integration-card__label">5-Star Rated</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SERVICES
       ========================================== -->
  <section class="section services" id="services">
    <div class="container">
      <div class="services__header reveal">
        <span class="section__label">What We Offer</span>
        <h2 class="section__title">Tailored tuition for every driver</h2>
        <p class="section__desc">
          From complete beginners to experienced drivers looking to brush up — we tailor every session to your skill level, confidence, and schedule.
        </p>
      </div>

      <div class="services__subtitle reveal">For New Learners</div>
      <div class="services__grid reveal-stagger">
        <?php for ($i = 0; $i < min(4, count($new_learner_services)); $i++): $svc = $new_learner_services[$i]; ?>
        <div class="service-card">
          <div class="service-card__icon"><?= icon($svc['icon']) ?></div>
          <div class="service-card__title"><?= $svc['title'] ?></div>
          <div class="service-card__desc"><?= $svc['desc'] ?></div>
        </div>
        <?php endfor; ?>
      </div>

      <div style="text-align:center;margin-top:2rem;" class="reveal">
        <a href="services.php" class="btn btn-primary" style="background:transparent;color:var(--primary);border:2px solid var(--primary);">
          View All Services →
        </a>
      </div>

      <div class="services__subtitle reveal" style="margin-top:3rem;">For Qualified Drivers</div>
      <div class="services__grid reveal-stagger">
        <?php for ($i = 0; $i < min(4, count($qualified_driver_services)); $i++): $svc = $qualified_driver_services[$i]; ?>
        <div class="service-card">
          <div class="service-card__icon"><?= icon($svc['icon']) ?></div>
          <div class="service-card__title"><?= $svc['title'] ?></div>
          <div class="service-card__desc"><?= $svc['desc'] ?></div>
        </div>
        <?php endfor; ?>
      </div>
    </div>
  </section>

  <!-- ==========================================
       COURSES / PRICING TABLE
       ========================================== -->
  <section class="section courses" id="courses">
    <div class="container">
      <div class="courses__header reveal">
        <span class="section__label">Pricing &amp; Courses</span>
        <h2 class="section__title">Choose the right package</h2>
        <p class="section__desc">
          Transparent pricing with no hidden fees. All courses include DVSA approved instruction, pick-up, and free cancellation.
        </p>
      </div>

      <div class="table-wrap reveal">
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
            <tr class="<?= $course['badge_class'] ? 'course-row--popular' : '' ?>">
              <td>
                <strong><?= $course['name'] ?></strong>
                <?php if ($course['badge']): ?>
                  <span class="badge-pill <?= $course['badge_class'] ?>"><?= $course['badge'] ?></span>
                <?php endif; ?>
              </td>
              <td><?= $course['duration'] ?></td>
              <td><?= $course['details'] ?></td>
              <td class="price"><?= $course['price'] ?></td>
              <td><a href="#contact" class="btn-sm"><?= $course['btn_text'] ?></a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div style="text-align:center;margin-top:1.25rem;font-size:0.8125rem;color:var(--neutral);opacity:0.6;">
        Free handouts provided on all subjects &middot; Progress card included &middot; No hidden fees
      </div>
      <div class="reveal" style="text-align:center;margin-top:1.5rem;">
        <a href="courses.php" class="btn btn-primary" style="background:transparent;color:var(--primary);border:2px solid var(--primary);">
          View All Courses &amp; Pricing →
        </a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       ABOUT (zig-zag)
       ========================================== -->
  <section class="section about" id="about">
    <div class="container">
      <div class="about__grid">
        <div class="about__image reveal-left">
          <img src="assets/images/img1.webp" alt="<?= SITE_NAME ?> instructor guiding a learner" class="about__img" loading="lazy" decoding="async" />
          <div class="about__badge">
            <span class="about__badge-icon"><?= icon('award') ?></span>
            <div class="about__badge-text">
              <strong><?= INSTRUCTOR_EXP ?></strong>
              <span>Teaching Experience</span>
            </div>
          </div>
        </div>
        <div class="about__text reveal-right">
          <span class="section__label">About Your Instructor</span>
          <h3>Experienced and Qualified</h3>
          <p>
            <?= SITE_NAME ?> is built around one belief: learning to drive should be structured, stress-free, and built on trust. With over <?= INSTRUCTOR_EXP ?> of experience and a genuine passion for teaching, our fully DVSA approved instructor provides calm, clear guidance every step of the way.
          </p>
          <p class="about__p-mobile-hide">
            We are proud to be recognised for high-quality tuition, with hundreds of first-time passes to our name. We cover manual and automatic transmissions, offer flexible scheduling including early mornings, evenings, and weekends, and provide free handouts and a progress card so you can track every lesson. Whether you're a complete beginner, partly trained, or looking to refresh your skills — we'll get you test-ready.
          </p>
          <div class="about__checks">
            <span class="about__check"><?= icon('check') ?> DVSA Approved Instructor</span>
            <span class="about__check"><?= icon('check') ?> Hundreds of First-Time Passes</span>
            <span class="about__check"><?= icon('check') ?> Early Morning &amp; Evening Slots</span>
            <span class="about__check"><?= icon('check') ?> Manual &amp; Automatic Options</span>
          </div>
          <div style="margin-top:1.5rem;">
            <a href="about.php" class="btn btn-primary" style="background:#FFFFFF;color:var(--primary);border:none;">
              Meet Your Instructor →
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       AREAS COVERED & OPENING HOURS
       ========================================== -->
  <section class="section areas" id="areas">
    <div class="container">
      <div class="areas__header reveal">
        <span class="section__label">Areas Covered</span>
        <h2 class="section__title">Serving drivers across the region</h2>
        <p class="section__desc">
          We provide driving lessons in the following locations. If your area isn't listed, get in touch — we may still be able to help.
        </p>
      </div>
      <div class="areas__grid reveal-stagger">
        <div class="area-card">
          <h3><?= icon('map-pin') ?> Locations We Cover</h3>
          <ul style="display: block !important; ">
            
            <li><?= icon('map-pin') ?> Nottingham &amp; surrounding areas</li>
            
          </ul>
        </div>
        <div class="area-card">
          <h3><?= icon('clock') ?> Opening Hours</h3>
          <div class="hours-list">
            <?php foreach ($hours as $day => $time): ?>
            <div class="hours-row"><span class="day"><?= $day ?></span><span class="time"><?= $time ?></span></div>
            <?php endforeach; ?>
          </div>
          <p class="hours-note">These hours apply to our physical office only. Registering or applying through this website is a 24-hour service — book anytime, day or night.</p>
        </div>
        <div class="area-note">
          Don't see your area? Call <a href="tel:<?= PHONE_RAW ?>" style="color:var(--secondary);font-weight:600;"><?= PHONE ?></a> or email <a href="mailto:<?= EMAIL ?>" style="color:var(--secondary);font-weight:600;"><?= EMAIL ?></a> and we'll do our best to accommodate you.
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       TESTIMONIALS
       ========================================== -->
  <section class="section testimonials" id="testimonials">
    <div class="container">
      <div class="testimonials__header reveal">
        <span class="section__label">Testimonials</span>
        <h2 class="section__title">What our learners say</h2>
        <p class="section__desc" style="text-align:center;">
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
       RECENT PASSES (transactions-style table)
       ========================================== -->
  <section class="section recent-passes" id="recent-passes">
    <div class="container">
      <div class="recent-passes__header reveal">
        <span class="section__label">Recent Success</span>
        <h2 class="section__title">Latest first-time passes</h2>
        <p class="section__desc">
          Every pass is a celebration. Here are some of our most recent success stories from learners who passed with us.
        </p>
      </div>
      <div class="table-wrap reveal">
        <table class="passes-table">
          <thead>
            <tr>
              <th>Student</th>
              <th>Date</th>
              <th>Result</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent_passes as $rp): ?>
            <tr>
              <td>
                <div class="passes-table__name"><?= $rp['name'] ?></div>
              </td>
              <td class="passes-table__date"><?= $rp['date'] ?></td>
              <td><span class="passes-table__badge"><?= icon('check') ?> <?= $rp['type'] ?></span></td>
              <td class="passes-table__arrow"><?= icon('thumbs-up') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="reveal" style="text-align:center;margin-top:1.5rem;">
        <a href="results.php" class="btn btn-primary" style="background:transparent;color:var(--primary);border:2px solid var(--primary);">
          View All Results &amp; Success Stories →
        </a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       FINAL CTA
       ========================================== -->
  <section class="cta-final" id="contact">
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
    <div class="cta-final__content reveal">
      <h2>Ready to get on the road?</h2>
      <p>
        Book your first lesson today and start your journey to passing with confidence. We offer early morning, daytime, evening, and weekend slots to fit around your schedule.
      </p>
      <a href="tel:<?= PHONE_RAW ?>" class="btn btn-primary" style="font-size:1.125rem;padding:16px 40px;">
        <?= icon('phone') ?>
        Call <?= PHONE ?>
      </a>
    </div>
  </section>

<?php require 'includes/footer.php'; ?>
