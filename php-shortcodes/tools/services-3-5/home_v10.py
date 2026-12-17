import re
UP='https://dev2.radconsultgrp.com/wp-content/uploads/2026/12/'
h=open('/mnt/project-files/elementor-alt/radiant-homepage-interactive-v9.html',encoding='utf-8').read()
def rep(a,b):
    global h
    assert h.count(a)==1,(h.count(a),a[:70]); h=h.replace(a,b)
h='<!-- v10 (4 Dec 2026): client photo 5-enhance.png (Media Library 2026/12, shown whole, never cropped) added to the Leadership section; About buttons link to /about-us/. -->\n'+h
rep('<a class="btn" href="#" data-r="up">Learn More About Us','<a class="btn" href="/about-us/" data-r="up">Learn More About Us')
rep('<a class="btn" href="#rhx-cta" data-r="up">Learn More About Our Leadership','<a class="btn" href="/about-us/#ab-leader" data-r="up">Learn More About Our Leadership')
ev=f'''
        <div class="wrap ld-ev">
            <figure class="ld-evi ph-c" data-r="up" style="--bgi:url({UP}5-enhance.png)"><img src="{UP}5-enhance.png" alt="Dr. Ashraf Khan presenting at an international healthcare conference" loading="lazy"></figure>
            <div class="ld-evt">
                <span class="eye" data-r="up">Global Perspective</span>
                <h3 class="h3" data-r="up" style="--d:.08s">Sharing Knowledge With <em>International Audiences</em></h3>
                <p data-r="up" style="--d:.16s">From conference stages to bedside huddles, Dr. Khan shares practical experience in clinical quality, patient safety and infection prevention with healthcare leaders and clinical teams in the United States and abroad.</p>
                <a class="lnk" href="/about-us/" data-r="up" style="--d:.24s">About Radiant <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
        </div>
    </section>

    <!-- ADVISORY FACULTY -->'''
rep('''
    </section>

    <!-- ADVISORY FACULTY -->''', ev)
css=open('phc.css').read()+'''
    /* leadership: global perspective photo (5-enhance) */
    .rhx .ld-ev {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
        gap: clamp(28px, 5vw, 72px);
        align-items: center;
        margin-top: clamp(56px, 7vw, 96px)
    }

    .rhx .ld-evi {
        margin: 0;
        border-radius: 28px;
        aspect-ratio: 3/2
    }

    .rhx .ld-evt .h3 {
        font-size: clamp(24px, 2.4vw, 32px);
        line-height: 1.2;
        margin-bottom: 14px
    }

    .rhx .ld-evt .h3 em {
        font-style: normal;
        color: var(--tl)
    }

    .rhx .ld-evt p {
        margin-bottom: 18px
    }

    @media (max-width:960px) {
        .rhx .ld-ev {
            grid-template-columns: 1fr
        }

        .rhx .ld-evi {
            border-radius: 20px
        }
    }
'''
i=h.index('</style>'); h=h[:i]+css+h[i:]
open('/mnt/project-files/elementor-alt/radiant-homepage-interactive-v10.html','w',encoding='utf-8').write(h)
print('ok')
