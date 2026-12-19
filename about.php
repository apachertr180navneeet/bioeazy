<?php
$pageTitle = 'About BioEazy — 3D NEET Biology Platform';
$activePage = 'about';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad bg-white border-bottom">
    <div class="container-xl">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <span class="section-badge">About BioEazy</span>
          <h1 class="fw-bold mb-3">Reimagining NEET Biology with 3D Visuals &amp; Smart Testing</h1>
          <p class="lead text-muted mb-4">
            BioEazy was created by Dr. Amit Tak to help medical aspirants move beyond passive memorization—combining NCERT precision, interactive 3D molecular models, and 100 full-length mock tests.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="courses" class="btn btn-emerald">Explore Courses</a>
            <a href="test-series" class="btn btn-outline-emerald">Try 100 Mock Tests</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="bio-card p-4" style="background:linear-gradient(135deg,#F7FAF8,#D9F5E8);">
            <div class="asset-3d-stage" data-3d-model="plant-cell" data-3d-label="3D Plant Cell"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="row g-4 reveal-grid">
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
            <h5 class="fw-bold">3D Interactive Learning</h5>
            <p class="small text-muted mb-0">WebGL Three.js models of DNA, cells, and chromosomes help students grasp complex structures faster.</p>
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
