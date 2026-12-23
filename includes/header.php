<?php
$pageTitle = $pageTitle ?? 'BioEazy — 360 in NEET Biology';
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="icon" type="image/png" href="assets/images/logo/bioeazy-logo.png" />
  <script>
    (function () {
      var p = window.location.pathname;
      var base = p.replace(/\/(home|about|courses|course-details|study-material|test-series|results|faculty|blog|blog-details|contact|login|register|student-dashboard|privacy-policy|terms|disclaimer|pricing|refund-policy|shipping-policy|youtube)(\/.*)?$/i, '/')
                  .replace(/\/test\/[^/]+\/?$/i, '/')
                  .replace(/\/[a-z0-9_-]+\.php$/i, '/');
      if (!base.endsWith('/')) base += '/';
      var el = document.createElement('base');
      el.href = base;
      document.head.appendChild(el);

      try {
        var savedTheme = localStorage.getItem('bioeazy_theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
      } catch (e) {}
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <header class="sticky-top bio-navbar" id="siteHeader">
    <nav class="navbar navbar-expand-xl bg-transparent py-2">
      <div class="container-xl">
        <a class="navbar-brand d-flex align-items-center gap-2 flex-shrink-0 text-nowrap" href="./">
          <img src="assets/images/logo/bioeazy-logo.png" alt="BioEazy Logo" class="brand-logo-img" style="height:44px; width:auto; object-fit:contain;" />
          <div class="text-start">
            <span class="brand-name d-block">BioEazy</span>
            <span class="brand-tagline d-block">360 IN NEET BIOLOGY</span>
          </div>
        </a>

        <div class="d-flex align-items-center gap-2 d-xl-none">
          <button type="button" class="btn btn-sm theme-toggle-btn" aria-label="Toggle Dark or Bright Mode" title="Switch Theme">
            <i class="bi bi-moon-stars-fill theme-icon-moon"></i>
            <i class="bi bi-sun-fill theme-icon-sun hidden"></i>
          </button>
          <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarCollapse" aria-controls="mainNavbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
        </div>

        <div class="collapse navbar-collapse" id="mainNavbarCollapse">
          <ul class="navbar-nav mx-auto mb-2 mb-xl-0 align-items-xl-center gap-xl-1" id="mainNav">
            <li class="nav-item"><a class="nav-link text-nowrap <?= $activePage === 'home' ? 'active' : '' ?>" href="./">Home</a></li>
            <li class="nav-item">
              <a class="nav-link nav-link-featured text-nowrap d-inline-flex align-items-center gap-1 <?= $activePage === 'test-series' ? 'active' : '' ?>" href="test-series">
                <i class="bi bi-lightning-charge-fill"></i><span>Test Series</span>
                <span class="badge rounded-pill" style="background:var(--bio-gold); color:#172B25; font-size:0.68rem;">100</span>
              </a>
            </li>
            <li class="nav-item"><a class="nav-link text-nowrap <?= $activePage === 'pricing' ? 'active' : '' ?>" href="pricing">Pricing</a></li>
            <li class="nav-item"><a class="nav-link text-nowrap <?= $activePage === 'youtube' ? 'active' : '' ?>" href="youtube">YouTube</a></li>
            <li class="nav-item"><a class="nav-link text-nowrap <?= $activePage === 'study-material' ? 'active' : '' ?>" href="study-material">Study Material</a></li>
            <li class="nav-item"><a class="nav-link text-nowrap <?= $activePage === 'courses' ? 'active' : '' ?>" href="courses">Courses</a></li>
            <li class="nav-item"><a class="nav-link text-nowrap <?= $activePage === 'about' ? 'active' : '' ?>" href="about">About</a></li>
            <li class="nav-item"><a class="nav-link text-nowrap <?= $activePage === 'contact' ? 'active' : '' ?>" href="contact">Contact</a></li>
          </ul>

          <div class="d-flex align-items-center justify-content-center gap-2 flex-shrink-0">
            <button type="button" class="btn btn-sm theme-toggle-btn d-none d-xl-inline-flex align-items-center gap-1 px-2" aria-label="Toggle Dark or Bright Mode" title="Switch Dark / Bright Mode">
              <i class="bi bi-moon-stars-fill theme-icon-moon"></i>
              <i class="bi bi-sun-fill theme-icon-sun hidden"></i>
            </button>
            <a href="login" class="btn btn-outline-emerald btn-sm fw-semibold text-nowrap px-3">Login</a>
            <a href="test-series" class="btn btn-emerald btn-sm fw-semibold text-nowrap px-3">Start Test</a>
          </div>
        </div>
      </div>
    </nav>
  </header>
