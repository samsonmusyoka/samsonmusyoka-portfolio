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
})();
