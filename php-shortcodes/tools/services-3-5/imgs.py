# slot -> (filename, alt). Alts override page defaults.
IMGS = {
 'epi': {
  'hero1': ('adult-in-personal-protective-equipment-inside-buil-2026-09-23-18-54-19-utc.jpg', 'Infection prevention specialist putting on personal protective equipment'),
  'hero2': ('close-up-microscope-used-by-researcher-with-gloves-2026-10-05-20-03-45-utc.jpg', 'Researcher with gloves using a microscope'),
  'ov': ('focused-female-scientist-writing-notes-in-high-tec-2026-11-09-16-25-08-utc.jpg', 'Scientist recording laboratory findings'),
  'x0': ('healthcare-professional-putting-on-surgical-gloves-2026-09-15-17-43-32-utc.jpg', 'Healthcare professional putting on surgical gloves'),
  'x1': ('scientist-in-blue-ppe-writing-notes-in-modern-labo-2026-11-26-20-18-12-utc.jpg', 'Specialist in protective equipment recording surveillance data'),
  'x2': ('medical-professionals-washing-hands-with-soap-and-2026-09-22-16-00-36-utc.jpg', 'Clinicians scrubbing hands before a procedure'),
  'x3': ('hand-sanitizing-in-hospital-room-near-patient-2026-09-24-11-57-11-utc.jpg', 'Hand sanitizing at the bedside in a hospital room'),
  'x4': ('team-in-hazmat-suits-decontaminating-hospital-hall-2026-09-22-22-21-35-utc.jpg', 'Response team in protective suits decontaminating a hospital corridor'),
  'x5': ('janitor-mopping-hospital-floor-with-blue-mop-2026-09-23-18-12-59-utc.jpg', 'Hospital floor being cleaned'),
  'x6': ('close-up-of-microscope-in-laboratory-setting-2026-09-21-08-24-52-utc.jpg', 'Microscope in a microbiology laboratory'),
  'x7': ('surgical-scalpel-and-tools-on-sterile-blue-cloth-2026-09-23-04-36-33-utc.jpg', 'Sterile surgical instruments on a blue drape'),
  'bg': ('surgical-tools-arranged-on-blue-medical-fabric-2026-09-23-13-15-19-utc.jpg', ''),
 },
 'psg': {
  'hero1': ('medical-professionals-reviewing-chart-in-hospital-2026-09-24-16-06-17-utc.jpg', 'Clinical team reviewing a patient chart together'),
  'hero2': ('comfort-and-care-in-healthcare-setting-2026-09-24-15-05-20-utc.jpg', 'Caregiver holding a patient’s hand'),
  'ov': ('medical-professionals-collaborating-at-a-hospital-2026-09-21-21-32-41-utc.jpg', 'Medical leaders collaborating around a meeting table'),
  'x0': ('group-of-scientists-in-white-coats-collaborating-i-2026-11-03-15-29-34-utc.jpg', 'Clinical leaders meeting in a conference room'),
  'x1': ('two-medical-professionals-reviewing-data-in-a-mode-2026-10-14-22-37-34-utc.jpg', 'Two clinicians reviewing data on a clipboard and tablet'),
  'x2': ('medical-professionals-discussing-diagnosis-in-mode-2026-09-22-09-55-38-utc.jpg', 'Clinical team reviewing an event together'),
  'x3': ('medical-professionals-at-conference-meeting-taking-2026-09-22-21-31-10-utc.jpg', 'Healthcare professionals taking notes in a meeting'),
  'x4': ('woman-discussing-medication-with-healthcare-profes-2026-09-24-11-12-54-utc.jpg', 'Clinician discussing medication with a patient'),
  'x5': ('senior-man-having-blood-pressure-taken-by-nurse-2026-09-24-10-01-03-utc.jpg', 'Nurse caring for an older patient'),
  'x6': ('doctor-discussing-medical-results-with-patient-at-2026-09-24-20-48-25-utc.jpg', 'Physician reviewing medical results'),
  'x7': ('medical-professionals-treating-patient-at-hospital-2026-09-22-19-28-05-utc.jpg', 'Clinical team working together at the bedside'),
  'bg': ('caring-doctor-consults-patient-in-bright-office-2026-09-25-01-31-58-utc.jpg', ''),
 },
 'hco': {
  'hero1': ('modern-architecture-with-blue-sky-and-glass-facade-2026-09-22-10-22-02-utc.jpg', 'Modern healthcare building with a glass facade'),
  'hero2': ('surgical-operating-room-with-advanced-medical-equi-2026-09-24-12-47-14-utc.jpg', 'Fully equipped operating room ready for use'),
  'ov': ('medical-staff-at-a-clinic-s-reception-desk-2026-09-24-22-54-44-utc.jpg', 'Staff at the reception of a new healthcare facility'),
  'x0': ('emergency-room-entrance-at-medical-center-at-night-2026-09-25-02-36-57-utc.jpg', 'Emergency entrance of a medical center at night'),
  'x1': ('hospital-beds-lined-up-in-empty-ward-2026-09-23-03-47-13-utc.jpg', 'New hospital ward with beds ready before opening'),
  'x2': ('operating-room-with-medical-equipment-and-bright-l-2026-09-23-01-27-17-utc.jpg', 'Clean operating room prepared for commissioning checks'),
  'x3': ('man-in-scrubs-holding-equipment-in-lab-2026-09-23-22-10-13-utc.jpg', 'Technician checking medical equipment'),
  'x4': ('focused-woman-works-with-medical-imaging-technolog-2026-09-21-16-17-28-utc.jpg', 'Clinician working with medical imaging systems'),
  'x5': ('healthcare-workers-using-computers-in-bright-moder-2026-09-23-17-29-23-utc.jpg', 'Healthcare staff working at computer stations'),
  'x6': ('empty-examination-room-with-surgical-equipment-and-2026-09-24-12-00-42-utc.jpg', 'Procedure room prepared for simulation'),
  'x7': ('medical-staff-and-patients-in-hospital-waiting-roo-2026-09-23-19-36-33-utc.jpg', 'Staff and patients in a hospital waiting area'),
 },
}

# Education & Empowerment: client-provided images (uploaded by the user to 2026/12 with these names). Elsewhere: 5-enhance.png homepage Leadership; 10a.png, 1a.png, 9b.png About Us
HUDDLE = {'epi': ['11a.png', '2b.png'], 'psg': ['7b.png', '8b.png'], 'hco': ['6a.png', '3b.png']}
for _k, _v in HUDDLE.items():
    for _i, _f in enumerate(_v):
        IMGS[_k]['e%d' % _i] = (_f, '')
