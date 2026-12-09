/* Temple Sliders: starts every [temple_slider] and [temple_hero_slider] on the page.
   Works with any number of copies, and never starts the same slider twice. */
(function () {
  'use strict';

  function getDelay(root) {
    var d = parseInt(root.getAttribute('data-delay'), 10);
    return d >= 1500 ? d : 6000;
  }

  // Shared auto-slide timer. Waits while the browser tab is in the background.
  function autoplay(root, next) {
    var delay = getDelay(root), timer = null, paused = false;
    var api = {
      restart: function () {
        clearTimeout(timer);
        if (!paused && !document.hidden) timer = setTimeout(next, delay);
      },
      pause: function () { paused = true; clearTimeout(timer); },
      resume: function () { paused = false; api.restart(); }
    };
    document.addEventListener('visibilitychange', api.restart);
    return api;
  }

  function swipe(el, go) {
    var startX = null;
    el.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    el.addEventListener('touchend', function (e) {
      if (startX === null) return;
      var dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 40) go(dx < 0 ? 1 : -1);
      startX = null;
    });
  }

  /* ---------- [temple_slider] ---------- */
  function initSlider(root) {
    var track = root.querySelector('.ts-track');
    var slides = root.querySelectorAll('.ts-slide');
    var dotsBox = root.querySelector('.ts-dots');
    if (!track || !slides.length || !dotsBox) return;
    var index = 0;

    dotsBox.innerHTML = '';
    Array.prototype.forEach.call(slides, function (_, i) {
      var d = document.createElement('button');
      d.type = 'button';
      d.className = 'ts-dot';
      d.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      d.addEventListener('click', function () { go(i); });
      dotsBox.appendChild(d);
    });
    var dots = dotsBox.querySelectorAll('.ts-dot');

    var auto = autoplay(root, function () { go(index + 1); });

    function go(i) {
      index = (i + slides.length) % slides.length;
      track.style.transform = 'translateX(-' + index * 100 + '%)';
      Array.prototype.forEach.call(dots, function (d, n) { d.classList.toggle('is-active', n === index); });
      Array.prototype.forEach.call(slides, function (s, n) { s.setAttribute('aria-hidden', n !== index); });
      if (slides.length > 1) auto.restart();
    }

    root.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') go(index - 1);
      if (e.key === 'ArrowRight') go(index + 1);
    });
    swipe(track, function (step) { go(index + step); });
    go(0);
  }

  /* ---------- [temple_hero_slider] ---------- */
  function initHero(root) {
    var slides = Array.prototype.map.call(root.querySelectorAll('template.th-slide'), function (t) {
      var kick = t.content.querySelector('.th-kick');
      var title = t.content.querySelector('.th-title');
      return {
        img: t.getAttribute('data-img') || '',
        html: t.innerHTML,
        kick: kick ? kick.textContent.trim() : '',
        title: title ? title.textContent.trim() : ''
      };
    });
    var bgsBox = root.querySelector('.th-bgs');
    var content = root.querySelector('.th-content');
    var cards = root.querySelector('.th-cards');
    var bar = root.querySelector('.th-progress span');
    var num = root.querySelector('.th-num');
    if (!slides.length || !bgsBox || !content) return;
    var index = 0;

    bgsBox.innerHTML = '';
    var bgs = slides.map(function (s) {
      var d = document.createElement('div');
      d.className = 'th-bg';
      d.style.backgroundImage = 'url("' + s.img.replace(/"/g, '%22') + '")';
      bgsBox.appendChild(d);
      return d;
    });

    var auto = autoplay(root, function () { go(index + 1); });
    // Pause while the mouse is over the hero so people can read it.
    root.addEventListener('mouseenter', auto.pause);
    root.addEventListener('mouseleave', auto.resume);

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
          c.style.backgroundImage = 'url("' + slides[n].img.replace(/"/g, '%22') + '")';
          c.setAttribute('aria-label', 'Go to ' + slides[n].title);
          c.innerHTML = '<span class="th-card-text"><span class="th-card-kick"></span><span class="th-card-title"></span></span>';
          c.querySelector('.th-card-kick').textContent = slides[n].kick;
          c.querySelector('.th-card-title').textContent = slides[n].title;
          (function (target) { c.addEventListener('click', function () { go(target); }); })(n);
          cards.appendChild(c);
        }
      }
      if (bar) bar.style.width = ((index + 1) / slides.length * 100) + '%';
      if (num) num.textContent = (index + 1 < 10 ? '0' : '') + (index + 1);
      if (slides.length > 1) auto.restart();
    }

    var prev = root.querySelector('.th-prev'), next = root.querySelector('.th-next');
    if (prev) prev.addEventListener('click', function () { go(index - 1); });
    if (next) next.addEventListener('click', function () { go(index + 1); });
    root.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') go(index - 1);
      if (e.key === 'ArrowRight') go(index + 1);
    });
    swipe(root, function (step) { go(index + step); });
    go(0);
  }

  function initAll() {
    [['.tslider', initSlider], ['.thero', initHero]].forEach(function (pair) {
      Array.prototype.forEach.call(document.querySelectorAll(pair[0]), function (root) {
        if (root.getAttribute('data-ready')) return;
        root.setAttribute('data-ready', '1');
        pair[1](root);
      });
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll);
  else initAll();
  // For page builders / AJAX that add sliders later: call window.templeSlidersInit()
  window.templeSlidersInit = initAll;
})();
