<?php
$pageTitle = 'Student Login (Demo) — BioEazy';
$activePage = 'login';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad section-mint-soft">
    <div class="container-xl" style="max-width:480px;">
      <div class="bio-card p-4 p-md-5">
        <span class="section-badge">Browser Demo Auth</span>
        <h1 class="h3 fw-bold mb-2">Student Login</h1>
        <p class="small text-muted mb-4">Sign in locally to view your Student Dashboard and mock test attempts (no server database connected).</p>
        <form id="loginDemoForm" novalidate>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email Address</label>
            <input type="email" id="loginEmail" class="form-control" required placeholder="student@example.com" />
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" id="loginPassword" class="form-control" required minlength="6" placeholder="Minimum 6 characters" />
          </div>
          <button type="submit" class="btn btn-emerald w-100 fw-semibold">Login to Dashboard (Demo)</button>
          <div id="loginStatus" class="small text-success fw-semibold mt-3 hidden"></div>
        </form>
        <div class="text-center small text-muted mt-3">
          New to BioEazy? <a href="register" class="fw-semibold" style="color:var(--bio-emerald);">Create Demo Account</a>
        </div>
      </div>
    </div>
  </section>
</main>
<script type="module">
  import { bindDemoForm } from './assets/js/forms.js';
  bindDemoForm('loginDemoForm', 'loginStatus', () => {
    const email = document.getElementById('loginEmail').value.trim();
    const existing = JSON.parse(localStorage.getItem('bioeazy_demo_student') || 'null');
    const name = existing?.name || email.split('@')[0];
    localStorage.setItem('bioeazy_demo_student', JSON.stringify({ name, email }));
    setTimeout(() => { window.location.href = 'student-dashboard'; }, 500);
    return `Demo session started for ${email}. Redirecting to dashboard...`;
  });
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
