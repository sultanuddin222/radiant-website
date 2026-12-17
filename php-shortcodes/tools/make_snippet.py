#!/usr/bin/env python3
"""Build one standalone PHP snippet (shortcode) from a single-file Radiant HTML page.
usage: make_snippet.py <page.html> <out.php> <shortcode> <fnprefix> <title> --eager N
Needs <page>.min.css / <page>.min.js next to out (made by esbuild)."""
import re, sys, pathlib, hashlib

OLD = 'https://dev2.radconsultgrp.com/wp-content/uploads/'
TOK = '{{RHX_UPLOADS}}'

a = sys.argv[1:]
i = a.index('--eager'); eager = int(a[i + 1]); del a[i:i + 2]
src, out, tag, fn, title = a
html = pathlib.Path(src).read_text(encoding='utf-8')
outp = pathlib.Path(out)
css = pathlib.Path(str(outp.with_suffix('')) + '.min.css').read_text().strip()
js = pathlib.Path(str(outp.with_suffix('')) + '.min.js').read_text().strip()

start = html.index('</style>') + len('</style>')
markup = html[start:html.index('<script>')].strip('\n')
n = [0]
def img(m):
    t = m.group(0); n[0] += 1
    if 'loading=' in t: return t
    if n[0] <= eager:
        return t[:-1] + ' fetchpriority="high">' if n[0] == 2 else t
    return t[:-1] + ' loading="lazy" decoding="async">'
markup = re.sub(r'<img\b[^>]*>', img, markup).replace(OLD, TOK)
for s in (markup, css, js):
    assert '\nRHX_' not in s and OLD not in s
ver = hashlib.md5((css + js).encode()).hexdigest()[:10]

php = f"""<?php
/**
 * Radiant Healthcare: {title}
 * Shortcode: [{tag}]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 * Then put [{tag}] in an Elementor "Shortcode" widget.
 *
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as
 * cached files, only on pages that use this shortcode. If that folder is not writable, they are
 * printed inline instead (still works). Images below the first screen lazy-load.
 * Images come from this site's uploads folder: wp-content/uploads/2026/11/<file name>.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( '{fn}_render' ) ) :

	define( '{fn.upper()}_TAG', '{tag}' );

	/** Minified CSS for this page. */
	function {fn}_css() {{
		return <<<'RHX_CSS'
{css}
RHX_CSS;
	}}

	/** Minified JS for this page. */
	function {fn}_js() {{
		return <<<'RHX_JS'
{js}
RHX_JS;
	}}

	/** Page markup. {{{{RHX_UPLOADS}}}} becomes this site's uploads URL. */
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
		$name = str_replace( '_', '-', {fn.upper()}_TAG ) . '-' . substr( md5( {fn}_css() . {fn}_js() ), 0, 10 ); // changes when CSS/JS are edited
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
		wp_enqueue_script( '{fn}', $f[1], array(), null, true );
		return true;
	}}

	/** Load the CSS in <head> on pages whose content or Elementor data contains the shortcode. */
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
			if ( preg_match( '/\\[' . {fn.upper()}_TAG . '[\\s\\]\\/]/', $hay ) ) {{
				{fn}_enqueue();
			}}
		}},
		20
	);

	function {fn}_render() {{
		$head_done = wp_style_is( '{fn}', 'done' );
		$out       = '';
		if ( ! $head_done ) {{
			// CSS not in <head> (e.g. shortcode inside a template): print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="{fn}-css">' . {fn}_css() . '</style>';
		}}
		$up   = wp_upload_dir();
		$base = esc_url( trailingslashit( $up['baseurl'] ) );
		$out .= str_replace( '{{{{RHX_UPLOADS}}}}', $base, {fn}_markup() );
		// Hide scroll-reveal items straight away; show everything if the JS never runs.
		$out .= '<script>(function(){{var R=document.getElementById("rhx");if(!R)return;R.classList.add("js");setTimeout(function(){{if(!R.dataset.ready)R.classList.remove("js")}},4000)}})();</script>';
		$f = {fn}_files();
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
			add_shortcode( {fn.upper()}_TAG, '{fn}_render' );
		}}
	);

endif;
"""
outp.write_text(php, encoding='utf-8')
print(out, len(php) // 1024, 'KB, images', n[0])
