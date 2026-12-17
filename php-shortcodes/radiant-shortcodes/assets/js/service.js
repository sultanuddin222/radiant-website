    (function() {
        var R = document.getElementById('rhx');
        if (!R || R.dataset.ready) return;
        R.dataset.ready = '1';
        R.classList.add('js');
        var RM = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

        function $(s, c) {
            return (c || R).querySelector(s)
        }

        function $$(s, c) {
            return Array.prototype.slice.call((c || R).querySelectorAll(s))
        }
        var HD = $('#rhx-hd'),
            SUB = $('#sp-sub');

        /* header height feeds the sticky in-page nav */
        function hh() {
            R.style.setProperty('--hh', (HD ? HD.offsetHeight : 70) + 'px')
        }

        /* smooth anchors with sticky header + in-page nav offset */
        function goTo(el) {
            var off = (HD ? HD.offsetHeight : 0) + (SUB && el !== R && el.id !== 'sp-top' ? SUB.offsetHeight : 0);
            var y = el.getBoundingClientRect().top + window.pageYOffset - off + 1;
            window.scrollTo({
                top: y,
                behavior: RM ? 'auto' : 'smooth'
            })
        }
        $$('a[href^="#"]').forEach(function(a) {
            a.addEventListener('click', function(e) {
                var h = a.getAttribute('href');
                if (h === '#') {
                    e.preventDefault();
                    closeNav();
                    if (a.closest('.nav') || a.closest('.ft')) goTo(R);
                    return
                }
                var t = R.querySelector(h);
                if (t) {
                    e.preventDefault();
                    closeNav();
                    goTo(t)
                }
            })
        });

        /* mobile nav */
        var BG = $('.burger'),
            DD = $('.dd');

        function closeNav() {
            HD.classList.remove('open');
            BG.setAttribute('aria-expanded', 'false')
        }
        BG.addEventListener('click', function() {
            var o = HD.classList.toggle('open');
            BG.setAttribute('aria-expanded', o ? 'true' : 'false')
        });
        $('.ddb').addEventListener('click', function() {
            var o = DD.classList.toggle('op');
            this.setAttribute('aria-expanded', o ? 'true' : 'false')
        });

        /* reveal on scroll */
        function show(el) {
            el.classList.add('in');
            var dl = parseFloat(getComputedStyle(el).getPropertyValue('--d')) || 0;
            setTimeout(function() {
                el.removeAttribute('data-r')
            }, 1300 + dl * 1000)
        }
        var rv = $$('[data-r]');
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function(es) {
                es.forEach(function(e) {
                    if (e.isIntersecting) {
                        (e.target._rx || [e.target]).forEach(show);
                        io.unobserve(e.target)
                    }
                })
            }, {
                threshold: .14,
                rootMargin: '0px 0px -6% 0px'
            });
            rv.forEach(function(el) {
                var t = /^mask/.test(el.dataset.r || '') ? el.parentNode : el;
                t._rx = t._rx || [];
                t._rx.push(el);
                io.observe(t)
            })
        } else rv.forEach(show);

        /* scope explorer (tabs; hover-to-preview on desktop) */
        var XT = $$('.sp-xt'),
            XP = $$('.sp-xp'),
            xi = 0,
            hovT;

        function setX(i) {
            if (i === xi) return;
            XT[xi].classList.remove('on');
            XT[xi].setAttribute('aria-selected', 'false');
            XT[xi].tabIndex = -1;
            XP[xi].classList.remove('on');
            xi = i;
            XT[i].classList.add('on');
            XT[i].setAttribute('aria-selected', 'true');
            XT[i].tabIndex = 0;
            XP[i].classList.add('on');
            var tl = XT[i].parentNode;
            if (tl.scrollWidth > tl.clientWidth) tl.scrollTo({
                left: XT[i].offsetLeft - 20,
                behavior: RM ? 'auto' : 'smooth'
            })
        }
        XT.forEach(function(b, i) {
            b.addEventListener('click', function() {
                setX(i)
            });
            b.addEventListener('mouseenter', function() {
                if (window.innerWidth > 960) {
                    clearTimeout(hovT);
                    hovT = setTimeout(function() {
                        setX(i)
                    }, 140)
                }
            });
            b.addEventListener('mouseleave', function() {
                clearTimeout(hovT)
            });
            b.addEventListener('keydown', function(e) {
                var k = e.key,
                    n = null;
                if (k === 'ArrowDown' || k === 'ArrowRight') n = (i + 1) % XT.length;
                if (k === 'ArrowUp' || k === 'ArrowLeft') n = (i - 1 + XT.length) % XT.length;
                if (k === 'Home') n = 0;
                if (k === 'End') n = XT.length - 1;
                if (n !== null) {
                    e.preventDefault();
                    setX(n);
                    XT[n].focus()
                }
            })
        });

        /* standards chapter chips */
        var SC = $$('.sp-sc'),
            SDI = $('.sp-sdi');
        SC.forEach(function(b) {
            function pick() {
                if (b.classList.contains('on')) return;
                SC.forEach(function(x) {
                    x.classList.toggle('on', x === b);
                    x.setAttribute('aria-pressed', x === b ? 'true' : 'false')
                });
                $('.code', SDI).textContent = b.querySelector('b').textContent;
                $('.h3', SDI).textContent = b.dataset.n;
                $('p', SDI).textContent = b.dataset.t;
                SDI.classList.remove('fx-in');
                void SDI.offsetWidth;
                SDI.classList.add('fx-in')
            }
            b.setAttribute('aria-pressed', b.classList.contains('on') ? 'true' : 'false');
            b.addEventListener('click', pick);
            b.addEventListener('mouseenter', function() {
                if (window.innerWidth > 960) pick()
            })
        });

        /* readiness self-check */
        var CK = $$('.sp-ci input'),
            RS = $('#sp-res'),
            MSG = [
                ['Getting started', 'A baseline gap assessment is usually the most practical first step. It shows where you stand and what to prioritize.'],
                ['Building foundations', 'Some foundations are in place. A structured gap assessment and roadmap can help focus the next phase of work.'],
                ['Gaining momentum', 'Good progress. Tracers and a focused mock survey can confirm readiness and highlight the remaining gaps.'],
                ['Approaching survey', 'Most areas are in place. Final readiness reviews, survey-day preparation and sustainment planning are the natural next steps.']
            ];

        try {
            if (RS && RS.dataset.m) MSG = JSON.parse(RS.dataset.m)
        } catch (e) {}

        function upd() {
            var n = CK.filter(function(c) {
                return c.checked
            }).length;
            RS.style.setProperty('--ck', (n / CK.length).toFixed(3));
            $('.sp-n', RS).textContent = n;
            var m = MSG[n === 0 ? 0 : n <= 3 ? 1 : n <= 6 ? 2 : 3];
            $('.sp-rt', RS).textContent = m[0];
            $('.sp-rp', RS).textContent = m[1]
        }
        CK.forEach(function(c) {
            c.addEventListener('change', upd)
        });

        /* FAQ: one open at a time */
        var FQ = $$('.sp-faq details');
        FQ.forEach(function(d) {
            d.addEventListener('toggle', function() {
                if (d.open) FQ.forEach(function(o) {
                    if (o !== d) o.open = false
                })
            })
        });

        /* form: hook up to a real handler when building */
        $('#rhx-form').addEventListener('submit', function(e) {
            e.preventDefault()
        });

        /* back to top */
        $('.top').addEventListener('click', function() {
            goTo(R)
        });

        /* scroll-driven effects: header state, progress, timeline, scroll-spy, parallax */
        var AP = $('#rhx-ap'),
            APS = $$('.ap-s'),
            PX = $$('[data-px]'),
            SL = $$('.sp-sub-l a'),
            SS = SL.map(function(a) {
                return R.querySelector(a.getAttribute('href'))
            }),
            act = -1,
            tick = false;

        function onScroll() {
            tick = false;
            var vh = window.innerHeight,
                y = window.pageYOffset,
                top = R.getBoundingClientRect().top + y,
                h = R.offsetHeight;
            var sp = Math.min(Math.max((y - top) / (h - vh), 0), 1);
            R.style.setProperty('--sp', sp.toFixed(4));
            HD.classList.toggle('sc', y - top > 40);
            if (AP) {
                var r = AP.getBoundingClientRect(),
                    p = Math.min(Math.max((vh * .78 - r.top) / (r.height * .9), 0), 1);
                if (RM) p = r.top < vh ? 1 : 0;
                AP.style.setProperty('--p', p.toFixed(3));
                APS.forEach(function(s, i) {
                    s.classList.toggle('on', p >= i / (APS.length - 1) - .02)
                })
            }
            var line = (HD ? HD.offsetHeight : 0) + (SUB ? SUB.offsetHeight : 0) + vh * .25,
                a = 0;
            SS.forEach(function(s, i) {
                if (s && s.getBoundingClientRect().top <= line) a = i
            });
            if (a !== act) {
                act = a;
                SL.forEach(function(l, i) {
                    l.classList.toggle('on', i === a);
                    if (i === a) l.setAttribute('aria-current', 'true');
                    else l.removeAttribute('aria-current')
                });
                var nl = SL[a].parentNode;
                if (nl.scrollWidth > nl.clientWidth) nl.scrollTo({
                    left: SL[a].offsetLeft - 20,
                    behavior: RM ? 'auto' : 'smooth'
                })
            }
            if (!RM && window.innerWidth > 960) PX.forEach(function(im) {
                var b = im.parentNode.getBoundingClientRect();
                if (b.bottom < 0 || b.top > vh) return;
                var c = (b.top + b.height / 2 - vh / 2);
                im.style.transform = 'translate3d(0,' + (c * -(+im.dataset.px)).toFixed(1) + 'px,0)'
            });
        }

        function req() {
            if (!tick) {
                tick = true;
                requestAnimationFrame(onScroll)
            }
        }
        window.addEventListener('scroll', req, {
            passive: true
        });
        window.addEventListener('resize', function() {
            hh();
            req()
        });
        if (HD && 'ResizeObserver' in window) new ResizeObserver(hh).observe(HD);
        hh();
        onScroll();
    })();
