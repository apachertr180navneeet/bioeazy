<?php
$pageTitle = 'BioEazy YouTube Lectures (Class 11 & 12) — 360 in NEET Biology';
$activePage = 'youtube';
include __DIR__ . '/includes/header.php';

$ytRaw = @file_get_contents(__DIR__ . '/data/youtube-videos.json');
$ytData = $ytRaw ? json_decode($ytRaw, true) : ['channelUrl' => 'https://www.youtube.com/@bioeazy', 'classes' => []];
?>
<main>
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="text-center mb-4">
        <span class="section-badge">BioEazy YouTube</span>
        <h1 class="fw-bold mb-2">Class &amp; Chapter-Wise Biology Video Lectures</h1>
        <p class="lead mb-3">Watch NCERT line-by-line explanations and NEET PYQ discussions organized by Class 11 &amp; Class 12 chapters.</p>
        <a href="<?= htmlspecialchars($ytData['channelUrl'] ?? 'https://www.youtube.com/@bioeazy') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-danger btn-sm px-4 fw-semibold">
          <i class="bi bi-youtube me-1"></i>Open BioEazy YouTube Channel
        </a>
      </div>

      <!-- Class Switcher Tabs -->
      <div class="filter-pills mb-4" id="ytClassTabs">
        <button type="button" class="filter-pill active" data-yt-class="all">All Classes</button>
        <?php foreach ($ytData['classes'] ?? [] as $cls): ?>
          <button type="button" class="filter-pill" data-yt-class="<?= htmlspecialchars($cls['id']) ?>"><?= htmlspecialchars($cls['label']) ?></button>
        <?php endforeach; ?>
      </div>

      <!-- Chapter-Wise Video Sections -->
      <?php foreach ($ytData['classes'] ?? [] as $cls): ?>
        <div class="yt-class-block mb-5" data-yt-block="<?= htmlspecialchars($cls['id']) ?>">
          <h3 class="fw-bold mb-3"><?= htmlspecialchars($cls['label']) ?></h3>
          <div class="row g-4 reveal-grid">
            <?php foreach ($cls['chapters'] ?? [] as $ch): ?>
              <div class="col-md-6 col-lg-4">
                <div class="bio-card p-3 d-flex flex-column justify-content-between">
                  <div>
                    <div class="rounded-3 mb-3 p-4 text-white d-flex flex-column align-items-center justify-content-center" style="background:linear-gradient(135deg,#123C32,#16845B); min-height:165px;">
                      <?php if (!empty($ch['videoId'])): ?>
                        <div class="ratio ratio-16x9 w-100 rounded overflow-hidden">
                          <iframe src="https://www.youtube.com/embed/<?= htmlspecialchars($ch['videoId']) ?>" title="<?= htmlspecialchars($ch['title']) ?>" allowfullscreen loading="lazy"></iframe>
                        </div>
                      <?php else: ?>
                        <i class="bi bi-play-circle-fill fs-1 mb-2" style="color:var(--bio-gold);"></i>
                        <span class="badge bg-white text-dark"><?= htmlspecialchars($cls['label']) ?> · <?= htmlspecialchars($ch['chapterNo']) ?></span>
                      <?php endif; ?>
                    </div>
                    <span class="badge mb-2" style="background:var(--bio-mint); color:var(--bio-deep);"><?= htmlspecialchars($ch['chapterNo'] . ' · ' . $ch['chapterName']) ?></span>
                    <h6 class="fw-bold mb-2"><?= htmlspecialchars($ch['title']) ?></h6>
                  </div>
                  <a href="<?= htmlspecialchars($ch['youtubeUrl']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-emerald btn-sm w-100 fw-semibold mt-2">
                    <i class="bi bi-youtube text-danger me-1"></i>Watch on YouTube →
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<script>
  document.querySelectorAll('[data-yt-class]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = btn.getAttribute('data-yt-class');
      document.querySelectorAll('[data-yt-class]').forEach(function (b) { b.classList.toggle('active', b === btn); });
      document.querySelectorAll('[data-yt-block]').forEach(function (blk) {
        blk.classList.toggle('hidden', target !== 'all' && blk.getAttribute('data-yt-block') !== target);
      });
    });
  });
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
