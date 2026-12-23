<?php
$pageTitle = 'About BioEazy — 360 in NEET Biology';
$activePage = 'about';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad bg-white border-bottom">
    <div class="container-xl">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-7">
          <span class="section-badge">About BioEazy</span>
          <h1 class="fw-bold mb-3">Ready to Score 360 in NEET Biology</h1>
          <p class="lead text-muted mb-4">
            BioEazy helps medical aspirants master every NCERT Biology line and diagram through interactive molecular visuals, chapter-wise video lectures, and 100 full-length NEET mock tests.
          </p>
          <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="test-series" class="btn btn-emerald px-4 fw-semibold">Explore Test Series</a>
            <a href="pricing" class="btn btn-outline-emerald px-4 fw-semibold">View Plans (₹99 / ₹209 / ₹459)</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="bio-card p-3 p-md-4" style="background:linear-gradient(135deg,#F7FAF8,#D9F5E8);">
            <div class="asset-3d-stage" data-3d-model="plant-cell" data-3d-label="Plant Cell"></div>
          </div>
        </div>
      </div>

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
            <div class="fs-3 fw-bold" style="color:var(--bio-gold);" data-count-to="360">360</div>
            <div class="small text-muted">Target Biology Score</div>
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
            <p class="small text-muted mb-0">Make high-quality NEET &amp; CUET Biology education accessible, visual, and measurable for every student.</p>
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
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
