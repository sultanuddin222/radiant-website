	/** Minified CSS. */
	function __P___css() {
		return <<<'RHX_CSS'
%%CSS%%
RHX_CSS;
	}

	/** Minified JS. */
	function __P___js() {
		return <<<'RHX_JS'
%%JS%%
RHX_JS;
	}

	/** Icons used on the page (inline SVG sprite). */
	function __P___svg() {
		return '<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>'
			. '<symbol id="rb-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>'
			. '<symbol id="rb-right" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></symbol>'
			. '<symbol id="rb-down" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>'
			. '<symbol id="rb-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></symbol>'
			. '<symbol id="rb-cal" viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M3.5 10h17M8 3v4M16 3v4"/></symbol>'
			. '<symbol id="rb-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></symbol>'
			. '<symbol id="rb-doc" viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></symbol>'
			. '<symbol id="rb-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/></symbol>'
			. '<symbol id="rb-link" viewBox="0 0 24 24"><path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1 1"/><path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1-1"/></symbol>'
			. '<symbol id="rb-refresh" viewBox="0 0 24 24"><path d="M20 11a8 8 0 0 0-14.6-4.5L4 8M4 4v4h4M4 13a8 8 0 0 0 14.6 4.5L20 16M20 20v-4h-4"/></symbol>'
			. '</defs></svg>';
	}

	/** Brand icons (filled). */
	function __P___brand( $which ) {
		if ( 'li' === $which ) {
			return '<svg class="brand" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>';
		}
		return '<svg class="brand" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.8h-.01a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.72.98 1-3.63-.24-.37a9.8 9.8 0 0 1-1.5-5.22c0-5.42 4.41-9.83 9.84-9.83 2.63 0 5.1 1.03 6.95 2.88a9.77 9.77 0 0 1 2.88 6.95c0 5.42-4.41 9.83-9.84 9.83zm8.37-18.2A11.76 11.76 0 0 0 12.05.13C5.5.13.17 5.46.17 12c0 2.09.55 4.13 1.59 5.93L.07 24l6.22-1.63a11.82 11.82 0 0 0 5.75 1.47h.01c6.54 0 11.87-5.33 11.87-11.87 0-3.17-1.23-6.15-3.48-8.39z"/></svg>';
	}

	/** Address of the blog listing: the "Posts page" from Settings > Reading, else the value in the config. */
	function __P___blog_url() {
		$c = __P___config();
		if ( ! empty( $c['blog_url'] ) ) {
			return 0 === strpos( $c['blog_url'], '/' ) ? home_url( $c['blog_url'] ) : $c['blog_url'];
		}
		$pid = (int) get_option( 'page_for_posts' );
		if ( $pid && 'page' === get_option( 'show_on_front' ) ) {
			return get_permalink( $pid );
		}
		return home_url( '/blogs/' );
	}

	/** Make "/path/" links follow the site address. */
	function __P___url( $u ) {
		return ( is_string( $u ) && 0 === strpos( $u, '/' ) ) ? home_url( $u ) : $u;
	}

	/** Reading time in minutes (about 220 words a minute). */
	function __P___mins( $post ) {
		$words = str_word_count( wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ) ) );
		return max( 1, (int) ceil( $words / 220 ) );
	}

	/** Short summary: the post's excerpt if written, else the first words of the content. */
	function __P___excerpt( $post, $words = 26 ) {
		$t = has_excerpt( $post ) ? $post->post_excerpt : strip_shortcodes( (string) $post->post_content );
		$t = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $t ) ) );
		return wp_trim_words( $t, $words, '…' );
	}

	/** First category (not "Uncategorized"), or null. */
	function __P___cat( $post ) {
		$cats = get_the_category( $post->ID );
		foreach ( (array) $cats as $c ) {
			if ( (int) get_option( 'default_category' ) !== (int) $c->term_id || count( $cats ) === 1 ) {
				return ( 'uncategorized' === $c->slug ) ? null : $c;
			}
		}
		return null;
	}

	/** The post's own photo: its featured image, else the first image inside the post content. Returns array( 'id' => attachment ID or 0, 'url' => image URL ), or null when the post has no photo at all. */
	function __P___pic( $post ) {
		static $cache = array();
		$post = get_post( $post );
		if ( ! $post ) {
			return null;
		}
		if ( array_key_exists( $post->ID, $cache ) ) {
			return $cache[ $post->ID ];
		}
		$r  = null;
		$id = (int) get_post_thumbnail_id( $post );
		if ( $id ) {
			$r = array( 'id' => $id, 'url' => (string) wp_get_attachment_image_url( $id, 'large' ) );
		} elseif ( preg_match( '/<img\b[^>]*>/i', (string) $post->post_content, $m ) ) {
			$tag = $m[0];
			$url = '';
			if ( preg_match( '/\bwp-image-(\d+)\b/', $tag, $k ) && wp_attachment_is_image( (int) $k[1] ) ) {
				$id = (int) $k[1];
			}
			if ( preg_match( '/\bsrc\s*=\s*(["\'])(.*?)\1/is', $tag, $s ) ) {
				$url = trim( html_entity_decode( $s[2], ENT_QUOTES ) );
			}
			if ( ! $id && '' !== $url && 0 !== strpos( $url, 'data:' ) ) {
				$id = (int) attachment_url_to_postid( preg_replace( '/-\d+x\d+(?=\.[a-z0-9]{3,4}$)/i', '', strtok( $url, '?' ) ) );
				if ( $id && ! wp_attachment_is_image( $id ) ) {
					$id = 0;
				}
			}
			if ( $id ) {
				$url = (string) wp_get_attachment_image_url( $id, 'large' );
			}
			if ( '' !== $url && 0 !== strpos( $url, 'data:' ) ) {
				$r = array( 'id' => $id, 'url' => $url );
			}
		}
		$cache[ $post->ID ] = $r;
		return $r;
	}

	/** Post photo (featured image, else first image in the content) (contain + soft blurred fill, so any photo shape works) or a neutral placeholder. */
	function __P___img( $post, $size = 'large', $eager = false, $sizes = '(max-width: 600px) 100vw, (max-width: 960px) 50vw, 400px' ) {
		$pic = __P___pic( $post );
		if ( ! $pic ) {
			return '<span class="rb-im ph"><svg class="ico"><use href="#rb-doc"/></svg></span>';
		}
		$id = $pic['id'];
		if ( ! $id ) { // photo from the post content that is not in the Media Library
			return '<span class="rb-im" style="--bgi:url(\'' . esc_url( $pic['url'] ) . '\')"><img class="rb-img" src="' . esc_url( $pic['url'] ) . '" alt="' . esc_attr( html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES ) ) . '" loading="' . ( $eager ? 'eager' : 'lazy' ) . '" decoding="async"></span>';
		}
		$src = wp_get_attachment_image_url( $id, 'medium' );
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		$img = wp_get_attachment_image(
			$id,
			$size,
			false,
			array(
				'alt'      => '' !== $alt ? $alt : get_the_title( $post ),
				'loading'  => $eager ? 'eager' : 'lazy',
				'decoding' => 'async',
				'sizes'    => $sizes,
				'class'    => 'rb-img',
			)
		);
		return '<span class="rb-im" style="--bgi:url(\'' . esc_url( $src ) . '\')">' . $img . '</span>';
	}

	/** Date + reading time line. */
	function __P___meta( $post, $date = true ) {
		$m = __P___mins( $post );
		$o = '<span class="rb-meta">';
		if ( $date ) {
			$o .= '<span><svg class="ico"><use href="#rb-cal"/></svg><time datetime="' . esc_attr( get_the_date( 'c', $post ) ) . '">' . esc_html( get_the_date( '', $post ) ) . '</time></span>';
		}
		$o .= '<span><svg class="ico"><use href="#rb-clock"/></svg>' . esc_html( sprintf( '%d min read', $m ) ) . '</span></span>';
		return $o;
	}

	/** One article card. */
	function __P___card( $post, $i = 0 ) {
		$cat = __P___cat( $post );
		$d   = $i ? ' style="--d:' . esc_attr( number_format( ( $i % 3 ) * 0.08, 2 ) ) . 's"' : '';
		return '<a class="rb-c" href="' . esc_url( get_permalink( $post ) ) . '" data-r="up"' . $d . '>'
			. __P___img( $post )
			. '<span class="tx"><span class="top">' . ( $cat ? '<span class="lc">' . esc_html( $cat->name ) . '</span>' : '<span class="lc">Article</span>' ) . '</span>'
			. '<h3 class="h3">' . esc_html( get_the_title( $post ) ) . '</h3>'
			. '<p>' . esc_html( __P___excerpt( $post, 24 ) ) . '</p>'
			. '<span class="ft">' . __P___meta( $post ) . '<span class="go" aria-hidden="true"><svg class="ico"><use href="#rb-arrow"/></svg></span></span></span></a>';
	}

	/** Closing consultation band. */
	function __P___cta() {
		$c = __P___config();
		return '<section class="rb-cta"><div class="wrap"><div class="rb-cta-in" data-r="up">'
			. '<div><span class="eye lt">Work With Radiant</span><h2 class="h2">Turn Insight Into <em>Measurable Improvement</em></h2>'
			. '<p>Talk to our team about accreditation readiness, clinical quality, patient safety or international healthcare development.</p></div>'
			. '<div class="hbtns"><a class="btn" href="' . esc_url( __P___url( $c['cta_url'] ) ) . '">Schedule a Consultation <svg class="ico"><use href="#rb-arrow"/></svg></a>'
			. '<a class="btn gh" href="' . esc_url( __P___url( $c['services_url'] ) ) . '">Explore Our Services</a></div>'
			. '</div></div></section>';
	}

	/** Write the CSS/JS to uploads once (cached by the browser). Returns [css_url, js_url] or false. */
	function __P___files() {
		static $res = null;
		if ( null !== $res ) {
			return $res;
		}
		$res = false;
		$up  = wp_upload_dir();
		if ( ! empty( $up['error'] ) ) {
			return $res;
		}
		$dir  = trailingslashit( $up['basedir'] ) . 'radiant-snippets';
		$url  = trailingslashit( $up['baseurl'] ) . 'radiant-snippets';
		$name = str_replace( '_', '-', __TAGC__ ) . '-' . substr( md5( __P___css() . __P___js() ), 0, 10 ); // changes when CSS/JS are edited
		$css  = $dir . '/' . $name . '.css';
		$js   = $dir . '/' . $name . '.js';
		if ( ! file_exists( $css ) || ! file_exists( $js ) ) {
			if ( ! wp_mkdir_p( $dir ) ) {
				return $res;
			}
			if ( false === @file_put_contents( $css, __P___css() ) || false === @file_put_contents( $js, __P___js() ) ) { // phpcs:ignore
				return $res;
			}
		}
		$res = array( $url . '/' . $name . '.css', $url . '/' . $name . '.js' );
		return $res;
	}

	function __P___enqueue() {
		$f = __P___files();
		if ( ! $f ) {
			return false;
		}
		wp_enqueue_style( 'rhx-manrope', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( __TAGC__, $f[0], array( 'rhx-manrope' ), null );
		return true;
	}

	/** CSS + JS around the markup. */
	function __P___wrap( $html ) {
		$out = '';
		if ( ! wp_style_is( __TAGC__, 'done' ) ) {
			// CSS not in <head> yet: print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="' . esc_attr( __TAGC__ ) . '-css">' . __P___css() . '</style>';
		}
		$out .= $html;
		// Hide scroll-reveal items straight away; show everything if the JS never runs.
		$out .= '<script>(function(){var R=document.getElementById("rhx");if(!R)return;R.classList.add("js");setTimeout(function(){if(!R.dataset.ready)R.classList.remove("js")},4000)})();</script>';
		$f = __P___files();
		if ( $f && ! ( defined( 'ELEMENTOR_VERSION' ) && isset( $_GET['elementor-preview'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_enqueue_script( __TAGC__, $f[1], array(), null, true );
		} else {
			$out .= '<script>' . __P___js() . '</script>';
		}
		return $out;
	}
