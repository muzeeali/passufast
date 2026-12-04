<?php
  $page_title = 'Driving Test Demo';
  require 'includes/config.php';
  require 'includes/header.php';
?>

  <main class="test-loader-page">
    <section class="test-loader section">
      <div class="container">
        <div class="test-loader__intro reveal">
          <span class="section__label">Practical Test Preview</span>
          <h1 class="section__title">Watch the car pass the L-shaped manoeuvre</h1>
          <p class="section__desc">A quick visual preview of the calm, controlled approach we practise before test day.</p>
        </div>

        <div class="test-loader__card reveal">
          <div class="test-loader__topline">
            <div>
              <span class="test-loader__eyebrow">Mock test in progress</span>
              <h2>L-shaped driving test</h2>
            </div>
            <span class="test-loader__status" id="testStatus" aria-live="polite">
              <span class="test-loader__status-dot" aria-hidden="true"></span>
              Checking control
            </span>
          </div>

          <div class="test-loader__stage" id="testStage">
            <div class="test-loader__course-label test-loader__course-label--start">Start</div>
            <div class="test-loader__course-label test-loader__course-label--finish">Finish</div>
            <svg class="test-loader__map" viewBox="0 0 900 440" role="img" aria-label="A car travelling around an L-shaped driving test route">
              <defs>
                <linearGradient id="courseGradient" x1="0" y1="0" x2="1" y2="0">
                  <stop offset="0" stop-color="#86efac" />
                  <stop offset="1" stop-color="#16a34a" />
                </linearGradient>
                <filter id="carShadow" x="-30%" y="-30%" width="160%" height="160%">
                  <feDropShadow dx="0" dy="8" stdDeviation="7" flood-color="#052e16" flood-opacity=".22" />
                </filter>
                <path id="testRoute" d="M 110 350 H 510 V 105 H 785" />
              </defs>

              <path class="test-loader__road" d="M 110 350 H 510 V 105 H 785" />
              <path class="test-loader__road-edge" d="M 110 350 H 510 V 105 H 785" />
              <path class="test-loader__route" d="M 110 350 H 510 V 105 H 785" pathLength="1" />

              <g class="test-loader__cones" aria-hidden="true">
                <circle cx="110" cy="350" r="9" /><circle cx="510" cy="350" r="9" />
                <circle cx="510" cy="105" r="9" /><circle cx="785" cy="105" r="9" />
              </g>

              <g class="test-loader__car" filter="url(#carShadow)">
                <g transform="translate(-34 -22)">
                  <rect x="2" y="14" width="68" height="34" rx="12" fill="#16a34a" />
                  <path d="M18 14 27 3h21l11 11Z" fill="#22c55e" />
                  <path d="m29 7-6 7h13V7Zm11 0v7h14l-7-7Z" fill="#dcfce7" opacity=".9" />
                  <rect x="0" y="23" width="5" height="10" rx="2.5" fill="#fef08a" />
                  <rect x="65" y="23" width="5" height="10" rx="2.5" fill="#fecaca" />
                  <circle cx="18" cy="49" r="8" fill="#111827" /><circle cx="55" cy="49" r="8" fill="#111827" />
                  <circle cx="18" cy="49" r="3" fill="#d1d5db" /><circle cx="55" cy="49" r="3" fill="#d1d5db" />
                </g>
                <animateMotion id="carMotion" dur="6.8s" begin="indefinite" fill="freeze" rotate="auto">
                  <mpath href="#testRoute" />
                </animateMotion>
              </g>
            </svg>
          </div>

          <div class="test-loader__bottomline">
            <div class="test-loader__checklist" aria-label="Test checks">
              <span><span class="test-loader__check" aria-hidden="true">✓</span> Observation</span>
              <span><span class="test-loader__check" aria-hidden="true">✓</span> Steering control</span>
              <span><span class="test-loader__check" aria-hidden="true">✓</span> Safe clearance</span>
            </div>
            <button class="btn btn-primary" type="button" id="replayTest">Run it again</button>
          </div>
        </div>

        <div class="test-loader__result" id="testResult" aria-live="polite">
          <span class="test-loader__result-icon" aria-hidden="true">✓</span>
          <div>
            <strong>Test passed</strong>
            <span>Confident control, smooth steering, and a clean finish.</span>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php require 'includes/footer.php'; ?>
