<?php
$pageTitle = 'Student Registration (Demo) — BioEazy';
$activePage = 'register';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad section-mint-soft">
    <div class="container-xl" style="max-width:540px;">
      <div class="bio-card p-4 p-md-5">
        <span class="section-badge">Browser Demo Registration</span>
        <h1 class="h3 fw-bold mb-2">Create Your BioEazy Profile</h1>
        <p class="small text-muted mb-4">Saves your demo profile in browser storage to track your 100 NEET mock test attempts.</p>
        <form id="registerDemoForm" novalidate>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Full Name</label>
            <input type="text" id="regName" class="form-control" required placeholder="e.g. Ananya Sharma" />
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email Address</label>
            <input type="email" id="regEmail" class="form-control" required placeholder="student@example.com" />
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Target Exam</label>
              <select id="regExam" class="form-select">
                <option>NEET UG 2027</option>
                <option>CUET Biology</option>
                <option>Class 11</option>
                <option>Class 12</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Password</label>
              <input type="password" class="form-control" required minlength="6" placeholder="Min 6 chars" />
            </div>
          </div>
          <button type="submit" class="btn btn-emerald w-100 fw-semibold">Enroll &amp; Open Dashboard (Demo)</button>
          <div id="regStatus" class="small text-success fw-semibold mt-3 hidden"></div>
        </form>
        <div class="text-center small text-muted mt-3">
          Already have a demo profile? <a href="login" class="fw-semibold" style="color:var(--bio-emerald);">Login here</a>
        </div>
      </div>
    </div>
  </section>
</main>
<script type="module">
  import { bindDemoForm } from './assets/js/forms.js';
  bindDemoForm('registerDemoForm', 'regStatus', () => {
    const name = document.getElementById('regName').value.trim();
    const email = document.getElementById('regEmail').value.trim();
    const exam = document.getElementById('regExam').value;
    localStorage.setItem('bioeazy_demo_student', JSON.stringify({ name, email, exam }));
    setTimeout(() => { window.location.href = 'student-dashboard'; }, 600);
    return `Demo profile saved in browser for ${name}. Opening dashboard...`;
  });
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
