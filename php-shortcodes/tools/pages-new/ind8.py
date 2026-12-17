# -*- coding: utf-8 -*-
"""Eight industry pages (children of /industries/). Built on the service-page base (CQI v4 CSS/JS) like the Industries page.
Copy is PLACEHOLDER until the client sends details. No invented stats, clients, testimonials or credentials.
Photos: stock only (no client photos), 3 per page, none repeated across the 8 pages, none taken from the
Industries, Medical Tourism (top-level) or homepage. Two (44, 85 in the review sheet) are used nowhere else on the site."""
import json, html as H
from content import CK, AR, ico, subnav, journey, selfcheck, faq

UP = 'https://dev2.radconsultgrp.com/wp-content/uploads/'

# service id -> (url, icon, name, one line)
SV = {
    '01': ('/services/jci-accreditation-readiness/', 'shield', 'JCI Accreditation &amp; Readiness', 'Gap assessment, mock surveys and survey-day support for international organizations seeking JCI accreditation.'),
    '02': ('/services/clinical-quality-improvement/', 'chart', 'Clinical Quality Improvement', 'Data-driven quality programs, dashboards and measurable improvement.'),
    '03': ('/services/epidemiology-infection-prevention/', 'micro', 'Epidemiology &amp; Infection Prevention', 'Surveillance systems and programs to reduce healthcare-associated infections.'),
    '04': ('/services/patient-safety-clinical-governance/', 'heart', 'Patient Safety &amp; Clinical Governance', 'Reliable safety systems, accountability and clinical risk management.'),
    '05': ('/services/hospital-commissioning-operations/', 'build', 'Hospital Commissioning &amp; Operations', 'A 14-phase road map from governance to a safe operational launch.'),
    '06': ('/services/medical-tourism/', 'globe', 'Medical Tourism &amp; International Healthcare', 'International patient programs built on quality, safety and trust.'),
    '07': ('/services/healthcare-capacity-building/', 'users', 'Healthcare Capacity Building', 'Training and development that builds lasting skills in your teams.'),
    '08': ('/services/aesthetic-medicine-plastic-surgery/', 'spark', 'Aesthetic Medicine &amp; Plastic Surgery', 'Business development and accreditation readiness for aesthetic practices.'),
    '09': ('/services/webinars-seminars/', 'screen', 'Webinars &amp; Seminars', 'Live and on-demand education for clinical and leadership teams.'),
    '10': ('/services/occupational-medicine-employee-health/', 'brief', 'Occupational Medicine &amp; Employee Health', 'Occupational health, IIPP and workers’ compensation program support.'),
}


def img(n, y, f, alt):
    return (f'{UP}2026/{y}/{f}', alt)


IND = [
    dict(slug='hospitals-healthcare-systems-industry', name='Hospitals &amp; Healthcare Systems', short='Hospitals', icon='build',
         line='Quality, safety and readiness across departments and sites.',
         imgs=[img(112, 11, 'woman-in-wheelchair-with-medical-staff-in-hospital-2026-09-24-10-53-25-utc.jpg', 'Staff accompanying a patient in a wheelchair along a hospital corridor'),
               img(36, 12, 'hospital-beds-lined-up-in-empty-ward-2026-09-23-03-47-13-utc.jpg', 'Hospital ward with beds lined up'),
               img(59, 12, 'medical-professionals-reviewing-chart-in-hospital-2026-09-24-16-06-17-utc.jpg', 'Clinical team reviewing a patient chart')],
         h1='Stronger Quality and Safety for <em>Hospitals &amp; Health Systems</em>',
         hp='We help acute care hospitals and multi-site health systems raise clinical quality, protect patients and prepare for national and international standards, with programs your teams can sustain.',
         ticks=['Accreditation readiness', 'Quality and patient safety', 'Infection prevention'],
         fc=('shield', 'Organization-wide', 'From the board room to the bedside'),
         ov=dict(h2='Consistent, Reliable Care <em>Across Every Department</em>',
                 lead='Hospitals carry the most complex mix of clinical risk, regulation and stakeholder expectations in healthcare.',
                 sm='We work alongside leadership, quality and clinical teams to build systems that make care safer and more consistent, and to keep your organization ready for survey every day, not only in the months before one.',
                 q=('Built to last', 'Systems and skills that stay after the engagement ends.'),
                 pts=[('target', 'Clear priorities', 'A structured view of where quality and safety risks sit today.'),
                      ('layers', 'One joined-up program', 'Quality, safety, infection prevention and readiness working together.'),
                      ('users', 'Teams that own it', 'Leaders and frontline staff trained to keep improving.')]),
         pr=dict(h2='Where Hospitals Most Often <em>Ask for Support</em>',
                 lead='Every hospital is different. These are the areas leaders most often want to strengthen. Choose one to see how we typically help.',
                 tabs=[('Accreditation &amp; Survey Readiness', 'Readiness', 'Prepare for national accreditation and regulatory surveys in the US, and for JCI accreditation for international organizations, with a clear plan and no last-minute rush.',
                        ['Gap assessment against the relevant standards', 'Patient tracers and mock surveys', 'Corrective action plans with owners and deadlines', 'Survey-day preparation for leaders and staff'], ['01', '02']),
                       ('Clinical Quality &amp; Performance', 'Quality', 'Turn data into improvement with a focused set of indicators, a regular review cycle and structured improvement projects.',
                        ['Quality indicator set and dashboards', 'Quality committee structure and reporting', 'Improvement methods such as PDCA and Lean', 'Patient experience measurement'], ['02']),
                       ('Patient Safety &amp; Governance', 'Safety', 'Build clear accountability and reliable safety systems so the organization learns from every incident and near miss.',
                        ['Incident reporting and learning systems', 'Root cause analysis and action follow-up', 'Clinical governance and committee structures', 'High-risk process reviews'], ['04']),
                       ('Infection Prevention', 'IPC', 'Reduce healthcare-associated infections with strong surveillance, practical prevention bundles and outbreak readiness.',
                        ['Surveillance design and reporting', 'Prevention bundles and audits', 'Environmental and sterilization reviews', 'Outbreak preparedness plans'], ['03']),
                       ('Leadership &amp; Workforce Capability', 'People', 'Equip leaders and frontline teams with the skills to run quality and safety programs on their own.',
                        ['Leadership coaching for quality and safety', 'Frontline training and competency programs', 'Quality and IPC champion networks', 'Webinars and seminars for wider teams'], ['07', '09'])]),
         ck=dict(eye='Quick Readiness Check', h2='How Ready Is <em>Your Hospital?</em>',
                 items=[('Clear quality priorities', 'Leadership has agreed a short list of quality and safety priorities.'),
                        ('Indicators reviewed regularly', 'Key quality indicators are reviewed on a set cycle and acted on.'),
                        ('Incidents lead to learning', 'Incidents are reported, analysed and turned into action.'),
                        ('Active IPC surveillance', 'Healthcare-associated infections are tracked and reported.'),
                        ('Standards are mapped', 'You know which accreditation or regulatory standards apply and where the gaps are.'),
                        ('Staff trained and engaged', 'Frontline teams know their role in quality and safety.')],
                 btn='Discuss Your Results'),
         svc=['01', '02', '04', '03', '05', '07'],
         ap='Every hospital engagement follows the same disciplined approach, scaled to the size of your organization and the number of sites.',
         faq=[('Do you work with single hospitals as well as health systems?', 'Yes. We support single hospitals and multi-site health systems. For systems, we can help align quality and safety programs across sites while respecting local differences.'),
              ('Can you help us prepare for an upcoming survey?', 'Yes. We typically start with a gap assessment, then support corrective action, tracers and mock surveys. The earlier we start, the more of the work your own teams can lead.'),
              ('Do you replace our quality team?', 'No. We work alongside your quality, safety and clinical teams and build their capability, so improvements continue after the engagement.'),
              ('Is JCI relevant for US hospitals?', 'JCI accreditation is for organizations outside the United States. For US hospitals we focus on the national accreditation and regulatory requirements that apply to you.')],
         cta=('Strengthen Quality Across <em>Your Hospital</em>', 'hospital’s quality and safety goals')),

    dict(slug='clinics-surgical-centers-industry', name='Clinics &amp; Surgical Centers', short='Clinics', icon='clinic',
         line='Safe, reliable processes for outpatient and ambulatory care.',
         imgs=[img(73, 12, 'operating-room-with-medical-equipment-and-bright-l-2026-09-23-01-27-17-utc.jpg', 'Operating room with surgical equipment'),
               img(7, 12, 'caring-doctor-consults-patient-in-bright-office-2026-09-25-01-31-58-utc.jpg', 'Doctor consulting with a patient in a clinic office'),
               img(65, 12, 'medical-staff-and-patients-in-hospital-waiting-roo-2026-09-23-19-36-33-utc.jpg', 'Patients and staff in a clinic waiting area')],
         h1='Safe, Reliable Care for <em>Clinics &amp; Surgical Centers</em>',
         hp='Outpatient clinics, specialty centers and ambulatory surgical facilities need the same safety and quality foundations as hospitals, right-sized for a smaller team. We help you build them.',
         ticks=['Right-sized systems', 'Procedure safety', 'Licensing and accreditation readiness'],
         fc=('clinic', 'Built for your size', 'Practical systems for lean teams'),
         ov=dict(h2='Hospital-Grade Safety, <em>Clinic-Sized Systems</em>',
                 lead='Smaller teams wear many hats, so quality and safety systems have to be simple, clear and easy to keep up.',
                 sm='We help clinics and surgical centers put the right policies, checklists and training in place, focus on the risks that matter most for your procedures, and prepare with confidence for licensing and accreditation reviews.',
                 q=('Practical by design', 'Policies and checklists your team will actually use.'),
                 pts=[('doc', 'Clear policies and checklists', 'Right-sized documents that match how you work.'),
                      ('shield', 'Procedure safety', 'Infection control, sterilization and consent done well.'),
                      ('award', 'Review readiness', 'Prepared for licensing and accreditation reviews.')]),
         pr=dict(h2='Where Clinics Most Often <em>Ask for Support</em>',
                 lead='Choose an area to see how we typically help outpatient and surgical teams.',
                 tabs=[('Procedure &amp; Surgical Safety', 'Safety', 'Make every procedure safer with clear protocols, checklists and a culture where staff speak up.',
                        ['Surgical safety checklists and time-outs', 'Sedation and procedure protocols', 'Incident reporting and learning', 'Emergency response readiness'], ['04']),
                       ('Infection Control &amp; Sterilization', 'IPC', 'Protect patients with sound infection prevention, cleaning and instrument reprocessing practices.',
                        ['Sterilization and reprocessing reviews', 'Hand hygiene and environmental cleaning audits', 'Infection prevention policies', 'Staff training and competency checks'], ['03']),
                       ('Credentialing, Consent &amp; Records', 'Governance', 'Get the governance basics right: who can do what, informed consent and complete documentation.',
                        ['Credentialing and privileging processes', 'Informed consent practice', 'Documentation and record audits', 'Clinical governance structure'], ['04']),
                       ('Patient Experience &amp; Quality', 'Quality', 'Measure what matters to patients and use it to improve service and outcomes.',
                        ['Patient experience measurement', 'A small, focused set of quality indicators', 'Simple improvement cycles', 'Complaint handling and learning'], ['02']),
                       ('Licensing &amp; Accreditation Reviews', 'Readiness', 'Prepare for licensing inspections and accreditation reviews with a clear gap assessment and plan.',
                        ['Gap assessment against the relevant standards', 'Policy and document review', 'Mock reviews and tracers', 'Corrective action plans'], ['02', '04'])]),
         ck=dict(eye='Quick Readiness Check', h2='How Ready Is <em>Your Clinic?</em>',
                 items=[('Up-to-date policies', 'Core policies and procedures are current and easy to find.'),
                        ('Safety checklists in use', 'Procedure and surgical checklists are used every time.'),
                        ('Sterilization is audited', 'Instrument reprocessing is checked and documented.'),
                        ('Staff are credentialed', 'Credentials and privileges are verified and on file.'),
                        ('Patients are heard', 'Patient feedback is collected and acted on.'),
                        ('Ready for review', 'You know which licensing or accreditation standards apply.')],
                 btn='Discuss Your Results'),
         svc=['04', '03', '02', '07'],
         ap='Every engagement follows the same disciplined approach, kept lean and practical for clinic and surgical center teams.',
         faq=[('Are your services suitable for a small clinic?', 'Yes. We scale the work to the size of your team and focus on the risks that matter most for your services.'),
              ('Do you support ambulatory surgical centers?', 'Yes. We support procedure and surgical safety, infection control, sterilization, credentialing and readiness for reviews.'),
              ('Can you write our policies and procedures?', 'We can develop or review policies and procedures with your team, so they reflect how you actually work and staff can follow them.'),
              ('How long does an engagement take?', 'It depends on your goals. Many clinics start with a focused assessment and a short improvement plan, then decide on next steps.')],
         cta=('Build Safer Systems for <em>Your Clinic</em>', 'clinic’s quality and safety goals')),

    dict(slug='medical-laboratories-industry', name='Medical Laboratories', short='Laboratories', icon='lab',
         line='Quality management and laboratory accreditation readiness.',
         imgs=[img(43, 12, 'man-in-scrubs-holding-equipment-in-lab-2026-09-23-22-10-13-utc.jpg', 'Laboratory staff working with equipment'),
               img(82, 12, 'scientist-in-blue-ppe-writing-notes-in-modern-labo-2026-11-26-20-18-12-utc.jpg', 'Laboratory scientist in protective equipment recording results'),
               img(25, 12, 'focused-female-scientist-writing-notes-in-high-tec-2026-11-09-16-25-08-utc.jpg', 'Scientist documenting work in a modern laboratory')],
         h1='Quality Systems and Accreditation Readiness for <em>Medical Laboratories</em>',
         hp='We help clinical and reference laboratories strengthen their quality management systems, improve biosafety and prepare for laboratory accreditation such as ISO 15189 and CAP.',
         ticks=['Quality management systems', 'ISO 15189 and CAP readiness', 'Biosafety'],
         fc=('lab', 'Laboratory focused', 'From specimen to reported result'),
         ov=dict(h2='Reliable Results Start With a <em>Strong Quality System</em>',
                 lead='Clinicians and patients rely on every result your laboratory reports.',
                 sm='We support laboratory leaders in building a documented, working quality management system, preparing for accreditation, and training teams in safe, consistent practice across the testing process.',
                 q=('Independent support', 'Accreditation decisions are made solely by each accrediting body.'),
                 pts=[('doc', 'Documented quality system', 'Policies, procedures and records that hold up to review.'),
                      ('search', 'Audit and corrective action', 'Internal audits that find issues early.'),
                      ('shield', 'Safe practice', 'Biosafety and specimen handling done right.')]),
         pr=dict(h2='Where Laboratories Most Often <em>Ask for Support</em>',
                 lead='Choose an area to see how we typically help laboratory teams.',
                 tabs=[('Quality Management System', 'QMS', 'Build or strengthen a quality management system that covers the full testing process.',
                        ['Document control and records', 'Quality policies and procedures', 'Management review process', 'Quality indicators for the testing process'], ['02']),
                       ('Accreditation Readiness', 'Readiness', 'Prepare for laboratory accreditation such as ISO 15189 or CAP with a structured gap assessment and plan.',
                        ['Gap assessment against the chosen standard', 'Readiness plan with owners and timelines', 'Mock assessments', 'Support with corrective actions'], ['02']),
                       ('Internal Audit &amp; Corrective Action', 'Audit', 'Find and fix problems early with a working audit and corrective action cycle.',
                        ['Internal audit program', 'Nonconformity and corrective action process', 'Root cause analysis', 'Follow-up and effectiveness checks'], ['02', '04']),
                       ('Biosafety &amp; Specimen Handling', 'Biosafety', 'Protect staff and specimens with sound biosafety and infection control practice.',
                        ['Biosafety risk assessment', 'Specimen collection and transport practice', 'Waste and spill management', 'Infection control for laboratory areas'], ['03']),
                       ('Training &amp; Competency', 'People', 'Build a competent, confident laboratory team.',
                        ['Competency assessment programs', 'Training plans and records', 'Quality awareness training', 'Leadership development for supervisors'], ['07'])]),
         ck=dict(eye='Quick Readiness Check', h2='How Ready Is <em>Your Laboratory?</em>',
                 items=[('Controlled documents', 'Procedures are controlled, current and available at the bench.'),
                        ('Quality indicators', 'Indicators across the testing process are tracked and reviewed.'),
                        ('Internal audits', 'Internal audits run on a schedule and findings are closed.'),
                        ('Competency records', 'Staff competency is assessed and documented.'),
                        ('Biosafety in place', 'Biosafety risks are assessed and controlled.'),
                        ('Standard chosen', 'You know which accreditation standard you are working toward.')],
                 btn='Discuss Your Results'),
         svc=['02', '03', '04', '07'],
         ap='Every laboratory engagement follows the same disciplined approach, aligned to the standard you are working toward.',
         faq=[('Do you accredit laboratories?', 'No. We provide independent readiness support. Accreditation decisions are made solely by each accrediting body.'),
              ('Which standards do you support?', 'We support readiness for laboratory standards such as ISO 15189 and CAP. Tell us which standard applies to you and we will plan around it.'),
              ('Can you help a laboratory that is just starting its quality system?', 'Yes. We can help you build the core elements first and then work toward accreditation in stages.'),
              ('Do you train laboratory staff?', 'Yes. Training and competency programs can be part of the engagement, delivered on site or online.')],
         cta=('Strengthen Quality in <em>Your Laboratory</em>', 'laboratory’s quality and accreditation goals')),

    dict(slug='healthcare-investors-developers-industry', name='Healthcare Investors &amp; Developers', short='Investors', icon='brief',
         line='Quality and safety built in from day one.',
         imgs=[img(20, 12, 'emergency-room-entrance-at-medical-center-at-night-2026-09-25-02-36-57-utc.jpg', 'Entrance of a medical center at night'),
               img(76, 12, 'professional-woman-reviewing-financial-charts-on-c-2026-10-28-15-03-37-utc.jpg', 'Professional reviewing charts on a computer'),
               img(44, 11, 'man-inspecting-industrial-equipment-with-clipboard-2026-11-06-20-11-04-utc.jpg', 'Inspector checking building systems with a clipboard')],
         h1='Quality and Safety Built In for <em>Healthcare Investors &amp; Developers</em>',
         hp='Owners, investors and developers planning, opening or acquiring healthcare facilities need quality and safety built in from day one. We bring the clinical and operational view to your project.',
         ticks=['Commissioning road maps', 'Regulatory readiness', 'Governance and operating models'],
         fc=('build', 'Plan to opening', 'Clinical and operational readiness'),
         ov=dict(h2='Open Safely, <em>Operate With Confidence</em>',
                 lead='A new or expanded facility is a large investment. Clinical readiness is what makes it safe to open.',
                 sm='We help owners and developers plan the clinical, regulatory and operational side of a project: governance, licensing readiness, policies, staffing and commissioning, so the facility is ready for patients when it opens.',
                 q=('Readiness first', 'Clinical and operational readiness planned alongside the build.'),
                 pts=[('steps', 'A phased road map', 'From governance set-up to a safe, controlled opening.'),
                      ('shield', 'Regulatory readiness', 'Licensing and accreditation requirements identified early.'),
                      ('users', 'Governance that works', 'Clear leadership, accountability and clinical structures.')]),
         pr=dict(h2='Where Investors and Developers Most Often <em>Ask for Support</em>',
                 lead='Choose an area to see how we typically help project and ownership teams.',
                 tabs=[('Commissioning &amp; Opening Readiness', 'Commissioning', 'Plan the path from construction to a safe opening with a phased commissioning road map.',
                        ['Commissioning governance and schedule', 'Facility, equipment and infection prevention verification', 'Simulations and operational tracers', 'Go/no-go readiness assessment'], ['05']),
                       ('Regulatory &amp; Licensing Readiness', 'Regulatory', 'Identify licensing, regulatory and accreditation requirements early, so they shape the plan.',
                        ['Regulatory readiness matrix', 'Licensing and permit requirements', 'Accreditation pathway planning', 'Policy and documentation needs'], ['05', '02']),
                       ('Governance &amp; Operating Model', 'Governance', 'Set up the leadership, committee and accountability structures a safe facility needs.',
                        ['Clinical governance structure', 'Medical staff and committee set-up', 'Quality and patient safety framework', 'Leadership roles and reporting lines'], ['04']),
                       ('Quality &amp; Safety Review of Existing Facilities', 'Review', 'Understand the quality and safety position of a facility you own or plan to acquire.',
                        ['Quality and patient safety review', 'Infection prevention review', 'Accreditation status and gaps', 'Improvement priorities and plan'], ['02', '04', '03']),
                       ('International Patient Programs', 'International', 'Plan an international patient offer built on quality, safety and continuity of care.',
                        ['Market and service-line considerations', 'Patient pathway design', 'Quality and accreditation expectations', 'Partner and coordination models'], ['06'])]),
         ck=dict(eye='Quick Readiness Check', h2='How Ready Is <em>Your Project?</em>',
                 items=[('Services defined', 'The clinical services, capacity and patient groups are agreed.'),
                        ('Requirements mapped', 'Licensing and regulatory requirements are identified.'),
                        ('Governance planned', 'Clinical leadership and committee structures are planned.'),
                        ('Commissioning schedule', 'There is a commissioning plan with owners and dates.'),
                        ('Policies in progress', 'Policies and procedures are being developed for opening.'),
                        ('Workforce plan', 'Staffing, credentialing and training are planned.')],
                 btn='Discuss Your Project'),
         svc=['05', '04', '02', '06'],
         ap='Every project follows the same disciplined approach, aligned with your development timeline.',
         faq=[('When should we involve you in a project?', 'As early as possible. Clinical and regulatory requirements are easier to plan for before design and construction decisions are fixed.'),
              ('Do you provide financial or legal advice?', 'No. We focus on clinical quality, patient safety, governance and operational readiness. We are happy to work alongside your financial and legal advisers.'),
              ('Can you review a facility we plan to acquire?', 'Yes. We can review quality, patient safety and infection prevention and outline improvement priorities.'),
              ('Do you support reopening as well as new openings?', 'Yes. The commissioning road map applies to new facilities, expansions and reopenings.')],
         cta=('Plan a Safe Opening for <em>Your Facility</em>', 'project and readiness goals')),

    dict(slug='government-public-health-industry', name='Government &amp; Public Health', short='Government', icon='gov',
         line='System-wide quality, infection prevention and workforce capability.',
         imgs=[img(97, 12, 'team-in-hazmat-suits-decontaminating-hospital-hall-2026-09-22-22-21-35-utc.jpg', 'Team in protective suits decontaminating a hospital corridor'),
               img(85, 12, 'senior-female-professor-teaching-students-in-scien-2026-09-25-03-45-18-utc.jpg', 'Instructor teaching a class of healthcare students'),
               img(48, 12, 'medical-professionals-at-a-conference-table-discus-2026-09-21-18-22-37-utc.jpg', 'Healthcare leaders in discussion at a conference table')],
         h1='System-Wide Quality and Safety for <em>Government &amp; Public Health</em>',
         hp='We support government healthcare departments and public institutions in strengthening quality, patient safety and infection prevention across their facilities and workforce.',
         ticks=['Frameworks and standards', 'Surveillance and outbreak readiness', 'Workforce education at scale'],
         fc=('gov', 'Public sector', 'Programs that scale across facilities'),
         ov=dict(h2='Raising Standards <em>Across a Whole System</em>',
                 lead='Public health systems need approaches that work in every facility, not just the best-resourced ones.',
                 sm='We help departments and public institutions design practical frameworks, strengthen infection prevention and surveillance, and build the skills of quality and IPC leaders, aligned with international standards.',
                 q=('Built for scale', 'Frameworks, training and tools that roll out across facilities.'),
                 pts=[('layers', 'Practical frameworks', 'Standards and guidance facilities can implement.'),
                      ('micro', 'Infection prevention capability', 'Surveillance, prevention and outbreak readiness.'),
                      ('users', 'Workforce at scale', 'Training programs, webinars and seminars.')]),
         pr=dict(h2='Where Public Health Leaders Most Often <em>Ask for Support</em>',
                 lead='Choose an area to see how we typically help government and public sector teams.',
                 tabs=[('Quality &amp; Safety Frameworks', 'Frameworks', 'Develop system-wide quality and patient safety frameworks with clear implementation guidance.',
                        ['Framework and standards development', 'Implementation guidance and tools', 'Indicator sets for system-wide monitoring', 'Alignment with international standards'], ['02', '04']),
                       ('Infection Prevention &amp; Surveillance', 'IPC', 'Strengthen surveillance and infection prevention capability across facilities.',
                        ['Surveillance system design', 'Prevention programs and audits', 'Outbreak preparedness and response plans', 'IPC program assessments'], ['03']),
                       ('Workforce Education at Scale', 'Education', 'Build skills across a large, dispersed workforce.',
                        ['Training programs and curricula', 'Webinars and seminars', 'Train-the-trainer models', 'Competency frameworks'], ['07', '09']),
                       ('Leadership Capability', 'Leadership', 'Develop the quality, safety and IPC leaders who will carry programs forward.',
                        ['Leadership development programs', 'Coaching for program leads', 'Peer learning networks', 'Practical toolkits'], ['07']),
                       ('Facility Readiness Reviews', 'Reviews', 'Understand readiness and risk across facilities to target support where it is needed most.',
                        ['Structured facility assessments', 'Risk-based prioritization', 'Improvement plans', 'Follow-up reviews'], ['02', '04'])]),
         ck=dict(eye='Quick Readiness Check', h2='How Ready Is <em>Your System?</em>',
                 items=[('Common framework', 'Facilities work to a common quality and safety framework.'),
                        ('System-wide indicators', 'Key indicators are collected consistently across facilities.'),
                        ('Active surveillance', 'Infection surveillance data is collected and used.'),
                        ('Outbreak plans', 'Outbreak preparedness plans are in place and tested.'),
                        ('Workforce training', 'Staff receive regular quality and IPC training.'),
                        ('Leaders in place', 'Quality and IPC leads are named in each facility.')],
                 btn='Discuss Your Results'),
         svc=['03', '07', '09', '02', '04'],
         ap='Every public sector engagement follows the same disciplined approach, planned for roll-out across facilities.',
         faq=[('Do you work with government departments outside the United States?', 'Yes. We are a USA-based consultancy serving clients in the United States, the GCC and Southeast Asia, and we are expanding to other parts of the world.'),
              ('Can training be delivered to large groups?', 'Yes. We can combine on-site training, webinars, seminars and train-the-trainer models to reach a large workforce.'),
              ('Can you help us respond to an outbreak?', 'We support outbreak preparedness and can review response plans. Tell us about your situation and we will discuss how we can help.'),
              ('Do you align with international standards?', 'Yes. Frameworks and programs can be aligned with relevant international standards and guidance.')],
         cta=('Strengthen Quality Across <em>Your Health System</em>', 'public health and quality goals')),

    dict(slug='international-medical-tourism-providers-industry', name='International &amp; Medical Tourism Providers', short='Medical Tourism', icon='globe',
         line='International patient programs built on trust and quality.',
         imgs=[img(28, 12, 'friendly-staff-welcoming-patient-at-modern-hospita-2026-09-24-09-41-08-utc.jpg', 'Staff welcoming a patient at a modern hospital'),
               img(72, 12, 'mother-and-child-at-reception-desk-in-clinic-2026-09-24-14-17-41-utc.jpg', 'Mother and child at a clinic reception desk'),
               img(90, 12, 'smiling-doctor-discussing-tablet-screen-with-senio-2026-09-22-05-35-23-utc.jpg', 'Doctor reviewing information on a tablet with a patient')],
         h1='Trusted International Programs for <em>Medical Tourism Providers</em>',
         hp='We help hospitals, clinics and health systems that welcome international patients build programs on quality, safety and continuity of care, from first enquiry to follow-up at home.',
         ticks=['International standards', 'Safe patient pathways', 'Quality patients can trust'],
         fc=('globe', 'Across borders', 'Quality that holds up internationally'),
         ov=dict(h2='Quality and Safety Are <em>Your Best Reputation</em>',
                 lead='International patients choose a provider they can trust, often from far away.',
                 sm='We help providers design international patient programs, prepare for international accreditation, and build safe pathways and clear communication for patients, families and referral partners.',
                 q=('Continuity of care', 'Planned from first enquiry to follow-up at home.'),
                 pts=[('globe', 'A credible offer', 'Programs aligned with international standards.'),
                      ('steps', 'Safe pathways', 'Coordinated care before, during and after travel.'),
                      ('chart', 'Measured quality', 'Outcomes and experience tracked and improved.')]),
         pr=dict(h2='Where International Providers Most Often <em>Ask for Support</em>',
                 lead='Choose an area to see how we typically help international patient teams. See also our <a class="lnk" href="/medical-tourism/" style="display:inline-flex">Medical Tourism overview</a>.',
                 tabs=[('International Patient Program', 'Program', 'Design or strengthen an international patient program that is safe, clear and well coordinated.',
                        ['Program strategy and service lines', 'International patient office set-up', 'Roles, processes and partner coordination', 'Information for patients and families'], ['06']),
                       ('International Accreditation', 'Accreditation', 'Prepare for international accreditation such as JCI with a structured gap assessment and plan.',
                        ['Gap assessment against JCI standards', 'Tracers and mock surveys', 'Corrective action support', 'Survey preparation'], ['01']),
                       ('Patient Pathways &amp; Continuity', 'Pathways', 'Plan safe care from the first enquiry to follow-up at home.',
                        ['Pre-travel assessment and information', 'Care coordination during the stay', 'Discharge and handover to home providers', 'Follow-up and complication management'], ['06', '04']),
                       ('Quality &amp; Patient Experience', 'Quality', 'Measure what international patients experience and use it to improve.',
                        ['Outcome and experience indicators', 'Feedback and complaint processes', 'Improvement projects', 'Reporting for partners'], ['02']),
                       ('Infection Prevention &amp; Safety', 'Safety', 'Give patients confidence with strong infection prevention and safety systems.',
                        ['Infection prevention program review', 'Surgical safety practice', 'Incident learning systems', 'Staff training'], ['03', '04'])]),
         ck=dict(eye='Quick Readiness Check', h2='How Ready Is <em>Your International Program?</em>',
                 items=[('Clear service offer', 'You know which services you offer international patients.'),
                        ('Coordinated pathway', 'There is a defined pathway from enquiry to follow-up.'),
                        ('International standards', 'Your quality systems align with international standards.'),
                        ('Clear information', 'Patients receive clear information on costs, risks and care.'),
                        ('Follow-up planned', 'Handover to home providers is planned for every patient.'),
                        ('Outcomes tracked', 'Outcomes and patient experience are measured.')],
                 btn='Discuss Your Results'),
         svc=['06', '01', '02', '04'],
         ap='Every international program engagement follows the same disciplined approach, shaped around the markets you serve.',
         faq=[('Do you refer patients to providers?', 'No. We support providers in building safe, high-quality international programs. We do not act as a patient travel agency.'),
              ('Is JCI accreditation required to serve international patients?', 'Not always. Many international patients and partners look for internationally recognized accreditation such as JCI. We can help you decide whether it fits your goals and prepare for it.'),
              ('Which markets do you focus on?', 'We are a USA-based consultancy serving clients in the United States, the GCC and Southeast Asia, and we are expanding to other parts of the world.'),
              ('Can you help an established program improve?', 'Yes. We can review your current program and outline practical improvements.')],
         cta=('Build a Program <em>Patients Can Trust</em>', 'international patient program goals')),

    dict(slug='aesthetic-medicine-plastic-surgery-industry', name='Aesthetic Medicine &amp; Plastic Surgery', short='Aesthetic', icon='spark',
         line='Safe, compliant and well-run aesthetic practices.',
         imgs=[img(89, 12, 'sleek-white-medical-treatment-chair-in-a-modern-cl-2026-11-26-09-51-00-utc.jpg', 'Treatment chair in a modern aesthetic clinic'),
               img(114, 12, 'woman-receives-facial-procedure-consultation-in-a-2026-09-24-10-39-24-utc.jpg', 'Patient receiving a facial procedure consultation'),
               img(38, 12, 'inviting-reception-area-with-decorative-elements-2026-09-23-17-36-53-utc.jpg', 'Reception area of an aesthetic practice')],
         h1='Safe, Compliant Growth for <em>Aesthetic &amp; Plastic Surgery Practices</em>',
         hp='We help aesthetic medicine clinics and plastic surgery practices set up, grow and run a safe, compliant service, from business development to accreditation readiness.',
         ticks=['Clinic set-up and growth', 'Procedure safety', 'Accreditation readiness'],
         fc=('spark', 'Phased road map', 'From concept to a well-run practice'),
         ov=dict(h2='Patient Safety Is the <em>Foundation of Growth</em>',
                 lead='In aesthetic medicine, reputation depends on safe procedures and a consistent patient experience.',
                 sm='We work with owners and medical directors to plan the practice, put safety and infection prevention systems in place, and prepare for accreditation and regulatory review as the practice grows.',
                 q=('Growth with safeguards', 'Business development and safety planned together.'),
                 pts=[('steps', 'A phased road map', 'Clear phases from planning to operation.'),
                      ('shield', 'Safe procedures', 'Credentialing, consent and infection control.'),
                      ('award', 'Accreditation ready', 'Prepared for review as you grow.')]),
         pr=dict(h2='Where Aesthetic Practices Most Often <em>Ask for Support</em>',
                 lead='Choose an area to see how we typically help aesthetic and plastic surgery teams.',
                 tabs=[('Practice Set-Up &amp; Business Development', 'Business', 'Plan a new practice or a new service line with a phased consulting road map.',
                        ['Service mix and practice planning', 'Facility and equipment considerations', 'Operating model and staffing', 'Launch planning'], ['08']),
                       ('Procedure Safety &amp; Credentialing', 'Safety', 'Make sure the right people perform the right procedures, safely.',
                        ['Credentialing and privileging', 'Procedure protocols and checklists', 'Sedation and emergency readiness', 'Adverse event reporting'], ['04', '08']),
                       ('Infection Prevention for Procedure Areas', 'IPC', 'Protect patients with sound infection prevention in treatment and procedure rooms.',
                        ['Cleaning and disinfection practice', 'Instrument reprocessing', 'Injection and aseptic technique', 'Staff training and audits'], ['03']),
                       ('Accreditation &amp; Regulatory Readiness', 'Readiness', 'Prepare for accreditation and regulatory review with a clear gap assessment.',
                        ['Gap assessment against the relevant standards', 'Policy and document review', 'Mock reviews', 'Corrective action plans'], ['08', '02']),
                       ('Patient Experience &amp; Consent', 'Experience', 'Deliver a consistent experience built on clear information and informed consent.',
                        ['Consultation and consent process', 'Patient information materials', 'Feedback and complaint handling', 'Follow-up care pathways'], ['02', '04'])]),
         ck=dict(eye='Quick Readiness Check', h2='How Ready Is <em>Your Practice?</em>',
                 items=[('Clear service plan', 'Your services and growth plans are defined.'),
                        ('Practitioners credentialed', 'Every practitioner is credentialed for the procedures they perform.'),
                        ('Consent is consistent', 'Informed consent follows a clear, documented process.'),
                        ('Infection control audited', 'Procedure areas are cleaned and audited to a standard.'),
                        ('Emergencies planned for', 'Staff know what to do in a medical emergency.'),
                        ('Ready for review', 'You know which accreditation or regulatory standards apply.')],
                 btn='Discuss Your Results'),
         svc=['08', '04', '03', '02'],
         ap='Every practice engagement follows the same disciplined approach, paced to your growth plans.',
         faq=[('Do you help new practices as well as established ones?', 'Yes. We support new practices from planning to opening, and established practices that want to grow or prepare for accreditation.'),
              ('Do you provide clinical aesthetic treatments?', 'No. We are a consultancy. We help practices build safe, compliant and well-run services.'),
              ('Can you help with accreditation?', 'Yes. We provide readiness support, including gap assessments, policy review and mock reviews. Accreditation decisions are made solely by each accrediting organization.'),
              ('Where can I see the full service?', 'See our <a href="/services/aesthetic-medicine-plastic-surgery/">Aesthetic Medicine &amp; Plastic Surgery service</a> for the phased consulting road map.')],
         cta=('Grow a Safe, <em>Well-Run Practice</em>', 'practice’s growth and safety goals')),

    dict(slug='employers-corporate-health-industry', name='Employers &amp; Corporate Health', short='Employers', icon='users',
         line='Occupational health programs that protect your workforce.',
         imgs=[img(103, 12, 'two-industrial-engineers-in-safety-gear-reviewing-2026-09-25-07-31-44-utc.jpg', 'Engineers in safety gear reviewing a site checklist'),
               img(91, 12, 'smiling-woman-discussing-health-plan-in-doctor-s-o-2026-09-21-02-07-42-utc.jpg', 'Employee discussing a health plan with a clinician'),
               img(80, 12, 'relaxed-man-stretching-at-desk-in-modern-office-2026-09-22-12-39-24-utc.jpg', 'Office employee stretching at a desk')],
         h1='Healthier, Safer Workplaces for <em>Employers &amp; Corporate Health</em>',
         hp='We help employers develop occupational health and employee health programs that protect their workforce, prevent injury and illness, and support a safe, productive workplace.',
         ticks=['Occupational health programs', 'Injury and illness prevention', 'Workers’ compensation support'],
         fc=('brief', 'Workforce health', 'Programs that protect your people'),
         ov=dict(h2='Protecting the People <em>Who Run Your Business</em>',
                 lead='Healthy, safe employees are the foundation of a productive organization.',
                 sm='We help employers and HR leaders build occupational health programs, injury and illness prevention plans and clear workers’ compensation and return-to-work processes, shaped around your workplace and its risks.',
                 q=('Shaped to your workplace', 'Programs built around your sites, roles and risks.'),
                 pts=[('shield', 'Prevention first', 'Injury and illness prevention built into daily work.'),
                      ('doc', 'Clear policies', 'Occupational health policies employees understand.'),
                      ('users', 'Educated employees', 'Training that keeps people safe and healthy.')]),
         pr=dict(h2='Where Employers Most Often <em>Ask for Support</em>',
                 lead='Choose an area to see how we typically help employers and HR teams.',
                 tabs=[('Occupational Health Program', 'OHP', 'Develop an occupational health program that fits your workforce and workplace risks.',
                        ['Program design and scope', 'Health surveillance and screening needs', 'Policies and procedures', 'Provider and service coordination'], ['10']),
                       ('Injury &amp; Illness Prevention (IIPP)', 'IIPP', 'Build or strengthen an Injury and Illness Prevention Program.',
                        ['Hazard identification and assessment', 'Prevention controls and responsibilities', 'Incident investigation', 'Program documentation'], ['10']),
                       ('Workers’ Compensation &amp; Return to Work', 'Return to work', 'Put clear processes in place when an employee is injured or ill.',
                        ['Workers’ compensation program guidance', 'Return-to-work and modified duty processes', 'Case coordination', 'Communication with employees'], ['10']),
                       ('Employee Health &amp; Wellbeing', 'Wellbeing', 'Support employee health beyond compliance.',
                        ['Employee health program planning', 'Health education topics', 'Infection prevention in the workplace', 'Wellbeing initiatives'], ['10', '03']),
                       ('Training &amp; Education', 'Training', 'Keep employees and supervisors informed and confident.',
                        ['Supervisor and manager training', 'Employee safety education', 'Webinars and seminars', 'Training records'], ['07', '09'])]),
         ck=dict(eye='Quick Readiness Check', h2='How Ready Is <em>Your Workplace?</em>',
                 items=[('Program in place', 'You have a documented occupational health program.'),
                        ('Hazards assessed', 'Workplace hazards are identified and reviewed regularly.'),
                        ('Incidents investigated', 'Injuries and near misses are investigated and acted on.'),
                        ('Return-to-work process', 'There is a clear process for injured employees.'),
                        ('Employees trained', 'Employees receive health and safety training.'),
                        ('Clear responsibilities', 'Managers know their health and safety responsibilities.')],
                 btn='Discuss Your Results'),
         svc=['10', '07', '09', '03'],
         ap='Every employer engagement follows the same disciplined approach, shaped around your workforce and sites.',
         faq=[('Do you provide medical care to employees?', 'No. We help employers design and strengthen occupational health programs. Care is delivered by your chosen providers.'),
              ('What is an IIPP?', 'An Injury and Illness Prevention Program is a written workplace safety program that sets out how hazards are identified, controlled and reviewed. We can help you build or improve one.'),
              ('Do you work with employers outside healthcare?', 'Yes. Occupational health programs apply to any employer, from offices to industrial sites.'),
              ('Where can I see the full service?', 'See our <a href="/services/occupational-medicine-employee-health/">Occupational Medicine &amp; Employee Health service</a> for program details.')],
         cta=('Build a Healthier, <em>Safer Workplace</em>', 'workplace health and safety goals')),
]

PARENT = '/industries/'


def url(ind):
    return f'{PARENT}{ind["slug"]}/'


def d(i):
    return f' style="--d:.{i}s"' if i else ''


def pic(u, alt, extra=''):
    return f'<img src="{u}" alt="{alt}"{extra}>'


def hero(ind, i):
    t = ''.join(f'<span>{CK}{x}</span>' for x in ind['ticks'])
    (u1, a1), (u2, a2), _ = ind['imgs']
    fc = ind['fc']
    return f'''    <!-- PAGE HERO -->
    <section class="sp-hero" id="sp-top">
        <div class="wrap">
            <nav class="sp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><svg class="ico"><use href="#rx-right"/></svg><a href="{PARENT}">Industries</a><svg class="ico"><use href="#rx-right"/></svg><span aria-current="page">{ind['name']}</span></nav>
            <div class="sp-hero-g">
                <div>
                    <span class="tag" data-r="up"><i></i>Industries · Sector {i + 1:02d}</span>
                    <h1 class="ht" data-r="up" style="--d:.08s">{ind['h1']}</h1>
                    <p class="hp" data-r="up" style="--d:.16s">{ind['hp']}</p>
                    <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-cta">Schedule a Consultation {AR}</a><a class="btn gh" href="#iy-pri">How We Help</a></div>
                    <div class="ticks" data-r="up" style="--d:.32s">{t}</div>
                </div>
                <div class="sp-media">
                    <div class="sp-m1" data-r="zoom">{pic(u1, a1)}</div>
                    <div class="sp-m2" data-r="up" style="--d:.3s">{pic(u2, a2)}</div>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi">{ico(fc[0])}</span><span><b>{fc[1]}</b>{fc[2]}</span></div>
                </div>
            </div>
        </div>
    </section>
'''


def overview(ind):
    o = ind['ov']
    u, a = ind['imgs'][2]
    pts = ''.join(f'\n                    <div class="sp-pt" data-r="right"{d(i)}><span class="pi">{ico(x)}</span><span><b>{y}</b><span class="t">{z}</span></span></div>' for i, (x, y, z) in enumerate(o['pts']))
    return f'''
    <!-- OVERVIEW -->
    <section class="sec" id="sp-overview">
        <div class="wrap sp-ov">
            <div class="sp-ov-im" data-r="mask"><img data-px="0.06" src="{u}" alt="{a}">
                <div class="sp-ov-q" data-r="up" style="--d:.5s"><b>{o['q'][0]}</b>{o['q'][1]}</div>
            </div>
            <div>
                <span class="eye" data-r="up">Sector Overview</span>
                <h2 class="h2" data-r="up" style="--d:.08s">{o['h2']}</h2>
                <p class="lead" data-r="up" style="--d:.16s">{o['lead']}</p>
                <p class="sm" data-r="up" style="--d:.2s">{o['sm']}</p>
                <div class="sp-pts">{pts}
                </div>
                <a class="btn" href="#rhx-cta" data-r="up">Schedule a Consultation {AR}</a>
            </div>
        </div>
    </section>
'''


def svc_links(ids):
    return ''.join(f'<a class="in-sl" href="{SV[k][0]}">{ico(SV[k][1])}{SV[k][2]}</a>' for k in ids)


def priorities(ind):
    p = ind['pr']
    tabs, panels = [], []
    for i, (tab, k, txt, li, ids) in enumerate(p['tabs']):
        on = i == 0
        tabs.append(f'<button type="button" class="sp-xt{" on" if on else ""}" role="tab" aria-selected="{"true" if on else "false"}"{"" if on else " tabindex=\"-1\""} id="sp-xt{i}" aria-controls="sp-xp{i}"><span class="nm">{i + 1:02d}</span>{tab}{AR}</button>')
        lis = ''.join(f'<li>{CK}{x}</li>' for x in li)
        panels.append(f'''                    <div class="sp-xp{" on" if on else ""}" role="tabpanel" id="sp-xp{i}" aria-labelledby="sp-xt{i}">
                        <div class="in-xh iy-xh"><span class="bi">{ico(SV[ids[0]][1])}</span><span class="k">{i + 1:02d} · {k}</span><h3 class="h3">{tab}</h3></div>
                        <div class="sp-xb">
                            <p>{txt}</p>
                            <ul>{lis}</ul>
                            <div class="in-rel"><b class="in-lt">Related services</b><div class="in-sls">{svc_links(ids)}</div></div>
                        </div>
                    </div>''')
    return f'''
    <!-- PRIORITIES (explorer) -->
    <section class="sec sp-gr" id="iy-pri">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">How We Help</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">{p['h2']}</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">{p['lead']}</p>
            </div>
            <div class="sp-x">
                <div class="sp-xl" role="tablist" aria-label="Areas of support" data-r="left">
                    {(chr(10) + '                    ').join(tabs)}
                </div>
                <div class="sp-xps" data-r="up" style="--d:.15s">
{chr(10).join(panels)}
                </div>
            </div>
        </div>
    </section>
'''


def services(ind):
    cards = ''
    for i, k in enumerate(ind['svc']):
        u, ic, t, dsc = SV[k]
        cards += f'\n                <a class="sp-rc" href="{u}" data-r="up"{d(i % 4)}><span class="bd">{ico(ic)}</span><b class="k">Service {k}</b><h3 class="h3">{t}</h3><p>{dsc}</p><span class="lnk">Learn more {AR}</span></a>'
    return f'''
    <!-- SERVICES FOR THIS SECTOR -->
    <section class="sec" id="sp-programs">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Services for {ind['short']}</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">The Services That <em>Fit Best</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Each service can stand on its own or combine with others into one program, shaped around your organization’s priorities.</p>
            </div>
            <div class="sp-rel">{cards}
            </div>
        </div>
    </section>
'''


def others(i):
    cards = ''
    n = 0
    for j, o in enumerate(IND):
        if j == i:
            continue
        cards += f'\n                <a class="iy-oc" href="{url(o)}" data-r="up"{d(n % 4)}><span class="pi">{ico(o["icon"])}</span><span class="t"><b>{o["name"]}</b><span>{o["line"]}</span></span>{AR}</a>'
        n += 1
    return f'''
    <!-- OTHER SECTORS -->
    <section class="sec sp-gr" id="iy-more">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Other Sectors</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Explore Other <em>Industries We Serve</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">We support healthcare organizations across the industry. <a class="lnk" href="{PARENT}" style="display:inline-flex">See all industries {AR}</a></p>
            </div>
            <div class="iy-os">{cards}
            </div>
        </div>
    </section>
'''


APPROACH_STEPS = [('Assess', 'Evaluate current clinical systems, operational processes and readiness.'),
                  ('Strategize', 'Develop practical improvement plans aligned with organizational goals.'),
                  ('Implement', 'Support teams in implementing quality, governance and patient safety initiatives.'),
                  ('Measure', 'Monitor performance through relevant indicators, audits and measurable outcomes.'),
                  ('Sustain', 'Strengthen organizational capabilities and embed continuous improvement.')]

MSGS = [['Getting started', 'An assessment is a practical first step. It shows where you stand today and what to prioritize.'],
        ['Building foundations', 'Some foundations are in place. A focused plan can help you close the most important gaps first.'],
        ['Gaining momentum', 'Good progress. Structured improvement work and regular review can turn this into lasting results.'],
        ['Mature and improving', 'Most areas are in place. Sustaining gains and spreading what works are the natural next steps.']]


def body(i):
    ind = IND[i]
    s = hero(ind, i)
    s += subnav([('sp-overview', 'Overview'), ('iy-pri', 'How We Help'), ('sp-journey', 'Our Approach'), ('sp-check', 'Readiness Check'), ('sp-programs', 'Services'), ('sp-faq', 'FAQ')])
    s += overview(ind)
    s += priorities(ind)
    s += journey(dict(eye='Our Approach', h2='A Clear Path to <em>Sustainable Results</em>', lead=ind['ap'], steps=APPROACH_STEPS))
    ck = dict(ind['ck']); ck['msgs'] = MSGS
    s += selfcheck(ck)
    s += services(ind)
    s += faq(ind['faq'])
    s += others(i)
    return s


IY_CSS = '''
    /* ---------- industry pages ---------- */
    .rhx .iy-xh {
        min-height: 170px;
        background: radial-gradient(120% 140% at 100% 0%, #1d3f63 0%, var(--nv) 55%, var(--dk) 100%)
    }

    .rhx .iy-xh:before {
        background: none
    }

    .rhx .iy-os {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 16px
    }

    .rhx a.iy-oc {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
        padding: 26px 24px 22px;
        border-radius: 20px;
        background: #fff;
        border: 1px solid var(--ln);
        color: var(--nv);
        transition: transform .4s cubic-bezier(.2, .7, .2, 1), box-shadow .4s, border-color .3s
    }

    .rhx a.iy-oc .pi {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #EAF3F4;
        color: var(--tl);
        display: grid;
        place-items: center;
        flex: none;
        transition: .3s
    }

    .rhx a.iy-oc .t {
        flex: 1
    }

    .rhx a.iy-oc b {
        display: block;
        font-size: 17px;
        line-height: 1.3;
        margin-bottom: 6px
    }

    .rhx a.iy-oc .t span {
        display: block;
        font-size: 14px;
        line-height: 1.55;
        color: #5B6878
    }

    .rhx a.iy-oc>.ico {
        width: 18px;
        height: 18px;
        color: var(--tl);
        transition: transform .3s
    }

    .rhx a.iy-oc:hover {
        transform: translateY(-4px);
        border-color: transparent;
        box-shadow: 0 26px 46px -28px rgba(11, 29, 51, .45)
    }

    .rhx a.iy-oc:hover .pi {
        background: var(--tl);
        color: #fff
    }

    .rhx a.iy-oc:hover>.ico {
        transform: translateX(4px)
    }

    .rhx .sp-faq .ans a {
        color: var(--tl);
        font-weight: 700;
        text-decoration: underline
    }

    @media (max-width:600px) {
        .rhx .iy-xh {
            min-height: 140px
        }

        .rhx .iy-xh .bi {
            width: 60px;
            height: 60px;
            border-radius: 18px
        }

        .rhx .iy-xh .h3 {
            padding-right: 70px
        }
    }
'''
