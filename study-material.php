<?php
$pageTitle = 'Free NCERT Study Material & PYQs — BioEazy';
$activePage = 'study-material';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad bg-white">
    <div class="container-xl">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <span class="section-badge">Free Study Material</span>
          <h1 class="fw-bold mb-1">NCERT Notes, Diagrams &amp; PYQ Resources</h1>
          <p class="text-muted mb-0">Search and preview printable NCERT Biology quick revision sheets and practice sets.</p>
        </div>
        <div class="w-100" style="max-width:320px;">
          <input type="search" id="materialSearchInput" class="form-control" placeholder="Search notes or topics..." />
        </div>
      </div>

      <div class="row g-4 reveal-grid" id="materialGrid">
        <?php
        $materials = [
          ['title' => 'NCERT Biology High-Yield Quick Notes (Sample)', 'tag' => 'Printable PDF/HTML', 'desc' => 'Concise summary of Cell Biology, Molecular Basis of Inheritance & Human Physiology.', 'url' => 'assets/documents/sample-study-material/ncert-biology-quick-notes.html', 'btn' => 'Preview / Print PDF'],
          ['title' => 'BioEazy 100-Test Planner Schedule', 'tag' => 'Official PDF', 'desc' => 'Complete roadmap covering Challenger, Progress, Master, Mega & Analytica series.', 'url' => 'https://drive.google.com/file/d/1nXQFIq4B8FrmvMCVRzjNInc5OPb4nr2E/view?usp=sharing', 'btn' => 'Open Test Planner'],
          ['title' => 'NCERT Diagram-Based Practice Bank', 'tag' => 'Interactive SVG', 'desc' => '180 diagram-based questions with inline labeled SVG figures and solutions.', 'url' => 'test/diagram-based-1', 'btn' => 'Launch Diagram Test'],
          ['title' => 'Multiple Statements & Assertion Bank', 'tag' => 'Analytica Series', 'desc' => 'Line-by-line NCERT statement verification drills for NEET & CUET.', 'url' => 'test/multiple-statements-1', 'btn' => 'Solve Statements'],
        ];
        foreach ($materials as $m): ?>
          <div class="col-md-6 col-lg-3 material-item" data-mat="<?= htmlspecialchars(strtolower($m['title'] . ' ' . $m['desc'])) ?>">
            <div class="bio-card p-4 d-flex flex-column justify-content-between">
              <div>
                <span class="badge mb-3" style="background:var(--bio-mint); color:var(--bio-deep);"><?= htmlspecialchars($m['tag']) ?></span>
                <h5 class="fw-bold mb-2"><?= htmlspecialchars($m['title']) ?></h5>
                <p class="small text-muted mb-4"><?= htmlspecialchars($m['desc']) ?></p>
              </div>
              <a href="<?= htmlspecialchars($m['url']) ?>" <?= str_starts_with($m['url'], 'http') || str_ends_with($m['url'], '.html') ? 'target="_blank" rel="noopener noreferrer"' : '' ?> class="btn btn-emerald btn-sm w-100 fw-semibold">
                <i class="bi bi-file-earmark-text me-1"></i><?= htmlspecialchars($m['btn']) ?>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Anatomy & Physiology Visual Gallery -->
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <h2 class="fw-bold mb-4">Human Anatomy &amp; Laboratory 3D Concepts</h2>
      <div class="row g-4 reveal-grid">
        <?php
        $anatomy = [
          ['id' => 'heart', 'name' => 'Human Heart'],
          ['id' => 'brain', 'name' => 'Human Brain'],
          ['id' => 'skeleton', 'name' => 'Human Skeleton'],
          ['id' => 'lab', 'name' => 'Biology Laboratory'],
          ['id' => 'digestive', 'name' => 'Human Digestive System'],
          ['id' => 'respiratory', 'name' => 'Human Respiratory System'],
        ];
        foreach ($anatomy as $a): ?>
          <div class="col-md-4">
            <div class="bio-card p-3">
              <div class="asset-3d-stage mb-2" style="height:180px;" data-3d-model="<?= htmlspecialchars($a['id']) ?>" data-3d-label="<?= htmlspecialchars($a['name']) ?>"></div>
              <h6 class="fw-bold mb-0 px-1"><?= htmlspecialchars($a['name']) ?></h6>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<script>
  document.getElementById('materialSearchInput')?.addEventListener('input', function (e) {
    var q = e.target.value.trim().toLowerCase();
    document.querySelectorAll('.material-item').forEach(function (card) {
      card.classList.toggle('hidden', q && card.getAttribute('data-mat').indexOf(q) === -1);
    });
  });
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
