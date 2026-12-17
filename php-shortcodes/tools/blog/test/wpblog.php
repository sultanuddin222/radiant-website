<?php
// WordPress stubs with sample posts, to render the blog snippets locally (preview only).
require __DIR__ . '/wpbase.php';
define('DAY_IN_SECONDS', 86400);
function is_admin() { return false; }
function wp_style_is() { return false; }
function wp_upload_dir() { return ['error' => '', 'basedir' => __DIR__ . '/up', 'baseurl' => 'http://localhost:8766/up']; }
function wp_mkdir_p($d) { return is_dir($d) || mkdir($d, 0777, true); }
class WP_Post { public $ID, $post_title, $post_content, $post_excerpt, $post_date, $post_modified, $post_type = 'post', $post_author = 1, $post_name, $cats = [], $tags = [], $img = '';
  function __construct($a) { foreach ($a as $k => $v) $this->$k = $v; } }
class WP_Term { public $term_id, $name, $slug, $count = 0, $description = ''; function __construct($a) { foreach ($a as $k => $v) $this->$k = $v; } }
$C = [];
foreach ([[2,'Accreditation','accreditation'],[3,'Clinical Quality','clinical-quality'],[4,'Medical Tourism','medical-tourism'],[5,'Patient Safety','patient-safety'],[6,'Capacity Building','capacity-building'],[7,'Longevity & Wellness','longevity-wellness']] as $c) $C[$c[0]] = new WP_Term(['term_id'=>$c[0],'name'=>$c[1],'slug'=>$c[2]]);
$C[2]->description = 'Articles on preparing healthcare organizations for international accreditation, including JCI readiness, surveys and sustaining compliance.';
$IM = array_values(array_filter(scandir(__DIR__ . '/img/2026/12'), fn($f) => $f[0] !== '.'));
$BODY = <<<'H'
<p>Sample text for the design preview. Your real article content from the WordPress editor appears here, with the same styles applied to paragraphs, headings, lists, quotes, images and tables.</p>
<p>Healthcare organizations preparing for international patients often ask where to begin. The answer usually starts with governance, clear accountability and a shared understanding of the standards that apply.</p>
<h2>Why this matters for healthcare leaders</h2>
<p>Leaders set the tone for quality and safety. When priorities are clear and measured, teams can focus their improvement effort where it has the most effect on patients.</p>
<ul><li>Define the scope and the standards that apply to your organization.</li><li>Agree on owners for each chapter or program area.</li><li>Measure progress with a small set of meaningful indicators.</li></ul>
<h3>Starting with a gap analysis</h3>
<p>A structured gap analysis compares current practice with the standard, then turns the findings into a prioritized plan with owners and dates.</p>
<blockquote><p>Quality is not a project with an end date. It is how an organization chooses to work every day.</p><cite>Sample quote for the preview</cite></blockquote>
<h2>Building a practical roadmap</h2>
<p>A roadmap works best when it is realistic about resources and honest about risk. The steps below are a common starting point.</p>
<ol><li>Assess current systems, documents and practice.</li><li>Plan improvements with clear owners and timelines.</li><li>Implement, train and coach frontline teams.</li><li>Measure results and sustain the gains.</li></ol>
<figure class="wp-block-image"><img src="http://localhost:8766/img/2026/12/medical-professionals-discussing-patient-care-in-h-2026-09-22-17-32-55-utc.jpg" alt="Clinical team discussing patient care"><figcaption>Image caption example from the post editor.</figcaption></figure>
<h3>Tracking progress</h3>
<table><thead><tr><th>Phase</th><th>Focus</th><th>Typical output</th></tr></thead><tbody><tr><td>Assess</td><td>Baseline and gaps</td><td>Gap analysis report</td></tr><tr><td>Plan</td><td>Priorities and owners</td><td>Action plan</td></tr><tr><td>Sustain</td><td>Monitoring</td><td>Indicator dashboard</td></tr></tbody></table>
<h2>Key takeaways</h2>
<p>Start with clear standards, involve the people who do the work, and measure what matters. <a href="#">A link inside the article</a> looks like this.</p>
H;
$T = ['Longevity Medicine and Wellness: Are Global Insurers Considering Coverage?','Healthcare Epidemiology & Clinical Quality: ERAS – Enhanced Recovery After Surgery','Accreditation: A Strategic Priority for Healthcare Organizations Pursuing International Patients','International Healthcare Capacity Building & Medical Tourism Readiness Program','Medical Tourism – Success in Clinical Quality, Patient Safety & International Standards','Embedding a Global Quality Culture: The Pathway to Patient-Centered Excellence','Building High-Reliability Hospitals: Lessons From Patient Safety Programs','Infection Prevention Programs That Survive Beyond the Survey','Preparing Your Laboratory for ISO 15189','Commissioning a New Hospital: Planning the First 100 Days','Clinical Governance for Boards and Executive Teams','Training the Next Generation of Quality Leaders'];
$CT = [[7],[3],[2],[6,4],[4],[3],[5],[3],[2],[6],[5],[6]];
$P = [];
foreach ($T as $i => $t) {
  $d = strtotime('2026-11-28') - $i * 9 * 86400;
  $P[] = new WP_Post(['ID'=>100+$i,'post_title'=>$t,'post_name'=>'post-'.($i+1),'post_content'=>$BODY . str_repeat('<p>' . str_repeat('More sample words for the preview. ', 20) . '</p>', $i % 4),
    'post_excerpt'=> $i === 0 ? 'Insurers already cover selected areas, but comprehensive coverage for longevity medicine is still emerging. The key question is which interventions show meaningful clinical benefit.' : '',
    'post_date'=>date('Y-m-d', $d),'post_modified'=>date('Y-m-d', $d + ($i === 0 ? 3*86400 : 0)),'cats'=>$CT[$i],'tags'=> $i===0 ? ['Accreditation','Insurance','Wellness'] : [],'img'=> $i === 5 ? '' : $IM[$i % count($IM)]]);
}
foreach ($P as $p) foreach ($p->cats as $c) $C[$c]->count++;
$GLOBALS['CTX'] = ['type' => 'home', 'paged' => 1, 'obj' => null, 's' => ''];
function ctx($k) { return $GLOBALS['CTX'][$k]; }
function is_home() { return ctx('type') === 'home'; }
function is_category() { return ctx('type') === 'cat'; }
function is_tag() { return false; } function is_tax() { return false; } function is_author() { return false; } function is_date() { return false; }
function is_search() { return ctx('type') === 'search'; }
function is_archive() { return is_category(); }
function is_singular($t = null) { return ctx('type') === 'single'; }
function get_queried_object() { return ctx('obj'); }
function get_queried_object_id() { $o = ctx('obj'); return $o ? ($o instanceof WP_Post ? $o->ID : $o->term_id) : 0; }
function get_search_query() { return ctx('s'); }
function get_the_archive_title() { return ''; }
function single_term_title($p, $e) { return ctx('obj')->name; }
function term_description() { return ctx('obj')->description; }
function get_option($k) { return ['page_for_posts' => 5, 'show_on_front' => 'page', 'default_category' => 1, 'posts_per_page' => 10][$k] ?? null; }
function get_permalink($p) { if (is_int($p) && $p === 5) return home_url('/blogs/'); return home_url('/blogs/' . $p->post_name . '/'); }
function get_category_link($c) { return home_url('/category/' . $c->slug . '/'); }
function get_tag_link($t) { return home_url('/tag/' . sanitize_title($t->name) . '/'); }
function sanitize_title($s) { return strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $s), '-')); }
function get_categories($a) { $c = array_values(array_filter($GLOBALS['C'], fn($x) => $x->count)); usort($c, fn($a, $b) => $b->count - $a->count); return array_slice($c, 0, $a['number']); }
function wp_count_posts() { return (object) ['publish' => count($GLOBALS['P'])]; }
function get_the_category($id) { foreach ($GLOBALS['P'] as $p) if ($p->ID === $id) return array_map(fn($c) => $GLOBALS['C'][$c], $p->cats); return []; }
function wp_get_post_categories($id) { foreach ($GLOBALS['P'] as $p) if ($p->ID === $id) return $p->cats; return []; }
function get_the_tags($id) { foreach ($GLOBALS['P'] as $p) if ($p->ID === $id && $p->tags) return array_map(fn($t) => new WP_Term(['name' => $t]), $p->tags); return false; }
function get_post_thumbnail_id($p) { return $p->img ? $p->ID : 0; }
function has_post_thumbnail($p) { return (bool) $p->img; }
function pimg($id) { foreach ($GLOBALS['P'] as $p) if ($p->ID === $id) return 'http://localhost:8766/img/2026/12/' . $p->img; }
function wp_get_attachment_image_url($id, $s) { return pimg($id); }
function wp_get_attachment_image($id, $s, $i, $a) { $o = '<img src="' . pimg($id) . '"'; foreach ($a as $k => $v) $o .= " $k=\"" . esc_attr($v) . '"'; return $o . '>'; }
function wp_get_attachment_caption($id) { return ''; }
function get_post_meta($id, $k, $s = false) { return ''; }
function get_post_field($f, $id) { return ''; }
function get_the_title($p) { return htmlspecialchars($p->post_title); }
function get_the_date($f, $p) { return $f === 'U' ? strtotime($p->post_date) : ($f === 'c' ? date('c', strtotime($p->post_date)) : date('F j, Y', strtotime($p->post_date))); }
function get_the_modified_date($f, $p) { return $f === 'U' ? strtotime($p->post_modified) : date('F j, Y', strtotime($p->post_modified)); }
function has_excerpt($p) { return $p->post_excerpt !== ''; }
function strip_shortcodes($s) { return $s; }
function wp_strip_all_tags($s) { return trim(strip_tags($s)); }
function wp_trim_words($t, $n, $m) { $w = preg_split('/\s+/', $t); return count($w) > $n ? implode(' ', array_slice($w, 0, $n)) . $m : $t; }
function shortcode_atts($d, $a) { return array_merge($d, (array) $a); }
function get_query_var($k) { return $k === 'paged' ? (ctx('paged') > 1 ? ctx('paged') : 0) : 0; }
function wp_kses($s) { return $s; }
function wp_reset_postdata() {}
function setup_postdata($p) {}
function get_post() { return ctx('type') === 'single' ? ctx('obj') : null; }
function get_posts($a) { $r = []; foreach ($GLOBALS['P'] as $p) { if (in_array($p->ID, $a['post__not_in'] ?? [])) continue; if (!empty($a['category__in']) && !array_intersect($a['category__in'], $p->cats)) continue; $r[] = $p; } return array_slice($r, 0, $a['posts_per_page']); }
function post_password_required() { return false; }
function apply_filters($h, $v) { return $v; }
function get_the_content($a, $b, $p) { return $p->post_content; }
function get_the_author_meta($k, $id) { return ''; }
function get_adjacent_post($a, $b, $prev) { $o = ctx('obj'); foreach ($GLOBALS['P'] as $i => $p) if ($p->ID === $o->ID) return $GLOBALS['P'][$prev ? $i + 1 : $i - 1] ?? null; }
class WP_Query { public $posts = [], $found_posts = 0, $max_num_pages = 1, $q = [];
  function __construct($a = null) { $all = $GLOBALS['P']; $t = ctx('type');
    if ($t === 'cat') $all = array_values(array_filter($all, fn($p) => in_array(ctx('obj')->term_id, $p->cats)));
    if ($t === 'search') $all = array_values(array_filter($all, fn($p) => stripos($p->post_title, ctx('s')) !== false));
    $per = 10; $pg = ctx('paged'); $this->q = ['paged' => $pg > 1 ? $pg : 0, 'posts_per_page' => $per];
    $this->found_posts = count($all); $this->max_num_pages = (int) ceil(count($all) / $per); $this->posts = array_slice($all, ($pg - 1) * $per, $per); }
  function get($k) { return $this->q[$k] ?? ''; } }
function paginate_links($a) { $o = ''; $base = strtok($_SERVER['REQUEST_URI'], '?'); $base = preg_replace('#page/\d+/$#', '', $base);
  $u = fn($n) => $n > 1 ? $base . "page/$n/" : $base;
  if ($a['current'] > 1) $o .= '<a class="prev page-numbers" href="' . $u($a['current'] - 1) . '">' . $a['prev_text'] . '</a>';
  for ($i = 1; $i <= $a['total']; $i++) $o .= $i === $a['current'] ? "<span aria-current=\"page\" class=\"page-numbers current\">$i</span>" : '<a class="page-numbers" href="' . $u($i) . "\">$i</a>";
  if ($a['current'] < $a['total']) $o .= '<a class="next page-numbers" href="' . $u($a['current'] + 1) . '">' . $a['next_text'] . '</a>';
  return $o; }
