// Progressive enhancement: add `loading="lazy"` to images where appropriate
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('img').forEach(function (img) {
    if (img.hasAttribute('loading')) return;
    // avoid lazy-loading very small inline logos
    var src = img.getAttribute('src') || '';
    if (/logo/i.test(src)) return;
    img.setAttribute('loading', 'lazy');
  });
});
