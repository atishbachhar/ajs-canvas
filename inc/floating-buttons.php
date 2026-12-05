<?php
/**
 * Floating buttons: "Back to top" and WhatsApp chat (bottom right).
 *
 * Settings: Appearance → Customize → AJS Canvas Options → Floating Buttons.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * WhatsApp number as digits only (country code + number, no "+" or spaces),
 * which is the format wa.me links need.
 *
 * @param string $value Raw input.
 * @return string
 */
function ajs_canvas_sanitize_whatsapp_number( $value ) {
	return preg_replace( '/\D+/', '', (string) $value );
}

/**
 * Whether floating buttons should print on this request.
 *
 * @return bool
 */
function ajs_canvas_floating_buttons_allowed() {
	if ( is_admin() || is_feed() || is_embed() ) {
		return false;
	}
	// Builder editor preview iframe.
	if ( isset( $_GET['ajs_builder'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return false;
	}
	return (bool) apply_filters( 'ajs_canvas_floating_buttons_allowed', true );
}

/**
 * Settings for the WhatsApp button, or null when it is off / has no number.
 *
 * @return array|null
 */
function ajs_canvas_whatsapp_settings() {
	if ( ! ajs_canvas_option( 'whatsapp_enable', false ) ) {
		return null;
	}
	$number = ajs_canvas_sanitize_whatsapp_number( ajs_canvas_option( 'whatsapp_number', '' ) );
	if ( '' === $number ) {
		return null;
	}

	$url     = 'https://wa.me/' . $number;
	$message = trim( (string) ajs_canvas_option( 'whatsapp_message', '' ) );
	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}

	return array(
		'url'    => $url,
		'label'  => trim( (string) ajs_canvas_option( 'whatsapp_label', __( 'Chat with us', 'ajs-canvas' ) ) ),
		'mobile' => (bool) ajs_canvas_option( 'whatsapp_mobile', true ),
	);
}

/**
 * Print the buttons.
 */
function ajs_canvas_floating_buttons() {
	if ( ! ajs_canvas_floating_buttons_allowed() ) {
		return;
	}

	$top = (bool) ajs_canvas_option( 'back_to_top', true );
	$wa  = ajs_canvas_whatsapp_settings();
	if ( ! $top && ! $wa ) {
		return;
	}
	?>
	<div class="ajs-float">
		<?php if ( $wa ) : ?>
			<a class="ajs-float__btn ajs-float__wa<?php echo $wa['mobile'] ? '' : ' ajs-float__wa--desktop'; ?>" href="<?php echo esc_url( $wa['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $wa['label'] ? $wa['label'] : __( 'Chat on WhatsApp', 'ajs-canvas' ) ); ?>">
				<svg viewBox="0 0 32 32" width="28" height="28" aria-hidden="true" focusable="false"><path fill="currentColor" d="M16.04 3C9.4 3 4 8.38 4 15c0 2.12.56 4.19 1.62 6.01L4 29l8.2-1.6A12.07 12.07 0 0 0 16.04 27C22.68 27 28 21.62 28 15S22.68 3 16.04 3Zm0 21.9c-1.86 0-3.68-.5-5.27-1.45l-.38-.22-4.87.95.97-4.73-.25-.4A9.8 9.8 0 0 1 6.18 15c0-5.43 4.42-9.85 9.86-9.85 5.43 0 9.78 4.42 9.78 9.85 0 5.44-4.35 9.9-9.78 9.9Zm5.4-7.37c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.64-2.05-.17-.3-.02-.46.13-.6.13-.14.3-.35.44-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.6-.92-2.2-.24-.57-.48-.5-.67-.5h-.57c-.2 0-.52.08-.79.37-.27.3-1.04 1.01-1.04 2.47s1.06 2.87 1.21 3.07c.15.2 2.09 3.2 5.07 4.48.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.75-.72 2-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35Z"/></svg>
				<?php if ( $wa['label'] ) : ?>
					<span class="ajs-float__label"><?php echo esc_html( $wa['label'] ); ?></span>
				<?php endif; ?>
			</a>
		<?php endif; ?>
		<?php if ( $top ) : ?>
			<button type="button" class="ajs-float__btn ajs-float__top" aria-label="<?php esc_attr_e( 'Back to top', 'ajs-canvas' ); ?>" hidden>
				<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 15l6-6 6 6"/></svg>
			</button>
		<?php endif; ?>
	</div>
	<?php
}
add_action( 'wp_footer', 'ajs_canvas_floating_buttons', 5 ); // Before footer scripts (priority 20).

/**
 * Styles and the back-to-top script, attached to the theme's own assets.
 */
function ajs_canvas_floating_buttons_assets() {
	if ( ! ajs_canvas_floating_buttons_allowed() ) {
		return;
	}
	$top = (bool) ajs_canvas_option( 'back_to_top', true );
	if ( ! $top && ! ajs_canvas_whatsapp_settings() ) {
		return;
	}

	$css = '
.ajs-float{position:fixed;right:20px;bottom:20px;z-index:9990;display:flex;flex-direction:column;align-items:flex-end;gap:12px;pointer-events:none}
.ajs-float__btn{pointer-events:auto;display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:999px;cursor:pointer;text-decoration:none;box-shadow:0 6px 18px rgba(0,0,0,.18);transition:transform .2s ease,opacity .2s ease,background-color .2s ease}
.ajs-float__btn:hover{transform:translateY(-2px)}
.ajs-float__btn:focus-visible{outline:3px solid rgba(0,0,0,.35);outline-offset:3px}
.ajs-float__wa{min-width:56px;height:56px;padding:0 14px;gap:8px;background:#25d366;color:#fff}
.ajs-float__wa:hover,.ajs-float__wa:focus{background:#1ebe5b;color:#fff}
.ajs-float__label{font-size:15px;font-weight:600;line-height:1;padding-right:4px;white-space:nowrap}
.ajs-float__top{width:46px;height:46px;padding:0;background:var(--ajs-canvas-btn-bg,var(--ajs-canvas-primary,#0084d6));color:var(--ajs-canvas-btn-text,#fff);opacity:0;transform:translateY(10px)}
.ajs-float__top:hover,.ajs-float__top:focus{background:var(--ajs-canvas-btn-hover-bg,var(--ajs-canvas-primary-dark,#0075be));color:var(--ajs-canvas-btn-text,#fff)}
.ajs-float__top.is-visible{opacity:1;transform:none}
.ajs-float__top[hidden]{display:none}
@media (max-width:767px){
.ajs-float{right:14px;bottom:14px}
.ajs-float__wa{width:52px;min-width:0;height:52px;padding:0}
.ajs-float__label{display:none}
.ajs-float__wa--desktop{display:none}
.ajs-float__top{width:42px;height:42px}
}
@media (prefers-reduced-motion:reduce){.ajs-float__btn{transition:none}}
';
	wp_add_inline_style( 'ajs-canvas', $css );

	if ( $top ) {
		$js = '(function(){function init(){var b=document.querySelector(".ajs-float__top");if(!b)return;var shown=false;function u(){var s=window.pageYOffset>400;if(s===shown)return;shown=s;if(s){b.hidden=false;requestAnimationFrame(function(){b.classList.add("is-visible");});}else{b.classList.remove("is-visible");setTimeout(function(){if(!shown)b.hidden=true;},200);}}window.addEventListener("scroll",u,{passive:true});u();b.addEventListener("click",function(){var r=window.matchMedia&&window.matchMedia("(prefers-reduced-motion: reduce)").matches;window.scrollTo({top:0,behavior:r?"auto":"smooth"});});}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",init);}else{init();}})();';
		wp_add_inline_script( 'ajs-canvas', $js );
	}
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_floating_buttons_assets', 30 );

/**
 * Customizer: AJS Canvas Options → Floating Buttons.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function ajs_canvas_floating_buttons_customize( $wp_customize ) {
	if ( ! $wp_customize->get_panel( 'ajs_canvas_options' ) ) {
		return;
	}

	$wp_customize->add_section(
		'ajs_canvas_floating',
		array(
			'title'       => __( 'Floating Buttons', 'ajs-canvas' ),
			'description' => __( 'Buttons fixed to the bottom-right corner of every page.', 'ajs-canvas' ),
			'panel'       => 'ajs_canvas_options',
			'priority'    => 200,
		)
	);

	$fields = array(
		'back_to_top'      => array(
			'label'    => __( 'Show "Back to top" button', 'ajs-canvas' ),
			'type'     => 'checkbox',
			'default'  => true,
			'sanitize' => 'wp_validate_boolean',
		),
		'whatsapp_enable'  => array(
			'label'    => __( 'Show WhatsApp button', 'ajs-canvas' ),
			'type'     => 'checkbox',
			'default'  => false,
			'sanitize' => 'wp_validate_boolean',
		),
		'whatsapp_number'  => array(
			'label'       => __( 'WhatsApp number', 'ajs-canvas' ),
			'description' => __( 'Include the country code, e.g. 919876543210 for India. Spaces, "+" and dashes are removed automatically.', 'ajs-canvas' ),
			'type'        => 'tel',
			'default'     => '',
			'sanitize'    => 'ajs_canvas_sanitize_whatsapp_number',
		),
		'whatsapp_message' => array(
			'label'       => __( 'Pre-filled message (optional)', 'ajs-canvas' ),
			'description' => __( 'Text that appears in the chat box when the visitor opens WhatsApp.', 'ajs-canvas' ),
			'type'        => 'textarea',
			'default'     => '',
			'sanitize'    => 'sanitize_textarea_field',
		),
		'whatsapp_label'   => array(
			'label'       => __( 'Button text (optional)', 'ajs-canvas' ),
			'description' => __( 'Shown next to the icon on desktop. Leave empty for an icon-only button.', 'ajs-canvas' ),
			'type'        => 'text',
			'default'     => __( 'Chat with us', 'ajs-canvas' ),
			'sanitize'    => 'sanitize_text_field',
		),
		'whatsapp_mobile'  => array(
			'label'    => __( 'Show WhatsApp button on mobile', 'ajs-canvas' ),
			'type'     => 'checkbox',
			'default'  => true,
			'sanitize' => 'wp_validate_boolean',
		),
	);

	$priority = 10;
	foreach ( $fields as $key => $field ) {
		$id = 'ajs_canvas_' . $key;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $field['sanitize'],
			)
		);
		$control = array(
			'label'    => $field['label'],
			'section'  => 'ajs_canvas_floating',
			'type'     => $field['type'],
			'priority' => $priority,
		);
		if ( ! empty( $field['description'] ) ) {
			$control['description'] = $field['description'];
		}
		if ( 0 === strpos( $key, 'whatsapp_' ) && 'whatsapp_enable' !== $key ) {
			$control['active_callback'] = static function () {
				return (bool) ajs_canvas_option( 'whatsapp_enable', false );
			};
		}
		if ( 'tel' === $field['type'] ) {
			$control['type']        = 'text';
			$control['input_attrs'] = array(
				'inputmode'   => 'tel',
				'placeholder' => '919876543210',
			);
		}
		$wp_customize->add_control( $id, $control );
		$priority += 10;
	}
}
add_action( 'customize_register', 'ajs_canvas_floating_buttons_customize', 20 );
