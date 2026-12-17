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
        var HD = $('#rhx-hd');

        /* smooth anchors with sticky-header offset */
        function goTo(el) {
            var y = el.getBoundingClientRect().top + window.pageYOffset - (HD ? HD.offsetHeight : 0) + 1;
            window.scrollTo({
                top: y,
                behavior: RM ? 'auto' : 'smooth'
            })
        }
        $$('a[href^="#"]').forEach(function(a) {
            a.addEventListener('click', function(e) {
                var h = a.getAttribute('href');
                if (a.dataset.sv) setSv(+a.dataset.sv);
                if (a.dataset.acr) setAcr(+a.dataset.acr);
                if (h === '#') {
                    if (a.closest('.nav') || a.closest('.ft')) {
                        e.preventDefault();
                        goTo(R)
                    } else e.preventDefault();
                    closeNav();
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
        var counted = [];

        function count(el) {
            if (el._c) return;
            el._c = 1;
            var n = +el.dataset.count,
                t0 = null;
            if (RM) {
                el.textContent = n;
                return
            }

            function f(t) {
                if (!t0) t0 = t;
                var p = Math.min((t - t0) / 1400, 1);
                el.textContent = Math.round(n * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(f)
            }
            el.textContent = '0';
            requestAnimationFrame(f)
        }

        function show(el) {
            el.classList.add('in');
            var dl = parseFloat(getComputedStyle(el).getPropertyValue('--d')) || 0;
            setTimeout(function() {
                el.removeAttribute('data-r')
            }, 1300 + dl * 1000);
            $$('[data-count]', el).forEach(count)
        }
        var rv = $$('[data-r],[data-chips]');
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
        $$('[data-chips] li').forEach(function(li, i) {
            li.style.transitionDelay = (i * 0.05) + 's';
            li.addEventListener('transitionend', function() {
                li.style.transitionDelay = '0s'
            }, {
                once: true
            })
        });

        /* split words for scroll-fill */
        var WD = $('[data-words]'),
            WS = [];
        if (WD) {
            WD.innerHTML = WD.textContent.trim().split(/\s+/).map(function(w) {
                return '<span class="w">' + w + '</span>'
            }).join(' ');
            WS = $$('.w', WD)
        }

        /* hero slider */
        var H = $('#rhx-hero'),
            SL = $$('.slide', H),
            IM = $$('.h-frame img', H),
            TB = $$('.h-tab', H),
            CN = $('.cnt b', H),
            cur = 0,
            tm = null,
            DUR = 7000,
            paused = false,
            visible = true;
        H.style.setProperty('--dur', DUR + 'ms');

        function go(i) {
            i = (i + SL.length) % SL.length;
            if (i === cur) {
                restart();
                return
            }
            SL[cur].classList.remove('on');
            SL[cur].setAttribute('aria-hidden', 'true');
            IM[cur].classList.remove('on');
            TB[cur].classList.remove('on');
            TB[cur].setAttribute('aria-selected', 'false');
            cur = i;
            SL[i].classList.add('on');
            SL[i].removeAttribute('aria-hidden');
            IM[i].classList.add('on');
            TB[i].classList.add('on');
            TB[i].setAttribute('aria-selected', 'true');
            CN.textContent = '0' + (i + 1);
            restart()
        }

        function restart() {
            clearTimeout(tm);
            var b = TB[cur].querySelector('i');
            b.style.animation = 'none';
            void b.offsetWidth;
            b.style.animation = '';
            sched()
        }
        var left = DUR,
            st = 0;

        function sched() {
            clearTimeout(tm);
            left = DUR;
            st = Date.now();
            if (!paused && visible && !RM) tm = setTimeout(function() {
                go(cur + 1)
            }, left)
        }

        function pause() {
            if (paused) return;
            paused = true;
            H.classList.add('paused');
            clearTimeout(tm);
            left -= Date.now() - st
        }

        function resume() {
            if (!paused) return;
            paused = false;
            H.classList.remove('paused');
            st = Date.now();
            if (visible && !RM) tm = setTimeout(function() {
                go(cur + 1)
            }, Math.max(left, 400))
        }
        TB.forEach(function(b, i) {
            b.addEventListener('click', function() {
                go(i)
            })
        });
        $$('.ar[data-dir]', H).forEach(function(b) {
            b.addEventListener('click', function() {
                go(cur + (+b.dataset.dir))
            })
        });
        H.addEventListener('mouseenter', pause);
        H.addEventListener('mouseleave', resume);
        H.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowRight') go(cur + 1);
            if (e.key === 'ArrowLeft') go(cur - 1)
        });
        var sx = null,
            sy = 0;
        H.addEventListener('touchstart', function(e) {
            sx = e.touches[0].clientX;
            sy = e.touches[0].clientY
        }, {
            passive: true
        });
        H.addEventListener('touchend', function(e) {
            if (sx === null) return;
            var dx = e.changedTouches[0].clientX - sx,
                dy = e.changedTouches[0].clientY - sy;
            if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) go(cur + (dx < 0 ? 1 : -1));
            sx = null
        }, {
            passive: true
        });
        if (RM) H.classList.add('paused');
        if ('IntersectionObserver' in window) new IntersectionObserver(function(es) {
            visible = es[0].isIntersecting;
            if (visible && !paused) sched();
            else clearTimeout(tm)
        }, {
            threshold: .2
        }).observe(H);
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) clearTimeout(tm);
            else if (!paused) sched()
        });
        sched();

        /* services explorer */
        var ST = $$('.sv-tab'),
            SP = $$('.sv-p'),
            IND = $('.sv-ind'),
            sv = 0,
            hovT;

        function ind() {
            var t = ST[sv];
            if (IND && t) {
                IND.style.height = t.offsetHeight + 'px';
                IND.style.transform = 'translateY(' + t.offsetTop + 'px)'
            }
        }

        function setSv(i) {
            ST[sv].classList.remove('on');
            ST[sv].setAttribute('aria-selected', 'false');
            SP[sv].classList.remove('on');
            sv = i;
            ST[i].classList.add('on');
            ST[i].setAttribute('aria-selected', 'true');
            SP[i].classList.add('on');
            ind();
            var tb = ST[i].parentNode;
            if (tb.scrollWidth > tb.clientWidth) tb.scrollTo({
                left: ST[i].offsetLeft - 20,
                behavior: RM ? 'auto' : 'smooth'
            })
        }
        ST.forEach(function(b, i) {
            b.addEventListener('click', function() {
                setSv(i)
            });
            b.addEventListener('mouseenter', function() {
                if (window.innerWidth > 960) {
                    clearTimeout(hovT);
                    hovT = setTimeout(function() {
                        setSv(i)
                    }, 140)
                }
            });
            b.addEventListener('mouseleave', function() {
                clearTimeout(hovT)
            });
            b.addEventListener('keydown', function(e) {
                var k = e.key,
                    n = null;
                if (k === 'ArrowDown' || k === 'ArrowRight') n = (i + 1) % ST.length;
                if (k === 'ArrowUp' || k === 'ArrowLeft') n = (i - 1 + ST.length) % ST.length;
                if (n !== null) {
                    e.preventDefault();
                    setSv(n);
                    ST[n].focus()
                }
            })
        });
        ind();
        window.addEventListener('resize', ind);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(ind);

        /* expanding panels */
        var EX = $$('.ex-p');
        EX.forEach(function(p) {
            function a() {
                EX.forEach(function(q) {
                    q.classList.toggle('on', q === p)
                })
            }
            p.addEventListener('mouseenter', function() {
                if (window.innerWidth > 960) a()
            });
            p.addEventListener('focus', a);
            p.addEventListener('click', function(e) {
                if (!p.classList.contains('on')) {
                    e.preventDefault();
                    a()
                } else if (p.getAttribute('href') === '#') e.preventDefault()
            })
        });

        /* spotlight cards */
        $$('.wfi').forEach(function(c) {
            c.addEventListener('pointermove', function(e) {
                var r = c.getBoundingClientRect();
                c.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                c.style.setProperty('--my', (e.clientY - r.top) + 'px')
            })
        });

        /* leadership portrait tilt */
        var LP = $('#rhx-ldph');
        if (LP && !RM) {
            var LF = $('.ld-fr', LP),
                LI = $('.ld-im', LP);
            LP.addEventListener('pointermove', function(e) {
                if (e.pointerType !== 'mouse') return;
                var r = LP.getBoundingClientRect(),
                    x = (e.clientX - r.left) / r.width - .5,
                    y = (e.clientY - r.top) / r.height - .5;
                LI.style.transform = 'translate(' + (x * -10) + 'px,' + (y * -10) + 'px)';
                LF.style.transform = 'translate(' + (22 + x * 16) + 'px,' + (22 + y * 16) + 'px)'
            });
            LP.addEventListener('pointerleave', function() {
                LI.style.transform = '';
                LF.style.transform = ''
            })
        }

        /* faculty filter */
        var FB = $$('.fb'),
            FL = $$('.fx li');
        FB.forEach(function(b) {
            b.addEventListener('click', function() {
                FB.forEach(function(x) {
                    x.classList.toggle('on', x === b)
                });
                var c = b.dataset.c;
                FL.forEach(function(li) {
                    li.classList.toggle('dim', c !== 'all' && li.dataset.c.split('|').indexOf(c) < 0)
                })
            })
        });

        /* blog cards: placeholder links */
        $$('.bc,.br,.feat').forEach(function(a) {
            a.addEventListener('click', function(e) {
                if (a.getAttribute('href') === '#') e.preventDefault()
            })
        });

        /* accreditation tabs */
        var AT = $$('.ac-tab'),
            AP2 = $$('.ac-p'),
            ac = 0;

        function setAcr(i) {
            if (!AT[i]) return;
            AT[ac].classList.remove('on');
            AT[ac].setAttribute('aria-selected', 'false');
            AT[ac].tabIndex = -1;
            AP2[ac].classList.remove('on');
            ac = i;
            AT[i].classList.add('on');
            AT[i].setAttribute('aria-selected', 'true');
            AT[i].tabIndex = 0;
            AP2[i].classList.add('on');
            var tl = AT[i].parentNode;
            if (tl.scrollWidth > tl.clientWidth) tl.scrollTo({
                left: AT[i].offsetLeft - 20,
                behavior: RM ? 'auto' : 'smooth'
            })
        }
        AT.forEach(function(b, i) {
            b.addEventListener('click', function() {
                setAcr(i)
            });
            b.addEventListener('keydown', function(e) {
                var k = e.key,
                    n = null;
                if (k === 'ArrowRight') n = (i + 1) % AT.length;
                if (k === 'ArrowLeft') n = (i - 1 + AT.length) % AT.length;
                if (k === 'Home') n = 0;
                if (k === 'End') n = AT.length - 1;
                if (n !== null) {
                    e.preventDefault();
                    setAcr(n);
                    AT[n].focus()
                }
            })
        });

        /* form: hook up to a real handler when building */
        var F = $('#rhx-form');
        F.addEventListener('submit', function(e) {
            e.preventDefault()
        });

        /* back to top */
        $('.top').addEventListener('click', function() {
            goTo(R)
        });

        /* scroll-driven effects */
        var AP = $('#rhx-ap'),
            APS = $$('.ap-s'),
            PX = $$('[data-px]'),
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
            if (WS.length) {
                var wr = WD.getBoundingClientRect(),
                    wp = Math.min(Math.max((vh * .88 - wr.top) / (vh * .5), 0), 1);
                if (RM) wp = 1;
                var k = Math.round(wp * WS.length);
                WS.forEach(function(w, i) {
                    w.classList.toggle('on', i < k)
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
        window.addEventListener('resize', req);
        onScroll();
    })();
;
/* v5: blurred backdrop behind blog images, so any featured image (banner or photo) shows uncropped */
(function(){document.querySelectorAll('.rhx .feat .im img,.rhx .br .im img,.rhx .bc .im img').forEach(function(img){
 function set(){var s=img.currentSrc||img.src;if(s)img.parentNode.style.setProperty('--bgi','url("'+s.replace(/"/g,'%22')+'")')}
 if(img.complete)set();img.addEventListener('load',set)})})();
