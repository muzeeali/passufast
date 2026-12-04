  <!-- ==========================================
       FOOTER
       ========================================== -->
  <footer class="footer reveal">
    <div class="container">
      <div class="footer__col">
        <div class="footer__logo">
          <img src="assets/images/logo-footer.webp" alt="<?= SITE_NAME ?>" class="footer__logo-img" loading="lazy" decoding="async" />
        </div>
        <p class="footer__tagline">DVSA approved driving tuition covering Nottingham &amp; surrounding areas. Open 7 days a week. Free handouts and progress tracking with every lesson.</p>
      </div>
      <div class="footer__col">
        <h4>Quick Links</h4>
        <div class="footer__links">
          <a href="results.php">Results</a>
          <a href="services.php">Services</a>
          <a href="courses.php">Courses &amp; Pricing</a>
          <a href="about.php">About</a>
          <a href="test-loader.php">Driving Test Demo</a>
          <a href="contact.php">Contact</a>
        </div>
      </div>
      <div class="footer__col">
        <h4>Contact</h4>
        <div class="footer__links">
          <a href="tel:<?= PHONE_RAW ?>">📞 <?= PHONE ?></a>
          <a href="mailto:<?= EMAIL ?>">✉️ Email us</a>
          <span class="footer__address">📍 <?= ADDRESS ?></span>
        </div>
        <div class="footer__hours">
          <?php foreach ($hours as $day => $time): ?>
            <span><?= $day ?>: <?= $time ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="footer__bottom">
        <span>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</span>
      </div>
    </div>
  </footer>

  <!-- ==========================================
       WHATSAPP FLOATING BUTTON
       ========================================== -->
  <a href="https://wa.me/447539930786" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
    <?= icon('whatsapp') ?>
  </a>

  <!-- ==========================================
       JAVASCRIPT
       ========================================== -->
  <script src="js/main.js" defer></script>

</body>
</html>
