(function () {
  const button = document.querySelector('.ugn-menu-toggle');
  const nav = document.querySelector('.ugn-nav');
  if (!button || !nav) return;
  button.addEventListener('click', function () {
    const expanded = button.getAttribute('aria-expanded') === 'true';
    button.setAttribute('aria-expanded', String(!expanded));
    nav.classList.toggle('is-open', !expanded);
  });
})();
