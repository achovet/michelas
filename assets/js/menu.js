(function () {
  // Défilement vers les sections, en tenant compte de l'en-tête fixe et de la barre d'admin.
  function decalage() {
    var h = 0, e = document.querySelector('.entete'), b = document.getElementById('wpadminbar');
    if (e && getComputedStyle(e).position === 'sticky') h += e.offsetHeight;
    if (b && getComputedStyle(b).position === 'fixed') h += b.offsetHeight;
    return h + 8;
  }
  function cible(hash) {
    if (!hash || hash.length < 2) return null;
    try { return document.getElementById(decodeURIComponent(hash.slice(1))); } catch (err) { return null; }
  }
  function aller(el, doux) {
    var y = el.getBoundingClientRect().top + window.pageYOffset - decalage();
    window.scrollTo({ top: Math.max(0, y), behavior: doux ? 'smooth' : 'auto' });
  }
  document.addEventListener('click', function (ev) {
    var a = ev.target.closest ? ev.target.closest('a[href*="#"]') : null;
    if (!a || ev.defaultPrevented || ev.button !== 0 || ev.metaKey || ev.ctrlKey || ev.shiftKey) return;
    var url = new URL(a.href, location.href);
    var meme = url.origin === location.origin && url.pathname.replace(/\/$/, '') === location.pathname.replace(/\/$/, '') && url.search === location.search;
    var el = cible(url.hash);
    if (!meme || !el) return;
    ev.preventDefault();
    aller(el, true);
    if (history.pushState) history.pushState(null, '', url.hash);
  });
  function auChargement() { var el = cible(location.hash); if (el) aller(el, false); }
  if (location.hash) {
    if (document.readyState === 'complete') auChargement(); else window.addEventListener('load', auChargement);
  }
})();
