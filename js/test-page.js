import { loadTestData, syncCustomTests } from './catalog.js';
import { renderTestPage } from './test-engine.js';

const testRoot = document.getElementById('testEngineRoot');

function getTestIdFromUrl() {
  const params = new URLSearchParams(window.location.search);
  if (params.get('id')) return params.get('id');
  const match = window.location.pathname.match(/\/test\/([a-zA-Z0-9_-]+)/);
  return match ? match[1] : 'challenger-test-1';
}

async function init() {
  if (!testRoot) return;
  await syncCustomTests();
  const testId = getTestIdFromUrl();
  const testData = await loadTestData(testId);

  if (!testData) {
    testRoot.innerHTML = `
      <div class="container-xl py-5">
        <div class="edtech-card p-4">
          <h2 class="fw-bold">Test Not Found</h2>
          <p class="text-muted">Could not find mock test "${testId}".</p>
          <a href="mock-tests" class="btn btn-primary">Back to NEET Mock Tests</a>
        </div>
      </div>
    `;
    return;
  }

  renderTestPage(testRoot, testData, () => {
    window.location.href = 'test-series';
  });
}

init();
