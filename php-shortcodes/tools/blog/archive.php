<?php
/**
 * Radiant Healthcare: Blog archive (Dr Ashraf Khan - Blogs)
 * Shortcode: [radiant_blog_archive]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 *
 * Put [radiant_blog_archive] in an Elementor "Shortcode" widget inside an Elementor Pro Theme Builder
 * ARCHIVE template (conditions: All Archives). It lists whatever WordPress is showing at that address:
 * the Posts page, a category, a tag, an author, a date archive or search results, with pagination.
 * Placed on a normal page instead, it lists the latest posts.
 * Options: [radiant_blog_archive featured="no"] turns off the large "Latest" card on page 1.
 *
 * Header and footer come from [radiant_header] / [radiant_footer].
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as cached
 * files. If that folder is not writable, they are printed inline instead (still works).
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'radiant_blogarc_render' ) ) :

	define( 'RADIANT_BLOGARC_TAG', 'radiant_blog_archive' );

	/**
	 * EDIT HERE.
	 * blog_url: address of the blog listing used in the breadcrumb. Leave '' to use the "Posts page"
	 *           chosen in Settings > Reading (recommended: a page called Blogs at /blogs/).
	 */
	function radiant_blogarc_config() {
		return array(
			'blog_url'     => '',
			'eyebrow'      => 'Dr Ashraf Khan - Blogs',
			'title'        => 'Perspectives on Healthcare Quality, Safety &amp; <em>Transformation</em>',
			'intro'        => 'Articles by Dr. Ashraf Khan, MD, MPH, MBA, on accreditation, clinical quality, patient safety and international healthcare development.',
			'cta_url'      => '/contact-us/',
			'services_url' => '/#rhx-services',
			'topics_max'   => 8,
		);
	}

%%COMMON%%

	/** Heading text for the current listing. Returns [crumb, eyebrow, title html, intro text]. */
	function radiant_blogarc_heading() {
		$c = radiant_blogarc_config();
		if ( is_category() || is_tag() || is_tax() ) {
			$t    = single_term_title( '', false );
			$desc = trim( wp_strip_all_tags( term_description() ) );
			return array( $t, is_tag() ? 'Topic' : 'Category', esc_html( $t ), '' !== $desc ? $desc : 'Articles by Dr. Ashraf Khan on ' . $t . '.' );
		}
		if ( is_author() ) {
			$a = get_queried_object();
			$n = $a && isset( $a->display_name ) ? $a->display_name : '';
			return array( $n, 'Author', 'Articles by <em>' . esc_html( $n ) . '</em>', $c['intro'] );
		}
		if ( is_search() ) {
			$q = get_search_query();
			return array( 'Search', 'Search results', 'Results for <em>“' . esc_html( $q ) . '”</em>', 'Articles that match your search.' );
		}
		if ( is_date() ) {
			$t = wp_strip_all_tags( get_the_archive_title() );
			$t = preg_replace( '/^[^:]+:\s*/', '', $t );
			return array( $t, 'Archive', esc_html( $t ), $c['intro'] );
		}
		return array( '', $c['eyebrow'], $c['title'], $c['intro'] );
	}

	/** Category list for the "Browse by topic" card. */
	function radiant_blogarc_topics() {
		$c    = radiant_blogarc_config();
		$cats = get_categories(
			array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'hide_empty' => true,
				'number'     => (int) $c['topics_max'],
				'exclude'    => array( (int) get_option( 'default_category' ) ),
			)
		);
		if ( empty( $cats ) ) {
			return '';
		}
		$cur   = is_category() ? (int) get_queried_object_id() : 0;
		$total = (int) wp_count_posts( 'post' )->publish;
		$o     = '<aside class="rb-tp" data-r="right" style="--d:.2s" aria-label="Browse by topic"><b class="t">Browse by topic</b><ul>';
		$o    .= '<li><a href="' . esc_url( radiant_blogarc_blog_url() ) . '"' . ( ! $cur && ! is_tag() && ! is_search() && ! is_author() && ! is_date() ? ' class="cur" aria-current="page"' : '' ) . '>All articles <em>' . $total . '</em></a></li>';
		foreach ( $cats as $cat ) {
			$on = $cur === (int) $cat->term_id;
			$o .= '<li><a href="' . esc_url( get_category_link( $cat ) ) . '"' . ( $on ? ' class="cur" aria-current="page"' : '' ) . '>' . esc_html( $cat->name ) . ' <em>' . (int) $cat->count . '</em></a></li>';
		}
		return $o . '</ul></aside>';
	}

	function radiant_blogarc_render( $atts = array() ) {
		$atts = shortcode_atts( array( 'featured' => 'yes' ), $atts, RADIANT_BLOGARC_TAG );
		global $wp_query;

		// Use the listing WordPress is showing. On a normal page (or the Elementor editor), list the latest posts.
		$listing = is_home() || is_archive() || is_search();
		if ( $listing ) {
			$q = $wp_query;
		} else {
			$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
			$q     = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'paged'               => $paged,
					'posts_per_page'      => (int) get_option( 'posts_per_page' ),
					'ignore_sticky_posts' => false,
				)
			);
		}
		$paged = max( 1, (int) ( $q->get( 'paged' ) ? $q->get( 'paged' ) : get_query_var( 'paged' ) ) );
		$posts = array();
		foreach ( (array) $q->posts as $p ) {
			if ( $p instanceof WP_Post && 'post' === $p->post_type ) {
				$posts[] = $p;
			}
		}

		list( $crumb, $eye, $title, $intro ) = radiant_blogarc_heading();
		$blog  = radiant_blogarc_blog_url();
		$c     = radiant_blogarc_config();

		$o  = '<div class="rhx rb" id="rhx">' . radiant_blogarc_svg();

		// Hero.
		$o .= '<section class="sp-hero rb-hero"><div class="wrap">';
		$o .= '<nav class="sp-crumb" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">Home</a><svg class="ico"><use href="#rb-right"/></svg>';
		if ( '' !== $crumb ) {
			$o .= '<a href="' . esc_url( $blog ) . '">Blogs</a><svg class="ico"><use href="#rb-right"/></svg><span aria-current="page">' . esc_html( $crumb ) . '</span>';
		} else {
			$o .= '<span aria-current="page">Blogs</span>';
		}
		$o .= '</nav><div class="sp-hero-g"><div>';
		$o .= '<span class="tag" data-r="up"><i></i>' . esc_html( $eye ) . '</span>';
		$o .= '<h1 class="ht" data-r="up" style="--d:.08s">' . wp_kses( $title, array( 'em' => array() ) ) . '</h1>';
		$o .= '<p class="hp" data-r="up" style="--d:.16s">' . esc_html( $intro ) . '</p>';
		$o .= '<form class="rb-s" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '" data-r="up" style="--d:.24s">'
			. '<label class="screen-reader-text" for="rb-s-in" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Search articles</label>'
			. '<input id="rb-s-in" type="search" name="s" placeholder="Search articles" value="' . esc_attr( get_search_query() ) . '">'
			. '<input type="hidden" name="post_type" value="post">'
			. '<button type="submit" aria-label="Search"><svg class="ico"><use href="#rb-search"/></svg></button></form>';
		$o .= '</div>' . radiant_blogarc_topics() . '</div></div></section>';

		// Listing.
		$o .= '<section class="sec rb-list"><div class="wrap">';
		if ( $posts ) {
			$found = (int) $q->found_posts;
			$per   = max( 1, (int) $q->get( 'posts_per_page' ) );
			$from  = ( $paged - 1 ) * $per + 1;
			$to    = $from + count( $posts ) - 1;
			$o    .= '<div class="rb-hd" data-r="up"><div><span class="eye">' . ( 1 === $paged ? 'Latest Articles' : 'More Articles' ) . '</span>'
				. '<h2 class="h2">' . ( is_search() ? 'Matching <em>Articles</em>' : ( '' !== $crumb ? 'Latest <em>Articles</em>' : 'All <em>Articles</em>' ) ) . '</h2></div>'
				. ( $found > 1 ? '<span class="cnt">Showing ' . $from . '–' . $to . ' of ' . $found . '</span>' : '' ) . '</div>';

			if ( 1 === $paged && 'no' !== $atts['featured'] && ! is_search() ) {
				$f   = array_shift( $posts );
				$cat = radiant_blogarc_cat( $f );
				$o  .= '<a class="rb-ft" href="' . esc_url( get_permalink( $f ) ) . '" data-r="up">'
					. preg_replace( '/^(<span class="rb-im[^>]*>)/', '$1<span class="badge">Latest</span>', radiant_blogarc_img( $f, 'large', true, '(max-width: 960px) 100vw, 680px' ) )
					. '<span class="tx">' . ( $cat ? '<span class="lc">' . esc_html( $cat->name ) . '</span>' : '<span class="lc">Latest Article</span>' )
					. '<h3 class="h3">' . esc_html( get_the_title( $f ) ) . '</h3>'
					. '<p>' . esc_html( radiant_blogarc_excerpt( $f, 40 ) ) . '</p>'
					. radiant_blogarc_meta( $f )
					. '<span class="lnk">Read Article <svg class="ico"><use href="#rb-arrow"/></svg></span></span></a>';
			}
			if ( $posts ) {
				$o .= '<div class="rb-grid">';
				foreach ( $posts as $i => $p ) {
					$o .= radiant_blogarc_card( $p, $i );
				}
				$o .= '</div>';
			}

			// Pagination.
			$args = array(
				'total'     => (int) $q->max_num_pages,
				'current'   => $paged,
				'mid_size'  => 1,
				'prev_text' => '<svg class="ico" style="transform:rotate(180deg)"><use href="#rb-arrow"/></svg><em style="font-style:normal">Newer</em>',
				'next_text' => '<em style="font-style:normal">Older</em><svg class="ico"><use href="#rb-arrow"/></svg>',
			);
			$links = (int) $q->max_num_pages > 1 ? paginate_links( $args ) : '';
			if ( $links ) {
				$o .= '<nav class="rb-pg" aria-label="Blog pages">' . $links . '</nav>';
			}
		} else {
			$o .= '<div class="rb-empty" data-r="up"><span class="pi"><svg class="ico"><use href="#rb-search"/></svg></span>'
				. '<h2 class="h3">' . ( is_search() ? 'No articles match your search' : 'No articles here yet' ) . '</h2>'
				. '<p>' . ( is_search() ? 'Try a different word, or browse all articles.' : 'New articles will appear here as soon as they are published.' ) . '</p>'
				. '<a class="btn" href="' . esc_url( $blog ) . '">Browse All Articles <svg class="ico"><use href="#rb-arrow"/></svg></a></div>';
		}
		$o .= '</div></section>';

		if ( ! $listing ) {
			wp_reset_postdata();
		}

		$o .= radiant_blogarc_cta();
		$o .= '</div>';
		return radiant_blogarc_wrap( $o );
	}

	/** Load the CSS in <head> on blog listings (and on pages whose content contains the shortcode). */
	add_action(
		'wp_enqueue_scripts',
		function () {
			if ( is_home() || is_archive() || is_search() ) {
				radiant_blogarc_enqueue();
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
			if ( preg_match( '/\[' . RADIANT_BLOGARC_TAG . '[\s\]\/]/', $hay ) ) {
				radiant_blogarc_enqueue();
			}
		},
		20
	);

	add_action(
		'init',
		function () {
			add_shortcode( RADIANT_BLOGARC_TAG, 'radiant_blogarc_render' );
		}
	);

endif;
