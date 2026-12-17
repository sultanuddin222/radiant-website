# Radiant Healthcare Consultancy Group – Website

Design and build files for the Radiant Healthcare Consultancy Group website (WordPress, Hello Elementor + Elementor Pro). Every page is delivered as a standalone PHP shortcode snippet.

- **Brief:** [docs/PROJECT-BRIEF.md](docs/PROJECT-BRIEF.md)
- **Decisions, client facts, conventions, open items:** [docs/PROJECT-NOTES.md](docs/PROJECT-NOTES.md)
- **Install the pages in WordPress:** [php-shortcodes/snippets/HOW-TO-USE.md](php-shortcodes/snippets/HOW-TO-USE.md)

## Folder map
| Folder | What's in it |
|---|---|
| `php-shortcodes/snippets/` | **The deliverable.** One PHP file per page plus global header/footer. `HOW-TO-USE.md` explains setup. |
| `php-shortcodes/radiant-snippets.zip` | All snippets zipped. |
| `php-shortcodes/tools/` | Python build scripts, shared CSS/JS, patch scripts and local PHP test harnesses used to generate the snippets. |
| `php-shortcodes/radiant-shortcodes/`, `radiant-shortcodes.zip` | Older combined plugin. Outdated, kept for reference. |
| `elementor-alt/` | Interactive homepage design (client-chosen). Current source: `radiant-homepage-interactive-v11.html`. Badges and previews. |
| `services/` | HTML sources and desktop/mobile previews for the 10 service pages. |
| `pages/` | HTML sources and previews for About, Contact, Industries (+8 industry pages), Medical Tourism, blog templates. |
| `email-templates/` | 3 business email designs, email signature files, icons, how-to. |
| `seo/` | Yoast SEO keyphrase/title/description sheet for 24 pages. |
| `elementor/`, `homepage-v2/`, `homepage-v3/` | Earlier homepage designs (superseded). `homepage-v3` zip holds local copies of stock photos. |
| `uploads/` | Files uploaded by the client/user, sorted into `client-photos/`, `client-decks/`, `image-zips/`, `badges/`, `brand/`, `photos/`, `design-files/` and `screenshots/`. See [uploads/INDEX.md](uploads/INDEX.md). |
| `docs/` | Project brief and notes. |

## How pages are delivered
1. Install the **Code Snippets** plugin in WordPress.
2. Add each file from `php-shortcodes/snippets/` as a snippet (run everywhere) and activate it.
3. Put `[radiant_header]` and `[radiant_footer]` in Elementor Pro Theme Builder header/footer templates (Entire Site).
4. On each page, add an Elementor **Shortcode** widget with the page's shortcode (table in `docs/PROJECT-NOTES.md`). Blog archive/single go in Theme Builder Archive/Single Post templates.
5. Set page slugs by hand to match the links (see notes, section 3).

Edit menus and contact details in the "EDIT HERE" config arrays at the top of the header, footer and contact snippets.

## Continuing in a new Claude project
1. Create a project and add this repository to it.
2. Point Claude to `README.md` and `docs/PROJECT-NOTES.md` first; they hold the client rules (JCI only for international clients, never crop client photos, never use 7a/8a/9a, lower-case `.jpg`, unique PHP function names per snippet).
3. Paste `docs/PROJECT-BRIEF.md` into the project instructions or topic if you want it always in context.
4. To change a page, edit its snippet directly, or rebuild with the scripts in `php-shortcodes/tools/` (Python 3 + `npm i esbuild`), then re-zip `radiant-snippets.zip` and update the HTML source/preview.
5. Keep `docs/PROJECT-NOTES.md` updated with new decisions.
