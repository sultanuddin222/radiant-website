/* Radiant global header: sticky (fixed + spacer), mobile menu, services dropdown, current-page marking,
   smooth same-page anchors, scroll state and progress bar. */
(function () {
  function ready(f) { if (document.readyState !== 'loading') f(); else document.addEventListener('DOMContentLoaded', f); }
  ready(function () {
    var G = document.getElementById('rhx-gh');
    if (!G || G.dataset.ready) return;
    G.dataset.ready = '1';
    var HD = document.getElementById('rhx-hd'),
      SP = G.querySelector('.rhx-sp'),
      BG = HD.querySelector('.burger'),
      DDS = HD.querySelectorAll('.dd'),
      DE = document.documentElement,
      HOME = (G.getAttribute('data-home') || '/').replace(/\/?$/, '/'),
      RM = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

    function norm(p) { return p.replace(/\/+$/, '') || '/'; }
    var HERE = norm(location.pathname);
    /* last path part: a page set up at the top level (/slug/) still matches a menu link like /services/slug/ */
    function seg(p) { return norm(p).split('/').pop(); }

    var AB = document.getElementById('wpadminbar');
    /* keep the header just below the WP admin bar (it scrolls away on small screens) */
    /* The spacer always keeps the FULL header height. It must not follow the compact (.sc) state:
       if it did, the page would shrink/grow 56px every time .sc flips, which moves the scroll
       position across the threshold again and makes the header shake near the top. */
    var fullW = -1;
    function full() {
      if (HD.classList.contains('open')) return;
      var sc = HD.classList.contains('sc');
      HD.classList.add('rhx-nt');
      if (sc) HD.classList.remove('sc');
      var h = HD.offsetHeight;
      if (sc) HD.classList.add('sc');
      void HD.offsetHeight;
      HD.classList.remove('rhx-nt');
      SP.style.height = h + 'px';
      fullW = window.innerWidth;
    }
    function hh() {
      if (AB) HD.style.top = Math.max(0, AB.getBoundingClientRect().bottom) + 'px';
      if (window.innerWidth !== fullW) full();
      var b = Math.max(0, Math.round(HD.getBoundingClientRect().bottom));
      DE.style.setProperty('--rhx-hb', b + 'px');
      DE.style.scrollPaddingTop = b + 'px';
    }
    function closeNav() { HD.classList.remove('open'); BG.setAttribute('aria-expanded', 'false'); }
    BG.addEventListener('click', function () {
      var o = HD.classList.toggle('open');
      BG.setAttribute('aria-expanded', o ? 'true' : 'false');
    });
    /* dropdowns (Services, Industries): click/tap toggles; opening one closes the other */
    Array.prototype.forEach.call(DDS, function (DD) {
      var DB = DD.querySelector('.ddb');
      DB.addEventListener('click', function () {
        var o = DD.classList.toggle('op');
        DB.setAttribute('aria-expanded', o ? 'true' : 'false');
        if (o) Array.prototype.forEach.call(DDS, function (x) {
          if (x !== DD) { x.classList.remove('op'); x.querySelector('.ddb').setAttribute('aria-expanded', 'false'); }
        });
      });
    });

    function goTo(t, fix) {
      var y = 0;
      if (t) {
        var sub = document.getElementById('sp-sub');
        var off = Math.max(0, HD.getBoundingClientRect().bottom) + (sub && t.id !== 'sp-top' ? sub.offsetHeight : 0);
        y = t.getBoundingClientRect().top + window.pageYOffset - off + 1;
      }
      window.scrollTo({ top: y, behavior: RM || fix ? 'auto' : 'smooth' });
      /* the header can shrink (and the admin bar scroll away) during the scroll: re-align once it ends */
      if (t && !fix) {
        var done = function () {
          window.removeEventListener('scrollend', done);
          setTimeout(function () { goTo(t, true); }, 400);
        };
        if ('onscrollend' in window) window.addEventListener('scrollend', done); else setTimeout(done, 900);
      }
    }

    Array.prototype.forEach.call(HD.querySelectorAll('a[href]'), function (a) {
      var h = a.getAttribute('href');
      /* section links (#rhx-cta etc.) point to the homepage when this page doesn't have that section */
      if (h.charAt(0) === '#' && h.length > 1 && !document.getElementById(h.slice(1))) a.setAttribute('href', HOME + h);
      if ((a.closest('.mm') || (a.parentNode.id === 'rhx-nav' && !a.classList.contains('hcta'))) && !a.hash && a.origin === location.origin && (norm(a.pathname) === HERE || (a.closest('.mm') && HERE !== '/' && seg(a.pathname) === seg(HERE)))) {
        a.classList.add('cur');
        a.setAttribute('aria-current', 'page');
        var pd = a.closest('.dd');
        if (pd) pd.querySelector('.ddb').classList.add('cur');
      }
      a.addEventListener('click', function (e) {
        if (a.origin !== location.origin || norm(a.pathname) !== HERE) return;
        var t = a.hash ? document.getElementById(a.hash.slice(1)) : null;
        if (a.hash && !t) return;
        e.preventDefault();
        closeNav();
        goTo(t);
      });
    });

    var tick = false;
    function onScroll() {
      tick = false;
      hh();
      var y = window.pageYOffset, m = DE.scrollHeight - window.innerHeight;
      /* hysteresis: compact after 96px, back to full below 56px (the full header covers the spacer there, so no gap); tiny moves in between change nothing */
      if (y > 96) HD.classList.add('sc'); else if (y < 56) HD.classList.remove('sc');
      HD.style.setProperty('--sp', (m > 0 ? Math.min(Math.max(y / m, 0), 1) : 0).toFixed(4));
    }
    function req() { if (!tick) { tick = true; requestAnimationFrame(onScroll); } }
    window.addEventListener('scroll', req, { passive: true });
    window.addEventListener('resize', function () { hh(); req(); });
    window.addEventListener('load', full);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(full);
    if ('ResizeObserver' in window) new ResizeObserver(hh).observe(HD);
    hh();
    onScroll();
    /* arriving with #section in the URL: re-align once the header has settled into its compact state */
    if (location.hash.length > 1) {
      var t0 = document.getElementById(location.hash.slice(1));
      if (t0) window.addEventListener('load', function () {
        setTimeout(function () { goTo(t0, true); }, 450);
      });
    }
  });
})();
