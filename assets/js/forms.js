/**
 * Shared client-side form validation & honest local demo persistence
 * (Does not claim backend email/auth persistence where none is connected).
 */
export function bindDemoForm(formId, statusId, onValidSubmit) {
  const form = document.getElementById(formId);
  const statusEl = document.getElementById(statusId);
  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    if (!form.checkValidity()) {
      form.classList.add('was-validated');
      return;
    }
    const resultMsg = onValidSubmit(form);
    if (statusEl && resultMsg) {
      statusEl.textContent = resultMsg;
      statusEl.classList.remove('hidden');
    }
  });
}
