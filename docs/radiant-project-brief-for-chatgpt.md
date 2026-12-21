# Radiant Healthcare Website: Full Project Context

_Self-contained brief for an AI assistant (e.g. ChatGPT) continuing this project without access to the repository. Compiled 21 Dec 2026 from the repo docs (README, PROJECT-BRIEF, PROJECT-NOTES, HOW-TO-USE) and the project instructions. Where the original brief and later notes differ, the later notes (sections 2 to 12) win. Nothing here is invented; anything unverified is marked as placeholder._

## How to work with me (assistant instructions)
- Be concise. When I ask for a change, give the full edited code for the affected snippet or the exact lines to change, plus where it goes.
- Never invent statistics, results, testimonials, awards, credentials, offices or partnerships. Use clearly marked placeholders until facts are verified.
- Respect the rules in section 6 (client rules) and section 7 (conventions), especially unique PHP function names per snippet.
- You cannot see the repo or the live site. If you need a file's current content, ask me to paste it.

## 1. Project overview
- **Client:** Radiant Healthcare Consultancy Group, Florida, USA. Founder and CEO: Dr. Ashraf Khan.
- **What it is:** an international healthcare consultancy and healthcare transformation firm. It is NOT a clinic, hospital, equipment supplier, vendor or software company.
- **Brand statement:** "Transforming Healthcare Through Quality, Safety & Global Standards."
- **Supporting statement:** "We help healthcare organizations strengthen clinical governance, improve patient outcomes, achieve international accreditation readiness and build sustainable, high-reliability healthcare systems."
- **Identity should convey:** international expertise, professional credibility, clinical excellence, strategic advisory, trust, measurable improvement.
- **Audiences:** hospital CEOs and executives, owners and investors, quality directors, accreditation directors, clinical governance leaders, infection prevention specialists, laboratory directors, government healthcare departments, international healthcare organizations.
- **Priority markets:** United States, GCC countries, Southeast Asia. Do not claim offices or active operations in any region unless confirmed.
- **Outside-US wording (client's words):** "We are a USA-based consultancy serving clients in the United States, the GCC and Southeast Asia. We are expanding to other parts of the world in the near future."

## 2. Client-confirmed facts
- **Website credentials:** Dr. Ashraf Khan, **MD, MPH, MBA**. Subtitle: "Executive Leadership. Physician, Healthcare Epidemiologist".
- **Email signature credentials:** MD, MPH, MBA, FACE, FAAAMS, CIC, CPHQ, plus two lines: "American Board Certified in Infection Control" and "American Board Certified in Aesthetic Medicine". Email signatures have no portrait photo.
- **Experience:** 25+ years.
- **Email:** info@radconsultgrp.com (used site-wide; all forms send there).
- **Phone:** +1 (609) 787-6450, also WhatsApp: https://wa.me/16097876450
- **Social:** LinkedIn only: https://www.linkedin.com/company/radiant-healthcare-consultancy-group/ (all other social links were removed).
- **Domains:** live https://radconsultgrp.com ; development https://dev2.radconsultgrp.com . Email "Schedule a Consultation" links to https://radconsultgrp.com/contact-us/
- **Blog section title:** "Dr Ashraf Khan - Blogs".
- **Service naming:** keep "Hospital Commissioning & Operations" (do not rename). "Corporate Occupational Health" was renamed **Occupational Medicine & Employee Health** everywhere.
- **Homepage seals:** official JCI and CAP seals are used (user's choice, 30 Nov).

## 3. Delivery method (WordPress)
- Platform: WordPress, Hello Elementor theme, Elementor Pro.
- The Elementor HTML widget hangs on large HTML, so **each page is one standalone PHP shortcode snippet**, pasted into the **Code Snippets** plugin ("Run snippet everywhere", paste everything after the first `<?php` line) and placed on its page with an Elementor **Shortcode** widget (Elementor Full Width page layout). Alternative: upload files to `wp-content/mu-plugins/`.
- Global header `[radiant_header]` and footer `[radiant_footer]` go in Elementor Pro Theme Builder Header/Footer templates (Display Conditions: Entire Site). Page snippets contain no header or footer. The header is fixed at top and reserves its own space.
- Menus and contact details come from PHP config arrays marked "EDIT HERE" at the top of the header, footer and contact snippets (`rhx_header_config()`, `rhx_footer_config()`, `radiant_contact_config()`). Links starting with `/` follow the site address; links starting with `#` jump to a section on the current page or the homepage. The current page is highlighted automatically.
- Each snippet writes minified CSS/JS once to `wp-content/uploads/radiant-snippets/<tag>-<md5>.css/js` (inline fallback if not writable). Page CSS/JS load only where the shortcode is used. Images below the fold lazy-load.
- Updating: replace the old snippet's code with the new (never keep two copies active). The older all-in-one plugin `radiant-shortcodes.zip` is outdated; do not use or update it.

## 4. Site structure and URLs
- Menu: Home `/`, About Us `/about-us/`, Services (dropdown of 10), Industries (dropdown: All Industries + 8) `/industries/`, Medical Tourism `/medical-tourism/`, Blogs `/blogs/`, Contact `/contact-us/`.
- Services live at `/services/<slug>/`; industries at `/industries/<slug>/`. WP pages are top-level (no parents); the `/services/x/` links resolve through WordPress's 404 slug-guess redirect, so **slugs must be unique and not prefixes of each other**. Set slugs by hand: WP's auto-slug from the title (e.g. `healthcare-epidemiology-infection-prevention`) breaks links; it must be `epidemiology-infection-prevention`.
- The Medical Tourism top-level page and the Medical Tourism service page can share the slug `medical-tourism` only if they have different parents.
- Blog: `/blogs/` is the Posts page (Settings > Reading: static homepage = Home, Posts page = Blogs, 10 posts per page).

### Page inventory (24 pages), snippet file and shortcode
| Page | Snippet file | Shortcode | URL / slug |
|---|---|---|---|
| Header / Footer | radiant-header.php / radiant-footer.php | `[radiant_header]` / `[radiant_footer]` | global |
| Home | radiant-home.php | `[radiant_home]` | `/` |
| About Us | radiant-about.php | `[radiant_about]` | `/about-us/` |
| Industries overview | radiant-industries.php | `[radiant_industries]` | `/industries/` |
| Medical Tourism (top menu) | radiant-medical-tourism-page.php | `[radiant_medical_tourism]` | `/medical-tourism/` |
| Contact Us | radiant-contact.php | `[radiant_contact]` | `/contact-us/` |
| Blog archive | radiant-blog-archive.php | `[radiant_blog_archive]` | Theme Builder Archive template |
| Single post | radiant-blog-post.php | `[radiant_blog_post]` | Theme Builder Single Post template |
| 01 JCI Accreditation & Readiness | radiant-jci.php | `[radiant_service_jci]` | `/services/jci-accreditation-readiness/` |
| 02 Clinical Quality Improvement | radiant-cqi.php | `[radiant_service_cqi]` | `/services/clinical-quality-improvement/` |
| 03 Healthcare Epidemiology & Infection Prevention | radiant-epidemiology.php | `[radiant_service_epidemiology]` | `/services/epidemiology-infection-prevention/` |
| 04 Patient Safety & Clinical Governance | radiant-patient-safety.php | `[radiant_service_patient_safety]` | `/services/patient-safety-clinical-governance/` |
| 05 Hospital Commissioning & Operations | radiant-commissioning.php | `[radiant_service_commissioning]` | `/services/hospital-commissioning-operations/` |
| 06 Medical Tourism & International Healthcare | radiant-medical-tourism.php | `[radiant_service_medical_tourism]` | `/services/medical-tourism/` |
| 07 Healthcare Capacity Building | radiant-capacity-building.php | `[radiant_service_capacity_building]` | `/services/healthcare-capacity-building/` |
| 08 Aesthetic Medicine & Plastic Surgery (Business Development & Accreditation) | radiant-aesthetic.php | `[radiant_service_aesthetic]` | `/services/aesthetic-medicine-plastic-surgery/` |
| 09 Capacity Building: Webinars & Seminars | radiant-webinars.php | `[radiant_service_webinars]` | `/services/webinars-seminars/` |
| 10 Occupational Medicine & Employee Health | radiant-occupational-health.php | `[radiant_service_occupational_health]` | `/services/occupational-medicine-employee-health/` |
| Industry: Hospitals & Healthcare Systems | radiant-industry-hospitals.php | `[radiant_industry_hospitals]` | `hospitals-healthcare-systems-industry` |
| Industry: Clinics & Surgical Centers | radiant-industry-clinics.php | `[radiant_industry_clinics]` | `clinics-surgical-centers-industry` |
| Industry: Medical Laboratories | radiant-industry-laboratories.php | `[radiant_industry_laboratories]` | `medical-laboratories-industry` |
| Industry: Healthcare Investors & Developers | radiant-industry-investors.php | `[radiant_industry_investors]` | `healthcare-investors-developers-industry` |
| Industry: Government & Public Health | radiant-industry-government.php | `[radiant_industry_government]` | `government-public-health-industry` |
| Industry: International & Medical Tourism Providers | radiant-industry-medical-tourism.php | `[radiant_industry_medical_tourism]` | `international-medical-tourism-providers-industry` |
| Industry: Aesthetic Medicine & Plastic Surgery | radiant-industry-aesthetic.php | `[radiant_industry_aesthetic]` | `aesthetic-medicine-plastic-surgery-industry` |
| Industry: Employers & Corporate Health | radiant-industry-employers.php | `[radiant_industry_employers]` | `employers-corporate-health-industry` |

All industry slugs end in `-industry` so they can never clash with a service page of the same title. Setting Parent = Industries is optional.

## 5. Design system
| Item | Value |
|---|---|
| Deep Navy (dominant) | `#142B4A` |
| Dark Navy | `#0B1D33` |
| Teal (buttons, links, icons) | `#247C87` |
| Light Grey | `#F4F6F8` |
| Dark text | `#374151` |
| White | `#FFFFFF` |
| Font | Manrope (Inter or DM Sans as alternatives) |

- **Style:** minimal, premium, corporate, spacious, trustworthy, fully responsive. Rounded cards, pill labels, floating info cards.
- **Avoid:** neon, heavy gradients, purple-heavy palettes, generic hospital templates, cartoon or 3D illustrations, excessive animation, AI-generated imagery or doctor portraits.
- **Only one primary call to action:** "Schedule a Consultation". Keep copy concise.
- Photo sizes: hero 1600x1000, service cards 800x500, about image 1200x900, article thumbnails 800x500. Natural light, realistic people, neutral colours.

### Homepage structure (client chose the "interactive v11" design)
Header (logo, nav, Services dropdown, Schedule a Consultation button); hero (headline, supporting text, two CTAs, large photo); short About Us intro under the hero (added 6 Dec, photo `8b.png`; the older "Who We Are" block was removed); facts band; services (10 image cards plus a consultation card, with an interactive services explorer); Global Expertise (interactive dotted world map with region panel); Our Approach (Assess, Plan, Implement, Measure, Sustain); Leadership (Dr. Khan, photo `5-enhance.png`); "Who We Work With" (4 panels linking to Hospitals, Clinics, Laboratories, Investors & Developers, plus "View All 8 Industries"); Latest blogs (auto: 1 featured + 3 "Latest articles" + 4 "More from the blog", from the 8 newest posts; tick "Stick to the top of the blog" to choose the featured post); final consultation CTA; footer.

## 6. Client rules (must follow)
- **JCI is for international clients only.** Never list JCI as a US requirement. The **Clinical Quality Improvement page must not mention JCI anywhere** (the global Services menu still lists the JCI service).
- **Client photos** (WP `uploads/2026/12/`: `1a, 2b, 3b, 4a, 5-enhance, 6a, 7b, 8b, 9b, 10a, 11a` all `.png`) may be used where natural and are **never cropped**: shown whole with `object-fit: contain` over a blurred same-image backdrop (class `.ph-c`, CSS var `--bgi`).
- **Never use** `7a.png`, `8a.png`, `9a.png` (replaced by `7b`, `8b`, `9b`). Do not use the low-resolution photos inside the client decks.
- Use only the real photo of Dr. Khan. Never generate or substitute a portrait.
- Service pages: no image reused anywhere on the site. Industries / Medical Tourism / Contact pages may repeat images. Industry child pages: 3 stock photos each, no client photos, none repeated across the 8 pages.
- Blog posts show their own photo (featured image, else first image in content, else placeholder); blog images are never cropped.
- Always link images as lower-case `.jpg` (WordPress lowercases `.JPG`).
- Placeholders for anything unverified (article dates, excerpts, copy awaiting client input).

## 7. Code conventions
- **Never share PHP function names between snippets** (Code Snippets refuses to activate on redeclare). Each snippet has its own prefix, e.g. `radiant_contact_*`, `radiant_ind_<key>_*`, `radiant_blogarc_*`, `radiant_blogpost_*`, `radiant_homeblog_*`, `rhx_*` for header/footer. Every top-level function is wrapped in `if (!function_exists(...))`.
- CSS scoped: `#rhx-gh` (header), `#rhx-gf` (footer), `.rhx` (pages); element IDs prefixed `rhx-`.
- Shortcodes are unique per snippet (table above).

## 8. Forms and email
- All `.rhx form.cf` forms (including the "Request a consultation" form at the bottom of every page) post via admin-ajax action `rhx_form`; handler in `radiant-footer.php`, recipient `rhx_form_to()`. The Contact page has its own handler (`radiant_contact_form`, recipient `radiant_contact_form_to()` in `radiant-contact.php`). Keep both recipients the same (info@radconsultgrp.com).
- Protection: WP nonce plus refresh endpoint, honeypot, 3-second minimum-fill time trap, rate limit of 5 messages per visitor per 10 minutes, no-JS fallback. Emails include the visitor's details and a Reply-To.
- WP Mail SMTP is set up by the user (Hostinger mailbox). Delivery log: option `radiant_form_log` (last 30), admin view `/wp-admin/admin-ajax.php?action=rhx_form_log`.

## 9. Blog setup
- Pages > Add New "Blogs" (slug `blogs`), set as Posts page (10 per page: page 1 = 1 large "Latest" card + 9 cards).
- Theme Builder **Archive** template with `[radiant_blog_archive]` (conditions: Archives > All Archives; add "Posts Archive/Posts Page" if `/blogs/` still shows the default list). Option `[radiant_blog_archive featured="no"]` hides the large card.
- Theme Builder **Single Post** template with `[radiant_blog_post]` (condition: Posts > All). Do not add Elementor's own title/featured image/content widgets.
- Single post shows: categories, title, excerpt, author name and role, date, reading time, "Updated" date, featured image, styled content, share buttons (LinkedIn, WhatsApp, email, copy link), auto "On this page" list from H2/H3, tags, author box, prev/next, 3 related articles, consultation CTA.
- Config: `radiant_blogpost_config()` (author name, credentials `MD, MPH, MBA`, role, bio, optional author photo (empty = initials "AK"), About link, LinkedIn, WhatsApp, related count) and `radiant_blogarc_config()` (eyebrow "Dr Ashraf Khan - Blogs", heading, intro, topics count). Writing tips: use Heading 2/3 blocks, set a featured image, one main category, fill the Excerpt box.

## 10. Images
- Media URLs: `https://dev2.radconsultgrp.com/wp-content/uploads/2026/11/<original-filename>` or `.../2026/12/<...>` (user uploads stock with original filenames, so filenames come from the user's zips).
- Client photo placement: Homepage leadership `5-enhance.png`; homepage About intro `8b.png`; About Us hero `11a.png` plus strip `3b, 6a, 2b` and others `10a, 1a, 9b`; Infection Prevention `11a, 2b`; Patient Safety `7b, 8b`; Capacity Building `4a`; Commissioning `6a, 3b`; Industries `5-enhance, 11a, 6a`; Medical Tourism `9b`; Contact `1a`.
- Service pages 03 to 05 use the services-2 zip; pages 06 to 10 use the services-3 zip (60 images, each used once, 12 per page).
- New homepage explorer images to upload at 800x500: `svc-occupational-medicine.jpg`, `svc-aesthetic-medicine.jpg`. Email icons `radiant-icon-*.png` must be in `uploads/2026/12/`.

## 11. Status (done)
- Homepage (interactive v11, with About intro patch and live blog section).
- All 10 service pages.
- Industries overview plus 8 industry child pages (placeholder copy).
- Medical Tourism page, Contact page (with form), About page.
- Blog archive and single-post snippets.
- 3 business email template designs, email signature files and icons (no photo in signature).
- Yoast SEO sheet for all 24 pages (title up to 60 chars, description 120 to 156 chars, one keyphrase per page, slugs unchanged); keep in sync with any copy change.
- Repo layout (for reference): `php-shortcodes/snippets/` (deliverable), `php-shortcodes/tools/` (Python build scripts: snipgen.py, global/, services-3-5/, services-6-10/, pages-new/, blog/, patch scripts), `elementor-alt/radiant-homepage-interactive-v11.html` (homepage source; the 6 Dec About intro patch exists only in `radiant-home.php`), `services/`, `pages/`, `email-templates/`, `seo/`, `uploads/`.

## 12. Open items
1. Service, industry and much page copy is still placeholder pending client input (client write-up copy is applied to CQI, Commissioning road map, Aesthetic roadmap, Occupational Health programs).
2. Upload `jci-patient-tracer.jpg` to `uploads/2026/12/` (JCI explorer tab 05: patient bedside, nurses, physician, surveyor).
3. Email template preview PNGs still show old placeholders (website link is set).
4. Phone layout bug: on service pages the dark "standards/toolkit chips" section can overflow to the right; grid track needs `minmax(0, 1fr)`. Fixed only on the Medical Tourism page.
5. Contact-form delivery is being checked in the delivery log (possible spam filtering).
6. Client asked which "rest of my photos" to place; waiting for their pick of any new photos.
7. Facts still to confirm from the original brief: engagement and country counts for the facts band; countries served (candidate list: USA, Holland, Pakistan, China, Hong Kong, Malaysia, Philippines, Australia, Saudi Arabia, UAE, Caribbean; do not publish as fact until confirmed); further verified qualifications; final article titles, dates and excerpts.

## 13. Ten service areas (original definitions)
JCI Accreditation & Readiness; Clinical Quality Improvement; Healthcare Epidemiology & Infection Prevention; Patient Safety & Clinical Governance; Hospital Commissioning & Operations; Medical Tourism & International Healthcare; Healthcare Capacity Building; Aesthetic Medicine & Plastic Surgery (Business Development & Accreditation); Capacity Building: Webinars & Seminars; Occupational Medicine & Employee Health (formerly Corporate Occupational Health Services Development Program).

## 14. Rebuild workflow (when editing)
Edit the page's snippet directly, or rebuild with Python 3 scripts (`npm i esbuild` needed) in `php-shortcodes/tools/`; re-apply patch scripts if the homepage is rebuilt. After edits: re-zip `radiant-snippets.zip`, update the HTML source and desktop/mobile previews, keep the SEO sheet in sync, and update the project notes. Always check desktop and mobile.
