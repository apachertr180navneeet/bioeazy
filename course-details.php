<?php
$slug = $_GET['course'] ?? 'sankalp-neet';
$catalog = [
  'sankalp-neet' => ['title' => '360 in NEET Biology + Full Mock Batch', 'cat' => 'NEET UG', 'inst' => 'BioEazy Academic Team', 'test' => 'test/challenger-test-1', 'desc' => 'Complete Class 11 & 12 Biology syllabus with interactive molecular models, NCERT line-by-line notes, and 100 full-length mock tests.'],
  'cuet-biology-mastery' => ['title' => 'CUET UG Biology NCERT Mastery', 'cat' => 'CUET Biology', 'inst' => 'BioEazy Academic Team', 'test' => 'test/statement-based-1', 'desc' => 'Focused CUET domain preparation covering Assertion-Reason, Statement-Based, and NCERT Diagram MCQs.'],
  'class-11-foundation' => ['title' => 'Class 11 Biology (Boards + NEET)', 'cat' => 'Class 11', 'inst' => 'BioEazy Academic Team', 'test' => 'test/11th-master-test-1', 'desc' => 'Build rock-solid fundamentals across Diversity in Living World, Cell Biology, Plant Physiology & Human Physiology.'],
  'class-12-rankers' => ['title' => 'Class 12 Biology (Genetics & Biotech)', 'cat' => 'Class 12', 'inst' => 'BioEazy Academic Team', 'test' => 'test/12th-master-test-1', 'desc' => 'Master Reproduction, Genetics, Molecular Inheritance, Biotechnology & Ecology for Boards + NEET.'],
];
$course = $catalog[$slug] ?? $catalog['sankalp-neet'];
$pageTitle = $course['title'] . ' — BioEazy';
$activePage = 'courses';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad bg-white">
    <div class="container-xl">
      <a href="courses" class="btn btn-outline-emerald btn-sm mb-4">← Back to Courses</a>
      <div class="row g-5 align-items-center">
        <div class="col-lg-7">
          <span class="section-badge"><?= htmlspecialchars($course['cat']) ?></span>
          <h1 class="fw-bold mb-3"><?= htmlspecialchars($course['title']) ?></h1>
          <p class="lead text-muted mb-4"><?= htmlspecialchars($course['desc']) ?></p>
          <ul class="list-unstyled d-flex flex-column gap-2 mb-4">
            <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>Mentor: <strong><?= htmlspecialchars($course['inst']) ?></strong></li>
            <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>Includes interactive DNA &amp; Cell visualizations</li>
            <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>Instant access to 18,000+ NCERT MCQs &amp; CBT simulator</li>
          </ul>
          <div class="d-flex flex-wrap gap-3">
            <a href="<?= htmlspecialchars($course['test']) ?>" class="btn btn-emerald btn-lg">Start Practice Test →</a>
            <a href="register" class="btn btn-outline-emerald btn-lg">Enroll Now (Demo)</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="bio-card p-4" style="background:linear-gradient(135deg,#F7FAF8,#D9F5E8);">
            <div class="asset-3d-stage" data-3d-model="dna" data-3d-label="3D Course Visual"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
