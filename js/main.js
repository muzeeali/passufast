(function () {
  'use strict';

  // --- Mobile nav toggle ---
  const toggle = document.getElementById('navToggle');
  const links = document.getElementById('navLinks');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      const open = links.classList.toggle('open');
      toggle.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open);
    });
    // Close on link click
    links.querySelectorAll('.nav__link').forEach(function (link) {
      link.addEventListener('click', function () {
        links.classList.remove('open');
        toggle.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // --- Navbar scroll shadow ---
  const navbar = document.getElementById('navbar');
  if (navbar) {
    window.addEventListener(
      'scroll',
      function () {
        if (window.scrollY > 20) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      },
      { passive: true }
    );
  }

  // --- Intersection Observer for reveal animations ---
  const revealElements = document.querySelectorAll('.reveal, .reveal-stagger, .reveal-left, .reveal-right, .reveal-pop');
  if (revealElements.length) {
    const observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
          }
        });
      },
      {
        threshold: 0.1,
        rootMargin: '0px 0px -40px 0px',
      }
    );
    revealElements.forEach(function (el) {
      observer.observe(el);
    });
  }

  // --- Active nav link highlighting ---
  const navLinksAll = document.querySelectorAll('.nav__link:not(.btn)');
  if (navLinksAll.length) {
    const sections = [];
    navLinksAll.forEach(function (link) {
      const href = link.getAttribute('href');
      if (href && href.startsWith('#')) {
        const target = document.getElementById(href.slice(1));
        if (target) sections.push({ el: target, link: link });
      }
    });
  if (sections.length) {
      window.addEventListener(
        'scroll',
        function () {
          const scrollY = window.scrollY + 120;
          let current = sections[0].el;
          sections.forEach(function (s) {
            if (scrollY >= s.el.offsetTop) {
              current = s.el;
            }
          });
          sections.forEach(function (s) {
            s.link.classList.toggle('active', s.el === current);
          });
        },
        { passive: true }
      );
    }
  }

  // --- Hero headline typing ---
  (function initHeroHeadlineTyping() {
    var headlines = document.querySelectorAll('.hero__headline');
    if (!headlines.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    headlines.forEach(function (headline) {
      var finalMarkup = headline.innerHTML.trim();
      var finalText = headline.textContent.trim();
      if (!finalText) return;

      headline.classList.add('is-typing');
      headline.setAttribute('aria-label', finalText);
      headline.textContent = '';

      var index = 0;
      var speed = Math.min(42, Math.max(22, Math.round(1400 / finalText.length)));
      function typeNextCharacter() {
        headline.textContent = finalText.slice(0, index + 1);
        index += 1;
        if (index < finalText.length) {
          window.setTimeout(typeNextCharacter, speed);
        } else {
          headline.innerHTML = finalMarkup;
          headline.classList.remove('is-typing');
          headline.removeAttribute('aria-label');
        }
      }
      typeNextCharacter();
    });
  })();

  // --- Number count-up animation ---
  (function initCounters() {
    var els = document.querySelectorAll('[data-count]');
    if (!els.length) return;
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          observer.unobserve(entry.target);
          var el = entry.target;
          var target = parseFloat(el.getAttribute('data-count'));
          var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
          var suffix = el.getAttribute('data-suffix') || '';
          var duration = 2500;
          var start = null;
          function step(ts) {
            if (start === null) start = ts;
            var progress = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = (target * eased).toFixed(decimals) + suffix;
            if (progress < 1) requestAnimationFrame(step);
          }
          requestAnimationFrame(step);
        });
      },
      { threshold: 0.4 }
    );
    els.forEach(function (el) {
      observer.observe(el);
    });
  })();

  // --- Driving test demo ---
  (function initDrivingTestDemo() {
    var stage = document.getElementById('testStage');
    var status = document.getElementById('testStatus');
    var result = document.getElementById('testResult');
    var replay = document.getElementById('replayTest');
    var motion = document.getElementById('carMotion');
    if (!stage || !status || !result || !replay || !motion) return;

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var timer;

    function setRunning() {
      window.clearTimeout(timer);
      stage.classList.add('is-running');
      result.classList.remove('is-visible');
      status.innerHTML = '<span class="test-loader__status-dot" aria-hidden="true"></span> Checking control';
      if (!reduceMotion) {
        timer = window.setTimeout(function () {
          stage.classList.remove('is-running');
          result.classList.add('is-visible');
          status.innerHTML = '<span class="test-loader__status-dot" aria-hidden="true"></span> Test passed';
        }, 6800);
      } else {
        result.classList.add('is-visible');
        status.innerHTML = '<span class="test-loader__status-dot" aria-hidden="true"></span> Test passed';
      }
    }

    replay.addEventListener('click', function () {
      if (typeof motion.beginElement === 'function' && !reduceMotion) {
        motion.beginElement();
      }
      setRunning();
    });

    if (reduceMotion) {
      stage.classList.add('is-reduced-motion');
      result.classList.add('is-visible');
      status.innerHTML = '<span class="test-loader__status-dot" aria-hidden="true"></span> Test passed';
    } else {
      motion.beginElement();
      setRunning();
    }
  })();

})();
