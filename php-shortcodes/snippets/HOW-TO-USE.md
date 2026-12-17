# Radiant website: PHP shortcode snippets

Twenty-seven standalone files. Each one registers one shortcode and works on its own.

| File | What it is | Shortcode |
|---|---|---|
| `radiant-header.php` | Global header (all pages) | `[radiant_header]` |
| `radiant-footer.php` | Global footer (all pages) | `[radiant_footer]` |
| `radiant-home.php` | Homepage content | `[radiant_home]` |
| `radiant-about.php` | About Us page content (page URL `/about-us/`) | `[radiant_about]` |
| `radiant-jci.php` | JCI Accreditation & Readiness content (`/services/jci-accreditation-readiness/`) | `[radiant_service_jci]` |
| `radiant-cqi.php` | Clinical Quality Improvement content (`/services/clinical-quality-improvement/`) | `[radiant_service_cqi]` |
| `radiant-epidemiology.php` | Healthcare Epidemiology & Infection Prevention content (`/services/epidemiology-infection-prevention/`) | `[radiant_service_epidemiology]` |
| `radiant-patient-safety.php` | Patient Safety & Clinical Governance content (`/services/patient-safety-clinical-governance/`) | `[radiant_service_patient_safety]` |
| `radiant-commissioning.php` | Hospital Commissioning & Operations content (`/services/hospital-commissioning-operations/`) | `[radiant_service_commissioning]` |
| `radiant-medical-tourism.php` | Medical Tourism & International Healthcare content (`/services/medical-tourism/`) | `[radiant_service_medical_tourism]` |
| `radiant-capacity-building.php` | Healthcare Capacity Building content (`/services/healthcare-capacity-building/`) | `[radiant_service_capacity_building]` |
| `radiant-aesthetic.php` | Aesthetic Medicine & Plastic Surgery content (`/services/aesthetic-medicine-plastic-surgery/`) | `[radiant_service_aesthetic]` |
| `radiant-webinars.php` | Capacity Building: Webinars & Seminars content (`/services/webinars-seminars/`) | `[radiant_service_webinars]` |
| `radiant-occupational-health.php` | Occupational Medicine & Employee Health content (`/services/occupational-medicine-employee-health/`) | `[radiant_service_occupational_health]` |
| `radiant-industries.php` | Industries page (page URL `/industries/`) | `[radiant_industries]` |
| `radiant-industry-hospitals.php` | Industry page: Hospitals & Healthcare Systems (slug `hospitals-healthcare-systems-industry`) | `[radiant_industry_hospitals]` |
| `radiant-industry-clinics.php` | Industry page: Clinics & Surgical Centers (slug `clinics-surgical-centers-industry`) | `[radiant_industry_clinics]` |
| `radiant-industry-laboratories.php` | Industry page: Medical Laboratories (slug `medical-laboratories-industry`) | `[radiant_industry_laboratories]` |
| `radiant-industry-investors.php` | Industry page: Healthcare Investors & Developers (slug `healthcare-investors-developers-industry`) | `[radiant_industry_investors]` |
| `radiant-industry-government.php` | Industry page: Government & Public Health (slug `government-public-health-industry`) | `[radiant_industry_government]` |
| `radiant-industry-medical-tourism.php` | Industry page: International & Medical Tourism Providers (slug `international-medical-tourism-providers-industry`) | `[radiant_industry_medical_tourism]` |
| `radiant-industry-aesthetic.php` | Industry page: Aesthetic Medicine & Plastic Surgery (slug `aesthetic-medicine-plastic-surgery-industry`) | `[radiant_industry_aesthetic]` |
| `radiant-industry-employers.php` | Industry page: Employers & Corporate Health (slug `employers-corporate-health-industry`) | `[radiant_industry_employers]` |
| `radiant-medical-tourism-page.php` | Medical Tourism page, top menu (page URL `/medical-tourism/`). Not the same as the Medical Tourism service page above | `[radiant_medical_tourism]` |
| `radiant-contact.php` | Contact Us page with contact form (page URL `/contact-us/`) | `[radiant_contact]` |
| `radiant-blog-archive.php` | Blog listing: Posts page, categories, tags, authors, search results (Theme Builder **Archive** template) | `[radiant_blog_archive]` |
| `radiant-blog-post.php` | Single blog post design (Theme Builder **Single Post** template) | `[radiant_blog_post]` |

The page snippets no longer contain a header or footer. Those come only from the global header and footer.

## 1. Install the snippets
**Code Snippets plugin:** Snippets → Add New, paste everything **after the first line `<?php`**, choose **Run snippet everywhere**, Save and Activate. One snippet per file.
**Or** upload the files to `wp-content/mu-plugins/` (they load automatically).

When you update a file, replace the old snippet's code with the new one (don't keep two copies active).

## 2. Global header and footer (Elementor Pro Theme Builder)
1. Templates → Theme Builder → **Header** → Add New. Drop a **Shortcode** widget, paste `[radiant_header]`. Remove any padding on the container. Publish, Display Conditions: **Entire Site**.
2. Same for **Footer** with `[radiant_footer]`.
3. These replace the Hello Elementor theme header/footer.

The header stays fixed at the top by itself (no Elementor "sticky" setting needed) and reserves its own space, so page content starts below it.

## 3. Pages
Edit the page with Elementor, delete the old HTML widget, add a **Shortcode** widget with the page's shortcode. Use the **Elementor Full Width** page layout (so the theme header/footer are not doubled). Update, then clear any cache.

## 4. Blogs (Elementor Pro Theme Builder)
These two snippets show your real WordPress posts, so you only write posts (title, featured image, content, excerpt, categories, tags) and the design is applied automatically.

**One-time setup**
1. Pages → Add New, title **Blogs**, slug `blogs`, leave it empty, Publish.
2. Settings → Reading: "Your homepage displays" = **A static page**, Homepage = your Home page, **Posts page = Blogs**. Set "Blog pages show at most" to **10** (page 1 shows 1 large "Latest" card + 9 cards; later pages show 10).
3. Activate `radiant-blog-archive.php` and `radiant-blog-post.php` in Code Snippets (same way as the others).

**Archive template (blog listing)**
1. Templates → Theme Builder → **Archive** → Add New. Choose the blank option (don't use the Elementor "Archive Posts" widget).
2. Drop a **Shortcode** widget, paste `[radiant_blog_archive]`. Remove padding on the container and set its Content Width to Full Width.
3. Publish, Display Conditions: **Include → Archives → All Archives** (this covers the Posts page `/blogs/`, categories, tags, authors, dates and search results). If `/blogs/` still shows the theme's default list, also add the condition **Posts Archive** (or **Posts Page**, depending on your Elementor version).
4. Optional: `[radiant_blog_archive featured="no"]` shows only the card grid (no large "Latest" card).

**Single post template**
1. Templates → Theme Builder → **Single Post** → Add New, blank.
2. Drop a **Shortcode** widget, paste `[radiant_blog_post]`. No padding, Full Width container.
3. Publish, Display Conditions: **Include → Posts → All** (Posts).
4. Don't add Elementor's Post Title / Featured Image / Post Content widgets; the shortcode already shows all of these.
5. In the editor preview the template shows your latest post. Use Settings (gear) → Preview Settings to pick another one.

**What the single post shows:** categories, title, the post excerpt (if you write one) under the title, Dr. Ashraf Khan's name and role, date, reading time, "Updated" date when edited later, the featured image, your content (headings, lists, quotes, images, tables and embeds are styled), share buttons (LinkedIn, WhatsApp, email, copy link), an automatic "On this page" list built from the post's H2/H3 headings, tags, an author box, previous/next article, 3 related articles (same category first) and the consultation call to action.

**Writing tips:** use Heading 2 / Heading 3 blocks for sections (they build the "On this page" list); set a Featured Image on each post (any shape works; a placeholder shows if missing); put each post in one main category (the first one is shown on cards); the Excerpt box gives the card summary, otherwise the first words of the post are used. Images in the content can be any size.

**Blog settings to edit (EDIT HERE near the top of each file):**
- `radiant-blog-post.php` → `radiant_blogpost_config()`: author name, credentials (`MD, MPH, MBA`), role, short bio, optional author photo URL (empty = initials "AK"), About page link, LinkedIn, WhatsApp number, number of related articles.
- `radiant-blog-archive.php` → `radiant_blogarc_config()`: the listing's eyebrow ("Dr Ashraf Khan - Blogs"), heading and intro, number of topics in "Browse by topic".
- `blog_url` in both: leave `''` to use the Posts page from Settings → Reading.

**Homepage blog section:** `[radiant_home]` now shows your latest 8 published posts automatically (1 large Featured card, 3 in "Latest articles", 4 in "More from the blog"), with their featured image, category, date, reading time and link. To choose the Featured post, tick **Stick to the top of the blog** on that post; otherwise the newest post is featured. Fewer posts simply show fewer cards. The number is set in `radiant_homeblog_count()` in `radiant-home.php`.

**Menus:** the header and footer "Blogs" link and the homepage "View All Blogs" button go to `/blogs/` (your site address is added automatically).

## Editing the menus, links and contact details
Open `radiant-header.php` / `radiant-footer.php` and edit the list near the top marked **EDIT HERE**:
- Services in the dropdown and footer, with their page URLs (`/services/<slug>/`, placeholders until the real pages exist).
- Email `info@radconsultgrp.com`, phone `+1 (609) 787-6450` (click-to-call), a **WhatsApp** button (`https://wa.me/16097876450`) in the footer, and a **LinkedIn icon** (the only social link) in the top bar and footer. Set any value to `''` to hide it.
- The Contact Us page has its own copy of the phone, WhatsApp and LinkedIn values in `radiant_contact_config()` near the top of `radiant-contact.php` (EDIT HERE).
Links starting with `/` follow your site address automatically; links starting with `#` (e.g. `#rhx-cta`) jump to that section on the current page, or to the homepage section if the page doesn't have it.
The current page is highlighted in the main menu, the Services menu and the footer automatically.

Main menu and footer links: Home `/`, About Us `/about-us/`, Industries `/industries/` (dropdown with the 8 industry pages, see below), Medical Tourism `/medical-tourism/`, Blogs `/blogs/`, Contact `/contact-us/`. Create the pages at these addresses (Pages → Add New, set the slug).
The Medical Tourism page (`/medical-tourism/`, top level) and the Medical Tourism service page (`/services/medical-tourism/`, under Services) can share the slug `medical-tourism` because they have different parent pages.

## Forms and email
- The **Contact Us** form and the **Request a consultation** form at the bottom of every page now send an email to `info@radconsultgrp.com` (before, the page forms did not send anything).
- The address is set in `rhx_form_to()` in `radiant-footer.php` and in `radiant_contact_form_to()` in `radiant-contact.php` (EDIT HERE). Keep the two the same.
- The footer and Contact snippets use different function names, and every function in them is wrapped in a `function_exists` check, so Code Snippets accepts them in any order.
- Each email has the visitor's details and a Reply-To with their address, so you can answer with Reply.
- Protection: WordPress security token (nonce), hidden spam trap, minimum fill-in time, and at most 5 messages per visitor per 10 minutes. Works without JavaScript too.
- Sending uses WordPress mail. If test messages don't arrive (or land in spam), install an SMTP plugin such as **WP Mail SMTP** and connect it to the `radconsultgrp.com` mailbox.
- Delivery log: while logged in as admin, open `/wp-admin/admin-ajax.php?action=rhx_form_log` to see the last 30 form submissions and what happened to each (handed to mail server, mail error with the reason, or blocked by the spam trap). Both forms write to the same log.
- After installing, send one test message from `/contact-us/` and one from any service page.


## New images to upload (Media Library, December 2026 folder)
- `svc-occupational-medicine.jpg` (homepage services explorer, tab 07)
- `svc-aesthetic-medicine.jpg` (homepage services explorer, tab 08)
Recommended size 800×500.

Service pages 03, 04 and 05 use the images from your services-2.zip, uploaded to the Media Library December 2026 folder with their original file names (`wp-content/uploads/2026/12/<file name>`).

Service pages 06 to 10 use the images from your services-3.zip (all 60, each used once, 12 per page), uploaded to the December 2026 folder with their original file names. All image links use lower-case `.jpg`, matching the files in the Media Library.
The page URLs above match the links already in the header and footer menus.

Client photos (Media Library, December 2026 folder, names as sent by the client) are always shown whole, never cropped, and each is used once:
- Homepage, Leadership section: `5-enhance.png`
- About Us: `10a.png`, `1a.png`, `9b.png`
- Infection Prevention: `11a.png`, `2b.png` · Patient Safety: `7b.png`, `8b.png` · Capacity Building: `4a.png` · Commissioning: `6a.png`, `3b.png`
The homepage "Learn More About Us" buttons link to `/about-us/`; create the About Us page at that address.

## Industries, Medical Tourism and Contact Us photos
These three pages use photos already in your Media Library (December 2026 folder, from your services-2 and services-3 zips; some also appear on service pages) plus client photos, so there is nothing new to upload.
- Industries: a photo for each of the 8 sectors, two hero photos, and client photos `5-enhance.png`, `11a.png`, `6a.png`.
- Medical Tourism: photos from the Medical Tourism service set, plus client photo `9b.png`.
- Contact Us: client photo `1a.png`.
Client photos are always shown whole, never cropped.

## Industry pages (added 5 December 2026)
Eight pages, one per industry. Create each one with Pages → Add New, use the title below, then **set the slug exactly as shown** (Quick Edit → Slug, or the URL Slug box in the page settings). Every slug ends in `-industry` so it can never clash with a service page that has the same title (WordPress would otherwise make `aesthetic-medicine-plastic-surgery-2`, and links would land on the service page). Use the Elementor Full Width layout and add a Shortcode widget with the shortcode.

| Page title | Slug | Parent | Shortcode |
|---|---|---|---|
| Hospitals & Healthcare Systems | `hospitals-healthcare-systems-industry` | Industries (optional) | `[radiant_industry_hospitals]` |
| Clinics & Surgical Centers | `clinics-surgical-centers-industry` | Industries (optional) | `[radiant_industry_clinics]` |
| Medical Laboratories | `medical-laboratories-industry` | Industries (optional) | `[radiant_industry_laboratories]` |
| Healthcare Investors & Developers | `healthcare-investors-developers-industry` | Industries (optional) | `[radiant_industry_investors]` |
| Government & Public Health | `government-public-health-industry` | Industries (optional) | `[radiant_industry_government]` |
| International & Medical Tourism Providers | `international-medical-tourism-providers-industry` | Industries (optional) | `[radiant_industry_medical_tourism]` |
| Aesthetic Medicine & Plastic Surgery | `aesthetic-medicine-plastic-surgery-industry` | Industries (optional) | `[radiant_industry_aesthetic]` |
| Employers & Corporate Health | `employers-corporate-health-industry` | Industries (optional) | `[radiant_industry_employers]` |

Links use `/industries/<slug>/`. A parent page is optional: if the page is top-level (like your service pages), WordPress still finds it from the slug and redirects; if you set Parent = Industries, the address matches exactly.

What links to them:
- **Header:** new **Industries** dropdown (like Services): "All Industries" (the overview page) plus the 8 pages. The Industries button is highlighted on all of these pages. Edit the list in `rhx_header_config()` → `industries`.
- **Footer:** new **Industries** column. Edit in `rhx_footer_config()` → `industries`. (The footer Blogs link now also goes to `/blogs/`, like the header.)
- **Industries page:** each sector tile at the top opens its page, and each sector panel has an "Explore …" button.
- **Homepage, "Who We Work With":** the 4 panels open Hospitals, Clinics, Laboratories and Investors & Developers (on phones one tap opens the page), plus a new "View All 8 Industries" button.

Copy on these pages is placeholder until the client sends details. Photos: stock images already in your Media Library (no client photos, nothing new to upload), 3 per page, none repeated across the 8 pages and none taken from the Industries, Medical Tourism or homepage. The Hospitals and Investors pages use two photos from the November 2026 folder (JCI set); the rest are in the December 2026 folder.

## Speed
Each snippet saves its minified CSS and JS once as small files in `wp-content/uploads/radiant-snippets/`, which browsers cache. Page CSS/JS load only on the page that uses that shortcode; header and footer CSS/JS load on every page. If that folder can't be written, everything is printed inline instead and still works. Images below the first screen lazy-load.

## Note
The older all-in-one plugin (`radiant-shortcodes.zip`) is out of date. Use these snippets instead, not both.

Service page slugs must match the addresses above exactly. WordPress makes the slug from the page title, so "Healthcare Epidemiology & Infection Prevention" becomes `healthcare-epidemiology-infection-prevention`, which gives "Page not found". Set that page's slug to `epidemiology-infection-prevention` (parent: Services).

## 6 Dec 2026 update: About Us intro + clearer photos
Re-paste `radiant-home.php` and `radiant-about.php` (replace the whole snippet code). Nothing else changes.
- Homepage: a short "About Us" intro (one paragraph: who we are, what we do, why clients choose us) now sits directly under the hero, before the services band. The older "Who We Are" block further down was removed so it isn't repeated. Photo: `2026/12/8b.png`.
- About Us page: the hero shows one large photo (`2026/12/11a.png`) instead of two small overlapping ones, and a 3-photo strip was added under "Who We Are" (`2026/12/3b.png`, `6a.png`, `2b.png`).
- All five photos must exist in Media Library under 2026/12 with exactly these names (lower-case .png). Never use 7a.png, 8a.png or 9a.png (replaced by 7b, 8b, 9b).
