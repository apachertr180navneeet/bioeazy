import { ALL_TESTS } from '../../js/catalog.js';
import { initHero3DScene, initAssetLibraryViewers } from './three-scene.js';
import { initGsapAnimations } from './animations.js';

// Dark / Bright Mode Theme Switcher (persisted in localStorage)
function applySiteTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  try { localStorage.setItem('bioeazy_theme', theme); } catch {}
  document.querySelectorAll('.theme-toggle-btn').forEach((btn) => {
    const moon = btn.querySelector('.theme-icon-moon');
    const sun = btn.querySelector('.theme-icon-sun');
    if (moon && sun) {
      moon.classList.toggle('hidden', theme === 'dark');
      sun.classList.toggle('hidden', theme !== 'dark');
    }
  });
}

const initialTheme = (() => {
  try { return localStorage.getItem('bioeazy_theme') || 'light'; } catch { return 'light'; }
})();
applySiteTheme(initialTheme);

document.querySelectorAll('.theme-toggle-btn').forEach((btn) => {
  btn.addEventListener('click', () => {
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    applySiteTheme(current === 'dark' ? 'light' : 'dark');
  });
});

// Initialize 3D Hero & Asset Library if present on page
initHero3DScene('hero3DCanvas');
initAssetLibraryViewers();
initGsapAnimations();

// Back-to-top button
const backToTopBtn = document.getElementById('backToTopBtn');
if (backToTopBtn) {
  window.addEventListener('scroll', () => {
    backToTopBtn.classList.toggle('visible', window.scrollY > 360);
  }, { passive: true });
  backToTopBtn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

// Footer Newsletter Form (honest client-side demo confirmation)
const footerNewsletterForm = document.getElementById('footerNewsletterForm');
const newsletterStatus = document.getElementById('newsletterStatus');
footerNewsletterForm?.addEventListener('submit', (e) => {
  e.preventDefault();
  const email = footerNewsletterForm.querySelector('input[type="email"]')?.value.trim();
  if (!email) return;
  localStorage.setItem('bioeazy_newsletter_demo', email);
  if (newsletterStatus) {
    newsletterStatus.textContent = `Demo saved locally for ${email}. Connect a backend endpoint to send emails.`;
    newsletterStatus.classList.remove('hidden');
  }
  footerNewsletterForm.reset();
});

// Command Palette Search Modal (Ctrl+K or /)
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
        <span class="small fw-semibold" style="color:var(--bio-emerald);">Open →</span>
      </a>
    `
      )
      .join('');
  }
  searchResultsDropdown.classList.remove('hidden');
});
