document.addEventListener('DOMContentLoaded', function () {
  var filter = document.querySelector('.co-rp-filter');
  if (!filter) return;
 
  filter.addEventListener('submit', function (e) {
    var opt = this.querySelector('#type').selectedOptions[0];
    if (opt && opt.dataset.url) {
      e.preventDefault();
      window.location.href = opt.dataset.url;
    }
  });
});

document.querySelectorAll('[data-co-toggle]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var li = btn.closest('li');
    var open = li.classList.toggle('is-open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
});