<?php
$pageTitle = 'Contact & FAQ — BioEazy';
$activePage = 'contact';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-pad section-mint-soft">
    <div class="container-xl">
      <div class="row g-4 align-items-start">
        <div class="col-lg-5">
          <span class="section-badge">Contact &amp; Support</span>
          <h1 class="fw-bold mb-3">Get in Touch with BioEazy</h1>
          <p class="text-muted mb-4">Have questions about NEET Biology mock tests, NCERT notes, or courses? Reach out or check our FAQs below.</p>
          <div class="bio-card p-4 mb-4">
            <div class="d-flex flex-column gap-3 small">
              <div><i class="bi bi-envelope-fill me-2" style="color:var(--bio-emerald);"></i><strong>Official Email:</strong> <a href="mailto:bioeazy2020@gmail.com">bioeazy2020@gmail.com</a></div>
              <div><i class="bi bi-youtube text-danger me-2"></i><strong>YouTube:</strong> <a href="youtube">BioEazy Official Channel</a></div>
              <div><i class="bi bi-clock-fill me-2" style="color:var(--bio-gold);"></i><strong>Hours:</strong> Mon–Sat, 9 AM – 7 PM IST</div>
            </div>
          </div>

          <!-- FAQ Accordion -->
          <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
              <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Are all 100 NEET mock tests free?</button></h2>
              <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body small text-muted">Yes! All 100 full-length mock tests (18,000 MCQs) are accessible without login.</div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">What marking scheme is used?</button></h2>
              <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body small text-muted">Latest NTA NEET pattern: +4 for correct, -1 for incorrect, and 0 for unattempted questions.</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="bio-card p-4 p-md-5">
            <h4 class="fw-bold mb-1">Send an Enquiry</h4>
            <p class="small text-muted mb-4">Validates your message and opens your default mail client (no server mail relay configured).</p>
            <form id="contactForm" novalidate>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Full Name</label>
                  <input type="text" id="cName" class="form-control" required placeholder="Enter your name" />
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Target Exam</label>
                  <select id="cExam" class="form-select">
                    <option>NEET UG 2027</option>
                    <option>CUET Biology</option>
                    <option>Class 11</option>
                    <option>Class 12</option>
                  </select>
                </div>
                <div class="col-12">
                  <label class="form-label small fw-semibold">Email</label>
                  <input type="email" id="cEmail" class="form-control" required placeholder="you@example.com" />
                </div>
                <div class="col-12">
                  <label class="form-label small fw-semibold">Message</label>
                  <textarea id="cMsg" class="form-control" rows="4" required placeholder="Write your question..."></textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-emerald px-4 fw-semibold">Prepare Email Enquiry <i class="bi bi-send ms-1"></i></button>
                  <div id="contactStatus" class="small text-success fw-semibold mt-3 hidden"></div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<script type="module">
  import { bindDemoForm } from './assets/js/forms.js';
  bindDemoForm('contactForm', 'contactStatus', () => {
    const name = document.getElementById('cName').value.trim();
    const exam = document.getElementById('cExam').value;
    const email = document.getElementById('cEmail').value.trim();
    const msg = document.getElementById('cMsg').value.trim();
    const subject = encodeURIComponent(`BioEazy Enquiry (${exam}) from ${name}`);
    const body = encodeURIComponent(`Name: ${name}\nEmail: ${email}\nExam: ${exam}\n\n${msg}`);
    window.location.href = `mailto:bioeazy2020@gmail.com?subject=${subject}&body=${body}`;
    return 'Opening your email app with the pre-filled enquiry.';
  });
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
