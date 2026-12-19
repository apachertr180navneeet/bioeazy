<?php
$pageTitle = 'About BioEazy — NEET Biology Platform';
$activePage = 'about';
include __DIR__ . '/includes/header.php';
?>
<main>
  <!-- About Hero -->
  <section class="section-pad bg-white border-bottom">
    <div class="container-xl">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-7">
          <span class="section-badge">About BioEazy</span>
          <h1 class="fw-bold mb-3">Reimagining NEET Biology with Visuals &amp; Smart Testing</h1>
          <p class="lead text-muted mb-4">
            BioEazy was created by Dr. Amit Tak to help medical aspirants move beyond passive memorization—combining NCERT precision, interactive molecular models, and 100 full-length mock tests.
          </p>
          <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="courses" class="btn btn-emerald px-4 fw-semibold">Explore Courses</a>
            <a href="test-series" class="btn btn-outline-emerald px-4 fw-semibold">Try 100 Mock Tests</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="bio-card p-3 p-md-4" style="background:linear-gradient(135deg,#F7FAF8,#D9F5E8);">
            <div class="asset-3d-stage" data-3d-model="plant-cell" data-3d-label="Plant Cell"></div>
          </div>
        </div>
      </div>

      <!-- 2x2 Mobile Impact Stats -->
      <div class="row g-3 mt-4 reveal-grid">
        <div class="col-6 col-md-3">
          <div class="bio-card p-3 text-center">
            <div class="fs-3 fw-bold" style="color:var(--bio-emerald);" data-count-to="100">100</div>
            <div class="small text-muted">Mock Test Papers</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="bio-card p-3 text-center">
            <div class="fs-3 fw-bold" style="color:var(--bio-deep);" data-count-to="18000" data-count-suffix="+">18,000+</div>
            <div class="small text-muted">NCERT MCQs</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="bio-card p-3 text-center">
            <div class="fs-3 fw-bold" style="color:var(--bio-gold);" data-count-to="6">6</div>
            <div class="small text-muted">Structured Series</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="bio-card p-3 text-center">
            <div class="fs-3 fw-bold" style="color:var(--bio-bright);">+4 / -1</div>
            <div class="small text-muted">NTA CBT Pattern</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Pillars -->
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="text-center mb-4">
        <span class="section-badge">Our Approach</span>
        <h2 class="fw-bold">Why Students Trust BioEazy</h2>
      </div>
      <div class="row g-3 g-md-4 reveal-grid">
        <div class="col-md-4">
          <div class="bio-card p-4">
            <div class="icon-tile-3d mb-3"><i class="bi bi-bullseye"></i></div>
            <h5 class="fw-bold">Our Mission</h5>
            <p class="small text-muted mb-0">Make high-quality NEET &amp; CUET Biology education accessible, visual, and measurable for every student in India.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bio-card p-4">
            <div class="icon-tile-3d mb-3"><i class="bi bi-cpu"></i></div>
            <h5 class="fw-bold">Interactive Visual Learning</h5>
            <p class="small text-muted mb-0">Interactive models of DNA, cells, and chromosomes help students grasp complex structures faster.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bio-card p-4">
            <div class="icon-tile-3d mb-3"><i class="bi bi-award"></i></div>
            <h5 class="fw-bold">18,000+ NCERT MCQs</h5>
            <p class="small text-muted mb-0">Every test paper mirrors the latest NTA exam pattern with Assertion–Reason, Statement, Match &amp; Diagram questions.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Founder Spotlight -->
  <section class="section-pad bg-white">
    <div class="container-xl" style="max-width:780px;">
      <div class="bio-card p-4 p-md-5" style="background:linear-gradient(135deg,#ffffff,#F7FAF8);">
        <div class="faculty-avatar mx-auto mb-3">AT</div>
        <span class="section-badge">Founder &amp; Lead Mentor</span>
        <h3 class="fw-bold mb-2">Dr. Amit Tak</h3>
        <p class="small text-muted mb-4">
          With 10+ years of teaching NEET &amp; Class 11–12 Biology, Dr. Amit Tak designed BioEazy to turn every NCERT line and diagram into active recall mastery.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
          <a href="faculty" class="btn btn-emerald btn-sm px-4">Meet Faculty Team</a>
          <a href="contact" class="btn btn-outline-emerald btn-sm px-4">Contact Support</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
