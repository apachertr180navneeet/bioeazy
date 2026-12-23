import { ALL_TESTS } from '../../js/catalog.js';

const dashRoot = document.getElementById('studentDashboardRoot');

function getStudentDemo() {
  try {
    return JSON.parse(localStorage.getItem('bioeazy_demo_student') || 'null');
  } catch {
    return null;
  }
}

function getAttempts() {
  const list = [];
  for (const t of ALL_TESTS) {
    try {
      const raw = localStorage.getItem(`bioeazy_attempt_${t.id}`);
      if (!raw) continue;
      const parsed = JSON.parse(raw);
      const answered = parsed?.answers ? Object.keys(parsed.answers).length : 0;
      if (parsed?.submitted || parsed?.started) {
        list.push({
          id: t.id,
          title: t.title,
          answered,
          total: t.questionCount,
          submitted: Boolean(parsed.submitted)
        });
      }
    } catch {
      // skip
    }
  }
  return list;
}

if (dashRoot) {
  const student = getStudentDemo();
  const attempts = getAttempts();
  const completed = attempts.filter((a) => a.submitted).length;
  const inProgress = attempts.filter((a) => !a.submitted).length;

  dashRoot.innerHTML = `
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <span class="section-badge">Student Dashboard</span>
        <h1 class="fw-bold mb-1">Welcome, ${student?.name ? student.name : 'NEET Aspirant'}!</h1>
        <p class="text-muted mb-0">
          ${student?.email ? `Signed in: ${student.email}` : 'Sign in or register to personalize your profile.'}
          ${student?.subscription ? ` · Active Plan: <strong>${student.subscription.plan.toUpperCase()} (${student.subscription.duration} · ₹${student.subscription.amountInr})</strong>` : ''}
        </p>
      </div>
      <div class="d-flex gap-2">
        <a href="test-series" class="btn btn-emerald btn-sm px-3">Launch Mock Test</a>
        ${student ? `<button type="button" id="demoLogoutBtn" class="btn btn-outline-emerald btn-sm px-3">Sign Out (Demo)</button>` : `<a href="login" class="btn btn-outline-emerald btn-sm px-3">Demo Login</a>`}
      </div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="bio-card p-3 text-center">
          <div class="fs-3 fw-bold" style="color:var(--bio-emerald);">${completed}</div>
          <div class="small text-muted">Completed Tests</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="bio-card p-3 text-center">
          <div class="fs-3 fw-bold" style="color:var(--bio-gold);">${inProgress}</div>
          <div class="small text-muted">In Progress</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="bio-card p-3 text-center">
          <div class="fs-3 fw-bold" style="color:var(--bio-deep);">100</div>
          <div class="small text-muted">Available Papers</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="bio-card p-3 text-center">
          <div class="fs-3 fw-bold" style="color:var(--bio-bright);">18,000</div>
          <div class="small text-muted">Total MCQs</div>
        </div>
      </div>
    </div>

    <div class="bio-card p-4">
      <h5 class="fw-bold mb-3">Recent Mock Test Activity</h5>
      ${
        attempts.length === 0
          ? `<p class="text-muted mb-0">No mock tests attempted yet in this browser. <a href="test/challenger-test-1" class="fw-semibold">Start Challenger Test - 1 →</a></p>`
          : `<div class="table-responsive"><table class="table align-middle mb-0">
              <thead><tr><th>Mock Test</th><th>Progress</th><th>Status</th><th>Action</th></tr></thead>
              <tbody>
                ${attempts.map((a) => `
                  <tr>
                    <td><strong>${a.title}</strong></td>
                    <td>${a.answered} / ${a.total} MCQs</td>
                    <td><span class="status-pill ${a.submitted ? 'status-done' : 'status-progress'}">${a.submitted ? 'Submitted' : 'In Progress'}</span></td>
                    <td><a href="test/${encodeURIComponent(a.id)}" class="btn btn-sm btn-emerald">${a.submitted ? 'View Scorecard' : 'Resume'}</a></td>
                  </tr>
                `).join('')}
              </tbody>
            </table></div>`
      }
    </div>
  `;

  document.getElementById('demoLogoutBtn')?.addEventListener('click', () => {
    localStorage.removeItem('bioeazy_demo_student');
    window.location.reload();
  });
}
