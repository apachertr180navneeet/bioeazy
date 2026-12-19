import { renderResultsView } from './results.js';

const STORAGE_PREFIX = 'bioeazy_attempt_';

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function formatTimer(seconds) {
  const s = Math.max(0, seconds);
  const hrs = Math.floor(s / 3600);
  const mins = Math.floor((s % 3600) / 60);
  const secs = s % 60;
  return [hrs, mins, secs].map((n) => String(n).padStart(2, '0')).join(':');
}

function formatTypeBadge(type) {
  const map = {
    STANDARD: 'Standard MCQ',
    ASSERTION_REASONING: 'Assertion - Reasoning',
    STATEMENT_BASED: 'Statement Based',
    COLUMN_MATCH: 'Column I & II Match',
    MULTIPLE_STATEMENTS: 'Multiple Statements',
    SEQUENCE: 'Sequence Arrangement',
    DIAGRAM_BASED: 'NCERT Diagram Based'
  };
  return map[type] || type || 'MCQ';
}

export function renderTestPage(rootEl, testData, onExit) {
  let timerHandle = null;
  let keyHandler = null;

  const storageKey = `${STORAGE_PREFIX}${testData.id}`;
  const savedRaw = localStorage.getItem(storageKey);
  let savedState = null;
  if (savedRaw) {
    try {
      savedState = JSON.parse(savedRaw);
    } catch {
      savedState = null;
    }
  }

  const questions = testData.questions || [];
  const durationSeconds = (testData.durationMinutes || 180) * 60;

  const state = {
    started: Boolean(savedState?.started),
    submitted: Boolean(savedState?.submitted),
    currentIndex: savedState?.currentIndex || 0,
    subjectFilter: 'ALL',
    answers: savedState?.answers || {},
    marked: savedState?.marked || {},
    visited: savedState?.visited || {},
    remainingSeconds: typeof savedState?.remainingSeconds === 'number'
      ? savedState.remainingSeconds
      : durationSeconds
  };

  function persist() {
    localStorage.setItem(storageKey, JSON.stringify({
      started: state.started,
      submitted: state.submitted,
      currentIndex: state.currentIndex,
      answers: state.answers,
      marked: state.marked,
      visited: state.visited,
      remainingSeconds: state.remainingSeconds
    }));
  }

  function cleanupListeners() {
    if (timerHandle) {
      clearInterval(timerHandle);
      timerHandle = null;
    }
    if (keyHandler) {
      document.removeEventListener('keydown', keyHandler);
      keyHandler = null;
    }
  }

  function submitTest() {
    cleanupListeners();
    state.submitted = true;
    persist();
    rootEl.classList.remove('test-mode-root');
    renderResultsView(rootEl, testData, state.answers, {
      onRetake: () => {
        localStorage.removeItem(storageKey);
        state.started = true;
        state.submitted = false;
        state.currentIndex = 0;
        state.answers = {};
        state.marked = {};
        state.visited = {};
        state.remainingSeconds = durationSeconds;
        persist();
        startActiveTest();
      },
      onBackToHub: () => {
        cleanupListeners();
        onExit();
      }
    });
  }

  function openSubmitModal() {
    const answeredCount = Object.keys(state.answers).length;
    const markedCount = Object.keys(state.marked).length;
    const unansweredCount = Math.max(0, questions.length - answeredCount);

    const modal = document.createElement('div');
    modal.className = 'modal-backdrop';
    modal.innerHTML = `
      <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="submitModalTitle">
        <h3 id="submitModalTitle">Submit ${escapeHtml(testData.title)}?</h3>
        <p style="margin:0; font-size:0.9rem; color:var(--text-secondary);">
          Once submitted, your scorecard and detailed solutions will be generated immediately.
        </p>
        <div class="modal-stats">
          <div class="modal-stat">
            <strong style="color:var(--accent-emerald);">${answeredCount}</strong>
            <span>Answered</span>
          </div>
          <div class="modal-stat">
            <strong style="color:var(--accent-purple);">${markedCount}</strong>
            <span>Marked</span>
          </div>
          <div class="modal-stat">
            <strong style="color:var(--accent-crimson);">${unansweredCount}</strong>
            <span>Unanswered</span>
          </div>
        </div>
        <div style="display:flex; justify-content:flex-end; gap:10px;">
          <button type="button" class="btn btn-secondary" id="cancelSubmitBtn">Keep Testing</button>
          <button type="button" class="btn btn-success" id="confirmSubmitBtn">Confirm Submit</button>
        </div>
      </div>
    `;
    document.body.appendChild(modal);

    modal.querySelector('#cancelSubmitBtn').addEventListener('click', () => modal.remove());
    modal.addEventListener('click', (e) => {
      if (e.target === modal) modal.remove();
    });
    modal.querySelector('#confirmSubmitBtn').addEventListener('click', () => {
      modal.remove();
      submitTest();
    });
  }

  function renderLaunchScreen() {
    rootEl.classList.remove('test-mode-root');
    const bankNotice = testData.isImportedBank
      ? `<span class="status-pill status-ready">Full Bank Loaded (${questions.length} MCQs)</span>`
      : `<span class="status-pill status-progress">Preview Bank (${questions.length} MCQs)</span>`;

    rootEl.innerHTML = `
      <div class="launch-card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
          <button type="button" class="btn btn-sm btn-secondary" id="backToHubBtn">← Back to Mock Tests</button>
          ${bankNotice}
        </div>
        <h2>${escapeHtml(testData.title)}</h2>
        <p style="color:var(--text-secondary); margin:0;">
          NTA NEET Computer-Based Test Simulator · No login required
        </p>

        <div class="launch-specs">
          <div class="launch-spec-box">
            <div class="launch-spec-val">${questions.length}</div>
            <div class="launch-spec-lbl">Questions</div>
          </div>
          <div class="launch-spec-box">
            <div class="launch-spec-val">${testData.durationMinutes || 180}m</div>
            <div class="launch-spec-lbl">Duration</div>
          </div>
          <div class="launch-spec-box">
            <div class="launch-spec-val">${testData.totalMarks || questions.length * 4}</div>
            <div class="launch-spec-lbl">Max Marks</div>
          </div>
          <div class="launch-spec-box">
            <div class="launch-spec-val">+4 / -1</div>
            <div class="launch-spec-lbl">Marking</div>
          </div>
        </div>

        <div class="launch-rules">
          <strong>Exam Instructions</strong>
          <ul>
            <li>Each correct answer awards <strong style="color:var(--accent-emerald);">+4 marks</strong>; each incorrect answer deducts <strong style="color:var(--accent-crimson);">-1 mark</strong>.</li>
            <li>Unattempted questions receive <strong>0 marks</strong>.</li>
            <li>The timer auto-submits the test when 180 minutes elapse.</li>
            <li>Your answers and remaining time are saved automatically in your browser.</li>
          </ul>
        </div>

        <div style="display:flex; gap:12px; flex-wrap:wrap;">
          <button type="button" class="btn btn-danger" id="beginTestBtn">
            ▶ ${state.started && !state.submitted ? 'Resume Test' : 'Begin Test'}
          </button>
          ${state.started ? `<button type="button" class="btn btn-secondary" id="resetAttemptBtn">Start Fresh</button>` : ''}
        </div>
      </div>
    `;

    rootEl.querySelector('#backToHubBtn').addEventListener('click', () => {
      cleanupListeners();
      onExit();
    });

    rootEl.querySelector('#beginTestBtn').addEventListener('click', () => {
      state.started = true;
      persist();
      startActiveTest();
    });

    const resetBtn = rootEl.querySelector('#resetAttemptBtn');
    if (resetBtn) {
      resetBtn.addEventListener('click', () => {
        localStorage.removeItem(storageKey);
        state.started = true;
        state.submitted = false;
        state.currentIndex = 0;
        state.answers = {};
        state.marked = {};
        state.visited = {};
        state.remainingSeconds = durationSeconds;
        persist();
        startActiveTest();
      });
    }
  }

  function renderQuestionBody(q) {
    const parts = [];

    if (q.prompt) {
      parts.push(`<div class="question-prompt">${escapeHtml(q.prompt)}</div>`);
    }

    if (q.type === 'ASSERTION_REASONING' || (q.assertion && q.reason)) {
      parts.push(`
        <div class="ar-box">
          <p><strong>Assertion (A):</strong> ${escapeHtml(q.assertion)}</p>
          <p><strong>Reason (R):</strong> ${escapeHtml(q.reason)}</p>
        </div>
      `);
    }

    if (Array.isArray(q.statements) && q.statements.length > 0) {
      parts.push(`
        <div class="statements-box">
          ${q.statements.map((st) => `<div style="margin-bottom:6px;">${escapeHtml(st)}</div>`).join('')}
        </div>
      `);
    }

    if (q.matchColumns && Array.isArray(q.matchColumns.rows)) {
      parts.push(`
        <div class="match-table-wrap">
          <table class="match-table">
            <thead>
              <tr>
                <th>${escapeHtml(q.matchColumns.leftHeader || 'Column I')}</th>
                <th>${escapeHtml(q.matchColumns.rightHeader || 'Column II')}</th>
              </tr>
            </thead>
            <tbody>
              ${q.matchColumns.rows
                .map(([left, right]) => `<tr><td>${escapeHtml(left)}</td><td>${escapeHtml(right)}</td></tr>`)
                .join('')}
            </tbody>
          </table>
        </div>
      `);
    }

    if (q.diagramSvg) {
      parts.push(`
        <div class="diagram-wrap">
          ${q.diagramSvg}
        </div>
      `);
    } else if (q.imageUrl) {
      parts.push(`
        <div class="diagram-wrap">
          <img src="${escapeHtml(q.imageUrl)}" alt="Question Diagram" />
        </div>
      `);
    }

    const selectedKey = state.answers[q.id];
    parts.push(`
      <div class="choices-list">
        ${(q.choices || [])
          .map(
            (c) => `
          <button type="button" class="choice-option ${selectedKey === c.key ? 'selected' : ''}" data-choice="${escapeHtml(c.key)}">
            <span class="choice-key">${escapeHtml(c.key)}</span>
            <span>${escapeHtml(c.text)}</span>
          </button>
        `
          )
          .join('')}
      </div>
    `);

    return parts.join('');
  }

  function getTimerClass() {
    if (state.remainingSeconds <= 300) return 'critical';
    if (state.remainingSeconds <= 900) return 'warning';
    return '';
  }

  function renderActiveWorkspace() {
    rootEl.classList.add('test-mode-root');
    const q = questions[state.currentIndex];
    if (!q) {
      rootEl.innerHTML = `<div class="hero-card"><p>No questions found in this test.</p></div>`;
      return;
    }

    state.visited[q.id] = true;
    persist();

    const answeredCount = Object.keys(state.answers).length;
    const progressPct = questions.length > 0 ? Math.round((answeredCount / questions.length) * 100) : 0;

    const subjects = ['ALL', ...new Set(questions.map((item) => item.subject).filter(Boolean))];
    const filteredIndices = questions
      .map((item, idx) => ({ item, idx }))
      .filter(({ item }) => state.subjectFilter === 'ALL' || item.subject === state.subjectFilter);

    rootEl.innerHTML = `
      <div class="test-topbar">
        <div class="test-topbar-left">
          <div class="test-topbar-title">${escapeHtml(testData.title)}</div>
          <div class="test-progress-wrap">
            <span>Answered ${answeredCount} / ${questions.length}</span>
            <div class="progress-track">
              <div class="progress-fill" style="width:${progressPct}%"></div>
            </div>
            <span>${progressPct}%</span>
          </div>
        </div>
        <div class="test-topbar-right">
          <div class="test-timer ${getTimerClass()}" id="testTimerDisplay">⏱ ${formatTimer(state.remainingSeconds)}</div>
          <button type="button" class="btn btn-sm btn-secondary" id="exitTestBtn">Exit</button>
          <button type="button" class="btn btn-sm btn-success" id="submitTestTopBtn">Submit Test</button>
        </div>
      </div>

      <div class="subject-tabs">
        ${subjects
          .map((subj) => {
            const count = subj === 'ALL'
              ? questions.length
              : questions.filter((item) => item.subject === subj).length;
            return `
              <button type="button" class="subject-tab ${state.subjectFilter === subj ? 'active' : ''}" data-subject="${escapeHtml(subj)}">
                ${subj === 'ALL' ? `All (${count})` : `${escapeHtml(subj)} (${count})`}
              </button>
            `;
          })
          .join('')}
      </div>

      <div class="test-workspace">
        <section class="question-panel">
          <div class="question-meta-bar">
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
              <span class="q-number-pill">Q${state.currentIndex + 1} / ${questions.length}</span>
              <span>${escapeHtml(q.subject || 'General')}${q.chapter ? ` · ${escapeHtml(q.chapter)}` : ''}</span>
            </div>
            <span class="q-type-badge">${escapeHtml(formatTypeBadge(q.type))}</span>
          </div>

          ${renderQuestionBody(q)}

          <div class="question-actions">
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
              <button type="button" class="btn btn-sm btn-secondary" id="prevQuestionBtn" ${state.currentIndex === 0 ? 'disabled' : ''}>← Previous</button>
              <button type="button" class="btn btn-sm btn-secondary" id="clearResponseBtn">Clear</button>
              <button type="button" class="btn btn-sm btn-secondary" id="markReviewBtn">
                ${state.marked[q.id] ? '★ Marked' : '☆ Mark for Review'}
              </button>
            </div>
            <div style="display:flex; gap:8px;">
              ${
                state.currentIndex < questions.length - 1
                  ? `<button type="button" class="btn btn-sm btn-primary" id="nextQuestionBtn">Save &amp; Next →</button>`
                  : `<button type="button" class="btn btn-sm btn-success" id="submitTestBottomBtn">Submit Test</button>`
              }
            </div>
          </div>

          <div class="shortcut-hint">
            Shortcuts: <strong>A–D</strong> or <strong>1–4</strong> select option · <strong>← / →</strong> navigate · <strong>M</strong> mark for review
          </div>
        </section>

        <aside class="palette-panel">
          <h3>
            <span>Question Palette</span>
            <span style="font-size:0.78rem; color:var(--text-muted); font-weight:600;">${filteredIndices.length} shown</span>
          </h3>
          <div class="palette-legend">
            <div class="legend-item"><span class="legend-dot answered"></span> Answered (${answeredCount})</div>
            <div class="legend-item"><span class="legend-dot visited"></span> Unanswered</div>
            <div class="legend-item"><span class="legend-dot marked"></span> Marked (${Object.keys(state.marked).length})</div>
            <div class="legend-item"><span class="legend-dot not-visited"></span> Not Visited</div>
          </div>
          <div class="palette-grid">
            ${filteredIndices
              .map(({ item, idx }) => {
                const isCurrent = idx === state.currentIndex;
                let statusClass = '';
                if (state.marked[item.id]) statusClass = 'marked';
                else if (state.answers[item.id]) statusClass = 'answered';
                else if (state.visited[item.id]) statusClass = 'visited';
                return `<button type="button" class="palette-btn ${statusClass} ${isCurrent ? 'current' : ''}" data-qindex="${idx}">${idx + 1}</button>`;
              })
              .join('')}
          </div>
        </aside>
      </div>
    `;

    rootEl.querySelectorAll('.choice-option').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.answers[q.id] = btn.getAttribute('data-choice');
        persist();
        renderActiveWorkspace();
      });
    });

    rootEl.querySelectorAll('.subject-tab').forEach((tab) => {
      tab.addEventListener('click', () => {
        state.subjectFilter = tab.getAttribute('data-subject');
        const firstMatch = questions.findIndex(
          (item) => state.subjectFilter === 'ALL' || item.subject === state.subjectFilter
        );
        if (firstMatch >= 0) state.currentIndex = firstMatch;
        renderActiveWorkspace();
      });
    });

    rootEl.querySelectorAll('.palette-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.currentIndex = Number(btn.getAttribute('data-qindex'));
        persist();
        renderActiveWorkspace();
      });
    });

    rootEl.querySelector('#prevQuestionBtn')?.addEventListener('click', () => {
      if (state.currentIndex > 0) {
        state.currentIndex -= 1;
        persist();
        renderActiveWorkspace();
      }
    });

    rootEl.querySelector('#nextQuestionBtn')?.addEventListener('click', () => {
      if (state.currentIndex < questions.length - 1) {
        state.currentIndex += 1;
        persist();
        renderActiveWorkspace();
      }
    });

    rootEl.querySelector('#clearResponseBtn').addEventListener('click', () => {
      delete state.answers[q.id];
      persist();
      renderActiveWorkspace();
    });

    rootEl.querySelector('#markReviewBtn').addEventListener('click', () => {
      if (state.marked[q.id]) delete state.marked[q.id];
      else state.marked[q.id] = true;
      persist();
      renderActiveWorkspace();
    });

    rootEl.querySelector('#exitTestBtn').addEventListener('click', () => {
      cleanupListeners();
      rootEl.classList.remove('test-mode-root');
      onExit();
    });

    rootEl.querySelector('#submitTestTopBtn').addEventListener('click', openSubmitModal);
    rootEl.querySelector('#submitTestBottomBtn')?.addEventListener('click', openSubmitModal);
  }

  function startActiveTest() {
    cleanupListeners();
    renderActiveWorkspace();

    keyHandler = (e) => {
      const tag = document.activeElement?.tagName;
      if (tag === 'INPUT' || tag === 'TEXTAREA') return;
      if (document.querySelector('.modal-backdrop')) return;

      const q = questions[state.currentIndex];
      if (!q) return;

      const key = e.key.toUpperCase();
      const mapChoice = { '1': 'A', '2': 'B', '3': 'C', '4': 'D', A: 'A', B: 'B', C: 'C', D: 'D' };
      if (mapChoice[key]) {
        state.answers[q.id] = mapChoice[key];
        persist();
        renderActiveWorkspace();
      } else if (e.key === 'ArrowRight' && state.currentIndex < questions.length - 1) {
        state.currentIndex += 1;
        persist();
        renderActiveWorkspace();
      } else if (e.key === 'ArrowLeft' && state.currentIndex > 0) {
        state.currentIndex -= 1;
        persist();
        renderActiveWorkspace();
      } else if (key === 'M') {
        if (state.marked[q.id]) delete state.marked[q.id];
        else state.marked[q.id] = true;
        persist();
        renderActiveWorkspace();
      }
    };
    document.addEventListener('keydown', keyHandler);

    timerHandle = setInterval(() => {
      state.remainingSeconds -= 1;
      persist();
      const timerEl = document.getElementById('testTimerDisplay');
      if (timerEl) {
        timerEl.textContent = `⏱ ${formatTimer(state.remainingSeconds)}`;
        timerEl.className = `test-timer ${getTimerClass()}`;
      }
      if (state.remainingSeconds <= 0) {
        submitTest();
      }
    }, 1000);
  }

  if (state.submitted) {
    submitTest();
  } else {
    renderLaunchScreen();
  }

  return () => cleanupListeners();
}
