document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form');
  const outputRadios = document.querySelectorAll('input[name="output"]');
  const defaultAction = form.getAttribute('data-default-action') || '';

  function updateFormAction() {
    const selected = document.querySelector('input[name="output"]:checked');
    if (!selected) return;
    if (selected.value === 'excel') {
      form.action = 'export.php';
    } else {
      form.action = defaultAction;
    }
  }

  outputRadios.forEach(r => r.addEventListener('change', updateFormAction));
  updateFormAction();
});