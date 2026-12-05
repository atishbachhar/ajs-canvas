<?php
/**
 * Global styling tokens for the AJS Canvas theme.
 *
 * Mirrors the Visual Page Builder's "Global Styling" model so the theme and the
 * builder share one design language: the same `--ajs-*` custom properties, the
 * same token keys and the same design presets. Values are stored as theme mods
 * (editable under Appearance → Customize → AJS Canvas Options).
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Ajs_Canvas_Styles' ) ) {

	/**
	 * Global style token model.
	 */
	class Ajs_Canvas_Styles {

		/**
		 * Theme mod prefix for style tokens.
		 */
		const PREFIX = 'ajs_canvas_';

		/**
		 * Token schema: setting key => value type.
		 *
		 * Types: color|text|int|float|enum|url.
		 *
		 * @return array
		 */
		public static function schema() {
			return array(
				'style_color_primary'       => 'color',
				'style_color_primary_dark'  => 'color',
				'style_color_accent'        => 'color',
				'style_color_ink'           => 'color',
				'style_color_body'          => 'color',
				'style_color_muted'         => 'color',
				'style_color_bg'            => 'color',
				'style_color_surface'       => 'color',
				'style_color_border'        => 'color',
				'style_color_dark'          => 'color',
				'style_color_dark_soft'     => 'color',
				'style_font_body'           => 'text',
				'style_font_heading'        => 'text',
				'style_font_size'           => 'int',
				'style_font_weight_body'    => 'int',
				'style_font_weight_heading' => 'int',
				'style_line_height_body'    => 'float',
				'style_line_height_heading' => 'float',
				'style_link'                => 'color',
				'style_link_hover'          => 'color',
				'style_button_bg'           => 'color',
				'style_button_text'         => 'color',
				'style_button_hover_bg'     => 'color',
				'style_button_radius'       => 'int',
				'style_radius'              => 'int',
				'style_shadow'              => 'enum',
				'style_space'               => 'int',
				'style_webfonts_url'        => 'url',
				'container_width'           => 'int',
			);
		}

		/**
		 * Default value for every token (matches the current theme look).
		 *
		 * @return array
		 */
		public static function defaults() {
			$defaults = array(
				'style_color_primary'       => '#0084d6',
				'style_color_primary_dark'  => '#0075be',
				'style_color_accent'        => '#0084d6',
				'style_color_ink'           => '#000000',
				'style_color_body'          => '#333333',
				'style_color_muted'         => '#5b6472',
				'style_color_bg'            => '#ffffff',
				'style_color_surface'       => '#f5f7f9',
				'style_color_border'        => '#dddddd',
				'style_color_dark'          => '#243673',
				'style_color_dark_soft'     => '#1b2a5b',
				'style_font_body'           => self::font_stack( 'lato' ),
				'style_font_heading'        => '',
				'style_font_size'           => 16,
				'style_font_weight_body'    => 400,
				'style_font_weight_heading' => 700,
				'style_line_height_body'    => 1.65,
				'style_line_height_heading' => 1.25,
				'style_link'                => '#0084d6',
				'style_link_hover'          => '#0075be',
				'style_button_bg'           => '#0084d6',
				'style_button_text'         => '#ffffff',
				'style_button_hover_bg'     => '#0075be',
				'style_button_radius'       => 0,
				'style_radius'              => 0,
				'style_shadow'              => 'none',
				'style_space'               => 50,
				'style_webfonts_url'        => self::lato_webfonts_url(),
				'container_width'           => 1200,
			);

			/**
			 * Filter the theme's default global style tokens.
			 *
			 * @param array $defaults Token defaults.
			 */
			return apply_filters( 'ajs_canvas_style_defaults', $defaults );
		}

		/**
		 * A font stack (safe, no remote dependency).
		 *
		 * @param string $kind body|heading|serif|mono.
		 * @return string
		 */
		public static function font_stack( $kind ) {
			switch ( $kind ) {
				case 'serif':
					return 'Georgia,"Times New Roman",Times,serif';
				case 'mono':
					return 'ui-monospace,SFMono-Regular,Menlo,Consolas,monospace';
				case 'lato':
					return 'Lato,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif';
				case 'inter':
					return 'Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif';
				case 'poppins':
					return 'Poppins,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif';
				case 'heading':
					return '-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,"Apple Color Emoji","Segoe UI Emoji",sans-serif';
				case 'body':
				default:
					return '-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,"Apple Color Emoji","Segoe UI Emoji",sans-serif';
			}
		}

		/**
		 * Font families offered in the font pickers.
		 *
		 * Each entry: label, CSS stack (the stored value) and an optional
		 * Google Fonts family spec. A font with a `google` spec is loaded
		 * automatically when it is chosen as the body or heading font.
		 *
		 * @return array slug => array( label, stack, google )
		 */
		public static function fonts() {
			$fonts = array(
				'system'  => array(
					'label'  => __( 'System (sans)', 'ajs-canvas' ),
					'stack'  => self::font_stack( 'body' ),
					'google' => '',
				),
				'inter'   => array(
					'label'  => 'Inter',
					'stack'  => self::font_stack( 'inter' ),
					'google' => 'Inter:wght@300;400;500;600;700;800',
				),
				'poppins' => array(
					'label'  => 'Poppins',
					'stack'  => self::font_stack( 'poppins' ),
					'google' => 'Poppins:wght@300;400;500;600;700;800',
				),
				'lato'    => array(
					'label'  => __( 'Lato (Brand Store)', 'ajs-canvas' ),
					'stack'  => self::font_stack( 'lato' ),
					'google' => 'Lato:wght@300;400;700;900',
				),
				'serif'   => array(
					'label'  => __( 'Serif', 'ajs-canvas' ),
					'stack'  => self::font_stack( 'serif' ),
					'google' => '',
				),
				'mono'    => array(
					'label'  => __( 'Monospace', 'ajs-canvas' ),
					'stack'  => self::font_stack( 'mono' ),
					'google' => '',
				),
			);

			/**
			 * Filter the font families offered by the theme.
			 *
			 * Add a Google font, for example:
			 *     $fonts['roboto'] = array(
			 *         'label'  => 'Roboto',
			 *         'stack'  => 'Roboto,Helvetica,Arial,sans-serif',
			 *         'google' => 'Roboto:wght@400;500;700',
			 *     );
			 *
			 * @param array $fonts slug => array( label, stack, google ).
			 */
			$fonts = (array) apply_filters( 'ajs_canvas_fonts', $fonts );

			foreach ( $fonts as $slug => $font ) {
				if ( ! is_array( $font ) || empty( $font['stack'] ) ) {
					unset( $fonts[ $slug ] );
					continue;
				}
				$fonts[ $slug ] = wp_parse_args( $font, array( 'label' => $slug, 'google' => '' ) );
			}
			return $fonts;
		}

		/**
		 * Font picker choices: CSS stack => label.
		 *
		 * @return array
		 */
		public static function font_choices() {
			$choices = array();
			foreach ( self::fonts() as $font ) {
				$choices[ $font['stack'] ] = $font['label'];
			}
			return $choices;
		}

		/**
		 * The first family name of a CSS font stack, lower-cased, no quotes.
		 *
		 * @param string $stack Font stack.
		 * @return string
		 */
		private static function primary_family( $stack ) {
			$first = explode( ',', (string) $stack );
			return strtolower( trim( $first[0], " \t\n\r\"'" ) );
		}

		/**
		 * The registered font a stored stack belongs to (matched by its first family).
		 *
		 * @param string $stack Font stack.
		 * @return array|null
		 */
		public static function font_for_stack( $stack ) {
			$family = self::primary_family( $stack );
			if ( '' === $family ) {
				return null;
			}
			foreach ( self::fonts() as $font ) {
				if ( $font['stack'] === $stack || self::primary_family( $font['stack'] ) === $family ) {
					return $font;
				}
			}
			return null;
		}

		/**
		 * Google Fonts stylesheet URL for a list of family specs.
		 *
		 * @param string[] $specs Specs such as "Inter:wght@400;700".
		 * @return string
		 */
		public static function google_css_url( $specs ) {
			$specs = array_values( array_unique( array_filter( (array) $specs ) ) );
			if ( ! $specs ) {
				return '';
			}
			$query = array();
			foreach ( $specs as $spec ) {
				$query[] = 'family=' . str_replace( ' ', '+', preg_replace( '/[^A-Za-z0-9 :@;,.]/', '', $spec ) );
			}
			return 'https://fonts.googleapis.com/css2?' . implode( '&', $query ) . '&display=swap';
		}

		/**
		 * Google Fonts stylesheet for the chosen body and heading fonts.
		 *
		 * @param string $already_loaded Stylesheet URL(s) already on the page;
		 *                               families found there are skipped.
		 * @return string Empty when no web font is needed.
		 */
		public static function chosen_fonts_url( $already_loaded = '' ) {
			$specs = array();
			foreach ( array( 'style_font_body', 'style_font_heading' ) as $key ) {
				$font = self::font_for_stack( (string) self::get( $key ) );
				if ( ! $font || '' === $font['google'] ) {
					continue;
				}
				$name = strstr( $font['google'] . ':', ':', true );
				if ( '' !== trim( $already_loaded ) && false !== stripos( $already_loaded, 'family=' . str_replace( ' ', '+', $name ) ) ) {
					continue;
				}
				$specs[] = $font['google'];
			}
			return self::google_css_url( $specs );
		}

		/**
		 * Stack => Google Fonts URL for every registered web font (live preview).
		 *
		 * @return array
		 */
		public static function font_urls() {
			$urls = array();
			foreach ( self::fonts() as $font ) {
				if ( '' !== $font['google'] ) {
					$urls[ $font['stack'] ] = self::google_css_url( array( $font['google'] ) );
				}
			}
			return $urls;
		}

		/**
		 * The Google Fonts stylesheet for Lato, used by the Brand Store look.
		 *
		 * @return string
		 */
		public static function lato_webfonts_url() {
			return 'https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap';
		}

		/**
		 * Value type for a token.
		 *
		 * @param string $key Token key.
		 * @return string
		 */
		public static function type( $key ) {
			$schema = self::schema();
			return isset( $schema[ $key ] ) ? $schema[ $key ] : 'text';
		}

		/**
		 * Default value for a single token.
		 *
		 * @param string $key Token key.
		 * @return mixed
		 */
		public static function default_for( $key ) {
			$defaults = self::defaults();
			return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
		}

		/**
		 * Shadow presets: slug => CSS value.
		 *
		 * @return array
		 */
		public static function shadows() {
			return array(
				'none' => 'none',
				'sm'   => '0 1px 3px rgba(16,24,40,.10)',
				'md'   => '0 8px 22px -10px rgba(16,24,40,.24)',
				'lg'   => '0 18px 40px -18px rgba(16,24,40,.32)',
				'xl'   => '0 30px 60px -22px rgba(16,24,40,.40)',
			);
		}

		/**
		 * Map token key => CSS custom property.
		 *
		 * @return array
		 */
		public static function var_map() {
			return array(
				'style_color_primary'       => '--ajs-primary',
				'style_color_primary_dark'  => '--ajs-primary-dark',
				'style_color_accent'        => '--ajs-accent',
				'style_color_ink'           => '--ajs-ink',
				'style_color_body'          => '--ajs-body',
				'style_color_muted'         => '--ajs-muted',
				'style_color_bg'            => '--ajs-bg',
				'style_color_surface'       => '--ajs-surface',
				'style_color_border'        => '--ajs-border',
				'style_color_dark'          => '--ajs-dark',
				'style_color_dark_soft'     => '--ajs-dark-soft',
				'style_font_body'           => '--ajs-font',
				'style_font_heading'        => '--ajs-font-heading',
				'style_font_size'           => '--ajs-fs',
				'style_font_weight_body'    => '--ajs-fw-body',
				'style_font_weight_heading' => '--ajs-fw-heading',
				'style_line_height_body'    => '--ajs-lh-body',
				'style_line_height_heading' => '--ajs-lh-heading',
				'style_link'                => '--ajs-link',
				'style_link_hover'          => '--ajs-link-hover',
				'style_button_bg'           => '--ajs-btn-bg',
				'style_button_text'         => '--ajs-btn-text',
				'style_button_hover_bg'     => '--ajs-btn-hover-bg',
				'style_button_radius'       => '--ajs-btn-radius',
				'style_radius'              => '--ajs-radius',
				'style_shadow'              => '--ajs-shadow',
				'style_space'               => '--ajs-space',
				'container_width'           => '--ajs-container-width',
			);
		}

		/**
		 * Current value of a token (theme mod, falling back to the default).
		 *
		 * @param string $key Token key.
		 * @return mixed
		 */
		public static function get( $key ) {
			return get_theme_mod( self::PREFIX . $key, self::default_for( $key ) );
		}

		/**
		 * Current token values, merged over defaults.
		 *
		 * @return array
		 */
		public static function tokens() {
			$out = array();
			foreach ( array_keys( self::schema() ) as $key ) {
				$out[ $key ] = self::get( $key );
			}
			return $out;
		}

		/**
		 * The CSS unit appended to a token's value.
		 *
		 * @param string $key Token key.
		 * @return string
		 */
		public static function unit_for( $key ) {
			if ( self::type( $key ) !== 'int' ) {
				return '';
			}
			if ( in_array( $key, array( 'style_font_weight_body', 'style_font_weight_heading' ), true ) ) {
				return '';
			}
			return 'px';
		}

		/**
		 * Turn one token into its CSS value (with the right unit).
		 *
		 * @param string $key   Token key.
		 * @param mixed  $value Token value.
		 * @return string Empty string when the token should be skipped.
		 */
		public static function css_value( $key, $value ) {
			switch ( self::type( $key ) ) {
				case 'color':
					$hex = sanitize_hex_color( (string) $value );
					return $hex ? $hex : '';

				case 'text':
					return trim( str_replace( array( '<', '>', '{', '}', ';' ), '', (string) $value ) );

				case 'int':
					return (int) $value . self::unit_for( $key );

				case 'float':
					return (string) (float) $value;

				case 'enum':
					$map = self::shadows();
					return isset( $map[ $value ] ) ? $map[ $value ] : '';

				case 'url':
				default:
					return '';
			}
		}

		/**
		 * Build the `:root` custom-property block.
		 *
		 * @return string
		 */
		public static function css() {
			$tokens = self::tokens();
			$vars   = array();

			foreach ( self::var_map() as $key => $var ) {
				$value = self::css_value( $key, isset( $tokens[ $key ] ) ? $tokens[ $key ] : '' );
				if ( '' !== $value ) {
					$vars[ $var ] = $value;
				}
			}

			if ( ! $vars ) {
				return '';
			}

			$css = ':root{';
			foreach ( $vars as $name => $value ) {
				$css .= $name . ':' . $value . ';';
			}
			$css .= '}';

			return $css;
		}

		/**
		 * Data the Customizer preview/controls scripts need.
		 *
		 * Key => array( v: CSS variable, u: unit, o: option map for enums ).
		 *
		 * @return array
		 */
		public static function script_map() {
			$map = array();
			foreach ( self::var_map() as $key => $var ) {
				$entry = array(
					'v' => $var,
					'u' => self::unit_for( $key ),
				);
				if ( 'enum' === self::type( $key ) ) {
					$entry['o'] = self::shadows();
				}
				$map[ $key ] = $entry;
			}
			return $map;
		}

		/**
		 * Optional external font stylesheet URL (e.g. Google Fonts).
		 *
		 * @return string
		 */
		public static function webfonts_url() {
			return (string) self::get( 'style_webfonts_url' );
		}

		/**
		 * Sanitize a single token value.
		 *
		 * @param string $key   Token key.
		 * @param mixed  $value Raw value.
		 * @return mixed
		 */
		public static function sanitize_value( $key, $value ) {
			switch ( self::type( $key ) ) {
				case 'color':
					$hex = sanitize_hex_color( is_string( $value ) ? trim( $value ) : '' );
					return $hex ? $hex : self::default_for( $key );

				case 'int':
					$n = (int) $value;
					if ( in_array( $key, array( 'style_font_weight_body', 'style_font_weight_heading' ), true ) ) {
						return max( 100, min( 900, $n ) );
					}
					if ( 'style_font_size' === $key ) {
						return max( 8, min( 72, $n ) );
					}
					if ( 'style_space' === $key ) {
						return max( 0, min( 200, $n ) );
					}
					if ( 'container_width' === $key ) {
						return max( 480, min( 2400, $n ) );
					}
					return max( 0, min( 80, $n ) ); // radius values.

				case 'float':
					return round( max( 0.8, min( 3.0, (float) $value ) ), 2 );

				case 'enum':
					$allowed = array_keys( self::shadows() );
					$v       = is_string( $value ) ? strtolower( trim( $value ) ) : '';
					return in_array( $v, $allowed, true ) ? $v : self::default_for( $key );

				case 'url':
					return esc_url_raw( is_string( $value ) ? trim( $value ) : '' );

				case 'text':
				default:
					$v = is_string( $value ) ? $value : '';
					$v = preg_replace( '/[<>{};]/', '', $v );
					return trim( $v );
			}
		}

		/**
		 * Built-in design presets: name => tokens.
		 *
		 * Mirrors the Visual Page Builder presets so the two stay in sync.
		 *
		 * @return array
		 */
		public static function presets() {
			$presets = array(
				'Default (Brand Store)' => self::defaults(),
				'Brand Store'           => array(
					'style_color_primary'       => '#0084d6',
					'style_color_primary_dark'  => '#0075be',
					'style_color_accent'        => '#0084d6',
					'style_color_ink'           => '#000000',
					'style_color_body'          => '#333333',
					'style_color_muted'         => '#6b7280',
					'style_color_bg'            => '#ffffff',
					'style_color_surface'       => '#f5f7f9',
					'style_color_border'        => '#dddddd',
					'style_color_dark'          => '#243673',
					'style_color_dark_soft'     => '#1b2a5b',
					'style_font_body'           => self::font_stack( 'lato' ),
					'style_font_heading'        => '',
					'style_link'                => '#0084d6',
					'style_link_hover'          => '#0075be',
					'style_button_bg'           => '#0084d6',
					'style_button_text'         => '#ffffff',
					'style_button_hover_bg'     => '#0075be',
					'style_button_radius'       => 0,
					'style_radius'              => 0,
					'style_shadow'              => 'none',
					'style_space'               => 50,
					'style_webfonts_url'        => self::lato_webfonts_url(),
				),
				'Corporate Blue'    => array(
					'style_color_primary'       => '#1d4ed8',
					'style_color_primary_dark'  => '#1e40af',
					'style_color_accent'        => '#0ea5e9',
					'style_color_ink'           => '#0f172a',
					'style_color_body'          => '#475569',
					'style_color_muted'         => '#64748b',
					'style_color_bg'            => '#ffffff',
					'style_color_surface'       => '#f1f5f9',
					'style_color_border'        => '#e2e8f0',
					'style_color_dark'          => '#0f172a',
					'style_color_dark_soft'     => '#1e293b',
					'style_link'                => '#1d4ed8',
					'style_link_hover'          => '#1e40af',
					'style_button_bg'           => '#1d4ed8',
					'style_button_text'         => '#ffffff',
					'style_button_hover_bg'     => '#1e40af',
					'style_button_radius'       => 8,
					'style_radius'              => 12,
					'style_shadow'              => 'md',
					'style_space'               => 40,
					'style_font_weight_heading' => 700,
					'style_line_height_heading' => 1.25,
				),
				'Emerald Bold'      => array(
					'style_color_primary'       => '#059669',
					'style_color_primary_dark'  => '#047857',
					'style_color_accent'        => '#f59e0b',
					'style_color_ink'           => '#052e26',
					'style_color_body'          => '#3f4b46',
					'style_color_muted'         => '#6b7c76',
					'style_color_bg'            => '#ffffff',
					'style_color_surface'       => '#ecfdf5',
					'style_color_border'        => '#d1fae5',
					'style_color_dark'          => '#052e26',
					'style_color_dark_soft'     => '#064e3b',
					'style_link'                => '#047857',
					'style_link_hover'          => '#065f46',
					'style_button_bg'           => '#059669',
					'style_button_text'         => '#ffffff',
					'style_button_hover_bg'     => '#047857',
					'style_button_radius'       => 999,
					'style_radius'              => 16,
					'style_shadow'              => 'lg',
					'style_space'               => 44,
					'style_font_weight_heading' => 800,
				),
				'Warm Editorial'    => array(
					'style_color_primary'       => '#b45309',
					'style_color_primary_dark'  => '#92400e',
					'style_color_accent'        => '#dc2626',
					'style_color_ink'           => '#1c1917',
					'style_color_body'          => '#44403c',
					'style_color_muted'         => '#78716c',
					'style_color_bg'            => '#fffbf5',
					'style_color_surface'       => '#f5f0e8',
					'style_color_border'        => '#e7ded2',
					'style_color_dark'          => '#231f1c',
					'style_color_dark_soft'     => '#332e2a',
					'style_link'                => '#b45309',
					'style_link_hover'          => '#92400e',
					'style_button_bg'           => '#1c1917',
					'style_button_text'         => '#fffbf5',
					'style_button_hover_bg'     => '#b45309',
					'style_button_radius'       => 4,
					'style_radius'              => 6,
					'style_shadow'              => 'sm',
					'style_space'               => 36,
					'style_font_body'           => self::font_stack( 'serif' ),
					'style_font_heading'        => self::font_stack( 'serif' ),
					'style_font_weight_heading' => 700,
					'style_line_height_body'    => 1.7,
				),
				'Midnight (Dark)'   => array(
					'style_color_primary'       => '#6366f1',
					'style_color_primary_dark'  => '#4f46e5',
					'style_color_accent'        => '#22d3ee',
					'style_color_ink'           => '#f8fafc',
					'style_color_body'          => '#cbd5e1',
					'style_color_muted'         => '#94a3b8',
					'style_color_bg'            => '#0b1120',
					'style_color_surface'       => '#111827',
					'style_color_border'        => '#1f2937',
					'style_color_dark'          => '#020617',
					'style_color_dark_soft'     => '#0f172a',
					'style_link'                => '#818cf8',
					'style_link_hover'          => '#a5b4fc',
					'style_button_bg'           => '#6366f1',
					'style_button_text'         => '#ffffff',
					'style_button_hover_bg'     => '#4f46e5',
					'style_button_radius'       => 10,
					'style_radius'              => 14,
					'style_shadow'              => 'lg',
					'style_space'               => 40,
					'style_font_weight_heading' => 700,
				),
				'Mono Minimal'      => array(
					'style_color_primary'       => '#111418',
					'style_color_primary_dark'  => '#000000',
					'style_color_accent'        => '#6b7280',
					'style_color_ink'           => '#111418',
					'style_color_body'          => '#374151',
					'style_color_muted'         => '#6b7280',
					'style_color_bg'            => '#ffffff',
					'style_color_surface'       => '#f7f7f8',
					'style_color_border'        => '#e5e7eb',
					'style_color_dark'          => '#0b0d10',
					'style_color_dark_soft'     => '#1a1d21',
					'style_link'                => '#111418',
					'style_link_hover'          => '#6b7280',
					'style_button_bg'           => '#111418',
					'style_button_text'         => '#ffffff',
					'style_button_hover_bg'     => '#374151',
					'style_button_radius'       => 2,
					'style_radius'              => 4,
					'style_shadow'              => 'sm',
					'style_space'               => 34,
					'style_font_body'           => self::font_stack( 'mono' ),
					'style_font_heading'        => self::font_stack( 'mono' ),
					'style_font_weight_heading' => 600,
				),
			);

			/**
			 * Filter the theme's built-in design presets.
			 *
			 * @param array $presets Presets keyed by name.
			 */
			return apply_filters( 'ajs_canvas_style_presets', $presets );
		}
	}
}
