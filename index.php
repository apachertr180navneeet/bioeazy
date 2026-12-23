<?php
$pageTitle = 'BioEazy — 360 in NEET Biology | 100 NEET Mock Tests';
$activePage = 'home';
include __DIR__ . '/includes/header.php';

$ytRaw = @file_get_contents(__DIR__ . '/data/youtube-videos.json');
$ytData = $ytRaw ? json_decode($ytRaw, true) : ['channelUrl' => 'https://www.youtube.com/@bioeazy', 'classes' => []];
?>
<main>
  <!-- 1. HERO BANNER (TEST SERIES PRIORITY + 360 IN NEET BIOLOGY) -->
  <section class="hero-3d-section py-5">
    <div class="container-xl py-lg-4">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-6">
          <div class="hero-pill mb-3 hero-animate">
            <i class="bi bi-lightning-charge-fill" style="color:var(--bio-emerald);"></i>
            <span>Ready to Score 360 in NEET Biology</span>
          </div>
          <h1 class="hero-heading mb-3 hero-animate">
            <span class="text-emerald-grad">360 in NEET Biology</span><br>Master Test Series.
          </h1>
          <p class="lead mb-4 hero-animate">
            Practice smarter with <strong>100 Full-Length NEET Mock Tests (18,000 MCQs)</strong>, instant +4/-1 analytics, NCERT line-by-line solutions, and chapter-wise video revision.
          </p>
          <div class="d-flex flex-wrap justify-content-center gap-3 mb-4 hero-animate">
            <a href="test/challenger-test-1" class="btn btn-emerald btn-lg px-4 fw-semibold">
              <i class="bi bi-play-circle-fill me-2"></i>Start Test
            </a>
            <a href="test-series" class="btn btn-outline-emerald btn-lg px-4 fw-semibold">
              <i class="bi bi-grid-3x3-gap me-2"></i>Explore Test Series
            </a>
          </div>
          <div class="d-flex flex-wrap justify-content-center gap-4 small fw-semibold hero-animate" style="color:var(--bio-muted);">
            <span><i class="bi bi-check-circle-fill me-1" style="color:var(--bio-bright);"></i>100 Mock Papers</span>
            <span><i class="bi bi-check-circle-fill me-1" style="color:var(--bio-bright);"></i>18,000 NCERT MCQs</span>
            <span><i class="bi bi-check-circle-fill me-1" style="color:var(--bio-bright);"></i>Plans from ₹99</span>
          </div>
        </div>

        <div class="col-lg-6 hero-animate">
          <div class="hero-3d-stage" id="hero3DCanvas"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. FEATURED TEST SERIES PACKAGES & PRICING (PROMINENT AT TOP OF HOMEPAGE) -->
  <section class="section-pad bg-white border-bottom" id="sec-home-test-series">
    <div class="container-xl">
      <div class="text-center mb-5">
        <span class="section-badge">NEET Biology Test Series</span>
        <h2 class="fw-bold mb-2">Ready to Score 360 in NEET Biology</h2>
        <p class="lead mx-auto" style="max-width:660px;">
          Choose a Test Series plan to unlock all 100 full-length NEET papers (Challenger, Progress, 11th &amp; 12th Master, Mega &amp; Analytica).
        </p>
      </div>

      <!-- 3 Subscription Plans -->
      <div class="row g-4 mb-5 reveal-grid">
        <div class="col-md-4">
          <div class="bio-card p-4 d-flex flex-column justify-content-between">
            <div>
              <span class="badge mb-3" style="background:var(--bio-mint); color:var(--bio-deep);">Monthly · 1 Month</span>
              <h4 class="fw-bold">Monthly Plan</h4>
              <div class="fs-2 fw-bold my-2" style="color:var(--bio-emerald);">₹99 <span class="fs-6 fw-normal text-muted">/ 1 Month</span></div>
              <p class="small text-muted mb-3">Full access to all 100 NEET Mock Tests &amp; 18,000 MCQs for 1 month.</p>
            </div>
            <a href="register?plan=monthly&duration=1+Month&amount=99" class="btn btn-outline-emerald w-100 fw-semibold">Select Monthly (₹99) →</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bio-card p-4 d-flex flex-column justify-content-between" style="border:2px solid var(--bio-emerald);">
            <div>
              <span class="badge mb-3" style="background:var(--bio-gold); color:#172B25;">Quarterly · 4 Months</span>
              <h4 class="fw-bold">Quarterly Plan</h4>
              <div class="fs-2 fw-bold my-2" style="color:var(--bio-deep);">₹209 <span class="fs-6 fw-normal text-muted">/ 4 Months</span></div>
              <p class="small text-muted mb-3">Complete Test Series + NCERT Solutions + Analytica Series for 4 months.</p>
            </div>
            <a href="register?plan=quarterly&duration=4+Months&amount=209" class="btn btn-emerald w-100 fw-semibold">Select Quarterly (₹209) →</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bio-card p-4 d-flex flex-column justify-content-between">
            <div>
              <span class="badge mb-3" style="background:var(--bio-mint); color:var(--bio-deep);">Yearly · 12 Months</span>
              <h4 class="fw-bold">Yearly Plan</h4>
              <div class="fs-2 fw-bold my-2" style="color:var(--bio-emerald);">₹459 <span class="fs-6 fw-normal text-muted">/ 12 Months</span></div>
              <p class="small text-muted mb-3">Full year NEET &amp; CUET Biology Test Series + all future updates.</p>
            </div>
            <a href="register?plan=yearly&duration=12+Months&amount=459" class="btn btn-deep w-100 fw-semibold">Select Yearly (₹459) →</a>
          </div>
        </div>
      </div>

      <!-- 6 Test Series Highlights -->
      <div class="row g-3 reveal-grid">
        <?php
        $seriesCards = [
          ['name' => 'Challenger Series', 'count' => '30 Tests', 'desc' => 'Chapter-wise NEET mastery papers (5,400 MCQs)', 'url' => 'test/challenger-test-1'],
          ['name' => 'Progress Series', 'count' => '10 Tests', 'desc' => 'Multi-chapter cumulative assessments (1,800 MCQs)', 'url' => 'test/progress-test-1'],
          ['name' => '11th & 12th Master', 'count' => '20 Tests', 'desc' => 'Complete Class 11 & Class 12 syllabus papers', 'url' => 'test/11th-master-test-1'],
          ['name' => 'Mega & Analytica', 'count' => '40 Tests', 'desc' => 'Full syllabus + Assertion, Statement, Match & Diagram', 'url' => 'test/mega-test-1'],
        ];
        foreach ($seriesCards as $sc): ?>
          <div class="col-sm-6 col-lg-3">
            <div class="bio-card p-4 d-flex flex-column justify-content-between">
              <div>
                <span class="badge mb-2" style="background:var(--bio-mint); color:var(--bio-deep);"><?= htmlspecialchars($sc['count']) ?></span>
                <h5 class="fw-bold mb-2"><?= htmlspecialchars($sc['name']) ?></h5>
                <p class="small text-muted mb-3"><?= htmlspecialchars($sc['desc']) ?></p>
              </div>
              <a href="<?= htmlspecialchars($sc['url']) ?>" class="btn btn-outline-emerald btn-sm w-100 fw-semibold">Attempt Test →</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 3. WHY ATTEMPT BIOEAZY TESTS -->
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="text-center mb-5">
        <span class="section-badge">Benefits of Attempting Tests</span>
        <h2 class="fw-bold">Designed for 360 in NEET Biology</h2>
      </div>
      <div class="row g-4 reveal-grid">
        <div class="col-sm-6 col-lg-3">
          <div class="bio-card p-4">
            <div class="icon-tile-3d mb-3"><i class="bi bi-journal-check"></i></div>
            <h5 class="fw-bold">100 Full Mock Papers</h5>
            <p class="small text-muted mb-0">18,000 NCERT-based MCQs covering every single chapter of Class 11 &amp; 12.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="bio-card p-4">
            <div class="icon-tile-3d mb-3"><i class="bi bi-graph-up-arrow"></i></div>
            <h5 class="fw-bold">Instant +4 / -1 Analytics</h5>
            <p class="small text-muted mb-0">Subject-wise score breakdown, accuracy %, and detailed explanations.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="bio-card p-4">
            <div class="icon-tile-3d mb-3"><i class="bi bi-stopwatch"></i></div>
            <h5 class="fw-bold">Real Exam Timer</h5>
            <p class="small text-muted mb-0">180-minute countdown, Question Palette, and Mark for Review practice.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="bio-card p-4">
            <div class="icon-tile-3d mb-3"><i class="bi bi-diagram-3"></i></div>
            <h5 class="fw-bold">Interactive Biology Visuals</h5>
            <p class="small text-muted mb-0">Visualize DNA, cells, and molecules to strengthen NCERT retention.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. BIOEAZY YOUTUBE SECTION (CLASS 11 & CLASS 12 CHAPTER-WISE) -->
  <section class="section-pad bg-white" id="sec-home-youtube">
    <div class="container-xl">
      <div class="text-center mb-4">
        <span class="section-badge">BioEazy YouTube</span>
        <h2 class="fw-bold mb-2">Class &amp; Chapter-Wise Video Lectures</h2>
        <p class="lead mx-auto mb-3" style="max-width:640px;">Watch NCERT Biology chapter explanations organized for Class 11 &amp; Class 12.</p>
      </div>

      <div class="filter-pills mb-4" id="homeYtTabs">
        <button type="button" class="filter-pill active" data-hyt="class-11">Class 11 Biology</button>
        <button type="button" class="filter-pill" data-hyt="class-12">Class 12 Biology</button>
      </div>

      <?php foreach ($ytData['classes'] ?? [] as $idx => $cls): ?>
        <div class="row g-4 reveal-grid home-yt-panel <?= $idx === 0 ? '' : 'hidden' ?>" data-hyt-panel="<?= htmlspecialchars($cls['id']) ?>">
          <?php foreach (array_slice($cls['chapters'] ?? [], 0, 3) as $ch): ?>
            <div class="col-md-4">
              <div class="bio-card p-3 d-flex flex-column justify-content-between">
                <div>
                  <div class="rounded-3 mb-3 p-4 text-white d-flex flex-column align-items-center justify-content-center" style="background:linear-gradient(135deg,#123C32,#16845B); min-height:150px;">
                    <i class="bi bi-play-circle-fill fs-1 mb-2" style="color:var(--bio-gold);"></i>
                    <span class="badge bg-white text-dark"><?= htmlspecialchars($cls['label']) ?> · <?= htmlspecialchars($ch['chapterNo']) ?></span>
                  </div>
                  <span class="badge mb-2" style="background:var(--bio-mint); color:var(--bio-deep);"><?= htmlspecialchars($ch['chapterNo'] . ' · ' . $ch['chapterName']) ?></span>
                  <h6 class="fw-bold mb-2"><?= htmlspecialchars($ch['title']) ?></h6>
                </div>
                <a href="<?= htmlspecialchars($ch['youtubeUrl']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-emerald btn-sm w-100 fw-semibold mt-2">
                  <i class="bi bi-youtube text-danger me-1"></i>Watch Video →
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>

      <div class="text-center mt-4">
        <a href="youtube" class="btn btn-emerald px-4 fw-semibold">View All Class 11 &amp; 12 Chapters →</a>
      </div>
    </div>
  </section>

  <!-- 5. SECONDARY SECTIONS: STUDY MATERIAL, COURSES & RESULTS -->
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="row g-4 reveal-grid">
        <div class="col-md-4">
          <div class="bio-card p-4 d-flex flex-column justify-content-between">
            <div>
              <span class="section-badge">Study Material</span>
              <h4 class="fw-bold mb-2">Free NCERT Notes &amp; PDFs</h4>
              <p class="small text-muted mb-3">Quick revision sheets, diagram banks, and NCERT summary drills.</p>
            </div>
            <a href="study-material" class="btn btn-outline-emerald btn-sm w-100">Open Study Material →</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bio-card p-4 d-flex flex-column justify-content-between">
            <div>
              <span class="section-badge">Courses</span>
              <h4 class="fw-bold mb-2">NEET &amp; CUET Batches</h4>
              <p class="small text-muted mb-3">Structured Class 11, Class 12, and NEET Biology preparation courses.</p>
            </div>
            <a href="courses" class="btn btn-outline-emerald btn-sm w-100">Explore Courses →</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bio-card p-4 d-flex flex-column justify-content-between">
            <div>
              <span class="section-badge">Results</span>
              <h4 class="fw-bold mb-2">360 in NEET Biology</h4>
              <p class="small text-muted mb-3">Track student achievements and practice accuracy benchmarks.</p>
            </div>
            <a href="results" class="btn btn-outline-emerald btn-sm w-100">View Results →</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. DARK GREEN ADMISSION CTA -->
  <section class="cta-dark-section section-pad">
    <div class="container-xl text-center position-relative">
      <span class="badge mb-3 px-3 py-2" style="background:rgba(217,245,232,0.16); color:var(--bio-mint);">NEET Biology Test Series</span>
      <h2 class="display-6 fw-bold mb-3">Ready to Score 360 in NEET Biology?</h2>
      <p class="opacity-75 mx-auto mb-4" style="max-width:580px;">
        Start practicing 100 full-length NEET mock tests (18,000 NCERT MCQs) today. Plans start at ₹99.
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-3">
        <a href="test-series" class="btn btn-lg fw-semibold px-4" style="background:var(--bio-gold); color:#172B25;">Explore Test Series →</a>
        <a href="pricing" class="btn btn-outline-light btn-lg px-4">View Plans (₹99 / ₹209 / ₹459)</a>
      </div>
    </div>
  </section>
</main>
<script>
  document.querySelectorAll('[data-hyt]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-hyt');
      document.querySelectorAll('[data-hyt]').forEach(function (b) { b.classList.toggle('active', b === btn); });
      document.querySelectorAll('[data-hyt-panel]').forEach(function (p) {
        p.classList.toggle('hidden', p.getAttribute('data-hyt-panel') !== id);
      });
    });
  });
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
