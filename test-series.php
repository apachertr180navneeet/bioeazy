<?php
$pageTitle = 'NEET Test Series (100 Papers · 18,000 MCQs) — BioEazy';
$activePage = 'test-series';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad bg-white">
    <div class="container-xl">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <span class="section-badge">NTA CBT Simulator</span>
          <h1 class="fw-bold mb-1">100 Full-Length NEET Mock Test Series</h1>
          <p class="text-muted mb-0">18,000 MCQs across 6 series with 180-minute countdown timer, Question Palette, +4 / -1 scoring, and instant solutions.</p>
        </div>
        <a href="https://drive.google.com/file/d/1nXQFIq4B8FrmvMCVRzjNInc5OPb4nr2E/view?usp=sharing" target="_blank" rel="noopener noreferrer" class="btn btn-outline-emerald btn-sm">
          <i class="bi bi-calendar2-week me-1"></i>Test Planner PDF
        </a>
      </div>

      <div id="mockTestsCatalogRoot">
        <div class="bio-card p-4"><p class="mb-0 text-muted">Loading 100 NEET mock tests...</p></div>
      </div>
    </div>
  </section>
</main>
<script type="module" src="js/mock-tests-page.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
