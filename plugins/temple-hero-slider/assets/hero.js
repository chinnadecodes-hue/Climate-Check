/* Temple Hero Slider: front-end behaviour. Starts every .thero on the page, once each.
   Background crossfade, upcoming cards, arrows, progress, auto slide, keyboard and swipe. */
(function () {
  'use strict';
  if (window.templeHeroSliderInit) { window.templeHeroSliderInit(); return; }

  function each(list, fn) { Array.prototype.forEach.call(list, fn); }
  function cssUrl(u) { return 'url("' + String(u).replace(/["\\\n\r]/g, '') + '")'; }

  function init(root) {
    var slides = [];
    function esc(t) { var d = document.createElement('div'); d.textContent = t || ''; return d.innerHTML; }
    var raw = root.getAttribute('data-slides');
    if (raw) {
      try {
        JSON.parse(raw).forEach(function (d) {
          slides.push({
            img: d.img || '',
            kick: d.kick || '',
            title: d.title || '',
            html: (d.kick ? '<div class="th-kick">' + esc(d.kick) + '</div>' : '') +
              (d.title ? '<div class="th-title" role="heading" aria-level="2">' + esc(d.title) + '</div>' : '') +
              (d.info || '') + (d.cap || '')
          });
        });
      } catch (err) { slides = []; }
    }
    if (!slides.length) {
      each(root.querySelectorAll('.th-slide'), function (el) {
        var kick = el.querySelector('.th-kick');
        var title = el.querySelector('.th-title');
        slides.push({
          img: el.getAttribute('data-img') || '',
          html: el.innerHTML,
          kick: kick ? kick.textContent.trim() : '',
          title: title ? title.textContent.trim() : ''
        });
      });
    }
    var bgsBox = root.querySelector('.th-bgs');
    var content = root.querySelector('.th-content');
    var cards = root.querySelector('.th-cards');
    var bar = root.querySelector('.th-progress span');
    var num = root.querySelector('.th-num');
    if (!slides.length || !bgsBox || !content) { return; }

    var index = 0;
    var timer = null;
    var paused = false;
    var delay = parseInt(root.getAttribute('data-delay'), 10);
    if (!(delay >= 1500)) { delay = 6000; }

    bgsBox.innerHTML = '';
    var bgs = slides.map(function (s) {
      var d = document.createElement('div');
      d.className = 'th-bg';
      if (s.img) { d.style.backgroundImage = cssUrl(s.img); }
      bgsBox.appendChild(d);
      return d;
    });

    function restart() {
      clearTimeout(timer);
      if (!root.isConnected) { return; }
      if (!paused && slides.length > 1 && !document.hidden) {
        timer = setTimeout(function () { go(index + 1); }, delay);
      }
    }

    function go(i) {
      index = (i + slides.length) % slides.length;
      bgs.forEach(function (b, n) { b.classList.toggle('is-active', n === index); });
      content.innerHTML = slides[index].html;

      if (cards) {
        cards.innerHTML = '';
        for (var k = 1; k < slides.length && k <= 3; k++) {
          var n = (index + k) % slides.length;
          var c = document.createElement('button');
          c.type = 'button';
          c.className = 'th-card';
          if (slides[n].img) { c.style.backgroundImage = cssUrl(slides[n].img); }
          c.setAttribute('aria-label', 'Go to ' + slides[n].title);
          c.innerHTML = '<span class="th-card-text"><span class="th-card-kick"></span><span class="th-card-title"></span></span>';
          c.querySelector('.th-card-kick').textContent = slides[n].kick;
          c.querySelector('.th-card-title').textContent = slides[n].title;
          (function (target) { c.addEventListener('click', function () { go(target); }); })(n);
          cards.appendChild(c);
        }
      }
      if (bar) { bar.style.width = ((index + 1) / slides.length * 100) + '%'; }
      if (num) { num.textContent = (index + 1 < 10 ? '0' : '') + (index + 1); }
      restart();
    }

    /* Pause while the mouse is over the hero so people can read it */
    root.addEventListener('mouseenter', function () { paused = true; clearTimeout(timer); });
    root.addEventListener('mouseleave', function () { paused = false; restart(); });
    document.addEventListener('visibilitychange', restart);

    var prev = root.querySelector('.th-prev');
    var next = root.querySelector('.th-next');
    if (prev) { prev.addEventListener('click', function () { go(index - 1); }); }
    if (next) { next.addEventListener('click', function () { go(index + 1); }); }
    if (slides.length < 2) {
      if (prev) { prev.style.display = 'none'; }
      if (next) { next.style.display = 'none'; }
    }

    root.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') { go(index - 1); }
      if (e.key === 'ArrowRight') { go(index + 1); }
    });

    var startX = null;
    root.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    root.addEventListener('touchend', function (e) {
      if (startX === null) { return; }
      var dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 50) { go(index + (dx < 0 ? 1 : -1)); }
      startX = null;
    });

    go(0);
  }


  /* Full-width sliders: leave room for the page scrollbar so the page never scrolls sideways */
  function fitFull() {
    var sb = window.innerWidth - document.documentElement.clientWidth;
    each(document.querySelectorAll('.thero-section.th-full'), function (el) { el.style.setProperty('--th-sbw', (sb > 0 ? sb : 0) + 'px'); });
  }
  window.addEventListener('resize', fitFull);

  function initAll() {
    fitFull();
    each(document.querySelectorAll('.thero'), function (root) {
      if (root.getAttribute('data-ready')) { return; }
      root.setAttribute('data-ready', '1');
      init(root);
    });
  }

  window.templeHeroSliderInit = initAll;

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
        if (document.querySelector('.thero:not([data-ready])')) { initAll(); }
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
