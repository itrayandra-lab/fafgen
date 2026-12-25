/* Pembungkus tur terpandu RayLife di atas Driver.js.
   - Hanya menampilkan langkah yang elemennya terlihat (aman untuk desktop dan HP).
   - Tur otomatis muncul sekali per peramban; tambahkan ?tur=1 di URL untuk mengulang. */
(function (w, d) {
  'use strict';

  var factory = w.driver && w.driver.js && w.driver.js.driver;
  var PREFIX = 'rl_tour_v1_';

  function seen(key) {
    try { return w.localStorage.getItem(PREFIX + key) === '1'; } catch (e) { return false; }
  }

  function mark(key) {
    try { w.localStorage.setItem(PREFIX + key, '1'); } catch (e) { /* penyimpanan tidak tersedia */ }
  }

  function isVisible(el) {
    if (!el) { return false; }
    var rect = el.getBoundingClientRect();
    var style = w.getComputedStyle(el);
    return rect.width > 0 && rect.height > 0 && style.visibility !== 'hidden' && style.display !== 'none';
  }

  function usable(steps) {
    return steps.filter(function (step) {
      if (!step.element) { return true; }
      var el = typeof step.element === 'string' ? d.querySelector(step.element) : step.element;
      return isVisible(el);
    });
  }

  function start(key, steps) {
    if (!factory) { return; }
    var list = usable(steps);
    if (!list.length) { return; }

    factory({
      steps: list,
      showProgress: true,
      progressText: '{{current}} dari {{total}}',
      nextBtnText: 'Lanjut',
      prevBtnText: 'Kembali',
      doneBtnText: 'Selesai',
      allowClose: true,
      overlayOpacity: 0.6,
      stagePadding: 6,
      stageRadius: 10,
      smoothScroll: true,
      popoverClass: 'rl-tour',
      onDestroyed: function () { mark(key); }
    }).drive();
  }

  function auto(key, steps, delay) {
    var forced = /[?&]tur=1(&|$)/.test(w.location.search);
    if (!forced && seen(key)) { return; }
    w.setTimeout(function () { start(key, steps); }, delay || 1000);
  }

  w.RLTour = { start: start, auto: auto, seen: seen, mark: mark };
})(window, document);
