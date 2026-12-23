<?php
$planParam = $_GET['plan'] ?? 'quarterly';
$plans = [
  'monthly' => ['label' => 'Monthly', 'duration' => '1 Month', 'amount' => 99],
  'quarterly' => ['label' => 'Quarterly', 'duration' => '4 Months', 'amount' => 209],
  'yearly' => ['label' => 'Yearly', 'duration' => '12 Months', 'amount' => 459],
];
$selected = $plans[$planParam] ?? $plans['quarterly'];

$pageTitle = 'Enroll & Select Plan — BioEazy';
$activePage = 'register';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad section-mint-soft">
    <div class="container-xl" style="max-width:580px;">
      <div class="bio-card p-4 p-md-5">
        <span class="section-badge">360 in NEET Biology · Enrollment</span>
        <h1 class="h3 fw-bold mb-2">Create Your BioEazy Account</h1>
        <p class="small text-muted mb-4">Select your Test Series subscription plan below. Razorpay checkout will use the exact selected plan amount.</p>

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
              <label class="form-label small fw-semibold">Subscription Plan</label>
              <select id="regPlanSelect" class="form-select">
                <option value="monthly" data-duration="1 Month" data-amount="99" <?= $planParam === 'monthly' ? 'selected' : '' ?>>Monthly — 1 Month (₹99)</option>
                <option value="quarterly" data-duration="4 Months" data-amount="209" <?= $planParam === 'quarterly' ? 'selected' : '' ?>>Quarterly — 4 Months (₹209)</option>
                <option value="yearly" data-duration="12 Months" data-amount="459" <?= $planParam === 'yearly' ? 'selected' : '' ?>>Yearly — 12 Months (₹459)</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Password</label>
              <input type="password" class="form-control" required minlength="6" placeholder="Min 6 chars" />
            </div>
          </div>

          <div class="p-3 rounded-3 mb-3" style="background:var(--bio-mint); border:1px solid var(--bio-border);">
            <div class="d-flex justify-content-between small fw-semibold">
              <span>Selected Plan: <strong id="summaryPlanName"><?= htmlspecialchars($selected['label']) ?> (<span id="summaryDuration"><?= htmlspecialchars($selected['duration']) ?></span>)</strong></span>
              <span style="color:var(--bio-deep);">Payable: ₹<span id="summaryAmount"><?= (int)$selected['amount'] ?></span></span>
            </div>
            <input type="hidden" id="razorpayAmountInr" value="<?= (int)$selected['amount'] ?>" />
            <input type="hidden" id="razorpayAmountPaise" value="<?= (int)$selected['amount'] * 100 ?>" />
          </div>

          <button type="submit" class="btn btn-emerald w-100 fw-semibold">Save Plan &amp; Open Dashboard →</button>
          <div id="regStatus" class="small text-success fw-semibold mt-3 hidden"></div>
        </form>
        <div class="text-center small text-muted mt-3">
          Already registered? <a href="login" class="fw-semibold" style="color:var(--bio-emerald);">Login here</a>
        </div>
      </div>
    </div>
  </section>
</main>
<script type="module">
  import { bindDemoForm } from './assets/js/forms.js';

  const planSelect = document.getElementById('regPlanSelect');
  function syncPlanSummary() {
    const opt = planSelect.options[planSelect.selectedIndex];
    const duration = opt.getAttribute('data-duration');
    const amount = Number(opt.getAttribute('data-amount'));
    document.getElementById('summaryPlanName').innerHTML = `${opt.value.charAt(0).toUpperCase() + opt.value.slice(1)} (<span id="summaryDuration">${duration}</span>)`;
    document.getElementById('summaryAmount').textContent = String(amount);
    document.getElementById('razorpayAmountInr').value = String(amount);
    document.getElementById('razorpayAmountPaise').value = String(amount * 100);
  }
  planSelect?.addEventListener('change', syncPlanSummary);

  bindDemoForm('registerDemoForm', 'regStatus', () => {
    const name = document.getElementById('regName').value.trim();
    const email = document.getElementById('regEmail').value.trim();
    const opt = planSelect.options[planSelect.selectedIndex];
    const subscription = {
      plan: opt.value,
      duration: opt.getAttribute('data-duration'),
      amountInr: Number(opt.getAttribute('data-amount')),
      amountPaise: Number(opt.getAttribute('data-amount')) * 100
    };
    localStorage.setItem('bioeazy_demo_student', JSON.stringify({ name, email, subscription }));
    setTimeout(() => { window.location.href = 'student-dashboard'; }, 600);
    return `Saved ${subscription.plan} (${subscription.duration} · ₹${subscription.amountInr}) for ${name}. Opening dashboard...`;
  });
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
