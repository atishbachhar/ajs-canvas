<?php
/**
 * SEO analyser.
 *
 * Extracts the search-visible content of a post (including content built with
 * the AJS Builder) and scores it against a set of on-page SEO checks.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Analyses post content for on-page SEO.
 */
class Ajs_Canvas_SEO_Analyzer {

	/**
	 * Focus keyword meta key.
	 */
	const META_KEYWORD = '_ajs_seo_keyword';

	/**
	 * SEO title meta key.
	 */
	const META_TITLE = '_ajs_seo_title';

	/**
	 * Meta description meta key.
	 */
	const META_DESCRIPTION = '_ajs_seo_description';

	/**
	 * Robots meta key.
	 */
	const META_ROBOTS = '_ajs_seo_robots';

	/**
	 * Canonical override meta key.
	 */
	const META_CANONICAL = '_ajs_seo_canonical';

	/**
	 * Cached analysis meta key.
	 */
	const META_ANALYSIS = '_ajs_seo_analysis';

	/**
	 * Cached score meta key.
	 */
	const META_SCORE = '_ajs_seo_score';

	/**
	 * Post types the SEO tools operate on.
	 *
	 * @return string[]
	 */
	public static function post_types() {
		$types = function_exists( 'ajs_canvas_builder_post_types' ) ? ajs_canvas_builder_post_types() : array( 'post', 'page' );
		if ( ! $types ) {
			$types = array( 'post', 'page' );
		}
		/**
		 * Filter the post types included in the SEO tools.
		 *
		 * @param string[] $types Post types.
		 */
		return (array) apply_filters( 'ajs_canvas_seo_post_types', $types );
	}

	/**
	 * HTML used for analysis: builder output when present, else post content.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function content_html( $post_id ) {
		if ( function_exists( 'ajs_canvas_has_builder_content' ) && ajs_canvas_has_builder_content( $post_id ) && class_exists( 'Ajs_Builder_Render' ) && class_exists( 'Ajs_Builder_Document' ) ) {
			return (string) Ajs_Builder_Render::document( Ajs_Builder_Document::get( $post_id ) );
		}

		$post = get_post( $post_id );
		if ( ! $post ) {
			return '';
		}

		$html = $post->post_content;
		if ( function_exists( 'do_blocks' ) ) {
			$html = do_blocks( $html );
		}
		$html = strip_shortcodes( $html );

		return $html;
	}

	/**
	 * Break an HTML string into plain text, headings, images and links.
	 *
	 * @param string $html HTML.
	 * @return array
	 */
	public static function extract( $html ) {
		$out = array(
			'text'     => '',
			'headings' => array(),
			'images'   => array(),
			'links'    => array(),
			'paragraphs' => array(),
		);

		if ( '' === trim( (string) $html ) ) {
			return $out;
		}

		if ( class_exists( 'DOMDocument' ) ) {
			return self::extract_dom( $html, $out );
		}

		return self::extract_regex( $html, $out );
	}

	/**
	 * DOM based extraction.
	 *
	 * @param string $html HTML.
	 * @param array  $out  Seed array.
	 * @return array
	 */
	private static function extract_dom( $html, $out ) {
		$dom  = new DOMDocument();
		$prev = libxml_use_internal_errors( true );
		$dom->loadHTML( '<meta http-equiv="Content-Type" content="text/html; charset=utf-8">' . $html );
		libxml_clear_errors();
		libxml_use_internal_errors( $prev );

		$xp = new DOMXPath( $dom );

		foreach ( $xp->query( '//h1|//h2|//h3|//h4|//h5|//h6' ) as $node ) {
			$out['headings'][] = array(
				'level' => (int) substr( $node->nodeName, 1 ),
				'text'  => self::clean( $node->textContent ),
			);
		}

		foreach ( $xp->query( '//img' ) as $img ) {
			$alt = $img->getAttribute( 'alt' );
			if ( '' === trim( $alt ) ) {
				$alt = $img->getAttribute( 'title' );
			}
			$out['images'][] = array(
				'src' => $img->getAttribute( 'src' ),
				'alt' => self::clean( $alt ),
			);
		}

		$home = home_url();
		foreach ( $xp->query( '//a[@href]' ) as $a ) {
			$href = trim( $a->getAttribute( 'href' ) );
			if ( '' === $href || '#' === $href[0] || preg_match( '#^(mailto|tel|javascript):#i', $href ) ) {
				continue;
			}
			$internal        = ( '/' === $href[0] ) || ( 0 === strpos( $href, $home ) ) || ( false === strpos( $href, '://' ) );
			$out['links'][]  = array(
				'href'     => $href,
				'internal' => $internal,
				'text'     => self::clean( $a->textContent ),
			);
		}

		$out['text'] = self::clean( $dom->textContent );

		foreach ( $xp->query( '//p' ) as $p ) {
			$text = self::clean( $p->textContent );
			if ( '' !== $text ) {
				$out['paragraphs'][] = $text;
			}
		}

		return $out;
	}

	/**
	 * Regex fallback extraction (no DOM extension).
	 *
	 * @param string $html HTML.
	 * @param array  $out  Seed array.
	 * @return array
	 */
	private static function extract_regex( $html, $out ) {
		$out['text'] = self::clean( wp_strip_all_tags( $html ) );

		if ( preg_match_all( '#<h([1-6])[^>]*>(.*?)</h\1>#is', $html, $m, PREG_SET_ORDER ) ) {
			foreach ( $m as $row ) {
				$out['headings'][] = array(
					'level' => (int) $row[1],
					'text'  => self::clean( wp_strip_all_tags( $row[2] ) ),
				);
			}
		}

		if ( preg_match_all( '#<img\b[^>]*>#is', $html, $imgs ) ) {
			foreach ( $imgs[0] as $tag ) {
				$alt                = preg_match( '#alt\s*=\s*["\']([^"\']*)["\']#i', $tag, $alt_m ) ? $alt_m[1] : '';
				$out['images'][] = array(
					'src' => preg_match( '#src\s*=\s*["\']([^"\']*)["\']#i', $tag, $src_m ) ? $src_m[1] : '',
					'alt' => self::clean( $alt ),
				);
			}
		}

		$home = home_url();
		if ( preg_match_all( '#<a\b[^>]*href\s*=\s*["\']([^"\']*)["\'][^>]*>(.*?)</a>#is', $html, $links, PREG_SET_ORDER ) ) {
			foreach ( $links as $row ) {
				$href = trim( $row[1] );
				if ( '' === $href || '#' === $href[0] || preg_match( '#^(mailto|tel|javascript):#i', $href ) ) {
					continue;
				}
				$out['links'][] = array(
					'href'     => $href,
					'internal' => ( '/' === $href[0] ) || ( 0 === strpos( $href, $home ) ) || ( false === strpos( $href, '://' ) ),
					'text'     => self::clean( wp_strip_all_tags( $row[2] ) ),
				);
			}
		}

		return $out;
	}

	/**
	 * Collapse whitespace and decode entities.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	public static function clean( $text ) {
		$text = html_entity_decode( (string) $text, ENT_QUOTES, 'UTF-8' );
		$text = preg_replace( '/\s+/u', ' ', $text );
		return trim( (string) $text );
	}

	/**
	 * Count words in a string.
	 *
	 * @param string $text Text.
	 * @return int
	 */
	public static function word_count( $text ) {
		$text = self::clean( $text );
		if ( '' === $text ) {
			return 0;
		}
		$parts = preg_split( '/[\s\x{00A0}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY );
		return $parts ? count( $parts ) : 0;
	}

	/**
	 * Effective SEO title for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function seo_title( $post_id ) {
		$title = (string) get_post_meta( $post_id, self::META_TITLE, true );
		if ( '' === trim( $title ) ) {
			$title = get_the_title( $post_id );
		}
		return self::clean( $title );
	}

	/**
	 * Effective meta description (custom, excerpt, then trimmed content).
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function meta_description( $post_id ) {
		$desc = (string) get_post_meta( $post_id, self::META_DESCRIPTION, true );
		if ( '' !== trim( $desc ) ) {
			return self::clean( $desc );
		}

		$post = get_post( $post_id );
		if ( $post && '' !== trim( $post->post_excerpt ) ) {
			return self::clean( wp_strip_all_tags( $post->post_excerpt ) );
		}

		$data = self::extract( self::content_html( $post_id ) );
		return self::trim_words( $data['text'], 30 );
	}

	/**
	 * Trim to a word count without a trailing ellipsis.
	 *
	 * @param string $text  Text.
	 * @param int    $count Words.
	 * @return string
	 */
	public static function trim_words( $text, $count ) {
		$words = preg_split( '/\s+/u', self::clean( $text ), -1, PREG_SPLIT_NO_EMPTY );
		if ( ! $words ) {
			return '';
		}
		if ( count( $words ) <= $count ) {
			return implode( ' ', $words );
		}
		return implode( ' ', array_slice( $words, 0, $count ) );
	}

	/**
	 * Run the full analysis for a post.
	 *
	 * @param int    $post_id   Post ID.
	 * @param string $keyword   Focus keyword.
	 * @param array  $overrides Optional. Keys title, description to analyse unsaved editor values.
	 * @return array
	 */
	public static function analyze( $post_id, $keyword = '', $overrides = array() ) {
		$keyword = self::clean( $keyword );
		$lower   = function_exists( 'mb_strtolower' ) ? mb_strtolower( $keyword, 'UTF-8' ) : strtolower( $keyword );

		$data  = self::extract( self::content_html( $post_id ) );
		$text  = $data['text'];
		$ltext = function_exists( 'mb_strtolower' ) ? mb_strtolower( $text, 'UTF-8' ) : strtolower( $text );
		$words = self::word_count( $text );

		$post  = get_post( $post_id );
		$slug  = $post ? $post->post_name : '';
		$title = ( isset( $overrides['title'] ) && '' !== trim( (string) $overrides['title'] ) )
			? self::clean( $overrides['title'] )
			: self::seo_title( $post_id );
		$desc  = ( isset( $overrides['description'] ) && '' !== trim( (string) $overrides['description'] ) )
			? self::clean( $overrides['description'] )
			: self::meta_description( $post_id );

		$has_kw = ( '' !== $keyword );

		$checks = array();
		$add    = function ( $id, $label, $status, $weight, $note, $applicable = true ) use ( &$checks ) {
			$checks[] = array(
				'id'         => $id,
				'label'      => $label,
				'status'     => $status,
				'weight'     => $weight,
				'note'       => $note,
				'applicable' => (bool) $applicable,
			);
		};

		// Title length.
		$tlen = function_exists( 'mb_strlen' ) ? mb_strlen( $title, 'UTF-8' ) : strlen( $title );
		if ( $tlen >= 15 && $tlen <= 60 ) {
			$status = 'good';
		} elseif ( ( $tlen >= 1 && $tlen < 15 ) || ( $tlen > 60 && $tlen <= 70 ) ) {
			$status = 'ok';
		} else {
			$status = 'bad';
		}
		$add( 'title_length', __( 'SEO title length', 'ajs-canvas' ), $status, 10, sprintf( __( '%d characters (aim for 15–60).', 'ajs-canvas' ), $tlen ) );

		// Keyword in title.
		$in_title = $has_kw && '' !== $lower && false !== strpos( function_exists( 'mb_strtolower' ) ? mb_strtolower( $title, 'UTF-8' ) : strtolower( $title ), $lower );
		$add( 'title_keyword', __( 'Keyword in title', 'ajs-canvas' ), $in_title ? 'good' : 'bad', 12, $has_kw ? '' : __( 'Add a focus keyword to check this.', 'ajs-canvas' ), $has_kw );

		// Description present.
		$add( 'desc_present', __( 'Meta description', 'ajs-canvas' ), ( '' !== $desc ) ? 'good' : 'bad', 8, __( 'Write a custom meta description.', 'ajs-canvas' ) );

		// Description length (only when present).
		$dlen     = function_exists( 'mb_strlen' ) ? mb_strlen( $desc, 'UTF-8' ) : strlen( $desc );
		$desc_has = ( '' !== $desc );
		if ( $dlen >= 70 && $dlen <= 160 ) {
			$status = 'good';
		} elseif ( $dlen >= 1 && $dlen < 70 ) {
			$status = 'ok';
		} elseif ( $dlen > 160 && $dlen <= 200 ) {
			$status = 'ok';
		} else {
			$status = 'bad';
		}
		$add( 'desc_length', __( 'Meta description length', 'ajs-canvas' ), $status, 8, sprintf( __( '%d characters (aim for 70–160).', 'ajs-canvas' ), $dlen ), $desc_has );

		// Keyword in description.
		$in_desc = $desc_has && $has_kw && '' !== $lower && false !== strpos( function_exists( 'mb_strtolower' ) ? mb_strtolower( $desc, 'UTF-8' ) : strtolower( $desc ), $lower );
		$add( 'desc_keyword', __( 'Keyword in description', 'ajs-canvas' ), $in_desc ? 'good' : 'bad', 8, '', $has_kw && $desc_has );

		// Keyword in slug.
		$slug_word = $has_kw ? str_replace( '-', ' ', $lower ) : '';
		$in_slug   = $has_kw && '' !== $slug_word && false !== strpos( str_replace( '-', ' ', strtolower( $slug ) ), $slug_word );
		$add( 'slug_keyword', __( 'Keyword in URL', 'ajs-canvas' ), $in_slug ? 'good' : 'ok', 6, $in_slug ? '' : __( 'Try to include the keyword in the slug.', 'ajs-canvas' ), $has_kw );

		// Keyword in the introduction.
		$intro = isset( $data['paragraphs'][0] ) ? ( function_exists( 'mb_strtolower' ) ? mb_strtolower( $data['paragraphs'][0], 'UTF-8' ) : strtolower( $data['paragraphs'][0] ) ) : '';
		if ( '' === $intro ) {
			$intro = function_exists( 'mb_substr' ) ? mb_substr( $ltext, 0, 200, 'UTF-8' ) : substr( $ltext, 0, 200 );
		}
		$in_intro = $has_kw && '' !== $lower && false !== strpos( $intro, $lower );
		$add( 'intro_keyword', __( 'Keyword in introduction', 'ajs-canvas' ), $in_intro ? 'good' : 'bad', 8, __( 'Use the keyword in the first paragraph.', 'ajs-canvas' ), $has_kw );

		// Content length.
		if ( $words >= 300 ) {
			$status = 'good';
		} elseif ( $words >= 150 ) {
			$status = 'ok';
		} else {
			$status = 'bad';
		}
		$add( 'content_length', __( 'Content length', 'ajs-canvas' ), $status, 10, sprintf( __( '%d words (300+ recommended).', 'ajs-canvas' ), $words ) );

		// Keyword in a subheading.
		$subheads = '';
		foreach ( $data['headings'] as $heading ) {
			if ( $heading['level'] >= 2 ) {
				$subheads .= ' ' . $heading['text'];
			}
		}
		$subheads_l = function_exists( 'mb_strtolower' ) ? mb_strtolower( $subheads, 'UTF-8' ) : strtolower( $subheads );
		$in_sub     = $has_kw && '' !== $lower && false !== strpos( $subheads_l, $lower );
		$add( 'heading_keyword', __( 'Keyword in subheadings', 'ajs-canvas' ), $in_sub ? 'good' : 'bad', 8, __( 'Add the keyword to an H2 or H3.', 'ajs-canvas' ), $has_kw && '' !== trim( $subheads ) );

		// Heading structure.
		$h1 = 0;
		foreach ( $data['headings'] as $heading ) {
			if ( 1 === $heading['level'] ) {
				$h1++;
			}
		}
		if ( 1 === $h1 ) {
			$status = 'good';
			$note   = __( 'Exactly one H1.', 'ajs-canvas' );
		} elseif ( 0 === $h1 ) {
			$status = 'ok';
			$note   = __( 'No H1 found — add one main heading.', 'ajs-canvas' );
		} else {
			$status = 'bad';
			$note   = sprintf( __( '%d H1 headings — use only one.', 'ajs-canvas' ), $h1 );
		}
		$add( 'heading_structure', __( 'Heading structure', 'ajs-canvas' ), $status, 6, $note );

		// Images with alt text.
		$images = $data['images'];
		$total  = count( $images );
		$with   = 0;
		foreach ( $images as $image ) {
			if ( '' !== $image['alt'] ) {
				$with++;
			}
		}
		if ( 0 === $total ) {
			$status = 'bad';
			$note   = __( 'No images found.', 'ajs-canvas' );
		} elseif ( $with === $total ) {
			$status = 'good';
			$note   = __( 'All images have alt text.', 'ajs-canvas' );
		} elseif ( $with > 0 ) {
			$status = 'ok';
			$note   = sprintf( __( '%1$d of %2$d images have alt text.', 'ajs-canvas' ), $with, $total );
		} else {
			$status = 'bad';
			$note   = __( 'No image has alt text.', 'ajs-canvas' );
		}
		$add( 'images_alt', __( 'Image alt text', 'ajs-canvas' ), $status, 8, $note, $total > 0 );

		// Has at least one image.
		$add( 'has_images', __( 'Contains images', 'ajs-canvas' ), ( $total > 0 ) ? 'good' : 'bad', 4, '' );

		// Links (internal + external).
		$internal = 0;
		$external = 0;
		foreach ( $data['links'] as $link ) {
			if ( $link['internal'] ) {
				$internal++;
			} else {
				$external++;
			}
		}
		if ( $internal > 0 && $external > 0 ) {
			$status = 'good';
		} elseif ( $internal > 0 || $external > 0 ) {
			$status = 'ok';
		} else {
			$status = 'bad';
		}
		$add( 'links', __( 'Links', 'ajs-canvas' ), $status, 8, sprintf( __( '%1$d internal, %2$d external.', 'ajs-canvas' ), $internal, $external ) );

		// Keyword density.
		$density = 0.0;
		if ( $has_kw && $words > 0 && '' !== $lower ) {
			$count   = preg_match_all( '/' . preg_quote( $lower, '/' ) . '/iu', $ltext );
			$density = ( $count / $words ) * 100;
		}
		if ( $density >= 0.5 && $density <= 2.5 ) {
			$status = 'good';
		} elseif ( $density > 0 && $density < 0.5 ) {
			$status = 'ok';
		} elseif ( $density > 2.5 && $density <= 3.5 ) {
			$status = 'ok';
		} else {
			$status = 'bad';
		}
		$add( 'keyword_density', __( 'Keyword density', 'ajs-canvas' ), $status, 10, $has_kw ? sprintf( __( '%s%% of content.', 'ajs-canvas' ), number_format_i18n( round( $density, 2 ) ) ) : __( 'Add a focus keyword.', 'ajs-canvas' ), $has_kw );

		return array(
			'score'   => self::score( $checks ),
			'checks'  => $checks,
			'words'   => $words,
			'keyword' => $keyword,
			'has_kw'  => $has_kw,
			'time'    => current_time( 'mysql' ),
		);
	}

	/**
	 * Weighted score from a set of checks.
	 *
	 * @param array $checks Checks.
	 * @return int 0–100.
	 */
	public static function score( $checks ) {
		$earned = 0.0;
		$total  = 0.0;

		foreach ( $checks as $check ) {
			if ( empty( $check['applicable'] ) ) {
				continue;
			}
			$weight  = (float) $check['weight'];
			$total  += $weight;
			if ( 'good' === $check['status'] ) {
				$earned += $weight;
			} elseif ( 'ok' === $check['status'] ) {
				$earned += $weight / 2;
			}
		}

		if ( $total <= 0 ) {
			return 0;
		}

		return (int) round( ( $earned / $total ) * 100 );
	}

	/**
	 * Analyse a post and store the result.
	 *
	 * @param int $post_id Post ID.
	 * @return array
	 */
	public static function store( $post_id ) {
		$keyword = (string) get_post_meta( $post_id, self::META_KEYWORD, true );
		$result  = self::analyze( $post_id, $keyword );

		update_post_meta( $post_id, self::META_ANALYSIS, wp_json_encode( $result ) );
		update_post_meta( $post_id, self::META_SCORE, (int) $result['score'] );

		return $result;
	}

	/**
	 * Retrieve the stored analysis for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return array|null
	 */
	public static function get_stored( $post_id ) {
		$raw = get_post_meta( $post_id, self::META_ANALYSIS, true );
		if ( is_string( $raw ) && '' !== $raw ) {
			$raw = json_decode( $raw, true );
		}
		return is_array( $raw ) ? $raw : null;
	}

	/**
	 * Cached score for a post (or null when never analysed).
	 *
	 * @param int $post_id Post ID.
	 * @return int|null
	 */
	public static function get_score( $post_id ) {
		$score = get_post_meta( $post_id, self::META_SCORE, true );
		return ( '' === $score ) ? null : (int) $score;
	}

	/**
	 * Human label for a score.
	 *
	 * @param int $score Score.
	 * @return string
	 */
	public static function score_label( $score ) {
		if ( $score >= 80 ) {
			return __( 'Good', 'ajs-canvas' );
		}
		if ( $score >= 50 ) {
			return __( 'Needs work', 'ajs-canvas' );
		}
		return __( 'Poor', 'ajs-canvas' );
	}

	/**
	 * CSS class for a score badge.
	 *
	 * @param int $score Score.
	 * @return string
	 */
	public static function score_class( $score ) {
		if ( $score >= 80 ) {
			return 'is-good';
		}
		if ( $score >= 50 ) {
			return 'is-ok';
		}
		return 'is-bad';
	}
}
