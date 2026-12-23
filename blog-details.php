<?php
$slug = $_GET['post'] ?? 'ncert-line-by-line-strategy';
$articles = [
  'ncert-line-by-line-strategy' => [
    'tag' => 'NEET Strategy',
    'title' => 'How to Read NCERT Biology Line-by-Line for 360 in NEET Biology',
    'body' => 'Over 95% of NEET Biology questions come directly from NCERT text, diagrams, and chapter summaries. Read each chapter in three passes: first for conceptual flow, second to highlight scientists, values, and exceptions, and third by solving a Challenger chapter mock test immediately afterward.'
  ],
  'assertion-reasoning-tricks' => [
    'tag' => 'Exam Technique',
    'title' => 'Cracking Assertion-Reasoning & Statement-Based MCQs',
    'body' => 'Always evaluate Assertion (A) and Reason (R) independently first. Only if both are true, insert the word "BECAUSE" between A and R to verify whether R is the exact scientific cause of A. Practice all 4 Assertion-Reasoning papers in BioEazy Analytica series.'
  ],
  'last-90-days-mock-plan' => [
    'tag' => 'Study Plan',
    'title' => 'How to Schedule 100 BioEazy Mock Tests Before NEET',
    'body' => 'Start with Challenger Tests (1–30) alongside your chapter revision, move to Progress Tests (1–10) for multi-chapter retention, and finish with 11th/12th Master Tests and Mega Tests (1–20) in strict 180-minute exam conditions.'
  ],
];
$art = $articles[$slug] ?? $articles['ncert-line-by-line-strategy'];
$pageTitle = $art['title'] . ' — BioEazy Blog';
$activePage = 'blog';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad bg-white">
    <div class="container-xl" style="max-width:820px;">
      <a href="blog" class="btn btn-outline-emerald btn-sm mb-4">← Back to Blog</a>
      <span class="section-badge"><?= htmlspecialchars($art['tag']) ?></span>
      <h1 class="fw-bold mb-4"><?= htmlspecialchars($art['title']) ?></h1>
      <div class="bio-card p-4 p-md-5 mb-4">
        <p class="lead text-muted mb-4"><?= htmlspecialchars($art['body']) ?></p>
        <a href="test-series" class="btn btn-emerald">Practice Related Mock Tests →</a>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
