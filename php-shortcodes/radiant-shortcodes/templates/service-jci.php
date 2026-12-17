<?php
/**
 * Markup for this page. Rendered by the shortcode; CSS and JS load from assets/.
 * $rhx_up = this site's uploads URL, e.g. https://example.com/wp-content/uploads/
 *
 * Notes from the HTML version:
 * Radiant Healthcare: Service page template, "JCI Accreditation & Readiness" (v1, 30 Nov 2026).
 *      Paste into one Elementor HTML widget (same approach as the homepage). All copy is placeholder for client revision.
 *      Images to upload to the media library (keep original file names):
 *        doctors-discussing-medical-charts-in-bright-workpl-2026-09-22-01-15-38-utc.jpg   (hero)
 *        modern-clean-hospital-corridor-with-white-walls-an-2026-09-02-00-03-34-utc.jpg  (hero inset)
 *        man-looks-out-hospital-window-for-hope-2026-09-24-13-57-08-utc.jpg              (overview)
 *        medical-professionals-collaborating-on-patient-hea-2026-09-21-13-00-18-utc.jpg  (01 gap assessment)
 *        medical-professionals-reviewing-data-on-tablet-dev-2026-09-22-04-28-46-utc.jpg  (02 standards & policy)
 *        woman-in-wheelchair-with-medical-staff-in-hospital-2026-09-24-10-53-25-utc.jpg  (03 IPSG)
 *        scientists-in-lab-coats-collaborating-during-a-mee-2026-11-03-15-22-33-utc.jpg  (04 education)
 *        man-inspecting-industrial-equipment-with-clipboard-2026-11-06-20-11-04-utc.jpg  (05 tracers & mock surveys)
 *        male-maintenance-worker-carrying-a-toolbox-on-a-bu-2026-09-04-03-18-31-utc.jpg  (06 facility safety)
 *        empty-hospital-hallway-with-equipment-and-supplies-2026-09-24-08-42-20-utc.jpg  (07 survey day)
 *      Reused from the homepage: Radiant-Healthcare-Logo.png, aaalog.png, ISO-badge.png, Gold-CAP-Accredited-Seal-Emblem.png, Magnet-badge.png.
 *      Service-page links use /services/<slug>/ placeholders; update them to the real WordPress permalinks.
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
                            <a class="cur" href="#" aria-current="page"><span class="mi"><svg class="ico"><use href="#rx-shield"/></svg></span>JCI Accreditation &amp; Readiness</a>
                            <a href="/services/clinical-quality-improvement/"><span class="mi"><svg class="ico"><use href="#rx-chart"/></svg></span>Clinical Quality Improvement</a>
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
            <nav class="sp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><svg class="ico"><use href="#rx-right"/></svg><a href="/#rhx-services">Services</a><svg class="ico"><use href="#rx-right"/></svg><span aria-current="page">JCI Accreditation &amp; Readiness</span></nav>
            <div class="sp-hero-g">
                <div>
                    <span class="tag" data-r="up"><i></i>Service 01 · Accreditation Readiness</span>
                    <h1 class="ht" data-r="up" style="--d:.08s">JCI Accreditation <em>&amp; Readiness</em></h1>
                    <p class="hp" data-r="up" style="--d:.16s">Independent, structured support for hospitals and healthcare organizations preparing for Joint Commission International (JCI) accreditation, from the first gap assessment to survey day and the years that follow.</p>
                    <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#sp-scope">What We Cover</a></div>
                    <div class="ticks" data-r="up" style="--d:.32s"><span><svg class="ico"><use href="#rx-check"/></svg>Gap assessment</span><span><svg class="ico"><use href="#rx-check"/></svg>Mock surveys &amp; tracers</span><span><svg class="ico"><use href="#rx-check"/></svg>Survey-day support</span></div>
                </div>
                <div class="sp-media">
                    <div class="sp-m1" data-r="zoom"><img src="<?php echo $rhx_up; ?>2026/11/doctors-discussing-medical-charts-in-bright-workpl-2026-09-22-01-15-38-utc.jpg" alt="Physicians and nurses reviewing clinical charts together" fetchpriority="high"></div>
                    <div class="sp-m2" data-r="up" style="--d:.3s"><img src="<?php echo $rhx_up; ?>2026/11/modern-clean-hospital-corridor-with-white-walls-an-2026-09-02-00-03-34-utc.jpg" alt="Clean, modern hospital corridor"></div>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi"><svg class="ico"><use href="#rx-shield"/></svg></span><span><b>Survey-ready systems</b>Built into daily practice, not just survey week</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- IN-PAGE NAV -->
    <div class="sp-sub" id="sp-sub">
        <div class="wrap">
            <nav class="sp-sub-l" aria-label="On this page">
                <a href="#sp-overview" class="on">Overview</a><a href="#sp-scope">What We Cover</a><a href="#sp-standards">Standards Areas</a><a href="#sp-journey">Readiness Journey</a><a href="#sp-check">Self-Check</a><a href="#sp-for">Who It's For</a><a href="#sp-faq">FAQ</a>
            </nav>
        </div>
    </div>

    <!-- OVERVIEW -->
    <section class="sec" id="sp-overview">
        <div class="wrap sp-ov">
            <div class="sp-ov-im" data-r="mask"><img data-px="0.06" src="<?php echo $rhx_up; ?>2026/11/man-looks-out-hospital-window-for-hope-2026-09-24-13-57-08-utc.jpg" alt="Patient standing by a hospital room window" loading="lazy" decoding="async">
                <div class="sp-ov-q" data-r="up" style="--d:.5s"><b>Readiness is about patients</b>Accreditation standards exist to make care safer and more reliable for every patient, every day.</div>
            </div>
            <div>
                <span class="eye" data-r="up">Service Overview</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Preparing for JCI With <em>Clarity and Confidence</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">JCI accreditation asks an organization to show that international standards for quality and patient safety are part of everyday care, across every department and every shift.</p>
                <p class="sm" data-r="up" style="--d:.2s">Radiant Healthcare Consultancy Group works alongside your leadership and clinical teams to understand where you stand today, build a realistic readiness plan, and strengthen the systems, documents and habits that surveyors look for.</p>
                <div class="sp-pts">
                    <div class="sp-pt" data-r="right"><span class="pi"><svg class="ico"><use href="#rx-search"/></svg></span><span><b>See where you stand</b><span class="t">A structured, standard-by-standard view of current compliance and priorities.</span></span></div>
                    <div class="sp-pt" data-r="right" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-steps"/></svg></span><span><b>Close gaps in a practical order</b><span class="t">A phased roadmap with owners, timelines and clear evidence requirements.</span></span></div>
                    <div class="sp-pt" data-r="right" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-refresh"/></svg></span><span><b>Stay ready after survey</b><span class="t">Monitoring and routines that keep standards in place between surveys.</span></span></div>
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
                    <h2 class="h2" data-r="up" style="--d:.08s">End-to-End <em>Readiness Support</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Each engagement is shaped around your organization's starting point. Select an area to see what our support typically includes.</p>
            </div>
            <div class="sp-x">
                <div class="sp-xl" role="tablist" aria-label="Readiness support areas" data-r="left">
                    <button type="button" class="sp-xt on" role="tab" aria-selected="true" id="sp-xt0" aria-controls="sp-xp0"><span class="nm">01</span>Gap Assessment<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt1" aria-controls="sp-xp1"><span class="nm">02</span>Standards &amp; Policy Alignment<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt2" aria-controls="sp-xp2"><span class="nm">03</span>International Patient Safety Goals<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt3" aria-controls="sp-xp3"><span class="nm">04</span>Leadership &amp; Staff Education<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt4" aria-controls="sp-xp4"><span class="nm">05</span>Tracers &amp; Mock Surveys<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt5" aria-controls="sp-xp5"><span class="nm">06</span>Facility Management &amp; Safety<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt6" aria-controls="sp-xp6"><span class="nm">07</span>Survey Day &amp; Sustaining Readiness<svg class="ico"><use href="#rx-arrow"/></svg></button>
                </div>
                <div class="sp-xps" data-r="up" style="--d:.15s">
                    <div class="sp-xp on" role="tabpanel" id="sp-xp0" aria-labelledby="sp-xt0">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/medical-professionals-collaborating-on-patient-hea-2026-09-21-13-00-18-utc.jpg" alt="Clinicians reviewing charts and assessment notes on a clipboard" loading="lazy"><span class="k">01 · Gap Assessment</span></div>
                        <div class="sp-xb"><h3 class="h3">Baseline Gap Assessment</h3>
                            <p>A structured review of your current position against the applicable JCI standards, combining document review, leadership interviews and walk-throughs of clinical and support areas.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Standard-by-standard compliance review</li><li><svg class="ico"><use href="#rx-check"/></svg>Department walk-throughs and staff interviews</li><li><svg class="ico"><use href="#rx-check"/></svg>Prioritized findings with risk rating</li><li><svg class="ico"><use href="#rx-check"/></svg>Executive briefing and readiness report</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp1" aria-labelledby="sp-xt1">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/medical-professionals-reviewing-data-on-tablet-dev-2026-09-22-04-28-46-utc.jpg" alt="Healthcare team reviewing documents on a tablet" loading="lazy"><span class="k">02 · Standards &amp; Policy</span></div>
                        <div class="sp-xb"><h3 class="h3">Standards, Policy &amp; Document Alignment</h3>
                            <p>Support to develop, revise and harmonize the policies, plans and procedures the standards require, written so they reflect how care is actually delivered.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Policy and procedure gap mapping</li><li><svg class="ico"><use href="#rx-check"/></svg>Required plans and programs review</li><li><svg class="ico"><use href="#rx-check"/></svg>Document control and version management</li><li><svg class="ico"><use href="#rx-check"/></svg>Evidence files organized by standard</li><li><svg class="ico"><use href="#rx-check"/></svg>Quality indicators and data validation</li><li><svg class="ico"><use href="#rx-check"/></svg>Incident reporting and event review processes</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp2" aria-labelledby="sp-xt2">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/woman-in-wheelchair-with-medical-staff-in-hospital-2026-09-24-10-53-25-utc.jpg" alt="Patient in a wheelchair accompanied by clinical staff in a hospital corridor" loading="lazy"><span class="k">03 · IPSG</span></div>
                        <div class="sp-xb"><h3 class="h3">International Patient Safety Goals (IPSG)</h3>
                            <p>Practical implementation and auditing of the International Patient Safety Goals, so that safe practices are consistent at the bedside and easy to demonstrate.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Correct patient identification</li><li><svg class="ico"><use href="#rx-check"/></svg>Effective communication and handover</li><li><svg class="ico"><use href="#rx-check"/></svg>Safety of high-alert medications</li><li><svg class="ico"><use href="#rx-check"/></svg>Safe surgery and procedures</li><li><svg class="ico"><use href="#rx-check"/></svg>Reducing healthcare-associated infection risk</li><li><svg class="ico"><use href="#rx-check"/></svg>Reducing patient harm from falls</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp3" aria-labelledby="sp-xt3">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/scientists-in-lab-coats-collaborating-during-a-mee-2026-11-03-15-22-33-utc.jpg" alt="Clinical team in a meeting room discussing a presentation" loading="lazy"><span class="k">04 · Education</span></div>
                        <div class="sp-xb"><h3 class="h3">Leadership Engagement &amp; Staff Education</h3>
                            <p>Readiness depends on people. We help leaders own the program and help staff understand the standards in the context of their own work.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Leadership and steering committee setup</li><li><svg class="ico"><use href="#rx-check"/></svg>Chapter leads and accountability structure</li><li><svg class="ico"><use href="#rx-check"/></svg>Role-based staff education sessions</li><li><svg class="ico"><use href="#rx-check"/></svg>Interview preparation for staff and leaders</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp4" aria-labelledby="sp-xt4">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/man-inspecting-industrial-equipment-with-clipboard-2026-11-06-20-11-04-utc.jpg" alt="Reviewer inspecting building systems with a clipboard" loading="lazy"><span class="k">05 · Mock Surveys</span></div>
                        <div class="sp-xb"><h3 class="h3">Tracer Methodology &amp; Mock Surveys</h3>
                            <p>Survey-style tracers follow the patient's journey and key systems through your organization, so teams experience the process before the real survey.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Individual patient tracers</li><li><svg class="ico"><use href="#rx-check"/></svg>System tracers (medication, infection, data)</li><li><svg class="ico"><use href="#rx-check"/></svg>Full or focused mock surveys</li><li><svg class="ico"><use href="#rx-check"/></svg>Findings debrief and corrective action plans</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp5" aria-labelledby="sp-xt5">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/male-maintenance-worker-carrying-a-toolbox-on-a-bu-2026-09-04-03-18-31-utc.jpg" alt="Maintenance team member carrying a toolbox on a hospital building" loading="lazy" style="object-position:60% center"><span class="k">06 · Facility Safety</span></div>
                        <div class="sp-xb"><h3 class="h3">Facility Management &amp; Safety</h3>
                            <p>Review of the physical environment and building systems that support safe care, working with engineering, safety and support-service teams.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Facility safety and security risk review</li><li><svg class="ico"><use href="#rx-check"/></svg>Fire safety and emergency preparedness</li><li><svg class="ico"><use href="#rx-check"/></svg>Medical equipment and utility systems</li><li><svg class="ico"><use href="#rx-check"/></svg>Hazardous materials and waste handling</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp6" aria-labelledby="sp-xt6">
                        <div class="sp-xim"><img src="<?php echo $rhx_up; ?>2026/11/empty-hospital-hallway-with-equipment-and-supplies-2026-09-24-08-42-20-utc.jpg" alt="Orderly hospital hallway with equipment and supplies in place" loading="lazy"><span class="k">07 · Survey &amp; Beyond</span></div>
                        <div class="sp-xb"><h3 class="h3">Survey-Day Support &amp; Sustaining Readiness</h3>
                            <p>Guidance in the final weeks before survey and a plan for keeping standards in place afterwards, so readiness becomes routine rather than a one-time event.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Final readiness review and survey logistics</li><li><svg class="ico"><use href="#rx-check"/></svg>Document and evidence room preparation</li><li><svg class="ico"><use href="#rx-check"/></svg>Post-survey findings and action plans</li><li><svg class="ico"><use href="#rx-check"/></svg>Continuous readiness rounds and audits</li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STANDARDS AREAS (interactive chips) -->
    <section class="sec sp-std on-dk" id="sp-standards">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye lt" data-r="up">Standards Areas</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Readiness Across the <em>Whole Organization</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">JCI hospital standards are organized into patient-centered and organization management chapters. Select a chapter to see how readiness support applies.</p>
            </div>
            <div class="sp-std-g">
                <div data-r="up" style="--d:.2s">
                    <div class="sp-grp"><h3>Patient-centered standards</h3>
                        <div class="sp-chips">
                            <button type="button" class="sp-sc on" data-n="International Patient Safety Goals" data-t="Implementing and auditing the six patient safety goals so that safe practice is consistent at the bedside, in every unit."><b>IPSG</b>Patient Safety Goals</button>
                            <button type="button" class="sp-sc" data-n="Access to Care and Continuity of Care" data-t="Reviewing admission, transfer, referral and discharge processes so that patients move safely through the organization."><b>ACC</b>Access &amp; Continuity</button>
                            <button type="button" class="sp-sc" data-n="Patient-Centered Care" data-t="Strengthening patient and family rights, informed consent and education so that care reflects patient needs and preferences."><b>PCC</b>Patient-Centered Care</button>
                            <button type="button" class="sp-sc" data-n="Assessment of Patients" data-t="Aligning medical, nursing and diagnostic assessments, including laboratory and imaging services, with defined requirements."><b>AOP</b>Assessment of Patients</button>
                            <button type="button" class="sp-sc" data-n="Care of Patients" data-t="Supporting consistent, coordinated care planning and delivery, including care of high-risk patients and services."><b>COP</b>Care of Patients</button>
                            <button type="button" class="sp-sc" data-n="Anesthesia and Surgical Care" data-t="Reviewing sedation, anesthesia and surgical processes, from pre-procedure assessment to post-procedure monitoring."><b>ASC</b>Anesthesia &amp; Surgery</button>
                            <button type="button" class="sp-sc" data-n="Medication Management and Use" data-t="Reviewing selection, storage, ordering, preparation, administration and monitoring of medications across the organization."><b>MMU</b>Medication Management</button>
                        </div>
                    </div>
                    <div class="sp-grp"><h3>Organization management standards</h3>
                        <div class="sp-chips">
                            <button type="button" class="sp-sc" data-n="Quality Improvement and Patient Safety" data-t="Building a quality program with meaningful measures, validated data, event reporting and improvement activity reported to leadership."><b>QPS</b>Quality &amp; Patient Safety</button>
                            <button type="button" class="sp-sc" data-n="Prevention and Control of Infections" data-t="Supporting an infection prevention program based on risk assessment, surveillance, hand hygiene and outbreak readiness."><b>PCI</b>Infection Prevention</button>
                            <button type="button" class="sp-sc" data-n="Governance, Leadership, and Direction" data-t="Clarifying governance structures, leadership accountability and a culture of safety that supports the whole program."><b>GLD</b>Governance &amp; Leadership</button>
                            <button type="button" class="sp-sc" data-n="Facility Management and Safety" data-t="Reviewing the physical environment, utilities, medical equipment, fire safety, hazardous materials and emergency management."><b>FMS</b>Facility Safety</button>
                            <button type="button" class="sp-sc" data-n="Staff Qualifications and Education" data-t="Reviewing credentialing, privileging, competency assessment, orientation and ongoing staff education."><b>SQE</b>Staff Qualifications</button>
                            <button type="button" class="sp-sc" data-n="Management of Information" data-t="Supporting medical record content, documentation standards, information security and data management."><b>MOI</b>Information Management</button>
                        </div>
                    </div>
                </div>
                <div class="sp-sd" data-r="right" style="--d:.28s" aria-live="polite">
                    <div class="sp-sdi">
                        <div class="code">IPSG</div>
                        <h3 class="h3">International Patient Safety Goals</h3>
                        <p>Implementing and auditing the six patient safety goals so that safe practice is consistent at the bedside, in every unit.</p>
                    </div>
                    <a class="lnk" href="#rhx-cta" style="color:var(--tlt)">Discuss this area <svg class="ico"><use href="#rx-arrow"/></svg></a>
                    <small>Chapter names follow the JCI hospital standards. The chapters that apply depend on the program and edition your organization is surveyed against.</small>
                </div>
            </div>
        </div>
    </section>

    <!-- READINESS JOURNEY (scroll-filled timeline, same component as homepage approach) -->
    <section class="sec" id="sp-journey">
        <div class="wrap">
            <div class="ap-hd"><span class="eye" data-r="up">Readiness Journey</span>
                <h2 class="h2" data-r="up" style="--d:.08s">A Clear Path From Assessment to <em>Accreditation Readiness</em></h2>
                <p class="lead" data-r="up" style="--d:.16s;margin:0 auto">Timelines depend on your starting point, size and scope. Every engagement follows the same disciplined sequence.</p>
            </div>
            <div class="ap" id="rhx-ap">
                <div class="ap-line"><div class="ap-fill"></div></div>
                <div class="ap-s"><div class="ap-dot">01</div><h3 class="h3">Assess</h3><p>Baseline gap assessment against applicable JCI standards.</p></div>
                <div class="ap-s"><div class="ap-dot">02</div><h3 class="h3">Plan</h3><p>Prioritized readiness roadmap with owners and milestones.</p></div>
                <div class="ap-s"><div class="ap-dot">03</div><h3 class="h3">Implement</h3><p>Policies, IPSG, education and systems put into practice.</p></div>
                <div class="ap-s"><div class="ap-dot">04</div><h3 class="h3">Validate</h3><p>Tracers and mock surveys to test readiness and close gaps.</p></div>
                <div class="ap-s"><div class="ap-dot">05</div><h3 class="h3">Sustain</h3><p>Survey-day support and ongoing readiness routines.</p></div>
            </div>
        </div>
    </section>

    <!-- SELF-CHECK -->
    <section class="sec sp-gr" id="sp-check">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Readiness Self-Check</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Where Is Your Organization <em>Today?</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Tick the statements that describe your organization. This is a quick conversation starter, not a formal assessment.</p>
            </div>
            <div class="sp-ck">
                <div class="sp-ckl" data-r="up" style="--d:.2s">
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Leadership commitment</b>A leadership sponsor and steering group own the accreditation program.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Gap assessment done</b>We have a recent, standard-by-standard view of compliance.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Policies in place</b>Required policies and plans are current, approved and controlled.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>IPSG in practice</b>Patient safety goals are implemented and regularly audited.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Staff prepared</b>Staff understand the standards that apply to their roles.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Quality data used</b>Indicators are measured, validated and reviewed by leadership.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Facility safety reviewed</b>Facility, fire and equipment safety risks are assessed and managed.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Tracers practiced</b>Teams have taken part in tracers or a mock survey.</span></label>
                </div>
                <div class="sp-res" data-r="right" style="--d:.28s" id="sp-res">
                    <div class="sp-ring"><svg viewBox="0 0 150 150" aria-hidden="true"><circle class="bg" cx="75" cy="75" r="64"/><circle class="fg" cx="75" cy="75" r="64"/></svg><span class="v"><span><b class="sp-n">0</b>/8</span><small>areas in place</small></span></div>
                    <h3 class="h3 sp-rt">Getting started</h3>
                    <p class="sp-rp">A baseline gap assessment is usually the most practical first step. It shows where you stand and what to prioritize.</p>
                    <a class="btn" href="#rhx-cta">Discuss Your Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a>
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
                    <h2 class="h2" data-r="up" style="--d:.08s">Support at Every Stage of the <em>Accreditation Cycle</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Whether you are starting out or preparing for your next triennial survey, support is scaled to where you are.</p>
            </div>
            <div class="sp-for">
                <div class="sp-fcd" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-flag"/></svg></span><h3 class="h3">First-Time Accreditation</h3><p>Hospitals and healthcare organizations beginning their JCI journey and building systems from the ground up.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-refresh"/></svg></span><h3 class="h3">Re-Survey Preparation</h3><p>Accredited organizations preparing for re-survey, updating to current standards and refreshing team readiness.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-build"/></svg></span><h3 class="h3">New &amp; Expanding Facilities</h3><p>New hospitals and expansions that want to build accreditation requirements into commissioning from day one.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.3s"><span class="pi"><svg class="ico"><use href="#rx-target"/></svg></span><h3 class="h3">Focused Findings Follow-Up</h3><p>Organizations addressing specific survey findings or strengthening a particular chapter or service.</p></div>
            </div>
        </div>
    </section>

    <!-- RELATED ACCREDITATION PROGRAMS -->
    <section class="sec sp-gr" id="sp-programs">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Beyond JCI</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Additional Accreditation &amp; <em>Credentials Readiness</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Alongside JCI, we support hospitals, laboratories and nursing services preparing for other internationally recognized programs.</p>
            </div>
            <div class="sp-rel">
                <a class="sp-rc" href="/#rhx-accr" data-r="up"><span class="bd"><img src="<?php echo $rhx_up; ?>2026/11/aaalog.png" alt="" loading="lazy"></span><b class="k">AAA</b><h3 class="h3">American Accreditation Association</h3><p>From requirements review to survey-ready processes for healthcare facilities.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/#rhx-accr" data-r="up" style="--d:.1s"><span class="bd"><img src="<?php echo $rhx_up; ?>2026/11/ISO-badge.png" alt="" loading="lazy"></span><b class="k">ISO 15189</b><h3 class="h3">Medical Laboratories</h3><p>Quality management and competence readiness for medical laboratories.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/#rhx-accr" data-r="up" style="--d:.2s"><span class="bd"><img src="<?php echo $rhx_up; ?>2026/11/Gold-CAP-Accredited-Seal-Emblem.png" alt="" loading="lazy"></span><b class="k">CAP</b><h3 class="h3">College of American Pathologists</h3><p>Checklist-based readiness for CAP laboratory accreditation inspections.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/#rhx-accr" data-r="up" style="--d:.3s"><span class="bd"><img src="<?php echo $rhx_up; ?>2026/11/Magnet-badge.png" alt="" loading="lazy"></span><b class="k">MAGNET</b><h3 class="h3">Nursing Credentialing</h3><p>Preparation support for organizations pursuing Magnet Recognition.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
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
                <details open><summary>How long does JCI readiness preparation take?<span class="pm" aria-hidden="true"></span></summary><div class="ans">It depends on your starting point, the size and complexity of your organization and the program you are surveyed against. A baseline gap assessment gives a realistic view of the work involved and a timeline built around it.</div></details>
                <details><summary>Is Radiant affiliated with Joint Commission International?<span class="pm" aria-hidden="true"></span></summary><div class="ans">No. Radiant Healthcare Consultancy Group provides independent readiness and preparation support. Accreditation decisions are made solely by Joint Commission International.</div></details>
                <details><summary>Can you guarantee that we will achieve accreditation?<span class="pm" aria-hidden="true"></span></summary><div class="ans">No consultant can guarantee an accreditation outcome. Our role is to help your teams understand the standards, close gaps and demonstrate compliance with confidence.</div></details>
                <details><summary>Do you support organizations that are already accredited?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Yes. We support re-survey preparation, updates to new editions of the standards, focused follow-up on survey findings and routines that keep readiness in place between surveys.</div></details>
                <details><summary>Is support provided on-site or remotely?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Engagements can combine on-site visits, such as walk-throughs and mock surveys, with remote document review, education and progress meetings. The mix is agreed with you at the start.</div></details>
            </div>
        </div>
        <div class="wrap"><p class="sp-note" data-r="up">Radiant Healthcare Consultancy Group is an independent consultancy and is not affiliated with, or endorsed by, Joint Commission International. "JCI" and related names are used only to describe the accreditation program our services help organizations prepare for.</p></div>
    </section>

    <!-- CTA + FORM (same as homepage, JCI preselected) -->
    <section class="sec cta on-dk" id="rhx-cta">
        <div class="wrap cta-g">
            <div>
                <span class="eye lt" data-r="up">Schedule a Consultation</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Start Your <em>JCI Readiness</em> Conversation</h2>
                <p class="lead" data-r="up" style="--d:.16s">Tell us where your organization is today and what you want to achieve. We'll follow up to arrange a time to discuss your accreditation readiness goals.</p>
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
                    <label class="ff w sel"><select name="interest"><option value="" disabled>Select a service area</option><option selected>JCI Accreditation &amp; Readiness</option><option>Clinical Quality Improvement</option><option>Healthcare Epidemiology &amp; Infection Prevention</option><option>Patient Safety &amp; Clinical Governance</option><option>Hospital Commissioning &amp; Operations</option><option>Medical Tourism &amp; International Healthcare</option><option>Healthcare Capacity Building</option><option>Aesthetic Medicine &amp; Plastic Surgery</option><option>Webinars &amp; Seminars</option><option>Corporate Occupational Health</option><option>Other</option></select><span class="fl">Area of interest</span></label>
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
                <div><b class="t">Services</b><a href="#" aria-current="page">JCI Accreditation</a><a href="/services/clinical-quality-improvement/">Clinical Quality</a><a href="/services/epidemiology-infection-prevention/">Infection Prevention</a><a href="/services/patient-safety-clinical-governance/">Patient Safety</a></div>
                <div><b class="t">Contact</b>Florida, United States<br>[PHONE NUMBER]<br>[EMAIL ADDRESS]<br>LinkedIn · X · Facebook [LINKS]</div>
            </div>
            <div class="ft-b"><span>© [YEAR] Radiant Healthcare Consultancy Group. All rights reserved.</span>
                <button type="button" class="top" aria-label="Back to top"><svg class="rg" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24"/></svg><svg class="ico"><use href="#rx-up"/></svg></button></div>
        </div>
    </footer>
</div>
