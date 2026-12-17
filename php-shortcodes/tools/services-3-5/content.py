# -*- coding: utf-8 -*-
"""Page content for service pages 03, 04, 05. Images are {{IMG:key}} tokens filled from imgmap.json."""

CK = '<svg class="ico"><use href="#rx-check"/></svg>'
AR = '<svg class="ico"><use href="#rx-arrow"/></svg>'


def ico(n):
    return f'<svg class="ico"><use href="#rx-{n}"/></svg>'


def img(key, alt, extra=''):
    return f'<img src="{{{{IMG:{key}}}}}" alt="{alt}"{extra}>'


def hero(p):
    ticks = ''.join(f'<span>{CK}{t}</span>' for t in p['ticks'])
    return f'''    <!-- PAGE HERO -->
    <section class="sp-hero" id="sp-top">
        <div class="wrap">
            <nav class="sp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><svg class="ico"><use href="#rx-right"/></svg><a href="/#rhx-services">Services</a><svg class="ico"><use href="#rx-right"/></svg><span aria-current="page">{p['crumb']}</span></nav>
            <div class="sp-hero-g">
                <div>
                    <span class="tag" data-r="up"><i></i>{p['tag']}</span>
                    <h1 class="ht" data-r="up" style="--d:.08s">{p['h1']}</h1>
                    <p class="hp" data-r="up" style="--d:.16s">{p['hp']}</p>
                    <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-cta">Schedule a Consultation {AR}</a><a class="btn gh" href="#sp-scope">What We Cover</a></div>
                    <div class="ticks" data-r="up" style="--d:.32s">{ticks}</div>
                </div>
                <div class="sp-media">
                    <div class="sp-m1" data-r="zoom">{img('hero1', p['alt1'])}</div>
                    <div class="sp-m2" data-r="up" style="--d:.3s">{img('hero2', p['alt2'])}</div>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi">{ico(p['fc'][0])}</span><span><b>{p['fc'][1]}</b>{p['fc'][2]}</span></div>
                </div>
            </div>
        </div>
    </section>
'''


def subnav(items):
    a = ''.join(f'<a href="#{h}"{" class=\"on\"" if i == 0 else ""}>{t}</a>' for i, (h, t) in enumerate(items))
    return f'''
    <!-- IN-PAGE NAV -->
    <div class="sp-sub" id="sp-sub">
        <div class="wrap">
            <nav class="sp-sub-l" aria-label="On this page">
                {a}
            </nav>
        </div>
    </div>
'''


def overview(p):
    pts = ''.join(
        f'\n                    <div class="sp-pt" data-r="right"{f" style=\"--d:.{i}s\"" if i else ""}><span class="pi">{ico(a)}</span><span><b>{b}</b><span class="t">{c}</span></span></div>'
        for i, (a, b, c) in enumerate(p['pts']))
    return f'''
    <!-- OVERVIEW -->
    <section class="sec" id="sp-overview">
        <div class="wrap sp-ov">
            <div class="sp-ov-im" data-r="mask"><img data-px="0.06" src="{{{{IMG:ov}}}}" alt="{p['alt']}">
                <div class="sp-ov-q" data-r="up" style="--d:.5s"><b>{p['q'][0]}</b>{p['q'][1]}</div>
            </div>
            <div>
                <span class="eye" data-r="up">Service Overview</span>
                <h2 class="h2" data-r="up" style="--d:.08s">{p['h2']}</h2>
                <p class="lead" data-r="up" style="--d:.16s">{p['lead']}</p>
                <p class="sm" data-r="up" style="--d:.2s">{p['sm']}</p>
                <div class="sp-pts">{pts}
                </div>
                <a class="btn" href="#rhx-cta" data-r="up">Schedule a Consultation {AR}</a>
            </div>
        </div>
    </section>
'''


def explorer(p):
    tabs, panels = [], []
    for i, t in enumerate(p['tabs']):
        on = i == 0
        tabs.append(f'<button type="button" class="sp-xt{" on" if on else ""}" role="tab" aria-selected="{"true" if on else "false"}"{"" if on else " tabindex=\"-1\""} id="sp-xt{i}" aria-controls="sp-xp{i}"><span class="nm">{i + 1:02d}</span>{t["tab"]}{AR}</button>')
        lis = ''.join(f'<li>{CK}{x}</li>' for x in t['li'])
        panels.append(f'''                    <div class="sp-xp{" on" if on else ""}" role="tabpanel" id="sp-xp{i}" aria-labelledby="sp-xt{i}">
                        <div class="sp-xim"><img src="{{{{IMG:x{i}}}}}" alt="{t['alt']}" loading="lazy"><span class="k">{i + 1:02d} · {t['k']}</span></div>
                        <div class="sp-xb"><h3 class="h3">{t.get('h3', t['tab'])}</h3>
                            <p>{t['p']}</p>
                            <ul>{lis}</ul>
                        </div>
                    </div>''')
    tabs = '\n                    '.join(tabs)
    panels = '\n'.join(panels)
    return f'''
    <!-- WHAT WE COVER (explorer) -->
    <section class="sec sp-gr" id="sp-scope">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">What We Cover</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">{p['h2']}</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">{p['lead']}</p>
            </div>
            <div class="sp-x">
                <div class="sp-xl" role="tablist" aria-label="{p['aria']}" data-r="left">
                    {tabs}
                </div>
                <div class="sp-xps" data-r="up" style="--d:.15s">
{panels}
                </div>
            </div>
        </div>
    </section>
'''


def toolkit(p):
    groups = []
    first = True
    for gname, chips in p['groups']:
        cs = []
        for code, label, name, text in chips:
            cs.append(f'<button type="button" class="sp-sc{" on" if first else ""}" data-n="{name}" data-t="{text}"><b>{code}</b>{label}</button>')
            if first:
                c0 = (code, name, text)
            first = False
        groups.append(f'''                    <div class="sp-grp"><h3>{gname}</h3>
                        <div class="sp-chips">
                            {(chr(10) + '                            ').join(cs)}
                        </div>
                    </div>''')
    bg = f'\n        <img class="sp-bgim" src="{{{{IMG:bg}}}}" alt="" aria-hidden="true" loading="lazy">' if p.get('bg', True) else ''
    return f'''
    <!-- {p['eye'].upper()} (interactive chips) -->
    <section class="sec sp-std on-dk{" sp-std-ph" if bg else ""}" id="sp-standards">{bg}
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye lt" data-r="up">{p['eye']}</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">{p['h2']}</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">{p['lead']}</p>
            </div>
            <div class="sp-std-g">
                <div data-r="up" style="--d:.2s">
{chr(10).join(groups)}
                </div>
                <div class="sp-sd" data-r="right" style="--d:.28s" aria-live="polite">
                    <div class="sp-sdi">
                        <div class="code">{c0[0]}</div>
                        <h3 class="h3">{c0[1]}</h3>
                        <p>{c0[2]}</p>
                    </div>
                    <a class="lnk" href="#rhx-cta" style="color:var(--tlt)">{p['link']} {AR}</a>
                    <small>{p['small']}</small>
                </div>
            </div>
        </div>
    </section>
'''


def journey(p):
    st = ''.join(f'\n                <div class="ap-s"><div class="ap-dot">{i + 1:02d}</div><h3 class="h3">{a}</h3><p>{b}</p></div>' for i, (a, b) in enumerate(p['steps']))
    return f'''
    <!-- {p['eye'].upper()} (scroll-filled timeline) -->
    <section class="sec" id="sp-journey">
        <div class="wrap">
            <div class="ap-hd"><span class="eye" data-r="up">{p['eye']}</span>
                <h2 class="h2" data-r="up" style="--d:.08s">{p['h2']}</h2>
                <p class="lead" data-r="up" style="--d:.16s;margin:0 auto">{p['lead']}</p>
            </div>
            <div class="ap" id="rhx-ap">
                <div class="ap-line"><div class="ap-fill"></div></div>{st}
            </div>
        </div>
    </section>
'''


def selfcheck(p):
    import json, html
    items = ''.join(f'\n                    <label class="sp-ci"><input type="checkbox"><span class="bx">{CK}</span><span><b>{a}</b>{b}</span></label>' for a, b in p['items'])
    m = html.escape(json.dumps(p['msgs'], ensure_ascii=False), quote=False).replace("'", '&#39;')
    return f'''
    <!-- SELF-CHECK -->
    <section class="sec sp-gr" id="sp-check">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">{p['eye']}</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">{p['h2']}</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Tick the statements that describe your organization. This is a quick conversation starter, not a formal assessment.</p>
            </div>
            <div class="sp-ck">
                <div class="sp-ckl" data-r="up" style="--d:.2s">{items}
                </div>
                <div class="sp-res" data-r="right" style="--d:.28s" id="sp-res" data-m='{m}'>
                    <div class="sp-ring"><svg viewBox="0 0 150 150" aria-hidden="true"><circle class="bg" cx="75" cy="75" r="64"/><circle class="fg" cx="75" cy="75" r="64"/></svg><span class="v"><span><b class="sp-n">0</b>/{len(p['items'])}</span><small>areas in place</small></span></div>
                    <h3 class="h3 sp-rt">{p['msgs'][0][0]}</h3>
                    <p class="sp-rp">{p['msgs'][0][1]}</p>
                    <a class="btn" href="#rhx-cta">{p['btn']} {AR}</a>
                    <small>Your answers stay in your browser and are not sent anywhere.</small>
                </div>
            </div>
        </div>
    </section>
'''


def whofor(p):
    cards = ''.join(f'\n                <div class="sp-fcd" data-r="up"{f" style=\"--d:.{i}s\"" if i else ""}><span class="pi">{ico(a)}</span><h3 class="h3">{b}</h3><p>{c}</p></div>' for i, (a, b, c) in enumerate(p['cards']))
    return f'''
    <!-- WHO IT'S FOR -->
    <section class="sec" id="sp-for">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Who It's For</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">{p['h2']}</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">{p['lead']}</p>
            </div>
            <div class="sp-for">{cards}
            </div>
        </div>
    </section>
'''


REL = {
    '01': ('/services/jci-accreditation-readiness/', 'shield', 'JCI Accreditation &amp; Readiness', 'Gap assessment, mock surveys and survey-day support for JCI accreditation.'),
    '02': ('/services/clinical-quality-improvement/', 'chart', 'Clinical Quality Improvement', 'Data-driven quality programs, dashboards and measurable improvement.'),
    '03': ('/services/epidemiology-infection-prevention/', 'micro', 'Epidemiology &amp; Infection Prevention', 'Surveillance systems and programs to reduce healthcare-associated infections.'),
    '04': ('/services/patient-safety-clinical-governance/', 'heart', 'Patient Safety &amp; Clinical Governance', 'Reliable safety systems, accountability and clinical risk management.'),
    '05': ('/services/hospital-commissioning-operations/', 'build', 'Hospital Commissioning &amp; Operations', 'A 14-phase road map from governance to a safe operational launch.'),
    '07': ('/services/healthcare-capacity-building/', 'users', 'Healthcare Capacity Building', 'Training and development that builds lasting skills in your teams.'),
}


def related(p):
    cards = ''
    for i, k in enumerate(p['ids']):
        u, ic, t, d = REL[k]
        cards += f'\n                <a class="sp-rc" href="{u}" data-r="up"{f" style=\"--d:.{i}s\"" if i else ""}><span class="bd">{ico(ic)}</span><b class="k">Service {k}</b><h3 class="h3">{t}</h3><p>{d}</p><span class="lnk">Learn more {AR}</span></a>'
    return f'''
    <!-- RELATED SERVICES -->
    <section class="sec sp-gr" id="sp-programs">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Related Services</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Services That Work <em>Well Together</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">{p['lead']}</p>
            </div>
            <div class="sp-rel">{cards}
            </div>
        </div>
    </section>
'''


def faq(items):
    d = ''.join(f'\n                <details{" open" if i == 0 else ""}><summary>{q}<span class="pm" aria-hidden="true"></span></summary><div class="ans">{a}</div></details>' for i, (q, a) in enumerate(items))
    return f'''
    <!-- FAQ -->
    <section class="sec" id="sp-faq">
        <div class="wrap sp-faq-g">
            <div>
                <span class="eye" data-r="up">FAQ</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Common <em>Questions</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Have a question that isn't covered here? We're happy to talk it through.</p>
                <a class="btn ol" href="#rhx-cta" data-r="up" style="--d:.24s;margin-top:24px">Ask Our Team {AR}</a>
            </div>
            <div class="sp-faq" data-r="up" style="--d:.15s">{d}
            </div>
        </div>
    </section>
'''


# ---------------------------------------------------------------- 14-phase road map (Hospital Commissioning)
ROADMAP = [
    ('Governance &amp; Project Initiation', 'users',
     ['Establish a commissioning committee', 'Define scope, services, bed capacity and patient population', 'Identify regulatory and accreditation requirements', 'Assign executive and clinical accountability'],
     'Commissioning charter, governance structure and master schedule', 'doc'),
    ('Regulatory &amp; Licensing Readiness', 'shield',
     ['Verify facility licensing and professional licenses', 'Fire and life-safety approvals', 'Pharmacy requirements and laboratory permissions', 'Radiation permits where applicable, waste-management requirements and local authority approvals'],
     'Regulatory readiness matrix', 'layers'),
    ('Facility &amp; Infrastructure Verification', 'build',
     ['Inspect structural completion, HVAC and electrical systems', 'Emergency power, water and medical gases', 'Elevators, fire systems, nurse-call systems and access control', 'Drainage, lighting and environmental conditions'],
     'Engineering commissioning report and deficiency list', 'doc'),
    ('Infection Prevention &amp; Environmental Safety', 'micro',
     ['Assess ventilation and pressure relationships', 'Water safety and Legionella risk', 'Hand-hygiene infrastructure and isolation capability', 'Environmental cleaning, laundry, waste, pest control, construction dust, and sterilization and disinfection pathways'],
     'IPC and environmental readiness report', 'shield'),
    ('Equipment &amp; Technology Commissioning', 'screen',
     ['Inventory, install, test and calibrate medical equipment', 'Validate preventive maintenance', 'Test IT, EHR, medication systems, alarms and communications', 'Cybersecurity and backup systems'],
     'Equipment readiness and acceptance records', 'check'),
    ('Clinical Service Readiness', 'heart',
     ['Define the scope of each service and establish patient pathways', 'Clinical protocols and medication management', 'Diagnostic services, nursing care, rehabilitation, nutrition, pharmacy and laboratory', 'Emergency transfer processes'],
     'Departmental clinical-readiness sign-off', 'users'),
    ('Policies, SOPs &amp; Documentation', 'doc',
     ['Develop or review governance policies and clinical SOPs', 'IPC, medication safety and incident reporting', 'Emergency management, consent, documentation and patient rights', 'Restraint, falls, pressure injury and end-of-life policies'],
     'Approved policy and SOP library', 'layers'),
    ('Workforce Readiness', 'brief',
     ['Validate staffing levels, credentials and privileges', 'Orientation and competency assessments', 'Mandatory education, BLS/ACLS where applicable', 'IPC and emergency training'],
     'Staff competency and credentialing matrix', 'users'),
    ('Supply Chain &amp; Medication Readiness', 'layers',
     ['Establish approved suppliers and inventory par levels', 'Emergency supplies and medications', 'Controlled-drug processes and cold-chain systems', 'PPE, sterile supplies and recall processes'],
     'Supply and medication readiness checklist', 'check'),
    ('Emergency &amp; Business Continuity Testing', 'flag',
     ['Test fire response and evacuation', 'Medical emergency and disaster response', 'Utility failure and IT downtime', 'Infectious outbreak, missing resident or patient, and security incidents'],
     'Drill reports and corrective-action plan', 'doc'),
    ('Simulation &amp; Operational Tracers', 'refresh',
     ['Conduct mock admissions, medication administration and transfers', 'Deterioration, falls and cardiac arrest scenarios', 'Infection isolation and discharge', 'Laboratory specimen and emergency scenarios'],
     'Simulation findings and readiness score', 'chart'),
    ('Final Readiness Assessment', 'search',
     ['Conduct a multidisciplinary mock survey', 'Review high-risk deficiencies', 'Verify corrective actions', 'Obtain leadership sign-off'],
     'Go/No-Go recommendation', 'target'),
    ('Controlled Opening / Reopening', 'steps',
     ['Phase patient admissions where appropriate', 'Increase census gradually', 'Provide command-center support', 'Rapid escalation'],
     'Safe operational launch', 'spark'),
    ('Post-Opening Surveillance', 'chart',
     ['Monitor incidents, falls and medication events', 'Healthcare-associated infections and pressure injuries', 'Staffing, transfers and mortality', 'Complaints and equipment failures'],
     '30/60/90-day performance dashboard', 'chart'),
]


def roadmap():
    tabs, panels = [], []
    n = len(ROADMAP)
    for i, (t, ic, acts, out, oic) in enumerate(ROADMAP):
        on = i == 0
        tabs.append(f'<button type="button" class="sp-rmt{" on" if on else ""}" role="tab" aria-selected="{"true" if on else "false"}"{"" if on else " tabindex=\"-1\""} id="sp-rmt{i}" aria-controls="sp-rmp{i}"><span class="n">{i + 1:02d}</span><span class="t">{t}</span></button>')
        lis = ''.join(f'<li>{CK}{a}</li>' for a in acts)
        panels.append(f'''                        <div class="sp-rmp{" on" if on else ""}" role="tabpanel" id="sp-rmp{i}" aria-labelledby="sp-rmt{i}">
                            <div class="sp-rmh"><span class="code">{i + 1:02d}</span><span class="pi">{ico(ic)}</span></div>
                            <span class="k">Phase {i + 1} of {n}</span>
                            <h3 class="h3">{t}</h3>
                            <h4>Key activities</h4>
                            <ul>{lis}</ul>
                            <div class="sp-rmo"><span class="fi">{ico(oic)}</span><span><b>Expected output</b>{out}</span></div>
                        </div>''')
    return f'''
    <!-- 14-PHASE ROAD MAP (client deck: Commissioning and Recommissioning of Healthcare Facilities) -->
    <section class="sec sp-std on-dk" id="sp-roadmap">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye lt" data-r="up">Commissioning Road Map</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">14 Phases to a <em>Safe Opening</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Our road map for commissioning and recommissioning healthcare facilities. Every phase has defined key activities and an expected output, so leaders can see exactly what "ready" means. Select a phase to see its detail.</p>
            </div>
            <div class="sp-rm">
                <div class="sp-rml" role="tablist" aria-label="Commissioning road map phases" data-r="up" style="--d:.2s">
                    {(chr(10) + '                    ').join(tabs)}
                </div>
                <div class="sp-rmd" data-r="right" style="--d:.28s">
                    <div class="sp-rmps" aria-live="polite">
{chr(10).join(panels)}
                    </div>
                    <div class="sp-rmf">
                        <div class="sp-rmb" aria-hidden="true"><i></i></div>
                        <button type="button" class="sp-rmv" data-v="-1" aria-label="Previous phase"><svg class="ico" style="transform:scaleX(-1)"><use href="#rx-arrow"/></svg></button>
                        <button type="button" class="sp-rmv" data-v="1" aria-label="Next phase">{AR}</button>
                    </div>
                </div>
            </div>
            <p class="sp-rmn" data-r="up">Road map for healthcare facility commissioning and recommissioning. Phases can run in parallel and are scaled to the size of the facility.</p>
        </div>
    </section>
'''


# ---------------------------------------------------------------- Education & Empowerment (client deck: interactive huddles)
def education(p):
    pts = ''.join(f'\n                    <li>{CK}<span><b>{a}</b>{b}</span></li>' for a, b in p['pts'])
    n = len(p['photos'])
    tiles = ''.join(
        f'\n                <figure class="sp-edt{" big" if i == 0 else ""}" data-r="up" style="--d:.{i + 1}s;--bgi:url({{{{IMG:e{i}}}}})"><img src="{{{{IMG:e{i}}}}}" alt="{alt}" loading="lazy"></figure>'
        for i, (alt, pos) in enumerate(p['photos']))
    return f'''
    <!-- EDUCATION & EMPOWERMENT (client deck: original interactions with clinical staff, US and international) -->
    <section class="sec sp-ed" id="sp-edu">
        <div class="wrap sp-ed-g">
            <div>
                <span class="eye" data-r="up">Education &amp; Empowerment</span>
                <h2 class="h2" data-r="up" style="--d:.08s">{p['h2']}</h2>
                <p class="lead" data-r="up" style="--d:.16s">{p['lead']}</p>
                <ul class="sp-edl" data-r="up" style="--d:.2s">{pts}
                </ul>
                <a class="btn" href="#rhx-cta" data-r="up">Plan Training for Your Teams {AR}</a>
            </div>
            <div class="sp-edm n{n}">{tiles}
                <span class="sp-edc" data-r="up" style="--d:.5s">{ico('users')}Original interactions with clinical staff, US and international healthcare facilities</span>
            </div>
        </div>
    </section>
'''
