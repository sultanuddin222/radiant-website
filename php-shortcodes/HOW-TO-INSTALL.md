# Radiant pages as shortcodes (WordPress plugin)

The big HTML blocks are now a small plugin. Elementor only holds a one-line shortcode, so the editor stays fast, and the CSS/JS are separate files the browser caches.

| Page | Shortcode |
|---|---|
| Homepage | `[radiant_home]` |
| JCI Accreditation & Readiness | `[radiant_service_jci]` |
| Clinical Quality Improvement | `[radiant_service_cqi]` |

## Install (once)

1. WordPress admin → **Plugins → Add New → Upload Plugin**.
2. Choose `radiant-shortcodes.zip` → **Install Now** → **Activate**.

## Use on a page

1. Edit the page with Elementor and **delete the old HTML widget**.
2. Drag in a **Shortcode** widget (free Elementor widget) and paste the shortcode, e.g. `[radiant_home]`.
3. Keep the same page layout you used before (Elementor Full Width / Canvas). **Update** the page.
4. Clear any cache plugin / CDN cache once.

Note: right after you drop the widget in, the Elementor preview may look unstyled. Click **Update** and reload the editor; the styles load once the shortcode is saved on the page.

## What changed (and what didn't)

- Design and behaviour are the same as the HTML files. Checked by rendering both versions side by side at desktop (1440px) and mobile (390px): screenshots were pixel-identical, no JavaScript errors.
- CSS and JS load as minified files (about 40% smaller) **only** on pages that use a Radiant shortcode, with a version number that changes when a file changes, so browsers cache them.
- Images below the first screen now lazy-load; the logo and hero images load first.
- Images still come from your Media Library at `wp-content/uploads/2026/11/<same file name>`. The domain is taken from the site automatically, so the same plugin works on dev2 and on the live site (as long as the images sit in the same `2026/11` folder there).

## Editing later

- Text/markup: `templates/home.php`, `templates/service-jci.php`, `templates/service-cqi.php`.
- Styles/scripts: `assets/css/*.css`, `assets/js/*.js`. The site loads the `.min` files; add `define('SCRIPT_DEBUG', true);` to `wp-config.php` to load the readable ones while editing.
- New pages (the other 8 services, inner pages) get added as one template + one line in `rhx_sc_pages()` in `radiant-shortcodes.php`; then upload the updated zip (Plugins → Add New → Upload replaces the old version).

## Why a plugin rather than a Code Snippets snippet

A plugin *is* a PHP snippet, just packaged with its CSS/JS files. The Code Snippets plugin can only hold PHP, so the 60–75 KB of CSS and JS would have to be printed inline again on every page view (no browser caching), which loses most of the speed gain. If you still want a snippet, it can be done, but the plugin is recommended.
