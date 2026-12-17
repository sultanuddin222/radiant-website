<?php
/**
 * Markup for this page. Rendered by the shortcode; CSS and JS load from assets/.
 * $rhx_up = this site's uploads URL, e.g. https://example.com/wp-content/uploads/
 *
 * Notes from the HTML version:
 * v2 (1 Dec 2026): copy updated from the client's write-up (PPT): hero, overview, What We Cover tabs, toolkit (PDCA, FOCUS-PDCA, TeamSTEPPS, HCAHPS), Who It's For, FAQ.
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="rhx" id="rhx">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="rx-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
<symbol id="rx-right" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></symbol>
<symbol id="rx-down" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
<symbol id="rx-up" viewBox="0 0 24 24"><path d="M12 19V5M6 11l6-6 6 6"/></symbol>
<symbol id="rx-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></symbol>
<symbol id="rx-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></symbol>
<symbol id="rx-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></symbol>
<symbol id="rx-micro" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4.5"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M5.3 18.7l2.1-2.1M16.6 7.4l2.1-2.1"/></symbol>
<symbol id="rx-heart" viewBox="0 0 24 24"><path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/><path d="M7 11h3l1-2 2 4 1-2h3"/></symbol>
<symbol id="rx-build" viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-5h6v5M9 10h.01M15 10h.01M12 10h.01"/></symbol>
<symbol id="rx-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></symbol>
<symbol id="rx-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/></symbol>
<symbol id="rx-award" viewBox="0 0 24 24"><circle cx="12" cy="9" r="6"/><path d="M8.5 14L7 22l5-3 5 3-1.5-8"/></symbol>
<symbol id="rx-layers" viewBox="0 0 24 24"><path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/></symbol>
<symbol id="rx-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/></symbol>
<symbol id="rx-steps" viewBox="0 0 24 24"><path d="M4 20h5v-5h5v-5h6"/><path d="M16 6l4 4-4 4"/></symbol>
<symbol id="rx-screen" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/><path d="M10.5 8.5l3.5 1.5-3.5 1.5z"/></symbol>
<symbol id="rx-brief" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M12 11v5M9.5 13.5h5"/></symbol>
<symbol id="rx-spark" viewBox="0 0 24 24"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z"/></symbol>
<symbol id="rx-doc" viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></symbol>
<symbol id="rx-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></symbol>
<symbol id="rx-refresh" viewBox="0 0 24 24"><path d="M20 11a8 8 0 0 0-14.6-4.5L4 8"/><path d="M4 4v4h4M4 13a8 8 0 0 0 14.6 4.5L20 16"/><path d="M20 20v-4h-4"/></symbol>
<symbol id="rx-flag" viewBox="0 0 24 24"><path d="M5 21V4M5 4h11l-2 4 2 4H5"/></symbol>
</defs></svg>

    <!-- HEADER (same as homepage; Services menu lists all 10 service pages) -->
    <header class="hx" id="rhx-hd">
        <div class="util">
            <div class="wrap"><span><b>International Healthcare Consulting</b> · Florida, United States</span>
                <div class="u-r"><span>[EMAIL ADDRESS]</span><span>[PHONE NUMBER]</span><a href="#rhx-cta">Schedule a Consultation →</a></div>
            </div>
        </div>
        <div class="bar">
            <div class="wrap">
                <a class="logo" href="/"><img src="<?php echo $rhx_up; ?>2026/11/Radiant-Healthcare-Logo.png" alt="Radiant Healthcare Consultancy Group"></a>
                <button type="button" class="burger" aria-label="Open menu" aria-expanded="false" aria-controls="rhx-nav"><span></span><span></span><span></span></button>
                <nav class="nav" id="rhx-nav">
                    <a href="/">Home</a><a href="/#rhx-about">About Us</a>
                    <div class="dd"><button type="button" class="ddb" aria-expanded="false">Services <svg class="ico"><use href="#rx-down"/></svg></button>
                        <div class="mm">
                            <a href="/services/jci-accreditation-readiness/"><span class="mi"><svg class="ico"><use href="#rx-shield"/></svg></span>JCI Accreditation &amp; Readiness</a>
                            <a class="cur" href="#" aria-current="page"><span class="mi"><svg class="ico"><use href="#rx-chart"/></svg></span>Clinical Quality Improvement</a>
                            <a href="/services/epidemiology-infection-prevention/"><span class="mi"><svg class="ico"><use href="#rx-micro"/></svg></span>Epidemiology &amp; Infection Prevention</a>
                            <a href="/services/patient-safety-clinical-governance/"><span class="mi"><svg class="ico"><use href="#rx-heart"/></svg></span>Patient Safety &amp; Clinical Governance</a>
                            <a href="/services/hospital-commissioning-operations/"><span class="mi"><svg class="ico"><use href="#rx-build"/></svg></span>Hospital Commissioning &amp; Operations</a>
                            <a href="/services/medical-tourism/"><span class="mi"><svg class="ico"><use href="#rx-globe"/></svg></span>Medical Tourism &amp; International Healthcare</a>
                            <a href="/services/healthcare-capacity-building/"><span class="mi"><svg class="ico"><use href="#rx-users"/></svg></span>Healthcare Capacity Building</a>
                            <a href="/services/aesthetic-medicine-plastic-surgery/"><span class="mi"><svg class="ico"><use href="#rx-spark"/></svg></span>Aesthetic Medicine &amp; Plastic Surgery</a>
                            <a href="/services/webinars-seminars/"><span class="mi"><svg class="ico"><use href="#rx-screen"/></svg></span>Webinars &amp; Seminars</a>
                            <a href="/services/occupational-health/"><span class="mi"><svg class="ico"><use href="#rx-brief"/></svg></span>Corporate Occupational Health</a>
                        </div>
                    </div>
                    <a href="/#rhx-serve">Industries</a><a href="/services/medical-tourism/">Medical Tourism</a><a href="/#rhx-blogs">Blogs</a><a href="#rhx-contact">Contact</a>
                    <a class="btn hcta" href="#rhx-cta">Schedule a Consultation</a>
                </nav>
            </div>
        </div>
        <div class="prog" aria-hidden="true"></div>
    </header>

    <!-- PAGE HERO -->
    <section class="sp-hero" id="sp-top">
        <div class="wrap">
            <nav class="sp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><svg class="ico"><use href="#rx-right"/></svg><a href="/#rhx-services">Services</a><svg class="ico"><use href="#rx-right"/></svg><span aria-current="page">Clinical Quality Improvement</span></nav>
            <div class="sp-hero-g">
                <div>
                    <span class="tag" data-r="up"><i></i>Service 02 · Clinical Quality</span>
                    <h1 class="ht" data-r="up" style="--d:.08s">Clinical Quality <em>Improvement</em></h1>
                    <p class="hp" data-r="up" style="--d:.16s">Strategic and operational leadership to drive excellence in clinical quality, infection prevention, patient safety and patient outcomes across the healthcare enterprise.</p>
                    <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#sp-scope">What We Cover</a></div>
                    <div class="ticks" data-r="up" style="--d:.32s"><span><svg class="ico"><use href="#rx-check"/></svg>Dashboards &amp; KPIs</span><span><svg class="ico"><use href="#rx-check"/></svg>HAC reduction</span><span><svg class="ico"><use href="#rx-check"/></svg>Accreditation readiness</span></div>
                </div>
                <div class="sp-media">
                    <div class="sp-m1" data-r="zoom"><img src="<?php echo $rhx_up; ?>2026/11/medical-professionals-discussing-patient-care-in-h-2026-09-22-17-51-12-utc.jpg" alt="Physicians reviewing patient care notes together in a hospital" fetchpriority="high"></div>
                    <div class="sp-m2" data-r="up" style="--d:.3s"><img src="<?php echo $rhx_up; ?>2026/11/healthcare-professional-working-with-data-in-the-o-2026-09-21-06-19-15-utc.jpg" alt="Clinician working with performance charts and a laptop" style="object-position:30% center"></div>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi"><svg class="ico"><use href="#rx-chart"/></svg></span><span><b>Measure what matters</b>Indicators that lead to better care decisions</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- IN-PAGE NAV -->
    <div class="sp-sub" id="sp-sub">
        <div class="wrap">
            <nav class="sp-sub-l" aria-label="On this page">
                <a href="#sp-overview" class="on">Overview</a><a href="#sp-scope">What We Cover</a><a href="#sp-standards">Improvement Toolkit</a><a href="#sp-journey">Improvement Cycle</a><a href="#sp-check">Self-Check</a><a href="#sp-for">Who It's For</a><a href="#sp-faq">FAQ</a>
            </nav>
        </div>
    </div>

    <!-- OVERVIEW -->
    <section class="sec" id="sp-overview">
        <div class="wrap sp-ov">
            <div class="sp-ov-im" data-r="mask"><img data-px="0.06" src="<?php echo $rhx_up; ?>2026/11/team-of-doctors-discussing-patient-care-and-insura-2026-09-24-13-26-04-utc.jpg" alt="Doctors discussing patient care around a meeting table" loading="lazy" decoding="async">
                <div class="sp-ov-q" data-r="up" style="--d:.5s"><b>Quality is a daily practice</b>Sustainable improvement comes from clinical teams who own their measures and their processes.</div>
            </div>
            <div>
                <span class="eye" data-r="up">Service Overview</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Data-Driven Quality, <em>Measurable Outcomes</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">We collaborate with your medical staff, nursing and administrative leadership to design and implement data-driven, outcome-focused quality initiatives aligned with regulatory requirements, organizational goals and national benchmarks.</p>
                <p class="sm" data-r="up" style="--d:.2s">Our consultancy is innovative and results-oriented, built for competitive patient care environments that demand continuous improvement. Radiant consultants resolve complex safety, regulatory and cost issues by promoting innovative processes that achieve an effective quality-cost balance.</p>
                <div class="sp-pts">
                    <div class="sp-pt" data-r="right"><span class="pi"><svg class="ico"><use href="#rx-target"/></svg></span><span><b>Measurable improvement</b><span class="t">Focused on hospital-acquired conditions (HACs), readmission rates, mortality and patient satisfaction.</span></span></div>
                    <div class="sp-pt" data-r="right" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-layers"/></svg></span><span><b>Clinical process excellence</b><span class="t">Quality- and safety-driven improvement of organizational processes.</span></span></div>
                    <div class="sp-pt" data-r="right" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-refresh"/></svg></span><span><b>Quality-cost balance</b><span class="t">Solutions that promote efficiency, quality and cost-effectiveness together.</span></span></div>
                </div>
                <a class="btn" href="#rhx-cta" data-r="up">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
        </div>
    </section>

    <!-- WHAT WE COVER (explorer) -->
    <section class="sec sp-gr" id="sp-scope">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">What We Cover</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Comprehensive <em>Quality Improvement</em> Support</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Support is tailored to your organization's priorities and maturity. Select an area to see what it typically includes.</p>
            </div>
            <div class="sp-x">
                <div class="sp-xl" role="tablist" aria-label="Quality improvement support areas" data-r="left">
                    <button type="button" class="sp-xt on" role="tab" aria-selected="true" id="sp-xt0" aria-controls="sp-xp0"><span class="nm">01</span>Quality Program Assessment<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt1" aria-controls="sp-xp1"><span class="nm">02</span>KPIs, Dashboards &amp; Scorecards<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt2" aria-controls="sp-xp2"><span class="nm">03</span>Care Pathways &amp; Protocols<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt3" aria-controls="sp-xp3"><span class="nm">04</span>Performance Improvement Projects<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt4" aria-controls="sp-xp4"><span class="nm">05</span>HAI &amp; HAC Reduction<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt5" aria-controls="sp-xp5"><span class="nm">06</span>Patient Experience &amp; HCAHPS<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt6" aria-controls="sp-xp6"><span class="nm">07</span>Regulatory &amp; Accreditation Readiness<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt7" aria-controls="sp-xp7"><span class="nm">08</span>Quality Culture &amp; Training<svg class="ico"><use href="#rx-arrow"/></svg></button>
                </div>
                <div class="sp-xps" data-r="up" style="--d:.15s">
                    <div class="sp-xp on" role="tabpanel" id="sp-xp0" aria-labelledby="sp-xt0">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/two-male-doctors-reviewing-medical-reports-on-a-cl-2026-09-07-16-55-59-utc.jpg" alt="Two doctors reviewing medical reports on a clipboard" loading="lazy" style="object-position:center 30%"><span class="k">01 · Assessment</span></div>
                        <div class="sp-xb"><h3 class="h3">Quality Program Assessment</h3>
                            <p>We assess your current processes, identify areas for improvement and analyze your data, then develop and implement solutions that promote efficiency, quality and cost-effectiveness to achieve your strategic goals.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Review of current processes and quality structures</li><li><svg class="ico"><use href="#rx-check"/></svg>Leadership and frontline interviews</li><li><svg class="ico"><use href="#rx-check"/></svg>Data analysis against national benchmarks</li><li><svg class="ico"><use href="#rx-check"/></svg>Prioritized improvement roadmap</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp1" aria-labelledby="sp-xt1">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/professional-woman-works-on-laptop-in-office-2026-09-21-08-07-56-utc.jpg" alt="Professional reviewing charts and reports on a laptop" loading="lazy"><span class="k">02 · Measurement</span></div>
                        <div class="sp-xb"><h3 class="h3">KPIs, Dashboards &amp; Scorecards</h3>
                            <p>We oversee the development of quality dashboards, scorecards and key performance indicators (KPIs), so leaders and teams can monitor progress and act early.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Indicator selection with clear definitions</li><li><svg class="ico"><use href="#rx-check"/></svg>Department and executive dashboards</li><li><svg class="ico"><use href="#rx-check"/></svg>Balanced quality scorecards</li><li><svg class="ico"><use href="#rx-check"/></svg>Ownership, targets and review frequency</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp2" aria-labelledby="sp-xt2">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/senior-and-young-doctor-consulting-over-laptop-2026-09-23-13-14-11-utc.jpg" alt="Senior and junior doctor consulting over a laptop" loading="lazy"><span class="k">03 · Pathways</span></div>
                        <div class="sp-xb"><h3 class="h3">Standardized Care Pathways &amp; Protocols</h3>
                            <p>Developing evidence-based pathways, protocols and care bundles that reduce unwarranted variation while leaving room for clinical judgement.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Priority pathway selection</li><li><svg class="ico"><use href="#rx-check"/></svg>Evidence review and clinical consensus</li><li><svg class="ico"><use href="#rx-check"/></svg>Order sets, checklists and care bundles</li><li><svg class="ico"><use href="#rx-check"/></svg>Compliance monitoring and feedback</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp3" aria-labelledby="sp-xt3">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/woman-presents-project-management-on-whiteboard-2026-09-23-02-36-53-utc.jpg" alt="Team member mapping a project plan on a whiteboard" loading="lazy"><span class="k">04 · Projects</span></div>
                        <div class="sp-xb"><h3 class="h3">Performance Improvement Projects</h3>
                            <p>Our team applies proven performance improvement models, including PDCA, FOCUS-PDCA, TeamSTEPPS and Six Sigma DMAIC, and works closely with cross-functional teams to drive change throughout the organization.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Project selection and charters</li><li><svg class="ico"><use href="#rx-check"/></svg>Process mapping and root cause analysis</li><li><svg class="ico"><use href="#rx-check"/></svg>Coaching for cross-functional teams</li><li><svg class="ico"><use href="#rx-check"/></svg>Results review and spread planning</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp4" aria-labelledby="sp-xt4">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/healthcare-professional-using-tablet-in-hospital-s-2026-09-24-15-13-05-utc.jpg" alt="Nurse recording information on a tablet in a hospital" loading="lazy"><span class="k">05 · Outcomes</span></div>
                        <div class="sp-xb"><h3 class="h3">HAI &amp; HAC Reduction</h3>
                            <p>A Performance Process Improvement (PPI) program that builds clinical care collaboration, coordination, integration and effectiveness to prevent healthcare-associated infections (HAIs) and reduce hospital-acquired conditions (HACs).</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Prevention bundles and process measures</li><li><svg class="ico"><use href="#rx-check"/></svg>Medical, nursing and infection prevention collaboration</li><li><svg class="ico"><use href="#rx-check"/></svg>Tracking of HACs, readmissions and mortality</li><li><svg class="ico"><use href="#rx-check"/></svg>Peer review and learning from events</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp5" aria-labelledby="sp-xt5">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/professional-working-on-tablet-in-medical-setting-2026-09-24-18-15-55-utc.jpg" alt="Clinician entering data on a tablet in a treatment room" loading="lazy"><span class="k">06 · Experience</span></div>
                        <div class="sp-xb"><h3 class="h3">Patient Experience &amp; HCAHPS</h3>
                            <p>Leadership rounding strategies with active engagement of patients at the bedside, so leaders learn from and act on patient experience. Action plans are built from HCAHPS survey results.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Leadership rounding programs</li><li><svg class="ico"><use href="#rx-check"/></svg>Bedside patient engagement</li><li><svg class="ico"><use href="#rx-check"/></svg>HCAHPS-based action plans</li><li><svg class="ico"><use href="#rx-check"/></svg>Follow-up on patient satisfaction results</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp6" aria-labelledby="sp-xt6">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/business-meeting-with-notes-in-an-office-setting-2026-09-22-03-15-35-utc.jpg" alt="Leaders discussing notes on a glass board in a meeting" loading="lazy"><span class="k">07 · Readiness</span></div>
                        <div class="sp-xb"><h3 class="h3">Regulatory &amp; Accreditation Readiness</h3>
                            <p>For US-based clients we support readiness for The Joint Commission, DNV, the Centers for Medicare &amp; Medicaid Services (CMS), state Department of Health requirements, JCI, CARF rehabilitation accreditation, CAP laboratory accreditation, FDA regulations (21 CFR Part 820) and ISO.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Gap review against applicable standards</li><li><svg class="ico"><use href="#rx-check"/></svg>Quality committee and reporting structure</li><li><svg class="ico"><use href="#rx-check"/></svg>Updates on changes in laws, standards and regulations</li><li><svg class="ico"><use href="#rx-check"/></svg>Clear interpretation for facility-wide staff</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp7" aria-labelledby="sp-xt7">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/medical-professionals-join-hands-in-a-show-of-unit-2026-09-21-05-51-47-utc.jpg" alt="Clinical staff joining hands in a show of teamwork" loading="lazy"><span class="k">08 · Culture</span></div>
                        <div class="sp-xb"><h3 class="h3">Quality Culture &amp; Training</h3>
                            <p>Building the skills and habits that keep improvement going: quality champions, practical training and recognition of team effort.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Quality champion network</li><li><svg class="ico"><use href="#rx-check"/></svg>Improvement methods training</li><li><svg class="ico"><use href="#rx-check"/></svg>Huddles and visual management</li><li><svg class="ico"><use href="#rx-check"/></svg>Sharing and recognizing improvement work</li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- IMPROVEMENT TOOLKIT (interactive chips) -->
    <section class="sec sp-std on-dk sp-std-ph" id="sp-standards">
        <img class="sp-bgim" src="<?php echo $rhx_up; ?>2026/11/sports-team-celebration-with-arms-upward-2026-09-22-04-29-23-utc.jpg" alt="" aria-hidden="true" loading="lazy">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye lt" data-r="up">Improvement Toolkit</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Proven Methods, <em>Applied Practically</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Our team uses multiple performance improvement models and chooses the ones that fit the problem and your team. Select a method to see how it is used.</p>
            </div>
            <div class="sp-std-g">
                <div data-r="up" style="--d:.2s">
                    <div class="sp-grp"><h3>Improvement methods</h3>
                        <div class="sp-chips">
                            <button type="button" class="sp-sc on" data-n="Plan-Do-Check-Act" data-t="A four-step cycle: plan a change, test it, check the results and act on what was learned before scaling up."><b>PDCA</b>Plan-Do-Check-Act</button>
                            <button type="button" class="sp-sc" data-n="FOCUS-PDCA" data-t="Find a process to improve, Organize a team, Clarify current knowledge, Understand causes of variation, Select the improvement, then run PDCA cycles."><b>FOCUS</b>FOCUS-PDCA</button>
                            <button type="button" class="sp-sc" data-n="Six Sigma (DMAIC)" data-t="Define, Measure, Analyze, Improve, Control: a structured approach for reducing variation in complex processes."><b>DMAIC</b>Six Sigma</button>
                            <button type="button" class="sp-sc" data-n="TeamSTEPPS" data-t="An evidence-based teamwork system that improves communication and teamwork among healthcare professionals to support patient safety."><b>TEAM</b>TeamSTEPPS</button>
                            <button type="button" class="sp-sc" data-n="Lean" data-t="Mapping patient and process flow to remove waste, delays and unnecessary steps from care delivery."><b>LEAN</b>Lean Process Design</button>
                        </div>
                    </div>
                    <div class="sp-grp"><h3>Measurement &amp; analysis tools</h3>
                        <div class="sp-chips">
                            <button type="button" class="sp-sc" data-n="Root Cause Analysis" data-t="Looking beyond individual error to the system factors behind an event or a persistent quality problem."><b>RCA</b>Root Cause Analysis</button>
                            <button type="button" class="sp-sc" data-n="Failure Mode and Effects Analysis" data-t="A proactive review of a process to find where it could fail and put safeguards in place before harm occurs."><b>FMEA</b>Failure Mode Analysis</button>
                            <button type="button" class="sp-sc" data-n="Key Performance Indicators" data-t="Dashboards and scorecards built on a balanced set of structure, process and outcome measures with clear owners and review cycles."><b>KPI</b>Dashboards &amp; Scorecards</button>
                            <button type="button" class="sp-sc" data-n="HCAHPS" data-t="The national patient experience survey (Hospital Consumer Assessment of Healthcare Providers and Systems), used to build targeted action plans."><b>HCAHPS</b>Patient Experience</button>
                            <button type="button" class="sp-sc" data-n="Statistical Process Control" data-t="Run and control charts that separate real change from normal variation, so teams react to signals, not noise."><b>SPC</b>Run &amp; Control Charts</button>
                            <button type="button" class="sp-sc" data-n="Clinical Audit" data-t="Measuring practice against agreed standards, acting on the findings and re-auditing to confirm improvement."><b>AUDIT</b>Clinical Audit Cycle</button>
                        </div>
                    </div>
                </div>
                <div class="sp-sd" data-r="right" style="--d:.28s" aria-live="polite">
                    <div class="sp-sdi">
                        <div class="code">PDCA</div>
                        <h3 class="h3">Plan-Do-Check-Act</h3>
                        <p>A four-step cycle: plan a change, test it, check the results and act on what was learned before scaling up.</p>
                    </div>
                    <a class="lnk" href="#rhx-cta" style="color:var(--tlt)">Discuss your improvement goals <svg class="ico"><use href="#rx-arrow"/></svg></a>
                    <small>Methods are selected to fit each project and organization. Training is adapted to the experience of your teams.</small>
                </div>
            </div>
        </div>
    </section>

    <!-- IMPROVEMENT CYCLE (scroll-filled timeline) -->
    <section class="sec" id="sp-journey">
        <div class="wrap">
            <div class="ap-hd"><span class="eye" data-r="up">Improvement Cycle</span>
                <h2 class="h2" data-r="up" style="--d:.08s">From Baseline to <em>Sustained Improvement</em></h2>
                <p class="lead" data-r="up" style="--d:.16s;margin:0 auto">Every engagement follows a disciplined cycle, scaled to the size and scope of your organization.</p>
            </div>
            <div class="ap" id="rhx-ap">
                <div class="ap-line"><div class="ap-fill"></div></div>
                <div class="ap-s"><div class="ap-dot">01</div><h3 class="h3">Assess</h3><p>Review current quality structures, measures and performance.</p></div>
                <div class="ap-s"><div class="ap-dot">02</div><h3 class="h3">Prioritize</h3><p>Agree the measures and improvement priorities that matter most.</p></div>
                <div class="ap-s"><div class="ap-dot">03</div><h3 class="h3">Improve</h3><p>Test and refine changes with frontline clinical teams.</p></div>
                <div class="ap-s"><div class="ap-dot">04</div><h3 class="h3">Standardize</h3><p>Embed what works in pathways, protocols and training.</p></div>
                <div class="ap-s"><div class="ap-dot">05</div><h3 class="h3">Sustain</h3><p>Monitor results and keep improvement part of daily work.</p></div>
            </div>
        </div>
    </section>

    <!-- SELF-CHECK -->
    <section class="sec sp-gr" id="sp-check">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Quality Self-Check</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">How Mature Is Your <em>Quality Program?</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Tick the statements that describe your organization. This is a quick conversation starter, not a formal assessment.</p>
            </div>
            <div class="sp-ck">
                <div class="sp-ckl" data-r="up" style="--d:.2s">
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Quality plan in place</b>An approved quality plan sets priorities, roles and responsibilities.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Defined indicators</b>Key indicators have clear definitions, owners and targets.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Data you can trust</b>Data is validated before it is reported or used for decisions.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Leaders review results</b>Leadership reviews quality dashboards on a regular cycle.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Standardized pathways</b>Priority conditions follow agreed, evidence-based pathways.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Clinical audit cycle</b>Audits lead to actions and are repeated to confirm change.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Trained improvement teams</b>Staff have been trained in a structured improvement method.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Learning from events</b>Incidents and reviews feed into improvement work.</span></label>
                </div>
                <div class="sp-res" data-r="right" style="--d:.28s" id="sp-res" data-m='[["Getting started", "A quality program assessment is a practical first step. It shows where you stand and which measures to focus on first."], ["Building foundations", "Some foundations are in place. Agreeing a focused indicator set and a clear governance cycle can help the next phase."], ["Gaining momentum", "Good progress. Structured improvement projects and stronger data review can turn measurement into results."], ["Mature and improving", "Most areas are in place. Spreading what works and building a wider improvement culture are the natural next steps."]]'>
                    <div class="sp-ring"><svg viewBox="0 0 150 150" aria-hidden="true"><circle class="bg" cx="75" cy="75" r="64"/><circle class="fg" cx="75" cy="75" r="64"/></svg><span class="v"><span><b class="sp-n">0</b>/8</span><small>areas in place</small></span></div>
                    <h3 class="h3 sp-rt">Getting started</h3>
                    <p class="sp-rp">A quality program assessment is a practical first step. It shows where you stand and which measures to focus on first.</p>
                    <a class="btn" href="#rhx-cta">Discuss Your Quality Goals <svg class="ico"><use href="#rx-arrow"/></svg></a>
                    <small>Your answers stay in your browser and are not sent anywhere.</small>
                </div>
            </div>
        </div>
    </section>

    <!-- WHO IT'S FOR -->
    <section class="sec" id="sp-for">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Who It's For</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Support Wherever You Are on the <em>Quality Journey</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">From organizations building their first quality program to those refining a mature one, support is scaled to your needs.</p>
            </div>
            <div class="sp-for">
                <div class="sp-fcd" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-flag"/></svg></span><h3 class="h3">Building a Quality Program</h3><p>Organizations setting up quality structures, measures and reporting for the first time.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-chart"/></svg></span><h3 class="h3">Strengthening Performance</h3><p>Hospitals with established programs that want better data, clearer priorities and faster improvement.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-target"/></svg></span><h3 class="h3">Focused Service Lines</h3><p>Departments or service lines addressing a specific clinical performance concern.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.3s"><span class="pi"><svg class="ico"><use href="#rx-shield"/></svg></span><h3 class="h3">Accreditation Preparation</h3><p>Organizations preparing for The Joint Commission, DNV, CMS, JCI, CARF or CAP surveys.</p></div>
            </div>
        </div>
    </section>

    <!-- RELATED SERVICES -->
    <section class="sec sp-gr" id="sp-programs">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Related Services</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Services That Work <em>Well Together</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Clinical quality improvement often connects with accreditation, patient safety and infection prevention work.</p>
            </div>
            <div class="sp-rel">
                <a class="sp-rc" href="/services/jci-accreditation-readiness/" data-r="up"><span class="bd"><svg class="ico"><use href="#rx-shield"/></svg></span><b class="k">Service 01</b><h3 class="h3">JCI Accreditation &amp; Readiness</h3><p>Gap assessment, mock surveys and survey-day support for JCI accreditation.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/patient-safety-clinical-governance/" data-r="up" style="--d:.1s"><span class="bd"><svg class="ico"><use href="#rx-heart"/></svg></span><b class="k">Service 04</b><h3 class="h3">Patient Safety &amp; Clinical Governance</h3><p>Reliable safety systems, accountability and clinical risk management.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/epidemiology-infection-prevention/" data-r="up" style="--d:.2s"><span class="bd"><svg class="ico"><use href="#rx-micro"/></svg></span><b class="k">Service 03</b><h3 class="h3">Epidemiology &amp; Infection Prevention</h3><p>Surveillance systems and programs to reduce healthcare-associated infections.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/healthcare-capacity-building/" data-r="up" style="--d:.3s"><span class="bd"><svg class="ico"><use href="#rx-users"/></svg></span><b class="k">Service 07</b><h3 class="h3">Healthcare Capacity Building</h3><p>Training and development that builds lasting skills in your teams.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="sec" id="sp-faq">
        <div class="wrap sp-faq-g">
            <div>
                <span class="eye" data-r="up">FAQ</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Common <em>Questions</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Have a question that isn't covered here? We're happy to talk it through.</p>
                <a class="btn ol" href="#rhx-cta" data-r="up" style="--d:.24s;margin-top:24px">Ask Our Team <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
            <div class="sp-faq" data-r="up" style="--d:.15s">
                <details open><summary>Do we need to be pursuing accreditation to work with you?<span class="pm" aria-hidden="true"></span></summary><div class="ans">No. Clinical quality improvement stands on its own. Many organizations improve quality for its own sake, and the same work also supports accreditation readiness if that becomes a goal later.</div></details>
                <details><summary>How do you decide which indicators to measure?<span class="pm" aria-hidden="true"></span></summary><div class="ans">We start from your clinical priorities, risks and any regulatory or accreditation requirements, then agree a focused set of indicators with clear definitions. Fewer, well-used measures are usually more useful than long lists.</div></details>
                <details><summary>Which improvement methodology do you use?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Our team uses multiple performance improvement models, including PDCA, FOCUS-PDCA, TeamSTEPPS and Six Sigma DMAIC, and chooses what fits the problem and your teams' experience. The aim is a practical approach your staff can keep using.</div></details>
                <details><summary>Do you support US regulatory and accreditation requirements?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Yes. For US-based clients we support readiness for The Joint Commission, DNV, CMS, state Department of Health requirements, JCI, CARF, CAP, FDA regulations (21 CFR Part 820) and ISO. We also keep your teams updated on changes in laws, standards and regulations and help interpret them for facility-wide staff.</div></details>
                <details><summary>Do you train our staff?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Yes. Training and coaching are part of most engagements, so that your teams can lead their own improvement projects after our support ends.</div></details>
                <details><summary>Is support provided on-site or remotely?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Engagements can combine on-site workshops and walk-throughs with remote data review, coaching and progress meetings. The mix is agreed with you at the start.</div></details>
            </div>
        </div>
    </section>

    <!-- CTA + FORM (same as homepage, this service preselected) -->
    <section class="sec cta on-dk" id="rhx-cta">
        <div class="wrap cta-g">
            <div>
                <span class="eye lt" data-r="up">Schedule a Consultation</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Start Your <em>Quality Improvement</em> Conversation</h2>
                <p class="lead" data-r="up" style="--d:.16s">Tell us where your organization is today and what you want to achieve. We'll follow up to arrange a time to discuss your clinical quality goals.</p>
                <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-form">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#rhx-contact">Contact Our Team</a></div>
            </div>
            <form class="cf" id="rhx-form" action="#" data-r="right" style="--d:.15s">
                <h3 class="h3">Request a consultation</h3>
                <p class="sub">Tell us about your organization and goals. Our team will follow up to arrange a time.</p>
                <div class="cf-g">
                    <label class="ff"><input type="text" name="name" placeholder=" " autocomplete="name" required><span class="fl">Full name <i>*</i></span></label>
                    <label class="ff"><input type="text" name="organization" placeholder=" " autocomplete="organization" required><span class="fl">Organization <i>*</i></span></label>
                    <label class="ff"><input type="email" name="email" placeholder=" " autocomplete="email" required><span class="fl">Work email <i>*</i></span></label>
                    <label class="ff"><input type="tel" name="phone" placeholder=" " autocomplete="tel"><span class="fl">Phone</span></label>
                    <label class="ff w sel"><select name="interest"><option value="" disabled>Select a service area</option><option>JCI Accreditation &amp; Readiness</option><option selected>Clinical Quality Improvement</option><option>Healthcare Epidemiology &amp; Infection Prevention</option><option>Patient Safety &amp; Clinical Governance</option><option>Hospital Commissioning &amp; Operations</option><option>Medical Tourism &amp; International Healthcare</option><option>Healthcare Capacity Building</option><option>Aesthetic Medicine &amp; Plastic Surgery</option><option>Webinars &amp; Seminars</option><option>Corporate Occupational Health</option><option>Other</option></select><span class="fl">Area of interest</span></label>
                    <label class="ff w"><textarea name="message" rows="4" placeholder=" "></textarea><span class="fl">How can we help?</span></label>
                </div>
                <button type="submit" class="cf-btn">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></button>
                <p class="cf-note">Your details are used only to respond to your enquiry.</p>
            </form>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="ft" id="rhx-contact">
        <div class="wrap">
            <div class="ft-g">
                <div><span class="ft-logo"><img src="<?php echo $rhx_up; ?>2026/11/Radiant-Healthcare-Logo.png" alt="Radiant Healthcare Consultancy Group" loading="lazy" decoding="async"></span>
                    <p>Radiant Healthcare Consultancy Group supports healthcare organizations in strengthening clinical quality, patient safety, accreditation readiness and sustainable healthcare performance.</p>
                </div>
                <div><b class="t">Quick Links</b><a href="/">Home</a><a href="/#rhx-about">About Us</a><a href="/#rhx-serve">Industries</a><a href="/#rhx-blogs">Blogs</a></div>
                <div><b class="t">Services</b><a href="/services/jci-accreditation-readiness/">JCI Accreditation</a><a href="#" aria-current="page">Clinical Quality</a><a href="/services/epidemiology-infection-prevention/">Infection Prevention</a><a href="/services/patient-safety-clinical-governance/">Patient Safety</a></div>
                <div><b class="t">Contact</b>Florida, United States<br>[PHONE NUMBER]<br>[EMAIL ADDRESS]<br>LinkedIn · X · Facebook [LINKS]</div>
            </div>
            <div class="ft-b"><span>© [YEAR] Radiant Healthcare Consultancy Group. All rights reserved.</span>
                <button type="button" class="top" aria-label="Back to top"><svg class="rg" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24"/></svg><svg class="ico"><use href="#rx-up"/></svg></button></div>
        </div>
    </footer>
</div>
