<?php
$pageTitle = 'NEET Results & Student Achievements — BioEazy';
$activePage = 'results';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="text-center mb-5">
        <span class="section-badge">Hall of Fame</span>
        <h1 class="fw-bold">NEET &amp; CUET Student Achievements</h1>
        <p class="text-muted mx-auto" style="max-width:600px;">Dedicated NCERT revision and 100 full-length mock papers help students convert potential into top medical seats.</p>
      </div>

      <div class="row g-3 mb-5 reveal-grid">
        <div class="col-6 col-md-3">
          <div class="bio-card p-4 text-center">
            <div class="fs-2 fw-bold" style="color:var(--bio-emerald);" data-count-to="685">685</div>
            <div class="small text-muted">Highest NEET Score / 720</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="bio-card p-4 text-center">
            <div class="fs-2 fw-bold" style="color:var(--bio-deep);" data-count-to="360">360</div>
            <div class="small text-muted">Target Biology Score / 360</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="bio-card p-4 text-center">
            <div class="fs-2 fw-bold" style="color:var(--bio-gold);" data-count-to="18000" data-count-suffix="+">18,000+</div>
            <div class="small text-muted">Practice MCQs Solved</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="bio-card p-4 text-center">
            <div class="fs-2 fw-bold" style="color:var(--bio-bright);" data-count-to="98" data-count-suffix="%">98%</div>
            <div class="small text-muted">NCERT Concept Match</div>
          </div>
        </div>
      </div>

      <div class="row g-4 reveal-grid">
        <?php
        $toppers = [
          ['name' => 'Ananya Deshmukh', 'score' => '685 / 720', 'bio' => '360 / 360 Biology', 'col' => 'AIIMS Nagpur', 'quote' => 'Solving all 20 Mega Tests and Analytica Assertion-Reasoning papers boosted my speed and accuracy.'],
          ['name' => 'Karan Malhotra', 'score' => '670 / 720', 'bio' => '350 / 360 Biology', 'col' => 'VMMC & Safdarjung', 'quote' => 'BioEazy NCERT Summary MCQs and Diagram tests covered every tricky line asked in the exam.'],
          ['name' => 'Priya Nair', 'score' => '99.8 %ile', 'bio' => 'CUET Bio Topper', 'col' => 'Delhi University', 'quote' => 'The Statement-Based and Column Match series made CUET Biology feel effortless.'],
        ];
        foreach ($toppers as $t): ?>
          <div class="col-md-4">
            <div class="bio-card p-4">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge fs-6" style="background:var(--bio-deep); color:#fff;"><?= htmlspecialchars($t['score']) ?></span>
                <span class="badge" style="background:var(--bio-mint); color:var(--bio-deep);"><?= htmlspecialchars($t['bio']) ?></span>
              </div>
              <p class="small text-muted fst-italic mb-3">"<?= htmlspecialchars($t['quote']) ?>"</p>
              <div class="fw-bold"><?= htmlspecialchars($t['name']) ?></div>
              <div class="small fw-semibold" style="color:var(--bio-emerald);"><?= htmlspecialchars($t['col']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
