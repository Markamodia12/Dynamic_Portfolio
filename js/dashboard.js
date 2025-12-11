document.addEventListener('DOMContentLoaded', () => {
  bindForm('about-form', 'api/about.php');
  bindForm('skill-form', 'api/skills.php');
  bindForm('project-form', 'api/projects.php');
  bindForm('edu-form', 'api/education.php');

  const resetSkill = document.getElementById('reset-skill');
  if (resetSkill) {
    resetSkill.addEventListener('click', () => resetForm('skill-form'));
  }

  document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      const endpoint = btn.dataset.endpoint;
      const id = btn.dataset.id;
      if (!endpoint || !id) return;
      if (!confirm('Delete this entry?')) return;
      await fetch(`${endpoint}?id=${id}`, { method: 'DELETE' });
      location.reload();
    });
  });

  document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const section = btn.closest('.admin-item')?.dataset.section;
      if (!section) return;
      const formId = section === 'skills' ? 'skill-form' : section === 'projects' ? 'project-form' : 'edu-form';
      const form = document.getElementById(formId);
      if (!form) return;
      Array.from(form.elements).forEach(el => {
        if (!(el.name in btn.dataset)) return;
        el.value = btn.dataset[el.name] || '';
      });
      if (form.querySelector('input[name="id"]')) {
        form.querySelector('input[name="id"]').value = btn.dataset.id;
      }
      form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
  });
});

function bindForm(formId, endpoint) {
  const form = document.getElementById(formId);
  if (!form) return;
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    const res = await fetch(endpoint, { method: 'POST', body: fd });
    if (!res.ok) {
      const text = await res.text().catch(() => '');
      try {
        const payload = JSON.parse(text);
        alert(payload.error || 'Save failed');
      } catch {
        alert(text || 'Save failed');
      }
      return;
    }
    location.reload();
  });
}

function resetForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return;
  form.reset();
  const idField = form.querySelector('input[name="id"]');
  if (idField) idField.value = '';
}

