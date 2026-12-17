        /* 14-phase road map */
        var RT = $$('.sp-rmt'),
            RP = $$('.sp-rmp'),
            RD = $('.sp-rmd'),
            ri = 0;

        function setR(i, foc) {
            if (!RT.length) return;
            i = (i + RT.length) % RT.length;
            RT[ri].classList.remove('on');
            RT[ri].setAttribute('aria-selected', 'false');
            RT[ri].tabIndex = -1;
            RP[ri].classList.remove('on');
            ri = i;
            RT.forEach(function(b, j) {
                b.classList.toggle('dn', j < i)
            });
            RT[i].classList.add('on');
            RT[i].setAttribute('aria-selected', 'true');
            RT[i].tabIndex = 0;
            RP[i].classList.add('on');
            RD.style.setProperty('--rp', ((i + 1) / RT.length).toFixed(4));
            if (foc) RT[i].focus();
            var tl = RT[i].parentNode;
            if (tl.scrollWidth > tl.clientWidth + 4) tl.scrollTo({
                left: RT[i].offsetLeft - 20,
                behavior: RM ? 'auto' : 'smooth'
            })
        }
        RT.forEach(function(b, i) {
            b.addEventListener('click', function() {
                setR(i)
            });
            b.addEventListener('keydown', function(e) {
                var k = e.key,
                    n = null;
                if (k === 'ArrowDown' || k === 'ArrowRight') n = i + 1;
                if (k === 'ArrowUp' || k === 'ArrowLeft') n = i - 1;
                if (k === 'Home') n = 0;
                if (k === 'End') n = RT.length - 1;
                if (n !== null) {
                    e.preventDefault();
                    setR(n, true)
                }
            })
        });
        $$('.sp-rmv').forEach(function(b) {
            b.addEventListener('click', function() {
                setR(ri + (+b.dataset.v))
            })
        });
        if (RD) RD.style.setProperty('--rp', (1 / RT.length).toFixed(4));
