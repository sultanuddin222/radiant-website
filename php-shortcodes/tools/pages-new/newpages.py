# -*- coding: utf-8 -*-
"""Industries, Medical Tourism (top-level) and Contact Us pages, built on the service-page base (CQI v4 CSS/JS).
Copy comes from the approved homepage, About page and project brief. No invented stats, clients or credentials."""
import re, json, html as H
from content import CK, AR, ico, subnav, journey, whofor, related, faq, toolkit, REL

UP12 = 'https://dev2.radconsultgrp.com/wp-content/uploads/2026/12/'

SVC = {
    '01': ('/services/jci-accreditation-readiness/', 'shield', 'JCI Accreditation &amp; Readiness'),
    '02': ('/services/clinical-quality-improvement/', 'chart', 'Clinical Quality Improvement'),
    '03': ('/services/epidemiology-infection-prevention/', 'micro', 'Healthcare Epidemiology &amp; Infection Prevention'),
    '04': ('/services/patient-safety-clinical-governance/', 'heart', 'Patient Safety &amp; Clinical Governance'),
    '05': ('/services/hospital-commissioning-operations/', 'build', 'Hospital Commissioning &amp; Operations'),
    '06': ('/services/medical-tourism/', 'globe', 'Medical Tourism &amp; International Healthcare'),
    '07': ('/services/healthcare-capacity-building/', 'users', 'Healthcare Capacity Building'),
    '08': ('/services/aesthetic-medicine-plastic-surgery/', 'spark', 'Aesthetic Medicine &amp; Plastic Surgery'),
    '09': ('/services/webinars-seminars/', 'screen', 'Webinars &amp; Seminars'),
    '10': ('/services/occupational-medicine-employee-health/', 'brief', 'Occupational Medicine &amp; Employee Health'),
}

BR_LI = '<svg class="brand" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>'
BR_WA = '<svg class="brand" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.8h-.01a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.72.98 1-3.63-.24-.37a9.8 9.8 0 0 1-1.5-5.22c0-5.42 4.41-9.83 9.84-9.83 2.63 0 5.1 1.03 6.95 2.88a9.77 9.77 0 0 1 2.88 6.95c0 5.42-4.41 9.83-9.84 9.83zm8.37-18.2A11.76 11.76 0 0 0 12.05.13C5.5.13.17 5.46.17 12c0 2.09.55 4.13 1.59 5.93L.07 24l6.22-1.63a11.82 11.82 0 0 0 5.75 1.47h.01c6.54 0 11.87-5.33 11.87-11.87 0-3.17-1.23-6.15-3.48-8.39z"/></svg>'

EXTRA_SYM = '''<symbol id="rx-phone" viewBox="0 0 24 24"><path d="M5 4h3.5l1.5 4-2 1.5a11 11 0 0 0 6.5 6.5L16 14l4 1.5V19a1.5 1.5 0 0 1-1.6 1.5A16.5 16.5 0 0 1 3.5 5.6 1.5 1.5 0 0 1 5 4z"/></symbol>
<symbol id="rx-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/></symbol>
<symbol id="rx-pin" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
<symbol id="rx-copy" viewBox="0 0 24 24"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/></symbol>
<symbol id="rx-plane" viewBox="0 0 24 24"><path d="M21 15.5l-8-4.5V5a1.5 1.5 0 0 0-3 0v6l-8 4.5v2l8-2.5v4l-2.5 1.8V22l4-1 4 1v-1.2L13 19v-4l8 2.5z"/></symbol>
<symbol id="rx-lab" viewBox="0 0 24 24"><path d="M9 3h6M10 3v6l-5.5 9.5A2 2 0 0 0 6.2 21h11.6a2 2 0 0 0 1.7-2.5L14 9V3"/><path d="M7.5 15h9"/></symbol>
<symbol id="rx-gov" viewBox="0 0 24 24"><path d="M3 10l9-6 9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 21h18"/></symbol>
<symbol id="rx-clinic" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M12 7v6M9 10h6M9 21v-4h6v4"/></symbol>
<symbol id="rx-chat" viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.6A8 8 0 1 1 21 12z"/><path d="M8.5 11h.01M12 11h.01M15.5 11h.01"/></symbol>'''


def d(i):
    return f' style="--d:.{i}s"' if i else ''


def svc_links(ids, cls='in-sl'):
    return ''.join(f'<a class="{cls}" href="{SVC[k][0]}">{ico(SVC[k][1])}{SVC[k][2]}</a>' for k in ids)


def pic(fname, alt, cls=''):
    return f'<img{f" class=\"{cls}\"" if cls else ""} src="{UP12 + fname}" alt="{alt}">'


def client(fname, alt, cls=''):
    """Client photo: always shown whole (contain), blurred copy of the same photo fills the frame."""
    u = UP12 + fname
    return f'<figure class="{cls} ph-c" style="--bgi:url({u})"><img src="{u}" alt="{alt}"></figure>'


def slot(fname, alt, icon):
    """Image slot: shows the photo once it is uploaded to the Media Library (2026/12); until then a branded panel."""
    u = UP12 + fname
    return f'<div class="ph-slot">{ico(icon)}<img src="{u}" alt="{alt}" onerror="this.remove()"></div>'


def hero(crumb, tag, h1, hp, btn2, ticks, media):
    t = ''.join(f'<span>{CK}{x}</span>' for x in ticks)
    return f'''    <!-- PAGE HERO -->
    <section class="sp-hero" id="sp-top">
        <div class="wrap">
            <nav class="sp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><svg class="ico"><use href="#rx-right"/></svg><span aria-current="page">{crumb}</span></nav>
            <div class="sp-hero-g">
                <div>
                    <span class="tag" data-r="up"><i></i>{tag}</span>
                    <h1 class="ht" data-r="up" style="--d:.08s">{h1}</h1>
                    <p class="hp" data-r="up" style="--d:.16s">{hp}</p>
                    <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-cta">Schedule a Consultation {AR}</a><a class="btn gh" href="{btn2[0]}">{btn2[1]}</a></div>
                    <div class="ticks" data-r="up" style="--d:.32s">{t}</div>
                </div>
{media}
            </div>
        </div>
    </section>
'''


def sec_head(eye, h2, lead, dark=False):
    return f'''            <div class="sp-hd">
                <div><span class="eye{" lt" if dark else ""}" data-r="up">{eye}</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">{h2}</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">{lead}</p>
            </div>'''


MARKETS = [('United States', 'Supporting healthcare organizations with clinical quality, patient safety, operational performance and relevant accreditation readiness.'),
           ('GCC Countries', 'Helping healthcare institutions strengthen clinical governance, international accreditation readiness and healthcare development.'),
           ('Southeast Asia', 'Supporting healthcare capacity building, international standards and medical tourism readiness.')]


def markets(sid, eye, h2, lead, items=MARKETS, grey=True, photos=None):
    c = ''.join(f'\n                <div class="in-mk" data-r="up"{d(i)}><span class="no">0{i + 1}</span><h3 class="h3">{a}</h3><p>{b}</p></div>' for i, (a, b) in enumerate(items))
    return f'''
    <!-- MARKETS -->
    <section class="sec{" sp-gr" if grey else ""}" id="{sid}">
        <div class="wrap">
{sec_head(eye, h2, lead)}
            <div class="in-mks">{c}
            </div>{photos or ''}
        </div>
    </section>
'''


APPROACH = dict(eye='Our Approach', h2='Building Healthcare Systems That Deliver <em>Sustainable Results</em>',
                lead='Whatever your sector, every engagement follows the same disciplined approach, scaled to the size and needs of your organization.',
                steps=[('Assess', 'Evaluate current clinical systems, operational processes and accreditation readiness.'),
                       ('Strategize', 'Develop practical improvement plans aligned with organizational goals.'),
                       ('Implement', 'Support clinical teams in implementing quality, governance and patient safety initiatives.'),
                       ('Measure', 'Monitor performance through relevant indicators, audits and measurable outcomes.'),
                       ('Sustain', 'Strengthen organizational capabilities and embed continuous improvement.')])

# =====================================================================================  INDUSTRIES
SECTORS = [
    ('build', 'Hospitals &amp; Healthcare Systems', 'Hospitals',
     'Acute care hospitals and multi-site health systems working to raise clinical quality and patient safety, and to prepare for national and international standards.',
     ['Accreditation readiness and survey preparation', 'Fewer healthcare-associated infections and adverse events', 'Clear clinical governance and accountability', 'Consistent quality across departments and sites'],
     ['Gap assessments, tracers and mock surveys', 'Quality and patient safety programs with measurable indicators', 'Infection prevention and surveillance systems', 'Leadership coaching and frontline training'],
     ['01', '02', '03', '04']),
    ('clinic', 'Clinics &amp; Surgical Centers', 'Clinics',
     'Outpatient clinics, specialty centers and ambulatory surgical facilities that need safe, reliable processes at a smaller scale.',
     ['Safe procedures and infection control', 'Credentialing, consent and documentation', 'Patient experience and service quality', 'Readiness for licensing and accreditation reviews'],
     ['Right-sized policies, procedures and checklists', 'Infection prevention, sterilization and environmental reviews', 'Patient safety and incident learning systems', 'Staff training and competency programs'],
     ['02', '03', '04', '01']),
    ('lab', 'Medical Laboratories', 'Laboratories',
     'Clinical and reference laboratories strengthening their quality management systems and preparing for laboratory accreditation such as ISO 15189 and CAP.',
     ['A documented quality management system', 'Accreditation readiness and internal audits', 'Biosafety and specimen-handling safety', 'Competent, well-trained laboratory teams'],
     ['Readiness reviews against laboratory standards', 'Quality indicators, audits and corrective action', 'Biosafety and infection control practices', 'Training and capacity building for laboratory staff'],
     ['02', '03', '07']),
    ('brief', 'Healthcare Investors &amp; Developers', 'Investors',
     'Owners, investors and developers planning, opening or acquiring healthcare facilities who want quality and safety built in from day one.',
     ['Opening new or expanded facilities safely', 'Regulatory and licensing readiness', 'Governance and operating models that work', 'Due-diligence views on quality and safety'],
     ['Hospital commissioning road maps and readiness reviews', 'Clinical governance and leadership structures', 'Policies, staffing and operational readiness', 'International patient program planning'],
     ['05', '04', '06']),
    ('gov', 'Government &amp; Public Health', 'Government',
     'Government healthcare departments and public institutions strengthening quality, safety and infection prevention across their facilities and workforce.',
     ['System-wide quality and patient safety frameworks', 'Infection prevention and surveillance capability', 'Workforce education at scale', 'Alignment with international standards'],
     ['Frameworks, standards and implementation guidance', 'Surveillance design and outbreak readiness', 'Training programs, webinars and seminars', 'Capacity building for quality and IPC leaders'],
     ['03', '07', '09', '02']),
    ('globe', 'International &amp; Medical Tourism Providers', 'Medical Tourism',
     'Hospitals, clinics and health systems that welcome international patients and want a program built on trust, quality and continuity of care.',
     ['A trusted, accredited international offer', 'Safe pathways from first enquiry to follow-up', 'Clear information for patients and partners', 'Quality that holds up to international scrutiny'],
     ['International patient program strategy and design', 'Accreditation readiness for international standards', 'Patient pathway and care coordination design', 'Quality and patient experience measurement'],
     ['06', '01', '02']),
    ('spark', 'Aesthetic Medicine &amp; Plastic Surgery', 'Aesthetic',
     'Aesthetic medicine clinics and plastic surgery practices building or growing a safe, compliant and well-run service.',
     ['Clinic set-up and business development', 'Safe procedures and infection control', 'Accreditation and regulatory readiness', 'Consistent patient experience'],
     ['A phased clinic consulting road map', 'Policies, credentialing and safety systems', 'Infection prevention for procedure areas', 'Accreditation readiness support'],
     ['08', '04', '03']),
    ('users', 'Employers &amp; Corporate Health', 'Employers',
     'Employers developing occupational health and employee health programs that protect their workforce and support a safe workplace.',
     ['Healthy, safe and productive employees', 'Injury and illness prevention', 'Workers’ compensation and return-to-work processes', 'Clear occupational health policies'],
     ['Occupational health program development', 'Injury and Illness Prevention Program (IIPP) support', 'Workers’ compensation program guidance', 'Employee education and training'],
     ['10', '07']),
]

SEC_IMG = ['medical-professionals-treating-patient-at-hospital-2026-09-22-19-28-05-utc.jpg', 'medical-staff-at-a-clinic-s-reception-desk-2026-09-24-22-54-44-utc.jpg', 'close-up-of-microscope-in-laboratory-setting-2026-09-21-08-24-52-utc.jpg', 'modern-architecture-with-blue-sky-and-glass-facade-2026-09-22-10-22-02-utc.jpg', 'professionals-in-business-attending-conference-mee-2026-09-22-03-04-43-utc.jpg', 'planes-on-a-world-map-travel-concept-2026-09-24-02-53-18-utc.jpg', 'elegant-office-reception-area-with-modern-design-e-2026-09-21-12-27-47-utc.jpg', 'workers-inspecting-factory-in-protective-gear-2026-09-24-23-04-00-utc.jpg']
SEC_ALT = ['Clinical team caring for a patient at the bedside', 'Staff at the reception desk of an outpatient clinic', 'Microscope in a clinical laboratory', 'Modern healthcare building with a glass facade', 'Healthcare leaders attending a briefing', 'Airplanes on a world map', 'Reception area of a modern aesthetic clinic', 'Workers in protective gear completing a safety inspection']

ROLES = [
    ('Hospital CEOs &amp; Executives', 'You need a clear view of quality, safety and readiness across the organization, and a plan that teams can deliver.', ['01', '02', '04', '05']),
    ('Owners &amp; Investors', 'You want quality and safety built into new and existing facilities, with governance that protects patients and the organization.', ['05', '04', '06']),
    ('Quality Directors', 'You need practical programs, indicators and methods that show measurable improvement.', ['02', '04', '07']),
    ('Accreditation Directors', 'You are preparing for a survey and need a structured gap assessment, tracers and a realistic readiness plan.', ['01', '02', '04']),
    ('Clinical Governance Leaders', 'You want clear accountability, reliable safety systems and a culture of learning.', ['04', '02', '07']),
    ('Infection Prevention Specialists', 'You need strong surveillance, practical prevention bundles and outbreak readiness.', ['03', '07', '09']),
    ('Laboratory Directors', 'You are strengthening your quality management system and preparing for laboratory accreditation.', ['02', '03', '07']),
    ('Government Healthcare Departments', 'You want system-wide standards, workforce capability and stronger infection prevention.', ['03', '07', '09', '02']),
    ('International Healthcare Organizations', 'You serve patients across borders and need quality and safety that meet international expectations.', ['06', '01', '02']),
    ('Employers &amp; HR Leaders', 'You want occupational health programs that keep employees safe and healthy at work.', ['10', '07']),
]


def industries_body():
    from ind8 import IND, url as ind_url
    tiles = ''.join(f'\n                    <a class="in-tl" href="{ind_url(IND[i])}"><span class="pi">{ico(s[0])}</span><b>{s[2]}</b></a>' for i, s in enumerate(SECTORS))
    media = f'''                <div class="sp-media">
                    <div class="sp-m1" data-r="zoom">{pic('medical-professionals-collaborating-at-a-hospital-2026-09-21-21-32-41-utc.jpg', 'Healthcare leaders collaborating around a meeting table')}</div>
                    <div class="sp-m2" data-r="up" style="--d:.3s">{pic('medical-professionals-discussing-patient-care-in-h-2026-09-24-14-36-40-utc.jpg', 'Nursing staff discussing patient care')}</div>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi">{ico('layers')}</span><span><b>8 sectors, 10 services</b>One partner across the healthcare industry</span></div>
                </div>'''
    s = hero('Industries', 'Industries We Serve', 'Supporting Healthcare Organizations <em>Across the Industry</em>',
             'From established healthcare systems to emerging medical institutions, we support organizations seeking stronger governance, improved quality and internationally aligned healthcare practices.',
             ('#in-sectors', 'Find Your Sector'), ['Hospitals to laboratories', 'Public and private sector', 'One partner, ten services'], media)
    s += f'''
    <!-- SECTOR QUICK LINKS -->
    <div class="in-jump">
        <div class="wrap">
            <div class="in-mo" aria-label="Sectors we support" data-r="up">{tiles}
            </div>
        </div>
    </div>
'''
    s += subnav([('in-sectors', 'Sectors'), ('in-roles', 'By Role'), ('in-markets', 'Markets'), ('sp-journey', 'Our Approach'), ('sp-faq', 'FAQ')])
    # sector explorer (no photos: icon header band)
    tabs, panels = [], []
    for i, (ic, name, short, p, pri, helpl, ids) in enumerate(SECTORS):
        on = i == 0
        tabs.append(f'<button type="button" class="sp-xt{" on" if on else ""}" role="tab" aria-selected="{"true" if on else "false"}"{"" if on else " tabindex=\"-1\""} id="sp-xt{i}" aria-controls="sp-xp{i}"><span class="nm">{i + 1:02d}</span>{name}{AR}</button>')
        a = ''.join(f'<li>{CK}{x}</li>' for x in pri)
        b = ''.join(f'<li>{CK}{x}</li>' for x in helpl)
        panels.append(f'''                    <div class="sp-xp{" on" if on else ""}" role="tabpanel" id="sp-xp{i}" aria-labelledby="sp-xt{i}">
                        <div class="in-xh"><img class="in-xim" src="{UP12 + SEC_IMG[i]}" alt="{SEC_ALT[i]}" loading="lazy"><span class="bi">{ico(ic)}</span><span class="k">Sector {i + 1:02d}</span><h3 class="h3">{name}</h3></div>
                        <div class="sp-xb">
                            <p>{p}</p>
                            <div class="in-cols">
                                <div><b class="in-lt">Common priorities</b><ul>{a}</ul></div>
                                <div><b class="in-lt">How we help</b><ul>{b}</ul></div>
                            </div>
                            <div class="in-rel"><b class="in-lt">Related services</b><div class="in-sls">{svc_links(ids)}</div></div>
                            <a class="btn in-go" href="{ind_url(IND[i])}">Explore {name} {AR}</a>
                        </div>
                    </div>''')
    s += f'''
    <!-- SECTORS (explorer) -->
    <section class="sec sp-gr" id="in-sectors">
        <div class="wrap">
{sec_head('Sectors We Support', 'Expertise Shaped Around <em>Your Organization</em>', 'Each sector has its own pressures, standards and priorities. Choose yours to see where we typically help and which services fit best.')}
            <div class="sp-x">
                <div class="sp-xl" role="tablist" aria-label="Sectors" data-r="left">
                    {(chr(10) + '                    ').join(tabs)}
                </div>
                <div class="sp-xps" data-r="up" style="--d:.15s">
{chr(10).join(panels)}
                </div>
            </div>
        </div>
    </section>
'''
    # roles
    rb = ''.join(f'\n                    <button type="button" class="in-rb{" on" if i == 0 else ""}" aria-pressed="{"true" if i == 0 else "false"}" data-s="{",".join(ids)}" data-t="{H.escape(H.unescape(t))}">{n}</button>' for i, (n, t, ids) in enumerate(ROLES))
    first = ROLES[0]
    sg = ''.join(f'\n                        <a class="in-sg{" hit" if k in first[2] else ""}" href="{u}" data-k="{k}"><span class="k">{k}</span>{ico(ic)}<b>{t}</b></a>' for k, (u, ic, t) in SVC.items())
    s += f'''
    <!-- BY ROLE (interactive) -->
    <section class="sec sp-std on-dk" id="in-roles">
        <div class="wrap">
{sec_head('Find Your Starting Point', 'Where to Start, <em>Based on Your Role</em>', 'Pick the role closest to yours. We highlight the services leaders in that role most often start with. Every engagement is shaped around your organization.', dark=True)}
            <div class="in-rg">
                <div class="in-rbs" data-r="up" style="--d:.2s" role="group" aria-label="Your role">{rb}
                </div>
                <div class="in-rp" data-r="right" style="--d:.28s" aria-live="polite">
                    <div class="in-rph"><span class="eye lt">Suggested starting points</span><h3 class="h3 in-rn">{first[0]}</h3><p class="in-rt">{first[1]}</p></div>
                    <div class="in-sgs">{sg}
                    </div>
                    <a class="lnk" href="#rhx-cta" style="color:var(--tlt)">Talk to us about your priorities {AR}</a>
                </div>
            </div>
        </div>
    </section>
'''
    s += markets('in-markets', 'Global Markets', 'Supporting Healthcare Excellence <em>Across Global Markets</em>',
                 'Our priority markets are the United States, GCC countries and Southeast Asia. We also work with international healthcare organizations seeking internationally aligned practices.',
                 photos=f'''
            <div class="in-cph">
                <div class="in-cpg">{client('5-enhance.png', 'Dr. Ashraf Khan presenting at an international healthcare conference', 'in-cp')}{client('11a.png', 'Working session with clinical staff', 'in-cp')}{client('6a.png', 'Huddle with patient care staff', 'in-cp')}</div>
                <span class="in-cap">{ico('users')}Original interactions with clinical staff, US and international healthcare facilities</span>
            </div>''')
    s += journey(APPROACH)
    s += faq([('Do you only work with hospitals?', 'No. We work with hospitals and health systems, clinics and surgical centers, medical laboratories, investors and developers, government healthcare departments, medical tourism providers, aesthetic practices and employers.'),
              ('Which markets do you focus on?', 'Our priority markets are the United States, GCC countries and Southeast Asia. Tell us where your organization is based and we will discuss how we can support you.'),
              ('Can services be combined?', 'Yes. Each service can stand on its own or combine with others into one program, shaped around your organization’s priorities.'),
              ('We are not sure where to start. Can you help?', 'Yes. Most engagements begin with a conversation and an assessment of where you are today. From there we recommend practical next steps.')])
    return s


COMMON_CSS = '''
    /* ---------- shared by Industries, Medical Tourism, Contact ---------- */
    .rhx .in-lt {
        display: block;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--tl);
        margin-bottom: 14px
    }

    .rhx .in-mks {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px
    }

    .rhx .in-mk {
        position: relative;
        padding: 30px 28px;
        border-radius: 24px;
        background: #fff;
        border: 1px solid var(--ln);
        transition: transform .4s cubic-bezier(.2, .7, .2, 1), box-shadow .4s
    }

    .rhx .in-mk:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 50px -30px rgba(11, 29, 51, .4)
    }

    .rhx .in-mk .no {
        display: block;
        font-size: 44px;
        font-weight: 800;
        line-height: 1;
        color: transparent;
        -webkit-text-stroke: 1.4px var(--tl);
        margin-bottom: 18px
    }

    .rhx .in-mk p {
        font-size: 15px;
        line-height: 1.6
    }

    @media (max-width:960px) {
        .rhx .in-mks {
            grid-template-columns: 1fr
        }
    }
'''

IND_CSS = '''
    /* ---------- Industries page ---------- */
    .rhx .in-jump {
        position: relative;
        z-index: 3;
        margin-top: -52px;
        padding-bottom: 8px
    }

    .rhx .in-mo {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px
    }

    .rhx a.in-tl {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 16px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid var(--ln);
        box-shadow: 0 24px 40px -30px rgba(11, 29, 51, .45);
        color: var(--nv);
        font-size: 15px;
        line-height: 1.3;
        transition: border-color .3s, transform .35s cubic-bezier(.2, .7, .2, 1), box-shadow .35s
    }

    .rhx a.in-tl .pi {
        flex: none;
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: #EAF3F4;
        color: var(--tl);
        transition: background .3s, color .3s
    }

    .rhx a.in-tl:hover {
        color: var(--nv);
        border-color: var(--tl);
        transform: translateY(-3px);
        box-shadow: 0 30px 50px -30px rgba(11, 29, 51, .5)
    }

    .rhx a.in-tl:hover .pi {
        background: var(--nv);
        color: #fff
    }

    .rhx #in-sectors {
        padding-top: clamp(56px, 7vw, 96px)
    }

    .rhx .in-xim {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.06);
        transition: transform 1.4s cubic-bezier(.2, .7, .2, 1)
    }

    .rhx .sp-xp.on .in-xim {
        transform: scale(1)
    }

    .rhx .in-cph {
        margin-top: 28px
    }

    .rhx .in-cpg {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px
    }

    .rhx .in-cp {
        margin: 0;
        border-radius: 24px;
        aspect-ratio: 4/3
    }

    .rhx .in-cap {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 16px;
        font-size: 13.5px;
        font-weight: 600;
        color: #5B6878
    }

    .rhx .in-cap .ico {
        width: 18px;
        height: 18px;
        color: var(--tl)
    }

    .rhx .in-xh {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: clamp(24px, 3vw, 36px) clamp(24px, 3vw, 40px);
        background: var(--nv);
        color: #fff;
        overflow: hidden
    }

    .rhx .in-xh {
        min-height: 230px;
        justify-content: flex-end
    }

    .rhx .in-xh:before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 1;
        background: linear-gradient(180deg, rgba(11, 29, 51, .05) 0%, rgba(11, 29, 51, .55) 50%, rgba(11, 29, 51, .92) 100%)
    }

    .rhx .in-xh>*:not(img) {
        z-index: 2
    }

    .rhx .in-xh .bi {
        position: absolute;
        right: clamp(20px, 3vw, 40px);
        top: 50%;
        transform: translateY(-50%);
        display: grid;
        place-items: center;
        width: 84px;
        height: 84px;
        border-radius: 24px;
        background: rgba(111, 195, 204, .14);
        color: var(--tlt)
    }

    .rhx .in-xh .bi .ico {
        width: 40px;
        height: 40px;
        stroke-width: 1.5
    }

    .rhx .in-xh .k {
        position: relative;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--tlt)
    }

    .rhx .in-xh .h3 {
        position: relative;
        color: #fff;
        font-size: clamp(22px, 2.2vw, 28px);
        margin: 0;
        padding-right: 110px
    }

    .rhx .in-cols {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px 32px
    }

    .rhx .in-cols ul {
        grid-template-columns: 1fr !important
    }

    .rhx .in-rel {
        margin-top: 26px;
        padding-top: 22px;
        border-top: 1px solid var(--ln)
    }

    .rhx .in-sls {
        display: flex;
        flex-wrap: wrap;
        gap: 8px
    }

    .rhx a.in-sl {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 999px;
        background: #EAF3F4;
        color: var(--td);
        font-size: 13.5px;
        font-weight: 700;
        transition: background .3s, color .3s
    }

    .rhx a.in-sl .ico {
        width: 16px;
        height: 16px
    }

    .rhx .sp-xb a.in-go {
        margin-top: 24px
    }

    .rhx a.in-sl:hover {
        background: var(--nv);
        color: #fff
    }

    .rhx .in-rg {
        display: grid;
        grid-template-columns: minmax(0, .9fr) minmax(0, 1.3fr);
        gap: clamp(24px, 4vw, 56px);
        align-items: start
    }

    .rhx .in-rbs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px
    }

    .rhx button.in-rb {
        padding: 12px 18px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, .18);
        background: rgba(255, 255, 255, .04);
        color: #DCE5EE;
        font-size: 14.5px;
        font-weight: 700;
        transition: background .3s, border-color .3s, color .3s
    }

    .rhx button.in-rb:hover {
        border-color: var(--tlt);
        color: #fff
    }

    .rhx button.in-rb.on {
        background: var(--tl);
        border-color: var(--tl);
        color: #fff
    }

    .rhx .in-rp {
        border-radius: 28px;
        padding: clamp(24px, 3vw, 36px);
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .12)
    }

    .rhx .in-rph .eye {
        margin-bottom: 10px
    }

    .rhx .in-rph .h3 {
        color: #fff;
        font-size: 24px;
        margin-bottom: 8px
    }

    .rhx .in-rph p {
        color: #C3D0DC;
        font-size: 15.5px;
        margin-bottom: 22px
    }

    .rhx .in-sgs {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 22px
    }

    .rhx a.in-sg {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 14px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, .08);
        color: #8EA1B4;
        font-size: 13.5px;
        line-height: 1.35;
        opacity: .55;
        transition: opacity .35s, background .35s, border-color .35s, color .35s
    }

    .rhx a.in-sg .k {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .06em;
        color: inherit;
        width: 18px;
        flex: none
    }

    .rhx a.in-sg .ico {
        width: 18px;
        height: 18px;
        flex: none
    }

    .rhx a.in-sg b {
        font-weight: 700
    }

    .rhx a.in-sg.hit {
        opacity: 1;
        color: #fff;
        background: rgba(36, 124, 135, .28);
        border-color: rgba(111, 195, 204, .45)
    }

    .rhx a.in-sg.hit .k,
    .rhx a.in-sg.hit .ico {
        color: var(--tlt)
    }

    .rhx a.in-sg:hover {
        opacity: 1;
        color: #fff
    }

    @media (max-width:960px) {
        .rhx .in-rg {
            grid-template-columns: 1fr
        }

        .rhx .in-mo,
        .rhx .in-cpg {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .rhx .in-jump {
            margin-top: -40px
        }
    }

    @media (max-width:600px) {
        .rhx .in-cols,
        .rhx .in-cpg,
        .rhx .in-sgs {
            grid-template-columns: 1fr
        }

        .rhx a.in-tl {
            padding: 12px 14px
        }

        .rhx .in-xh .bi {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            top: 24px;
            transform: none
        }

        .rhx .in-xh .bi .ico {
            width: 28px;
            height: 28px
        }

        .rhx .in-xh .h3 {
            padding-right: 70px
        }
    }
'''

IND_JS = '''
        /* Industries: hero tiles link to the sector pages; role picker highlights services */
        var RB = $$('.in-rb'),
            SG = $$('.in-sg'),
            RP = $('.in-rp');
        RB.forEach(function(b) {
            b.addEventListener('click', function() {
                var ids = b.getAttribute('data-s').split(',');
                RB.forEach(function(x) {
                    x.classList.toggle('on', x === b);
                    x.setAttribute('aria-pressed', x === b ? 'true' : 'false')
                });
                SG.forEach(function(a) {
                    a.classList.toggle('hit', ids.indexOf(a.getAttribute('data-k')) > -1)
                });
                $('.in-rn', RP).textContent = b.textContent;
                $('.in-rt', RP).textContent = b.getAttribute('data-t')
            })
        });
'''

# =====================================================================================  MEDICAL TOURISM
MT_IMGS = [('medical-tourism-page-1.jpg', '1200 × 960', 'hero, large photo'),
           ('medical-tourism-page-2.jpg', '800 × 800', 'hero, small inset photo'),
           ('medical-tourism-page-3.jpg', '1200 × 900', '"Our Service" section')]

STAGES = [
    ('Explore', 'Considering international patients',
     'You are deciding whether, where and how to serve international patients.',
     ['Assess clinical strengths and capacity', 'Review quality, safety and accreditation readiness', 'Identify target markets and specialties', 'Outline the investment and governance needed']),
    ('Establish', 'Building the program',
     'You are setting up the foundations of an international patient program.',
     ['Design the international patient office and roles', 'Build patient pathways from enquiry to follow-up', 'Prepare for recognized international accreditation', 'Set policies for consent, records and communication']),
    ('Grow', 'Expanding with confidence',
     'Your program is running and you want to grow it without compromising quality.',
     ['Measure outcomes, safety and patient experience', 'Strengthen partner and referral relationships', 'Train teams in cultural and language support', 'Standardize processes across specialties']),
    ('Lead', 'Sustaining excellence',
     'You want a program that is trusted, resilient and recognized for its standards.',
     ['Embed continuous improvement and audits', 'Maintain accreditation and survey readiness', 'Use data to guide service development', 'Develop leaders and champions for the long term']),
]


def mt_body():
    media = f'''                <div class="sp-media">
                    <div class="sp-m1" data-r="zoom">{pic('two-doctors-discussing-documents-in-hospital-setti-2026-09-22-18-11-40-utc.jpg', 'Two physicians reviewing documents in front of a world map')}</div>
                    <div class="sp-m2" data-r="up" style="--d:.3s">{pic('friendly-medical-professionals-meeting-patient-in-2026-09-24-13-49-54-utc.jpg', 'Care team greeting a patient')}</div>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi">{ico('shield')}</span><span><b>Quality first</b>Programs built on safety and international standards</span></div>
                </div>'''
    s = hero('Medical Tourism', 'Medical Tourism', 'Quality and Safety at the Heart of <em>Medical Tourism</em>',
             'International patients choose providers they can trust. We help hospitals, clinics, health systems and destination developers build medical tourism programs on a foundation of clinical quality, patient safety and recognized international standards.',
             ('/services/medical-tourism/', 'Explore the Service'), ['Organization-level advisory', 'International standards', 'Continuity of care'], media)
    s += subnav([('mt-trust', 'Trust'), ('sp-for', 'Who We Support'), ('mt-path', 'Program Path'), ('mt-markets', 'Markets'), ('mt-service', 'Our Service'), ('sp-faq', 'FAQ')])
    # intro statement
    s += f'''
    <!-- INTRO -->
    <section class="sec mt-in">
        <div class="wrap">
            <div class="mt-ing">
                <div><span class="eye" data-r="up">Why It Matters</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Trust Is the Real <em>Destination</em></h2>
                </div>
                <div>
                    <p class="lead" data-r="up" style="--d:.16s">Patients who travel for care, and the partners who refer them, look for more than a facility. They look for evidence of quality, safe pathways and someone who stays with them after they return home.</p>
                    <p class="sm" data-r="up" style="--d:.2s;margin-top:14px">Radiant Healthcare is a strategic healthcare consultancy. We work with healthcare organizations, not individual patients, to build international programs that earn that trust and keep it.</p>
                </div>
            </div>
            <div class="mt-pl">
                <div class="mt-p" data-r="up"><span class="pi">{ico('award')}</span><b>Quality</b><span>Recognized standards and measurable outcomes</span></div>
                <div class="mt-p" data-r="up" style="--d:.1s"><span class="pi">{ico('shield')}</span><b>Safety</b><span>Safe pathways before, during and after travel</span></div>
                <div class="mt-p" data-r="up" style="--d:.2s"><span class="pi">{ico('chat')}</span><b>Transparency</b><span>Clear information for patients and partners</span></div>
                <div class="mt-p" data-r="up" style="--d:.3s"><span class="pi">{ico('refresh')}</span><b>Continuity</b><span>Follow-up that continues once patients return home</span></div>
            </div>
            <div class="mt-ph">
                <figure class="mt-phi" data-r="up">{pic('hospital-room-interior-with-bed-and-couch-2026-09-22-04-21-59-utc.jpg', 'Private hospital room with a bed and a couch for family')}</figure>
                <figure class="mt-phi" data-r="up" style="--d:.1s">{pic('man-with-luggage-at-airport-traveling-for-busines-2026-11-06-20-06-34-utc.jpg', 'Traveler with luggage at an airport')}</figure>
                {client('9b.png', 'Dr. Ashraf Khan speaking with healthcare professionals', 'mt-phi mt-phc')}
            </div>
        </div>
    </section>
'''
    tk = toolkit(dict(eye='What Builds Trust', h2='The Signals International Patients <em>Look For</em>',
                      lead='Select a signal to see what it means in practice and how we help organizations strengthen it.',
                      link='Discuss your program', small='These are the foundations we review in every international program.', bg=True,
                      groups=[('Before travel', [('01', 'Accreditation', 'Recognized accreditation', 'Recognized international accreditation gives patients and referrers independent evidence of quality. We help organizations prepare for and sustain accreditation readiness.'),
                                                 ('02', 'Clear information', 'Clear, honest information', 'Patients need clear information about treatment options, what is included, and what to expect. We help design transparent patient information and enquiry processes.'),
                                                 ('03', 'Medical review', 'Medical review before travel', 'Every international patient should have their records reviewed by the right clinicians before they travel. We help design safe review and acceptance processes.')]),
                              ('During care', [('04', 'Clinicians', 'Credentialed clinicians', 'Patients want to know their clinicians are qualified and privileged for the care they provide. We help strengthen credentialing and privileging.'),
                                               ('05', 'Coordination', 'Coordinated care', 'A named coordinator and a clear pathway keep care safe and stress-free. We help build international patient office roles and pathways.'),
                                               ('06', 'Language', 'Language and cultural support', 'Care is safer when patients understand and are understood. We help plan interpreter, language and cultural support.')]),
                              ('After return', [('07', 'Continuity', 'Continuity of care', 'Safe discharge, clear records and a handover to the home physician protect patients after they leave. We help design follow-up and handover processes.'),
                                                ('08', 'Feedback', 'Feedback and outcomes', 'Measuring outcomes and listening to patients shows a program is improving. We help set indicators and feedback loops.')])]))
    s += tk.replace('id="sp-standards"', 'id="mt-trust"')
    s += whofor(dict(h2='Support for Every Part of the <em>Medical Tourism Ecosystem</em>',
                     lead='We work with the organizations that make international care possible, from single specialty centers to destination-level programs.',
                     cards=[('build', 'Hospitals &amp; Specialty Centers', 'Building or improving international patient services around clinical strengths.'),
                            ('clinic', 'Clinics &amp; Ambulatory Providers', 'Offering safe, well-coordinated care for visiting patients, including aesthetic services.'),
                            ('gov', 'Health Systems &amp; Governments', 'Strengthening quality and standards across a destination or network of providers.'),
                            ('brief', 'Investors &amp; Developers', 'Planning new facilities with international patients in mind from the start.')]))
    # maturity path
    btns, panels = [], []
    for i, (n, t, p, li) in enumerate(STAGES):
        on = i == 0
        btns.append(f'<button type="button" class="mt-sb{" on" if on else ""}" role="tab" aria-selected="{"true" if on else "false"}"{"" if on else " tabindex=\"-1\""} id="mt-sb{i}" aria-controls="mt-sp{i}"><span class="dt">{i + 1}</span><b>{n}</b><small>{t}</small></button>')
        lis = ''.join(f'<li>{CK}{x}</li>' for x in li)
        panels.append(f'''                    <div class="mt-sp{" on" if on else ""}" role="tabpanel" id="mt-sp{i}" aria-labelledby="mt-sb{i}">
                        <div><span class="k">Stage {i + 1} of {len(STAGES)}</span><h3 class="h3">{n}: {t}</h3><p>{p}</p></div>
                        <div><b class="in-lt">Where we help</b><ul>{lis}</ul></div>
                    </div>''')
    s += f'''
    <!-- PROGRAM PATH (interactive stages) -->
    <section class="sec sp-gr" id="mt-path">
        <div class="wrap">
{sec_head('Program Path', 'Wherever You Are, <em>A Clear Next Step</em>', 'International programs grow in stages. Select the stage closest to yours to see where we typically help.')}
            <div class="mt-path" data-r="up" style="--d:.2s">
                <div class="mt-trk" role="tablist" aria-label="Program stages"><span class="mt-ln"><i></i></span>
                    {(chr(10) + '                    ').join(btns)}
                </div>
                <div class="mt-sps">
{chr(10).join(panels)}
                </div>
            </div>
        </div>
    </section>
'''
    s += markets('mt-markets', 'Priority Markets', 'Focused on Three <em>Priority Markets</em>',
                 'We support healthcare organizations that serve, or plan to serve, international patients in and from our priority markets.', grey=False)
    # our service (links to the service page)
    areas = ['Program Strategy &amp; Market Focus', 'International Patient Office', 'Patient Pathways &amp; Care Coordination', 'Clinical Quality &amp; Accreditation Readiness',
             'Travel, Arrival &amp; Logistics', 'Patient Experience &amp; Facilities', 'Family &amp; Companion Support', 'Continuity of Care &amp; Follow-Up']
    al = ''.join(f'<li>{CK}{a}</li>' for a in areas)
    s += f'''
    <!-- OUR SERVICE -->
    <section class="sec sp-gr" id="mt-service">
        <div class="wrap mt-sv">
            <div class="mt-svm" data-r="mask">{pic('travel-accessories-on-vintage-world-map-background-2026-09-22-21-25-10-utc.jpg', 'Travel accessories on a world map')}
                <div class="sp-ov-q" data-r="up" style="--d:.5s"><b>Service 06</b>Medical Tourism &amp; International Healthcare</div>
            </div>
            <div>
                <span class="eye" data-r="up">Our Service</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Medical Tourism &amp; <em>International Healthcare</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Our full service covers everything an organization needs to build a trusted international patient program, from strategy to follow-up.</p>
                <ul class="mt-al" data-r="up" style="--d:.2s">{al}</ul>
                <div class="hbtns" data-r="up"><a class="btn" href="/services/medical-tourism/">Explore the Full Service {AR}</a><a class="btn ol" href="#rhx-cta">Schedule a Consultation</a></div>
            </div>
        </div>
    </section>
'''
    s += related(dict(ids=['01', '02', '04', '08'], lead='International patients expect the same quality and safety they would find at home. These services strengthen the foundations of any international program.'))
    s += faq([('Do you arrange treatment or travel for patients?', 'No. Radiant Healthcare works with healthcare organizations, not individual patients. We help hospitals, clinics, health systems and developers build safe, high-quality international patient programs.'),
              ('How is this different from your Medical Tourism service?', 'This page gives an overview of how we support the medical tourism sector. The service page describes our consulting service in detail, including the patient pathway we help organizations design.'),
              ('Do you work with governments and destination programs?', 'Yes. We support health systems and government healthcare departments that want to strengthen quality and standards across a destination or network of providers.'),
              ('Which accreditation should an international program aim for?', 'It depends on your markets, services and current position. A readiness assessment is usually the best first step; we then recommend the most relevant recognized standards.'),
              ('Is support provided on-site or remotely?', 'Usually a mix: on-site assessments and workshops with remote planning, document review and progress meetings. The mix is agreed with you at the start.')])
    return s


MT_CSS = '''
    /* ---------- Medical Tourism page ---------- */
    .rhx .ph-slot {
        position: relative;
        width: 100%;
        height: 100%;
        min-height: 100%;
        display: grid;
        place-items: center;
        background: linear-gradient(140deg, #1C3B60, #142B4A 55%, #1B6169);
        color: rgba(255, 255, 255, .28);
        overflow: hidden
    }

    .rhx .ph-slot:before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(111, 195, 204, .3) 1px, transparent 1.4px);
        background-size: 22px 22px;
        -webkit-mask-image: linear-gradient(130deg, #000, transparent 70%);
        mask-image: linear-gradient(130deg, #000, transparent 70%)
    }

    .rhx .ph-slot>.ico {
        width: 30%;
        height: 30%;
        max-width: 96px;
        max-height: 96px;
        stroke-width: 1.2
    }

    .rhx .ph-slot img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    .rhx .mt-ing {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 24px 60px;
        align-items: end;
        margin-bottom: 52px
    }

    .rhx .mt-ing .h2 {
        margin: 0
    }

    .rhx .mt-pl {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        border: 1px solid var(--ln);
        border-radius: 28px;
        overflow: hidden;
        background: #fff
    }

    .rhx .mt-p {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding: 30px 26px;
        font-size: 14.5px;
        line-height: 1.55;
        transition: background .35s
    }

    .rhx .mt-p+.mt-p {
        border-left: 1px solid var(--ln)
    }

    .rhx .mt-p b {
        font-size: 19px;
        color: var(--nv)
    }

    .rhx .mt-p .pi {
        display: grid;
        place-items: center;
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: #EAF3F4;
        color: var(--tl);
        margin-bottom: 12px;
        transition: background .35s, color .35s, transform .35s
    }

    .rhx .mt-p:hover {
        background: var(--gr)
    }

    .rhx .mt-p:hover .pi {
        background: var(--nv);
        color: #fff;
        transform: rotate(-6deg)
    }

    .rhx .mt-ph {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 18px;
        margin-top: 18px
    }

    .rhx .mt-phi {
        margin: 0;
        border-radius: 24px;
        overflow: hidden;
        aspect-ratio: 4/3
    }

    .rhx .mt-phi img {
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    .rhx .mt-svm>img {
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    .rhx .mt-path {
        background: #fff;
        border-radius: 30px;
        padding: clamp(22px, 3vw, 40px);
        box-shadow: 0 30px 60px -40px rgba(11, 29, 51, .35)
    }

    .rhx .mt-trk {
        position: relative;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 30px
    }

    .rhx .mt-ln {
        position: absolute;
        left: 12.5%;
        right: 12.5%;
        top: 25px;
        height: 3px;
        border-radius: 3px;
        background: var(--ln)
    }

    .rhx .mt-ln i {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: calc(var(--p, 0) * 100%);
        background: var(--tl);
        border-radius: 3px;
        transition: width .6s cubic-bezier(.2, .7, .2, 1)
    }

    .rhx button.mt-sb {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 4px;
        padding: 0 6px 6px;
        color: var(--nv)
    }

    .rhx button.mt-sb .dt {
        display: grid;
        place-items: center;
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid var(--ln);
        font-weight: 800;
        font-size: 17px;
        color: #8A99A8;
        margin-bottom: 10px;
        transition: background .35s, border-color .35s, color .35s, transform .35s, box-shadow .35s
    }

    .rhx button.mt-sb b {
        font-size: 17px
    }

    .rhx button.mt-sb small {
        font-size: 13px;
        color: #6B7889;
        line-height: 1.35
    }

    .rhx button.mt-sb.done .dt {
        border-color: var(--tl);
        color: var(--tl)
    }

    .rhx button.mt-sb.on .dt {
        background: var(--tl);
        border-color: var(--tl);
        color: #fff;
        transform: scale(1.08);
        box-shadow: 0 0 0 8px rgba(36, 124, 135, .14)
    }

    .rhx button.mt-sb:hover .dt {
        border-color: var(--tl)
    }

    .rhx .mt-sps {
        display: grid
    }

    .rhx .mt-sp {
        grid-area: 1/1;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr);
        gap: 24px 48px;
        padding-top: 28px;
        border-top: 1px solid var(--ln);
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: opacity .4s, transform .5s cubic-bezier(.2, .7, .2, 1), visibility 0s .4s
    }

    .rhx .mt-sp.on {
        opacity: 1;
        visibility: visible;
        transform: none;
        transition: opacity .4s, transform .5s cubic-bezier(.2, .7, .2, 1)
    }

    .rhx .mt-sp .k {
        display: block;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--tl);
        margin-bottom: 10px
    }

    .rhx .mt-sp .h3 {
        font-size: 24px;
        margin-bottom: 10px
    }

    .rhx .mt-sp ul,
    .rhx .mt-al {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: 12px
    }

    .rhx .mt-sp li,
    .rhx .mt-al li {
        display: flex;
        gap: 10px;
        font-size: 15px;
        line-height: 1.5
    }

    .rhx .mt-sp li .ico,
    .rhx .mt-al li .ico {
        flex: none;
        width: 20px;
        height: 20px;
        padding: 3px;
        border-radius: 50%;
        background: #EAF3F4;
        color: var(--tl);
        stroke-width: 2.6;
        margin-top: 1px
    }

    .rhx .mt-sv {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
        gap: clamp(36px, 5vw, 80px);
        align-items: center
    }

    .rhx .mt-svm {
        position: relative;
        border-radius: 30px;
        overflow: hidden;
        aspect-ratio: 4/3.4
    }

    .rhx .mt-al {
        grid-template-columns: 1fr 1fr;
        gap: 12px 24px;
        margin: 26px 0 32px
    }

    .rhx .mt-al li {
        font-weight: 600;
        color: var(--nv)
    }

    @media (max-width:960px) {
        .rhx .sp-std-g {
            grid-template-columns: minmax(0, 1fr)
        }

        .rhx .mt-ing,
        .rhx .mt-sv,
        .rhx .mt-sp {
            grid-template-columns: 1fr
        }

        .rhx .mt-pl {
            grid-template-columns: 1fr 1fr
        }

        .rhx .mt-ph {
            grid-template-columns: 1fr 1fr
        }

        .rhx .mt-ph .mt-phi:first-child {
            grid-column: 1/-1;
            aspect-ratio: 16/9
        }

        .rhx .mt-p:nth-child(3) {
            border-left: 0
        }

        .rhx .mt-p:nth-child(n+3) {
            border-top: 1px solid var(--ln)
        }
    }

    @media (max-width:600px) {
        .rhx .mt-pl,
        .rhx .mt-al {
            grid-template-columns: 1fr
        }

        .rhx .mt-p+.mt-p {
            border-left: 0;
            border-top: 1px solid var(--ln)
        }

        .rhx .mt-trk {
            gap: 4px
        }

        .rhx button.mt-sb small {
            display: none
        }

        .rhx button.mt-sb .dt {
            width: 44px;
            height: 44px
        }

        .rhx .mt-ln {
            top: 21px
        }

        .rhx button.mt-sb b {
            font-size: 14px
        }
    }
'''

MT_JS = '''
        /* Medical Tourism: program stages */
        var SB = $$('.mt-sb'),
            SP = $$('.mt-sp'),
            LN = $('.mt-ln');

        function stage(i) {
            SB.forEach(function(b, j) {
                b.classList.toggle('on', j === i);
                b.classList.toggle('done', j < i);
                b.setAttribute('aria-selected', j === i ? 'true' : 'false');
                b.tabIndex = j === i ? 0 : -1;
                SP[j].classList.toggle('on', j === i)
            });
            if (LN) LN.style.setProperty('--p', (i / (SB.length - 1)).toFixed(3))
        }
        SB.forEach(function(b, i) {
            b.addEventListener('click', function() {
                stage(i)
            });
            b.addEventListener('keydown', function(e) {
                var n = null;
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') n = (i + 1) % SB.length;
                if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') n = (i - 1 + SB.length) % SB.length;
                if (n !== null) {
                    e.preventDefault();
                    stage(n);
                    SB[n].focus()
                }
            })
        });
'''

# =====================================================================================  CONTACT
TYPES = ['Schedule a consultation', 'Question about a service', 'Webinars, seminars or training', 'Speaking or media request', 'Other']
OPTS = [H.unescape(SVC[k][2]).replace('&', '&amp;') for k in SVC]


def contact_body():
    cards = f'''                <div class="ct-cards">
                    <div class="ct-c" data-r="right"><span class="pi">{ico('mail')}</span><span><small>Email us</small><a class="ct-em" href="mailto:{{{{RHX_EMAIL}}}}">{{{{RHX_EMAIL}}}}</a></span><button type="button" class="ct-cp" data-copy="{{{{RHX_EMAIL}}}}" aria-label="Copy email address">{ico('copy')}<em>Copy</em></button></div>
                    <div class="ct-c" data-r="right" style="--d:.1s"><span class="pi">{ico('phone')}</span><span><small>Call or WhatsApp</small><a class="ct-em" href="tel:{{{{RHX_TEL}}}}">{{{{RHX_PHONE}}}}</a></span><a class="ct-wa" href="https://wa.me/{{{{RHX_WA}}}}" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp (opens in a new tab)">{BR_WA}<em>WhatsApp</em></a></div>
                    <div class="ct-c" data-r="right" style="--d:.2s"><span class="pi">{ico('pin')}</span><span><small>Based in</small><b>Florida, United States</b></span><a class="ct-li" href="{{{{RHX_LI}}}}" target="_blank" rel="noopener noreferrer" aria-label="Radiant Healthcare on LinkedIn (opens in a new tab)">{BR_LI}</a></div>
                    <div class="ct-c" data-r="right" style="--d:.3s"><span class="pi">{ico('globe')}</span><span><small>Priority markets</small><b>United States · GCC Countries · Southeast Asia</b></span></div>
                </div>'''
    s = hero('Contact Us', 'Contact Us', 'Let’s Talk About Your <em>Healthcare Goals</em>',
             'Tell us where your organization is today and what you want to achieve. Our team will follow up to arrange a time to talk.',
             ('mailto:{{RHX_EMAIL}}', 'Email Our Team'), ['Hospitals, clinics and laboratories', 'Investors and governments', 'US and international'], cards)
    s = s.replace('<a class="btn" href="#rhx-cta">Schedule a Consultation', '<a class="btn" href="#rhx-form">Send a Message', 1)
    s += subnav([('rhx-cta', 'Send a Message'), ('ct-services', 'Our Services'), ('sp-faq', 'FAQ')])
    tps = ''.join(f'<option>{t}</option>' for t in TYPES)
    opts = ''.join(f'<option>{o}</option>' for o in OPTS) + '<option>Not sure yet</option>'
    steps = [('Send your message', 'Use the form or email us directly. A few lines about your organization and goals is enough.'),
             ('We review it', 'The right member of our team reads your message and prepares for the conversation.'),
             ('We follow up', 'We reply by email to arrange a time to talk about your priorities and next steps.')]
    st = ''.join(f'\n                    <li data-r="up"{d(i)}><span class="n">{i + 1:02d}</span><span><b>{a}</b>{b}</span></li>' for i, (a, b) in enumerate(steps))
    s += f'''
    <!-- CONTACT FORM -->
    <section class="sec" id="rhx-cta">
        <div class="wrap ct-g">
            <div class="ct-side">
                <span class="eye" data-r="up">Send a Message</span>
                <h2 class="h2" data-r="up" style="--d:.08s">How Can We <em>Help?</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Whether you are preparing for accreditation, improving quality and safety, opening a new facility or planning training for your teams, we are happy to talk it through.</p>
                {client('1a.png', 'Working session with clinicians around a meeting table', 'ct-ph')}
                <b class="in-lt" data-r="up" style="margin-top:34px">What happens next</b>
                <ol class="ct-steps">{st}
                </ol>
                <div class="ct-dir" data-r="up"><span class="pi">{ico('mail')}</span><span>Prefer email or phone? Write to <a href="mailto:{{{{RHX_EMAIL}}}}">{{{{RHX_EMAIL}}}}</a> or call <a href="tel:{{{{RHX_TEL}}}}">{{{{RHX_PHONE}}}}</a>, also on <a href="https://wa.me/{{{{RHX_WA}}}}" target="_blank" rel="noopener noreferrer">WhatsApp</a>.</span></div>
            </div>
            <form class="cf ct-f" id="rhx-form" action="{{{{RHX_POST}}}}" method="post" data-rhx-own{{{{RHX_FORM}}}} data-r="right" style="--d:.15s">
                <h3 class="h3">Send us a message</h3>
                <p class="sub">Fields marked <i>*</i> are required.</p>
                {{{{RHX_STATUS}}}}
                <input type="hidden" name="action" value="radiant_contact_form"><input type="hidden" name="_rhx_nonce" value="{{{{RHX_NONCE}}}}">
                <div class="ct-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="cf-g">
                    <label class="ff"><input type="text" name="name" placeholder=" " autocomplete="name" maxlength="120" required><span class="fl">Full name <i>*</i></span></label>
                    <label class="ff"><input type="text" name="organization" placeholder=" " autocomplete="organization" maxlength="200" required><span class="fl">Organization <i>*</i></span></label>
                    <label class="ff"><input type="text" name="title" placeholder=" " autocomplete="organization-title" maxlength="200"><span class="fl">Job title</span></label>
                    <label class="ff"><input type="email" name="email" placeholder=" " autocomplete="email" maxlength="160" required><span class="fl">Work email <i>*</i></span></label>
                    <label class="ff"><input type="tel" name="phone" placeholder=" " autocomplete="tel" maxlength="60"><span class="fl">Phone</span></label>
                    <label class="ff"><input type="text" name="country" placeholder=" " autocomplete="country-name" maxlength="80"><span class="fl">Country</span></label>
                    <label class="ff sel"><select name="type">{tps}</select><span class="fl">I would like to</span></label>
                    <label class="ff sel"><select name="interest"><option value="" selected>Select a service area</option>{opts}</select><span class="fl">Area of interest</span></label>
                    <label class="ff w"><textarea name="message" rows="5" placeholder=" " maxlength="5000" required></textarea><span class="fl">How can we help? <i>*</i></span></label>
                    <label class="ct-ok w"><input type="checkbox" name="consent" value="yes" required><span class="bx">{CK}</span><span>I agree that Radiant Healthcare Consultancy Group may use these details to respond to my enquiry. <i>*</i></span></label>
                </div>
                <button type="submit" class="cf-btn">Send Message <svg class="ico"><use href="#rx-arrow"/></svg></button>
                <p class="cf-note">Your details are used only to respond to your enquiry.</p>
            </form>
        </div>
    </section>
'''
    sv = ''.join(f'\n                <a class="ab-sv" href="{u}" data-r="up"><span class="pi">{ico(ic)}</span><span class="k">{k}</span><b>{t}</b>{AR}</a>' for k, (u, ic, t) in SVC.items())
    s += f'''
    <!-- SERVICES -->
    <section class="sec sp-gr" id="ct-services">
        <div class="wrap">
{sec_head('Our Services', 'Ten Service Areas, <em>One Partner</em>', 'Not sure which service fits? Browse the service areas below, or simply describe your goals in the form and we will guide you.')}
            <div class="ab-svs">{sv}
            </div>
        </div>
    </section>
'''
    s += faq([('Can I contact you as a patient?', 'Radiant Healthcare works with healthcare organizations, not individual patients, and does not provide medical advice or arrange treatment. For medical questions, please contact your doctor or healthcare provider.'),
              ('What should I include in my message?', 'A few lines about your organization, what you want to achieve and any timelines is enough. Please do not include patient-identifiable or other sensitive information.'),
              ('Do you work outside the United States?', 'We are a USA-based consultancy serving clients in the United States, the GCC and Southeast Asia. We are expanding to other parts of the world in the near future.'),
              ('Can you deliver training or speak at our event?', 'Yes. Choose “Webinars, seminars or training” or “Speaking or media request” in the form and tell us about your audience and dates.')]).replace('href="#rhx-cta"', 'href="#rhx-form"')
    return s


CT_CSS = '''
    /* ---------- Contact Us page ---------- */
    .rhx .ct-cards {
        display: grid;
        gap: 12px;
        align-self: center
    }

    .rhx .ct-c {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 18px 20px;
        border-radius: 20px;
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .12);
        color: #fff;
        font-size: 16px;
        line-height: 1.35;
        transition: background .3s, border-color .3s, transform .35s cubic-bezier(.2, .7, .2, 1)
    }

    .rhx .ct-c>span:nth-child(2) {
        flex: 1;
        min-width: 0
    }

    .rhx .ct-c small {
        display: block;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--tlt);
        margin-bottom: 4px
    }

    .rhx .ct-c b {
        font-weight: 700
    }

    .rhx .ct-c .pi {
        flex: none;
        display: grid;
        place-items: center;
        width: 50px;
        height: 50px;
        border-radius: 16px;
        background: rgba(111, 195, 204, .14);
        color: var(--tlt)
    }

    .rhx .ct-c:hover {
        background: rgba(255, 255, 255, .08);
        border-color: rgba(111, 195, 204, .4)
    }

    .rhx a.ct-em {
        font-size: clamp(17px, 1.6vw, 20px);
        font-weight: 800;
        color: #fff;
        overflow-wrap: anywhere
    }

    .rhx a.ct-em:hover {
        color: var(--tlt)
    }

    .rhx button.ct-cp {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 14px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, .22);
        font-size: 13px;
        font-weight: 700;
        color: #DCE5EE;
        transition: background .3s, color .3s, border-color .3s
    }

    .rhx button.ct-cp em {
        font-style: normal
    }

    .rhx button.ct-cp .ico {
        width: 16px;
        height: 16px
    }

    .rhx button.ct-cp:hover,
    .rhx button.ct-cp.ok {
        background: var(--tl);
        border-color: var(--tl);
        color: #fff
    }

    .rhx .ct-c svg.brand {
        width: 18px;
        height: 18px;
        fill: currentColor;
        flex: none
    }

    .rhx a.ct-wa,
    .rhx a.ct-li {
        flex: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 40px;
        padding: 0 14px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, .22);
        color: #fff;
        font-size: 13.5px;
        font-weight: 700;
        transition: background .3s, border-color .3s, color .3s
    }

    .rhx a.ct-wa em {
        font-style: normal
    }

    .rhx a.ct-wa:hover {
        background: #25D366;
        border-color: #25D366;
        color: #0B1D33
    }

    .rhx a.ct-li {
        width: 40px;
        padding: 0;
        justify-content: center;
        border-radius: 12px
    }

    .rhx a.ct-li:hover {
        background: #0A66C2;
        border-color: #0A66C2;
        color: #fff
    }

    .rhx a.ct-go {
        color: #fff
    }

    .rhx a.ct-go>.ico {
        width: 20px;
        height: 20px;
        color: var(--tlt);
        transition: transform .3s
    }

    .rhx a.ct-go:hover {
        color: #fff;
        transform: translateY(-2px)
    }

    .rhx a.ct-go:hover>.ico {
        transform: translateX(4px)
    }

    .rhx .ct-g {
        display: grid;
        grid-template-columns: minmax(0, .9fr) minmax(0, 1.2fr);
        gap: clamp(36px, 5vw, 80px);
        align-items: start
    }

    .rhx .ct-side {
        position: sticky;
        top: calc(var(--hh, 70px) + 30px)
    }

    .rhx .ct-ph {
        margin: 28px 0 0;
        border-radius: 24px;
        aspect-ratio: 4/3
    }

    .rhx .ct-steps {
        list-style: none;
        margin: 0 0 30px;
        padding: 0;
        display: grid;
        gap: 4px
    }

    .rhx .ct-steps li {
        position: relative;
        display: flex;
        gap: 16px;
        padding: 0 0 18px;
        font-size: 15px;
        line-height: 1.55
    }

    .rhx .ct-steps li:not(:last-child):before {
        content: "";
        position: absolute;
        left: 21px;
        top: 46px;
        bottom: 2px;
        width: 2px;
        background: var(--ln)
    }

    .rhx .ct-steps .n {
        flex: none;
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #EAF3F4;
        color: var(--tl);
        font-weight: 800;
        font-size: 14px
    }

    .rhx .ct-steps b {
        display: block;
        color: var(--nv);
        font-size: 16px
    }

    .rhx .ct-dir {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        border-radius: 20px;
        background: var(--gr);
        font-size: 15px;
        line-height: 1.5
    }

    .rhx .ct-dir .pi {
        flex: none;
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #fff;
        color: var(--tl)
    }

    .rhx .ct-dir a {
        color: var(--tl);
        font-weight: 800;
        white-space: nowrap
    }

    .rhx .ct-dir a:hover {
        color: var(--nv)
    }

    .rhx .cf.ct-f {
        border: 1px solid var(--ln);
        box-shadow: 0 40px 80px -50px rgba(11, 29, 51, .45)
    }

    .rhx .ct-f .sub i {
        font-style: normal;
        color: var(--tl)
    }

    .rhx .ct-hp {
        position: absolute !important;
        left: -9999px;
        width: 1px;
        height: 1px;
        overflow: hidden
    }

    .rhx .ct-ok {
        grid-column: 1/-1;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 14px;
        line-height: 1.5;
        color: #5B6878;
        cursor: pointer
    }

    .rhx .ct-ok i {
        font-style: normal;
        color: var(--tl)
    }

    .rhx .ct-ok input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px
    }

    .rhx .ct-ok .bx {
        flex: none;
        display: grid;
        place-items: center;
        width: 24px;
        height: 24px;
        border-radius: 8px;
        border: 1.5px solid #C9D5DD;
        color: transparent;
        margin-top: 1px;
        transition: background .25s, border-color .25s, color .25s
    }

    .rhx .ct-ok .bx .ico {
        width: 15px;
        height: 15px;
        stroke-width: 3
    }

    .rhx .ct-ok input:checked+.bx {
        background: var(--tl);
        border-color: var(--tl);
        color: #fff
    }

    .rhx .ct-ok input:focus-visible+.bx {
        box-shadow: 0 0 0 4px rgba(36, 124, 135, .2)
    }

    .rhx .ct-f .cf-st {
        margin: 0 0 18px
    }

    .rhx .ct-f .cf-btn+.cf-st {
        margin: 14px 0 0
    }

    @media (max-width:960px) {
        .rhx .ct-g {
            grid-template-columns: 1fr
        }

        .rhx .ct-side {
            position: static
        }
    }

    @media (max-width:600px) {
        .rhx a.ct-em {
            font-size: 16px
        }

        .rhx button.ct-cp {
            padding: 9px
        }

        .rhx button.ct-cp em,
        .rhx a.ct-wa em {
            display: none
        }

        .rhx a.ct-wa {
            width: 40px;
            padding: 0;
            justify-content: center
        }

        .rhx .ct-c {
            padding: 14px 16px;
            gap: 12px
        }

        .rhx .ct-c .pi {
            width: 42px;
            height: 42px
        }
    }
'''

CT_JS = '''
        /* Contact: copy email, preselect ?service=, send the form */
        $$('.ct-cp').forEach(function(b) {
            b.addEventListener('click', function() {
                var t = b.getAttribute('data-copy'),
                    em = b.querySelector('em');

                function done() {
                    b.classList.add('ok');
                    if (em) em.textContent = 'Copied';
                    setTimeout(function() {
                        b.classList.remove('ok');
                        if (em) em.textContent = 'Copy'
                    }, 2000)
                }
                if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(t).then(done, function() {});
                else {
                    var x = document.createElement('textarea');
                    x.value = t;
                    document.body.appendChild(x);
                    x.select();
                    try { document.execCommand('copy'); done() } catch (e) {}
                    x.remove()
                }
            })
        });
        var CF = $('#rhx-form');
        try {
            var q = new URLSearchParams(location.search).get('service');
            if (q && CF) {
                q = q.toLowerCase().replace(/[-_]+/g, ' ');
                Array.prototype.some.call(CF.interest.options, function(o) {
                    if (o.value && o.text.toLowerCase().indexOf(q) > -1) {
                        CF.interest.value = o.value;
                        return true
                    }
                })
            }
        } catch (e) {}
        if (CF) CF.addEventListener('submit', function(e) {
            e.preventDefault();
            rhxSend(CF, CF)
        });
'''
