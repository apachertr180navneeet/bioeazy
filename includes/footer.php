  <!-- Deep Green Compact Footer -->
  <footer class="bio-footer pt-4 pb-3 mt-auto" id="siteFooter">
    <div class="container-xl position-relative">
      <div class="row g-3 g-lg-4 pb-3 border-bottom border-light border-opacity-10 align-items-start">
        <div class="col-lg-4">
          <div class="d-flex align-items-center justify-content-center justify-content-lg-start gap-2 mb-2">
            <img src="assets/images/logo/bioeazy-logo.png" alt="BioEazy" class="bg-white rounded-3 p-1" style="height:38px; width:auto; object-fit:contain;" />
            <div class="text-start">
              <span class="fs-5 fw-bold text-white d-block" style="font-family:'Poppins',sans-serif; line-height:1.1;">BioEazy</span>
              <span class="badge" style="background:var(--bio-gold); color:#172B25; font-size:0.68rem;">NEET Biology</span>
            </div>
          </div>
          <p class="small opacity-75 mb-2 footer-desc-mobile">
            100 NEET Mock Tests · 18,000+ NCERT MCQs · Class 11 &amp; 12 Biology.
          </p>
          <div class="d-flex justify-content-center justify-content-lg-start gap-2">
            <a href="https://www.youtube.com/@bioeazy" target="_blank" rel="noopener noreferrer" class="social-pill-btn" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            <a href="contact" class="social-pill-btn" aria-label="Telegram"><i class="bi bi-telegram"></i></a>
            <a href="contact" class="social-pill-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="contact" class="social-pill-btn" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-6 col-lg-2">
          <h6 class="text-white fw-semibold mb-2">Explore</h6>
          <ul class="list-unstyled small d-flex flex-column gap-1 mb-0">
            <li><a href="about">About BioEazy</a></li>
            <li><a href="courses">Biology Courses</a></li>
            <li><a href="study-material">Study Material</a></li>
            <li><a href="test-series">100 Mock Tests</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-2">
          <h6 class="text-white fw-semibold mb-2">Student Hub</h6>
          <ul class="list-unstyled small d-flex flex-column gap-1 mb-0">
            <li><a href="pricing">Pricing &amp; Plans</a></li>
            <li><a href="results">NEET Results</a></li>
            <li><a href="faculty">Our Faculty</a></li>
            <li><a href="blog">Biology Blog</a></li>
            <li><a href="student-dashboard">Dashboard</a></li>
          </ul>
        </div>

        <div class="col-lg-4">
          <h6 class="text-white fw-semibold mb-2">Policies &amp; Updates</h6>
          <form id="footerNewsletterForm" class="d-none d-md-flex gap-2 mb-2">
            <input type="email" class="form-control form-control-sm" required placeholder="Enter your email for updates" />
            <button type="submit" class="btn btn-sm fw-semibold text-nowrap" style="background:var(--bio-gold); color:#172B25;">Subscribe</button>
          </form>
          <div id="newsletterStatus" class="small mb-2 hidden" style="color:var(--bio-mint);"></div>
          <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-2 gap-md-3 small footer-legal-links">
            <a href="privacy-policy">Privacy Policy</a>
            <a href="terms">Terms</a>
            <a href="refund-policy">Refund Policy</a>
            <a href="shipping-policy">Shipping Policy</a>
            <a href="disclaimer">Disclaimer</a>
          </div>
        </div>
      </div>

      <div class="d-flex flex-wrap justify-content-center justify-content-md-between align-items-center pt-3 gap-1 small opacity-75 footer-bottom-bar">
        <span>© 2026 BioEazy. All rights reserved.</span>
        <span>Design and Developed by GSGWebsoft</span>
      </div>
    </div>
  </footer>

  <!-- Back-to-Top -->
  <button type="button" class="back-to-top-btn" id="backToTopBtn" aria-label="Back to top">
    <i class="bi bi-arrow-up"></i>
  </button>

  <!-- Command Palette Search Modal (Ctrl+K or /) -->
  <div class="cmd-backdrop hidden" id="searchBarPanel" role="dialog" aria-modal="true" aria-label="Search Mock Tests">
    <div class="cmd-modal">
      <div class="cmd-input-row">
        <i class="bi bi-search" style="color:var(--bio-emerald);"></i>
        <input type="search" id="globalSearchInput" placeholder="Search 100 NEET mock tests (e.g. Challenger 1, Mega 5, Diagram)..." autocomplete="off" />
        <button type="button" class="btn btn-sm btn-light border" id="searchCloseBtn">Esc</button>
      </div>
      <div class="cmd-results hidden" id="searchResultsDropdown"></div>
    </div>
  </div>

  <!-- Libraries: Bootstrap 5.3, GSAP + ScrollTrigger, Three.js -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <script type="module" src="assets/js/main.js"></script>
</body>
</html>
