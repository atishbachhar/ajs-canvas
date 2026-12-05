<?php
/**
 * Blog design helpers: blog stylesheet, reading time, category badge,
 * share buttons, author box, related posts and the reading progress bar.
 *
 * Toggles live in Customize → AJS Canvas Options → Blog & Pages.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is this a blog view (post list, post archive, search or single post)?
 *
 * @return bool
 */
function ajs_canvas_is_blog_view() {
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		return false;
	}
	if ( is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() ) {
		return true;
	}
	return is_search() && 'product' !== get_query_var( 'post_type' );
}

/**
 * Estimated reading time in minutes.
 *
 * @param int|WP_Post|null $post Post.
 * @return int
 */
function ajs_canvas_reading_time( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 1;
	}
	$words = str_word_count( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/**
 * "5 min read" label.
 *
 * @param int|WP_Post|null $post Post.
 * @return string
 */
function ajs_canvas_reading_time_label( $post = null ) {
	$minutes = ajs_canvas_reading_time( $post );
	/* translators: %d: minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'ajs-canvas' ), $minutes );
}

/**
 * First category of the current post as a badge link.
 *
 * @param string $class Extra class.
 */
function ajs_canvas_post_badge( $class = '' ) {
	$cats = get_the_category();
	if ( empty( $cats ) ) {
		return;
	}
	printf(
		'<a class="ajs-badge %1$s" href="%2$s">%3$s</a>',
		esc_attr( $class ),
		esc_url( get_category_link( $cats[0] ) ),
		esc_html( $cats[0]->name )
	);
}

/**
 * Image placeholder for posts without a featured image.
 */
function ajs_canvas_post_placeholder() {
	$title  = trim( wp_strip_all_tags( get_the_title() ) );
	$letter = '' !== $title ? mb_strtoupper( mb_substr( $title, 0, 1 ) ) : '•';
	printf( '<span class="ajs-post-placeholder" aria-hidden="true"><span>%s</span></span>', esc_html( $letter ) );
}

/**
 * Small inline SVG icons used by the blog templates.
 *
 * @param string $name Icon name.
 * @return string
 */
function ajs_canvas_blog_icon( $name ) {
	$icons = array(
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'calendar' => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'link'     => '<path d="M10 14a4 4 0 0 0 5.66 0l3-3a4 4 0 0 0-5.66-5.66l-1 1"/><path d="M14 10a4 4 0 0 0-5.66 0l-3 3a4 4 0 0 0 5.66 5.66l1-1"/>',
	);
	$brands = array(
		'facebook' => '<path d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.5V4.4a20 20 0 0 0-2.2-.1c-2.2 0-3.7 1.3-3.7 3.8v2.4H8v3h2.6V21z"/>',
		'x'        => '<path d="M17.8 3h3.1l-6.8 7.8L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.3-8.3L2 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z"/>',
		'linkedin' => '<path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5M3 9.75h4V21H3zM9.5 9.75h3.8v1.6h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5c0-1.2 0-2.8-1.7-2.8s-2 1.3-2 2.7V21h-4z"/>',
		'whatsapp' => '<path d="M12 2.5a9.4 9.4 0 0 0-8.1 14.2L2.6 21.5l4.9-1.3A9.4 9.4 0 1 0 12 2.5m0 17.2c-1.5 0-2.9-.4-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A7.8 7.8 0 1 1 12 19.7m4.3-5.8c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1l-.7.9c-.1.2-.3.2-.5.1a6.4 6.4 0 0 1-3.2-2.8c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.7-1.7c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.7.3 2.8 2.8 0 0 0-.9 2.1 4.9 4.9 0 0 0 1 2.6 11.2 11.2 0 0 0 4.3 3.8c1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1s.2-1 .1-1.1z"/>',
	);
	if ( isset( $brands[ $name ] ) ) {
		return '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true" focusable="false">' . $brands[ $name ] . '</svg>';
	}
	if ( isset( $icons[ $name ] ) ) {
		return '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
	}
	return '';
}

/**
 * Share buttons for the current post.
 */
function ajs_canvas_share_links() {
	if ( ! ajs_canvas_option( 'blog_share', true ) ) {
		return;
	}
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( wp_strip_all_tags( get_the_title() ) );
	$links = array(
		'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
		'x'        => array( 'X', 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title ),
		'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
		'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . $title . '%20' . $url ),
	);
	?>
	<div class="ajs-share">
		<span class="ajs-share__label"><?php esc_html_e( 'Share', 'ajs-canvas' ); ?></span>
		<?php foreach ( $links as $key => $link ) : ?>
			<a class="ajs-share__btn ajs-share__btn--<?php echo esc_attr( $key ); ?>" href="<?php echo esc_url( $link[1] ); ?>" target="_blank" rel="noopener noreferrer nofollow">
				<?php echo ajs_canvas_blog_icon( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				<?php /* translators: %s: network name. */ ?>
				<span class="screen-reader-text"><?php echo esc_html( sprintf( __( 'Share on %s', 'ajs-canvas' ), $link[0] ) ); ?></span>
			</a>
		<?php endforeach; ?>
		<button type="button" class="ajs-share__btn ajs-share__copy" data-url="<?php echo esc_url( get_permalink() ); ?>" data-done="<?php esc_attr_e( 'Link copied', 'ajs-canvas' ); ?>">
			<?php echo ajs_canvas_blog_icon( 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Copy link', 'ajs-canvas' ); ?></span>
		</button>
	</div>
	<?php
}

/**
 * Author box below the post.
 */
function ajs_canvas_author_box() {
	if ( ! ajs_canvas_option( 'blog_author_box', true ) ) {
		return;
	}
	$author_id = (int) get_the_author_meta( 'ID' );
	$bio       = get_the_author_meta( 'description' );
	?>
	<aside class="ajs-author-box">
		<?php echo get_avatar( $author_id, 80, '', '', array( 'class' => 'ajs-author-box__avatar' ) ); ?>
		<div class="ajs-author-box__body">
			<span class="ajs-author-box__eyebrow"><?php esc_html_e( 'Written by', 'ajs-canvas' ); ?></span>
			<a class="ajs-author-box__name" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php echo esc_html( get_the_author() ); ?></a>
			<?php if ( $bio ) : ?>
				<p class="ajs-author-box__bio"><?php echo esc_html( $bio ); ?></p>
			<?php endif; ?>
		</div>
	</aside>
	<?php
}

/**
 * Related posts (same categories, falls back to latest posts).
 */
function ajs_canvas_related_posts() {
	if ( ! ajs_canvas_option( 'blog_related', true ) ) {
		return;
	}
	$post_id = get_the_ID();
	$args    = array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$cats = wp_get_post_categories( $post_id );
	$query = new WP_Query( $args + ( $cats ? array( 'category__in' => $cats ) : array() ) );
	if ( ! $query->have_posts() && $cats ) {
		$query = new WP_Query( $args );
	}
	if ( ! $query->have_posts() ) {
		return;
	}
	?>
	<section class="ajs-related" aria-labelledby="ajs-related-title">
		<div class="ajs-canvas-container">
			<h2 id="ajs-related-title" class="ajs-related__title"><?php esc_html_e( 'You may also like', 'ajs-canvas' ); ?></h2>
			<div class="post-list post-list--related">
				<?php
				while ( $query->have_posts() ) {
					$query->the_post();
					get_template_part( 'template-parts/content', 'card' );
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Blog stylesheet plus the progress bar / copy-link script on single posts.
 */
function ajs_canvas_blog_assets() {
	if ( ! ajs_canvas_is_blog_view() ) {
		return;
	}
	wp_enqueue_style( 'ajs-canvas-blog', AJS_CANVAS_URI . 'assets/css/blog.css', array( 'ajs-canvas' ), AJS_CANVAS_VERSION . '.' . filemtime( AJS_CANVAS_DIR . 'assets/css/blog.css' ) );

	if ( is_singular( 'post' ) ) {
		$js = '(function(){function init(){'
			. 'var bar=document.querySelector(".ajs-progress span"),art=document.querySelector(".ajs-single .entry-content");'
			. 'if(bar&&art){var t=false;function u(){t=false;var r=art.getBoundingClientRect(),h=window.innerHeight,total=r.height-h*0.5,done=Math.min(Math.max(-r.top+h*0.5,0),Math.max(total,1));bar.style.transform="scaleX("+(done/Math.max(total,1))+")";}'
			. 'window.addEventListener("scroll",function(){if(!t){t=true;requestAnimationFrame(u);}},{passive:true});window.addEventListener("resize",u);u();}'
			. 'document.querySelectorAll(".ajs-share__copy").forEach(function(b){b.addEventListener("click",function(){var url=b.getAttribute("data-url");function ok(){b.classList.add("is-done");b.setAttribute("title",b.getAttribute("data-done"));setTimeout(function(){b.classList.remove("is-done");},2000);}'
			. 'if(navigator.clipboard){navigator.clipboard.writeText(url).then(ok);}else{var i=document.createElement("input");i.value=url;document.body.appendChild(i);i.select();try{document.execCommand("copy");ok();}catch(e){}i.remove();}});});'
			. '}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",init);}else{init();}})();';
		wp_add_inline_script( 'ajs-canvas', $js );
	}
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_blog_assets', 25 );

/**
 * Body class for blog views (scopes the blog styles).
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function ajs_canvas_blog_body_class( $classes ) {
	if ( ajs_canvas_is_blog_view() ) {
		$classes[] = 'ajs-blog';
	}
	return $classes;
}
add_filter( 'body_class', 'ajs_canvas_blog_body_class' );

/**
 * Shorter excerpt ending.
 *
 * @return string
 */
function ajs_canvas_blog_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'ajs_canvas_blog_excerpt_more', 20 );

/**
 * Customizer toggles in Blog & Pages.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function ajs_canvas_blog_customize( $wp_customize ) {
	if ( ! $wp_customize->get_section( 'ajs_canvas_blog' ) || ! function_exists( 'ajs_canvas_checkbox_control' ) ) {
		return;
	}
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_blog', 'blog_share', __( 'Show share buttons on posts', 'ajs-canvas' ) );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_blog', 'blog_author_box', __( 'Show author box on posts', 'ajs-canvas' ) );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_blog', 'blog_related', __( 'Show related posts', 'ajs-canvas' ) );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_blog', 'blog_progress', __( 'Show reading progress bar', 'ajs-canvas' ) );
}
add_action( 'customize_register', 'ajs_canvas_blog_customize', 20 );
