<?php
$pageTitle = 'Test Series Pricing (₹99 / ₹209 / ₹459) — BioEazy';
$activePage = 'pricing';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="text-center mb-5">
        <span class="section-badge">360 in NEET Biology · Subscription Plans</span>
        <h1 class="fw-bold">BioEazy Test Series Pricing (INR)</h1>
        <p class="lead mx-auto" style="max-width:620px;">
          Choose your Test Series plan in Indian Rupees (₹). Online payments via Razorpay (UPI, Cards, NetBanking) will be enabled upon live launch.
        </p>
      </div>

      <div class="row g-4 reveal-grid">
        <div class="col-md-4">
          <div class="bio-card p-4 d-flex flex-column justify-content-between">
            <div>
              <span class="badge mb-3" style="background:var(--bio-mint); color:var(--bio-deep);">Monthly</span>
              <h4 class="fw-bold">1 Month Plan</h4>
              <div class="fs-2 fw-bold my-3" style="color:var(--bio-emerald);">₹99 <span class="fs-6 fw-normal text-muted">/ 1 Month</span></div>
              <ul class="list-unstyled small d-flex flex-column gap-2 text-muted mb-4">
                <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>All 100 NEET Mock Test Papers</li>
                <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>18,000+ NCERT MCQs &amp; Solutions</li>
                <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>Duration: 1 Month (30 Days)</li>
              </ul>
            </div>
            <a href="register?plan=monthly&duration=1+Month&amount=99" class="btn btn-outline-emerald w-100 fw-semibold">Choose Monthly (₹99) →</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="bio-card p-4 d-flex flex-column justify-content-between" style="border:2px solid var(--bio-emerald);">
            <div>
              <span class="badge mb-3" style="background:var(--bio-gold); color:#172B25;">Quarterly · Most Popular</span>
              <h4 class="fw-bold">4 Months Plan</h4>
              <div class="fs-2 fw-bold my-3" style="color:var(--bio-deep);">₹209 <span class="fs-6 fw-normal text-muted">/ 4 Months</span></div>
              <ul class="list-unstyled small d-flex flex-column gap-2 text-muted mb-4">
                <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>All 100 Full-Length NEET Papers</li>
                <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>18,000+ MCQs &amp; Detailed Solutions</li>
                <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>Duration: 4 Months (Save 47%)</li>
              </ul>
            </div>
            <a href="register?plan=quarterly&duration=4+Months&amount=209" class="btn btn-emerald w-100 fw-semibold">Choose Quarterly (₹209) →</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="bio-card p-4 d-flex flex-column justify-content-between">
            <div>
              <span class="badge mb-3" style="background:var(--bio-mint); color:var(--bio-deep);">Yearly · Best Value</span>
              <h4 class="fw-bold">12 Months Plan</h4>
              <div class="fs-2 fw-bold my-3" style="color:var(--bio-emerald);">₹459 <span class="fs-6 fw-normal text-muted">/ 12 Months</span></div>
              <ul class="list-unstyled small d-flex flex-column gap-2 text-muted mb-4">
                <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>Full Year Access to 100 Mock Tests</li>
                <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>18,000+ MCQs + Analytica Series</li>
                <li><i class="bi bi-check-circle-fill me-2" style="color:var(--bio-bright);"></i>Duration: 12 Months (Save 61%)</li>
              </ul>
            </div>
            <a href="register?plan=yearly&duration=12+Months&amount=459" class="btn btn-deep w-100 fw-semibold">Choose Yearly (₹459) →</a>
          </div>
        </div>
      </div>

      <div class="bio-card p-4 mt-4 small text-muted">
        <strong>Payment &amp; Billing Note:</strong> All digital plans are activated immediately upon Razorpay payment confirmation. See our <a href="refund-policy">Refund &amp; Cancellation Policy</a> and <a href="shipping-policy">Digital Delivery Policy</a> for full terms. For billing support, email <a href="mailto:bioeazy2020@gmail.com">bioeazy2020@gmail.com</a>.
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
