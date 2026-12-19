import { ALL_TESTS, TEST_SERIES, syncCustomTests } from './catalog.js';

const rootEl = document.getElementById('mockTestsCatalogRoot');
let activeSeriesFilter = 'all';
const expandedSeries = new Set(['challenger']);

const SERIES_DOT_CLASS = {
  challenger: 'dot-crimson',
  progress: 'dot-amber',
  'master-11': 'dot-emerald',
  'master-12': 'dot-cyan',
  mega: 'dot-indigo',
  analytica: 'dot-purple'
};

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function getAttemptStatus(testId) {
  try {
    const raw = localStorage.getItem(`bioeazy_attempt_${testId}`);
    if (!raw) return { state: 'new', answered: 0 };
    const parsed = JSON.parse(raw);
    const answered = parsed?.answers ? Object.keys(parsed.answers).length : 0;
    if (parsed?.submitted) return { state: 'done', answered };
    if (parsed?.started) return { state: 'progress', answered };
    return { state: 'new', answered: 0 };
  } catch {
    return { state: 'new', answered: 0 };
  }
}

function getGlobalProgressSummary() {
  let completed = 0;
  let inProgress = 0;
  let totalAnswered = 0;

  for (const t of ALL_TESTS) {
    const st = getAttemptStatus(t.id);
    if (st.state === 'done') completed += 1;
    else if (st.state === 'progress') inProgress += 1;
    totalAnswered += st.answered;
  }

  return { completed, inProgress, totalAnswered };
}

function renderTestTile(test) {
  const status = getAttemptStatus(test.id);
  let statusPill = '<span class="status-pill status-ready">180 MCQs</span>';
  let ctaLabel = 'Start';
  let ctaClass = 'btn-primary';
  let progressBar = '';

  if (status.state === 'done') {
    statusPill = '<span class="status-pill status-done">Completed</span>';
    ctaLabel = 'Scorecard';
    ctaClass = 'btn-outline-primary';
    progressBar = `<div class="tile-progress-bar"><div class="tile-progress-fill" style="width:100%; background:#2563EB;"></div></div>`;
  } else if (status.state === 'progress') {
    const pct = Math.min(100, Math.round((status.answered / test.questionCount) * 100));
    statusPill = `<span class="status-pill status-progress">${status.answered}/${test.questionCount}</span>`;
    ctaLabel = 'Resume';
    ctaClass = 'btn-success';
    progressBar = `<div class="tile-progress-bar"><div class="tile-progress-fill" style="width:${pct}%;"></div></div>`;
  }

  return `
    <div class="test-tile">
      <div>
        <div class="test-tile-top">
          <div>
            <div class="test-tile-title">${escapeHtml(test.title)}</div>
            <div class="test-tile-meta">
              <span>${test.questionCount} MCQs · ${test.durationMinutes} min · 720 Marks</span>
            </div>
          </div>
          ${statusPill}
        </div>
        ${progressBar}
      </div>
      <div class="test-tile-footer">
        <span class="small text-muted">+4 / -1 Pattern</span>
        <a href="test/${encodeURIComponent(test.id)}" class="btn btn-sm ${ctaClass}">${ctaLabel} →</a>
      </div>
    </div>
  `;
}

function renderSeriesBody(series) {
  if (series.subCategories && series.subCategories.length > 0) {
    return series.subCategories
      .map((subCat) => {
        const subTests = series.tests.filter((t) => t.subCategory === subCat);
        return `
          <div class="subseries-heading">${escapeHtml(subCat)} · ${subTests.length} Papers</div>
          <div class="test-grid">
            ${subTests.map(renderTestTile).join('')}
          </div>
        `;
      })
      .join('');
  }

  return `
    <div class="test-grid">
      ${series.tests.map(renderTestTile).join('')}
    </div>
  `;
}

function renderCatalog() {
  if (!rootEl) return;
  const summary = getGlobalProgressSummary();
  const visibleSeries = activeSeriesFilter === 'all'
    ? TEST_SERIES
    : TEST_SERIES.filter((s) => s.id === activeSeriesFilter);
  const allExpanded = visibleSeries.every((s) => expandedSeries.has(s.id));

  rootEl.innerHTML = `
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="hero-stat-card d-flex align-items-center justify-content-between">
          <div>
            <div class="fs-4 fw-bold text-primary">${summary.completed} / 100</div>
            <div class="small text-muted">Tests Completed</div>
          </div>
          <i class="bi bi-check2-circle fs-3 text-primary"></i>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="hero-stat-card d-flex align-items-center justify-content-between">
          <div>
            <div class="fs-4 fw-bold text-warning">${summary.inProgress}</div>
            <div class="small text-muted">In Progress</div>
          </div>
          <i class="bi bi-hourglass-split fs-3 text-warning"></i>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="hero-stat-card d-flex align-items-center justify-content-between">
          <div>
            <div class="fs-4 fw-bold text-success">${summary.totalAnswered.toLocaleString()}</div>
            <div class="small text-muted">MCQs Answered</div>
          </div>
          <i class="bi bi-lightning-charge fs-3 text-success"></i>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="hero-stat-card d-flex align-items-center justify-content-between">
          <div>
            <div class="fs-4 fw-bold text-dark">18,000</div>
            <div class="small text-muted">Total Question Bank</div>
          </div>
          <i class="bi bi-journal-check fs-3 text-primary"></i>
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div class="filter-pills" role="tablist" aria-label="Filter test series">
        <button type="button" class="filter-pill ${activeSeriesFilter === 'all' ? 'active' : ''}" data-filter="all">All Series (100)</button>
        ${TEST_SERIES.map((s) => `
          <button type="button" class="filter-pill ${activeSeriesFilter === s.id ? 'active' : ''}" data-filter="${escapeHtml(s.id)}">
            ${escapeHtml(s.id === 'master-11' ? '11th Master' : s.id === 'master-12' ? '12th Master' : s.id.charAt(0).toUpperCase() + s.id.slice(1))} (${s.tests.length})
          </button>
        `).join('')}
      </div>
      <button type="button" class="btn btn-sm btn-outline-secondary" id="toggleAllSeriesBtn">
        ${allExpanded ? 'Collapse All' : 'Expand All'}
      </button>
    </div>

    <div class="series-list" id="seriesList">
      ${visibleSeries.map((series) => {
        const isOpen = activeSeriesFilter !== 'all' || expandedSeries.has(series.id);
        const dotClass = SERIES_DOT_CLASS[series.id] || 'dot-indigo';
        return `
          <article class="series-accordion" data-series="${escapeHtml(series.id)}">
            <button type="button" class="series-header" aria-expanded="${isOpen}">
              <div class="series-title-wrap">
                <div class="series-title-row">
                  <span class="dot ${dotClass}"></span>
                  <span class="series-title">${escapeHtml(series.title)}</span>
                </div>
                <span class="series-subtitle">${escapeHtml(series.description)}</span>
              </div>
              <div class="series-right">
                <span class="series-badge">${series.tests.length} Tests</span>
                <svg class="chevron-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
              </div>
            </button>
            <div class="series-body ${isOpen ? '' : 'hidden'}">
              ${renderSeriesBody(series)}
            </div>
          </article>
        `;
      }).join('')}
    </div>
  `;

  rootEl.querySelectorAll('[data-filter]').forEach((pill) => {
    pill.addEventListener('click', () => {
      activeSeriesFilter = pill.getAttribute('data-filter');
      if (activeSeriesFilter !== 'all') expandedSeries.add(activeSeriesFilter);
      renderCatalog();
    });
  });

  rootEl.querySelector('#toggleAllSeriesBtn')?.addEventListener('click', () => {
    if (allExpanded) visibleSeries.forEach((s) => expandedSeries.delete(s.id));
    else visibleSeries.forEach((s) => expandedSeries.add(s.id));
    renderCatalog();
  });

  rootEl.querySelectorAll('.series-header').forEach((headerBtn) => {
    headerBtn.addEventListener('click', () => {
      const card = headerBtn.closest('.series-accordion');
      const seriesId = card.getAttribute('data-series');
      if (expandedSeries.has(seriesId)) expandedSeries.delete(seriesId);
      else expandedSeries.add(seriesId);
      renderCatalog();
    });
  });
}

syncCustomTests().then(renderCatalog);
