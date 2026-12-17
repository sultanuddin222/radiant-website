<?php
// Minimal WordPress stubs to render the Radiant snippets and run the form handler locally.
define('ABSPATH', __DIR__ . '/');
define('MINUTE_IN_SECONDS', 60);
$GLOBALS['A'] = []; $GLOBALS['SC'] = []; $GLOBALS['T'] = [];
function add_action($h, $f, $p = 10) { $GLOBALS['A'][$h][] = $f; }
function do_action($h) { foreach ($GLOBALS['A'][$h] ?? [] as $f) call_user_func($f); }
function add_shortcode($t, $f) { $GLOBALS['SC'][$t] = $f; }
function home_url($p = '/') { return 'http://localhost:8765' . $p; }
function admin_url($p) { return 'http://localhost:8765/wp-admin/' . $p; }
function esc_url($u) { return htmlspecialchars($u, ENT_QUOTES); }
function esc_url_raw($u) { return $u; }
function esc_attr($s) { return htmlspecialchars($s, ENT_QUOTES); }
function esc_html($s) { return htmlspecialchars($s, ENT_QUOTES); }
function wp_upload_dir() { return ['error' => 'no', 'basedir' => '', 'baseurl' => 'http://localhost:8765/img']; }
function trailingslashit($s) { return rtrim($s, '/') . '/'; }
function wp_style_is() { return false; }
function wp_enqueue_script() {} function wp_enqueue_style() {}
function is_admin() { return false; } function is_singular() { return true; }
function wp_create_nonce($a) { return 'N0NCE'; }
function wp_verify_nonce($n, $a) { return $n === 'N0NCE'; }
function antispambot($e) { $o = ''; foreach (str_split($e) as $c) $o .= '&#' . ord($c) . ';'; return $o; }
function sanitize_email($e) { return preg_replace('/[^a-z0-9@._+-]/i', '', $e); }
function is_email($e) { return (bool) filter_var($e, FILTER_VALIDATE_EMAIL); }
function sanitize_text_field($s) { return trim(preg_replace('/[\r\n\t ]+/', ' ', strip_tags($s))); }
function sanitize_textarea_field($s) { return trim(strip_tags($s)); }
function wp_unslash($s) { return $s; }
function wp_doing_ajax() { return defined('DOING_AJAX'); }
function wp_send_json_success($d) { header('Content-Type: application/json'); echo json_encode(['success' => true, 'data' => $d]); exit; }
function wp_send_json_error($d, $c = 400) { http_response_code($c); header('Content-Type: application/json'); echo json_encode(['success' => false, 'data' => $d]); exit; }
function get_transient($k) { $f = sys_get_temp_dir() . "/rhxt_$k"; return is_file($f) ? (int) file_get_contents($f) : false; }
function set_transient($k, $v, $t) { file_put_contents(sys_get_temp_dir() . "/rhxt_$k", $v); }
function wp_mail($to, $s, $b, $h) { file_put_contents(__DIR__ . '/mail.log', "TO: $to\nSUBJECT: $s\n" . implode("\n", $h) . "\n\n$b\n-----\n", FILE_APPEND); return true; }
function wp_specialchars_decode($s) { return htmlspecialchars_decode($s); }
function nocache_headers() {}
function wp_get_referer() { return $_SERVER['HTTP_REFERER'] ?? false; }
function remove_query_arg($k, $u) { return $u; } function add_query_arg($k, $v, $u) { return $u . (strpos($u, '?') ? '&' : '?') . "$k=$v"; }
function wp_safe_redirect($u) { header('Location: ' . $u, true, 302); }
function get_queried_object_id() { return 1; }
