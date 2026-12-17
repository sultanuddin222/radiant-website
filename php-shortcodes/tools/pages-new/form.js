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
