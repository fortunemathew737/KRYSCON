// Mobile navigation toggle
(function(){
  const btn = document.querySelector('.nav-toggle');
  const overlay = document.querySelector('.nav-overlay');
  const panel = overlay ? overlay.querySelector('.nav-panel') : null;

  function openNav(){
    document.body.classList.add('nav-open');
    btn.classList.add('open');
    btn.setAttribute('aria-expanded','true');
    btn.setAttribute('aria-label','Close menu');
    overlay.setAttribute('aria-hidden','false');
    document.body.style.overflow = 'hidden';
    const firstLink = panel && panel.querySelector('a');
    if(firstLink) firstLink.focus();
  }

  function closeNav(){
    document.body.classList.remove('nav-open');
    btn.classList.remove('open');
    btn.setAttribute('aria-expanded','false');
    btn.setAttribute('aria-label','Open menu');
    overlay.setAttribute('aria-hidden','true');
    document.body.style.overflow = '';
    btn.focus();
  }

  if(!btn || !overlay) return;

  btn.addEventListener('click', function(){
    const expanded = btn.getAttribute('aria-expanded') === 'true';
    if(expanded) closeNav(); else openNav();
    // update menu icon text
    const icon = btn.querySelector('.menu-icon');
    if(icon) icon.textContent = btn.getAttribute('aria-expanded') === 'true' ? '✕' : '☰';
  });

  // Close when clicking overlay outside panel
  overlay.addEventListener('click', function(e){
    if(e.target === overlay) closeNav();
  });

  // Close when clicking a link
  overlay.querySelectorAll('a').forEach(a=> a.addEventListener('click', closeNav));

  // Close on Escape
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape' && document.body.classList.contains('nav-open')) closeNav();
  });
})();
