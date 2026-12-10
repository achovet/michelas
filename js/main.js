(function () {
  var g = document.getElementById('galerie');
  if (!g) return;
  function pas() { var c = g.querySelector('.realisation'); return c ? c.getBoundingClientRect().width + 24 : g.clientWidth; }
  document.querySelector('.carr-prec').addEventListener('click', function () { g.scrollBy({ left: -pas(), behavior: 'smooth' }); });
  document.querySelector('.carr-suiv').addEventListener('click', function () { g.scrollBy({ left: pas(), behavior: 'smooth' }); });
})();

(function () {
  if (location.protocol !== 'file:') return;
  document.querySelectorAll('a[href]').forEach(function (a) {
    var h = a.getAttribute('href');
    if (/^(https?:|mailto:|tel:|#)/.test(h)) return;
    var i = h.indexOf('#'), p = i < 0 ? h : h.slice(0, i), x = i < 0 ? '' : h.slice(i);
    if (p === '' || p === './') p = 'index.html';
    else if (/\/$/.test(p)) p += 'index.html';
    a.setAttribute('href', p + x);
  });
})();
