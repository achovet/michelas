(function () {
  var g = document.getElementById('galerie');
  if (!g) return;
  function pas() { var c = g.querySelector('.realisation'); return c ? c.getBoundingClientRect().width + 24 : g.clientWidth; }
  document.querySelector('.carr-prec').addEventListener('click', function () { g.scrollBy({ left: -pas(), behavior: 'smooth' }); });
  document.querySelector('.carr-suiv').addEventListener('click', function () { g.scrollBy({ left: pas(), behavior: 'smooth' }); });
})();
