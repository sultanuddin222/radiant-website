<?php
require __DIR__ . '/wp.php';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$S = __DIR__ . '/../out/snippets/';
foreach (['radiant-header', 'radiant-footer', 'radiant-industries', 'radiant-medical-tourism-page', 'radiant-contact', 'radiant-cqi'] as $f) require $S . $f . '.php';
do_action('init');
if ($uri === '/wp-admin/admin-ajax.php') { define('DOING_AJAX', 1); $a = $_REQUEST['action'] ?? ''; do_action("wp_ajax_nopriv_$a"); exit; }
if ($uri === '/wp-admin/admin-post.php') { $a = $_REQUEST['action'] ?? ''; do_action("admin_post_nopriv_$a"); exit; }
if (strpos($uri, '/img/') === 0) { if (strpos($uri, 'Logo') !== false) { header('Content-Type: image/png'); readfile(__DIR__ . '/assets/radiant-logo.png'); exit; } $f = __DIR__ . $uri; if (is_file($f)) { header('Content-Type: ' . (substr($f, -3) === 'png' ? 'image/png' : 'image/jpeg')); readfile($f); exit; } http_response_code(404); exit; }
$map = ['/industries/' => 'radiant_industries', '/medical-tourism/' => 'radiant_medical_tourism', '/contact-us/' => 'radiant_contact', '/services/clinical-quality-improvement/' => 'radiant_service_cqi'];
if (!isset($map[$uri])) { http_response_code(404); echo 'nf'; exit; }
echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>t</title><style>body{margin:0}</style></head><body>';
echo call_user_func($GLOBALS['SC']['radiant_header']);
echo call_user_func($GLOBALS['SC'][$map[$uri]]);
echo call_user_func($GLOBALS['SC']['radiant_footer']);
echo '</body></html>';
