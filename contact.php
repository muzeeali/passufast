<?php
  $page_title = 'Contact Us';
  require 'includes/config.php';

  // ─── Mail Handler ─────────────────────────────────────────────────
  $form_sent    = false;
  $form_success = false;
  $form_message = '';

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name    = strip_tags(trim($_POST['name'] ?? ''));
    $email   = strip_tags(trim($_POST['email'] ?? ''));
    $phone   = strip_tags(trim($_POST['phone'] ?? ''));
    $subject = strip_tags(trim($_POST['subject'] ?? ''));
    $message = strip_tags(trim($_POST['message'] ?? ''));

    $errors = [];
    if (empty($name)) {
      $errors[] = 'Please enter your name.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors[] = 'Please enter a valid email address.';
    }
    if (empty($subject)) {
      $errors[] = 'Please enter a subject.';
    }
    if (empty($message)) {
      $errors[] = 'Please enter your message.';
    }

    if (empty($errors)) {
      $to            = EMAIL;
      $email_subject = "Contact Form: {$subject}";
      $body          = "You have received a new message from your website contact form.\n\n";
      $body         .= "Name:    {$name}\n";
      $body         .= "Email:   {$email}\n";
      $body         .= "Phone:   {$phone}\n";
      $body         .= "Subject: {$subject}\n\n";
      $body         .= "Message:\n{$message}\n";

      $headers  = "From: " . SITE_NAME . " <" . EMAIL . ">\r\n";
      $headers .= "Reply-To: {$name} <{$email}>\r\n";
      $headers .= "MIME-Version: 1.0\r\n";
      $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
      $headers .= "X-Mailer: PHP/" . phpversion();

      if (mail($to, $email_subject, $body, $headers)) {
        $form_success = true;
        $form_message = 'Thank you for your message! We will get back to you shortly.';
      } else {
        $form_message = 'Sorry, there was a problem sending your message. Please try again later or call us directly on <a href="tel:' . PHONE_RAW . '">' . PHONE . '</a>.';
      }
    } else {
      $form_message = implode(' ', $errors);
    }
    $form_sent = true;
  }

  require 'includes/header.php';
?>

  <!-- ==========================================
       PAGE HERO
       ========================================== -->
  <section class="hero page-hero">
    <!-- Background image -->
    <div class="hero__carousel">
      <div class="hero__carousel-slide active">
        <img src="assets/images/contact1.webp" alt="Pass U Fast contact" fetchpriority="high" decoding="async" />
      </div>
    </div>
    <!-- Layer 2: Dark overlay for readability -->
    <div class="hero__overlay"></div>
    <div class="container">
      <div class="hero__content">
        <span class="section__label">Get in Touch</span>
        <h1 class="hero__headline">
          We'd love to hear from you
        </h1>
        <p class="hero__sub">
          Have a question, need advice, or ready to book? We're here to help.
        </p>
      </div>

    </div>
  </section>

  <!-- ==========================================
       CONTACT
       ========================================== -->
  <section class="section">
    <div class="container">
      <div class="contact__grid">

        <!-- ─── Form Column ─────────────────── -->
        <div class="reveal-left">
          <div class="contact__heading">
            <span class="section__label">Send a Message</span>
            <h2 class="section-heading__title">Drop us a line</h2>
            <p>Fill in the form and we'll get back to you as soon as possible.</p>
          </div>

          <?php if ($form_sent): ?>
            <div class="alert <?= $form_success ? 'alert--success' : 'alert--error' ?>">
              <?= $form_message ?>
            </div>
          <?php endif; ?>

          <form method="post" action="contact.php" class="contact-form">
            <div class="contact-form__group">
              <label for="name" class="contact-form__label">Full Name <span class="contact-form__required">*</span></label>
              <input type="text" id="name" name="name" class="contact-form__input" placeholder="Your name" required
                     value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" />
            </div>

            <div class="contact-form__group">
              <label for="email" class="contact-form__label">Email Address <span class="contact-form__required">*</span></label>
              <input type="email" id="email" name="email" class="contact-form__input" placeholder="your@email.com" required
                     value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
            </div>

            <div class="contact-form__group">
              <label for="phone" class="contact-form__label">Phone Number</label>
              <input type="tel" id="phone" name="phone" class="contact-form__input" placeholder="Optional"
                     value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" />
            </div>

            <div class="contact-form__group">
              <label for="subject" class="contact-form__label">Subject <span class="contact-form__required">*</span></label>
              <select id="subject" name="subject" class="contact-form__input contact-form__select" required>
                <option value="">— Please select —</option>
                <option value="General Enquiry" <?= ($_POST['subject'] ?? '') === 'General Enquiry' ? 'selected' : '' ?>>General Enquiry</option>
                <option value="Book a Lesson" <?= ($_POST['subject'] ?? '') === 'Book a Lesson' ? 'selected' : '' ?>>Book a Lesson</option>
                <option value="Intensive Course" <?= ($_POST['subject'] ?? '') === 'Intensive Course' ? 'selected' : '' ?>>Intensive Course</option>
                <option value="Pass Plus" <?= ($_POST['subject'] ?? '') === 'Pass Plus' ? 'selected' : '' ?>>Pass Plus</option>
                <option value="Refresher Lessons" <?= ($_POST['subject'] ?? '') === 'Refresher Lessons' ? 'selected' : '' ?>>Refresher Lessons</option>
                <option value="Other" <?= ($_POST['subject'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
              </select>
            </div>

            <div class="contact-form__group">
              <label for="message" class="contact-form__label">Message <span class="contact-form__required">*</span></label>
              <textarea id="message" name="message" class="contact-form__input contact-form__textarea" placeholder="How can we help you?" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
            </div>

            <button type="submit" name="contact_submit" class="btn btn-primary btn--lg contact-form__submit">
              <?= icon('mail') ?> Send Message
            </button>
          </form>
        </div>

        <!-- ─── Info Column ─────────────────── -->
        <div class="reveal-right">
          <div class="contact__heading">
            <span class="section__label">Contact Details</span>
            <h2 class="section-heading__title">Other ways to reach us</h2>
            <p>Prefer to call or email? Here's how to get in touch directly.</p>
          </div>

          <div class="contact-info">

            <div class="contact-info__card">
              <div class="contact-info__card-icon"><?= icon('phone') ?></div>
              <div>
                <h4>Call Us</h4>
                <p><a href="tel:<?= PHONE_RAW ?>"><?= PHONE ?></a></p>
              </div>
            </div>

            <div class="contact-info__card">
              <div class="contact-info__card-icon"><?= icon('mail') ?></div>
              <div>
                <h4>Email Us</h4>
                <p><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></p>
              </div>
            </div>

            <div class="contact-info__card">
              <div class="contact-info__card-icon"><?= icon('map-pin') ?></div>
              <div>
                <h4>Visit Us</h4>
                <p><?= ADDRESS ?></p>
              </div>
            </div>

            <div class="contact-info__card">
              <div class="contact-info__card-icon"><?= icon('map-pin') ?></div>
              <div>
                <h4>Areas Covered</h4>
                <p><?= implode(', ', $areas) ?></p>
              </div>
            </div>

            <div class="contact-info__card">
              <div class="contact-info__card-icon"><?= icon('clock') ?></div>
              <div>
                <h4>Opening Hours</h4>
                <p class="contact-info__card-note">Open 7 days a week</p>
                <div class="contact-info__hours">
                  <?php foreach ($hours as $day => $time): ?>
                    <div class="contact-info__hours-row">
                      <span><?= $day ?></span>
                      <span><?= $time ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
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
      <h2>Ready to start your driving journey?</h2>
      <p>Whether you're a complete beginner or looking to brush up, we have the perfect lesson for you.</p>
      <a href="tel:<?= PHONE_RAW ?>" class="btn btn-primary btn--lg">
        <?= icon('phone') ?> Call <?= PHONE ?>
      </a>
    </div>
  </section>

<?php require 'includes/footer.php'; ?>
