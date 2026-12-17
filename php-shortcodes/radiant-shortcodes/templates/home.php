<?php
/**
 * Markup for this page. Rendered by the shortcode; CSS and JS load from assets/.
 * $rhx_up = this site's uploads URL, e.g. https://example.com/wp-content/uploads/
 *
 * Notes from the HTML version:
 * v6 (1 Dec 2026): hero slide 1 photo replaced (2026/12/medical-professionals-collaborating-during-meeting-...jpg); Clinical Quality card copy from client write-up, card links to the service page.
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="rhx" id="rhx">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="rx-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
<symbol id="rx-left" viewBox="0 0 24 24"><path d="M19 12H5M11 6l-6 6 6 6"/></symbol>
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
<symbol id="rx-pin" viewBox="0 0 24 24"><path d="M12 21s-7-6.5-7-12a7 7 0 0 1 14 0c0 5.5-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></symbol>
<symbol id="rx-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></symbol>
<symbol id="rx-steps" viewBox="0 0 24 24"><path d="M4 20h5v-5h5v-5h6"/><path d="M16 6l4 4-4 4"/></symbol>
</defs></svg>

    <!-- HEADER -->
    <header class="hx" id="rhx-hd">
        <div class="util">
            <div class="wrap"><span><b>International Healthcare Consulting</b> · Florida, United States</span>
                <div class="u-r"><span>[EMAIL ADDRESS]</span><span>[PHONE NUMBER]</span><a href="#rhx-cta">Schedule a Consultation →</a></div>
            </div>
        </div>
        <div class="bar">
            <div class="wrap">
                <a class="logo" href="#"><img src="<?php echo $rhx_up; ?>2026/11/Radiant-Healthcare-Logo.png" alt="Radiant Healthcare Consultancy Group"></a>
                <button type="button" class="burger" aria-label="Open menu" aria-expanded="false" aria-controls="rhx-nav"><span></span><span></span><span></span></button>
                <nav class="nav" id="rhx-nav">
                    <a href="#">Home</a><a href="#rhx-about">About Us</a>
                    <div class="dd"><button type="button" class="ddb" aria-expanded="false">Services <svg class="ico"><use href="#rx-down"/></svg></button>
                        <div class="mm">
                            <a href="#rhx-services" data-sv="0"><span class="mi"><svg class="ico"><use href="#rx-shield"/></svg></span>JCI Accreditation &amp; Readiness</a>
                            <a href="#rhx-services" data-sv="1"><span class="mi"><svg class="ico"><use href="#rx-chart"/></svg></span>Clinical Quality Improvement</a>
                            <a href="#rhx-services" data-sv="2"><span class="mi"><svg class="ico"><use href="#rx-micro"/></svg></span>Epidemiology &amp; Infection Prevention</a>
                            <a href="#rhx-services" data-sv="3"><span class="mi"><svg class="ico"><use href="#rx-heart"/></svg></span>Patient Safety &amp; Clinical Governance</a>
                            <a href="#rhx-services" data-sv="4"><span class="mi"><svg class="ico"><use href="#rx-build"/></svg></span>Hospital Commissioning &amp; Operations</a>
                            <a href="#rhx-services" data-sv="5"><span class="mi"><svg class="ico"><use href="#rx-globe"/></svg></span>Medical Tourism &amp; International Healthcare</a>
                        </div>
                    </div>
                    <a href="#rhx-serve">Industries</a><a href="#rhx-services" data-sv="5">Medical Tourism</a><a href="#rhx-blogs">Blogs</a><a href="#rhx-contact">Contact</a>
                    <a class="btn hcta" href="#rhx-cta">Schedule a Consultation</a>
                </nav>
            </div>
        </div>
        <div class="prog" aria-hidden="true"></div>
    </header>

    <!-- HERO SLIDER -->
    <section class="hero" id="rhx-hero" aria-roledescription="carousel" aria-label="Radiant Healthcare highlights">
        <div class="wrap hero-in">
            <div class="h-txt" aria-live="polite">
                <div class="slide on" data-i="0">
                    <span class="tag"><i></i>International Healthcare Consulting</span>
                    <h1 class="ht">Transforming Healthcare Through <em>Quality, Safety</em> &amp; Global Standards.</h1>
                    <p class="hp">Empowering hospitals and healthcare organizations to achieve accreditation readiness, strengthen clinical governance, improve patient safety and deliver measurable clinical excellence.</p>
                    <div class="hbtns"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#rhx-services">Explore Our Services</a></div>
                    <div class="ticks"><span><svg class="ico"><use href="#rx-check"/></svg>Accreditation readiness</span><span><svg class="ico"><use href="#rx-check"/></svg>Clinical governance</span><span><svg class="ico"><use href="#rx-check"/></svg>Patient safety</span></div>
                </div>
                <div class="slide" data-i="1" aria-hidden="true">
                    <span class="tag"><i></i>Accreditation Readiness</span>
                    <h2 class="ht">From Gap Assessment to <em>Implementation.</em></h2>
                    <p class="hp">Preparing healthcare organizations for accreditation through gap assessments, readiness planning and quality improvement strategies.</p>
                    <div class="hbtns"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#rhx-services">JCI Accreditation &amp; Readiness</a></div>
                </div>
                <div class="slide" data-i="2" aria-hidden="true">
                    <span class="tag"><i></i>Global Standards</span>
                    <h2 class="ht">Experience That Translates Into <em>Measurable Improvement.</em></h2>
                    <p class="hp">Our consulting approach combines healthcare leadership experience, clinical quality expertise and international healthcare standards to help organizations move beyond compliance toward sustainable performance.</p>
                    <div class="hbtns"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#rhx-approach">Our Approach</a></div>
                </div>
            </div>
            <div class="h-media">
                <div class="h-ring"></div>
                <div class="h-frame">
                    <img class="on" src="<?php echo $rhx_up; ?>2026/12/medical-professionals-collaborating-during-meeting-2026-09-23-16-56-17-utc.jpg" alt="Medical professionals collaborating during a meeting" fetchpriority="high">
                    <img src="<?php echo $rhx_up; ?>2026/11/svc-accreditation-2.jpg" alt="Clinical leaders meeting around a conference table">
                    <img src="<?php echo $rhx_up; ?>2026/11/why-team-discussion.jpg" alt="Medical professionals discussing patient care">
                </div>
                <div class="fcard fc1"><span class="fi"><svg class="ico"><use href="#rx-shield"/></svg></span><span><b>Accreditation readiness</b>From gap assessment to implementation</span></div>
                <div class="fcard fc2"><span class="fi"><svg class="ico"><use href="#rx-globe"/></svg></span><span><b>Global standards</b>Evidence-based frameworks</span></div>
            </div>
        </div>
        <div class="wrap h-ctrl">
            <div class="h-tabs" role="tablist">
                <button type="button" class="h-tab on" role="tab" aria-selected="true" data-go="0"><i></i><b>01</b><span>Quality &amp; Safety</span></button>
                <button type="button" class="h-tab" role="tab" aria-selected="false" data-go="1"><i></i><b>02</b><span>Accreditation Readiness</span></button>
                <button type="button" class="h-tab" role="tab" aria-selected="false" data-go="2"><i></i><b>03</b><span>Global Standards</span></button>
            </div>
            <div class="h-arr"><span class="cnt"><b>01</b> / 03</span>
                <button type="button" class="ar" data-dir="-1" aria-label="Previous slide"><svg class="ico"><use href="#rx-left"/></svg></button>
                <button type="button" class="ar" data-dir="1" aria-label="Next slide"><svg class="ico"><use href="#rx-arrow"/></svg></button></div>
        </div>
    </section>

    <!-- SERVICE AREAS MARQUEE -->
    <div class="mq" aria-label="Service areas">
        <div class="mq-t">
            <span>JCI Accreditation &amp; Readiness</span><span>Clinical Quality Improvement</span><span>Healthcare Epidemiology &amp; Infection Prevention</span><span>Patient Safety &amp; Clinical Governance</span><span>Hospital Commissioning &amp; Operations</span><span>Medical Tourism &amp; International Healthcare</span><span>Healthcare Capacity Building</span><span>Aesthetic Medicine &amp; Plastic Surgery</span><span>Webinars &amp; Seminars</span><span>Corporate Occupational Health</span>
            <span aria-hidden="true">JCI Accreditation &amp; Readiness</span><span aria-hidden="true">Clinical Quality Improvement</span><span aria-hidden="true">Healthcare Epidemiology &amp; Infection Prevention</span><span aria-hidden="true">Patient Safety &amp; Clinical Governance</span>
            <span aria-hidden="true">Hospital Commissioning &amp; Operations</span><span aria-hidden="true">Medical Tourism &amp; International Healthcare</span><span aria-hidden="true">Healthcare Capacity Building</span><span aria-hidden="true">Aesthetic Medicine &amp; Plastic Surgery</span>
            <span aria-hidden="true">Webinars &amp; Seminars</span><span aria-hidden="true">Corporate Occupational Health</span>
        </div>
    </div>

    <!-- STATS -->
    <div class="wrap stats-w">
        <div class="stats">
            <div class="st" data-r="up"><span class="sti"><svg class="ico"><use href="#rx-clock"/></svg></span>
                <div class="n"><span data-count="25">25</span><sup>+</sup></div>
                <p>Years of experience in healthcare leadership</p>
            </div>
            <div class="st" data-r="up" style="--d:.1s"><span class="sti"><svg class="ico"><use href="#rx-layers"/></svg></span>
                <div class="n"><span data-count="10">10</span></div>
                <p>Consulting service areas</p>
            </div>
            <div class="st" data-r="up" style="--d:.2s"><span class="sti"><svg class="ico"><use href="#rx-globe"/></svg></span>
                <div class="n"><span data-count="3">3</span></div>
                <p>Priority markets: USA, GCC &amp; Southeast Asia</p>
            </div>
            <div class="st" data-r="up" style="--d:.3s"><span class="sti"><svg class="ico"><use href="#rx-steps"/></svg></span>
                <div class="n"><span data-count="5">5</span></div>
                <p>Step approach, from assessment to sustained results</p>
            </div>
        </div>
    </div>

    <!-- ABOUT -->
    <section class="sec" id="rhx-about">
        <div class="wrap ab">
            <div class="ab-media">
                <div class="ab-m1" data-r="mask"><img data-px="0.06" src="<?php echo $rhx_up; ?>2026/11/about-clinical-team.jpg" alt="Clinical team reviewing information together" loading="lazy" decoding="async"></div>
                <div class="ab-m2" data-r="zoom" style="--d:.35s"><img data-px="-0.05" src="<?php echo $rhx_up; ?>2026/11/about-quality-review.jpg" alt="Team reviewing performance charts" loading="lazy" decoding="async"></div>
                <div class="ab-badge" data-r="up" style="--d:.5s"><svg class="ico"><use href="#rx-steps"/></svg><span><b>Strategy to delivery</b>Practical implementation</span></div>
            </div>
            <div>
                <span class="eye" data-r="up">Who We Are</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Advancing Healthcare Excellence Through <em>Strategic Consulting</em></h2>
                <p class="words" data-words>Radiant Healthcare Consultancy Group partners with hospitals, healthcare systems, clinics and laboratories to strengthen clinical quality, patient safety, infection prevention and operational performance.</p>
                <p class="sm" data-r="up">Through evidence-based strategies, international standards and practical implementation, we help healthcare organizations build reliable systems that support sustainable improvements in patient care.</p>
                <div class="pillars">
                    <div class="plr" data-r="right"><span class="pi"><svg class="ico"><use href="#rx-award"/></svg></span><b>Clinical Excellence</b><svg class="ico arw"><use href="#rx-arrow"/></svg></div>
                    <div class="plr" data-r="right" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-shield"/></svg></span><b>Patient Safety</b><svg class="ico arw"><use href="#rx-arrow"/></svg></div>
                    <div class="plr" data-r="right" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-globe"/></svg></span><b>International Standards</b><svg class="ico arw"><use href="#rx-arrow"/></svg></div>
                </div>
                <a class="btn" href="#" data-r="up">Learn More About Us <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
        </div>
    </section>

    <!-- SERVICES EXPLORER -->
    <section class="sec svs" id="rhx-services">
        <div class="wrap">
            <div class="sv-hd">
                <div><span class="eye" data-r="up">Our Expertise</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Comprehensive Healthcare <em>Consulting Solutions</em></h2>
                    <p class="lead" data-r="up" style="--d:.16s">Helping healthcare organizations improve performance, strengthen governance and prepare for internationally recognized healthcare standards.</p>
                </div>
                <a class="btn" href="#rhx-cta" data-r="up">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
            <div class="sv">
                <div class="sv-tabs" role="tablist" data-r="left">
                    <span class="sv-ind" aria-hidden="true"></span>
                    <button type="button" class="sv-tab on" role="tab" aria-selected="true" data-t="0"><span class="nm">01</span>JCI Accreditation &amp; Readiness<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="1"><span class="nm">02</span>Clinical Quality Improvement<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="2"><span class="nm">03</span>Healthcare Epidemiology &amp; Infection Prevention<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="3"><span class="nm">04</span>Patient Safety &amp; Clinical Governance<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="4"><span class="nm">05</span>Hospital Commissioning &amp; Operations<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="5"><span class="nm">06</span>Medical Tourism &amp; International Healthcare<svg class="ico"><use href="#rx-arrow"/></svg></button>
                </div>
                <div class="sv-panels" data-r="up" style="--d:.15s">
                    <div class="sv-p on" role="tabpanel">
                        <div class="sv-im"><img src="<?php echo $rhx_up; ?>2026/11/svc-accreditation-2.jpg" alt="Clinical leaders meeting around a conference table" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-shield"/></svg></span>
                            <h3 class="h3">JCI Accreditation &amp; Readiness</h3>
                            <p>Preparing healthcare organizations for accreditation through gap assessments, readiness planning and quality improvement strategies.</p>
                            <div class="acr"><b>Additional Accreditation &amp; Credentials Readiness</b>
                                <div class="acr-ch"><a href="#rhx-accr" data-acr="1">AAA</a><a href="#rhx-accr" data-acr="2">ISO 15189</a><a href="#rhx-accr" data-acr="3">CAP</a><a href="#rhx-accr" data-acr="4">MAGNET</a></div>
                            </div><a class="lnk" href="#rhx-accr" data-acr="0">Explore Accreditation Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="<?php echo $rhx_up; ?>2026/11/svc-clinical-quality.jpg" alt="Medical team collaborating on healthcare data" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-chart"/></svg></span>
                            <h3 class="h3">Clinical Quality Improvement</h3>
                            <p>Data-driven, outcome-focused quality initiatives, with dashboards and KPIs that drive measurable improvement in hospital-acquired conditions, readmissions and patient experience.</p><a class="lnk" href="/services/clinical-quality-improvement/">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="<?php echo $rhx_up; ?>2026/11/svc-infection-prevention.jpg" alt="Infection prevention specialists in protective equipment" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-micro"/></svg></span>
                            <h3 class="h3">Healthcare Epidemiology &amp; Infection Prevention</h3>
                            <p>Developing effective infection prevention programmes, surveillance systems and strategies to reduce healthcare-associated infections.</p><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="<?php echo $rhx_up; ?>2026/11/svc-patient-safety.jpg" alt="Nurse and physician reviewing a patient safety record" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-heart"/></svg></span>
                            <h3 class="h3">Patient Safety &amp; Clinical Governance</h3>
                            <p>Building reliable patient safety systems, strengthening accountability and improving clinical risk management.</p><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="<?php echo $rhx_up; ?>2026/11/svc-commissioning.jpg" alt="Project team reviewing hospital construction plans" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-build"/></svg></span>
                            <h3 class="h3">Hospital Commissioning &amp; Operations</h3>
                            <p>Supporting healthcare organizations in operational readiness, hospital development and clinical process improvement.</p><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="<?php echo $rhx_up; ?>2026/11/svc-medical-tourism.jpg" alt="Modern international hospital concourse" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-globe"/></svg></span>
                            <h3 class="h3">Medical Tourism &amp; International Healthcare</h3>
                            <p>Helping healthcare organizations strengthen international standards, develop institutional capabilities and prepare for international patients.</p><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ACCREDITATION & CREDENTIALS READINESS (tabs) -->
    <section class="sec acc on-dk" id="rhx-accr">
        <div class="wrap">
            <div class="ac-hd">
                <div><span class="eye lt" data-r="up">JCI Accreditation &amp; Readiness</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Additional Accreditation &amp; <em>Credentials Readiness</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Alongside JCI, we help hospitals, laboratories and nursing services prepare for other internationally recognized accreditation and credentialing programs. Select a program to see how we support readiness.</p>
            </div>
            <div class="ac-tabs" role="tablist" aria-label="Accreditation and credentialing programs" data-r="up" style="--d:.2s">
                <button type="button" class="ac-tab on" role="tab" id="rhx-act0" aria-controls="rhx-acp0" aria-selected="true" tabindex="0"><img class="ac-tb" src="<?php echo $rhx_up; ?>2026/11/jci-badge.webp" alt="" aria-hidden="true" loading="lazy" decoding="async"><span class="ac-tt"><b>JCI</b><span>Joint Commission International</span></span></button>
                <button type="button" class="ac-tab" role="tab" id="rhx-act1" aria-controls="rhx-acp1" aria-selected="false" tabindex="-1"><img class="ac-tb" src="<?php echo $rhx_up; ?>2026/11/aaalog.png" alt="" aria-hidden="true" loading="lazy" decoding="async"><span class="ac-tt"><b>AAA</b><span>American Accreditation Association</span></span></button>
                <button type="button" class="ac-tab" role="tab" id="rhx-act2" aria-controls="rhx-acp2" aria-selected="false" tabindex="-1"><img class="ac-tb" src="<?php echo $rhx_up; ?>2026/11/ISO-badge.png" alt="" aria-hidden="true" loading="lazy" decoding="async"><span class="ac-tt"><b>ISO 15189</b><span>Medical Laboratories Assessment</span></span></button>
                <button type="button" class="ac-tab" role="tab" id="rhx-act3" aria-controls="rhx-acp3" aria-selected="false" tabindex="-1"><img class="ac-tb" src="<?php echo $rhx_up; ?>2026/11/Gold-CAP-Accredited-Seal-Emblem.png" alt="" aria-hidden="true" loading="lazy" decoding="async"><span class="ac-tt"><b>CAP</b><span>College of American Pathologists</span></span></button>
                <button type="button" class="ac-tab" role="tab" id="rhx-act4" aria-controls="rhx-acp4" aria-selected="false" tabindex="-1"><img class="ac-tb" src="<?php echo $rhx_up; ?>2026/11/Magnet-badge.png" alt="" aria-hidden="true" loading="lazy" decoding="async"><span class="ac-tt"><b>MAGNET</b><span>Nursing Credentialing Preparation</span></span></button>
            </div>
            <div class="ac-panels" data-r="up" style="--d:.28s">
                <div class="ac-p on" role="tabpanel" id="rhx-acp0" aria-labelledby="rhx-act0">
                    <div class="ac-im"><img src="<?php echo $rhx_up; ?>2026/11/assessment.jpg" alt="Hospital corridor" style="object-position:center" loading="lazy"><span class="ac-bd"><img src="<?php echo $rhx_up; ?>2026/11/jci-badge.webp" alt="JCI badge" loading="lazy"></span></div>
                    <div class="ac-b"><span class="ac-k">01 / 05 · Readiness program</span>
                        <h3 class="h3">Joint Commission International (JCI) Accreditation</h3>
                        <p>Readiness support for hospitals and healthcare organizations preparing for JCI accreditation, aligning clinical and management systems with international standards for quality and patient safety.</p><b class="ac-st">Readiness support includes</b>
                        <ul>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Gap assessment against current JCI standards</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>International Patient Safety Goals implementation</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Policy, plan and document readiness review</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Mock tracers and staff survey preparation</li>
                        </ul><a class="btn" href="#rhx-cta">Discuss JCI Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                </div>
                <div class="ac-p" role="tabpanel" id="rhx-acp1" aria-labelledby="rhx-act1">
                    <div class="ac-im"><img src="<?php echo $rhx_up; ?>2026/11/inspection.jpg" alt="Prepared operating room in a surgical center" style="object-position:center" loading="lazy"><span class="ac-bd"><img src="<?php echo $rhx_up; ?>2026/11/aaalog.png" alt="AAA badge" loading="lazy"></span></div>
                    <div class="ac-b"><span class="ac-k">02 / 05 · Readiness program</span>
                        <h3 class="h3">American Accreditation Association (AAA)</h3>
                        <p>Preparation support for healthcare facilities pursuing accreditation through the American Accreditation Association, from understanding requirements to survey-ready processes.</p><b class="ac-st">Readiness support includes</b>
                        <ul>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Requirements and eligibility review</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Gap analysis and corrective action planning</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Policies, credentialing files and records readiness</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Pre-survey walkthrough and team briefing</li>
                        </ul><a class="btn" href="#rhx-cta">Discuss AAA Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                </div>
                <div class="ac-p" role="tabpanel" id="rhx-acp2" aria-labelledby="rhx-act2">
                    <div class="ac-im"><img src="<?php echo $rhx_up; ?>2026/11/report-assess.jpg" alt="Laboratory scientist at work" style="object-position:30% center" loading="lazy"><span class="ac-bd"><img src="<?php echo $rhx_up; ?>2026/11/ISO-badge.png" alt="ISO 15189 badge" loading="lazy"></span></div>
                    <div class="ac-b"><span class="ac-k">03 / 05 · Readiness program</span>
                        <h3 class="h3">ISO 15189: Medical Laboratories Assessment</h3>
                        <p>Support for medical laboratories working toward ISO 15189, the international standard for quality and competence in medical laboratories.</p><b class="ac-st">Readiness support includes</b>
                        <ul>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Quality management system gap assessment</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Method verification and validation documentation</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Internal audit and management review preparation</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Staff competence and training records</li>
                        </ul><a class="btn" href="#rhx-cta">Discuss ISO 15189 Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                </div>
                <div class="ac-p" role="tabpanel" id="rhx-acp3" aria-labelledby="rhx-act3">
                    <div class="ac-im"><img src="<?php echo $rhx_up; ?>2026/11/lab-testing.jpg" alt="Laboratory testing workstation" style="object-position:85% center" loading="lazy"><span class="ac-bd"><img src="<?php echo $rhx_up; ?>2026/11/Gold-CAP-Accredited-Seal-Emblem.png" alt="CAP badge" loading="lazy"></span></div>
                    <div class="ac-b"><span class="ac-k">04 / 05 · Readiness program</span>
                        <h3 class="h3">College of American Pathologists (CAP)</h3>
                        <p>Readiness support for laboratories preparing for CAP accreditation inspections, aligning day-to-day practice with CAP checklist requirements.</p><b class="ac-st">Readiness support includes</b>
                        <ul>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Checklist-based readiness assessment</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Proficiency testing and quality control review</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Document control and record readiness</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Mock inspection and corrective action follow-up</li>
                        </ul><a class="btn" href="#rhx-cta">Discuss CAP Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                </div>
                <div class="ac-p" role="tabpanel" id="rhx-acp4" aria-labelledby="rhx-act4">
                    <div class="ac-im"><img src="<?php echo $rhx_up; ?>2026/11/nurse-roam.jpg" alt="Nurse and physician reviewing a record together" style="object-position:center" loading="lazy"><span class="ac-bd"><img src="<?php echo $rhx_up; ?>2026/11/Magnet-badge.png" alt="MAGNET badge" loading="lazy"></span></div>
                    <div class="ac-b"><span class="ac-k">05 / 05 · Readiness program</span>
                        <h3 class="h3">MAGNET: Nursing Credentialing Preparation</h3>
                        <p>Preparation support for organizations pursuing Magnet Recognition for nursing excellence, awarded by the American Nurses Credentialing Center (ANCC).</p><b class="ac-st">Readiness support includes</b>
                        <ul>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Organizational readiness and gap assessment</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Nursing quality and outcome data structure</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Shared governance and professional practice model</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Evidence and documentation preparation</li>
                        </ul><a class="btn" href="#rhx-cta">Discuss MAGNET Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                </div>
            </div>
            <p class="ac-note">Radiant Healthcare Consultancy Group provides independent readiness and preparation support. Accreditation and recognition decisions are made solely by each accrediting organization.</p>
        </div>
    </section>

    <!-- WHO WE WORK WITH -->
    <section class="sec" id="rhx-serve">
        <div class="wrap">
            <div class="ww-hd">
                <div><span class="eye" data-r="up">Who We Work With</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Supporting Healthcare Organizations <em>Across the Industry</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">From established healthcare systems to emerging medical institutions, we support organizations seeking stronger governance, improved quality and internationally aligned healthcare practices.</p>
            </div>
            <div class="ex">
                <a class="ex-p on" href="#" data-r="up"><img src="<?php echo $rhx_up; ?>2026/11/serve-hospitals.jpg" alt="Hospital corridor" loading="lazy" decoding="async"><span class="ex-c"><span><span class="k">01</span><b>Hospitals &amp; Healthcare Systems</b></span><span class="go"><svg class="ico"><use href="#rx-arrow"/></svg></span></span>
                </a>
                <a class="ex-p" href="#" data-r="up" style="--d:.1s"><img src="<?php echo $rhx_up; ?>2026/11/serve-surgical-centers.jpg" alt="Operating room in a surgical center" loading="lazy" decoding="async"><span class="ex-c"><span><span class="k">02</span><b>Clinics &amp; Surgical Centers</b></span>
                    <span class="go"><svg class="ico"><use href="#rx-arrow"/></svg></span>
                    </span>
                </a>
                <a class="ex-p" href="#" data-r="up" style="--d:.2s"><img src="<?php echo $rhx_up; ?>2026/11/serve-laboratories.jpg" alt="Laboratory scientist at work" loading="lazy" decoding="async"><span class="ex-c"><span><span class="k">03</span><b>Medical Laboratories</b></span><span class="go"><svg class="ico"><use href="#rx-arrow"/></svg></span></span>
                </a>
                <a class="ex-p" href="#" data-r="up" style="--d:.3s"><img src="<?php echo $rhx_up; ?>2026/11/serve-investors.jpg" alt="Executives reviewing development plans" loading="lazy" decoding="async"><span class="ex-c"><span><span class="k">04</span><b>Healthcare Investors &amp; Institutions</b></span>
                    <span class="go"><svg class="ico"><use href="#rx-arrow"/></svg></span>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <!-- WHY RADIANT -->
    <section class="sec why on-dk">
        <div class="wrap why-g">
            <div class="why-im" data-r="maskup"><img data-px="0.07" src="<?php echo $rhx_up; ?>2026/11/why-team-discussion.jpg" alt="Medical professionals discussing patient care" loading="lazy" decoding="async"></div>
            <div>
                <span class="eye lt" data-r="up">Why Radiant Healthcare</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Experience That Translates Into <em>Measurable Healthcare Improvement</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Our consulting approach combines healthcare leadership experience, clinical quality expertise and international healthcare standards to help organizations move beyond compliance toward sustainable performance.</p>
                <div class="wf">
                    <div class="wfi" data-r="up"><span class="wi"><svg class="ico"><use href="#rx-users"/></svg></span><b>Healthcare Leadership Experience</b></div>
                    <div class="wfi" data-r="up" style="--d:.1s"><span class="wi"><svg class="ico"><use href="#rx-award"/></svg></span><b>Accreditation &amp; Quality Expertise</b></div>
                    <div class="wfi" data-r="up" style="--d:.2s"><span class="wi"><svg class="ico"><use href="#rx-chart"/></svg></span><b>Evidence-Based Improvement</b></div>
                    <div class="wfi" data-r="up" style="--d:.3s"><span class="wi"><svg class="ico"><use href="#rx-heart"/></svg></span><b>Sustainable Clinical Governance</b></div>
                </div>
            </div>
        </div>
    </section>

    <!-- LEADERSHIP -->
    <section class="sec" id="rhx-leader">
        <div class="wrap ld">
            <div>
                <span class="eye" data-r="up">Meet Our Leadership</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Healthcare Leadership With a <em>Global Perspective</em></h2>
                <div class="ld-name" data-r="left" style="--d:.16s"><b>Dr. Ashraf Khan, MD, MPH, MBA</b><em>Executive Leadership. Physician, Healthcare Epidemiologist</em></div>
                <p class="big" data-r="up">Physician, healthcare epidemiologist and healthcare executive with over 25 years of experience in clinical quality, patient safety, infection prevention, preventive medicine and healthcare transformation.</p>
                <p data-r="up" style="--d:.08s">As CEO of Radiant Healthcare Consultancy Group, Dr. Ashraf Khan focuses on helping healthcare organizations strengthen clinical governance, improve patient outcomes and develop sustainable high-reliability systems.</p>
                <div class="creds" data-r="up" style="--d:.12s;margin:8px 0 30px"><span>MD</span><span>MPH</span><span>MBA</span></div>
                <a class="btn" href="#rhx-cta" data-r="up">Learn More About Our Leadership <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
            <div class="ld-ph" data-r="zoom" id="rhx-ldph">
                <div class="ld-fr"></div>
                <div class="ld-im"><img src="<?php echo $rhx_up; ?>2026/11/a4ac0c6fb8cc361e14aec0b8831329b6.png" alt="Dr. Ashraf Khan" loading="lazy" decoding="async"></div>
                <div class="ld-tag"><b>Dr. Ashraf Khan, MD, MPH, MBA</b>Founder &amp; CEO</div>
            </div>
        </div>
    </section>

    <!-- ADVISORY FACULTY -->
    <section class="sec fac" id="rhx-faculty">
        <div class="wrap">
            <div style="max-width:780px"><span class="eye" data-r="up">Advisory Faculty</span>
                <h2 class="h2" data-r="up" style="--d:.08s">International Clinical &amp; Accreditation <em>Advisory Faculty</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Our advisory faculty brings specialist expertise across clinical quality, accreditation and healthcare operations, organized by specialty.</p>
            </div>
            <div class="fac-g">
                <div class="fbox" data-r="up">
                    <h3 class="h3">By specialty</h3>
                    <p class="sub">Hover a specialty to highlight it</p>
                    <ul class="chips" data-chips>
                        <li>Accreditation and clinical governance</li>
                        <li>Infection prevention and epidemiology</li>
                        <li>Nursing quality</li>
                        <li>CSSD and operating-room management</li>
                        <li>Medication management and antimicrobial stewardship</li>
                        <li>Laboratory management, CAP and ISO 15189</li>
                        <li>Supply chain</li>
                        <li>Aesthetic medicine and plastic-surgery safety</li>
                        <li>Medical tourism</li>
                        <li>Healthcare leadership</li>
                    </ul>
                </div>
                <div class="fbox" data-r="up" style="--d:.12s">
                    <h3 class="h3">Faculty expertise</h3>
                    <p class="sub">Specialist areas and the countries our faculty represent</p>
                    <div class="flt" role="group" aria-label="Filter by country">
                        <button type="button" class="fb on" data-c="all">All</button><button type="button" class="fb" data-c="USA">USA</button><button type="button" class="fb" data-c="Australia">Australia</button><button type="button" class="fb" data-c="Philippines">Philippines</button>
                        <button type="button" class="fb" data-c="Saudi Arabia">Saudi Arabia</button><button type="button" class="fb" data-c="UAE">UAE</button>
                    </div>
                    <ul class="fx">
                        <li data-c="USA"><span>Accreditation / Quality / Infection Prevention</span><i>USA</i></li>
                        <li data-c="Australia"><span>CSSD / Operating Room Management</span><i>Australia</i></li>
                        <li data-c="USA"><span>Supply Chain / Quality</span><i>USA</i></li>
                        <li data-c="Philippines|USA"><span>Medication Management / Pharmacy</span><i>Philippines · USA</i></li>
                        <li data-c="Saudi Arabia|USA"><span>Nursing / Clinical Operations</span><i>Saudi Arabia · USA</i></li>
                        <li data-c="UAE|USA"><span>Laboratory Quality / ISO 15189</span><i>UAE · USA</i></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- APPROACH -->
    <section class="sec" id="rhx-approach">
        <div class="wrap">
            <div class="ap-hd"><span class="eye" data-r="up">Our Approach</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Building Healthcare Systems That Deliver <em>Sustainable Results</em></h2>
            </div>
            <div class="ap" id="rhx-ap">
                <div class="ap-line">
                    <div class="ap-fill"></div>
                </div>
                <div class="ap-s">
                    <div class="ap-dot">01</div>
                    <h3 class="h3">Assess</h3>
                    <p>Evaluate current clinical systems, operational processes and accreditation readiness.</p>
                </div>
                <div class="ap-s">
                    <div class="ap-dot">02</div>
                    <h3 class="h3">Strategize</h3>
                    <p>Develop practical improvement plans aligned with organizational goals.</p>
                </div>
                <div class="ap-s">
                    <div class="ap-dot">03</div>
                    <h3 class="h3">Implement</h3>
                    <p>Support clinical teams in implementing quality, governance and patient safety initiatives.</p>
                </div>
                <div class="ap-s">
                    <div class="ap-dot">04</div>
                    <h3 class="h3">Measure</h3>
                    <p>Monitor performance through relevant indicators, audits and measurable outcomes.</p>
                </div>
                <div class="ap-s">
                    <div class="ap-dot">05</div>
                    <h3 class="h3">Sustain</h3>
                    <p>Strengthen organizational capabilities and embed continuous improvement.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- GLOBAL MARKETS -->
    <section class="sec gm on-dk">
        <div class="wrap">
            <div class="gm-hd">
                <div><span class="eye lt" data-r="up">International Reach</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Supporting Healthcare Excellence <em>Across Global Markets</em></h2>
                </div>
            </div>
            <div class="gm-g">
                <div class="gmc" data-r="up"><span class="no">01</span><span class="pin"><svg class="ico"><use href="#rx-pin"/></svg></span>
                    <h3 class="h3">United States</h3>
                    <p>Supporting healthcare organizations with clinical quality, patient safety, operational performance and relevant accreditation readiness.</p>
                </div>
                <div class="gmc" data-r="up" style="--d:.12s"><span class="no">02</span><span class="pin"><svg class="ico"><use href="#rx-pin"/></svg></span>
                    <h3 class="h3">GCC Countries</h3>
                    <p>Helping healthcare institutions strengthen clinical governance, international accreditation readiness and healthcare development.</p>
                </div>
                <div class="gmc" data-r="up" style="--d:.24s"><span class="no">03</span><span class="pin"><svg class="ico"><use href="#rx-pin"/></svg></span>
                    <h3 class="h3">Southeast Asia</h3>
                    <p>Supporting healthcare capacity building, international standards and medical tourism readiness.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BLOGS -->
    <section class="sec" id="rhx-blogs">
        <div class="wrap">
            <div class="bl-hd">
                <div style="max-width:760px"><span class="eye" data-r="up">Dr. Ashraf Khan – Blogs</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Perspectives on Healthcare Quality, Safety &amp; <em>Transformation</em></h2>
                    <p class="lead" data-r="up" style="--d:.16s">Articles by Dr. Ashraf Khan, MD, MPH, MBA, on accreditation, clinical quality, patient safety and international healthcare development.</p>
                </div>
                <a class="btn ol" href="#" data-r="up">View All Blogs <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
            <div class="bl-top">
                <a class="feat" href="#" data-r="up">
                    <span class="im"><span class="badge">Featured</span><img src="<?php echo $rhx_up; ?>2026/11/longevity.jpg" alt="Longevity and wellness: global insurance coverage" loading="lazy" decoding="async"></span>
                    <span class="tx"><span class="lc">Longevity &amp; Wellness</span><span class="mt">October 14, 2026 · 4 min read</span>
                    <h3 class="h3">Longevity Medicine and Wellness: Are Global Insurers Considering Coverage?</h3>
                    <p>Insurers are already participating in selected areas, but comprehensive coverage for longevity medicine remains an emerging proposition. The key question is which interventions can demonstrate meaningful clinical benefit and justify
                        their cost.
                    </p><span class="lnk">Read Article <svg class="ico"><use href="#rx-arrow"/></svg></span></span>
                </a>
                <div class="bl-list" data-r="up" style="--d:.1s">
                    <h3 class="bl-t">Latest articles</h3>
                    <a class="br" href="#"><span class="im"><img src="<?php echo $rhx_up; ?>2026/11/eras.jpg" alt="Surgical team in an operating room" loading="lazy"></span><span class="tx"><span class="lc">Clinical Quality</span><h3 class="h3">Healthcare Epidemiology &amp; Clinical Quality: ERAS – Enhanced Recovery After Surgery</h3><span class="mt">October 8, 2026 · 2 min read</span></span></a>
                    <a class="br" href="#"><span class="im"><img src="<?php echo $rhx_up; ?>2026/11/accreditation.jpg" alt="Accreditation role in medical tourism" loading="lazy"></span><span class="tx"><span class="lc">Accreditation</span><h3 class="h3">Accreditation: A Strategic Priority for Healthcare Organizations Pursuing International Patients</h3><span class="mt">August 27, 2026 · 3 min read</span></span></a>
                    <a class="br" href="#"><span class="im"><img src="<?php echo $rhx_up; ?>2026/11/capacity-building.jpg" alt="Clinical staff in a hospital corridor" loading="lazy"></span><span class="tx"><span class="lc">Capacity Building</span><h3 class="h3">International Healthcare Capacity Building &amp; Medical Tourism Readiness Program</h3><span class="mt">August 27, 2026 · 1 min read</span></span></a>
                </div>
            </div>
            <h3 class="bl-t bl-t2" data-r="up">More from the blog</h3>
            <div class="bl-grid">
                <a class="bc" href="#" data-r="up" style="--d:0.00s"><span class="im"><img src="<?php echo $rhx_up; ?>2026/11/medical-tourism-success.jpg" alt="Success of medical tourism in South and West Asia" loading="lazy"></span><span class="tx"><span class="lc">Medical Tourism</span><span class="mt">July 7, 2026 · 3 min read</span><h3 class="h3">Medical Tourism – Success in Clinical Quality, Patient Safety &amp; International Standards</h3><span class="lnk">Read Article <svg class="ico"><use href="#rx-arrow"/></svg></span></span></a>
                <a class="bc" href="#" data-r="up" style="--d:0.08s"><span class="im"><img src="<?php echo $rhx_up; ?>2026/11/quality-culture.jpg" alt="Embedding a global quality culture" loading="lazy"></span><span class="tx"><span class="lc">Quality Culture</span><span class="mt">October 19, 2025 · 3 min read</span><h3 class="h3">Embedding a Global Quality Culture: The Pathway to Patient-Centered Excellence</h3><span class="lnk">Read Article <svg class="ico"><use href="#rx-arrow"/></svg></span></span></a>
                <a class="bc" href="#" data-r="up" style="--d:0.16s"><span class="im"><img src="<?php echo $rhx_up; ?>2026/11/international-hospital.jpg" alt="Hospital emergency department" loading="lazy"></span><span class="tx"><span class="lc">International Hospitals</span><span class="mt">September 7, 2025 · 1 min read</span><h3 class="h3">Defining the International Hospital in Emerging Markets: Global Standards, Local Realities</h3><span class="lnk">Read Article <svg class="ico"><use href="#rx-arrow"/></svg></span></span></a>
                <a class="bc" href="#" data-r="up" style="--d:0.24s"><span class="im"><img src="<?php echo $rhx_up; ?>2026/11/value-based-care.jpg" alt="Stethoscope and coins representing value-based care" loading="lazy"></span><span class="tx"><span class="lc">Value-Based Care</span><span class="mt">April 15, 2024 · 4 min read</span><h3 class="h3">Clinical Care Coordination by Value-Based and Patient Centered Care Models</h3><span class="lnk">Read Article <svg class="ico"><use href="#rx-arrow"/></svg></span></span></a>
            </div>
        </div>
    </section>

    <!-- CTA + FORM -->
    <section class="sec cta on-dk" id="rhx-cta">
        <div class="wrap cta-g">
            <div>
                <span class="eye lt" data-r="up">Schedule a Consultation</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Ready to Advance the <em>Quality</em> of Your Healthcare Organization?</h2>
                <p class="lead" data-r="up" style="--d:.16s">Connect with Radiant Healthcare Consultancy Group to discuss your accreditation readiness, clinical quality, patient safety and healthcare transformation goals.</p>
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
                    <label class="ff w sel"><select name="interest"><option value="" selected disabled>Select a service area</option><option>JCI Accreditation &amp; Readiness</option><option>Clinical Quality Improvement</option><option>Healthcare Epidemiology &amp; Infection Prevention</option><option>Patient Safety &amp; Clinical Governance</option><option>Hospital Commissioning &amp; Operations</option><option>Medical Tourism &amp; International Healthcare</option><option>Healthcare Capacity Building</option><option>Aesthetic Medicine &amp; Plastic Surgery</option><option>Webinars &amp; Seminars</option><option>Corporate Occupational Health</option><option>Other</option></select><span class="fl">Area of interest</span></label>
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
                <div><b class="t">Quick Links</b><a href="#">Home</a><a href="#rhx-about">About Us</a><a href="#rhx-serve">Industries</a><a href="#rhx-blogs">Blogs</a></div>
                <div><b class="t">Services</b><a href="#rhx-services" data-sv="0">JCI Accreditation</a><a href="#rhx-services" data-sv="1">Clinical Quality</a><a href="#rhx-services" data-sv="2">Infection Prevention</a><a href="#rhx-services" data-sv="3">Patient Safety</a></div>
                <div><b class="t">Contact</b>Florida, United States<br>[PHONE NUMBER]<br>[EMAIL ADDRESS]<br>LinkedIn · X · Facebook [LINKS]</div>
            </div>
            <div class="ft-b"><span>© [YEAR] Radiant Healthcare Consultancy Group. All rights reserved.</span>
                <button type="button" class="top" aria-label="Back to top"><svg class="rg" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24"/></svg><svg class="ico"><use href="#rx-up"/></svg></button></div>
        </div>
    </footer>
</div>
