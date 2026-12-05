<?php
/**
 * SEO back-end: editor meta box, admin report page, dashboard widget,
 * post-list column and the analysis AJAX endpoint.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Nonce action shared by the meta box and AJAX.
 */
const AJS_CANVAS_SEO_NONCE = 'ajs_canvas_seo';

/**
 * Register the SEO meta box for every supported post type.
 *
 * @return void
 */
function ajs_canvas_seo_add_meta_box() {
	foreach ( Ajs_Canvas_SEO_Analyzer::post_types() as $type ) {
		add_meta_box(
			'ajs-canvas-seo',
			__( 'SEO', 'ajs-canvas' ),
			'ajs_canvas_seo_meta_box',
			$type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'ajs_canvas_seo_add_meta_box' );

/**
 * Render the SEO meta box.
 *
 * @param WP_Post $post Post object.
 * @return void
 */
function ajs_canvas_seo_meta_box( $post ) {
	wp_nonce_field( 'ajs_canvas_seo_meta', 'ajs_canvas_seo_nonce' );

	$keyword   = (string) get_post_meta( $post->ID, Ajs_Canvas_SEO_Analyzer::META_KEYWORD, true );
	$title     = (string) get_post_meta( $post->ID, Ajs_Canvas_SEO_Analyzer::META_TITLE, true );
	$desc      = (string) get_post_meta( $post->ID, Ajs_Canvas_SEO_Analyzer::META_DESCRIPTION, true );
	$robots    = (string) get_post_meta( $post->ID, Ajs_Canvas_SEO_Analyzer::META_ROBOTS, true );
	$canonical = (string) get_post_meta( $post->ID, Ajs_Canvas_SEO_Analyzer::META_CANONICAL, true );

	if ( '' === $robots ) {
		$robots = 'default';
	}

	if ( ajs_canvas_seo_plugin_active() ) {
		echo '<p class="ajs-seo-note">' . esc_html__( 'A dedicated SEO plugin is active — the theme will not print its own tags, but you can still run the content analysis below.', 'ajs-canvas' ) . '</p>';
	}

	$has_builder = function_exists( 'ajs_canvas_has_builder_content' ) && ajs_canvas_has_builder_content( $post->ID );
	?>
	<div class="ajs-seo" data-post="<?php echo esc_attr( $post->ID ); ?>">
		<?php if ( $has_builder ) : ?>
			<p class="ajs-seo-note"><?php esc_html_e( 'This page is built with the Visual Page Builder — the analysis reads the designed content.', 'ajs-canvas' ); ?></p>
		<?php endif; ?>

		<div class="ajs-seo-fields" id="ajs-seo-fields">
			<p>
				<label for="ajs-seo-keyword"><strong><?php esc_html_e( 'Focus keyword', 'ajs-canvas' ); ?></strong></label>
				<input type="text" id="ajs-seo-keyword" name="<?php echo esc_attr( Ajs_Canvas_SEO_Analyzer::META_KEYWORD ); ?>" value="<?php echo esc_attr( $keyword ); ?>" class="widefat" placeholder="<?php esc_attr_e( 'e.g. cordless drill', 'ajs-canvas' ); ?>" />
			</p>
			<p>
				<label for="ajs-seo-title"><strong><?php esc_html_e( 'SEO title', 'ajs-canvas' ); ?></strong></label>
				<input type="text" id="ajs-seo-title" name="<?php echo esc_attr( Ajs_Canvas_SEO_Analyzer::META_TITLE ); ?>" value="<?php echo esc_attr( $title ); ?>" class="widefat" placeholder="<?php echo esc_attr( get_the_title( $post ) ); ?>" />
			</p>
			<p>
				<label for="ajs-seo-desc"><strong><?php esc_html_e( 'Meta description', 'ajs-canvas' ); ?></strong></label>
				<textarea id="ajs-seo-desc" name="<?php echo esc_attr( Ajs_Canvas_SEO_Analyzer::META_DESCRIPTION ); ?>" rows="3" class="widefat" placeholder="<?php esc_attr_e( 'A short summary shown in search results.', 'ajs-canvas' ); ?>"><?php echo esc_textarea( $desc ); ?></textarea>
			</p>
			<p class="ajs-seo-fields__row">
				<label for="ajs-seo-robots"><strong><?php esc_html_e( 'Search engines', 'ajs-canvas' ); ?></strong></label>
				<select id="ajs-seo-robots" name="<?php echo esc_attr( Ajs_Canvas_SEO_Analyzer::META_ROBOTS ); ?>">
					<option value="default" <?php selected( $robots, 'default' ); ?>><?php esc_html_e( 'Default', 'ajs-canvas' ); ?></option>
					<option value="index" <?php selected( $robots, 'index' ); ?>><?php esc_html_e( 'Index', 'ajs-canvas' ); ?></option>
					<option value="noindex" <?php selected( $robots, 'noindex' ); ?>><?php esc_html_e( 'No index', 'ajs-canvas' ); ?></option>
				</select>
			</p>
			<p>
				<label for="ajs-seo-canonical"><strong><?php esc_html_e( 'Canonical URL', 'ajs-canvas' ); ?></strong></label>
				<input type="url" id="ajs-seo-canonical" name="<?php echo esc_attr( Ajs_Canvas_SEO_Analyzer::META_CANONICAL ); ?>" value="<?php echo esc_attr( $canonical ); ?>" class="widefat" placeholder="<?php esc_attr_e( 'Optional', 'ajs-canvas' ); ?>" />
			</p>
		</div>

		<div class="ajs-seo-snippet" aria-hidden="true">
			<div class="ajs-seo-snippet__url"><?php echo esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ); ?></div>
			<div class="ajs-seo-snippet__title" id="ajs-seo-snippet-title"><?php echo esc_html( $title ? $title : get_the_title( $post ) ); ?></div>
			<div class="ajs-seo-snippet__desc" id="ajs-seo-snippet-desc"><?php echo esc_html( $desc ? Ajs_Canvas_SEO_Analyzer::trim_words( $desc, 25 ) : __( 'Your meta description will appear here.', 'ajs-canvas' ) ); ?></div>
		</div>

		<?php ajs_canvas_seo_render_analysis( $post->ID ); ?>
	</div>
	<?php
}

/**
 * Render the analysis panel (score + checks).
 *
 * @param int $post_id Post ID.
 * @return void
 */
function ajs_canvas_seo_render_analysis( $post_id ) {
	$result  = Ajs_Canvas_SEO_Analyzer::get_stored( $post_id );
	$score   = is_array( $result ) ? (int) $result['score'] : null;
	$words   = is_array( $result ) ? (int) $result['words'] : 0;
	$checks  = is_array( $result ) && ! empty( $result['checks'] ) ? $result['checks'] : array();

	if ( null === $score ) {
		$score = Ajs_Canvas_SEO_Analyzer::get_score( $post_id );
	}

	/* translators: %s: word count. */
	$words_label = sprintf(
		/* translators: %s: word count. */
		_n( '%s word', '%s words', $words, 'ajs-canvas' ),
		number_format_i18n( $words )
	);
	?>
	<div class="ajs-seo-panel" id="ajs-seo-analysis" data-post="<?php echo esc_attr( $post_id ); ?>"<?php echo ( null === $score ) ? ' data-empty="1"' : ''; ?>>
		<div class="ajs-seo-panel__head">
			<div class="ajs-seo-gauge <?php echo null === $score ? 'is-none' : esc_attr( Ajs_Canvas_SEO_Analyzer::score_class( $score ) ); ?>">
				<span class="ajs-seo-gauge__num"><?php echo null === $score ? '—' : esc_html( $score ); ?></span>
			</div>
			<div class="ajs-seo-panel__meta">
				<strong class="ajs-seo-gauge__label"><?php echo null === $score ? esc_html__( 'Not analysed', 'ajs-canvas' ) : esc_html( Ajs_Canvas_SEO_Analyzer::score_label( $score ) ); ?></strong>
				<span class="ajs-seo-words"><?php echo esc_html( $words_label ); ?></span>
			</div>
			<button type="button" class="button" id="ajs-seo-recheck"><?php esc_html_e( 'Re-run analysis', 'ajs-canvas' ); ?></button>
		</div>
		<ul class="ajs-seo-checks">
			<?php
			if ( ! $checks ) {
				echo '<li class="ajs-seo-check is-info">' . esc_html__( 'Add a focus keyword and run the analysis.', 'ajs-canvas' ) . '</li>';
			}
			foreach ( $checks as $check ) {
				ajs_canvas_seo_check_row( $check );
			}
			?>
		</ul>
	</div>
	<?php
}

/**
 * Output a single check row.
 *
 * @param array $check Check data.
 * @return void
 */
function ajs_canvas_seo_check_row( $check ) {
	$status = isset( $check['status'] ) ? $check['status'] : 'bad';
	$applicable = ! empty( $check['applicable'] );
	if ( ! $applicable ) {
		$status = 'info';
	}
	$icons = array(
		'good' => '✓',
		'ok'   => '!',
		'bad'  => '✕',
		'info' => 'i',
	);
	$icon = isset( $icons[ $status ] ) ? $icons[ $status ] : 'i';
	?>
	<li class="ajs-seo-check is-<?php echo esc_attr( $status ); ?>">
		<span class="ajs-seo-check__icon" aria-hidden="true"><?php echo esc_html( $icon ); ?></span>
		<span class="ajs-seo-check__label"><?php echo esc_html( isset( $check['label'] ) ? $check['label'] : '' ); ?></span>
		<?php if ( ! empty( $check['note'] ) ) : ?>
			<span class="ajs-seo-check__note"><?php echo esc_html( $check['note'] ); ?></span>
		<?php endif; ?>
	</li>
	<?php
}

/**
 * Persist the meta box fields and refresh the analysis.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function ajs_canvas_seo_save_post( $post_id ) {
	if ( ! isset( $_POST['ajs_canvas_seo_nonce'] ) ) {
		return;
	}
	$nonce = sanitize_text_field( wp_unslash( $_POST['ajs_canvas_seo_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'ajs_canvas_seo_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! in_array( get_post_type( $post_id ), Ajs_Canvas_SEO_Analyzer::post_types(), true ) ) {
		return;
	}

	$text_fields = array(
		Ajs_Canvas_SEO_Analyzer::META_KEYWORD  => 'sanitize_text_field',
		Ajs_Canvas_SEO_Analyzer::META_TITLE    => 'sanitize_text_field',
		Ajs_Canvas_SEO_Analyzer::META_CANONICAL => 'esc_url_raw',
	);
	foreach ( $text_fields as $key => $callback ) {
		if ( isset( $_POST[ $key ] ) ) {
			$value = call_user_func( $callback, wp_unslash( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}

	if ( isset( $_POST[ Ajs_Canvas_SEO_Analyzer::META_DESCRIPTION ] ) ) {
		$desc = sanitize_textarea_field( wp_unslash( $_POST[ Ajs_Canvas_SEO_Analyzer::META_DESCRIPTION ] ) );
		if ( '' === $desc ) {
			delete_post_meta( $post_id, Ajs_Canvas_SEO_Analyzer::META_DESCRIPTION );
		} else {
			update_post_meta( $post_id, Ajs_Canvas_SEO_Analyzer::META_DESCRIPTION, $desc );
		}
	}

	if ( isset( $_POST[ Ajs_Canvas_SEO_Analyzer::META_ROBOTS ] ) ) {
		$robots = sanitize_key( wp_unslash( $_POST[ Ajs_Canvas_SEO_Analyzer::META_ROBOTS ] ) );
		if ( in_array( $robots, array( 'index', 'noindex' ), true ) ) {
			update_post_meta( $post_id, Ajs_Canvas_SEO_Analyzer::META_ROBOTS, $robots );
		} else {
			delete_post_meta( $post_id, Ajs_Canvas_SEO_Analyzer::META_ROBOTS );
		}
	}

	Ajs_Canvas_SEO_Analyzer::store( $post_id );
}
add_action( 'save_post', 'ajs_canvas_seo_save_post' );

/**
 * Add an SEO column to the enabled post types.
 *
 * @param array $columns Columns.
 * @return array
 */
function ajs_canvas_seo_add_column( $columns ) {
	$columns['ajs_seo'] = __( 'SEO', 'ajs-canvas' );
	return $columns;
}

/**
 * Render the SEO column.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 * @return void
 */
function ajs_canvas_seo_column( $column, $post_id ) {
	if ( 'ajs_seo' !== $column ) {
		return;
	}
	$score = Ajs_Canvas_SEO_Analyzer::get_score( $post_id );
	if ( null === $score ) {
		echo '<span class="ajs-seo-pill is-none" title="' . esc_attr__( 'Not analysed', 'ajs-canvas' ) . '">—</span>';
		return;
	}
	printf(
		'<span class="ajs-seo-pill %1$s" title="%2$s">%3$s</span>',
		esc_attr( Ajs_Canvas_SEO_Analyzer::score_class( $score ) ),
		esc_attr( Ajs_Canvas_SEO_Analyzer::score_label( $score ) ),
		esc_html( $score )
	);
}

/**
 * Wire the column for each supported post type.
 *
 * @return void
 */
function ajs_canvas_seo_columns_init() {
	foreach ( Ajs_Canvas_SEO_Analyzer::post_types() as $type ) {
		add_filter( "manage_{$type}_posts_columns", 'ajs_canvas_seo_add_column' );
		add_action( "manage_{$type}_posts_custom_column", 'ajs_canvas_seo_column', 10, 2 );
	}
}
add_action( 'admin_init', 'ajs_canvas_seo_columns_init' );

/**
 * Render the SEO Report tab content (page chrome is provided by inc/admin.php).
 *
 * @return void
 */
function ajs_canvas_seo_report_content() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$types   = Ajs_Canvas_SEO_Analyzer::post_types();

	$summary = ajs_canvas_seo_overview();

	$selected_type = isset( $_GET['pt'] ) ? sanitize_key( wp_unslash( $_GET['pt'] ) ) : '';
	if ( ! in_array( $selected_type, $types, true ) ) {
		$selected_type = '';
	}
	$sort   = isset( $_GET['sort'] ) ? sanitize_key( wp_unslash( $_GET['sort'] ) ) : 'new';
	$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

	$query = ajs_canvas_seo_report_query( $selected_type, $sort, $search );
	?>
	<div class="ajs-seo-wrap">
		<div class="ajs-seo-cards">
			<div class="ajs-seo-card">
				<span class="ajs-seo-card__value"><?php echo esc_html( $summary['average'] ); ?></span>
				<span class="ajs-seo-card__label"><?php esc_html_e( 'Average score', 'ajs-canvas' ); ?></span>
			</div>
			<div class="ajs-seo-card">
				<span class="ajs-seo-card__value"><?php echo esc_html( $summary['analysed'] ); ?><small>/<?php echo esc_html( $summary['total'] ); ?></small></span>
				<span class="ajs-seo-card__label"><?php esc_html_e( 'Pages analysed', 'ajs-canvas' ); ?></span>
			</div>
			<div class="ajs-seo-card is-good">
				<span class="ajs-seo-card__value"><?php echo esc_html( $summary['good'] ); ?></span>
				<span class="ajs-seo-card__label"><?php esc_html_e( 'Good', 'ajs-canvas' ); ?></span>
			</div>
			<div class="ajs-seo-card is-ok">
				<span class="ajs-seo-card__value"><?php echo esc_html( $summary['ok'] ); ?></span>
				<span class="ajs-seo-card__label"><?php esc_html_e( 'Needs work', 'ajs-canvas' ); ?></span>
			</div>
			<div class="ajs-seo-card is-bad">
				<span class="ajs-seo-card__value"><?php echo esc_html( $summary['bad'] ); ?></span>
				<span class="ajs-seo-card__label"><?php esc_html_e( 'Poor', 'ajs-canvas' ); ?></span>
			</div>
		</div>

		<div class="ajs-seo-toolbar">
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
				<input type="hidden" name="page" value="ajs-canvas-seo" />
				<select name="pt">
					<option value=""><?php esc_html_e( 'All content', 'ajs-canvas' ); ?></option>
					<?php foreach ( $types as $type ) : ?>
						<?php $object = get_post_type_object( $type ); ?>
						<option value="<?php echo esc_attr( $type ); ?>" <?php selected( $selected_type, $type ); ?>>
							<?php echo esc_html( $object ? $object->labels->name : $type ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<select name="sort">
					<option value="new" <?php selected( $sort, 'new' ); ?>><?php esc_html_e( 'Newest', 'ajs-canvas' ); ?></option>
					<option value="low" <?php selected( $sort, 'low' ); ?>><?php esc_html_e( 'Score: low to high', 'ajs-canvas' ); ?></option>
					<option value="high" <?php selected( $sort, 'high' ); ?>><?php esc_html_e( 'Score: high to low', 'ajs-canvas' ); ?></option>
				</select>
				<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search…', 'ajs-canvas' ); ?>" />
				<button class="button"><?php esc_html_e( 'Filter', 'ajs-canvas' ); ?></button>
			</form>
			<div class="ajs-seo-toolbar__actions">
				<span class="ajs-seo-progress" id="ajs-seo-progress" hidden><span class="ajs-seo-progress__bar"></span><span class="ajs-seo-progress__text"></span></span>
				<button type="button" class="button button-primary" id="ajs-seo-scan-all"><?php esc_html_e( 'Scan all content', 'ajs-canvas' ); ?></button>
			</div>
		</div>

		<table class="widefat striped ajs-seo-table" id="ajs-seo-report">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Title', 'ajs-canvas' ); ?></th>
					<th><?php esc_html_e( 'Type', 'ajs-canvas' ); ?></th>
					<th><?php esc_html_e( 'Focus keyword', 'ajs-canvas' ); ?></th>
					<th><?php esc_html_e( 'Words', 'ajs-canvas' ); ?></th>
					<th><?php esc_html_e( 'SEO', 'ajs-canvas' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'ajs-canvas' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! $query->have_posts() ) : ?>
					<tr><td colspan="6"><?php esc_html_e( 'No content found.', 'ajs-canvas' ); ?></td></tr>
				<?php endif; ?>
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					$post_id = get_the_ID();
					$score   = Ajs_Canvas_SEO_Analyzer::get_score( $post_id );
					$stored  = Ajs_Canvas_SEO_Analyzer::get_stored( $post_id );
					$words   = ( is_array( $stored ) && isset( $stored['words'] ) ) ? (int) $stored['words'] : 0;
					$keyword = (string) get_post_meta( $post_id, Ajs_Canvas_SEO_Analyzer::META_KEYWORD, true );
					$object  = get_post_type_object( get_post_type( $post_id ) );
					?>
					<tr data-id="<?php echo esc_attr( $post_id ); ?>">
						<td class="ajs-seo-table__title">
							<a href="<?php echo esc_url( get_edit_post_link( $post_id ) ); ?>"><?php echo esc_html( get_the_title() ? get_the_title() : __( '(no title)', 'ajs-canvas' ) ); ?></a>
							<div class="row-actions"><a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View', 'ajs-canvas' ); ?></a></div>
						</td>
						<td><?php echo esc_html( $object ? $object->labels->singular_name : get_post_type( $post_id ) ); ?></td>
						<td class="ajs-seo-table__keyword"><?php echo '' !== $keyword ? esc_html( $keyword ) : '<span class="ajs-seo-muted">—</span>'; ?></td>
						<td class="ajs-seo-table__words"><?php echo esc_html( $words ? number_format_i18n( $words ) : '—' ); ?></td>
						<td class="ajs-seo-table__score">
							<?php if ( null === $score ) : ?>
								<span class="ajs-seo-pill is-none">—</span>
							<?php else : ?>
								<span class="ajs-seo-pill <?php echo esc_attr( Ajs_Canvas_SEO_Analyzer::score_class( $score ) ); ?>" title="<?php echo esc_attr( Ajs_Canvas_SEO_Analyzer::score_label( $score ) ); ?>"><?php echo esc_html( $score ); ?></span>
							<?php endif; ?>
						</td>
						<td><button type="button" class="button button-small ajs-seo-row-scan" data-id="<?php echo esc_attr( $post_id ); ?>"><?php esc_html_e( 'Analyse', 'ajs-canvas' ); ?></button></td>
					</tr>
				<?php endwhile; ?>
			</tbody>
		</table>

		<?php
		$pagination = paginate_links(
			array(
				'base'      => add_query_arg( 'paged', '%#%' ),
				'format'    => '',
				'total'     => (int) $query->max_num_pages,
				'current'   => max( 1, (int) get_query_var( 'paged' ) ),
				'prev_text' => esc_html__( 'Previous', 'ajs-canvas' ),
				'next_text' => esc_html__( 'Next', 'ajs-canvas' ),
				'type'      => 'plain',
			)
		);
		if ( $pagination ) {
			echo '<div class="tablenav"><div class="tablenav-pages">' . wp_kses_post( $pagination ) . '</div></div>';
		}
		wp_reset_postdata();
		?>
	</div>
	<?php
}

/**
 * Render the SEO Settings tab content (page chrome is provided by inc/admin.php).
 *
 * @return void
 */
function ajs_canvas_seo_settings_content() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$options = ajs_canvas_seo_options();
	?>
	<div class="ajs-seo-wrap">
		<form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=ajs-canvas-seo-settings' ) ); ?>">
			<?php wp_nonce_field( 'ajs_canvas_seo_options', 'ajs_canvas_seo_options_nonce' ); ?>
			<h2 class="ajs-canvas-options__title"><?php esc_html_e( 'Meta title', 'ajs-canvas' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ajs-seo-home-title"><?php esc_html_e( 'Home page title', 'ajs-canvas' ); ?></label></th>
					<td>
						<input type="text" id="ajs-seo-home-title" name="home_title" value="<?php echo esc_attr( $options['home_title'] ); ?>" class="large-text" maxlength="200" placeholder="<?php echo esc_attr( trim( get_bloginfo( 'name' ) . ' ' . $options['title_sep'] . ' ' . get_bloginfo( 'description' ), ' ' . $options['title_sep'] ) ); ?>" />
						<p class="description"><?php esc_html_e( 'The title search engines show for your home page (aim for 50–60 characters). Leave empty to use “Site name – Tagline”.', 'ajs-canvas' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs-seo-title-pattern"><?php esc_html_e( 'Title pattern', 'ajs-canvas' ); ?></label></th>
					<td>
						<input type="text" id="ajs-seo-title-pattern" name="title_pattern" value="<?php echo esc_attr( $options['title_pattern'] ); ?>" class="regular-text code" placeholder="%title% %sep% %site%" />
						<p class="description">
							<?php esc_html_e( 'Used for every other page unless it has its own SEO title. Variables:', 'ajs-canvas' ); ?>
							<code>%title%</code> <code>%site%</code> <code>%sep%</code> <code>%tagline%</code> <code>%page%</code>
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Title separator', 'ajs-canvas' ); ?></th>
					<td>
						<?php foreach ( ajs_canvas_seo_title_separators() as $sep ) : ?>
							<label style="margin-right:14px"><input type="radio" name="title_sep" value="<?php echo esc_attr( $sep ); ?>" <?php checked( $options['title_sep'], $sep ); ?> /> <code style="font-size:14px"><?php echo esc_html( $sep ); ?></code></label>
						<?php endforeach; ?>
					</td>
				</tr>
			</table>

			<h2 class="ajs-canvas-options__title"><?php esc_html_e( 'Meta description & tags', 'ajs-canvas' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Meta tags', 'ajs-canvas' ); ?></th>
					<td>
						<label><input type="checkbox" name="enable_description" value="1" <?php checked( ! empty( $options['enable_description'] ) ); ?> /> <?php esc_html_e( 'Output meta description', 'ajs-canvas' ); ?></label><br />
						<label><input type="checkbox" name="enable_og" value="1" <?php checked( ! empty( $options['enable_og'] ) ); ?> /> <?php esc_html_e( 'Output Open Graph / Twitter cards', 'ajs-canvas' ); ?></label><br />
						<label><input type="checkbox" name="enable_schema" value="1" <?php checked( ! empty( $options['enable_schema'] ) ); ?> /> <?php esc_html_e( 'Output schema.org structured data', 'ajs-canvas' ); ?></label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs-seo-twitter"><?php esc_html_e( 'Twitter / X handle', 'ajs-canvas' ); ?></label></th>
					<td><input type="text" id="ajs-seo-twitter" name="twitter_site" value="<?php echo esc_attr( $options['twitter_site'] ); ?>" class="regular-text" placeholder="@site" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs-seo-org"><?php esc_html_e( 'Organisation name', 'ajs-canvas' ); ?></label></th>
					<td><input type="text" id="ajs-seo-org" name="org_name" value="<?php echo esc_attr( $options['org_name'] ); ?>" class="regular-text" placeholder="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs-seo-logo"><?php esc_html_e( 'Logo URL', 'ajs-canvas' ); ?></label></th>
					<td><input type="url" id="ajs-seo-logo" name="org_logo" value="<?php echo esc_attr( $options['org_logo'] ); ?>" class="regular-text" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs-seo-image"><?php esc_html_e( 'Default share image', 'ajs-canvas' ); ?></label></th>
					<td><input type="url" id="ajs-seo-image" name="default_image" value="<?php echo esc_attr( $options['default_image'] ); ?>" class="regular-text" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs-seo-socials"><?php esc_html_e( 'Social profiles', 'ajs-canvas' ); ?></label></th>
					<td><textarea id="ajs-seo-socials" name="social_profiles" rows="3" class="large-text code" placeholder="https://facebook.com/...&#10;https://x.com/..."><?php echo esc_textarea( $options['social_profiles'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'No-index archives', 'ajs-canvas' ); ?></th>
					<td>
						<label><input type="checkbox" name="noindex_search" value="1" <?php checked( ! empty( $options['noindex_search'] ) ); ?> /> <?php esc_html_e( 'Search results', 'ajs-canvas' ); ?></label><br />
						<label><input type="checkbox" name="noindex_author" value="1" <?php checked( ! empty( $options['noindex_author'] ) ); ?> /> <?php esc_html_e( 'Author archives', 'ajs-canvas' ); ?></label><br />
						<label><input type="checkbox" name="noindex_date" value="1" <?php checked( ! empty( $options['noindex_date'] ) ); ?> /> <?php esc_html_e( 'Date archives', 'ajs-canvas' ); ?></label>
					</td>
				</tr>
			</table>
			<p><button type="submit" class="button button-primary"><?php esc_html_e( 'Save settings', 'ajs-canvas' ); ?></button></p>
		</form>
	</div>
	<?php
}

/**
 * Title separators offered on the SEO Settings tab.
 *
 * @return string[]
 */
function ajs_canvas_seo_title_separators() {
	return array( '–', '—', '-', '|', '·', '•', '»', '/', '~' );
}

/**
 * Build the report query.
 *
 * @param string $type   Optional post type.
 * @param string $sort   Sort key: new|low|high.
 * @param string $search Search term.
 * @return WP_Query
 */
function ajs_canvas_seo_report_query( $type, $sort, $search ) {
	$types = Ajs_Canvas_SEO_Analyzer::post_types();
	if ( $type && in_array( $type, $types, true ) ) {
		$types = array( $type );
	}

	$args = array(
		'post_type'           => $types,
		'post_status'         => array( 'publish', 'draft', 'pending', 'private' ),
		'posts_per_page'      => 20,
		'paged'               => max( 1, (int) get_query_var( 'paged' ) ),
		's'                   => $search,
		'ignore_sticky_posts' => true,
	);

	if ( in_array( $sort, array( 'low', 'high' ), true ) ) {
		$args['meta_key'] = Ajs_Canvas_SEO_Analyzer::META_SCORE;
		$args['orderby']  = 'meta_value_num';
		$args['order']    = ( 'low' === $sort ) ? 'ASC' : 'DESC';
	} else {
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
	}

	return new WP_Query( $args );
}

/**
 * Site-wide score overview.
 *
 * @return array
 */
function ajs_canvas_seo_overview() {
	global $wpdb;

	$types = Ajs_Canvas_SEO_Analyzer::post_types();
	$out   = array(
		'average'  => 0,
		'analysed' => 0,
		'total'    => 0,
		'good'     => 0,
		'ok'       => 0,
		'bad'      => 0,
	);

	foreach ( $types as $type ) {
		$counts = wp_count_posts( $type );
		foreach ( array( 'publish', 'draft', 'pending', 'private' ) as $status ) {
			$out['total'] += isset( $counts->$status ) ? (int) $counts->$status : 0;
		}
	}

	if ( $types ) {
		$in     = implode( ', ', array_fill( 0, count( $types ), '%s' ) );
		$sql    = "SELECT CAST(pm.meta_value AS UNSIGNED) FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = %s AND p.post_type IN ({$in}) AND p.post_status IN ('publish','draft','pending','private')";
		$params = array_merge( array( Ajs_Canvas_SEO_Analyzer::META_SCORE ), $types );
		$scores = $wpdb->get_col( $wpdb->prepare( $sql, $params ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared

		if ( $scores ) {
			$sum = 0;
			foreach ( $scores as $score ) {
				$score = (int) $score;
				$sum  += $score;
				if ( $score >= 80 ) {
					$out['good']++;
				} elseif ( $score >= 50 ) {
					$out['ok']++;
				} else {
					$out['bad']++;
				}
			}
			$out['analysed'] = count( $scores );
			$out['average']  = (int) round( $sum / count( $scores ) );
		}
	}

	return $out;
}

/**
 * AJAX: analyse a single post and return the fresh result.
 *
 * @return void
 */
function ajs_canvas_seo_ajax_analyze() {
	check_ajax_referer( AJS_CANVAS_SEO_NONCE, 'nonce' );

	$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0;
	if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_send_json_error( array( 'message' => __( 'You cannot edit this content.', 'ajs-canvas' ) ) );
	}

	// The editor sends the current (possibly unsaved) values for a live preview.
	$persist = ! empty( $_POST['persist'] );

	if ( $persist ) {
		$result = Ajs_Canvas_SEO_Analyzer::store( $post_id );
	} else {
		$keyword = isset( $_POST['keyword'] ) ? sanitize_text_field( wp_unslash( $_POST['keyword'] ) ) : '';
		$result  = Ajs_Canvas_SEO_Analyzer::analyze(
			$post_id,
			$keyword,
			array(
				'title'       => isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '',
				'description' => isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '',
			)
		);
	}

	$word_count = (int) $result['words'];

	/* translators: %s: word count. */
	$words_label = _n( '%s word', '%s words', $word_count, 'ajs-canvas' );
	$words_label = sprintf( $words_label, number_format_i18n( $word_count ) );

	wp_send_json_success(
		array(
			'score' => (int) $result['score'],
			'label' => Ajs_Canvas_SEO_Analyzer::score_label( (int) $result['score'] ),
			'class' => Ajs_Canvas_SEO_Analyzer::score_class( (int) $result['score'] ),
			'words' => (int) $result['words'],
			'checks' => $result['checks'],
			'wordsLabel' => $words_label,
		)
	);
}
add_action( 'wp_ajax_ajs_canvas_seo_analyze', 'ajs_canvas_seo_ajax_analyze' );

/**
 * AJAX: list the ids to scan (for the "Scan all content" button).
 *
 * @return void
 */
function ajs_canvas_seo_ajax_ids() {
	check_ajax_referer( AJS_CANVAS_SEO_NONCE, 'nonce' );
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error();
	}

	$ids = get_posts(
		array(
			'post_type'        => Ajs_Canvas_SEO_Analyzer::post_types(),
			'post_status'      => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page'   => 500,
			'fields'           => 'ids',
			'no_found_rows'    => true,
			'suppress_filters' => false,
		)
	);

	wp_send_json_success( array( 'ids' => array_map( 'intval', $ids ) ) );
}
add_action( 'wp_ajax_ajs_canvas_seo_ids', 'ajs_canvas_seo_ajax_ids' );

/**
 * Save the SEO option page settings.
 *
 * @return void
 */
function ajs_canvas_seo_save_options() {
	if ( ! isset( $_POST['ajs_canvas_seo_options_nonce'] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$nonce = sanitize_text_field( wp_unslash( $_POST['ajs_canvas_seo_options_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'ajs_canvas_seo_options' ) ) {
		return;
	}

	$options = ajs_canvas_seo_options();

	foreach ( array( 'enable_description', 'enable_og', 'enable_schema', 'noindex_search', 'noindex_author', 'noindex_date' ) as $flag ) {
		$options[ $flag ] = empty( $_POST[ $flag ] ) ? 0 : 1;
	}
	$options['home_title']    = isset( $_POST['home_title'] ) ? sanitize_text_field( wp_unslash( $_POST['home_title'] ) ) : '';
	$options['title_pattern'] = isset( $_POST['title_pattern'] ) ? sanitize_text_field( wp_unslash( $_POST['title_pattern'] ) ) : '';
	if ( '' === $options['title_pattern'] ) {
		$options['title_pattern'] = '%title% %sep% %site%';
	}
	$sep                  = isset( $_POST['title_sep'] ) ? sanitize_text_field( wp_unslash( $_POST['title_sep'] ) ) : '';
	$options['title_sep'] = in_array( $sep, ajs_canvas_seo_title_separators(), true ) ? $sep : '–';

	$options['twitter_site']    = isset( $_POST['twitter_site'] ) ? sanitize_text_field( wp_unslash( $_POST['twitter_site'] ) ) : '';
	$options['org_name']        = isset( $_POST['org_name'] ) ? sanitize_text_field( wp_unslash( $_POST['org_name'] ) ) : '';
	$options['org_logo']        = isset( $_POST['org_logo'] ) ? esc_url_raw( wp_unslash( $_POST['org_logo'] ) ) : '';
	$options['default_image']   = isset( $_POST['default_image'] ) ? esc_url_raw( wp_unslash( $_POST['default_image'] ) ) : '';
	$options['social_profiles'] = isset( $_POST['social_profiles'] ) ? sanitize_textarea_field( wp_unslash( $_POST['social_profiles'] ) ) : '';

	update_option( 'ajs_canvas_seo_options', $options );

	wp_safe_redirect( add_query_arg( 'updated', '1', admin_url( 'admin.php?page=ajs-canvas-seo-settings' ) ) );
	exit;
}
add_action( 'admin_init', 'ajs_canvas_seo_save_options' );

/**
 * Dashboard overview widget.
 *
 * @return void
 */
function ajs_canvas_seo_dashboard_widget() {
	$summary = ajs_canvas_seo_overview();
	$types   = Ajs_Canvas_SEO_Analyzer::post_types();

	$low = new WP_Query(
		array(
			'post_type'      => $types,
			'post_status'    => 'publish',
			'posts_per_page' => 5,
			'meta_key'       => Ajs_Canvas_SEO_Analyzer::META_SCORE,
			'orderby'        => 'meta_value_num',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
	?>
	<div class="ajs-seo-widget">
		<div class="ajs-seo-widget__summary">
			<div class="ajs-seo-gauge <?php echo esc_attr( Ajs_Canvas_SEO_Analyzer::score_class( $summary['average'] ) ); ?>">
				<span class="ajs-seo-gauge__num"><?php echo esc_html( $summary['average'] ); ?></span>
			</div>
			<p>
				<?php
				printf(
					/* translators: 1: analysed count, 2: total count. */
					esc_html__( '%1$s of %2$s items analysed.', 'ajs-canvas' ),
					esc_html( $summary['analysed'] ),
					esc_html( $summary['total'] )
				);
				?>
			</p>
		</div>
		<?php if ( $low->have_posts() ) : ?>
			<p><strong><?php esc_html_e( 'Needs attention', 'ajs-canvas' ); ?></strong></p>
			<ul class="ajs-seo-widget__list">
				<?php
				while ( $low->have_posts() ) :
					$low->the_post();
					$score = Ajs_Canvas_SEO_Analyzer::get_score( get_the_ID() );
					?>
					<li>
						<span class="ajs-seo-pill <?php echo esc_attr( Ajs_Canvas_SEO_Analyzer::score_class( (int) $score ) ); ?>"><?php echo esc_html( (int) $score ); ?></span>
						<a href="<?php echo esc_url( get_edit_post_link() ); ?>"><?php echo esc_html( get_the_title() ? get_the_title() : __( '(no title)', 'ajs-canvas' ) ); ?></a>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p class="ajs-seo-muted"><?php esc_html_e( 'Run a scan to see results here.', 'ajs-canvas' ); ?></p>
		<?php endif; ?>
		<p><a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=ajs-canvas-seo' ) ); ?>"><?php esc_html_e( 'Open SEO Report', 'ajs-canvas' ); ?></a></p>
	</div>
	<?php
}

/**
 * Register the dashboard widget.
 *
 * @return void
 */
function ajs_canvas_seo_register_dashboard_widget() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	wp_add_dashboard_widget( 'ajs_canvas_seo_widget', __( 'SEO Overview', 'ajs-canvas' ), 'ajs_canvas_seo_dashboard_widget' );
}
add_action( 'wp_dashboard_setup', 'ajs_canvas_seo_register_dashboard_widget' );

/**
 * Is the current admin screen one of ours?
 *
 * @return bool
 */
function ajs_canvas_seo_is_our_screen() {
	if ( ! empty( $_GET['page'] ) ) {
		$page = sanitize_key( wp_unslash( $_GET['page'] ) );
		if ( in_array( $page, array( 'ajs-canvas', 'ajs-canvas-seo', 'ajs-canvas-seo-settings', 'ajs-canvas-robots-sitemap' ), true ) ) {
			return true;
		}
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen ) {
		return false;
	}
	if ( 'post' === $screen->base && in_array( $screen->post_type, Ajs_Canvas_SEO_Analyzer::post_types(), true ) ) {
		return true;
	}
	return false;
}

/**
 * Enqueue back-end assets.
 *
 * @param string $hook Current admin page hook.
 * @return void
 */
function ajs_canvas_seo_admin_assets( $hook ) {
	if ( 'index.php' !== $hook && ! ajs_canvas_seo_is_our_screen() ) {
		return;
	}

	wp_enqueue_style( 'ajs-canvas-seo', AJS_CANVAS_URI . 'assets/css/admin-seo.css', array(), AJS_CANVAS_VERSION );
	wp_enqueue_script( 'ajs-canvas-seo', AJS_CANVAS_URI . 'assets/js/admin-seo.js', array(), AJS_CANVAS_VERSION, true );

	wp_localize_script(
		'ajs-canvas-seo',
		'ajsSeo',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( AJS_CANVAS_SEO_NONCE ),
			'i18n'    => array(
				'analysing'   => __( 'Analysing…', 'ajs-canvas' ),
				'notAnalysed' => __( 'Not analysed', 'ajs-canvas' ),
				'recheck'     => __( 'Re-run analysis', 'ajs-canvas' ),
				'done'        => __( 'Done', 'ajs-canvas' ),
				'good'        => __( 'Good', 'ajs-canvas' ),
				'needsWork'   => __( 'Needs work', 'ajs-canvas' ),
				'poor'        => __( 'Poor', 'ajs-canvas' ),
				'scanning'    => __( 'Scanning', 'ajs-canvas' ),
				'scanError'   => __( 'Some items could not be analysed.', 'ajs-canvas' ),
			),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'ajs_canvas_seo_admin_assets' );
