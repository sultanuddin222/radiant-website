# -*- coding: utf-8 -*-
"""About Us page, built on the service-page base (CQI v4 CSS/JS). Client photos 10a, 1a, 9b are always shown whole."""
import re
from content import CK, AR, ico, journey, subnav

UP = 'https://dev2.radconsultgrp.com/wp-content/uploads/2026/12/'
P = {'hero1': '10a.png', 'hero2': '1a.png', 'lead': '9b.png'}


def ph(key, alt, cls='', extra=''):
    u = UP + P[key]
    return f'<figure class="{cls} ph-c" style="--bgi:url({u})"{extra}><img src="{u}" alt="{alt}"></figure>'


SERVICES = [
    ('01', '/services/jci-accreditation-readiness/', 'shield', 'JCI Accreditation &amp; Readiness'),
    ('02', '/services/clinical-quality-improvement/', 'chart', 'Clinical Quality Improvement'),
    ('03', '/services/epidemiology-infection-prevention/', 'micro', 'Healthcare Epidemiology &amp; Infection Prevention'),
    ('04', '/services/patient-safety-clinical-governance/', 'heart', 'Patient Safety &amp; Clinical Governance'),
    ('05', '/services/hospital-commissioning-operations/', 'build', 'Hospital Commissioning &amp; Operations'),
    ('06', '/services/medical-tourism/', 'globe', 'Medical Tourism &amp; International Healthcare'),
    ('07', '/services/healthcare-capacity-building/', 'users', 'Healthcare Capacity Building'),
    ('08', '/services/aesthetic-medicine-plastic-surgery/', 'spark', 'Aesthetic Medicine &amp; Plastic Surgery'),
    ('09', '/services/webinars-seminars/', 'screen', 'Webinars &amp; Seminars'),
    ('10', '/services/occupational-medicine-employee-health/', 'brief', 'Occupational Medicine &amp; Employee Health'),
]


def body():
    s = f'''    <!-- PAGE HERO -->
    <section class="sp-hero" id="sp-top">
        <div class="wrap">
            <nav class="sp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><svg class="ico"><use href="#rx-right"/></svg><span aria-current="page">About Us</span></nav>
            <div class="sp-hero-g">
                <div>
                    <span class="tag" data-r="up"><i></i>About Radiant Healthcare</span>
                    <h1 class="ht" data-r="up" style="--d:.08s">Transforming Healthcare Through <em>Quality, Safety &amp; Global Standards</em></h1>
                    <p class="hp" data-r="up" style="--d:.16s">We help healthcare organizations strengthen clinical governance, improve patient outcomes, achieve international accreditation readiness and build sustainable, high-reliability healthcare systems.</p>
                    <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-cta">Schedule a Consultation {AR}</a><a class="btn gh" href="#ab-leader">Meet Our Leadership</a></div>
                    <div class="ticks" data-r="up" style="--d:.32s"><span>{CK}Strategic advisory</span><span>{CK}International standards</span><span>{CK}Practical implementation</span></div>
                </div>
                <div class="sp-media ab-hm">
                    <div class="sp-m1" data-r="zoom">{ph('hero1', 'Training session with clinical staff in a classroom', 'ab-f')}</div>
                    <div class="sp-m2" data-r="up" style="--d:.3s">{ph('hero2', 'Working session with clinicians around a meeting table', 'ab-f')}</div>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi">{ico('globe')}</span><span><b>US &amp; international</b>Working with clinical teams where care happens</span></div>
                </div>
            </div>
        </div>
    </section>
''' + subnav([('ab-who', 'Who We Are'), ('ab-diff', 'What Sets Us Apart'), ('ab-leader', 'Leadership'), ('sp-journey', 'Our Approach'), ('ab-reach', 'Where We Work'), ('ab-services', 'Services')])

    # WHO WE ARE
    pill = [('award', 'Clinical Excellence', 'Evidence-based clinical practice and measurable quality improvement.'),
            ('shield', 'Patient Safety', 'Reliable systems that protect patients, staff and visitors.'),
            ('globe', 'International Standards', 'Alignment with recognized national and international standards.'),
            ('refresh', 'Sustainable Systems', 'Capabilities that stay in place after our engagement ends.')]
    cards = ''.join(f'\n                <div class="sp-fcd" data-r="up"{f" style=\"--d:.{i}s\"" if i else ""}><span class="pi">{ico(a)}</span><h3 class="h3">{b}</h3><p>{c}</p></div>' for i, (a, b, c) in enumerate(pill))
    s += f'''
    <!-- WHO WE ARE -->
    <section class="sec" id="ab-who">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Who We Are</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Advancing Healthcare Excellence Through <em>Strategic Consulting</em></h2>
                </div>
                <div>
                    <p class="lead" data-r="up" style="--d:.16s">Radiant Healthcare Consultancy Group partners with hospitals, healthcare systems, clinics and laboratories to strengthen clinical quality, patient safety, infection prevention and operational performance.</p>
                    <p class="sm" data-r="up" style="--d:.2s;margin-top:14px">Through evidence-based strategies, international standards and practical implementation, we help healthcare organizations build reliable systems that support sustainable improvements in patient care. We are a strategic healthcare consultancy, working alongside your leaders and clinical teams.</p>
                </div>
            </div>
            <div class="sp-for">{cards}
            </div>
        </div>
    </section>
'''
    # WHAT SETS US APART (dark)
    wf = [('users', 'Healthcare Leadership Experience', 'Physician and executive leadership in clinical quality, patient safety and healthcare transformation.'),
          ('award', 'Accreditation &amp; Quality Expertise', 'Readiness for JCI and other recognized accreditation and regulatory standards.'),
          ('chart', 'Evidence-Based Improvement', 'Data, indicators and proven improvement methods that show real change.'),
          ('heart', 'Sustainable Clinical Governance', 'Structures, accountability and culture that keep care safe over time.')]
    items = ''.join(f'\n                    <div class="ab-wi" data-r="up"{f" style=\"--d:.{i}s\"" if i else ""}><span class="pi">{ico(a)}</span><span><b>{b}</b>{c}</span></div>' for i, (a, b, c) in enumerate(wf))
    s += f'''
    <!-- WHAT SETS US APART -->
    <section class="sec sp-std on-dk" id="ab-diff">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye lt" data-r="up">Why Radiant Healthcare</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Experience That Translates Into <em>Measurable Improvement</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Our consulting approach combines healthcare leadership experience, clinical quality expertise and international healthcare standards to help organizations move beyond compliance toward sustainable performance.</p>
            </div>
            <div class="ab-wf">{items}
            </div>
        </div>
    </section>
'''
    # LEADERSHIP (client photo 9b, shown whole)
    s += f'''
    <!-- LEADERSHIP -->
    <section class="sec" id="ab-leader">
        <div class="wrap ab-ld">
            <div class="ab-ldp" data-r="zoom">{ph('lead', 'Dr. Ashraf Khan leading a working session', 'ab-ldi')}
                <div class="ab-ldt"><b>Dr. Ashraf Khan, MD, MPH, MBA</b>Founder &amp; CEO</div>
            </div>
            <div>
                <span class="eye" data-r="up">Meet Our Leadership</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Healthcare Leadership With a <em>Global Perspective</em></h2>
                <div class="ab-ldn" data-r="up" style="--d:.12s"><b>Dr. Ashraf Khan, MD, MPH, MBA</b><em>Executive Leadership. Physician, Healthcare Epidemiologist</em></div>
                <p class="lead" data-r="up" style="--d:.16s">Physician, healthcare epidemiologist and healthcare executive with over 25 years of experience in clinical quality, patient safety, infection prevention, preventive medicine and healthcare transformation.</p>
                <p class="sm" data-r="up" style="--d:.2s">As CEO of Radiant Healthcare Consultancy Group, Dr. Ashraf Khan focuses on helping healthcare organizations strengthen clinical governance, improve patient outcomes and develop sustainable high-reliability systems. He works directly with leaders and frontline teams through workshops, training and interactive huddles with patient care staff.</p>
                <div class="ab-cr" data-r="up" style="--d:.24s"><span>MD</span><span>MPH</span><span>MBA</span></div>
                <a class="btn" href="#rhx-cta" data-r="up">Schedule a Consultation {AR}</a>
            </div>
        </div>
    </section>
'''
    # APPROACH (homepage copy)
    s += journey(dict(eye='Our Approach', h2='Building Healthcare Systems That Deliver <em>Sustainable Results</em>',
                      lead='Every engagement follows the same disciplined approach, scaled to the size and needs of your organization.',
                      steps=[('Assess', 'Evaluate current clinical systems, operational processes and accreditation readiness.'),
                             ('Strategize', 'Develop practical improvement plans aligned with organizational goals.'),
                             ('Implement', 'Support clinical teams in implementing quality, governance and patient safety initiatives.'),
                             ('Measure', 'Monitor performance through relevant indicators, audits and measurable outcomes.'),
                             ('Sustain', 'Strengthen organizational capabilities and embed continuous improvement.')]))
    # WHERE WE WORK + WHO WE WORK WITH
    mk = [('United States', 'Supporting healthcare organizations with clinical quality, patient safety, operational performance and relevant accreditation readiness.'),
          ('GCC Countries', 'Helping healthcare institutions strengthen clinical governance, international accreditation readiness and healthcare development.'),
          ('Southeast Asia', 'Supporting healthcare capacity building, international standards and medical tourism readiness.')]
    mkh = ''.join(f'\n                <div class="ab-mk" data-r="up"{f" style=\"--d:.{i}s\"" if i else ""}><span class="no">0{i + 1}</span><h3 class="h3">{a}</h3><p>{b}</p></div>' for i, (a, b) in enumerate(mk))
    ww = [('build', 'Hospitals &amp; Healthcare Systems'), ('heart', 'Clinics &amp; Surgical Centers'), ('micro', 'Medical Laboratories'), ('brief', 'Healthcare Investors &amp; Institutions')]
    wwh = ''.join(f'<span class="ab-ww">{ico(a)}{b}</span>' for a, b in ww)
    s += f'''
    <!-- WHERE WE WORK -->
    <section class="sec sp-gr" id="ab-reach">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">International Reach</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Supporting Healthcare Excellence <em>Across Global Markets</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">From established healthcare systems to emerging medical institutions, we support organizations seeking stronger governance, improved quality and internationally aligned healthcare practices.</p>
            </div>
            <div class="ab-mks">{mkh}
            </div>
            <div class="ab-wws" data-r="up"><b>Who we work with</b>{wwh}</div>
        </div>
    </section>
'''
    # SERVICES
    sv = ''.join(f'\n                <a class="ab-sv" href="{u}" data-r="up"><span class="pi">{ico(ic)}</span><span class="k">{n}</span><b>{t}</b>{AR}</a>' for n, u, ic, t in SERVICES)
    s += f'''
    <!-- SERVICES -->
    <section class="sec" id="ab-services">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Our Services</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Ten Service Areas, <em>One Partner</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Each service can stand on its own or combine with others into one program, shaped around your organization's priorities.</p>
            </div>
            <div class="ab-svs">{sv}
            </div>
        </div>
    </section>
'''
    return s


CSS = '''
    /* ---------- About Us page ---------- */
    .rhx .ab-f {
        margin: 0;
        width: 100%;
        height: 100%
    }

    .rhx .ab-wf {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px
    }

    .rhx .ab-wi {
        display: flex;
        flex-direction: column;
        gap: 14px;
        padding: 26px 24px;
        border-radius: 22px;
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .12);
        font-size: 15px;
        line-height: 1.6;
        color: #C3D0DC
    }

    .rhx .ab-wi b {
        display: block;
        color: #fff;
        font-size: 17px;
        line-height: 1.3;
        margin-bottom: 6px
    }

    .rhx .ab-wi .pi {
        display: grid;
        place-items: center;
        width: 50px;
        height: 50px;
        border-radius: 16px;
        background: rgba(111, 195, 204, .14);
        color: var(--tlt)
    }

    .rhx .ab-wi .pi .ico {
        width: 24px;
        height: 24px
    }

    .rhx .ab-ld {
        display: grid;
        grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr);
        gap: clamp(40px, 6vw, 96px);
        align-items: center
    }

    .rhx .ab-ldp {
        position: relative
    }

    .rhx .ab-ldi {
        margin: 0;
        border-radius: 30px;
        aspect-ratio: 1077/1461;
        max-height: 640px;
        width: 100%
    }

    .rhx .ab-ldt {
        position: absolute;
        right: -18px;
        bottom: 32px;
        padding: 16px 20px;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 24px 50px -24px rgba(11, 29, 51, .45);
        font-size: 13px;
        color: var(--tx)
    }

    .rhx .ab-ldt b {
        display: block;
        color: var(--nv);
        font-size: 15px
    }

    .rhx .ab-ldn {
        margin: 6px 0 18px;
        padding-left: 16px;
        border-left: 3px solid var(--tl)
    }

    .rhx .ab-ldn b {
        display: block;
        font-size: 19px;
        color: var(--nv)
    }

    .rhx .ab-ldn em {
        font-style: normal;
        font-size: 14px;
        color: var(--tl);
        font-weight: 700
    }

    .rhx .ab-cr {
        display: flex;
        gap: 8px;
        margin: 22px 0 30px
    }

    .rhx .ab-cr span {
        padding: 7px 16px;
        border-radius: 999px;
        background: #EAF3F4;
        color: var(--td);
        font-weight: 800;
        font-size: 13px;
        letter-spacing: .06em
    }

    .rhx .ab-mks {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px
    }

    .rhx .ab-mk {
        position: relative;
        padding: 30px 28px;
        border-radius: 24px;
        background: #fff;
        border: 1px solid var(--ln)
    }

    .rhx .ab-mk .no {
        display: block;
        font-size: 44px;
        font-weight: 800;
        line-height: 1;
        color: transparent;
        -webkit-text-stroke: 1.4px var(--tl);
        margin-bottom: 18px
    }

    .rhx .ab-wws {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 28px
    }

    .rhx .ab-wws b {
        color: var(--nv);
        margin-right: 6px
    }

    .rhx .ab-ww {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 999px;
        background: #fff;
        border: 1px solid var(--ln);
        font-size: 14px;
        font-weight: 600;
        color: var(--nv)
    }

    .rhx .ab-ww .ico {
        width: 17px;
        height: 17px;
        color: var(--tl)
    }

    .rhx .ab-svs {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px
    }

    .rhx a.ab-sv {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 20px 16px 16px;
        border-radius: 18px;
        border: 1px solid var(--ln);
        background: #fff;
        color: var(--nv);
        font-size: 16px;
        transition: border-color .3s, transform .3s, box-shadow .3s
    }

    .rhx a.ab-sv .pi {
        flex: none;
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #EAF3F4;
        color: var(--tl)
    }

    .rhx a.ab-sv .pi .ico {
        width: 22px;
        height: 22px
    }

    .rhx a.ab-sv .k {
        font-size: 12px;
        font-weight: 800;
        color: var(--tl);
        letter-spacing: .08em
    }

    .rhx a.ab-sv b {
        flex: 1;
        line-height: 1.35
    }

    .rhx a.ab-sv>.ico {
        width: 18px;
        height: 18px;
        color: var(--tl);
        transition: transform .3s
    }

    .rhx a.ab-sv:hover {
        border-color: var(--tl);
        transform: translateY(-3px);
        box-shadow: 0 18px 40px -26px rgba(11, 29, 51, .5)
    }

    .rhx a.ab-sv:hover>.ico {
        transform: translateX(4px)
    }

    @media (max-width:1100px) {
        .rhx .ab-wf {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }
    }

    @media (max-width:960px) {
        .rhx .ab-ld,
        .rhx .ab-mks,
        .rhx .ab-svs {
            grid-template-columns: 1fr
        }

        .rhx .ab-ldp {
            max-width: 460px
        }

        .rhx .ab-ldt {
            right: 12px
        }
    }

    @media (max-width:600px) {
        .rhx .ab-wf {
            grid-template-columns: 1fr
        }
    }
'''


def build_about(base, phc_css):
    h = base
    a = h.index('    <!-- PAGE HERO -->')
    b = h.index('    <!-- CTA + FORM')
    h = h[:a] + body().lstrip('\n') + '\n' + h[b:]
    h, n = re.subn(r'Start Your <em>Quality Improvement</em> Conversation', 'Start the <em>Conversation</em>', h); assert n == 1
    h, n = re.subn(r'discuss your clinical quality goals', 'discuss your goals', h); assert n == 1
    h = h.replace('<option selected>Clinical Quality Improvement</option>', '<option>Clinical Quality Improvement</option>')
    h = h.replace('<option value="" disabled>Select a service area</option>', '<option value="" disabled selected>Select a service area</option>')
    h = h.replace('</style>', phc_css + CSS + '\n</style>', 1)
    top = h.index('<link rel="preconnect"')
    note = ('<!-- Radiant Healthcare: About Us page (v1, 4 Dec 2026). Built on the service-page template. No header/footer (global shortcodes).\n'
            '     Client photos (Media Library 2026/12, always shown whole, never cropped): 10a.png (hero), 1a.png (hero inset), 9b.png (leadership).\n'
            '     Copy from the approved homepage and the project brief. -->')
    return note + '\n' + h[top:]
