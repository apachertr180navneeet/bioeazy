<?php
$pageTitle = 'NEET Biology Blog & Strategy — BioEazy';
$activePage = 'blog';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad bg-white">
    <div class="container-xl">
      <div class="text-center mb-5">
        <span class="section-badge">BioEazy Blog</span>
        <h1 class="fw-bold">NEET Strategy, NCERT Guides &amp; Study Tips</h1>
      </div>
      <div class="row g-4 reveal-grid">
        <?php
        $posts = [
          ['slug' => 'ncert-line-by-line-strategy', 'tag' => 'NEET Strategy', 'date' => 'Dec 2026', 'title' => 'How to Read NCERT Biology Line-by-Line for 360 in NEET Biology', 'excerpt' => 'A practical 3-pass system for mastering diagrams, summary tables, and hidden NCERT lines.'],
          ['slug' => 'assertion-reasoning-tricks', 'tag' => 'Exam Technique', 'date' => 'Dec 2026', 'title' => 'Cracking Assertion-Reasoning & Statement-Based MCQs', 'excerpt' => 'Learn the exact logical test to distinguish Option A vs Option B under exam pressure.'],
          ['slug' => 'last-90-days-mock-plan', 'tag' => 'Study Plan', 'date' => 'Dec 2026', 'title' => 'How to Schedule 100 BioEazy Mock Tests Before NEET', 'excerpt' => 'Balance Challenger chapter tests, 11th/12th Master tests, and Mega full-syllabus papers.'],
        ];
        foreach ($posts as $p): ?>
          <div class="col-md-4">
            <div class="bio-card p-4 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between small text-muted mb-2">
                  <span class="fw-semibold" style="color:var(--bio-emerald);"><?= htmlspecialchars($p['tag']) ?></span>
                  <span><?= htmlspecialchars($p['date']) ?></span>
                </div>
                <h5 class="fw-bold mb-2"><?= htmlspecialchars($p['title']) ?></h5>
                <p class="small text-muted mb-4"><?= htmlspecialchars($p['excerpt']) ?></p>
              </div>
              <a href="blog-details?post=<?= urlencode($p['slug']) ?>" class="btn btn-outline-emerald btn-sm w-100 fw-semibold">Read Article →</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
