# Build Industries, Medical Tourism (top-level) and Contact Us snippets. Run from the work dir (has tools/, src/cqi-v4.html, np/).
import re, sys, subprocess, pathlib
sys.path.insert(0, 'tools'); sys.path.insert(0, 'np')
from snipgen import build, lazy_imgs
import content
content.REL['08'] = ('/services/aesthetic-medicine-plastic-surgery/', 'spark', 'Aesthetic Medicine &amp; Plastic Surgery', 'Business development and accreditation readiness for aesthetic practices.')
from newpages import *
from about import CSS as ABOUT_CSS
ES = 'tools/node_modules/.bin/esbuild'
LOCAL = len(sys.argv) > 1 and sys.argv[1] == 'local'
BASE = open('src/cqi-v4.html', encoding='utf-8').read()
FORM_JS = open('np/form.js', encoding='utf-8').read()
FORM_CSS = open('np/form.css', encoding='utf-8').read()
FORM_PHP = open('np/form_handler_contact.php', encoding='utf-8').read()
PHC = open('np/phc.css', encoding='utf-8').read()


def mini(text, ext, name):
    p = pathlib.Path(f'b/{name}.{ext}'); p.write_text(text, encoding='utf-8')
    subprocess.run([ES, str(p), '--minify', f'--outfile=b/{name}.min.{ext}', '--log-level=warning'], check=True)
    return pathlib.Path(f'b/{name}.min.{ext}').read_text().strip()


def assemble(body, css, js, note, cta=None, opt=None, own_cta=False, pre_js=''):
    h = BASE
    a = h.index('    <!-- PAGE HERO -->')
    b = h.index('    <!-- CTA + FORM')
    if own_cta:
        b = h.index('</section>', b) + len('</section>\n')
    h = h[:a] + body.lstrip('\n') + '\n' + h[b:]
    if cta:
        h, n = re.subn(r'Start Your <em>Quality Improvement</em> Conversation', cta[0], h); assert n == 1
        h, n = re.subn(r'discuss your clinical quality goals', 'discuss your ' + cta[1], h); assert n == 1
        h = h.replace('<option selected>Clinical Quality Improvement</option>', '<option>Clinical Quality Improvement</option>')
        if opt:
            o = f'<option>{opt}</option>'; assert h.count(o) == 1, o
            h = h.replace(o, f'<option selected>{opt}</option>')
        else:
            h = h.replace('<option value="" disabled>Select a service area</option>', '<option value="" disabled selected>Select a service area</option>')
    h = h.replace('</defs></svg>', EXTRA_SYM + '\n</defs></svg>', 1)
    h = h.replace('</style>', css + '\n</style>', 1)
    old = re.search(r"        /\* form: hook up to a real handler when building \*/\n        \$\('#rhx-form'\)\.addEventListener\('submit', function\(e\) \{\n            e\.preventDefault\(\)\n        \}\);\n", h)
    assert old, 'form hook'
    keep = '' if own_cta else old.group(0)
    h = h[:old.start()] + js.lstrip('\n') + '\n' + keep + h[old.end():]
    if pre_js:
        h = h.replace('<script>', '<script>\n' + pre_js + '\n</script>\n<script>', 1)
    h = h.replace('{{IMG:bg}}', UP12 + 'traveler-pulling-a-black-suitcase-through-a-busy-t-2026-11-10-01-42-50-utc.jpg')
    top = h.index('<link rel="preconnect"')
    return note + '\n' + h[top:]


def snip(h, out, tag, fn, title, eager, extra=''):
    css = mini(re.search(r'<style>(.*?)</style>', h, re.S).group(1), 'css', out)
    js = mini('\n;\n'.join(re.findall(r'<script>(.*?)</script>', h, re.S)), 'js', out)
    markup = h[h.index('</style>') + 8:h.index('<script>')].strip('\n')
    markup, n = lazy_imgs(markup, eager, hero_index=1)
    sz = build(markup, css, js, f'out/snippets/{out}.php', tag, fn, title,
               f'Then put [{tag}] in an Elementor "Shortcode" widget. Header and footer come from [radiant_header] / [radiant_footer].', extra_php=extra)
    print(out, sz // 1024, 'KB', n, 'imgs')


for d_ in ('out/snippets', 'out/pages', 'out/local'):
    pathlib.Path(d_).mkdir(parents=True, exist_ok=True)

ind = assemble(industries_body(), PHC + COMMON_CSS + IND_CSS, IND_JS,
               '<!-- Radiant Healthcare: Industries page (v2, photos, 4 Dec 2026). URL /industries/. Built on the service-page template. No header/footer (global shortcodes).\n'
               '     Photos: existing Media Library images (2026/12), some also used on service pages, plus client photos 5-enhance, 11a, 6a (shown whole). Copy from the approved homepage, About page and project brief. -->',
               cta=('Find the Right <em>Starting Point</em>', 'organization’s goals'))
mt = assemble(mt_body(), PHC + COMMON_CSS + MT_CSS, MT_JS,
              '<!-- Radiant Healthcare: Medical Tourism page (v2, photos, 4 Dec 2026). URL /medical-tourism/. Separate from the service page /services/medical-tourism/.\n'
              '     Photos: existing Media Library images (2026/12) from the Medical Tourism service set, plus client photo 9b.png (shown whole). -->',
              cta=('Build a Program <em>Patients Can Trust</em>', 'international patient program goals'), opt='Medical Tourism &amp; International Healthcare')
ct = assemble(contact_body(), FORM_CSS + ABOUT_CSS + PHC + COMMON_CSS + CT_CSS, CT_JS,
              '<!-- Radiant Healthcare: Contact Us page (v2, 4 Dec 2026, client photo 1a.png). URL /contact-us/. Form emails info@radconsultgrp.com through WordPress (wp_mail).\n'
              '     {{RHX_...}} values are filled in by the PHP snippet. -->', own_cta=True, pre_js=FORM_JS)

CT_PHP = FORM_PHP + '''
	/** Values for this page: email (from radiant_contact_form_to() above), form address, security token, no-JavaScript status message. */
	/** EDIT HERE: phone (also WhatsApp) and LinkedIn shown on the Contact Us page. The email comes from radiant_contact_form_to() above. */
	function radiant_contact_config() {
		return array(
			'phone'    => '+1 (609) 787-6450',
			'whatsapp' => '+1 (609) 787-6450',
			'linkedin' => 'https://www.linkedin.com/company/radiant-healthcare-consultancy-group/',
		);
	}

	function radiant_contact_tokens() {
		$e  = antispambot( sanitize_email( radiant_contact_form_to() ) );
		$c  = radiant_contact_config();
		$st = '';
		if ( isset( $_GET['rhx_sent'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$st = '<p class="cf-st ok" role="status">Thank you. Your message has been sent and our team will follow up by email.</p>';
		} elseif ( isset( $_GET['rhx_err'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$st = '<p class="cf-st err" role="status">Sorry, your message could not be sent. Please check the form and try again, or email us at ' . $e . '.</p>';
		}
		return array(
			'{{RHX_EMAIL}}'  => $e,
			'{{RHX_PHONE}}'  => esc_html( $c['phone'] ),
			'{{RHX_TEL}}'    => esc_attr( preg_replace( '/[^0-9+]/', '', $c['phone'] ) ),
			'{{RHX_WA}}'     => esc_attr( preg_replace( '/[^0-9]/', '', $c['whatsapp'] ) ),
			'{{RHX_LI}}'     => esc_url( $c['linkedin'] ),
			'{{RHX_POST}}'   => esc_url( admin_url( 'admin-post.php' ) ),
			'{{RHX_NONCE}}'  => esc_attr( wp_create_nonce( 'radiant_contact_form' ) ),
			'{{RHX_FORM}}'   => radiant_contact_form_attrs(),
			'{{RHX_STATUS}}' => $st,
		);
	}
'''
for h, page, out, tag, fn, title, eager, extra in [
        (ind, 'industries.html', 'radiant-industries', 'radiant_industries', 'rhx_industries', 'Industries page', 2, ''),
        (mt, 'medical-tourism.html', 'radiant-medical-tourism-page', 'radiant_medical_tourism', 'rhx_mtp', 'Medical Tourism page', 2, ''),
        (ct, 'contact-us.html', 'radiant-contact', 'radiant_contact', 'radiant_contact', 'Contact Us page', 0, CT_PHP)]:
    assert '{{IMG' not in h
    pathlib.Path('out/pages/' + page).write_text(h, encoding='utf-8')
    snip(h, out, tag, fn, title, eager, extra)
    if LOCAL:
        loc = h.replace(UP12, 'img/').replace('{{RHX_EMAIL}}', 'info@radconsultgrp.com').replace('{{RHX_POST}}', '#').replace('{{RHX_NONCE}}', 'x').replace('{{RHX_FORM}}', ' data-ajax="/ajax" data-nonce="x" data-to="info@radconsultgrp.com"').replace('{{RHX_STATUS}}', '').replace('{{RHX_PHONE}}', '+1 (609) 787-6450').replace('{{RHX_TEL}}', '+16097876450').replace('{{RHX_WA}}', '16097876450').replace('{{RHX_LI}}', 'https://www.linkedin.com/company/radiant-healthcare-consultancy-group/')
        pathlib.Path('out/local/' + page).write_text(loc, encoding='utf-8')
