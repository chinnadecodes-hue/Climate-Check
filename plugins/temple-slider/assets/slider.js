/* Temple Slider: front-end behaviour. Starts every .tslider on the page, once each.
   Auto slide, dots, keyboard arrows and swipe. */
(function () {
  'use strict';
  if (window.templeSliderInit) { window.templeSliderInit(); return; }

  function each(list, fn) { Array.prototype.forEach.call(list, fn); }

  function init(root) {
    var track = root.querySelector('.ts-track');
    var slides = root.querySelectorAll('.ts-slide');
    var dotsBox = root.querySelector('.ts-dots');
    if (!track || !slides.length || !dotsBox) { return; }

    var index = 0;
    var timer = null;
    var delay = parseInt(root.getAttribute('data-delay'), 10);
    if (!(delay >= 1500)) { delay = 6000; }

    dotsBox.innerHTML = '';
    each(slides, function (s, i) {
      var d = document.createElement('button');
      d.type = 'button';
      d.className = 'ts-dot';
      d.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      d.addEventListener('click', function () { go(i); });
      dotsBox.appendChild(d);
    });
    var dots = dotsBox.querySelectorAll('.ts-dot');
    if (slides.length < 2) { dotsBox.style.display = 'none'; }

    function restart() {
      clearTimeout(timer);
      if (!root.isConnected) { return; }
      if (slides.length > 1 && !document.hidden) {
        timer = setTimeout(function () { go(index + 1); }, delay);
      }
    }

    function go(i) {
      index = (i + slides.length) % slides.length;
      track.style.transform = 'translateX(-' + (index * 100) + '%)';
      each(dots, function (d, n) { d.classList.toggle('is-active', n === index); });
      each(slides, function (s, n) { s.setAttribute('aria-hidden', n !== index ? 'true' : 'false'); });
      restart();
    }

    document.addEventListener('visibilitychange', restart);

    root.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') { go(index - 1); }
      if (e.key === 'ArrowRight') { go(index + 1); }
    });

    var startX = null;
    track.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', function (e) {
      if (startX === null) { return; }
      var dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 40) { go(index + (dx < 0 ? 1 : -1)); }
      startX = null;
    });

    go(0);
  }


  /* Full-width sliders: leave room for the page scrollbar so the page never scrolls sideways */
  function fitFull() {
    var sb = window.innerWidth - document.documentElement.clientWidth;
    each(document.querySelectorAll('.tslider.ts-full'), function (el) { el.style.setProperty('--ts-sbw', (sb > 0 ? sb : 0) + 'px'); });
  }
  window.addEventListener('resize', fitFull);

  function initAll() {
    fitFull();
    each(document.querySelectorAll('.tslider'), function (root) {
      if (root.getAttribute('data-ready')) { return; }
      root.setAttribute('data-ready', '1');
      init(root);
    });
  }

  window.templeSliderInit = initAll;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
  window.addEventListener('load', initAll);

  /* Sliders added to the page later (page transitions, AJAX, page builders):
     watch the page and start any new slider as soon as it appears. */
  if (window.MutationObserver) {
    var queued = false;
    new MutationObserver(function () {
      if (queued) { return; }
      queued = true;
      setTimeout(function () {
        queued = false;
        if (document.querySelector('.tslider:not([data-ready])')) { initAll(); }
      }, 50);
    }).observe(document.documentElement, { childList: true, subtree: true });
  }

  /* Elementor and similar builders that load widgets later */
  if (window.jQuery) {
    window.jQuery(window).on('elementor/frontend/init', function () {
      if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction('frontend/element_ready/global', initAll);
      }
    });
  }
})();
