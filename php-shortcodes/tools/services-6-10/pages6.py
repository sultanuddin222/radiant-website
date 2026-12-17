# -*- coding: utf-8 -*-
"""Service pages 06-10 (Medical Tourism, Capacity Building, Aesthetic Medicine, Webinars & Seminars,
Occupational Medicine & Employee Health). Same layout and components as pages 03-05 (pages.py / content.py).
Images are {{IMG:key}} tokens, filled from imgs6.py."""
import re, sys
sys.path.insert(0, '.')
from content import *
from content import REL
from pages import BASE, EXTRA_SYM, EDU_CSS, RM_CSS, RM_JS

REL.update({
    '06': ('/services/medical-tourism/', 'globe', 'Medical Tourism &amp; International Healthcare', 'International patient programs built on quality, safety and continuity of care.'),
    '08': ('/services/aesthetic-medicine-plastic-surgery/', 'spark', 'Aesthetic Medicine &amp; Plastic Surgery', 'Clinic setup, safety systems and accreditation readiness for aesthetic services.'),
    '09': ('/services/webinars-seminars/', 'screen', 'Webinars &amp; Seminars', 'Live and on-site education sessions for healthcare leaders and clinical teams.'),
    '10': ('/services/occupational-medicine-employee-health/', 'brief', 'Occupational Medicine &amp; Employee Health', 'Corporate employee health, injury prevention and workers’ compensation programs.'),
})

CLOCK = '<svg class="ico"><use href="#rx-clock"/></svg>'

# ============================================================ 06 MEDICAL TOURISM & INTERNATIONAL HEALTHCARE
MT = dict(
    slug='mt', name='Medical Tourism &amp; International Healthcare', opt='Medical Tourism &amp; International Healthcare',
    hero=dict(crumb='Medical Tourism &amp; International Healthcare', tag='Service 06 · International Healthcare',
              h1='Medical Tourism &amp; <em>International Healthcare</em>',
              hp='Helping hospitals and clinics build international patient programs that are safe, well coordinated and trusted, from the first inquiry to follow-up after the patient returns home.',
              ticks=['International patient pathways', 'Quality &amp; safety readiness', 'Continuity of care'],
              fc=('globe', 'Care without borders', 'One standard of care for every patient, local or international')),
    nav=[('sp-overview', 'Overview'), ('sp-scope', 'What We Cover'), ('sp-roadmap', 'Patient Pathway'), ('sp-journey', 'Program Cycle'), ('sp-check', 'Self-Check'), ('sp-for', "Who It's For"), ('sp-faq', 'FAQ')],
    ov=dict(q=('Trust travels further', 'International patients choose providers they can trust with their care, their safety and their recovery.'),
            h2='International Patients, <em>One Standard of Care</em>',
            lead='We help healthcare organizations design and strengthen international patient programs, so that patients who travel for care receive the same quality, safety and continuity as local patients.',
            sm='Our work connects clinical quality, patient safety and accreditation readiness with the practical side of international care: coordination, communication, logistics and follow-up. We work with your leadership, clinical teams and international patient office to build a program that is safe and sustainable.',
            pts=[('shield', 'Quality and safety first', 'International services built on clinical governance, patient safety and recognized standards.'),
                 ('steps', 'A clear patient pathway', 'Every step defined, from inquiry and medical review to discharge and follow-up.'),
                 ('users', 'Coordinated teams', 'Clinical, administrative and partner roles that work together around the patient.')]),
    scope=dict(h2='Building a Trusted <em>International Patient Program</em>', aria='Medical tourism support areas',
               lead='Support is tailored to your services, your target markets and your current international activity. Select an area to see what it typically includes.',
               tabs=[
                   dict(tab='Program Strategy &amp; Market Focus', k='Strategy',
                        p='Defining which services to offer international patients, which markets to focus on and what your organization needs in place to serve them well.',
                        li=['Service-line and capability review', 'Target market and referral-source analysis', 'Program goals, governance and accountability', 'Implementation roadmap']),
                   dict(tab='International Patient Office', k='Patient Office',
                        p='Setting up or strengthening the team that is the international patient’s single point of contact before, during and after treatment.',
                        li=['Roles, staffing and responsibilities', 'Inquiry handling and response times', 'Case management and record keeping', 'Interpreter and translation arrangements']),
                   dict(tab='Patient Pathways &amp; Care Coordination', k='Pathways',
                        p='Designing clear pathways for international patients, with defined handovers between the patient office, clinical teams and support services.',
                        li=['Pre-arrival medical review', 'Admission and treatment pathways', 'Communication with patients and families', 'Discharge planning from admission']),
                   dict(tab='Clinical Quality &amp; Accreditation Readiness', k='Quality',
                        p='Making sure the services offered to international patients meet recognized quality and safety standards, and are ready for accreditation review.',
                        li=['Gap assessment against applicable standards', 'Clinical outcome and complication monitoring', 'Infection prevention and patient safety review', 'International patient standards readiness']),
                   dict(tab='Travel, Arrival &amp; Logistics', k='Logistics',
                        p='Coordinating the practical steps that make travel for care safe and predictable, working with the partners your program relies on.',
                        li=['Visa and invitation letter processes', 'Airport transfer and accommodation coordination', 'Facilitator and partner agreements', 'Fitness-to-travel considerations']),
                   dict(tab='Patient Experience &amp; Facilities', k='Experience',
                        p='Reviewing the international patient experience from arrival to departure, including rooms, services and the support offered to families.',
                        li=['Patient journey walk-through', 'Room, amenity and service review', 'Cultural, dietary and language needs', 'Patient feedback and complaints process']),
                   dict(tab='Family &amp; Companion Support', k='Families',
                        p='Planning for the family members and companions who travel with patients, so they are informed, supported and involved in care.',
                        li=['Companion information and orientation', 'Communication and consent in the patient’s language', 'Pediatric and family-centered arrangements', 'Support services during the stay']),
                   dict(tab='Continuity of Care &amp; Follow-Up', k='Follow-Up',
                        p='Making sure care continues safely after the patient returns home, with clear information for the patient and their home physician.',
                        li=['Medical summary and handover to the home physician', 'Remote follow-up schedule', 'Complications management pathway', 'Outcome and satisfaction tracking']),
               ]),
    road=dict(id='sp-roadmap', eye='International Patient Pathway', h2='Every Step of the <em>Patient Journey</em>',
              lead='The pathway we help you build for international patients. Each step has defined activities and a clear output, so your teams know exactly what happens and who is responsible. Select a step to see its detail.',
              aria='International patient pathway steps', unit='Step', outlbl='Output', bg=True,
              note='Pathway steps are adapted to your services, your markets and the regulations that apply in your country.',
              items=[
                  ('Inquiry &amp; Medical Review', 'search', ['A single point of contact for international inquiries', 'Secure collection of medical records and imaging', 'Clinical review by the treating specialty', 'Agreed response times'], 'Inquiry and medical-review protocol', 'doc'),
                  ('Treatment Plan &amp; Estimate', 'doc', ['Written treatment plan and expected length of stay', 'Transparent estimate of what is included', 'Consent information in the patient’s language', 'Fitness-to-travel review'], 'Treatment plan and estimate templates', 'check'),
                  ('Travel &amp; Arrival', 'globe', ['Visa and invitation letters', 'Airport transfer and accommodation coordination', 'Interpreter arrangements', 'Arrival briefing for the patient and companions'], 'Arrival and logistics checklist', 'check'),
                  ('Admission &amp; Treatment', 'heart', ['Registration and identity verification', 'Pre-procedure assessment', 'Care to the same standards as local patients', 'Daily communication with the patient and family'], 'International admission pathway', 'layers'),
                  ('Recovery &amp; Discharge', 'refresh', ['Discharge planning from admission', 'Medication and wound-care instructions', 'Medical summary for the home physician', 'Fitness-to-fly review'], 'Discharge and handover pack', 'doc'),
                  ('Follow-Up &amp; Continuity', 'users', ['Remote follow-up schedule', 'Communication with the home physician', 'Complications management pathway', 'Patient feedback and outcome tracking'], 'Continuity-of-care arrangements', 'chart'),
              ]),
    journey=dict(eye='Program Cycle', h2='From Strategy to a <em>Sustainable Program</em>',
                 lead='Every engagement follows a clear cycle, scaled to the size of your organization and your international ambitions.',
                 steps=[('Assess', 'Review services, capabilities and current international activity.'), ('Design', 'Define markets, pathways, roles and governance.'), ('Prepare', 'Train teams and put policies, partners and tools in place.'), ('Launch', 'Open or relaunch the program with close monitoring.'), ('Improve', 'Track outcomes and feedback, and keep improving.')]),
    check=dict(eye='International Program Self-Check', h2='How Ready Is Your <em>International Program?</em>', btn='Discuss Your International Program',
               items=[('Clear strategy', 'Services and target markets for international patients are defined.'),
                      ('Dedicated team', 'An international patient office acts as a single point of contact.'),
                      ('Medical review', 'Records are reviewed by the treating specialty before arrival.'),
                      ('Transparent estimates', 'Patients receive a written plan and estimate before they travel.'),
                      ('Language support', 'Interpreters and translated information are available.'),
                      ('Same standards', 'International patients follow the same quality and safety processes.'),
                      ('Planned follow-up', 'Discharge summaries and follow-up are arranged before departure.'),
                      ('Outcomes tracked', 'Outcomes, complications and feedback are monitored.')],
               msgs=[['Getting started', 'A program assessment is a practical first step. It shows what is needed to welcome international patients safely.'],
                     ['Building foundations', 'Some foundations are in place. A defined patient pathway and clear roles can focus the next phase.'],
                     ['Gaining momentum', 'Good progress. Stronger follow-up and outcome tracking can build the trust that international patients look for.'],
                     ['Mature and improving', 'Most areas are in place. Accreditation readiness and wider market development are natural next steps.']]),
    whofor=dict(h2='Support for <em>Every Stage</em> of Your Program',
                lead='From organizations exploring international services to those strengthening an established program, support is scaled to your needs.',
                cards=[('flag', 'New International Programs', 'Hospitals and clinics planning to welcome international patients for the first time.'),
                       ('chart', 'Growing Programs', 'Organizations that want to strengthen and expand an existing international service.'),
                       ('shield', 'Quality &amp; Accreditation Focus', 'Providers preparing their international services for accreditation review.'),
                       ('globe', 'Health Systems &amp; Investors', 'Groups and investors developing healthcare destinations and international services.')]),
    related=dict(ids=['01', '02', '04', '08'], lead='International patient programs depend on accreditation readiness, clinical quality and patient safety.'),
    faq=[('Do you arrange travel or treatment for patients?', 'No. We are a healthcare consultancy. We help hospitals and clinics build and strengthen their own international patient programs, including the partners and processes they rely on.'),
         ('Do we need accreditation to serve international patients?', 'Requirements differ by country and market. Many international patients and referral partners look for recognized accreditation, and we can help you assess and prepare for the standards that fit your goals.'),
         ('Which markets do you focus on?', 'We work with organizations serving international patients across our priority regions, including the United States, the GCC and Southeast Asia. Market focus is agreed with you based on your services and goals.'),
         ('How do you keep care safe after the patient returns home?', 'We help you plan continuity of care from the start: discharge summaries for the home physician, a remote follow-up schedule and a clear pathway for managing complications.'),
         ('Can you review an existing international program?', 'Yes. A program review looks at your pathway, team, partners, quality and patient experience, and results in a prioritized improvement plan.'),
         ('Is support provided on-site or remotely?', 'Engagements can combine on-site walk-throughs and workshops with remote planning, document review and progress meetings. The mix is agreed with you at the start.')],
    cta=('Start Your <em>International Healthcare</em> Conversation', 'international patient program goals'),
)

# ============================================================ 07 HEALTHCARE CAPACITY BUILDING
HCB = dict(
    slug='hcb', name='Healthcare Capacity Building', opt='Healthcare Capacity Building',
    hero=dict(crumb='Healthcare Capacity Building', tag='Service 07 · Capacity Building',
              h1='Healthcare <em>Capacity Building</em>',
              hp='Developing the knowledge, skills and leadership your teams need to deliver safe, high-quality care, and to keep improving long after our support ends.',
              ticks=['Staff training &amp; education', 'Simulation-based learning', 'Leadership development'],
              fc=('users', 'Skills that stay', 'Building lasting capability inside your own teams')),
    nav=[('sp-overview', 'Overview'), ('sp-scope', 'What We Cover'), ('sp-standards', 'Learning Formats'), ('sp-journey', 'Approach'), ('sp-check', 'Self-Check'), ('sp-for', "Who It's For"), ('sp-edu', 'Education'), ('sp-faq', 'FAQ')],
    ov=dict(q=('People make systems work', 'Standards and policies only improve care when teams have the skills and confidence to apply them.'),
            h2='Stronger Teams, <em>Better Care</em>',
            lead='We help healthcare organizations build the capability of their clinical, nursing and leadership teams through structured education, hands-on training and coaching that fits the way they work.',
            sm='Capacity building is part of every Radiant engagement and is also available as a program in its own right. We focus on quality, patient safety, infection prevention and accreditation standards, delivered in the units where care happens.',
            pts=[('target', 'Built on real needs', 'Training plans based on a review of your teams’ current skills and priorities.'),
                 ('users', 'Learning by doing', 'Simulation, scenarios and workshops alongside classroom and online sessions.'),
                 ('refresh', 'Capability that lasts', 'Champions and trainers inside your organization who keep learning going.')]),
    scope=dict(h2='Comprehensive <em>Capacity Building</em> Support', aria='Capacity building support areas',
               lead='Programs are tailored to your teams, your services and your goals. Select an area to see what it typically includes.',
               tabs=[
                   dict(tab='Training Needs Analysis', k='Needs Analysis',
                        p='A structured review of current knowledge and skills across your teams, so training focuses on the gaps that matter most for safe care.',
                        li=['Review of roles, competencies and current training', 'Interviews and workshops with leaders and staff', 'Priority skills and knowledge gaps', 'Training plan and schedule']),
                   dict(tab='Clinical Skills &amp; Simulation', k='Simulation',
                        p='Hands-on simulation and scenario-based training that lets teams practice high-risk situations safely before they meet them in real care.',
                        li=['Simulation and scenario-based training', 'Tracer exercises for accreditation readiness', 'Emergency and deterioration scenarios', 'Debriefing and learning points']),
                   dict(tab='Leadership &amp; Management Development', k='Leadership',
                        p='Developing the leaders who set priorities, guide change and hold teams accountable for quality and safety.',
                        li=['Quality and safety leadership', 'Leading change and improvement', 'Leadership rounding and staff engagement', 'Team communication and decision making']),
                   dict(tab='Quality, Safety &amp; IPC Education', k='Standards',
                        p='Orientation and refresher training on quality, patient safety, infection prevention and accreditation standards, linked to everyday practice.',
                        li=['Orientation and refresher training on standards', 'Evidence-based clinical practices', 'Patient safety and incident reporting', 'Infection prevention fundamentals']),
                   dict(tab='Train-the-Trainer &amp; Champions', k='Champions',
                        p='Developing champions within each department and preparing your own trainers, so education continues after our engagement ends.',
                        li=['Champion selection and role definition', 'Train-the-trainer workshops', 'Teaching materials and session plans', 'Ongoing coaching for champions']),
                   dict(tab='Nursing Development', k='Nursing',
                        p='Nurses are at the center of healthcare delivery. We focus on the growth and development of nursing staff through bedside huddles, workshops and webinars.',
                        li=['Bedside huddles with patient care staff', 'Nursing quality and safety practices', 'Clinical leadership for charge nurses', 'Nursing webinars and refresher sessions']),
                   dict(tab='Mentoring &amp; Coaching', k='Coaching',
                        p='One-to-one and small-group coaching for leaders, quality teams and infection prevention staff as they take on new responsibilities.',
                        li=['Coaching for quality and safety leads', 'Support for new managers', 'Project and improvement coaching', 'Regular progress reviews']),
               ]),
    tool=dict(eye='Learning Formats', h2='The Right Format for <em>Every Team</em>', bg=False,
              lead='Programs combine formats to suit your teams, shifts and goals. Select a format to see how it is used.',
              groups=[('In the workplace', [
                  ('ORI', 'Orientation', 'Orientation Training', 'Introduces new staff to standards, policies and evidence-based clinical practices before they start, so safe habits are set from the first day.'),
                  ('REF', 'Refresher Training', 'Refresher Training', 'Regular updates that keep knowledge current as standards, regulations and evidence change.'),
                  ('SIM', 'Simulation', 'Simulation &amp; Scenario-Based Training', 'Realistic scenarios, including tracers and emergencies, that let teams practice and debrief in a safe setting.'),
                  ('HUD', 'Bedside Huddles', 'Bedside Huddles', 'Short, focused sessions with patient care staff in their own unit, built around real situations and current priorities.'),
                  ('WKS', 'Onsite Workshops', 'Onsite Workshops', 'Interactive working sessions on a topic or project, led onsite with the teams who will put the learning into practice.'),
              ]), ('Beyond the unit', [
                  ('WEB', 'Webinars', 'Webinars', 'Live online sessions that reach teams across sites and shifts, with time for questions and discussion.'),
                  ('CHM', 'Champions', 'Department Champions', 'Staff in each department trained to lead by example, support colleagues and keep improvement going.'),
                  ('TTT', 'Train-the-Trainer', 'Train-the-Trainer', 'Preparing your own educators with the skills, materials and confidence to deliver training themselves.'),
                  ('MEN', 'Mentoring', 'Mentoring &amp; Coaching', 'Ongoing support for leaders and specialists as they apply new skills in their roles.'),
              ])],
              link='Discuss your training goals', small='Formats, topics and schedules are agreed with you and fitted around your services and shift patterns.'),
    journey=dict(eye='Our Approach', h2='From Needs Analysis to <em>Lasting Capability</em>',
                 lead='Every program follows a clear cycle, scaled to the size of your teams and your goals.',
                 steps=[('Assess', 'Review current skills, roles and training needs.'), ('Plan', 'Agree priorities, formats and a training schedule.'), ('Deliver', 'Train, simulate and coach in the workplace.'), ('Evaluate', 'Check knowledge, competency and practice change.'), ('Sustain', 'Hand over to champions and in-house trainers.')]),
    check=dict(eye='Capacity Building Self-Check', h2='How Strong Is Your <em>Learning Culture?</em>', btn='Discuss Your Training Needs',
               items=[('Needs reviewed', 'Training needs are reviewed at least once a year.'),
                      ('Orientation in place', 'New staff complete orientation on standards and policies.'),
                      ('Regular refreshers', 'Refresher training keeps knowledge current.'),
                      ('Simulation used', 'Teams practice high-risk situations through simulation.'),
                      ('Champions active', 'Each department has trained champions.'),
                      ('Leaders developed', 'Managers receive leadership and quality training.'),
                      ('Competency checked', 'Competencies are assessed and recorded.'),
                      ('Impact measured', 'The effect of training on practice is evaluated.')],
               msgs=[['Getting started', 'A training needs analysis is a practical first step. It shows where education will make the biggest difference.'],
                     ['Building foundations', 'Some foundations are in place. A structured training plan and department champions can focus the next phase.'],
                     ['Gaining momentum', 'Good progress. Simulation, coaching and measuring impact can turn training into lasting practice change.'],
                     ['Mature and improving', 'Most areas are in place. Train-the-trainer programs and leadership development are natural next steps.']]),
    whofor=dict(h2='Support for <em>Every Team</em>',
                lead='From new facilities preparing their first teams to established organizations strengthening their education programs, support is scaled to your needs.',
                cards=[('build', 'New Facilities', 'Organizations preparing new teams for opening, with orientation and competency programs.'),
                       ('shield', 'Accreditation Preparation', 'Hospitals preparing staff for accreditation standards, tracers and surveys.'),
                       ('heart', 'Nursing &amp; Clinical Teams', 'Units that want to strengthen practice through huddles, simulation and coaching.'),
                       ('brief', 'Leaders &amp; Managers', 'Executives and managers developing quality and safety leadership skills.')]),
    edu=dict(h2='Education and <em>Empowerment</em>',
             lead='During our consultancy period, we conduct orientation and refresher training on standards and evidence-based clinical practices, use simulation and scenario-based training for tracers, and work directly with staff in the units where care happens.',
             pts=[('Orientation and refresher training', 'Standards and evidence-based clinical practices for clinical and support staff.'),
                  ('Simulation and scenario-based training', 'Tracers, emergencies and everyday situations practiced safely.'),
                  ('Champions in every department', 'We develop champions within each department and lead onsite workshops.'),
                  ('Nursing growth and development', 'Bedside huddles and webinars that put nurses at the center of improvement.')],
             photos=[('Radiant Healthcare training session with healthcare professionals', ''), ('Physician explaining a diagnosis to a patient', '')], cap=None),
    related=dict(ids=['09', '01', '02', '03'], lead='Capacity building supports every service, especially accreditation, quality improvement and infection prevention.'),
    faq=[('Is training only part of a wider consulting engagement?', 'Training is part of most Radiant engagements, and capacity building is also available as a program in its own right. The scope is agreed with you at the start.'),
         ('Who delivers the training?', 'Programs are led by Dr. Ashraf Khan, MD, MPH, MBA, and Radiant consultants with experience in quality, patient safety, infection prevention and accreditation.'),
         ('Can training be delivered onsite?', 'Yes. Much of our training happens onsite, in workshops, simulations and bedside huddles. Webinars and online sessions can reach teams across sites and shifts.'),
         ('How do you make sure training changes practice?', 'We link training to real priorities, use simulation and huddles in the workplace, develop department champions and check competency and practice after training.'),
         ('Can you train our own trainers?', 'Yes. Train-the-trainer programs prepare your educators and champions to continue the training themselves, with materials and coaching.'),
         ('Do you provide certificates?', 'Attendance records and session materials can be provided. Any formal certification or continuing education credit depends on the program and is confirmed with you in advance.')],
    cta=('Start Your <em>Capacity Building</em> Conversation', 'training and development goals'),
)

# ============================================================ 08 AESTHETIC MEDICINE & PLASTIC SURGERY
AES = dict(
    slug='aes', name='Aesthetic Medicine &amp; Plastic Surgery', opt='Aesthetic Medicine &amp; Plastic Surgery',
    hero=dict(crumb='Aesthetic Medicine &amp; Plastic Surgery', tag='Service 08 · Business Development &amp; Accreditation',
              h1='Aesthetic Medicine &amp; <em>Plastic Surgery</em>',
              hp='Helping aesthetic clinics and plastic surgery practices set up, grow and prepare for accreditation, with safety, quality and patient experience built into every service.',
              ticks=['Clinic setup &amp; growth', 'Safety &amp; clinical governance', 'Accreditation readiness'],
              fc=('spark', 'Beautiful results, safely', 'Business growth built on safety and quality')),
    nav=[('sp-overview', 'Overview'), ('sp-scope', 'What We Cover'), ('sp-roadmap', 'Consulting Roadmap'), ('sp-journey', 'Approach'), ('sp-check', 'Self-Check'), ('sp-for', "Who It's For"), ('sp-faq', 'FAQ')],
    ov=dict(q=('Safety is the best reputation', 'Patients choose aesthetic providers they trust, and trust is built on safe, consistent care.'),
            h2='Growth Built on <em>Safety and Quality</em>',
            lead='We help aesthetic medicine clinics and plastic surgery practices plan their services, build strong clinical governance and safety systems, and prepare for licensing and accreditation.',
            sm='Our work is led by Dr. Ashraf Khan, MD, MPH, MBA, and combines business development with the quality, patient safety and infection prevention expertise that aesthetic services need. We work with owners, medical directors and clinic teams from planning to stable operations.',
            pts=[('chart', 'Business development', 'Service strategy, clinic setup and growth plans grounded in a clear market review.'),
                 ('shield', 'Safety systems', 'Policies, protocols and emergency readiness for every procedure you offer.'),
                 ('award', 'Accreditation readiness', 'Preparation for licensing and the accreditation standards that fit your services.')]),
    scope=dict(h2='Comprehensive <em>Aesthetic Clinic</em> Support', aria='Aesthetic medicine support areas',
               lead='Support is tailored to your services, your setting and your stage of development. Select an area to see what it typically includes.',
               tabs=[
                   dict(tab='Clinic Setup &amp; Business Development', k='Business',
                        p='Planning a new clinic or new service line, or growing an existing practice, with a clear strategy and a realistic implementation roadmap.',
                        li=['Market and service-line review', 'Scope of procedures and service strategy', 'Clinic layout and patient flow', 'Implementation roadmap']),
                   dict(tab='Licensing, Governance &amp; Credentialing', k='Governance',
                        p='Putting in place the licenses, governance structure and credentialing that give owners and patients confidence in who does what.',
                        li=['Licensing support and licensing matrix', 'Governance framework and committee roles', 'Credentialing and privileging system', 'Medical director responsibilities']),
                   dict(tab='Injectables &amp; Medication Safety', k='Injectables',
                        p='Safe systems for injectables and medications, from storage and preparation to documentation and the management of complications.',
                        li=['Injectable policies and protocols', 'Medication storage and management', 'Complication and emergency protocols', 'Documentation standards']),
                   dict(tab='Lasers &amp; Energy-Based Devices', k='Devices',
                        p='Policies, training and equipment readiness for lasers and energy-based devices, so every treatment is delivered safely.',
                        li=['Device policies and safety procedures', 'Equipment and emergency-readiness requirements', 'Procedure-specific competency', 'Maintenance and safety checks']),
                   dict(tab='Consultation, Consent &amp; Photography', k='Consultation',
                        p='Clear consultation, informed consent and clinical photography processes that protect patients and support realistic expectations.',
                        li=['Patient consultation and selection', 'Consent templates and processes', 'Clinical photography policy', 'Patient information materials']),
                   dict(tab='Minor Surgery &amp; Sedation Safety', k='Procedures',
                        p='Safety systems for surgical and procedural services, including sedation, emergency response and patient monitoring.',
                        li=['Minor surgery and sedation policies', 'Pre-procedure assessment', 'Emergency response and BLS readiness', 'Recovery and discharge criteria']),
                   dict(tab='Infection Prevention &amp; Treatment Rooms', k='IPC',
                        p='Infection prevention practices for treatment rooms, devices and procedures, led by healthcare epidemiology expertise.',
                        li=['Cleaning and disinfection of rooms and devices', 'Aseptic technique for procedures', 'Sterilization and single-use items', 'Infection prevention audits']),
                   dict(tab='Quality, Complications &amp; Outcomes', k='Quality',
                        p='Monitoring quality and outcomes so problems are found early and patient experience keeps improving.',
                        li=['Incident reporting and complications management', 'Complication registry', 'Patient feedback and experience', 'KPI dashboard and outcome monitoring']),
               ]),
    road=dict(id='sp-roadmap', eye='Aesthetic Medicine Clinic Consulting Roadmap', h2='Seven Phases to a <em>Safe, Ready Clinic</em>',
              lead='Our phased implementation plan for clinic setup, safety, quality and operational readiness. Every phase has key activities, primary deliverables and an indicative timeline. Select a phase to see its detail.',
              aria='Aesthetic clinic consulting roadmap phases', unit='Phase', outlbl='Primary deliverables', bg=True,
              note='Timelines are indicative and depend on the size of the clinic, its services and local requirements. Phases can run in parallel.',
              items=[
                  ('Baseline Assessment &amp; Strategic Planning', 'search', ['Market and service-line review', 'Facility assessment and regulatory requirements', 'Scope of procedures and leadership interviews', 'Safety and operational gap analysis'], 'Baseline assessment report, risk register, service strategy and implementation roadmap', 'doc', '2–3 weeks'),
                  ('Facility, Licensing &amp; Clinical Governance', 'shield', ['Clinic layout and patient flow', 'Licensing support and governance structure', 'Credentialing, privileging and committee responsibilities', 'Equipment and emergency-readiness requirements'], 'Governance framework, licensing matrix, facility-readiness checklist and credentialing system', 'layers', '3–5 weeks'),
                  ('Policies, Protocols &amp; Safety Systems', 'doc', ['Policies for injectables, lasers and energy-based devices', 'Minor surgery, sedation and medication management', 'Infection prevention and consent', 'Photography and emergency response'], 'Customized operational manual, clinical protocols, forms, checklists and consent templates', 'check', '6–10 weeks'),
                  ('Workforce Readiness &amp; Competency', 'users', ['Staffing model and job descriptions', 'Orientation and competency validation', 'Procedure-specific education and BLS/emergency training', 'Documentation standards'], 'Staffing plan, education program, competency tools and personnel-file checklist', 'users', '4–6 weeks'),
                  ('Quality, Patient Safety &amp; Medical Tourism', 'chart', ['Incident reporting and complications management', 'Patient feedback, KPI dashboard and outcome monitoring', 'International-patient pathway', 'Continuity and follow-up arrangements'], 'Quality plan, complication registry, KPI dashboard and medical-tourism governance pathway', 'chart', '4–6 weeks'),
                  ('Simulation, Mock Survey &amp; Go-Live', 'target', ['Patient-flow simulation and emergency drills', 'Medication and infection-control tracers', 'Documentation review and leadership interviews', 'Final readiness assessment'], 'Mock-survey report, corrective-action plan, go-live approval and opening checklist', 'target', '2–3 weeks'),
                  ('Post-Opening Stabilization', 'steps', ['Monitor performance at 30, 60 and 90 days', 'Review incidents and complications', 'Review patient experience and documentation', 'Compliance review'], 'Stabilization reports, improvement plan and final project-closure report', 'doc', '90 days'),
              ]),
    journey=dict(eye='Our Approach', h2='From Plan to <em>Stable Operations</em>',
                 lead='The seven roadmap phases group into five stages, coordinated through one implementation plan.',
                 steps=[('Assess', 'Phase 1: baseline assessment and strategy.'), ('Build', 'Phases 2 to 3: governance, licensing, policies and safety systems.'), ('Prepare', 'Phases 4 to 5: workforce, quality and patient pathways.'), ('Go Live', 'Phase 6: simulation, mock survey and opening.'), ('Stabilize', 'Phase 7: 30/60/90-day monitoring and improvement.')]),
    check=dict(eye='Aesthetic Clinic Self-Check', h2='How Ready Is Your <em>Clinic?</em>', btn='Discuss Your Clinic',
               items=[('Clear service strategy', 'Your services and scope of procedures are clearly defined.'),
                      ('Licenses in order', 'Licenses and approvals are tracked in one place.'),
                      ('Credentialing in place', 'Every practitioner is credentialed for the procedures they perform.'),
                      ('Written protocols', 'Injectables, devices and procedures follow written protocols.'),
                      ('Emergency ready', 'Staff are trained and equipped to manage emergencies.'),
                      ('Consent and photography', 'Consent and clinical photography follow a clear policy.'),
                      ('Complications tracked', 'Complications and incidents are recorded and reviewed.'),
                      ('Feedback used', 'Patient feedback is collected and acted upon.')],
               msgs=[['Getting started', 'A baseline assessment is a practical first step. It sets out the risks, priorities and roadmap for your clinic.'],
                     ['Building foundations', 'Some foundations are in place. Governance, credentialing and written protocols can focus the next phase.'],
                     ['Gaining momentum', 'Good progress. Emergency drills, complication tracking and a KPI dashboard can strengthen safety and trust.'],
                     ['Mature and improving', 'Most areas are in place. A mock survey and accreditation readiness are natural next steps.']]),
    whofor=dict(h2='Support for <em>Every Kind of Practice</em>',
                lead='From new clinics to established practices preparing for accreditation, support is scaled to your services and goals.',
                cards=[('build', 'New Clinics', 'Owners and investors planning a new aesthetic medicine clinic or surgical practice.'),
                       ('chart', 'Growing Practices', 'Clinics adding new services, devices or locations and wanting to grow safely.'),
                       ('award', 'Accreditation Preparation', 'Practices preparing for licensing inspections or accreditation surveys.'),
                       ('globe', 'International Patients', 'Clinics developing services and pathways for patients who travel for care.')]),
    related=dict(ids=['06', '04', '03', '07'], lead='Aesthetic services draw on medical tourism, patient safety, infection prevention and staff training.'),
    faq=[('Do you work with new clinics as well as established ones?', 'Yes. The roadmap works for new clinics from the planning stage and for established practices that want to strengthen safety, grow or prepare for accreditation. It is scaled to your situation.'),
         ('Which accreditation standards do you prepare clinics for?', 'This depends on your country, your setting and your services. We help you identify the licensing and accreditation standards that apply and prepare your clinic for them. Radiant is independent of accrediting organizations.'),
         ('How long does the roadmap take?', 'Each phase has an indicative timeline, from 2 to 3 weeks for the baseline assessment to 90 days of post-opening stabilization. Many phases run in parallel, and the plan is agreed with you at the start.'),
         ('Do you write our policies and consent forms?', 'Yes. We develop a customized operational manual with clinical protocols, forms, checklists and consent templates, reviewed with your medical director and adapted to local requirements.'),
         ('Can you help us serve international patients?', 'Yes. Phase 5 includes an international-patient pathway with continuity and follow-up arrangements, linked to our Medical Tourism &amp; International Healthcare service.'),
         ('Is support provided on-site or remotely?', 'Engagements combine on-site assessments, simulations and the mock survey with remote planning, document development and progress meetings. The mix is agreed with you at the start.')],
    cta=('Start Your <em>Aesthetic Clinic</em> Conversation', 'aesthetic clinic plans'),
)

# ============================================================ 09 WEBINARS & SEMINARS
WEB = dict(
    slug='web', name='Webinars &amp; Seminars', opt='Webinars &amp; Seminars',
    hero=dict(crumb='Webinars &amp; Seminars', tag='Service 09 · Capacity Building',
              h1='Capacity Building: <em>Webinars &amp; Seminars</em>',
              hp='Live webinars, on-site seminars and workshops that share practical knowledge on quality, patient safety, infection prevention and accreditation with healthcare leaders and clinical teams.',
              ticks=['Live webinars', 'On-site seminars &amp; workshops', 'Conference sessions'],
              fc=('screen', 'Learning that reaches further', 'Practical sessions for teams in one site or many')),
    nav=[('sp-overview', 'Overview'), ('sp-scope', 'Session Formats'), ('sp-standards', 'Topics'), ('sp-journey', 'How It Works'), ('sp-check', 'Self-Check'), ('sp-for', "Who It's For"), ('sp-faq', 'FAQ')],
    ov=dict(q=('Share knowledge, raise standards', 'Well-designed sessions give whole teams a shared understanding of what good looks like.'),
            h2='Practical Education for <em>Healthcare Teams</em>',
            lead='We design and deliver webinars, seminars and workshops for hospitals, health systems, professional groups and healthcare organizations, online, on-site or at conferences and events.',
            sm='Sessions draw on Radiant’s consulting work in accreditation, quality, patient safety, infection prevention and healthcare operations. They are led by Dr. Ashraf Khan, MD, MPH, MBA, and Radiant consultants, and are tailored to your audience and goals.',
            pts=[('target', 'Tailored to your audience', 'Content shaped for executives, quality teams, nurses or frontline staff.'),
                 ('users', 'Interactive by design', 'Case discussions, questions and practical tools, not just slides.'),
                 ('screen', 'Online or in person', 'Live webinars, on-site seminars and conference sessions.')]),
    scope=dict(h2='Session Formats for <em>Every Audience</em>', aria='Webinar and seminar formats',
               lead='Choose the format that suits your audience, your locations and your goals. Select a format to see what it typically includes.',
               tabs=[
                   dict(tab='Live Webinars', k='Webinars', h3='Live Webinars',
                        p='Live online sessions that reach teams across sites, shifts and countries, with time for questions and discussion.',
                        li=['Sessions of 45 to 90 minutes', 'Live questions and polls', 'Slides and resources shared after the session', 'Recording where agreed']),
                   dict(tab='On-Site Seminars', k='Seminars',
                        p='In-person seminars for larger groups, combining expert presentations with discussion of your organization’s own priorities.',
                        li=['Half-day or full-day programs', 'Presentations and case discussions', 'Tailored to your standards and services', 'Follow-up actions for participants']),
                   dict(tab='Conference &amp; Keynote Sessions', k='Conferences',
                        p='Keynotes, panel discussions and conference sessions on healthcare quality, safety, infection prevention and international standards.',
                        li=['Keynote and plenary sessions', 'Panel moderation and participation', 'Topic and audience briefing in advance', 'Content adapted to the event theme']),
                   dict(tab='Interactive Workshops', k='Workshops',
                        p='Hands-on working sessions where teams apply tools and methods to real problems in their own organization.',
                        li=['Small-group exercises', 'Improvement and analysis tools', 'Action plans that teams take back to work', 'Facilitator support during the session']),
                   dict(tab='Case Reviews &amp; Grand Rounds', k='Case Reviews',
                        p='Clinical and system case reviews that turn real events and challenges into shared learning for physicians, nurses and leaders.',
                        li=['Case-based learning sessions', 'System and human-factors perspective', 'Discussion of evidence and standards', 'Learning points for practice']),
                   dict(tab='Leadership Briefings', k='Leadership',
                        p='Focused sessions for boards and executive teams on quality, safety, accreditation and the leadership role in improvement.',
                        li=['Board and executive briefings', 'Regulatory and standards updates', 'Quality and safety oversight', 'Questions leaders should be asking']),
                   dict(tab='Virtual Huddles &amp; Short Sessions', k='Huddles',
                        p='Short, regular online sessions that keep teams up to date and reinforce key practices between larger training events.',
                        li=['15 to 30 minute sessions', 'One topic, one practical message', 'Regular series for nursing and unit teams', 'Easy to join from any site']),
                   dict(tab='Custom Event Programs', k='Events',
                        p='Planning the educational content of your own seminar, symposium or staff education day, from agenda to speakers and materials.',
                        li=['Agenda and learning objectives', 'Speaker and session planning', 'Participant materials', 'Session evaluation and feedback']),
               ]),
    tool=dict(eye='Session Topics', h2='Topics Drawn from <em>Real Consulting Work</em>',
              lead='Sessions cover the full range of Radiant’s expertise and are adapted to your audience. Select a topic to see what it can include.',
              groups=[('Quality, safety &amp; standards', [
                  ('JCI', 'Accreditation Readiness', 'Accreditation &amp; Survey Readiness', 'International accreditation standards, tracer methodology, mock surveys and how to stay ready between surveys.'),
                  ('CQI', 'Quality Improvement', 'Clinical Quality Improvement', 'Improvement models such as PDCA, FOCUS-PDCA and DMAIC, quality dashboards and turning data into action.'),
                  ('PSG', 'Patient Safety', 'Patient Safety &amp; Clinical Governance', 'Incident reporting, root cause analysis, safety culture and governance that connects the ward to the board.'),
                  ('IPC', 'Infection Prevention', 'Healthcare Epidemiology &amp; Infection Prevention', 'Surveillance, prevention bundles, hand hygiene, outbreak readiness and antimicrobial stewardship.'),
                  ('NUR', 'Nursing Excellence', 'Nursing Quality &amp; Leadership', 'Nursing practice, bedside huddles, leadership rounding and the central role of nurses in improving outcomes.'),
              ]), ('Operations &amp; growth', [
                  ('HCO', 'Commissioning', 'Hospital Commissioning &amp; Operations', 'Preparing new and renovated facilities to open safely, from governance to post-opening surveillance.'),
                  ('MT', 'Medical Tourism', 'Medical Tourism &amp; International Healthcare', 'Building international patient programs on quality, safety and continuity of care.'),
                  ('AES', 'Aesthetic Medicine', 'Aesthetic Medicine Safety &amp; Growth', 'Safety systems, governance and accreditation readiness for aesthetic clinics and surgical practices.'),
                  ('OHS', 'Employee Health', 'Occupational Medicine &amp; Employee Health', 'Workplace health programs, injury and illness prevention and return-to-work.'),
                  ('LDR', 'Leadership', 'Healthcare Leadership', 'Leading change, quality oversight and building a culture of safety and improvement.'),
              ])],
              link='Request a session on this topic', small='Topics can be combined into a series and adapted to local standards and regulations.'),
    journey=dict(eye='How It Works', h2='From Request to <em>Lasting Learning</em>',
                 lead='Every session follows a simple process, from understanding your audience to following up afterwards.',
                 steps=[('Scope', 'Agree the audience, goals, format and date.'), ('Design', 'Tailor content, cases and materials to your teams.'), ('Deliver', 'Run the session online, on-site or at your event.'), ('Follow Up', 'Share resources and answer open questions.'), ('Evaluate', 'Review feedback and plan the next steps.')]),
    check=dict(eye='Education Program Self-Check', h2='How Strong Is Your <em>Education Program?</em>', btn='Plan a Session',
               items=[('Education calendar', 'A yearly education calendar covers key topics.'),
                      ('Leaders included', 'Executives and managers take part in education.'),
                      ('All sites reached', 'Teams across sites and shifts can join sessions.'),
                      ('Standards covered', 'Sessions cover current standards and regulations.'),
                      ('Interactive sessions', 'Sessions include cases and discussion, not just slides.'),
                      ('Resources shared', 'Materials are available to staff after sessions.'),
                      ('Feedback collected', 'Participant feedback is collected and reviewed.'),
                      ('Learning applied', 'Sessions lead to actions in the workplace.')],
               msgs=[['Getting started', 'A short planning conversation is a practical first step. We can suggest topics and formats for your teams.'],
                     ['Building foundations', 'Some foundations are in place. A regular webinar series can reach more teams across sites and shifts.'],
                     ['Gaining momentum', 'Good progress. Workshops and case reviews can turn knowledge into action in the workplace.'],
                     ['Mature and improving', 'Most areas are in place. Leadership briefings and conference sessions are natural next steps.']]),
    whofor=dict(h2='Sessions for <em>Every Audience</em>',
                lead='From a single unit to a national audience, sessions are shaped around who will attend and what they need.',
                cards=[('brief', 'Hospital Leaders', 'Boards, executives and managers responsible for quality and safety.'),
                       ('heart', 'Clinical &amp; Nursing Teams', 'Physicians, nurses and allied health professionals in every setting.'),
                       ('shield', 'Quality &amp; IPC Teams', 'Quality, patient safety, accreditation and infection prevention specialists.'),
                       ('globe', 'Associations &amp; Events', 'Professional bodies, conferences and health authorities planning education.')]),
    related=dict(ids=['07', '01', '02', '03'], lead='Webinars and seminars are part of our wider capacity building work and draw on every service area.'),
    faq=[('Can sessions be tailored to our organization?', 'Yes. Every session is shaped around your audience, your standards and your priorities, and can use examples from your own setting where appropriate.'),
         ('Which platforms do you use for webinars?', 'We can deliver on the platform your organization already uses, or arrange one for the session. The details are agreed with you in advance.'),
         ('Can we record the webinar?', 'Recording can be arranged where agreed, so teams who could not attend live can watch later.'),
         ('Do you speak at conferences and events?', 'Yes. Dr. Ashraf Khan and Radiant consultants are available for keynotes, panels and conference sessions on healthcare quality, safety and international standards.'),
         ('Do sessions offer continuing education credit?', 'Continuing education credit depends on the event and the accrediting body involved. Where it is needed, we discuss the requirements with you before the session.'),
         ('How far in advance should we book?', 'It helps to start the conversation a few weeks ahead, especially for on-site seminars and events. Short webinars can often be arranged sooner.')],
    cta=('Plan Your <em>Webinar or Seminar</em>', 'webinar or seminar plans'),
)

# ============================================================ 10 OCCUPATIONAL MEDICINE & EMPLOYEE HEALTH
OCC = dict(
    slug='occ', name='Occupational Medicine &amp; Employee Health', opt='Occupational Medicine &amp; Employee Health',
    hero=dict(crumb='Occupational Medicine &amp; Employee Health', tag='Service 10 · Corporate Employee Health',
              h1='Occupational Medicine &amp; <em>Employee Health</em>',
              hp='Corporate occupational health programs that prevent workplace injury and illness, protect employee well-being and support a safe return to work, in line with workplace safety laws and standards.',
              ticks=['Occupational health programs', 'Injury &amp; illness prevention', 'Workers’ compensation'],
              fc=('brief', 'Healthy people, safer workplaces', 'Programs that protect employees and the business')),
    nav=[('sp-overview', 'Overview'), ('sp-scope', 'What We Cover'), ('sp-ehs', 'Employee Health Programs'), ('sp-journey', 'Approach'), ('sp-check', 'Self-Check'), ('sp-for', "Who It's For"), ('sp-faq', 'FAQ')],
    ov=dict(q=('Safe work, safe return', 'Injuries and illnesses properly assessed and managed mean workers return to work safely.'),
            h2='Protecting the Health of <em>Your Workforce</em>',
            lead='Radiant Occupational Medicine focuses on health in the workplace environment. Our consultants and specialists in occupational medicine, preventive medicine, public health and occupational nursing assess the origin of worker injury and illness, taking past history, work conditions and other factors into consideration.',
            sm='This means injuries and illnesses are properly classified and treated, and workers return to work safely. We help you manage and monitor the health of your employees, improve their well-being through health promotion and education and workplace hazard analysis, and keep your workplace compliant with laws and safety standards.',
            pts=[('search', 'Assess the cause', 'Worker injury and illness assessed in the context of history and work conditions.'),
                 ('shield', 'Prevent and protect', 'Hazard analysis, safety training and programs that reduce risk.'),
                 ('refresh', 'Safe return to work', 'Return-to-work evaluation and transition planned with employees, HR and providers.')]),
    scope=dict(h2='Comprehensive <em>Employee Health</em> Support', aria='Occupational health support areas',
               lead='Support is tailored to your workforce, your industry and your current programs. Select an area to see what it typically includes.',
               tabs=[
                   dict(tab='Pre-Employment &amp; Health Surveillance', k='Surveillance',
                        p='Pre-employment health assessments and ongoing health surveillance matched to the hazards of each role.',
                        li=['Pre-employment evaluations', 'Role-based health surveillance', 'Medical records and confidentiality', 'Results communicated to the right people']),
                   dict(tab='Workplace Hazard &amp; Ergonomic Assessment', k='Hazards',
                        p='Identifying workplace hazards and assessing risks, including ergonomics, so controls are in place before people are hurt.',
                        li=['Workplace hazard identification and risk assessment', 'Ergonomic assessment', 'Control measures and follow-up', 'Reports for leadership']),
                   dict(tab='Injury &amp; Illness Prevention (IIPP)', k='Prevention',
                        p='An Injury and Illness Prevention Program with clear policies, safety training and investigation of incidents to find root causes.',
                        li=['Safety policies and procedures development', 'Safety training and education', 'Incident reporting and investigation (RCA)', 'PPE ongoing training']),
                   dict(tab='Vaccination &amp; Respiratory Protection', k='Protection',
                        p='Vaccination and respiratory protection programs that protect employees from preventable illness and workplace exposures.',
                        li=['Vaccination program', 'Respiratory protection program', 'Exposure management', 'Infection prevention guidance for the workplace']),
                   dict(tab='Workers’ Compensation Management', k='Workers’ Comp',
                        p='Managing workers’ compensation from the first report to claim closure, with clear communication between everyone involved.',
                        li=['Immediate reporting (OSHA 300 log)', 'Coordination with providers', 'Claim management with the TPA', 'Communication with employees, HR, providers and TPA']),
                   dict(tab='Return-to-Work &amp; Transition', k='Return to Work',
                        p='Evaluating fitness to return and planning a safe transition back to work after injury or illness.',
                        li=['Return-to-work evaluation', 'Transition-to-work planning', 'Modified duties and follow-up', 'Coordination with treating providers']),
                   dict(tab='Health Promotion &amp; Mental Health', k='Well-Being',
                        p='Programs that improve employee well-being through health promotion, education and support for mental health.',
                        li=['Health promotion and wellness', 'Mental health program', 'Employee Assistance Program (EAP)', 'Health education for employees']),
                   dict(tab='Emergency Preparedness &amp; Program Administration', k='Administration',
                        p='Emergency preparedness and the administration that keeps an occupational health program running well, including budget and human resources.',
                        li=['Emergency preparedness', 'Occupational health program administration', 'Budget, finance and P&amp;L', 'Human resources management']),
               ]),
    progs=dict(eye='Corporate Employee Health Services', h2='Three Integrated <em>Programs</em>',
               lead='Services we have provided to a US-based employer, organized as three integrated programs.',
               items=[('OHP', 'Occupational Health Program Administration', 'users',
                       ['Pre-employment', 'Health surveillance', 'Vaccination program', 'Ergonomic assessment', 'Health promotion (wellness)', 'Mental health program', 'EAP', 'Return-to-work evaluation', 'Transition to work', 'Respiratory control program', 'Budget, finance and P&amp;L', 'Human resources management']),
                      ('IIPP', 'Injury and Illness Prevention Program', 'shield',
                       ['Workplace hazard identification and risk assessment', 'Safety training and education', 'Incident reporting', 'Investigation (RCA)', 'Safety policies and procedures development', 'PPE ongoing training', 'Emergency preparedness']),
                      ('WC', 'Workers’ Compensation Management', 'doc',
                       ['Immediate reporting (OSHA 300 log)', 'Coordination with providers', 'Claim management with TPA', 'Ongoing communication with employees, HR, providers and TPA'])],
               std=['Local and State requirements', 'OSHA', 'CDC', 'ADA', 'HIPAA', 'The Joint Commission standards']),
    journey=dict(eye='Our Approach', h2='From Assessment to a <em>Healthy Workplace</em>',
                 lead='Every engagement follows a clear cycle, scaled to the size of your workforce and the risks of your industry.',
                 steps=[('Assess', 'Review workplace hazards, current programs and data.'), ('Design', 'Set up programs, policies and reporting lines.'), ('Implement', 'Train staff and launch prevention and health services.'), ('Monitor', 'Track injuries, claims, surveillance and compliance.'), ('Sustain', 'Review results and keep programs up to date.')]),
    check=dict(eye='Employee Health Self-Check', h2='How Strong Is Your <em>Employee Health Program?</em>', btn='Discuss Your Workplace',
               items=[('Hazards assessed', 'Workplace hazards and risks are assessed regularly.'),
                      ('Pre-employment checks', 'Pre-employment health assessments match job demands.'),
                      ('Surveillance in place', 'Health surveillance is in place for exposed roles.'),
                      ('Safety training', 'Employees receive safety and PPE training.'),
                      ('Incidents investigated', 'Incidents are reported and investigated for root causes.'),
                      ('Injuries recorded', 'Injuries and illnesses are recorded as required.'),
                      ('Claims coordinated', 'Workers’ compensation claims are actively managed.'),
                      ('Return to work planned', 'Return-to-work is evaluated and planned.')],
               msgs=[['Getting started', 'A workplace health assessment is a practical first step. It shows where your biggest risks and gaps are.'],
                     ['Building foundations', 'Some foundations are in place. A structured injury and illness prevention program can focus the next phase.'],
                     ['Gaining momentum', 'Good progress. Stronger claims coordination and return-to-work planning can reduce lost time.'],
                     ['Mature and improving', 'Most areas are in place. Health promotion and mental health programs are natural next steps.']]),
    whofor=dict(h2='Support for <em>Every Workplace</em>',
                lead='From employers setting up their first employee health program to organizations strengthening an established one, support is scaled to your needs.',
                cards=[('build', 'Industrial &amp; Manufacturing', 'Employers with physical, chemical or machinery-related workplace hazards.'),
                       ('brief', 'Corporate Employers', 'Organizations that want structured employee health and wellness programs.'),
                       ('heart', 'Healthcare Organizations', 'Hospitals and clinics managing the health and safety of their own staff.'),
                       ('layers', 'HR &amp; Safety Teams', 'Teams that need support with compliance, claims and return-to-work.')]),
    related=dict(ids=['03', '04', '07', '09'], lead='Employee health connects with infection prevention, patient safety and staff training.'),
    faq=[('Do you provide treatment for employees?', 'Our role is to design, set up and manage occupational health programs, and to coordinate with the providers who treat your employees. The model is agreed with you at the start.'),
         ('Which regulations do your programs follow?', 'Programs are aligned with local and state requirements, OSHA, CDC, ADA, HIPAA and The Joint Commission standards where they apply to your organization.'),
         ('Can you help with workers’ compensation claims?', 'Yes. We help with immediate reporting, including the OSHA 300 log, claim management with your third-party administrator (TPA), and ongoing communication with employees, HR and providers.'),
         ('Do you support healthcare organizations’ own staff?', 'Yes. Employee health programs for hospitals and clinics include vaccination, exposure management and respiratory protection, linked to infection prevention.'),
         ('Can you work with our existing HR and safety teams?', 'Yes. We work alongside your HR, safety and management teams, strengthen their processes and build their capacity to run the programs.'),
         ('Is support provided on-site or remotely?', 'Workplace assessments are done on-site, combined with remote program management, reporting and progress meetings. The mix is agreed with you at the start.')],
    cta=('Start Your <em>Employee Health</em> Conversation', 'employee health and safety goals'),
)

PAGES = [MT, HCB, AES, WEB, OCC]


# ---------------------------------------------------------------- generic phased road map (pathway / roadmap with timelines)
def rmap(r):
    tabs, panels = [], []
    n = len(r['items'])
    for i, it in enumerate(r['items']):
        t, ic, acts, out, oic = it[:5]
        tm = it[5] if len(it) > 5 else None
        on = i == 0
        tabs.append(f'<button type="button" class="sp-rmt{" on" if on else ""}" role="tab" aria-selected="{"true" if on else "false"}"{"" if on else " tabindex=\"-1\""} id="sp-rmt{i}" aria-controls="sp-rmp{i}"><span class="n">{i + 1:02d}</span><span class="t">{t}</span></button>')
        lis = ''.join(f'<li>{CK}{a}</li>' for a in acts)
        tmh = f'<span class="sp-rmtm">{CLOCK}Timeline: {tm}</span>' if tm else ''
        panels.append(f'''                        <div class="sp-rmp{" on" if on else ""}" role="tabpanel" id="sp-rmp{i}" aria-labelledby="sp-rmt{i}">
                            <div class="sp-rmh"><span class="code">{i + 1:02d}</span><span class="pi">{ico(ic)}</span></div>
                            <span class="k">{r['unit']} {i + 1} of {n}</span>
                            <h3 class="h3">{t}</h3>{tmh}
                            <h4>Key activities</h4>
                            <ul>{lis}</ul>
                            <div class="sp-rmo"><span class="fi">{ico(oic)}</span><span><b>{r['outlbl']}</b>{out}</span></div>
                        </div>''')
    bg = f'\n        <img class="sp-bgim" src="{{{{IMG:bg}}}}" alt="" aria-hidden="true" loading="lazy">' if r.get('bg') else ''
    return f'''
    <!-- {re.sub('&amp;', '&', r['eye']).upper()} (interactive phased road map) -->
    <section class="sec sp-std on-dk{" sp-std-ph" if bg else ""}" id="{r['id']}">{bg}
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye lt" data-r="up">{r['eye']}</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">{r['h2']}</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">{r['lead']}</p>
            </div>
            <div class="sp-rm">
                <div class="sp-rml" role="tablist" aria-label="{r['aria']}" data-r="up" style="--d:.2s">
                    {(chr(10) + '                    ').join(tabs)}
                </div>
                <div class="sp-rmd" data-r="right" style="--d:.28s">
                    <div class="sp-rmps" aria-live="polite">
{chr(10).join(panels)}
                    </div>
                    <div class="sp-rmf">
                        <div class="sp-rmb" aria-hidden="true"><i></i></div>
                        <button type="button" class="sp-rmv" data-v="-1" aria-label="Previous {r['unit'].lower()}"><svg class="ico" style="transform:scaleX(-1)"><use href="#rx-arrow"/></svg></button>
                        <button type="button" class="sp-rmv" data-v="1" aria-label="Next {r['unit'].lower()}">{AR}</button>
                    </div>
                </div>
            </div>
            <p class="sp-rmn" data-r="up">{r['note']}</p>
        </div>
    </section>
'''


RMTM_CSS = '''
    .rhx .sp-rmtm {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 2px 0 16px;
        padding: 7px 14px;
        border-radius: 999px;
        background: rgba(111, 195, 204, .14);
        color: var(--tlt);
        font-size: 13.5px;
        font-weight: 700
    }

    .rhx .sp-rmtm .ico {
        width: 16px;
        height: 16px
    }
'''


# ---------------------------------------------------------------- Corporate employee health programs (client deck table: OHP / IIPP / WC)
def programs(p):
    cards = []
    for i, (code, name, ic, items) in enumerate(p['items']):
        lis = ''.join(f'<li>{CK}{x}</li>' for x in items)
        cards.append(f'''                <div class="sp-pg" data-r="up" style="--d:.{i + 1}s">
                    <span class="sp-pgh"><span class="pi">{ico(ic)}</span><span class="code">{code}</span></span>
                    <h3 class="h3">{name}</h3>
                    <span class="n">{len(items)} service areas</span>
                    <ul>{lis}</ul>
                </div>''')
    std = ''.join(f'<span>{CK}{s}</span>' for s in p['std'])
    return f'''
    <!-- CORPORATE EMPLOYEE HEALTH PROGRAMS (client deck: services provided to a US-based employer) -->
    <section class="sec sp-std on-dk sp-std-ph" id="sp-ehs">
        <img class="sp-bgim" src="{{{{IMG:bg}}}}" alt="" aria-hidden="true" loading="lazy">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye lt" data-r="up">{p['eye']}</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">{p['h2']}</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">{p['lead']}</p>
            </div>
            <div class="sp-pgs" id="sp-pgs">
{chr(10).join(cards)}
            </div>
            <div class="sp-pgstd" data-r="up"><b>Aligned with</b>{std}</div>
        </div>
    </section>
'''


PG_CSS = '''
    /* ---------- Corporate employee health programs (OHP / IIPP / WC) ---------- */
    .rhx .sp-pgs {
        display: grid;
        grid-template-columns: 1.25fr 1fr 1fr;
        gap: 18px;
        align-items: start
    }

    .rhx div.sp-pg {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        width: 100%;
        text-align: left;
        padding: clamp(24px, 2.6vw, 34px);
        border-radius: 26px;
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .14);
        color: #E2EAF1;
        transition: background .35s, border-color .35s, transform .35s, opacity .35s
    }

    .rhx div.sp-pg:hover {
        border-color: rgba(111, 195, 204, .6);
        transform: translateY(-4px)
    }

    .rhx .sp-pgh {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px
    }

    .rhx .sp-pgh .pi {
        display: grid;
        place-items: center;
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: rgba(111, 195, 204, .14);
        color: var(--tlt)
    }

    .rhx .sp-pgh .pi .ico {
        width: 26px;
        height: 26px
    }

    .rhx .sp-pgh .code {
        font-size: clamp(34px, 3.4vw, 46px);
        font-weight: 800;
        line-height: 1;
        letter-spacing: -.02em;
        color: transparent;
        -webkit-text-stroke: 1.3px var(--tlt)
    }

    .rhx .sp-pg .h3 {
        display: block;
        color: #fff;
        font-size: clamp(19px, 1.6vw, 22px);
        font-weight: 800;
        line-height: 1.25
    }

    .rhx .sp-pg .n {
        display: block;
        margin: 6px 0 16px;
        color: var(--tlt);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase
    }

    .rhx .sp-pg ul {
        list-style: none;
        margin: 0;
        padding: 16px 0 0;
        border-top: 1px solid rgba(255, 255, 255, .12);
        display: grid;
        gap: 10px
    }

    .rhx .sp-pgs .sp-pg:first-child ul {
        grid-template-columns: 1fr 1fr;
        column-gap: 18px
    }

    .rhx .sp-pg li {
        display: flex;
        gap: 10px;
        font-size: 14.5px;
        line-height: 1.45
    }

    .rhx .sp-pg li .ico {
        flex: none;
        width: 18px;
        height: 18px;
        margin-top: 1px;
        color: var(--tlt);
        stroke-width: 2.6
    }

    .rhx .sp-pgstd {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 28px;
        padding: 18px 22px;
        border-radius: 20px;
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .12)
    }

    .rhx .sp-pgstd b {
        color: #fff;
        font-size: 14px;
        font-weight: 800;
        margin-right: 6px
    }

    .rhx .sp-pgstd span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 999px;
        background: rgba(111, 195, 204, .12);
        color: #E2EAF1;
        font-size: 13.5px;
        font-weight: 600
    }

    .rhx .sp-pgstd .ico {
        width: 15px;
        height: 15px;
        color: var(--tlt);
        stroke-width: 2.8
    }

    @media (max-width:1100px) {
        .rhx .sp-pgs {
            grid-template-columns: 1fr 1fr
        }

        .rhx .sp-pgs .sp-pg:first-child {
            grid-column: 1/-1
        }
    }

    @media (max-width:700px) {
        .rhx .sp-pgs {
            grid-template-columns: 1fr
        }

        .rhx .sp-pgs .sp-pg:first-child ul {
            grid-template-columns: 1fr
        }
    }
'''

PG_JS = ''


def body(p):
    s = hero(p['hero']) + subnav(p['nav']) + overview(p['ov']) + explorer(p['scope'])
    if 'road' in p:
        s += rmap(p['road'])
    elif 'progs' in p:
        s += programs(p['progs'])
    else:
        s += toolkit(p['tool'])
    s += journey(p['journey']) + selfcheck(p['check']) + whofor(p['whofor'])
    if 'edu' in p:
        e = education(p['edu'])
        if p['edu'].get('cap', '') is None:  # stock photos: drop the "original interactions" caption
            e, n = re.subn(r'\n\s*<span class="sp-edc"[^\n]*</span>', '', e); assert n == 1
        s += e
    s += related(p['related']) + faq(p['faq'])
    return s


def build_page(p, imgmap, note):
    h = BASE
    a = h.index('    <!-- PAGE HERO -->')
    b = h.index('    <!-- CTA + FORM')
    h = h[:a] + body(p).lstrip('\n') + '\n' + h[b:]
    h, n = re.subn(r'Start Your <em>Quality Improvement</em> Conversation', p['cta'][0], h); assert n == 1
    h, n = re.subn(r'discuss your clinical quality goals', 'discuss your ' + p['cta'][1], h); assert n == 1
    h = h.replace('<option selected>Clinical Quality Improvement</option>', '<option>Clinical Quality Improvement</option>')
    o = f'<option>{p["opt"]}</option>'
    assert h.count(o) == 1, o
    h = h.replace(o, f'<option selected>{p["opt"]}</option>')
    h = h.replace('</defs></svg>', EXTRA_SYM + '\n</defs></svg>', 1)
    if 'edu' in p:
        h = h.replace('</style>', EDU_CSS + '\n</style>', 1)
    if 'road' in p:
        h = h.replace('</style>', RM_CSS.replace('14-phase road map (Hospital Commissioning)', 'phased road map') + RMTM_CSS + '\n</style>', 1)
        h = h.replace('        /* readiness self-check */', RM_JS.replace('14-phase road map', 'phased road map') + '\n        /* readiness self-check */', 1)
        assert 'sp-rmt' in h.split('<script>')[1]
    if 'progs' in p:
        h = h.replace('</style>', PG_CSS + '\n</style>', 1)
    top = h.index('<link rel="preconnect"')
    h = note + '\n' + h[top:]
    keys = sorted(set(re.findall(r'\{\{IMG:([a-z0-9]+)\}\}', h)))
    for k in keys:
        h = h.replace('{{IMG:%s}}' % k, imgmap[k])
    assert '{{IMG' not in h
    return h, keys
