/* Radiant global footer: back-to-top ring, current-page marking, smooth same-page anchors, form sending. */
(function () {
/* Consultation forms on every page ("Request a consultation"): send them by email through the site. */
/* Radiant website forms: send to the site's rhx_form handler (admin-ajax), show the result in the form. */
var rhxT0 = Date.now();
function rhxSend(f, C) {
  if (f.dataset.busy) return;
  var AJ = C.getAttribute('data-ajax'), TO = C.getAttribute('data-to') || '', ACT = C.getAttribute('data-action') || 'rhx_form';
  var btn = f.querySelector('[type=submit]'), st = f.querySelector('.cf-st');
  if (!st) {
    st = document.createElement('p');
    st.className = 'cf-st';
    st.setAttribute('role', 'status');
    st.setAttribute('aria-live', 'polite');
    (btn && btn.parentNode === f ? btn : f.lastElementChild).insertAdjacentElement('afterend', st);
  }
  function say(t, cls) { st.className = 'cf-st' + (cls ? ' ' + cls : ''); st.textContent = t; }
  var MSG = {
    ok: 'Thank you. Your message has been sent and our team will follow up by email.',
    invalid: 'Please enter your name and a valid email address.',
    limit: 'You have sent several messages in a short time. Please try again in a few minutes' + (TO ? ' or email us at ' + TO + '.' : '.'),
    fail: 'Sorry, your message could not be sent right now. Please try again' + (TO ? ' or email us at ' + TO + '.' : '.')
  };
  if (!AJ || !window.fetch || !window.FormData) { say(MSG.fail, 'err'); return; }
  if (f.checkValidity && !f.checkValidity()) { f.reportValidity && f.reportValidity(); return; }
  f.dataset.busy = '1';
  if (btn) btn.disabled = true;
  f.classList.add('sending');
  say('Sending your message…');
  function post(nonce, retry) {
    var d = new FormData(f);
    d.set('action', ACT);
    d.set('_rhx_nonce', nonce);
    d.set('rhx_e', String(Math.round((Date.now() - rhxT0) / 1000)));
    d.set('page_url', location.href.split('#')[0]);
    return fetch(AJ, { method: 'POST', body: d, credentials: 'same-origin' }).then(function (r) {
      return r.json().catch(function () { return { success: false, data: { code: 'fail' } }; });
    }).then(function (j) {
      var code = j && j.data && j.data.code;
      if (!j.success && code === 'nonce' && retry) {
        /* the page was cached longer than the security token lasts: get a fresh one and try once more */
        return fetch(AJ + '?action=' + ACT + '_nonce', { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (n) {
          C.setAttribute('data-nonce', n.data.nonce);
          return post(n.data.nonce, false);
        });
      }
      return j;
    });
  }
  post(C.getAttribute('data-nonce') || '', true).then(function (j) {
    var code = j && j.data && j.data.code;
    if (j && j.success) {
      f.reset();
      Array.prototype.forEach.call(f.querySelectorAll('select'), function (s) { var o = s.querySelector('option[selected]'); if (o) s.value = o.value; });
      say(MSG.ok, 'ok');
    } else say(MSG[code] || MSG.fail, 'err');
  }).catch(function () { say(MSG.fail, 'err'); }).then(function () {
    delete f.dataset.busy;
    if (btn) btn.disabled = false;
    f.classList.remove('sending');
  });
}

document.addEventListener('submit', function (e) {
  var f = e.target, C = document.getElementById('rhx-gf');
  if (!C || !f || !f.matches || !f.matches('.rhx form.cf') || f.hasAttribute('data-rhx-own')) return;
  e.preventDefault();
  rhxSend(f, C);
});

  function ready(f) { if (document.readyState !== 'loading') f(); else document.addEventListener('DOMContentLoaded', f); }
  ready(function () {
    var F = document.getElementById('rhx-gf');
    if (!F || F.dataset.ready) return;
    F.dataset.ready = '1';
    var DE = document.documentElement,
      HOME = (F.getAttribute('data-home') || '/').replace(/\/?$/, '/'),
      RM = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    function norm(p) { return p.replace(/\/+$/, '') || '/'; }
    var HERE = norm(location.pathname);

    function goTo(t) {
      var y = 0;
      if (t) {
        var HD = document.getElementById('rhx-hd'), sub = document.getElementById('sp-sub');
        var off = (HD ? Math.max(0, HD.getBoundingClientRect().bottom) : 0) + (sub && t.id !== 'sp-top' ? sub.offsetHeight : 0);
        y = t.getBoundingClientRect().top + window.pageYOffset - off + 1;
      }
      window.scrollTo({ top: y, behavior: RM ? 'auto' : 'smooth' });
    }

    Array.prototype.forEach.call(F.querySelectorAll('a[href]'), function (a) {
      var h = a.getAttribute('href');
      if (h.charAt(0) === '#' && h.length > 1 && !document.getElementById(h.slice(1))) a.setAttribute('href', HOME + h);
      if (!a.hash && a.origin === location.origin && norm(a.pathname) === HERE && a.closest('.ft-sv')) a.setAttribute('aria-current', 'page');
      a.addEventListener('click', function (e) {
        if (a.origin !== location.origin || norm(a.pathname) !== HERE) return;
        var t = a.hash ? document.getElementById(a.hash.slice(1)) : null;
        if (a.hash && !t) return;
        e.preventDefault();
        goTo(t);
      });
    });

    F.querySelector('.top').addEventListener('click', function () { goTo(null); });

    var tick = false;
    function onScroll() {
      tick = false;
      var m = DE.scrollHeight - window.innerHeight;
      F.style.setProperty('--sp', (m > 0 ? Math.min(Math.max(window.pageYOffset / m, 0), 1) : 0).toFixed(4));
    }
    window.addEventListener('scroll', function () { if (!tick) { tick = true; requestAnimationFrame(onScroll); } }, { passive: true });
    onScroll();
  });
})();
