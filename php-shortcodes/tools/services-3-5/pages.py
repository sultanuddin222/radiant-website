# -*- coding: utf-8 -*-
import re, json, sys, pathlib
sys.path.insert(0, '.')
from content import *

BASE = open('src/cqi-v4.html', encoding='utf-8').read()

# ============================================================ 03 EPIDEMIOLOGY & INFECTION PREVENTION
EPI = dict(
    slug='epi', name='Healthcare Epidemiology &amp; Infection Prevention', opt='Healthcare Epidemiology &amp; Infection Prevention',
    hero=dict(crumb='Epidemiology &amp; Infection Prevention', tag='Service 03 · Infection Prevention',
              h1='Healthcare Epidemiology &amp; <em>Infection Prevention</em>',
              hp='Developing effective infection prevention programs, surveillance systems and strategies to reduce healthcare-associated infections and protect patients, staff and visitors.',
              ticks=['HAI surveillance', 'Outbreak readiness', 'IPC program design'],
              alt1='Infection prevention specialist in personal protective equipment', alt2='Laboratory specialist examining samples under a microscope',
              fc=('micro', 'Prevention by design', 'Systems that make safe practice the easy choice')),
    nav=[('sp-overview', 'Overview'), ('sp-scope', 'What We Cover'), ('sp-standards', 'Surveillance Focus'), ('sp-journey', 'Program Cycle'), ('sp-check', 'Self-Check'), ('sp-for', "Who It's For"), ('sp-edu', 'Staff Training'), ('sp-faq', 'FAQ')],
    ov=dict(alt='Infection prevention team reviewing practice in a clinical area',
            q=('Every infection prevented matters', 'Strong prevention programs protect patients, staff and the reputation of your organization.'),
            h2='Prevent, Detect and <em>Respond</em>',
            lead='We help healthcare organizations build infection prevention and control (IPC) programs grounded in healthcare epidemiology: knowing where infection risks are, measuring them reliably and acting on what the data shows.',
            sm='Our work is led by Dr. Ashraf Khan, MD, MPH, MBA, a physician and healthcare epidemiologist. We work alongside your infection prevention team, clinical leaders and support services, so prevention becomes part of everyday care rather than a separate activity.',
            pts=[('search', 'Surveillance that drives action', 'Clear definitions, reliable data and timely feedback to the teams who can act on it.'),
                 ('shield', 'Evidence-based prevention', 'Policies, bundles and practices aligned with recognized national and international guidance.'),
                 ('users', 'A culture of prevention', 'Training and engagement that make infection prevention everyone\'s responsibility.')]),
    scope=dict(h2='Comprehensive <em>Infection Prevention</em> Support', aria='Infection prevention support areas',
               lead='Support is tailored to your facility, your risks and your current program. Select an area to see what it typically includes.',
               tabs=[
                   dict(tab='IPC Program Assessment', k='Assessment', alt='Infection prevention specialists reviewing a clinical area',
                        p='A structured review of your infection prevention and control program against recognized standards, with a clear picture of strengths, gaps and priorities.',
                        li=['Annual infection risk assessment', 'Program structure, staffing and reporting lines', 'Walk-through including water safety, ventilation and construction risk (ICRA)', 'Prioritized improvement plan']),
                   dict(tab='HAI Surveillance &amp; Reporting', k='Surveillance', alt='Specialist reviewing laboratory results',
                        p='Designing surveillance for healthcare-associated infections (HAIs) using standard definitions, so rates are reliable, comparable and useful for improvement.',
                        li=['Surveillance plan based on your risk assessment', 'Standard case definitions and data validation', 'Infection rates, trends and benchmarking', 'Reports for committees and leadership']),
                   dict(tab='Policies, Procedures &amp; Bundles', k='Practice', alt='Clinician following infection prevention procedures',
                        p='Developing or updating IPC policies and evidence-based prevention bundles that frontline teams can follow consistently.',
                        li=['Standard and transmission-based precautions', 'Device and procedure prevention bundles', 'Isolation and patient placement', 'Compliance audits and feedback']),
                   dict(tab='Hand Hygiene &amp; Standard Precautions', k='Hand Hygiene', alt='Healthcare worker practicing hand hygiene',
                        p='Practical programs that improve hand hygiene and the use of personal protective equipment, measured through observation and fed back to teams.',
                        li=['Hand hygiene observation and feedback', 'PPE selection, donning and doffing', 'Injection and sharps safety', 'Staff and patient education']),
                   dict(tab='Outbreak Investigation &amp; Response', k='Outbreaks', alt='Response team in protective equipment',
                        p='Epidemiological investigation of clusters and outbreaks, and preparation of plans so your teams know what to do when one occurs.',
                        li=['Outbreak detection and case finding', 'Line lists and epidemic curves', 'Control measures and communication', 'Outbreak and pandemic preparedness plans']),
                   dict(tab='Environmental Cleaning &amp; Disinfection', k='Environment', alt='Hospital floor being cleaned',
                        p='Reviewing environmental cleaning and disinfection, so that every room and surface in the care environment is safe for the next patient.',
                        li=['Cleaning standards, schedules and audits', 'Disinfectant selection and contact times', 'Terminal cleaning of isolation rooms', 'Laundry and waste management']),
                   dict(tab='Antimicrobial Stewardship', k='Stewardship', alt='Laboratory testing to support antimicrobial decisions',
                        p='Supporting antimicrobial stewardship programs that promote appropriate antibiotic use and help limit multidrug-resistant organisms (MDROs).',
                        li=['Stewardship program structure', 'Microbiology data and antibiograms', 'MDRO and <em>C. difficile</em> prevention', 'Prescriber education and feedback']),
                   dict(tab='Sterilization &amp; Sterile Processing', k='Sterile Processing', alt='Sterile surgical instruments on a blue drape',
                        p='Reviewing how reusable instruments and devices are cleaned, disinfected and sterilized, so every item reaches the patient safe to use.',
                        li=['Decontamination, inspection and packaging workflow', 'Sterilization monitoring and records', 'High-level disinfection of semi-critical devices', 'Instrument traceability and recall']),
               ]),
    tool=dict(eye='Surveillance Focus', h2='Know Your Risks, <em>Measure What Matters</em>',
              lead='Surveillance and prevention focus on the infections and practices that matter most in your setting. Select an area to see what it covers.',
              groups=[('Healthcare-associated infections', [
                  ('CLABSI', 'Central Line Bloodstream', 'Central Line-Associated Bloodstream Infection', 'Bloodstream infections linked to central venous catheters. Prevention focuses on insertion and maintenance bundles and daily review of line necessity.'),
                  ('CAUTI', 'Catheter-Associated UTI', 'Catheter-Associated Urinary Tract Infection', 'Urinary tract infections linked to indwelling catheters. Prevention focuses on appropriate use, aseptic insertion, maintenance and prompt removal.'),
                  ('SSI', 'Surgical Site Infection', 'Surgical Site Infection', 'Infections at or near the surgical incision. Prevention spans pre-operative preparation, antibiotic prophylaxis, theatre practice and wound care.'),
                  ('VAE', 'Ventilator-Associated Events', 'Ventilator-Associated Events', 'Complications in mechanically ventilated patients, including ventilator-associated pneumonia. Prevention focuses on ventilator care bundles.'),
                  ('CDI', 'C. difficile Infection', 'Clostridioides difficile Infection', 'A healthcare-associated diarrheal infection linked to antibiotic use. Prevention combines stewardship, contact precautions and environmental cleaning.'),
              ]), ('Programs &amp; practices', [
                  ('MDRO', 'Resistant Organisms', 'Multidrug-Resistant Organisms', 'Organisms such as MRSA, VRE and carbapenem-resistant bacteria. Programs cover screening, isolation, communication and stewardship.'),
                  ('HH', 'Hand Hygiene', 'Hand Hygiene', 'The single most important prevention practice. Programs combine infrastructure, education, observation and feedback.'),
                  ('AMS', 'Antimicrobial Stewardship', 'Antimicrobial Stewardship', 'Coordinated work to improve antibiotic use, so patients get the right drug, dose and duration, and resistance is limited.'),
                  ('ICRA', 'Construction Risk', 'Infection Control Risk Assessment', 'A structured assessment of infection risks from construction or renovation, with controls matched to the risk level of the work and area.'),
                  ('EPI', 'Outbreak Response', 'Outbreak Investigation', 'Applying epidemiological methods (case definitions, line lists and epidemic curves) to find the source of an outbreak and stop transmission.'),
              ])],
              link='Discuss your infection prevention goals', small='Surveillance definitions and priorities are agreed with you and aligned with the standards that apply to your organization.'),
    journey=dict(eye='Program Cycle', h2='From Risk Assessment to a <em>Sustained Program</em>',
                 lead='Every engagement follows a clear cycle, scaled to the size and services of your facility.',
                 steps=[('Assess', 'Review risks, current practice and surveillance data.'), ('Design', 'Set priorities, policies and a surveillance plan.'), ('Implement', 'Train teams and put prevention bundles into practice.'), ('Monitor', 'Track infection rates and compliance, and feed back results.'), ('Sustain', 'Embed prevention in governance and daily routines.')]),
    check=dict(eye='Infection Prevention Self-Check', h2='How Strong Is Your <em>IPC Program?</em>', btn='Discuss Your IPC Program',
               items=[('Annual risk assessment', 'An infection risk assessment sets the priorities for the year.'),
                      ('Standard surveillance', 'HAIs are tracked using standard definitions.'),
                      ('Results fed back', 'Infection rates are shared with clinical teams and leaders.'),
                      ('Hand hygiene monitored', 'Compliance is observed and reported regularly.'),
                      ('Outbreak plan ready', 'An outbreak response plan exists and has been tested.'),
                      ('Current policies', 'IPC policies are up to date and easy to find.'),
                      ('Cleaning audited', 'Environmental cleaning and sterilization are audited.'),
                      ('Staff trained', 'Staff receive IPC training at orientation and every year.')],
               msgs=[['Getting started', 'An IPC program assessment is a practical first step. It shows where your infection risks are and what to prioritize.'],
                     ['Building foundations', 'Some foundations are in place. A risk-based surveillance plan and updated policies can focus the next phase.'],
                     ['Gaining momentum', 'Good progress. Stronger feedback of results and regular audits can turn data into fewer infections.'],
                     ['Mature and improving', 'Most areas are in place. Outbreak drills, stewardship and wider staff engagement are natural next steps.']]),
    whofor=dict(h2='Support Wherever You Are in <em>Infection Prevention</em>',
                lead='From facilities setting up their first IPC program to those strengthening a mature one, support is scaled to your needs.',
                cards=[('flag', 'Building an IPC Program', 'Facilities establishing infection prevention structures, surveillance and policies for the first time.'),
                       ('chart', 'Reducing Infection Rates', 'Hospitals that want to bring down specific healthcare-associated infections.'),
                       ('build', 'New &amp; Renovated Facilities', 'Projects that need infection control input on design, construction and commissioning.'),
                       ('shield', 'Accreditation Preparation', 'Organizations preparing for infection prevention standards in JCI or other surveys.')]),
    related=dict(ids=['02', '04', '05', '01'], lead='Infection prevention connects closely with quality improvement, patient safety, commissioning and accreditation work.'),
    faq=[('Do you replace our infection prevention team?', 'No. We work alongside your infection prevention team, add specialist epidemiology support where it is needed and build their capacity so the program keeps improving after our support ends.'),
         ('Which surveillance definitions do you use?', 'We agree definitions with you at the start, based on the standards and reporting requirements that apply to your organization, so that your rates are reliable and comparable over time.'),
         ('Can you help during an active outbreak?', 'Yes. We can support investigation and control measures, and afterwards help you review what happened and strengthen your outbreak preparedness plan.'),
         ('Do you support new hospitals or renovations?', 'Yes. Infection control input during design, construction and commissioning (including ventilation, water safety and ICRA) is far easier than correcting problems after opening.'),
         ('Do you train our staff?', 'Yes. Training is part of most engagements, from IPC fundamentals for all staff to surveillance and investigation skills for your infection prevention team.'),
         ('Is support provided on-site or remotely?', 'Engagements can combine on-site assessments and walk-throughs with remote data review, coaching and progress meetings. The mix is agreed with you at the start.')],
    edu=dict(h2='Building <em>Infection Prevention</em> Capability in Your Teams',
             lead='During our consultancy period, we conduct orientation and refresher training on infection prevention standards and evidence-based clinical practices, and work directly with your staff in the units where care happens.',
             pts=[('Orientation and refresher training', 'IPC standards and evidence-based practice for clinical and support staff.'),
                  ('Infection prevention champions', 'We develop champions within each department and lead onsite workshops.'),
                  ('Scenario-based learning', 'Simulation and scenario-based training, including isolation and outbreak scenarios.'),
                  ('Bedside huddles and webinars', 'Nurses are at the center of infection prevention, so we focus on their growth through huddles and webinars.')],
             photos=[('Infection prevention team at a US healthcare facility', 'center 30%'), ('Teaching session with clinical staff in isolation gowns', 'center 30%')]),
    cta=('Start Your <em>Infection Prevention</em> Conversation', 'infection prevention goals'),
)

# ============================================================ 04 PATIENT SAFETY & CLINICAL GOVERNANCE
PSG = dict(
    slug='psg', name='Patient Safety &amp; Clinical Governance', opt='Patient Safety &amp; Clinical Governance',
    hero=dict(crumb='Patient Safety &amp; Clinical Governance', tag='Service 04 · Patient Safety',
              h1='Patient Safety &amp; <em>Clinical Governance</em>',
              hp='Building reliable patient safety systems, strengthening accountability and improving clinical risk management, so safe care is consistent in every department.',
              ticks=['Incident learning', 'Clinical risk management', 'Governance structures'],
              alt1='Clinical team discussing patient safety', alt2='Clinician reviewing a patient record',
              fc=('heart', 'Learn from every event', 'Systems that turn incidents into lasting improvement')),
    nav=[('sp-overview', 'Overview'), ('sp-scope', 'What We Cover'), ('sp-standards', 'Safety Toolkit'), ('sp-journey', 'Approach'), ('sp-check', 'Self-Check'), ('sp-for', "Who It's For"), ('sp-edu', 'Staff Training'), ('sp-faq', 'FAQ')],
    ov=dict(alt='Healthcare leaders discussing governance and safety',
            q=('Safety is a system property', 'Reliable care comes from well-designed systems, clear accountability and a culture of learning.'),
            h2='Safer Systems, <em>Clear Accountability</em>',
            lead='We help healthcare organizations design clinical governance frameworks and patient safety systems that make accountability clear, bring risks to the surface early and turn incidents into learning.',
            sm='Our approach looks at systems rather than individual blame. We work with your board, medical and nursing leadership and frontline teams to put in place structures, processes and habits that keep patients safe.',
            pts=[('layers', 'Clear governance', 'Committees, reporting lines and assurance that connect the ward to the board.'),
                 ('search', 'Learning from events', 'Incident reporting and investigation that find system causes and lead to action.'),
                 ('target', 'Proactive risk management', 'Identifying and reducing clinical risks before they cause harm.')]),
    scope=dict(h2='Comprehensive <em>Patient Safety</em> Support', aria='Patient safety and governance support areas',
               lead='Support is tailored to your organization\'s structure, risks and maturity. Select an area to see what it typically includes.',
               tabs=[
                   dict(tab='Clinical Governance Framework', k='Governance', alt='Leadership team meeting around a table',
                        p='Designing the structures that give leaders assurance on the quality and safety of care: committees, responsibilities, reporting and escalation.',
                        li=['Governance structure and committee terms of reference', 'Roles, responsibilities and accountability', 'Quality and safety reporting to the board', 'Policy management framework']),
                   dict(tab='Incident Reporting &amp; Learning', k='Reporting', alt='Clinician recording information on a tablet',
                        p='An incident reporting and learning system that staff trust and use, with timely feedback and actions that close the loop.',
                        li=['Reporting system design and classification', 'Severity grading and escalation', 'Feedback to reporters and teams', 'Trend analysis and shared learning']),
                   dict(tab='Root Cause Analysis &amp; Event Review', k='Investigation', alt='Team analyzing an event on a whiteboard',
                        p='Structured review of serious and sentinel events to find the system factors behind them, with action plans that reduce the risk of recurrence.',
                        li=['Event review and RCA facilitation', 'Sentinel event response', 'Strong, measurable action plans', 'Follow-up on action completion']),
                   dict(tab='Clinical Risk Management', k='Risk', alt='Healthcare professionals reviewing risks together',
                        p='Proactive identification, assessment and control of clinical risks, so leaders know their biggest risks and how they are being managed.',
                        li=['Clinical risk register', 'Failure mode and effects analysis (FMEA)', 'High-risk process review', 'Risk reporting to leadership']),
                   dict(tab='Medication Safety', k='Medication', alt='Pharmacist checking medication',
                        p='Reducing medication errors across prescribing, dispensing, administration and monitoring, with a focus on high-alert medications.',
                        li=['High-alert and look-alike, sound-alike medications', 'Medication reconciliation', 'Medication error reporting and review', 'Safe storage and administration practice']),
                   dict(tab='Patient Safety Goals', k='Safety Goals', alt='Nurse confirming patient identification',
                        p='Implementing internationally recognized patient safety goals in daily practice, with compliance measured and reported.',
                        li=['Correct patient identification', 'Effective communication and handover', 'Safe surgery and procedures', 'Falls and pressure injury prevention']),
                   dict(tab='Credentialing, Privileging &amp; Peer Review', k='Medical Staff', alt='Physicians in discussion',
                        p='Making sure every practitioner is qualified and competent for the care they provide, with fair and structured peer review.',
                        li=['Credentialing and privileging processes', 'Ongoing professional practice evaluation', 'Peer review and morbidity and mortality reviews', 'Medical staff bylaws and rules']),
                   dict(tab='Safety Culture &amp; Teamwork', k='Culture', alt='Clinical team working together',
                        p='Building a just culture where staff speak up, report concerns and work as a team, supported by practical communication tools.',
                        li=['Safety culture assessment', 'Just culture principles', 'TeamSTEPPS and SBAR communication', 'Safety huddles and leadership walk-rounds']),
               ]),
    tool=dict(eye='Safety Toolkit', h2='Practical Tools for <em>Safer Care</em>',
              lead='We use proven patient safety and governance tools and choose the ones that fit your organization. Select a tool to see how it is used.',
              groups=[('Learning &amp; risk tools', [
                  ('RCA', 'Root Cause Analysis', 'Root Cause Analysis', 'A structured review of an event that looks beyond individual error to the system causes, and leads to actions that reduce the risk of it happening again.'),
                  ('FMEA', 'Failure Mode Analysis', 'Failure Mode and Effects Analysis', 'A proactive review of a high-risk process to find where it could fail and put safeguards in place before harm occurs.'),
                  ('RISK', 'Risk Register', 'Clinical Risk Register', 'A living record of the organization\'s clinical risks, their ratings, owners and controls, reviewed by leadership on a regular cycle.'),
                  ('M&amp;M', 'Morbidity &amp; Mortality', 'Morbidity and Mortality Review', 'Structured clinical review of adverse outcomes and deaths, focused on learning and improvement rather than blame.'),
              ]), ('Culture &amp; communication', [
                  ('JUST', 'Just Culture', 'Just Culture', 'A fair approach to accountability that separates system failures and honest mistakes from reckless behavior, so staff feel safe to report.'),
                  ('TEAM', 'TeamSTEPPS', 'TeamSTEPPS', 'An evidence-based teamwork system that improves communication and teamwork among healthcare professionals to support patient safety.'),
                  ('SBAR', 'Structured Handover', 'SBAR Communication', 'Situation, Background, Assessment, Recommendation: a simple structure for clear, concise communication about a patient.'),
                  ('HUDDLE', 'Safety Huddles', 'Safety Huddles', 'Short, regular team briefings to share safety concerns, plan for risks in the day ahead and escalate issues quickly.'),
              ])],
              link='Discuss your patient safety goals', small='Tools are selected to fit each organization. Training is adapted to the experience of your teams.'),
    journey=dict(eye='Our Approach', h2='From Assessment to a <em>Culture of Safety</em>',
                 lead='Every engagement follows a clear sequence, scaled to the size and complexity of your organization.',
                 steps=[('Assess', 'Review governance, safety systems, data and culture.'), ('Structure', 'Set up clear committees, roles and reporting.'), ('Implement', 'Put safety systems and tools into daily practice.'), ('Learn', 'Review events and risks, and act on what they show.'), ('Sustain', 'Monitor, assure and keep improving.')]),
    check=dict(eye='Patient Safety Self-Check', h2='How Mature Is Your <em>Safety System?</em>', btn='Discuss Your Safety Goals',
               items=[('Clear governance', 'A quality and safety committee reports to leadership or the board.'),
                      ('Incidents reported', 'Staff report incidents and near misses, and receive feedback.'),
                      ('Serious events reviewed', 'Serious events are investigated using a structured method.'),
                      ('Risk register in use', 'Clinical risks are recorded, owned and reviewed.'),
                      ('Safety goals monitored', 'Compliance with patient safety goals is measured.'),
                      ('Medication safety', 'Medication errors are reviewed and high-alert drugs controlled.'),
                      ('Credentialing current', 'Practitioner credentials and privileges are up to date.'),
                      ('Just culture', 'Staff feel safe to speak up about safety concerns.')],
               msgs=[['Getting started', 'A patient safety and governance assessment is a practical first step. It shows where you stand and what to prioritize.'],
                     ['Building foundations', 'Some foundations are in place. Clear governance structures and a reliable incident system can help the next phase.'],
                     ['Gaining momentum', 'Good progress. Stronger event review, risk management and feedback can turn reporting into real learning.'],
                     ['Mature and improving', 'Most areas are in place. Building safety culture and spreading learning across departments are natural next steps.']]),
    whofor=dict(h2='Support Wherever You Are on the <em>Safety Journey</em>',
                lead='From organizations setting up governance for the first time to those strengthening an established safety program, support is scaled to your needs.',
                cards=[('flag', 'Establishing Governance', 'Organizations setting up clinical governance structures and safety systems for the first time.'),
                       ('search', 'After a Serious Event', 'Organizations that want independent support to review an event and strengthen their systems.'),
                       ('users', 'Boards &amp; Leadership Teams', 'Leaders who want clearer assurance on the quality and safety of care.'),
                       ('shield', 'Accreditation Preparation', 'Organizations preparing for patient safety and governance standards in JCI or other surveys.')]),
    related=dict(ids=['02', '03', '01', '07'], lead='Patient safety and governance connect closely with quality improvement, infection prevention, accreditation and training.'),
    faq=[('What is clinical governance?', 'Clinical governance is the framework through which an organization is accountable for the quality and safety of care. It covers structures, roles, policies, risk management, audit, learning from events and the information leaders use to get assurance.'),
         ('Can you help us after a serious incident?', 'Yes. We can facilitate or support an independent, structured review of the event, help develop a strong action plan and support communication and follow-up.'),
         ('Will this create more paperwork for clinicians?', 'We aim for the opposite. Good governance keeps processes simple and focused on the few things that make care safer, so that clinicians spend time on improvement rather than forms.'),
         ('Do you work with boards and executives?', 'Yes. Leadership engagement is central to patient safety. We support boards and executive teams with governance design, safety reporting and leadership walk-rounds.'),
         ('Does this support accreditation?', 'Yes. Strong governance and patient safety systems are at the heart of JCI and other accreditation standards, so this work also builds readiness for survey.'),
         ('Is support provided on-site or remotely?', 'Engagements can combine on-site assessments, workshops and event reviews with remote coaching and progress meetings. The mix is agreed with you at the start.')],
    edu=dict(h2='Interactive Huddles with <em>Patient Care Staff</em>',
             lead='Nursing is central to how healthcare organizations improve outcomes, lead change and deliver high-quality care. Nurses are at the center of healthcare delivery, so we focus on the growth and development of nursing staff through bedside huddles and webinars.',
             pts=[('Bedside and unit huddles', 'Short, interactive sessions with patient care staff on safety goals and real cases.'),
                  ('Orientation and refresher training', 'Accreditation standards and evidence-based clinical practices.'),
                  ('Department champions', 'We develop champions within each department and lead onsite workshops.'),
                  ('Simulation and tracers', 'Scenario-based training that prepares teams for tracers and real events.')],
             photos=[('Interactive huddle with patient care staff at a nurses station', 'center 40%'), ('Huddle with patient care staff in a clinical unit', 'center 30%')]),
    cta=('Start Your <em>Patient Safety</em> Conversation', 'patient safety and governance goals'),
)

# ============================================================ 05 HOSPITAL COMMISSIONING & OPERATIONS
HCO = dict(
    slug='hco', name='Hospital Commissioning &amp; Operations', opt='Hospital Commissioning &amp; Operations',
    hero=dict(crumb='Hospital Commissioning &amp; Operations', tag='Service 05 · Commissioning',
              h1='Hospital Commissioning &amp; <em>Operations</em>',
              hp='Commissioning and recommissioning of healthcare facilities through a 14-phase road map, from governance and regulatory readiness to a safe operational launch, with a defined output at every phase.',
              ticks=['14-phase road map', 'Go/No-Go assessment', '30/60/90-day surveillance'],
              alt1='Project team reviewing hospital plans', alt2='Modern hospital interior ready for patients',
              fc=('build', 'Ready before day one', 'A defined output at every phase of commissioning')),
    nav=[('sp-overview', 'Overview'), ('sp-scope', 'What We Cover'), ('sp-roadmap', 'Road Map'), ('sp-journey', 'Stages'), ('sp-check', 'Self-Check'), ('sp-for', "Who It's For"), ('sp-edu', 'Staff Training'), ('sp-faq', 'FAQ')],
    ov=dict(alt='Hospital leaders and engineers reviewing a new facility',
            q=('Open safely, not just on time', 'Every system, policy and team is tested before the first patient arrives.'),
            h2='From Building to a <em>Safe, Working Hospital</em>',
            lead='Opening or reopening a healthcare facility means much more than finishing construction. We guide owners and leadership teams through commissioning, so that the building, equipment, people and processes are all ready for safe patient care.',
            sm='Our 14-phase road map covers governance, regulatory approvals, infrastructure, infection prevention, equipment, clinical services, policies, workforce, supply chain, emergency testing and simulation, through to a Go/No-Go decision, a controlled opening and post-opening surveillance.',
            pts=[('steps', 'A structured road map', '14 phases, each with clear key activities and an expected output.'),
                 ('shield', 'Safety built in', 'Infection prevention, life safety and emergency readiness verified before opening.'),
                 ('chart', 'Measured launch', 'A Go/No-Go recommendation, then a 30/60/90-day performance dashboard.')]),
    scope=dict(h2='End-to-End <em>Commissioning</em> Support', aria='Commissioning support areas',
               lead='Support covers new facilities, recommissioning after renovation or closure, and new service lines. Select an area to see what it typically includes.',
               tabs=[
                   dict(tab='Governance &amp; Regulatory Readiness', k='Governance', alt='Leadership team planning a new facility',
                        p='Setting up the commissioning committee, scope and accountability, and making sure every license, approval and permit is in place.',
                        li=['Commissioning charter and master schedule', 'Scope, services, bed capacity and population', 'Facility and professional licensing', 'Regulatory readiness matrix']),
                   dict(tab='Facility &amp; Infrastructure Verification', k='Infrastructure', alt='Engineers inspecting hospital infrastructure',
                        p='Verifying that the building and its systems are complete and working, with deficiencies recorded and tracked to closure.',
                        li=['HVAC, electrical and emergency power', 'Water, medical gases and drainage', 'Fire, nurse-call and access control systems', 'Engineering commissioning report']),
                   dict(tab='Infection Prevention &amp; Environment', k='IPC', alt='Clean clinical area prepared for opening',
                        p='Confirming that ventilation, water safety, isolation capability, cleaning and sterilization pathways support safe care from day one.',
                        li=['Ventilation and pressure relationships', 'Water safety and Legionella risk', 'Isolation capability and hand-hygiene infrastructure', 'IPC and environmental readiness report']),
                   dict(tab='Equipment &amp; Technology', k='Equipment', alt='Medical equipment being installed and tested',
                        p='Inventory, installation, testing and calibration of medical equipment, and testing of IT, EHR, alarms and communication systems.',
                        li=['Medical equipment testing and calibration', 'Preventive maintenance validation', 'EHR, medication systems and alarms', 'Cybersecurity and backup systems']),
                   dict(tab='Clinical Services &amp; Policies', k='Clinical', alt='Clinical team preparing a service for opening',
                        p='Defining the scope of each service, patient pathways and clinical protocols, supported by an approved library of policies and SOPs.',
                        li=['Service scope and patient pathways', 'Clinical protocols and medication management', 'Governance policies and clinical SOPs', 'Departmental clinical-readiness sign-off']),
                   dict(tab='Workforce &amp; Supply Chain', k='Workforce', alt='Staff orientation in a new hospital',
                        p='Making sure the right staff are in place, credentialed and trained, and that supplies and medications are ready.',
                        li=['Staffing levels, credentials and privileges', 'Orientation, competency and mandatory training', 'Approved suppliers and par levels', 'Medication, cold-chain and sterile supplies']),
                   dict(tab='Emergency Testing &amp; Simulation', k='Testing', alt='Team running a simulation exercise',
                        p='Testing emergency and business continuity plans and running simulations and operational tracers before patients arrive.',
                        li=['Fire, evacuation and disaster drills', 'Utility failure and IT downtime tests', 'Mock admissions, transfers and emergencies', 'Simulation findings and readiness score']),
                   dict(tab='Opening &amp; Operations', k='Operations', alt='Hospital corridor in daily operation',
                        p='A multidisciplinary readiness assessment and Go/No-Go decision, a controlled opening and close monitoring of early operations.',
                        li=['Mock survey and leadership sign-off', 'Phased admissions and command-center support', 'Rapid escalation pathways', '30/60/90-day performance dashboard']),
               ]),
    journey=dict(eye='Commissioning Stages', h2='Five Stages to <em>Stable Operations</em>',
                 lead='The 14 phases group into five stages. Many phases run in parallel, coordinated through one master schedule.',
                 steps=[('Initiate', 'Phases 1 to 2: governance, scope and regulatory readiness.'), ('Verify', 'Phases 3 to 5: infrastructure, IPC and equipment.'), ('Prepare', 'Phases 6 to 9: services, policies, workforce and supplies.'), ('Test', 'Phases 10 to 12: drills, simulation and Go/No-Go.'), ('Open &amp; Sustain', 'Phases 13 to 14: controlled opening and surveillance.')]),
    check=dict(eye='Opening Readiness Self-Check', h2='How Ready Is Your <em>Facility to Open?</em>', btn='Discuss Your Opening Plans',
               items=[('Commissioning governance', 'A commissioning committee and master schedule are in place.'),
                      ('Approvals tracked', 'Licenses, permits and approvals are tracked in one matrix.'),
                      ('Systems verified', 'Building systems have been tested and deficiencies listed.'),
                      ('IPC review done', 'Ventilation, water safety and isolation have been assessed.'),
                      ('Equipment accepted', 'Medical equipment is tested, calibrated and recorded.'),
                      ('Policies approved', 'Clinical policies and SOPs are approved and available.'),
                      ('Staff competent', 'Staff are credentialed, oriented and competency-assessed.'),
                      ('Drills completed', 'Emergency drills and simulations have been run.')],
               msgs=[['Getting started', 'A commissioning readiness review is a practical first step. It sets out the phases, owners and schedule to opening.'],
                     ['Building foundations', 'Some foundations are in place. A full readiness matrix can show the remaining gaps across all 14 phases.'],
                     ['Gaining momentum', 'Good progress. Drills, simulations and operational tracers can confirm what is ready and what still needs work.'],
                     ['Approaching opening', 'Most areas are in place. A final readiness assessment and Go/No-Go review are the natural next steps.']]),
    whofor=dict(h2='Support for <em>Every Kind of Opening</em>',
                lead='From greenfield hospitals to reopening after renovation, support is scaled to your facility and timeline.',
                cards=[('build', 'New Hospitals &amp; Facilities', 'Owners and investors preparing to open a new hospital, clinic or specialty center.'),
                       ('refresh', 'Recommissioning', 'Facilities reopening after renovation, closure, relocation or a major incident.'),
                       ('layers', 'New Service Lines', 'Organizations adding new departments, wards or clinical services.'),
                       ('brief', 'Operational Improvement', 'Recently opened facilities that want to stabilize and strengthen operations.')]),
    related=dict(ids=['03', '04', '01', '07'], lead='Commissioning draws on infection prevention, patient safety, accreditation and workforce training.'),
    faq=[('When should we bring in commissioning support?', 'As early as possible, ideally during design and construction. Early involvement means infection prevention, regulatory and operational requirements are built in, rather than corrected late.'),
         ('What is the difference between commissioning and recommissioning?', 'Commissioning prepares a new facility for its first patients. Recommissioning prepares an existing facility to reopen safely after renovation, closure, relocation or a major incident. The same road map applies, scaled to the situation.'),
         ('What does the Go/No-Go assessment involve?', 'A multidisciplinary mock survey near the end of commissioning reviews high-risk deficiencies and verifies corrective actions. It results in a clear recommendation and leadership sign-off before opening.'),
         ('Do you work with our architects, contractors and engineers?', 'Yes. We work alongside your project team and focus on clinical, regulatory, infection prevention and operational readiness, so the building is ready for safe care.'),
         ('What happens after opening?', 'Phase 14 covers post-opening surveillance of incidents, falls, medication events, infections, pressure injuries, staffing, transfers, mortality, complaints and equipment failures, reported through a 30/60/90-day performance dashboard.'),
         ('Is support provided on-site or remotely?', 'Commissioning usually needs on-site work, especially for walk-throughs, drills and the readiness assessment, combined with remote planning and progress meetings. The mix is agreed with you at the start.')],
    edu=dict(h2='Preparing <em>Your People</em> for Opening Day',
             lead='A new or reopened facility is only as ready as its teams. During commissioning we conduct orientation and refresher training on standards and evidence-based clinical practices, and use simulation and scenario-based training for tracers.',
             pts=[('Orientation for new teams', 'Standards, policies and evidence-based clinical practices before opening.'),
                  ('Simulation and tracers', 'Scenario-based training for mock admissions, emergencies and operational tracers.'),
                  ('Department champions', 'We develop champions within each department and lead onsite workshops.'),
                  ('Leadership engagement', 'Working sessions with executive and clinical leaders on readiness and sign-off.')],
             photos=[('Leadership working session around a conference table', ''), ('Workshop with physicians and clinical leaders', 'center 30%')]),
    cta=('Start Your <em>Commissioning</em> Conversation', 'commissioning plans'),
)

PAGES = [EPI, PSG, HCO]

EXTRA_SYM = '''<symbol id="rx-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>'''

RM_CSS = open('roadmap.css', encoding='utf-8').read()
EDU_CSS = open('edu.css', encoding='utf-8').read()
RM_JS = open('roadmap.js', encoding='utf-8').read()


def body(p):
    s = hero(p['hero']) + subnav(p['nav']) + overview(p['ov']) + explorer(p['scope'])
    if p['slug'] == 'hco':
        s += roadmap()
    else:
        s += toolkit(p['tool'])
    s += journey(p['journey']) + selfcheck(p['check']) + whofor(p['whofor']) + education(p['edu']) + related(p['related']) + faq(p['faq'])
    return s


def build_page(p, imgmap, note):
    h = BASE
    a = h.index('    <!-- PAGE HERO -->')
    b = h.index('    <!-- CTA + FORM')
    h = h[:a] + body(p).lstrip('\n') + '\n' + h[b:]
    # CTA
    h, n = re.subn(r'Start Your <em>Quality Improvement</em> Conversation', p['cta'][0], h); assert n == 1
    h, n = re.subn(r'discuss your clinical quality goals', 'discuss your ' + p['cta'][1], h); assert n == 1
    h = h.replace('<option selected>Clinical Quality Improvement</option>', '<option>Clinical Quality Improvement</option>')
    o = f'<option>{p["opt"]}</option>'
    assert h.count(o) == 1, o
    h = h.replace(o, f'<option selected>{p["opt"]}</option>')
    # icons
    h = h.replace('</defs></svg>', EXTRA_SYM + '\n</defs></svg>', 1)
    h = h.replace('</style>', EDU_CSS + '\n</style>', 1)
    if p['slug'] == 'hco':
        h = h.replace('</style>', RM_CSS + '\n</style>', 1)
        h = h.replace('        /* readiness self-check */', RM_JS + '\n        /* readiness self-check */', 1)
        assert 'sp-rmt' in h.split('<script>')[1]
    # header comment: replace the CQI notes with this page's note
    top = h.index('<link rel="preconnect"')
    h = note + '\n' + h[top:]
    # images
    keys = sorted(set(re.findall(r'\{\{IMG:([a-z0-9]+)\}\}', h)))
    for k in keys:
        h = h.replace('{{IMG:%s}}' % k, imgmap[k])
    assert '{{IMG' not in h
    return h, keys
