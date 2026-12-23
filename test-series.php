<?php
$pageTitle = '360 in NEET Biology — 100 Mock Test Series (18,000 MCQs) — BioEazy';
$activePage = 'test-series';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad bg-white">
    <div class="container-xl">
      <div class="text-center mb-4">
        <span class="section-badge">360 in NEET Biology · NTA CBT Simulator</span>
        <h1 class="fw-bold mb-2">Ready to Score 360 in NEET Biology</h1>
        <p class="lead mx-auto mb-3" style="max-width:720px;">
          100 Full-Length NEET Papers (18,000 MCQs) across 6 series with 180-minute timer, Question Palette, +4 / -1 scoring, and instant solutions.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
          <a href="test/challenger-test-1" class="btn btn-emerald btn-sm px-4 fw-semibold">Start Free Sample Test →</a>
          <a href="pricing" class="btn btn-outline-emerald btn-sm px-4 fw-semibold">Subscription Plans: ₹99 · ₹209 · ₹459</a>
          <a href="https://drive.google.com/file/d/1nXQFIq4B8FrmvMCVRzjNInc5OPb4nr2E/view?usp=sharing" target="_blank" rel="noopener noreferrer" class="btn btn-outline-emerald btn-sm px-3">
            <i class="bi bi-calendar2-week me-1"></i>Test Planner PDF
          </a>
        </div>
      </div>

      <div id="mockTestsCatalogRoot">
        <div class="bio-card p-4"><p class="mb-0 text-muted">Loading 100 NEET mock tests...</p></div>
      </div>
    </div>
  </section>
</main>
<script type="module" src="js/mock-tests-page.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
