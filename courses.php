<?php
$pageTitle = 'Biology Courses — BioEazy';
$activePage = 'courses';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
          <span class="section-badge">Courses &amp; Batches</span>
          <h1 class="fw-bold mb-1">NEET, CUET &amp; Class 11–12 Biology Courses</h1>
          <p class="text-muted mb-0">Search or filter by category to explore syllabus, duration, and practice tests.</p>
        </div>
        <div class="w-100" style="max-width:320px;">
          <input type="search" id="courseSearchInput" class="form-control" placeholder="Search courses (e.g. Genetics, NEET, CUET)..." />
        </div>
      </div>

      <div class="filter-pills mb-4" id="courseFilterPills">
        <button type="button" class="filter-pill active" data-course-cat="ALL">All Courses</button>
        <button type="button" class="filter-pill" data-course-cat="NEET">NEET UG</button>
        <button type="button" class="filter-pill" data-course-cat="CUET">CUET Biology</button>
        <button type="button" class="filter-pill" data-course-cat="Class 11">Class 11</button>
        <button type="button" class="filter-pill" data-course-cat="Class 12">Class 12</button>
      </div>

      <div class="row g-4 reveal-grid" id="coursesGrid">
        <?php
        $courses = [
          ['slug' => 'sankalp-neet', 'cat' => 'NEET', 'badge' => 'Bestseller', 'title' => '360 in NEET Biology + Full Mock Batch', 'inst' => 'BioEazy Academic Team', 'dur' => '12 Months · 100 Mock Tests', 'model' => 'dna'],
          ['slug' => 'cuet-biology-mastery', 'cat' => 'CUET', 'badge' => 'CUET Special', 'title' => 'CUET UG Biology NCERT Mastery', 'inst' => 'BioEazy Academic Team', 'dur' => '4 Months · 40+ Mock Sets', 'model' => 'molecules'],
          ['slug' => 'class-11-foundation', 'cat' => 'Class 11', 'badge' => 'Foundation', 'title' => 'Class 11 Biology (Boards + NEET)', 'inst' => 'BioEazy Academic Team', 'dur' => 'Full Year · 22 Chapters', 'model' => 'human-cell'],
          ['slug' => 'class-12-rankers', 'cat' => 'Class 12', 'badge' => 'Rankers', 'title' => 'Class 12 Biology (Genetics & Biotech)', 'inst' => 'BioEazy Academic Team', 'dur' => 'Full Year · 16 Chapters', 'model' => 'chromosomes'],
        ];
        foreach ($courses as $c): ?>
          <div class="col-md-6 col-lg-3 course-item" data-cat="<?= htmlspecialchars($c['cat']) ?>" data-title="<?= htmlspecialchars(strtolower($c['title'] . ' ' . $c['cat'] . ' ' . $c['inst'])) ?>">
            <div class="bio-card p-3 d-flex flex-column justify-content-between">
              <div>
                <div class="asset-3d-stage mb-3" style="height:160px;" data-3d-model="<?= htmlspecialchars($c['model']) ?>" data-3d-label="<?= htmlspecialchars($c['title']) ?>"></div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge" style="background:var(--bio-mint); color:var(--bio-deep);"><?= htmlspecialchars($c['cat']) ?></span>
                  <span class="badge" style="background:var(--bio-gold); color:#172B25;"><?= htmlspecialchars($c['badge']) ?></span>
                </div>
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($c['title']) ?></h5>
                <p class="small text-muted mb-1"><i class="bi bi-person-badge me-1" style="color:var(--bio-emerald);"></i><?= htmlspecialchars($c['inst']) ?></p>
                <p class="small text-muted mb-3"><i class="bi bi-clock me-1" style="color:var(--bio-emerald);"></i><?= htmlspecialchars($c['dur']) ?></p>
              </div>
              <a href="course-details?course=<?= urlencode($c['slug']) ?>" class="btn btn-emerald btn-sm w-100 fw-semibold">View Course Details →</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<script>
  (function () {
    var activeCat = 'ALL';
    var query = '';
    function applyCourseFilters() {
      document.querySelectorAll('.course-item').forEach(function (card) {
        var matchCat = activeCat === 'ALL' || card.getAttribute('data-cat') === activeCat;
        var matchQ = !query || card.getAttribute('data-title').indexOf(query) !== -1;
        card.classList.toggle('hidden', !(matchCat && matchQ));
      });
    }
    document.querySelectorAll('[data-course-cat]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        activeCat = btn.getAttribute('data-course-cat');
        document.querySelectorAll('[data-course-cat]').forEach(function (b) { b.classList.toggle('active', b === btn); });
        applyCourseFilters();
      });
    });
    document.getElementById('courseSearchInput')?.addEventListener('input', function (e) {
      query = e.target.value.trim().toLowerCase();
      applyCourseFilters();
    });
  })();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
