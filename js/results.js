function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

export function renderResultsView(rootEl, testData, answers, { onRetake, onBackToHub }) {
  const questions = testData.questions || [];
  const marking = testData.marking || { correct: 4, incorrect: -1, unattempted: 0 };

  let correct = 0;
  let incorrect = 0;
  let unattempted = 0;
  const subjectStats = {};

  const enriched = questions.map((q, idx) => {
    const subj = q.subject || 'General';
    if (!subjectStats[subj]) {
      subjectStats[subj] = { total: 0, correct: 0, incorrect: 0, unattempted: 0, score: 0 };
    }
    subjectStats[subj].total += 1;

    const chosen = answers[q.id];
    let status = 'unattempted';
    if (!chosen) {
      unattempted += 1;
      subjectStats[subj].unattempted += 1;
      subjectStats[subj].score += marking.unattempted;
    } else if (chosen === q.correctKey) {
      status = 'correct';
      correct += 1;
      subjectStats[subj].correct += 1;
      subjectStats[subj].score += marking.correct;
    } else {
      status = 'incorrect';
      incorrect += 1;
      subjectStats[subj].incorrect += 1;
      subjectStats[subj].score += marking.incorrect;
    }
    return { q, idx, chosen, status };
  });

  const totalScore = correct * marking.correct + incorrect * marking.incorrect;
  const maxPossible = questions.length * marking.correct;
  const attempted = correct + incorrect;
  const accuracy = attempted > 0 ? Math.round((correct / attempted) * 100) : 0;
  const scorePct = maxPossible > 0 ? Math.max(0, Math.min(100, Math.round((totalScore / maxPossible) * 100))) : 0;

  const radius = 56;
  const circumference = 2 * Math.PI * radius;
  const dashOffset = circumference - (scorePct / 100) * circumference;

  let activeFilter = 'all';

  function render() {
    const filteredList = activeFilter === 'all'
      ? enriched
      : enriched.filter((item) => item.status === activeFilter);

    rootEl.innerHTML = `
      <div class="hero-card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
          <div>
            <div class="hero-eyebrow">Performance Report</div>
            <h1 style="margin-bottom:4px;">${escapeHtml(testData.title)}</h1>
            <p style="margin:0;">Complete scorecard, subject breakdown, and step-by-step solutions</p>
          </div>
          <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <button type="button" class="btn btn-secondary" id="resBackBtn">← All Mock Tests</button>
            <button type="button" class="btn btn-primary" id="resRetakeBtn">↻ Retake Test</button>
          </div>
        </div>

        <div class="results-hero-flex">
          <div class="score-ring-wrap" aria-label="Score ${totalScore} out of ${maxPossible}">
            <svg width="136" height="136" viewBox="0 0 136 136">
              <circle cx="68" cy="68" r="${radius}" fill="none" stroke="var(--bg-muted)" stroke-width="10"/>
              <circle
                cx="68" cy="68" r="${radius}" fill="none"
                stroke="var(--accent-indigo)" stroke-width="10" stroke-linecap="round"
                stroke-dasharray="${circumference.toFixed(2)}"
                stroke-dashoffset="${dashOffset.toFixed(2)}"
                transform="rotate(-90 68 68)"
              />
            </svg>
            <div class="score-ring-center">
              <div class="score-ring-val">${totalScore}</div>
              <div class="score-ring-max">of ${maxPossible}</div>
            </div>
          </div>

          <div class="score-summary-grid">
            <div class="score-card">
              <div class="score-card-value" style="color:var(--accent-emerald);">${correct}</div>
              <div class="score-card-label">Correct (+${marking.correct})</div>
            </div>
            <div class="score-card">
              <div class="score-card-value" style="color:var(--accent-crimson);">${incorrect}</div>
              <div class="score-card-label">Incorrect (${marking.incorrect})</div>
            </div>
            <div class="score-card">
              <div class="score-card-value" style="color:var(--text-secondary);">${unattempted}</div>
              <div class="score-card-label">Unattempted (0)</div>
            </div>
            <div class="score-card">
              <div class="score-card-value">${accuracy}%</div>
              <div class="score-card-label">Accuracy</div>
            </div>
          </div>
        </div>

        <h3 style="margin:20px 0 10px; font-size:1rem;">Subject Breakdown</h3>
        <div class="match-table-wrap">
          <table class="match-table">
            <thead>
              <tr>
                <th>Subject</th>
                <th>Questions</th>
                <th>Correct</th>
                <th>Incorrect</th>
                <th>Unattempted</th>
                <th>Score</th>
              </tr>
            </thead>
            <tbody>
              ${Object.entries(subjectStats)
                .map(([subj, st]) => {
                  const maxSubj = st.total * marking.correct;
                  const barPct = maxSubj > 0 ? Math.max(0, Math.min(100, Math.round((st.score / maxSubj) * 100))) : 0;
                  return `
                <tr>
                  <td><strong>${escapeHtml(subj)}</strong></td>
                  <td>${st.total}</td>
                  <td style="color:var(--accent-emerald); font-weight:600;">${st.correct}</td>
                  <td style="color:var(--accent-crimson); font-weight:600;">${st.incorrect}</td>
                  <td>${st.unattempted}</td>
                  <td>
                    <strong>${st.score}</strong>
                    <span class="subj-bar-track"><span class="subj-bar-fill" style="width:${barPct}%"></span></span>
                  </td>
                </tr>
              `;
                })
                .join('')}
            </tbody>
          </table>
        </div>
      </div>

      <div class="hub-toolbar">
        <h2 style="margin:0; font-size:1.25rem;">Solutions &amp; Answer Key</h2>
        <div class="filter-pills">
          <button type="button" class="filter-pill ${activeFilter === 'all' ? 'active' : ''}" data-sol-filter="all">All (${enriched.length})</button>
          <button type="button" class="filter-pill ${activeFilter === 'correct' ? 'active' : ''}" data-sol-filter="correct">Correct (${correct})</button>
          <button type="button" class="filter-pill ${activeFilter === 'incorrect' ? 'active' : ''}" data-sol-filter="incorrect">Incorrect (${incorrect})</button>
          <button type="button" class="filter-pill ${activeFilter === 'unattempted' ? 'active' : ''}" data-sol-filter="unattempted">Unattempted (${unattempted})</button>
        </div>
      </div>

      <div>
        ${
          filteredList.length === 0
            ? `<div class="hero-card"><p style="margin:0;">No questions in this filter category.</p></div>`
            : filteredList
                .map(({ q, idx, chosen, status }) => {
                  const statusLabel =
                    status === 'correct'
                      ? `Correct (+${marking.correct})`
                      : status === 'incorrect'
                      ? `Incorrect (${marking.incorrect})`
                      : 'Unattempted (0)';

                  const statusClass =
                    status === 'correct'
                      ? 'status-ready'
                      : status === 'incorrect'
                      ? 'status-progress'
                      : 'status-done';

                  return `
                    <div class="solution-card ${status}">
                      <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:10px; font-size:0.84rem; color:var(--text-muted); font-weight:600;">
                        <span>Q${idx + 1} · ${escapeHtml(q.subject || '')}${q.chapter ? ` · ${escapeHtml(q.chapter)}` : ''}</span>
                        <span class="status-pill ${statusClass}">${statusLabel}</span>
                      </div>
                      ${q.prompt ? `<div style="font-weight:600; margin-bottom:8px;">${escapeHtml(q.prompt)}</div>` : ''}
                      ${q.assertion ? `<div style="font-size:0.9rem; margin-bottom:4px;"><strong>Assertion:</strong> ${escapeHtml(q.assertion)}</div>` : ''}
                      ${q.reason ? `<div style="font-size:0.9rem; margin-bottom:8px;"><strong>Reason:</strong> ${escapeHtml(q.reason)}</div>` : ''}
                      ${
                        Array.isArray(q.statements) && q.statements.length > 0
                          ? `<div class="statements-box" style="margin-bottom:10px;">${q.statements.map((st) => `<div>${escapeHtml(st)}</div>`).join('')}</div>`
                          : ''
                      }
                      ${q.diagramSvg ? `<div class="diagram-wrap" style="margin-bottom:10px;">${q.diagramSvg}</div>` : ''}
                      <div style="display:flex; flex-direction:column; gap:5px; font-size:0.9rem;">
                        ${(q.choices || [])
                          .map((c) => {
                            const isCorrect = c.key === q.correctKey;
                            const isChosen = c.key === chosen;
                            let badge = '';
                            if (isCorrect) badge = ' <strong style="color:var(--accent-emerald);">[Correct Answer]</strong>';
                            else if (isChosen) badge = ' <strong style="color:var(--accent-crimson);">[Your Choice]</strong>';
                            return `<div><strong>${escapeHtml(c.key)}.</strong> ${escapeHtml(c.text)}${badge}</div>`;
                          })
                          .join('')}
                      </div>
                      ${q.solution ? `<div class="solution-explanation"><strong>Solution:</strong> ${escapeHtml(q.solution)}</div>` : ''}
                    </div>
                  `;
                })
                .join('')
        }
      </div>
    `;

    rootEl.querySelector('#resBackBtn').addEventListener('click', onBackToHub);
    rootEl.querySelector('#resRetakeBtn').addEventListener('click', onRetake);
    rootEl.querySelectorAll('[data-sol-filter]').forEach((btn) => {
      btn.addEventListener('click', () => {
        activeFilter = btn.getAttribute('data-sol-filter');
        render();
      });
    });
  }

  render();
}
