(() => {
  document.querySelectorAll('[data-slug-source]').forEach(input => {
    const slug = document.querySelector(input.dataset.slugSource);
    if (!slug) return;
    input.addEventListener('input', () => {
      if (slug.dataset.touched === '1') return;
      slug.value = input.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    });
    slug.addEventListener('input', () => { slug.dataset.touched = '1'; });
  });
  document.querySelectorAll('[data-confirm]').forEach(form => form.addEventListener('submit', event => {
    if (!window.confirm(form.dataset.confirm || 'Are you sure?')) event.preventDefault();
  }));
  document.querySelectorAll('[data-add-repeater]').forEach(button => button.addEventListener('click', () => {
    const key = button.dataset.addRepeater;
    const template = document.querySelector(`template[data-repeater-template="${key}"]`);
    const group = button.closest('[data-repeater]');
    if (template && group) group.querySelector('.repeater-items').append(template.content.cloneNode(true));
  }));
  document.addEventListener('click', event => {
    const button = event.target.closest('[data-remove-repeater]');
    if (button) button.closest('.repeater-row')?.remove();
  }));
})();
