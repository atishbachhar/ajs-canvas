<?php
/**
 * Front-end SEO: title, description, robots, Open Graph, Twitter cards,
 * canonical overrides and schema.org JSON-LD.
 *
 * Automatically stands down when a dedicated SEO plugin is active.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is a dedicated SEO plugin handling the front-end?
 *
 * @return bool
 */
function ajs_canvas_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/**
 * Whether the theme should output its own SEO tags.
 *
 * @return bool
 */
function ajs_canvas_seo_disabled() {
	/**
	 * Filter whether the theme prints its own SEO meta tags.
	 *
	 * @param bool $disabled Disabled flag.
	 */
	return (bool) apply_filters( 'ajs_canvas_seo_disabled', ajs_canvas_seo_plugin_active() );
}

/**
 * SEO options.
 *
 * @return array
 */
function ajs_canvas_seo_options() {
	$defaults = array(
		'title_sep'          => '–',
		'title_pattern'      => '%title% %sep% %site%',
		'home_title'         => '',
		'enable_description' => 1,
		'enable_og'          => 1,
		'enable_schema'      => 1,
		'twitter_site'       => '',
		'org_name'           => '',
		'org_logo'           => '',
		'default_image'      => '',
		'social_profiles'    => '',
		'noindex_search'     => 1,
		'noindex_author'     => 0,
		'noindex_date'       => 0,
	);
	$saved = get_option( 'ajs_canvas_seo_options', array() );
	$saved = is_array( $saved ) ? $saved : array();
	return wp_parse_args( $saved, $defaults );
}

/**
 * Contextual meta description.
 *
 * @return string
 */
function ajs_canvas_seo_description() {
	$options = ajs_canvas_seo_options();
	if ( empty( $options['enable_description'] ) ) {
		return '';
	}

	$description = '';

	if ( is_singular() ) {
		$description = Ajs_Canvas_SEO_Analyzer::meta_description( get_queried_object_id() );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$description = term_description();
		if ( '' === trim( wp_strip_all_tags( (string) $description ) ) ) {
			$description = sprintf(
				/* translators: 1: term name, 2: site name. */
				__( '%1$s on %2$s.', 'ajs-canvas' ),
				single_term_title( '', false ),
				get_bloginfo( 'name' )
			);
		}
	} elseif ( is_author() ) {
		$description = get_the_author_meta( 'description' );
		if ( '' === trim( (string) $description ) ) {
			$description = sprintf(
				/* translators: 1: author name, 2: site name. */
				__( 'Posts by %1$s on %2$s.', 'ajs-canvas' ),
				get_the_author(),
				get_bloginfo( 'name' )
			);
		}
	} elseif ( is_post_type_archive() ) {
		$object      = get_queried_object();
		$name        = ( $object && isset( $object->labels ) ) ? $object->labels->name : post_type_archive_title( '', false );
		$description = sprintf(
			/* translators: 1: post type plural name, 2: site name. */
			__( 'Browse all %1$s on %2$s.', 'ajs-canvas' ),
			$name,
			get_bloginfo( 'name' )
		);
	} elseif ( is_archive() ) {
		$description = get_the_archive_description();
		if ( '' === trim( wp_strip_all_tags( (string) $description ) ) ) {
			$description = sprintf(
				/* translators: 1: archive title, 2: site name. */
				__( '%1$s on %2$s.', 'ajs-canvas' ),
				wp_strip_all_tags( get_the_archive_title() ),
				get_bloginfo( 'name' )
			);
		}
	} elseif ( is_home() ) {
		$description = get_bloginfo( 'description' );
	} elseif ( is_search() ) {
		$description = sprintf(
			/* translators: %s: search query. */
			__( 'Search results for “%s”.', 'ajs-canvas' ),
			get_search_query()
		);
	} elseif ( is_404() ) {
		$description = __( 'The page you are looking for could not be found.', 'ajs-canvas' );
	} else {
		$description = get_bloginfo( 'description' );
	}

	$description = Ajs_Canvas_SEO_Analyzer::trim_words( wp_strip_all_tags( (string) $description ), 30 );

	if ( '' === $description ) {
		$description = get_bloginfo( 'description' );
	}
	if ( '' === $description ) {
		$description = get_bloginfo( 'name' );
	}

	return $description;
}

/**
 * Best share image for the current view.
 *
 * @return string
 */
function ajs_canvas_seo_image() {
	$data = ajs_canvas_seo_image_data();
	return $data['url'];
}

/**
 * Share image with size and alt text, falling back through featured image,
 * term thumbnail, default share image, custom logo and site icon.
 *
 * @return array { url, width, height, alt, type }
 */
function ajs_canvas_seo_image_data() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}

	$empty   = array( 'url' => '', 'width' => 0, 'height' => 0, 'alt' => '', 'type' => '' );
	$from_id = function ( $attachment_id ) use ( $empty ) {
		$attachment_id = (int) $attachment_id;
		if ( ! $attachment_id ) {
			return $empty;
		}
		$src = wp_get_attachment_image_src( $attachment_id, 'full' );
		if ( ! $src || empty( $src[0] ) ) {
			return $empty;
		}
		return array(
			'url'    => $src[0],
			'width'  => (int) $src[1],
			'height' => (int) $src[2],
			'alt'    => trim( wp_strip_all_tags( (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) ),
			'type'   => (string) get_post_mime_type( $attachment_id ),
		);
	};
	$from_url = function ( $url ) use ( $empty, $from_id ) {
		if ( '' === (string) $url ) {
			return $empty;
		}
		$data = $from_id( attachment_url_to_postid( $url ) );
		if ( '' === $data['url'] ) {
			$data        = $empty;
			$data['url'] = $url;
		}
		return $data;
	};

	$image = $empty;

	if ( is_singular() ) {
		$image = $from_id( get_post_thumbnail_id( get_queried_object_id() ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		// WooCommerce product categories (and others) store a thumbnail_id.
		$image = $from_id( get_term_meta( get_queried_object_id(), 'thumbnail_id', true ) );
	} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
		$image = $from_id( get_post_thumbnail_id( (int) get_option( 'page_for_posts' ) ) );
	} elseif ( function_exists( 'is_shop' ) && is_shop() && function_exists( 'wc_get_page_id' ) ) {
		$image = $from_id( get_post_thumbnail_id( wc_get_page_id( 'shop' ) ) );
	}

	$options = ajs_canvas_seo_options();
	if ( '' === $image['url'] && ! empty( $options['default_image'] ) ) {
		$image = $from_url( $options['default_image'] );
	}
	if ( '' === $image['url'] ) {
		// Logo alt text is often generic ("Home", "Logo"), so describe it by site name.
		$image = $from_id( get_theme_mod( 'custom_logo' ) );
		if ( '' === $image['url'] ) {
			$image = $from_url( ajs_canvas_seo_org_logo() );
		}
		$image['alt'] = '' !== $image['url'] ? get_bloginfo( 'name' ) : '';
	}
	if ( '' !== $image['url'] && '' === $image['alt'] ) {
		$image['alt'] = is_singular() ? single_post_title( '', false ) : get_bloginfo( 'name' );
	}

	/**
	 * Filter the Open Graph / Twitter share image.
	 *
	 * @param array $image { url, width, height, alt, type }.
	 */
	$cache = (array) apply_filters( 'ajs_canvas_seo_image', $image );
	$cache = wp_parse_args( $cache, $empty );
	return $cache;
}

/**
 * Canonical URL for the current view.
 *
 * @return string
 */
function ajs_canvas_seo_canonical() {
	if ( is_singular() ) {
		return (string) wp_get_canonical_url( get_queried_object_id() );
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_home() ) {
		$page_for_posts = (int) get_option( 'page_for_posts' );
		return $page_for_posts ? get_permalink( $page_for_posts ) : home_url( '/' );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	if ( is_author() ) {
		return get_author_posts_url( get_queried_object_id() );
	}
	return '';
}

/**
 * Should the current view be noindexed?
 *
 * @return bool
 */
function ajs_canvas_seo_is_noindex() {
	$options = ajs_canvas_seo_options();

	if ( is_404() ) {
		return true;
	}
	if ( is_search() ) {
		return ! empty( $options['noindex_search'] );
	}
	if ( is_author() ) {
		return ! empty( $options['noindex_author'] );
	}
	if ( is_date() ) {
		return ! empty( $options['noindex_date'] );
	}
	if ( is_singular() ) {
		$robots = get_post_meta( get_queried_object_id(), Ajs_Canvas_SEO_Analyzer::META_ROBOTS, true );
		if ( 'noindex' === $robots ) {
			return true;
		}
	}

	return false;
}

/**
 * Custom SEO title.
 *
 * @param string $title Document title.
 * @return string
 */
function ajs_canvas_seo_document_title( $title ) {
	if ( ajs_canvas_seo_disabled() ) {
		return $title;
	}
	$options = ajs_canvas_seo_options();
	if ( ( is_front_page() || ( is_home() && ! get_option( 'page_for_posts' ) ) ) && ! is_paged() && '' !== trim( $options['home_title'] ) ) {
		return ajs_canvas_seo_title_vars( $options['home_title'], get_bloginfo( 'name', 'display' ) );
	}
	if ( ! is_singular() ) {
		return $title;
	}
	$custom = (string) get_post_meta( get_queried_object_id(), Ajs_Canvas_SEO_Analyzer::META_TITLE, true );
	if ( '' !== trim( $custom ) ) {
		return ajs_canvas_seo_title_vars( $custom, single_post_title( '', false ) );
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'ajs_canvas_seo_document_title' );

/**
 * Replace title variables (%title%, %site%, %sep%, %tagline%, %page%).
 *
 * @param string $pattern Pattern.
 * @param string $title   Value for %title%.
 * @param string $page    Value for %page%.
 * @return string
 */
function ajs_canvas_seo_title_vars( $pattern, $title, $page = '' ) {
	$options = ajs_canvas_seo_options();
	$sep     = (string) $options['title_sep'];
	$out     = strtr(
		(string) $pattern,
		array(
			'%title%'   => $title,
			'%site%'    => get_bloginfo( 'name', 'display' ),
			'%sep%'     => $sep,
			'%tagline%' => get_bloginfo( 'description', 'display' ),
			'%page%'    => $page,
		)
	);
	// Tidy separators left dangling by empty variables.
	$q   = preg_quote( $sep, '/' );
	$out = preg_replace( '/\s+/u', ' ', $out );
	$out = preg_replace( '/(\s*' . $q . '\s*){2,}/u', ' ' . $sep . ' ', $out );
	$out = preg_replace( '/^\s*' . $q . '\s*|\s*' . $q . '\s*$/u', '', $out );
	return trim( $out );
}

/**
 * Title separator from the SEO settings.
 *
 * @param string $sep Separator.
 * @return string
 */
function ajs_canvas_seo_title_separator( $sep ) {
	if ( ajs_canvas_seo_disabled() ) {
		return $sep;
	}
	$options = ajs_canvas_seo_options();
	return '' !== $options['title_sep'] ? $options['title_sep'] : $sep;
}
add_filter( 'document_title_separator', 'ajs_canvas_seo_title_separator' );

/**
 * Build every other page title from the title pattern.
 *
 * @param array $parts Title parts (title, page, tagline, site).
 * @return array
 */
function ajs_canvas_seo_title_parts( $parts ) {
	if ( ajs_canvas_seo_disabled() || ! isset( $parts['title'] ) ) {
		return $parts;
	}
	// The home page keeps WordPress's "Site – Tagline" unless a home title is set.
	if ( is_front_page() && isset( $parts['tagline'] ) ) {
		return $parts;
	}
	$options = ajs_canvas_seo_options();
	$pattern = trim( (string) $options['title_pattern'] );
	if ( '' === $pattern || '%title% %sep% %site%' === $pattern ) {
		return $parts;
	}
	$page = isset( $parts['page'] ) ? $parts['page'] : '';
	return array( 'title' => ajs_canvas_seo_title_vars( $pattern, $parts['title'], $page ) );
}
add_filter( 'document_title_parts', 'ajs_canvas_seo_title_parts' );

/**
 * Canonical override from post meta.
 *
 * @param string  $url  Canonical URL.
 * @param WP_Post $post Post object.
 * @return string
 */
function ajs_canvas_seo_canonical_override( $url, $post ) {
	if ( ajs_canvas_seo_disabled() || ! $post ) {
		return $url;
	}
	$override = (string) get_post_meta( $post->ID, Ajs_Canvas_SEO_Analyzer::META_CANONICAL, true );
	return ( '' !== trim( $override ) ) ? $override : $url;
}
add_filter( 'get_canonical_url', 'ajs_canvas_seo_canonical_override', 10, 2 );

/**
 * Robots directives.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function ajs_canvas_seo_robots( $robots ) {
	if ( ajs_canvas_seo_disabled() ) {
		return $robots;
	}

	if ( ajs_canvas_seo_is_noindex() ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	} else {
		$robots['max-image-preview'] = 'large';
		$robots['max-snippet']       = '-1';
		$robots['max-video-preview'] = '-1';
	}

	return $robots;
}
add_filter( 'wp_robots', 'ajs_canvas_seo_robots' );

/**
 * Print description, canonical and og:url in the head.
 *
 * @return void
 */
function ajs_canvas_seo_head() {
	if ( ajs_canvas_seo_disabled() ) {
		return;
	}

	$description = ajs_canvas_seo_description();
	if ( '' !== $description ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $description ) );
	}
}
add_action( 'wp_head', 'ajs_canvas_seo_head', 1 );

/**
 * Print Open Graph and Twitter card tags.
 *
 * @return void
 */
function ajs_canvas_seo_social_tags() {
	if ( ajs_canvas_seo_disabled() ) {
		return;
	}
	$options = ajs_canvas_seo_options();
	if ( empty( $options['enable_og'] ) ) {
		return;
	}

	$title       = wp_get_document_title();
	$description = ajs_canvas_seo_description();
	$canonical   = ajs_canvas_seo_canonical();
	$image_data  = ajs_canvas_seo_image_data();
	$image       = $image_data['url'];
	$type        = ( is_singular() && ! is_front_page() ) ? 'article' : 'website';
	if ( function_exists( 'is_product' ) && is_product() ) {
		$type = 'product';
	}

	// Every page needs an og:url; fall back to the current request URL.
	if ( '' === (string) $canonical ) {
		global $wp;
		$canonical = home_url( isset( $wp->request ) ? user_trailingslashit( $wp->request ) : '/' );
		if ( is_search() ) {
			$canonical = get_search_link();
		}
		if ( is_paged() ) {
			$canonical = get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ) );
		}
	}

	echo "\n";
	printf( '<meta property="og:locale" content="%s" />' . "\n", esc_attr( get_locale() ) );
	printf( '<meta property="og:type" content="%s" />' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $title ) );
	if ( '' !== $description ) {
		printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $description ) );
	}
	if ( '' !== $canonical ) {
		printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( $canonical ) );
	}
	if ( '' !== $image ) {
		printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $image ) );
		if ( 0 === strpos( $image, 'https://' ) ) {
			printf( '<meta property="og:image:secure_url" content="%s" />' . "\n", esc_url( $image ) );
		}
		if ( $image_data['width'] && $image_data['height'] ) {
			printf( '<meta property="og:image:width" content="%d" />' . "\n", (int) $image_data['width'] );
			printf( '<meta property="og:image:height" content="%d" />' . "\n", (int) $image_data['height'] );
		}
		if ( '' !== $image_data['type'] ) {
			printf( '<meta property="og:image:type" content="%s" />' . "\n", esc_attr( $image_data['type'] ) );
		}
		if ( '' !== $image_data['alt'] ) {
			printf( '<meta property="og:image:alt" content="%s" />' . "\n", esc_attr( $image_data['alt'] ) );
		}
	}

	if ( 'article' === $type ) {
		$id = get_queried_object_id();
		printf( '<meta property="article:published_time" content="%s" />' . "\n", esc_attr( get_the_date( DATE_W3C, $id ) ) );
		printf( '<meta property="article:modified_time" content="%s" />' . "\n", esc_attr( get_post_modified_time( DATE_W3C, false, $id ) ) );
	}

	echo "\n";
	printf( '<meta name="twitter:card" content="%s" />' . "\n", esc_attr( $image ? 'summary_large_image' : 'summary' ) );
	if ( ! empty( $options['twitter_site'] ) ) {
		printf( '<meta name="twitter:site" content="%s" />' . "\n", esc_attr( $options['twitter_site'] ) );
	}
	printf( '<meta name="twitter:title" content="%s" />' . "\n", esc_attr( $title ) );
	if ( '' !== $description ) {
		printf( '<meta name="twitter:description" content="%s" />' . "\n", esc_attr( $description ) );
	}
	if ( '' !== $image ) {
		printf( '<meta name="twitter:image" content="%s" />' . "\n", esc_url( $image ) );
		if ( '' !== $image_data['alt'] ) {
			printf( '<meta name="twitter:image:alt" content="%s" />' . "\n", esc_attr( $image_data['alt'] ) );
		}
	}
}
add_action( 'wp_head', 'ajs_canvas_seo_social_tags', 5 );

/**
 * Organization / site logo URL.
 *
 * @return string
 */
function ajs_canvas_seo_org_logo() {
	$options = ajs_canvas_seo_options();
	if ( ! empty( $options['org_logo'] ) ) {
		return $options['org_logo'];
	}
	$icon = get_site_icon_url( 512 );
	return $icon ? $icon : '';
}

/**
 * Print schema.org JSON-LD.
 *
 * @return void
 */
function ajs_canvas_seo_schema() {
	if ( ajs_canvas_seo_disabled() ) {
		return;
	}
	$options = ajs_canvas_seo_options();
	if ( empty( $options['enable_schema'] ) ) {
		return;
	}

	$graph   = array();
	$site    = get_bloginfo( 'name' );
	$home    = home_url( '/' );
	$logo    = ajs_canvas_seo_org_logo();
	$org_name = ! empty( $options['org_name'] ) ? $options['org_name'] : $site;

	$organization = array(
		'@type' => 'Organization',
		'@id'   => $home . '#organization',
		'name'  => $org_name,
		'url'   => $home,
	);
	if ( $logo ) {
		$organization['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => $logo,
		);
	}
	$socials = array_filter( array_map( 'trim', preg_split( '/[\r\n,]+/', (string) $options['social_profiles'] ) ) );
	if ( $socials ) {
		$organization['sameAs'] = array_values( $socials );
	}

	$graph[] = $organization;

	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => $home . '#website',
		'url'             => $home,
		'name'            => $site,
		'publisher'       => array( '@id' => $home . '#organization' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	if ( is_singular() ) {
		$id     = get_queried_object_id();
		$url    = ajs_canvas_seo_canonical();
		$desc   = ajs_canvas_seo_description();
		$image  = ajs_canvas_seo_image();
		$author = get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $id ) );

		$webpage = array(
			'@type'      => is_page() ? 'WebPage' : 'WebPage',
			'@id'        => $url . '#webpage',
			'url'        => $url,
			'name'       => wp_get_document_title(),
			'isPartOf'   => array( '@id' => $home . '#website' ),
			'inLanguage' => get_bloginfo( 'language' ),
		);
		if ( '' !== $desc ) {
			$webpage['description'] = $desc;
		}
		if ( $image ) {
			$webpage['primaryImageOfPage'] = array(
				'@type' => 'ImageObject',
				'url'   => $image,
			);
		}

		$graph[] = $webpage;

		if ( is_singular( 'post' ) ) {
			$article = array(
				'@type'            => 'BlogPosting',
				'@id'              => $url . '#article',
				'headline'         => get_the_title( $id ),
				'datePublished'    => get_the_date( DATE_W3C, $id ),
				'dateModified'     => get_post_modified_time( DATE_W3C, false, $id ),
				'author'           => array(
					'@type' => 'Person',
					'name'  => $author,
				),
				'publisher'        => array( '@id' => $home . '#organization' ),
				'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			);
			if ( '' !== $desc ) {
				$article['description'] = $desc;
			}
			if ( $image ) {
				$article['image'] = $image;
			}
			$graph[] = $article;
		} elseif ( function_exists( 'is_product' ) && is_product() && function_exists( 'wc_get_product' ) ) {
			$wc = wc_get_product( $id );
			if ( $wc ) {
				$schema = array(
					'@type'  => 'Product',
					'@id'    => $url . '#product',
					'name'   => get_the_title( $id ),
					'url'    => $url,
					'sku'    => $wc->get_sku(),
					'offers' => array(
						'@type'         => 'Offer',
						'price'         => $wc->get_price(),
						'priceCurrency' => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD',
						'availability'  => $wc->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
						'url'           => $url,
					),
				);
				if ( '' !== $desc ) {
					$schema['description'] = $desc;
				}
				if ( $image ) {
					$schema['image'] = $image;
				}
				$graph[] = $schema;
			}
		}
	}

	// Breadcrumbs.
	$crumbs = function_exists( 'ajs_canvas_breadcrumb_items' ) ? ajs_canvas_breadcrumb_items() : array();
	if ( count( $crumbs ) > 1 ) {
		$elements = array();
		$position = 1;
		foreach ( $crumbs as $crumb ) {
			$element = array(
				'@type'    => 'ListItem',
				'position' => $position,
				'name'     => $crumb['label'],
			);
			if ( ! empty( $crumb['url'] ) ) {
				$element['item'] = $crumb['url'];
			}
			$elements[] = $element;
			$position++;
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => (string) ajs_canvas_seo_canonical() . '#breadcrumb',
			'itemListElement' => $elements,
		);
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => array_values( array_filter( $graph ) ),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'ajs_canvas_seo_schema', 6 );

/**
 * Exclude noindexed posts from the core sitemap.
 *
 * @param array  $args      Query args.
 * @param string $post_type Post type.
 * @return array
 */
function ajs_canvas_seo_sitemap_args( $args, $post_type ) {
	if ( ajs_canvas_seo_disabled() ) {
		return $args;
	}
	$mq   = isset( $args['meta_query'] ) ? $args['meta_query'] : array();
	$mq[] = array(
		'relation' => 'OR',
		array(
			'key'     => Ajs_Canvas_SEO_Analyzer::META_ROBOTS,
			'value'   => 'noindex',
			'compare' => '!=',
		),
		array(
			'key'     => Ajs_Canvas_SEO_Analyzer::META_ROBOTS,
			'compare' => 'NOT EXISTS',
		),
	);
	$args['meta_query'] = $mq;
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'ajs_canvas_seo_sitemap_args', 10, 2 );
