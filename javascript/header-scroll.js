/**
 * IIBPR Theme — header-scroll.js
 *
 * Hide-on-scroll do #masthead:
 *  - rolando para BAIXO alem de 80px  → esconde (.header-hidden)
 *  - rolando para CIMA                → reaparece
 *  - sempre visivel no topo da pagina
 *  - nunca esconde com o menu mobile aberto (#site-navigation.open)
 *
 * Importado por script.js (esbuild → theme/js/script.min.js).
 */

(function () {
  var HIDE_AFTER = 80; // px de scroll a partir dos quais o header pode sumir
  var DELTA = 6; // ruido minimo para considerar mudanca de direcao

  function init() {
    var header = document.getElementById('masthead');
    if (!header) return;

    var nav = document.getElementById('site-navigation');
    var lastY = window.scrollY || 0;
    var ticking = false;

    function update() {
      ticking = false;
      var y = window.scrollY || 0;
      var diff = y - lastY;

      if (Math.abs(diff) < DELTA) return;

      // Menu mobile aberto → header sempre visivel.
      var menuOpen = nav ? nav.classList.contains('open') : false;

      if (y <= HIDE_AFTER || menuOpen || diff < 0) {
        header.classList.remove('header-hidden');
      } else {
        header.classList.add('header-hidden');
      }

      lastY = y;
    }

    window.addEventListener(
      'scroll',
      function () {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(update);
      },
      { passive: true }
    );

    // Ao abrir o menu mobile, garante o header visivel.
    if (nav) {
      var toggle = document.querySelector('.mobile-menu-toggle');
      if (toggle) {
        toggle.addEventListener('click', function () {
          header.classList.remove('header-hidden');
        });
      }
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
