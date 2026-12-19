<?php
$pageTitle = 'BioEazy — Master Biology. Crack NEET. (3D NEET Biology Platform)';
$activePage = 'home';
include __DIR__ . '/includes/header.php';
?>
<main>
  <!-- HERO SECTION -->
  <section class="hero-3d-section py-5">
    <div class="container-xl py-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="hero-pill mb-3 hero-animate">
            <i class="bi bi-stars" style="color:var(--bio-emerald);"></i>
            <span>3D Interactive NEET Biology Platform</span>
          </div>
          <h1 class="hero-heading mb-3 hero-animate">
            Master Biology.<br><span class="text-emerald-grad">Crack NEET.</span>
          </h1>
          <p class="lead mb-4 hero-animate" style="color:var(--bio-muted); font-size:1.08rem;">
            Understand concepts, strengthen your NCERT foundation and prepare smarter for your medical entrance journey.
          </p>
          <div class="d-flex flex-wrap gap-3 mb-4 hero-animate">
            <a href="courses" class="btn btn-emerald btn-lg px-4 fw-semibold">
              <i class="bi bi-compass me-2"></i>Explore Courses
            </a>
            <a href="test/challenger-test-1" class="btn btn-outline-emerald btn-lg px-4 fw-semibold">
              <i class="bi bi-play-circle me-2"></i>Start Free Learning
            </a>
          </div>
          <div class="d-flex flex-wrap gap-4 small fw-semibold hero-animate" style="color:var(--bio-muted);">
            <span><i class="bi bi-check-circle-fill me-1" style="color:var(--bio-bright);"></i>100 NEET Mock Tests</span>
            <span><i class="bi bi-check-circle-fill me-1" style="color:var(--bio-bright);"></i>18,000+ MCQs</span>
            <span><i class="bi bi-check-circle-fill me-1" style="color:var(--bio-bright);"></i>3D NCERT Visuals</span>
          </div>
        </div>

        <div class="col-lg-6 hero-animate">
          <div class="hero-3d-stage" id="hero3DCanvas">
            <!-- Three.js renders rotating DNA Double Helix, Cell, Molecules & Particles here -->
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- A. ABOUT BIOEAZY -->
  <section class="section-pad bg-white">
    <div class="container-xl">
      <div class="row align-items-center g-5 reveal-grid">
        <div class="col-lg-5 reveal-item">
          <div class="bio-card p-4 text-center" style="background:linear-gradient(135deg,#F7FAF8,#D9F5E8);">
            <div class="asset-3d-stage mb-3" data-3d-model="human-cell" data-3d-label="3D Human Cell"></div>
            <h6 class="fw-bold mb-1">Interactive 3D Cell &amp; Organelle View</h6>
            <p class="small text-muted mb-0">Visualize NCERT structures in 3D instead of rote memorization.</p>
          </div>
        </div>
        <div class="col-lg-7 reveal-item">
          <span class="section-badge">About BioEazy</span>
          <h2 class="fw-bold mb-3">Science-First NEET Biology Education</h2>
          <p class="text-muted mb-4">
            Founded by Dr. Amit Tak, BioEazy combines line-by-line NCERT clarity, interactive 3D biological models, and 100 full-length NTA-pattern CBT mock tests (18,000 MCQs) so every medical aspirant builds deep conceptual mastery.
          </p>
          <div class="row g-3 mb-4">
            <div class="col-sm-4">
              <div class="bio-card p-3 text-center">
                <div class="fs-3 fw-bold" style="color:var(--bio-emerald);" data-count-to="100">100</div>
                <div class="small text-muted">Full Mock Papers</div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="bio-card p-3 text-center">
                <div class="fs-3 fw-bold" style="color:var(--bio-deep);" data-count-to="18000" data-count-suffix="+">18,000+</div>
                <div class="small text-muted">NCERT MCQs</div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="bio-card p-3 text-center">
                <div class="fs-3 fw-bold" style="color:var(--bio-gold);" data-count-to="12">12</div>
                <div class="small text-muted">3D Bio Models</div>
              </div>
            </div>
          </div>
          <a href="about" class="btn btn-outline-emerald fw-semibold">Discover Our Story →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- B. COURSES -->
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <span class="section-badge">Courses</span>
          <h2 class="fw-bold mb-1">Structured NEET &amp; Class 11–12 Courses</h2>
          <p class="text-muted mb-0">Focused batches built around NCERT mastery and regular mock testing.</p>
        </div>
        <a href="courses" class="btn btn-emerald btn-sm px-3">View All Courses →</a>
      </div>
      <div class="row g-4 reveal-grid">
        <?php
        $homeCourses = [
          ['tag' => 'NEET UG', 'title' => 'Sankalp NEET 2027 Complete Biology', 'desc' => 'Complete Class 11 & 12 NCERT decoding + 100 CBT mock tests.', 'link' => 'course-details?course=sankalp-neet'],
          ['tag' => 'Class 11', 'title' => 'Class 11 Foundation Biology', 'desc' => 'Master Cell Biology, Plant & Human Physiology with 3D visuals.', 'link' => 'course-details?course=class-11-foundation'],
          ['tag' => 'Class 12', 'title' => 'Class 12 Boards + NEET Rankers', 'desc' => 'Genetics, Biotechnology & Ecology with line-by-line PYQs.', 'link' => 'course-details?course=class-12-rankers'],
        ];
        foreach ($homeCourses as $hc): ?>
          <div class="col-md-4">
            <div class="bio-card p-4 d-flex flex-column justify-content-between">
              <div>
                <span class="badge mb-3" style="background:var(--bio-mint); color:var(--bio-deep);"><?= htmlspecialchars($hc['tag']) ?></span>
                <h5 class="fw-bold mb-2"><?= htmlspecialchars($hc['title']) ?></h5>
                <p class="small text-muted mb-4"><?= htmlspecialchars($hc['desc']) ?></p>
              </div>
              <a href="<?= htmlspecialchars($hc['link']) ?>" class="btn btn-outline-emerald btn-sm w-100 fw-semibold">Course Details →</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- C. WHY CHOOSE BIOEAZY -->
  <section class="section-pad bg-white">
    <div class="container-xl">
      <div class="text-center mb-5">
        <span class="section-badge">Why BioEazy</span>
        <h2 class="fw-bold">Designed for 340+ in NEET Biology</h2>
      </div>
      <div class="row g-4 reveal-grid">
        <?php
        $features = [
          ['icon' => 'bi-badge-3d', 'title' => '3D Scientific Models', 'desc' => 'Rotate DNA, cells, and molecules in real time to lock concepts into visual memory.'],
          ['icon' => 'bi-journal-check', 'title' => '100 Full Mock Papers', 'desc' => '18,000 MCQs across Challenger, Progress, Master, Mega, and Analytica series.'],
          ['icon' => 'bi-graph-up-arrow', 'title' => 'Instant +4/-1 Analytics', 'desc' => 'Subject-wise accuracy breakdown and step-by-step NCERT explanations.'],
          ['icon' => 'bi-lightning-charge', 'title' => 'Zero Distractions', 'desc' => 'Clean, fast, mobile-ready CBT interface with Question Palette & timer.'],
        ];
        foreach ($features as $ft): ?>
          <div class="col-sm-6 col-lg-3">
            <div class="bio-card p-4">
              <div class="icon-tile-3d mb-3"><i class="bi <?= $ft['icon'] ?>"></i></div>
              <h5 class="fw-bold mb-2"><?= htmlspecialchars($ft['title']) ?></h5>
              <p class="small text-muted mb-0"><?= htmlspecialchars($ft['desc']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 3D BIOLOGY ASSET LIBRARY (12 MODELS) -->
  <section class="section-pad section-mint-soft" id="sec-3d-library">
    <div class="container-xl">
      <div class="text-center mb-5">
        <span class="section-badge">3D Biology Asset Library</span>
        <h2 class="fw-bold">12 Interactive Biology Concepts</h2>
        <p class="text-muted mx-auto" style="max-width:620px;">Explore core NEET Biology structures rendered in Three.js with automatic WebGL fallback.</p>
      </div>
      <div class="row g-4 reveal-grid">
        <?php
        $models = [
          ['id' => 'dna', 'name' => 'DNA Double Helix'],
          ['id' => 'human-cell', 'name' => 'Human Cell'],
          ['id' => 'plant-cell', 'name' => 'Plant Cell'],
          ['id' => 'molecules', 'name' => 'Biological Molecules'],
          ['id' => 'chromosomes', 'name' => 'Chromosomes'],
          ['id' => 'microscope', 'name' => 'Compound Microscope'],
        ];
        foreach ($models as $m): ?>
          <div class="col-md-6 col-lg-4">
            <div class="bio-card p-3">
              <div class="asset-3d-stage mb-3" data-3d-model="<?= htmlspecialchars($m['id']) ?>" data-3d-label="<?= htmlspecialchars($m['name']) ?>"></div>
              <div class="d-flex justify-content-between align-items-center px-1">
                <h6 class="fw-bold mb-0"><?= htmlspecialchars($m['name']) ?></h6>
                <span class="badge" style="background:var(--bio-mint); color:var(--bio-deep);">3D Interactive</span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-4 small text-muted">
        Additional anatomy visuals (Human Heart, Brain, Skeleton, Lab, Digestive &amp; Respiratory Systems) are available in <a href="study-material" class="fw-semibold" style="color:var(--bio-emerald);">Study Material →</a>
      </div>
    </div>
  </section>

  <!-- D & E. STUDY MATERIAL + TEST SERIES PREVIEW -->
  <section class="section-pad bg-white">
    <div class="container-xl">
      <div class="row g-4 reveal-grid">
        <div class="col-lg-6">
          <div class="bio-card p-4 p-md-5">
            <span class="section-badge">Study Material</span>
            <h3 class="fw-bold mb-2">Free NCERT Notes &amp; PDFs</h3>
            <p class="text-muted mb-4">Downloadable NCERT high-yield revision sheets, diagram banks, and chapter-wise summaries.</p>
            <div class="d-flex flex-wrap gap-2">
              <a href="study-material" class="btn btn-emerald">Browse Study Material →</a>
              <a href="assets/documents/sample-study-material/ncert-biology-quick-notes.html" target="_blank" class="btn btn-outline-emerald">Open Sample Notes</a>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="bio-card p-4 p-md-5" style="background:linear-gradient(135deg,#F7FAF8,#D9F5E8);">
            <span class="section-badge">Test Series</span>
            <h3 class="fw-bold mb-2">100 NEET Mock Tests (18,000 MCQs)</h3>
            <p class="text-muted mb-4">Full 180-minute NTA CBT timer, Question Palette, +4 / -1 marking, and instant answer review.</p>
            <div class="d-flex flex-wrap gap-2">
              <a href="test-series" class="btn btn-deep">Explore All 100 Tests →</a>
              <a href="test/challenger-test-1" class="btn btn-emerald">Try Challenger Test 1</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- F, G, H. FACULTY, RESULTS & TESTIMONIALS -->
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="row g-4 reveal-grid">
        <div class="col-lg-4">
          <div class="bio-card p-4 text-center">
            <div class="faculty-avatar mx-auto mb-3">AT</div>
            <h5 class="fw-bold mb-1">Dr. Amit Tak</h5>
            <div class="small fw-semibold mb-2" style="color:var(--bio-emerald);">Founder &amp; Lead Biology Mentor</div>
            <p class="small text-muted mb-3">10+ years mentoring NEET toppers with NCERT line-by-line precision.</p>
            <a href="faculty" class="btn btn-outline-emerald btn-sm">Meet All Faculty →</a>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="bio-card p-4">
            <span class="section-badge">Results</span>
            <h5 class="fw-bold mb-3">Top NEET Achievements</h5>
            <div class="d-flex justify-content-between py-2 border-bottom small"><strong>Ananya Deshmukh</strong><span class="fw-bold" style="color:var(--bio-emerald);">685 / 720 (AIIMS)</span></div>
            <div class="d-flex justify-content-between py-2 border-bottom small"><strong>Karan Malhotra</strong><span class="fw-bold" style="color:var(--bio-emerald);">670 / 720 (VMMC)</span></div>
            <div class="d-flex justify-content-between py-2 mb-3 small"><strong>Priya Nair</strong><span class="fw-bold" style="color:var(--bio-emerald);">99.8%ile (CUET)</span></div>
            <a href="results" class="btn btn-outline-emerald btn-sm w-100">View All Results →</a>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="bio-card p-4">
            <span class="section-badge">Testimonials</span>
            <div id="homeTestimonialCarousel" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <p class="small fst-italic text-muted mb-2">"The 3D DNA visuals and 100 mock tests made Genetics and Physiology crystal clear."</p>
                  <strong class="small d-block">Riya Sharma</strong><span class="small text-muted">NEET Aspirant</span>
                </div>
                <div class="carousel-item">
                  <p class="small fst-italic text-muted mb-2">"Instant +4/-1 solutions after every Challenger test boosted my Biology score to 350/360."</p>
                  <strong class="small d-block">Arjun Patel</strong><span class="small text-muted">Class 12 Ranker</span>
                </div>
              </div>
            </div>
            <a href="blog" class="btn btn-outline-emerald btn-sm w-100 mt-4">Read Study Blog →</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- I. DARK GREEN ADMISSION CTA -->
  <section class="cta-dark-section section-pad">
    <div class="container-xl text-center position-relative">
      <span class="badge mb-3 px-3 py-2" style="background:rgba(217,245,232,0.16); color:var(--bio-mint);">Start Your Medical Journey</span>
      <h2 class="display-6 fw-bold mb-3">Ready to Score 340+ in NEET Biology?</h2>
      <p class="opacity-75 mx-auto mb-4" style="max-width:580px;">
        Join thousands of NEET aspirants practicing 18,000 NCERT-based MCQs and interactive 3D Biology concepts.
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-3">
        <a href="register" class="btn btn-lg fw-semibold px-4" style="background:var(--bio-gold); color:#172B25;">Enroll Free Now →</a>
        <a href="test-series" class="btn btn-outline-light btn-lg px-4">Explore 100 Mock Tests</a>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
