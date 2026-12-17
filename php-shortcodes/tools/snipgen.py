"""Generate a standalone WordPress shortcode snippet (PHP) from markup + minified CSS/JS."""
import re, pathlib

OLD = 'https://dev2.radconsultgrp.com/wp-content/uploads/'
TOK = '{{RHX_UPLOADS}}'


def lazy_imgs(markup, eager, hero_index=2):
    n = [0]
    def img(m):
        t = m.group(0); n[0] += 1
        if 'loading=' in t: return t
        if n[0] <= eager:
            return t[:-1] + ' fetchpriority="high">' if n[0] == hero_index else t
        return t[:-1] + ' loading="lazy" decoding="async">'
    return re.sub(r'<img\b[^>]*>', img, markup), n[0]


def build(markup, css, js, out, tag, fn, title, usage, always=False, reveal=True, extra_php=''):
    markup = markup.replace(OLD, TOK)
    for s in (markup, css, js):
        assert '\nRHX_' not in s and OLD not in s
    U = fn.upper()
    if always:
        load_doc = ('Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as\n'
                    ' * cached files on every front-end page (this is a global element). If that folder is not\n'
                    ' * writable, they are printed inline instead (still works).')
        detect = f"""	/** Global element: load the CSS in <head> on every front-end page. */
	add_action(
		'wp_enqueue_scripts',
		function () {{
			if ( ! is_admin() ) {{
				{fn}_enqueue();
			}}
		}},
		20
	);
"""
    else:
        load_doc = ('Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as\n'
                    ' * cached files, only on pages that use this shortcode. If that folder is not writable, they are\n'
                    ' * printed inline instead (still works). Images below the first screen lazy-load.')
        detect = f"""	/** Load the CSS in <head> on pages whose content or Elementor data contains the shortcode. */
	add_action(
		'wp_enqueue_scripts',
		function () {{
			if ( ! is_singular() ) {{
				return;
			}}
			$id  = get_queried_object_id();
			$hay = (string) get_post_field( 'post_content', $id );
			$el  = get_post_meta( $id, '_elementor_data', true );
			if ( is_string( $el ) ) {{
				$hay .= $el;
			}}
			if ( preg_match( '/\\[' . {U}_TAG . '[\\s\\]\\/]/', $hay ) ) {{
				{fn}_enqueue();
			}}
		}},
		20
	);
"""
    reveal_js = ''
    if reveal:
        reveal_js = """		// Hide scroll-reveal items straight away; show everything if the JS never runs.
		$out .= '<script>(function(){var R=document.getElementById("rhx");if(!R)return;R.classList.add("js");setTimeout(function(){if(!R.dataset.ready)R.classList.remove("js")},4000)})();</script>';
"""
    php = f"""<?php
/**
 * Radiant Healthcare: {title}
 * Shortcode: [{tag}]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 * {usage}
 *
 * {load_doc}
 * Images come from this site's uploads folder: wp-content/uploads/<year>/<month>/<file name>.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( '{fn}_render' ) ) :

	define( '{U}_TAG', '{tag}' );
{extra_php}
	/** Minified CSS. */
	function {fn}_css() {{
		return <<<'RHX_CSS'
{css}
RHX_CSS;
	}}

	/** Minified JS. */
	function {fn}_js() {{
		return <<<'RHX_JS'
{js}
RHX_JS;
	}}

	/** Markup. {{{{RHX_...}}}} placeholders are filled in when the shortcode renders. */
	function {fn}_markup() {{
		return <<<'RHX_HTML'
{markup}
RHX_HTML;
	}}

	/** Write the CSS/JS to uploads once (cached by the browser). Returns [css_url, js_url] or false. */
	function {fn}_files() {{
		static $res = null;
		if ( null !== $res ) {{
			return $res;
		}}
		$res = false;
		$up  = wp_upload_dir();
		if ( ! empty( $up['error'] ) ) {{
			return $res;
		}}
		$dir  = trailingslashit( $up['basedir'] ) . 'radiant-snippets';
		$url  = trailingslashit( $up['baseurl'] ) . 'radiant-snippets';
		$name = str_replace( '_', '-', {U}_TAG ) . '-' . substr( md5( {fn}_css() . {fn}_js() ), 0, 10 ); // changes when CSS/JS are edited
		$css  = $dir . '/' . $name . '.css';
		$js   = $dir . '/' . $name . '.js';
		if ( ! file_exists( $css ) || ! file_exists( $js ) ) {{
			if ( ! wp_mkdir_p( $dir ) ) {{
				return $res;
			}}
			if ( false === @file_put_contents( $css, {fn}_css() ) || false === @file_put_contents( $js, {fn}_js() ) ) {{ // phpcs:ignore
				return $res;
			}}
		}}
		$res = array( $url . '/' . $name . '.css', $url . '/' . $name . '.js' );
		return $res;
	}}

	function {fn}_enqueue() {{
		$f = {fn}_files();
		if ( ! $f ) {{
			return false;
		}}
		wp_enqueue_style( 'rhx-manrope', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( '{fn}', $f[0], array( 'rhx-manrope' ), null );
		return true;
	}}

{detect}
	function {fn}_render() {{
		$out = '';
		if ( ! wp_style_is( '{fn}', 'done' ) ) {{
			// CSS not in <head> (e.g. shortcode inside a template): print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="{fn}-css">' . {fn}_css() . '</style>';
		}}
		$up     = wp_upload_dir();
		$tokens = array( '{{{{RHX_UPLOADS}}}}' => esc_url( trailingslashit( $up['baseurl'] ) ) );
		if ( function_exists( '{fn}_tokens' ) ) {{
			$tokens = array_merge( $tokens, {fn}_tokens() );
		}}
		$out .= strtr( {fn}_markup(), $tokens );
{reveal_js}		$f = {fn}_files();
		if ( $f ) {{
			wp_enqueue_script( '{fn}', $f[1], array(), null, true );
		}} else {{
			$out .= '<script>' . {fn}_js() . '</script>';
		}}
		return $out;
	}}

	add_action(
		'init',
		function () {{
			add_shortcode( {U}_TAG, '{fn}_render' );
		}}
	);

endif;
"""
    pathlib.Path(out).write_text(php, encoding='utf-8')
    return len(php)
