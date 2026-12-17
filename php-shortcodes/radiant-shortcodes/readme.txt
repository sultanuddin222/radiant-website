=== Radiant Page Shortcodes ===
Stable tag: 1.0.0
Requires PHP: 7.4

Radiant Healthcare page designs as shortcodes, for an Elementor "Shortcode" widget.

Shortcodes:
  [radiant_home]          Homepage (interactive design, v5)
  [radiant_service_jci]   JCI Accreditation & Readiness
  [radiant_service_cqi]   Clinical Quality Improvement

Files:
  radiant-shortcodes.php   registry + loader (add new pages in rhx_sc_pages())
  templates/*.php          page markup
  assets/css, assets/js    styles/scripts (.min files are loaded; set SCRIPT_DEBUG to load the readable ones)

CSS/JS are loaded only on pages whose content or Elementor data contains one of the shortcodes,
and are versioned by file time so browsers cache them until a file changes.
Images load from this site's uploads folder (wp-content/uploads/2026/11/<file name>).
