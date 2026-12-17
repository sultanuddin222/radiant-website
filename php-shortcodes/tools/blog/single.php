<?php
/**
 * Radiant Healthcare: Single blog post design
 * Shortcode: [radiant_blog_post]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 *
 * Put [radiant_blog_post] in an Elementor "Shortcode" widget inside an Elementor Pro Theme Builder
 * SINGLE POST template (conditions: Posts > All). It shows the post being viewed: title, categories,
 * date, reading time, featured image, the content you write in the post editor, tags, author box,
 * share buttons, an automatic "On this page" list from the post's headings, previous/next links,
 * related articles and a consultation call to action.
 *
 * Header and footer come from [radiant_header] / [radiant_footer].
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as cached
 * files. If that folder is not writable, they are printed inline instead (still works).
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'radiant_blogpost_render' ) ) :

	define( 'RADIANT_BLOGPOST_TAG', 'radiant_blog_post' );

	/**
	 * EDIT HERE.
	 * blog_url: address of the blog listing used in the breadcrumb. Leave '' to use the "Posts page"
	 *           chosen in Settings > Reading (recommended: a page called Blogs at /blogs/).
	 * author_*: shown on every post. Leave author_name '' to use each post's WordPress author instead.
	 *           author_bio '' uses the "Biographical Info" from the author's WordPress profile, if filled.
	 */
	function radiant_blogpost_config() {
		return array(
			'blog_url'     => '',
			'author_name'  => 'Dr. Ashraf Khan',
			'author_creds' => 'MD, MPH, MBA',
			'author_role'  => 'Founder & CEO, Radiant Healthcare Consultancy Group',
			'author_bio'   => 'Physician and healthcare epidemiologist with more than 25 years of experience in executive healthcare leadership, clinical quality, patient safety and international accreditation.',
			'author_photo' => '',
			'about_url'    => '/about-us/',
			'linkedin'     => 'https://www.linkedin.com/company/radiant-healthcare-consultancy-group/',
			'whatsapp'     => '+1 (609) 787-6450',
			'cta_url'      => '/contact-us/',
			'services_url' => '/#rhx-services',
			'related'      => 3,
		);
	}

%%COMMON%%

	/** The post to show: the one being viewed; in the Elementor editor (template preview), the latest post. */
	function radiant_blogpost_post() {
		$p = get_queried_object();
		if ( $p instanceof WP_Post && 'post' === $p->post_type ) {
			return $p;
		}
		$p = get_post();
		if ( $p instanceof WP_Post && 'post' === $p->post_type ) {
			return $p;
		}
		$latest = get_posts(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 1,
				'post_status'    => 'publish',
			)
		);
		return $latest ? $latest[0] : null;
	}

	/** The post body, run through WordPress's normal content filters (blocks, embeds, paragraphs). */
	function radiant_blogpost_content( $post ) {
		static $busy = false;
		if ( $busy ) {
			return ''; // never render inside itself
		}
		if ( post_password_required( $post ) ) {
			return get_the_password_form( $post );
		}
		$busy = true;
		$prev = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
		$GLOBALS['post'] = $post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		setup_postdata( $post );
		// A post designed with Elementor: let Elementor print it.
		if ( class_exists( '\Elementor\Plugin' ) && 'builder' === get_post_meta( $post->ID, '_elementor_edit_mode', true ) ) {
			$html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $post->ID, true );
		} else {
			$html = apply_filters( 'the_content', get_the_content( null, false, $post ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
			$html = str_replace( ']]>', ']]&gt;', $html );
		}
		$GLOBALS['post'] = $prev; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		if ( $prev instanceof WP_Post ) {
			setup_postdata( $prev );
		}
		$busy = false;
		return $html;
	}

	/** Author name, credentials, role, bio, initials, photo. */
	function radiant_blogpost_author( $post ) {
		$c    = radiant_blogpost_config();
		$name = '' !== $c['author_name'] ? $c['author_name'] : get_the_author_meta( 'display_name', $post->post_author );
		$bio  = '' !== $c['author_bio'] ? $c['author_bio'] : get_the_author_meta( 'description', $post->post_author );
		$ini  = '';
		foreach ( preg_split( '/\s+/', preg_replace( '/^(dr|mr|mrs|ms|prof)\.?\s+/i', '', trim( $name ) ) ) as $w ) {
			if ( '' !== $w && strlen( $ini ) < 2 ) {
				$ini .= strtoupper( substr( $w, 0, 1 ) );
			}
		}
		$photo = '' !== $c['author_photo'] ? '<img src="' . esc_url( radiant_blogpost_url( $c['author_photo'] ) ) . '" alt="' . esc_attr( $name ) . '">' : esc_html( $ini );
		return array(
			'name'  => $name,
			'creds' => $c['author_creds'],
			'role'  => $c['author_role'],
			'bio'   => $bio,
			'av'    => $photo,
		);
	}

	/** Related posts: same categories first, then the latest. */
	function radiant_blogpost_related( $post ) {
		$c    = radiant_blogpost_config();
		$n    = max( 0, (int) $c['related'] );
		$out  = array();
		$skip = array( $post->ID );
		if ( ! $n ) {
			return $out;
		}
		$cats = wp_get_post_categories( $post->ID );
		if ( $cats ) {
			$out = get_posts(
				array(
					'post_type'           => 'post',
					'posts_per_page'      => $n,
					'category__in'        => $cats,
					'post__not_in'        => $skip,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			);
		}
		if ( count( $out ) < $n ) {
			foreach ( $out as $p ) {
				$skip[] = $p->ID;
			}
			$out = array_merge(
				$out,
				get_posts(
					array(
						'post_type'           => 'post',
						'posts_per_page'      => $n - count( $out ),
						'post__not_in'        => $skip,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				)
			);
		}
		return $out;
	}

	function radiant_blogpost_render() {
		$post = radiant_blogpost_post();
		if ( ! $post ) {
			return '';
		}
		$c     = radiant_blogpost_config();
		$blog  = radiant_blogpost_blog_url();
		$url   = get_permalink( $post );
		$title = get_the_title( $post );
		$cats  = get_the_category( $post->ID );
		$cats  = array_values(
			array_filter(
				(array) $cats,
				function ( $t ) {
					return 'uncategorized' !== $t->slug;
				}
			)
		);
		$au    = radiant_blogpost_author( $post );
		$body  = radiant_blogpost_content( $post );

		$o  = '<div class="rhx rp" id="rhx">' . radiant_blogpost_svg();
		$o .= '<div class="rp-prog" aria-hidden="true"><i></i></div>';

		// Hero.
		$o .= '<section class="sp-hero rp-hero"><div class="wrap">';
		$o .= '<nav class="sp-crumb" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">Home</a><svg class="ico"><use href="#rb-right"/></svg><a href="' . esc_url( $blog ) . '">Blogs</a>';
		if ( $cats ) {
			$o .= '<svg class="ico"><use href="#rb-right"/></svg><a href="' . esc_url( get_category_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
		}
		$o .= '</nav><div class="rp-hd">';
		if ( $cats ) {
			$o .= '<div class="rp-cats" data-r="up">';
			foreach ( array_slice( $cats, 0, 3 ) as $cat ) {
				$o .= '<a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
			}
			$o .= '</div>';
		} else {
			$o .= '<span class="tag" data-r="up"><i></i>Dr Ashraf Khan - Blogs</span>';
		}
		$o .= '<h1 class="ht" data-r="up" style="--d:.08s">' . esc_html( $title ) . '</h1>';
		if ( has_excerpt( $post ) ) {
			$o .= '<p class="hp" data-r="up" style="--d:.14s">' . esc_html( wp_strip_all_tags( $post->post_excerpt ) ) . '</p>';
		}
		$o .= '<div class="rp-by" data-r="up" style="--d:.2s"><span class="rp-au"><span class="rp-av" aria-hidden="true">' . $au['av'] . '</span><span><b>' . esc_html( $au['name'] ) . ( '' !== $au['creds'] ? ', ' . esc_html( $au['creds'] ) : '' ) . '</b><small>' . esc_html( $au['role'] ) . '</small></span></span>';
		$meta = radiant_blogpost_meta( $post );
		if ( (int) get_the_modified_date( 'U', $post ) - (int) get_the_date( 'U', $post ) > DAY_IN_SECONDS ) {
			$meta = substr( $meta, 0, -7 ) . '<span><svg class="ico"><use href="#rb-refresh"/></svg>Updated ' . esc_html( get_the_modified_date( '', $post ) ) . '</span></span>';
		}
		$o .= '<span class="sep" aria-hidden="true"></span>' . $meta;
		$o .= '</div></div></div></section>';

		// Featured image.
		if ( has_post_thumbnail( $post ) ) {
			$cap = wp_get_attachment_caption( get_post_thumbnail_id( $post ) );
			$o  .= '<div class="wrap"><figure class="rp-fig" data-r="zoom">' . radiant_blogpost_img( $post, 'full', true, '(max-width: 1240px) 100vw, 1180px' )
				. ( $cap ? '<figcaption>' . esc_html( $cap ) . '</figcaption>' : '' ) . '</figure></div>';
		} else {
			$o = str_replace( 'class="sp-hero rp-hero"', 'class="sp-hero rp-hero" style="padding-bottom:clamp(56px,7vw,96px)"', $o );
		}

		// Body.
		$enc = rawurlencode( $url );
		$o  .= '<section class="rp-body"><div class="wrap rp-g">';
		$o  .= '<div class="rp-share" aria-label="Share this article"><span>Share</span>'
			. '<a href="https://www.linkedin.com/sharing/share-offsite/?url=' . $enc . '" target="_blank" rel="noopener noreferrer" data-pop aria-label="Share on LinkedIn">' . radiant_blogpost_brand( 'li' ) . '</a>'
			. '<a href="https://wa.me/?text=' . rawurlencode( $title . ' ' . $url ) . '" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp">' . radiant_blogpost_brand( 'wa' ) . '</a>'
			. '<a href="mailto:?subject=' . rawurlencode( $title ) . '&amp;body=' . $enc . '" aria-label="Share by email"><svg class="ico"><use href="#rb-mail"/></svg></a>'
			. '<button type="button" data-copy="' . esc_attr( $url ) . '" aria-label="Copy link"><svg class="ico"><use href="#rb-link"/></svg><em>Link copied</em></button></div>';

		$o .= '<article class="rp-art"><div class="rp-c">' . $body . '</div>';

		$tags = get_the_tags( $post->ID );
		if ( $tags ) {
			$o .= '<div class="rp-tags"><b>Topics</b>';
			foreach ( $tags as $t ) {
				$o .= '<a href="' . esc_url( get_tag_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
			}
			$o .= '</div>';
		}

		$o .= '<div class="rp-ab" data-r="up"><span class="rp-av" aria-hidden="true">' . $au['av'] . '</span><div><small class="k">About the author</small>'
			. '<h2 class="h3">' . esc_html( $au['name'] ) . ( '' !== $au['creds'] ? ', ' . esc_html( $au['creds'] ) : '' ) . '</h2>'
			. ( '' !== $au['role'] ? '<span class="rl">' . esc_html( $au['role'] ) . '</span>' : '' )
			. ( '' !== trim( (string) $au['bio'] ) ? '<p>' . esc_html( $au['bio'] ) . '</p>' : '' )
			. '<div class="lks">' . ( '' !== $c['about_url'] ? '<a class="lnk" href="' . esc_url( radiant_blogpost_url( $c['about_url'] ) ) . '">More About Dr. Khan <svg class="ico"><use href="#rb-arrow"/></svg></a>' : '' )
			. ( '' !== $c['linkedin'] ? '<a class="li" href="' . esc_url( $c['linkedin'] ) . '" target="_blank" rel="noopener noreferrer">' . radiant_blogpost_brand( 'li' ) . 'Follow Radiant on LinkedIn</a>' : '' )
			. '</div></div></div>';

		// Previous / next (older / newer).
		$prev = get_adjacent_post( false, '', true );
		$next = get_adjacent_post( false, '', false );
		if ( get_queried_object_id() !== $post->ID ) {
			$prev = null;
			$next = null;
		}
		if ( $prev || $next ) {
			$o .= '<nav class="rp-pn" aria-label="More articles">';
			if ( $prev ) {
				$o .= '<a class="pv" href="' . esc_url( get_permalink( $prev ) ) . '"><small><svg class="ico"><use href="#rb-arrow"/></svg>Previous article</small><b>' . esc_html( get_the_title( $prev ) ) . '</b></a>';
			}
			if ( $next ) {
				$o .= '<a class="nx" href="' . esc_url( get_permalink( $next ) ) . '"><small>Next article<svg class="ico"><use href="#rb-arrow"/></svg></small><b>' . esc_html( get_the_title( $next ) ) . '</b></a>';
			}
			$o .= '</nav>';
		}
		$o .= '</article>';

		// Sidebar: contents + consultation card.
		$wa  = preg_replace( '/[^0-9]/', '', (string) $c['whatsapp'] );
		$o  .= '<aside class="rp-side"><details class="rp-toc" open hidden><summary>On this page <svg class="ico"><use href="#rb-down"/></svg></summary><ol></ol></details>'
			. '<div class="rp-mc"><span class="eye lt">Talk to Our Team</span><b class="t">Need support with quality, safety or accreditation?</b>'
			. '<p>Tell us where your organization is today and we will arrange a time to talk.</p>'
			. '<a class="btn" href="' . esc_url( radiant_blogpost_url( $c['cta_url'] ) ) . '">Schedule a Consultation <svg class="ico"><use href="#rb-arrow"/></svg></a>'
			. ( $wa ? '<a class="wa" href="https://wa.me/' . esc_attr( $wa ) . '" target="_blank" rel="noopener noreferrer">' . radiant_blogpost_brand( 'wa' ) . 'WhatsApp ' . esc_html( $c['whatsapp'] ) . '</a>' : '' )
			. '</div></aside>';
		$o .= '</div></section>';

		// Related.
		$rel = radiant_blogpost_related( $post );
		if ( $rel ) {
			$o .= '<section class="sec rp-rel"><div class="wrap"><div class="rb-hd" data-r="up"><div><span class="eye">Keep Reading</span><h2 class="h2">Related <em>Articles</em></h2></div>'
				. '<a class="btn ol" href="' . esc_url( $blog ) . '">View All Blogs <svg class="ico"><use href="#rb-arrow"/></svg></a></div><div class="rb-grid">';
			foreach ( $rel as $i => $p ) {
				$o .= radiant_blogpost_card( $p, $i );
			}
			$o .= '</div></div></section>';
		}

		$o .= radiant_blogpost_cta();
		$o .= '</div>';
		return radiant_blogpost_wrap( $o );
	}

	/** Load the CSS in <head> on single posts (and on pages whose content contains the shortcode). */
	add_action(
		'wp_enqueue_scripts',
		function () {
			if ( is_singular( 'post' ) ) {
				radiant_blogpost_enqueue();
				return;
			}
			if ( ! is_singular() ) {
				return;
			}
			$id  = get_queried_object_id();
			$hay = (string) get_post_field( 'post_content', $id );
			$el  = get_post_meta( $id, '_elementor_data', true );
			if ( is_string( $el ) ) {
				$hay .= $el;
			}
			if ( preg_match( '/\[' . RADIANT_BLOGPOST_TAG . '[\s\]\/]/', $hay ) ) {
				radiant_blogpost_enqueue();
			}
		},
		20
	);

	add_action(
		'init',
		function () {
			add_shortcode( RADIANT_BLOGPOST_TAG, 'radiant_blogpost_render' );
		}
	);

endif;
