<?php
require __DIR__ . '/wp.php';
function radiant_homeblog_html() { return '<p style="padding:40px;text-align:center">(latest blog posts load here on WordPress)</p>'; }
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$S = __DIR__ . '/../../out/snippets/';
foreach (glob($S . '*.php') as $f) require $f;
do_action('init');
if (strpos($uri, '/img/') === 0) { if (strpos($uri, 'Logo') !== false) { header('Content-Type: image/png'); readfile(__DIR__ . '/assets/radiant-logo.png'); exit; } $f = __DIR__ . $uri; if (is_file($f)) { header('Content-Type: image/jpeg'); readfile($f); exit; } http_response_code(404); exit; }
$map = ['/' => 'radiant_home', '/industries/' => 'radiant_industries'];
$k = ['hospitals-healthcare-systems-industry' => 'hospitals', 'clinics-surgical-centers-industry' => 'clinics', 'medical-laboratories-industry' => 'laboratories', 'healthcare-investors-developers-industry' => 'investors', 'government-public-health-industry' => 'government', 'international-medical-tourism-providers-industry' => 'medical_tourism', 'aesthetic-medicine-plastic-surgery-industry' => 'aesthetic', 'employers-corporate-health-industry' => 'employers'];
foreach ($k as $slug => $key) $map["/industries/$slug/"] = "radiant_industry_$key";
if (!isset($map[$uri])) { http_response_code(404); echo 'nf'; exit; }
ob_start();
echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>t</title><style>body{margin:0}</style></head><body>';
echo call_user_func($GLOBALS['SC']['radiant_header']);
echo call_user_func($GLOBALS['SC'][$map[$uri]]);
echo call_user_func($GLOBALS['SC']['radiant_footer']);
echo '</body></html>';
$h = ob_get_clean();
// local images: uploads URL -> /img/
echo preg_replace('#/img/20\d\d/\d\d/#', '/img/', $h);
