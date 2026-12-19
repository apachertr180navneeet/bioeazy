import { ALL_TESTS } from './catalog.js';

const searchBarPanel = document.getElementById('searchBarPanel');
const searchCloseBtn = document.getElementById('searchCloseBtn');
const globalSearchInput = document.getElementById('globalSearchInput');
const searchResultsDropdown = document.getElementById('searchResultsDropdown');

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function openSearch() {
  if (!searchBarPanel || !globalSearchInput) return;
  searchBarPanel.classList.remove('hidden');
  globalSearchInput.value = '';
  searchResultsDropdown?.classList.add('hidden');
  globalSearchInput.focus();
}

function closeSearch() {
  searchBarPanel?.classList.add('hidden');
  searchResultsDropdown?.classList.add('hidden');
}

searchCloseBtn?.addEventListener('click', closeSearch);
searchBarPanel?.addEventListener('click', (e) => {
  if (e.target === searchBarPanel) closeSearch();
});

document.addEventListener('keydown', (e) => {
  const tag = document.activeElement?.tagName;
  const isTyping = tag === 'INPUT' || tag === 'TEXTAREA';

  if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
    e.preventDefault();
    openSearch();
  } else if (e.key === '/' && !isTyping) {
    e.preventDefault();
    openSearch();
  } else if (e.key === 'Escape' && searchBarPanel && !searchBarPanel.classList.contains('hidden')) {
    closeSearch();
  }
});

globalSearchInput?.addEventListener('input', () => {
  const query = globalSearchInput.value.trim().toLowerCase();
  if (!query) {
    searchResultsDropdown.classList.add('hidden');
    searchResultsDropdown.innerHTML = '';
    return;
  }

  const matches = ALL_TESTS.filter(
    (t) =>
      t.title.toLowerCase().includes(query) ||
      t.id.toLowerCase().includes(query) ||
      (t.subCategory && t.subCategory.toLowerCase().includes(query))
  ).slice(0, 15);

  if (matches.length === 0) {
    searchResultsDropdown.innerHTML = `<div class="search-result-item">No matching mock tests found.</div>`;
  } else {
    searchResultsDropdown.innerHTML = matches
      .map(
        (t) => `
      <a href="test/${encodeURIComponent(t.id)}" class="search-result-item">
        <span><strong>${escapeHtml(t.title)}</strong> ${t.subCategory ? `· ${escapeHtml(t.subCategory)}` : ''}</span>
        <span class="small fw-semibold text-primary">Open →</span>
      </a>
    `
      )
      .join('');
  }
  searchResultsDropdown.classList.remove('hidden');
});
