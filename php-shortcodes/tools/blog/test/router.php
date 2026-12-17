<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (strpos($uri, '/img/') === 0 || strpos($uri, '/up/') === 0) { $f = __DIR__ . $uri; if (is_file($f)) { $e = pathinfo($f, PATHINFO_EXTENSION); header('Content-Type: ' . ['png'=>'image/png','jpg'=>'image/jpeg','css'=>'text/css','js'=>'application/javascript'][$e]); readfile($f); exit; } http_response_code(404); exit; }
require __DIR__ . '/wpblog.php';
$S = '/mnt/project-files/php-shortcodes/snippets/';
foreach (['radiant-header', 'radiant-footer'] as $f) require $S . $f . '.php';
require __DIR__ . '/../out/radiant-blog-archive.php';
require __DIR__ . '/../out/radiant-blog-post.php';
do_action('init');
$tag = 'radiant_blog_archive';
if (preg_match('#page/(\d+)/$#', $uri, $m)) $CTX['paged'] = (int) $m[1];
if (preg_match('#^/category/([a-z-]+)/#', $uri, $m)) { $CTX['type'] = 'cat'; foreach ($C as $c) if ($c->slug === $m[1]) $CTX['obj'] = $c; }
elseif (!empty($_GET['s'])) { $CTX['type'] = 'search'; $CTX['s'] = $_GET['s']; }
elseif (preg_match('#^/blogs/(post-\d+)/$#', $uri, $m)) { $CTX['type'] = 'single'; foreach ($P as $p) if ($p->post_name === $m[1]) $CTX['obj'] = $p; $tag = 'radiant_blog_post'; }
$wp_query = new WP_Query();
echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>t</title><style>body{margin:0}</style></head><body>';
echo call_user_func($GLOBALS['SC']['radiant_header']);
echo call_user_func($GLOBALS['SC'][$tag]);
echo call_user_func($GLOBALS['SC']['radiant_footer']);
foreach ($GLOBALS['JS'] ?? [] as $s) echo '<script src="' . $s . '"></script>'; echo '</body></html>';
