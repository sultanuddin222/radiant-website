import re,sys
s=open('radiant-home.orig.php').read()
a=s.index('            <div class="bl-top">')
b=s.index('            <h3 class="bl-t bl-t2"',a)
c=s.index('            </div>\n        </div>\n    </section>',b)+len('            </div>\n')
s=s[:a]+'            {{RHX_BLOGS}}\n'+s[c:]
FUN=r'''
	/*
	 * Homepage blog section: latest WordPress posts (dynamic).
	 * EDIT HERE: how many posts to show (1 featured + 3 in "Latest articles" + 4 in "More from the blog").
	 * The featured post is the newest one, or a post marked "Stick to the top of the blog".
	 */
	if ( ! function_exists( 'radiant_homeblog_count' ) ) {
	function radiant_homeblog_count() {
		return 8;
	}
	}

	if ( ! function_exists( 'radiant_homeblog_mins' ) ) {
	function radiant_homeblog_mins( $p ) {
		return max( 1, (int) ceil( str_word_count( wp_strip_all_tags( strip_shortcodes( (string) $p->post_content ) ) ) / 220 ) );
	}
	}

	if ( ! function_exists( 'radiant_homeblog_cat' ) ) {
	function radiant_homeblog_cat( $p ) {
		foreach ( (array) get_the_category( $p->ID ) as $c ) {
			if ( 'uncategorized' !== $c->slug ) {
				return '<span class="lc">' . esc_html( $c->name ) . '</span>';
			}
		}
		return '<span class="lc">Article</span>';
	}
	}

	if ( ! function_exists( 'radiant_homeblog_mt' ) ) {
	function radiant_homeblog_mt( $p ) {
		return '<span class="mt"><time datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( get_the_date( '', $p ) ) . '</time> · ' . radiant_homeblog_mins( $p ) . ' min read</span>';
	}
	}

	/** The post's own photo: its featured image, else the first image inside the post content. Returns array( 'id' => attachment ID or 0, 'url' => image URL ), or null when the post has no photo at all. */
	if ( ! function_exists( 'radiant_homeblog_pic' ) ) {
	function radiant_homeblog_pic( $post ) {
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
	}

	if ( ! function_exists( 'radiant_homeblog_img' ) ) {
	function radiant_homeblog_img( $p, $size, $sizes, $badge = '' ) {
		$pic = radiant_homeblog_pic( $p );
		$id  = $pic ? $pic['id'] : 0;
		$o   = '<span class="im">' . $badge;
		if ( $pic && ! $id ) { // photo from the post content that is not in the Media Library
			$o .= '<img src="' . esc_url( $pic['url'] ) . '" alt="' . esc_attr( html_entity_decode( wp_strip_all_tags( get_the_title( $p ) ), ENT_QUOTES ) ) . '" loading="lazy" decoding="async">';
		}
		if ( $id ) {
			$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			$o  .= wp_get_attachment_image(
				$id,
				$size,
				false,
				array(
					'alt'      => '' !== $alt ? $alt : wp_strip_all_tags( get_the_title( $p ) ),
					'loading'  => 'lazy',
					'decoding' => 'async',
					'sizes'    => $sizes,
				)
			);
		}
		return $o . '</span>';
	}
	}

	if ( ! function_exists( 'radiant_homeblog_excerpt' ) ) {
	function radiant_homeblog_excerpt( $p, $n ) {
		$t = has_excerpt( $p ) ? $p->post_excerpt : strip_shortcodes( (string) $p->post_content );
		return wp_trim_words( trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $t ) ) ), $n, '…' );
	}
	}

	/** The blog section's cards, built from the latest published posts. */
	if ( ! function_exists( 'radiant_homeblog_html' ) ) {
	function radiant_homeblog_html() {
		$posts = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => radiant_homeblog_count(),
				'ignore_sticky_posts' => false,
				'suppress_filters'    => false,
			)
		);
		// get_posts() ignores sticky posts, so put a sticky post first by hand.
		$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );
		if ( $sticky ) {
			$st = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'post__in' => $sticky, 'posts_per_page' => 1 ) );
			if ( $st ) {
				$posts = array_values( array_filter( $posts, function ( $x ) use ( $st ) { return $x->ID !== $st[0]->ID; } ) );
				array_unshift( $posts, $st[0] );
				$posts = array_slice( $posts, 0, radiant_homeblog_count() );
			}
		}
		if ( ! $posts ) {
			return '<p class="lead" data-r="up">New articles will appear here soon.</p>';
		}
		$f    = array_shift( $posts );
		$list = array_splice( $posts, 0, 3 );
		$grid = $posts;
		$o    = '<div class="bl-top"' . ( $list ? '' : ' style="grid-template-columns:1fr;max-width:760px"' ) . '>';
		$o   .= '<a class="feat" href="' . esc_url( get_permalink( $f ) ) . '" data-r="up">'
			. radiant_homeblog_img( $f, 'large', '(max-width: 960px) 100vw, 640px', '<span class="badge">Featured</span>' )
			. '<span class="tx">' . radiant_homeblog_cat( $f ) . radiant_homeblog_mt( $f )
			. '<h3 class="h3">' . esc_html( wp_strip_all_tags( get_the_title( $f ) ) ) . '</h3>'
			. '<p>' . esc_html( radiant_homeblog_excerpt( $f, 40 ) ) . '</p>'
			. '<span class="lnk">Read Article <svg class="ico"><use href="#rx-arrow"/></svg></span></span></a>';
		if ( $list ) {
			$o .= '<div class="bl-list" data-r="up" style="--d:.1s"><h3 class="bl-t">Latest articles</h3>';
			foreach ( $list as $p ) {
				$o .= '<a class="br" href="' . esc_url( get_permalink( $p ) ) . '">' . radiant_homeblog_img( $p, 'medium_large', '184px' )
					. '<span class="tx">' . radiant_homeblog_cat( $p ) . '<h3 class="h3">' . esc_html( wp_strip_all_tags( get_the_title( $p ) ) ) . '</h3>' . radiant_homeblog_mt( $p ) . '</span></a>';
			}
			$o .= '</div>';
		}
		$o .= '</div>';
		if ( $grid ) {
			$o .= '<h3 class="bl-t bl-t2" data-r="up">More from the blog</h3><div class="bl-grid">';
			foreach ( $grid as $i => $p ) {
				$o .= '<a class="bc" href="' . esc_url( get_permalink( $p ) ) . '" data-r="up" style="--d:' . number_format( $i * 0.08, 2 ) . 's">'
					. radiant_homeblog_img( $p, 'medium_large', '(max-width: 600px) 120px, (max-width: 960px) 50vw, 300px' )
					. '<span class="tx">' . radiant_homeblog_cat( $p ) . radiant_homeblog_mt( $p )
					. '<h3 class="h3">' . esc_html( wp_strip_all_tags( get_the_title( $p ) ) ) . '</h3>'
					. '<span class="lnk">Read Article <svg class="ico"><use href="#rx-arrow"/></svg></span></span></a>';
			}
			$o .= '</div>';
		}
		return $o;
	}
	}

'''
k=s.index('\tfunction rhx_home_render() {')
s=s[:k]+FUN.lstrip('\n')+s[k:]
old="\t\t$out .= strtr( rhx_home_markup(), $tokens );"
assert old in s
s=s.replace(old,"\t\t$tokens['{{RHX_BLOGS}}'] = radiant_homeblog_html();\n"+old)
open(sys.argv[1],'w').write(s)
