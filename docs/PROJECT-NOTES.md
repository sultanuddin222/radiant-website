# Radiant Healthcare Website – Project Notes

Working notes collected from the project between 26 Nov and 7 Dec 2026. They record decisions, client-confirmed facts, file locations and conventions. Where these differ from [PROJECT-BRIEF.md](PROJECT-BRIEF.md), these notes win.

Paths below are relative to the repository root. In the original project they lived under `/mnt/project-files/`.

## 1. Client-confirmed facts
- **Website credentials (27 Nov):** Dr. Ashraf Khan, **MD, MPH, MBA**. Subtitle: "Executive Leadership. Physician, Healthcare Epidemiologist".
- **Email signature credentials (27 Nov):** MD, MPH, MBA, FACE, FAAAMS, CIC, CPHQ; "American Board Certified in Infection Control"; "American Board Certified in Aesthetic Medicine". No portrait photo in email signatures.
- **Experience:** 25+ years.
- **Contact (4 Dec):** email `info@radconsultgrp.com` (used site-wide, all forms send there); phone +1 (609) 787-6450 (also WhatsApp, `wa.me/16097876450`).
- **Social:** LinkedIn only: https://www.linkedin.com/company/radiant-healthcare-consultancy-group/ (all other social links removed).
- **Domains:** live site `https://radconsultgrp.com`; development site `https://dev2.radconsultgrp.com`. Email "Schedule a Consultation" links to `https://radconsultgrp.com/contact-us/`.
- **Positioning outside the US (client wording, Contact FAQ):** "We are a USA-based consultancy serving clients in the United States, the GCC and Southeast Asia. We are expanding to other parts of the world in the near future."
- **Blog section title:** "Dr Ashraf Khan - Blogs".
- Service name stays **Hospital Commissioning & Operations** (do not rename). "Corporate Occupational Health" was renamed **Occupational Medicine & Employee Health** everywhere.

## 2. Client rules
- **JCI** is for international clients only. Never list JCI as a US requirement. The **Clinical Quality Improvement** page must not mention JCI anywhere (the global header Services menu still lists the JCI service).
- **Client photos** (WP `uploads/2026/12/`: 1a, 2b, 3b, 4a, 5-enhance, 6a, 7b, 8b, 9b, 10a, 11a `.png`) may be used where natural. **Never crop them**: show whole with `object-fit: contain` and a blurred same-image backdrop (class `.ph-c`, CSS var `--bgi`).
- **Never use** `7a.png`, `8a.png` or `9a.png`; they are replaced by `7b.png`, `8b.png`, `9b.png`.
- Do not use the low-resolution photos inside the client decks.
- Service pages: no image reused anywhere on the site. Industries / Medical Tourism / Contact pages may repeat images. Industry child pages: 3 stock photos each, no client photos, none repeated.
- Blog posts show their own photo (featured image, else first image in content, else placeholder). Blog images are never cropped.
- Homepage uses the official JCI and CAP seals (user's choice, 30 Nov).

## 3. Site structure and URLs
- Menu: Home `/`, About Us `/about-us/`, Services (dropdown of 10), Industries (dropdown: All Industries + 8) `/industries/`, Medical Tourism `/medical-tourism/`, Blogs `/blogs/`, Contact `/contact-us/`.
- Services: `/services/<slug>/`, e.g. `/services/epidemiology-infection-prevention/`. Set the WordPress page slug by hand; WP's auto-slug from the title (e.g. `healthcare-epidemiology-infection-prevention`) breaks links.
- Industries: `/industries/<slug>/`; all 8 slugs end in `-industry` (hospitals-healthcare-systems-industry, clinics-surgical-centers-industry, medical-laboratories-industry, healthcare-investors-developers-industry, government-public-health-industry, international-medical-tourism-providers-industry, aesthetic-medicine-plastic-surgery-industry, employers-corporate-health-industry).
- The user's WP pages are all top-level (no parents). `/services/x/` and `/industries/x/` links resolve through WP's 404 slug-guess redirect, so slugs must be unique and not prefixes of each other.
- Blog: `/blogs/` is the Posts page (10 per page).

## 4. How pages are delivered (PHP shortcode snippets)
- The Elementor HTML widget hangs on large HTML, so each page ships as **one standalone PHP file** in `php-shortcodes/snippets/`, pasted into the Code Snippets plugin and placed with an Elementor Shortcode widget. Full steps: `php-shortcodes/snippets/HOW-TO-USE.md`. All snippets are zipped in `php-shortcodes/radiant-snippets.zip`.
- Header `[radiant_header]` and footer `[radiant_footer]` are global, placed in Elementor Pro Theme Builder templates (Entire Site), not inside page snippets. Menus/contacts come from PHP config arrays marked "EDIT HERE" (`rhx_header_config`, `rhx_footer_config`).
- CSS is scoped (`#rhx-gh`, `#rhx-gf` for header/footer, `.rhx` for pages); IDs are prefixed `rhx-`.
- Snippets write their CSS/JS once to `uploads/radiant-snippets/<tag>-<md5>.css/js` (inline fallback). Page CSS loads only where its shortcode is used.
- **Naming rule:** never share PHP function names between snippets (Code Snippets refuses to activate on redeclare). Each snippet uses its own prefix (`radiant_contact_*`, `radiant_ind_<key>_*`, `radiant_blogarc_*`, `radiant_blogpost_*`, `radiant_homeblog_*`) and every top-level function is wrapped in a `function_exists` guard (`tools/pages-new/guard.py`).
- `php-shortcodes/radiant-shortcodes.zip` (combined plugin) is **outdated**; do not update it.

### Shortcodes
| Page | File | Shortcode |
|---|---|---|
| Header / Footer | radiant-header.php / radiant-footer.php | `[radiant_header]` / `[radiant_footer]` |
| Home | radiant-home.php | `[radiant_home]` |
| About Us | radiant-about.php | `[radiant_about]` |
| Industries | radiant-industries.php | `[radiant_industries]` |
| Industry pages (8) | radiant-industry-<key>.php | `[radiant_industry_<key>]` (hospitals, clinics, laboratories, investors, government, medical_tourism, aesthetic, employers) |
| Medical Tourism (top-level) | radiant-medical-tourism-page.php | `[radiant_medical_tourism]` |
| Contact Us | radiant-contact.php | `[radiant_contact]` |
| Blog archive | radiant-blog-archive.php | `[radiant_blog_archive]` (Theme Builder Archive) |
| Single post | radiant-blog-post.php | `[radiant_blog_post]` (Theme Builder Single Post) |
| 01 JCI Accreditation & Readiness | radiant-jci.php | `[radiant_service_jci]` |
| 02 Clinical Quality Improvement | radiant-cqi.php | `[radiant_service_cqi]` |
| 03 Epidemiology & Infection Prevention | radiant-epidemiology.php | `[radiant_service_epidemiology]` |
| 04 Patient Safety & Clinical Governance | radiant-patient-safety.php | `[radiant_service_patient_safety]` |
| 05 Hospital Commissioning & Operations | radiant-commissioning.php | `[radiant_service_commissioning]` |
| 06 Medical Tourism & International Healthcare | radiant-medical-tourism.php | `[radiant_service_medical_tourism]` |
| 07 Healthcare Capacity Building | radiant-capacity-building.php | `[radiant_service_capacity_building]` |
| 08 Aesthetic Medicine & Plastic Surgery | radiant-aesthetic.php | `[radiant_service_aesthetic]` |
| 09 Webinars & Seminars | radiant-webinars.php | `[radiant_service_webinars]` |
| 10 Occupational Medicine & Employee Health | radiant-occupational-health.php | `[radiant_service_occupational_health]` |

## 5. Forms
- All `.rhx form.cf` forms post via admin-ajax action `rhx_form` (handler in `radiant-footer.php`, recipient `rhx_form_to()`); Contact page has its own handler (`radiant_contact_form`, recipient `radiant_contact_form_to()`). Nonce + refresh endpoint, honeypot, 3 s time trap, rate limit, no-JS fallback.
- WP Mail SMTP set up by the user (Hostinger). Delivery log: option `radiant_form_log` (last 30), admin view `/wp-admin/admin-ajax.php?action=rhx_form_log`.

## 6. Images
- WordPress media URLs: `https://dev2.radconsultgrp.com/wp-content/uploads/2026/11/<original-filename>` or `.../2026/12/...`. The user uploads stock with original filenames, so filenames must come from the user's zips.
- **Always link `.jpg` in lower case** (WP lowercases `.JPG`).
- Pending upload: `uploads/2026/12/jci-patient-tracer.jpg` (JCI explorer tab 05; client wants patient bedside + nurses + physician + surveyor). Email icons `radiant-icon-*.png` must be in `uploads/2026/12/`.
- The cloud sandbox could not reach dev2.radconsultgrp.com; local copies of images are inside `uploads/image-zips/` and `uploads/client-photos/` and `homepage-v3/Homepage-html-v3.zip`.

## 7. File locations
- **Current homepage HTML source:** `elementor-alt/radiant-homepage-interactive-v11.html` (the 6 Dec About intro patch is applied only to the snippet `radiant-home.php`, not to this HTML). Older homepage versions were not exported.
- Service page HTML sources and previews: `services/` (CQI v4 is the base for later builds).
- Other page sources and previews: `pages/` (about, contact, industries, medical tourism, `industries/`, `blog/`, `about-intro-update/`).
- Build tools (Python, esbuild): `php-shortcodes/tools/` (`snipgen.py`, `global/` header/footer, `services-3-5/`, `services-6-10/`, `pages-new/` incl. industry builder and PHP test harness, `blog/`, patch scripts `about-intro-patch.py`, `blog/home_blogs_patch.py`, `pages-new/home_ind_patch.py`; re-apply patches if home is rebuilt).
- Email templates: `email-templates/` (3 designs, signature files, icons, HOW-TO-USE.md).
- SEO: `seo/radiant-yoast-seo-meta.xlsx/.csv` (24 pages; title ≤60, description 120–156, one keyphrase per page, slugs unchanged). Update if page copy changes.
- Earlier explorations: `elementor/`, `homepage-v2/`, `homepage-v3/` (superseded).
- `uploads/`: files the user uploaded to the project, renamed by content and sorted into folders (client photos, client write-up decks, stock image zips, badges, logo, screenshots). [uploads/INDEX.md](../uploads/INDEX.md) lists each file with its original upload id.

## 8. Open items
- Service, industry and much page copy is still placeholder pending client input (copy from the client write-up decks is applied to CQI, Commissioning road map, Aesthetic roadmap, Occupational Health programs).
- Upload `jci-patient-tracer.jpg`.
- Email templates: website link set; preview PNGs still show old placeholders.
- Phone layout bug: on service pages the dark "standards/toolkit chips" section can overflow right (grid track not `minmax(0,1fr)`); fixed only on the Medical Tourism page.
- Contact-form delivery: user was checking the delivery log (possible spam filtering).
- Client asked which "rest of my photos" to place; awaiting their pick of any new photos.
