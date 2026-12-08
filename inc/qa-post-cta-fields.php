<?php
/**
 * qa-post-cta: per-post custom link override + stylesheet.
 *
 * Load from functions.php:
 *     require get_template_directory() . '/inc/qa-post-cta-fields.php';
 *
 * 1. A settings screen under Tax Q&A > CTA Settings where the headline,
 *    subline, button text and design option can be edited in one place for
 *    every Tax Q&A post. Empty fields fall back to the default copy.
 * 2. One optional field on each Tax Q&A post: "CTA custom link". Leave it
 *    empty to open the Get Started modal.
 * If the theme already uses ACF for the landing CTA link, an ACF URL
 * field named _qa_cta_custom_url can replace the meta box below.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const QA_POST_CTA_POST_TYPE = 'tax_qa';
const QA_POST_CTA_META_KEY  = '_qa_cta_custom_url';
const QA_POST_CTA_OPTION    = 'qa_post_cta_settings';

/**
 * Default copy and design. The settings screen overrides these.
 */
function qa_post_cta_defaults() {
	return array(
		'title'   => 'Your Situation Has Details a Short Answer Can’t Cover',
		'text'    => 'Share them in a free account, and a dedicated expat tax accountant will review them and handle the filing.',
		'button'  => 'Create My Free Account',
		'variant' => 'a',
	);
}

/**
 * Saved settings merged over the defaults (empty fields use the default).
 */
function qa_post_cta_settings() {
	$saved = get_option( QA_POST_CTA_OPTION, array() );
	$saved = is_array( $saved ) ? array_filter( $saved, 'strlen' ) : array();
	return array_merge( qa_post_cta_defaults(), $saved );
}

/* Settings screen: Tax Q&A > CTA Settings. */
add_action( 'admin_init', function () {
	register_setting( 'qa_post_cta', QA_POST_CTA_OPTION, array(
		'type'              => 'array',
		'sanitize_callback' => function ( $input ) {
			$input = is_array( $input ) ? $input : array();
			return array(
				'title'   => isset( $input['title'] ) ? sanitize_text_field( $input['title'] ) : '',
				'text'    => isset( $input['text'] ) ? sanitize_textarea_field( $input['text'] ) : '',
				'button'  => isset( $input['button'] ) ? sanitize_text_field( $input['button'] ) : '',
				'variant' => ( isset( $input['variant'] ) && 'b' === $input['variant'] ) ? 'b' : 'a',
			);
		},
	) );
} );

add_action( 'admin_menu', function () {
	add_submenu_page(
		'edit.php?post_type=' . QA_POST_CTA_POST_TYPE,
		'CTA Settings',
		'CTA Settings',
		'edit_others_posts',
		'qa-post-cta-settings',
		function () {
			$s = qa_post_cta_settings();
			$d = qa_post_cta_defaults();
			$n = QA_POST_CTA_OPTION;
			?>
			<div class="wrap">
				<h1>Tax Q&amp;A CTA Settings</h1>
				<p>This copy shows on every Tax Q&amp;A post. Leave a field empty to use the default.</p>
				<form method="post" action="options.php">
					<?php settings_fields( 'qa_post_cta' ); ?>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="qa-cta-title">Headline</label></th>
							<td><input type="text" id="qa-cta-title" class="large-text" name="<?php echo esc_attr( $n ); ?>[title]" value="<?php echo esc_attr( $s['title'] ); ?>" placeholder="<?php echo esc_attr( $d['title'] ); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="qa-cta-text">Subline</label></th>
							<td><textarea id="qa-cta-text" class="large-text" rows="3" name="<?php echo esc_attr( $n ); ?>[text]" placeholder="<?php echo esc_attr( $d['text'] ); ?>"><?php echo esc_textarea( $s['text'] ); ?></textarea></td>
						</tr>
						<tr>
							<th scope="row"><label for="qa-cta-button">Button Text</label></th>
							<td><input type="text" id="qa-cta-button" class="regular-text" name="<?php echo esc_attr( $n ); ?>[button]" value="<?php echo esc_attr( $s['button'] ); ?>" placeholder="<?php echo esc_attr( $d['button'] ); ?>"></td>
						</tr>
						<tr>
							<th scope="row">Design</th>
							<td>
								<label><input type="radio" name="<?php echo esc_attr( $n ); ?>[variant]" value="a" <?php checked( $s['variant'], 'a' ); ?>> Option A: Forest Card</label><br>
								<label><input type="radio" name="<?php echo esc_attr( $n ); ?>[variant]" value="b" <?php checked( $s['variant'], 'b' ); ?>> Option B: White Card With Forest Lines</label>
							</td>
						</tr>
					</table>
					<?php submit_button(); ?>
				</form>
			</div>
			<?php
		}
	);
} );

/* Register the meta field (also exposes it to the block editor). */
add_action( 'init', function () {
	register_post_meta( QA_POST_CTA_POST_TYPE, QA_POST_CTA_META_KEY, array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'esc_url_raw',
		'auth_callback'     => function () {
			return current_user_can( 'edit_posts' );
		},
	) );
} );

/* Sidebar meta box on the Tax Q&A edit screen. */
add_action( 'add_meta_boxes', function () {
	add_meta_box(
		'qa-post-cta-link',
		'CTA Custom Link',
		function ( $post ) {
			wp_nonce_field( 'qa_post_cta_save', 'qa_post_cta_nonce' );
			$value = get_post_meta( $post->ID, QA_POST_CTA_META_KEY, true );
			echo '<label for="qa-post-cta-url" style="display:block;margin-bottom:6px">Optional. Leave empty to open the Get Started modal.</label>';
			echo '<input type="url" id="qa-post-cta-url" name="qa_post_cta_url" value="' . esc_attr( $value ) . '" style="width:100%" placeholder="https://">';
		},
		QA_POST_CTA_POST_TYPE,
		'side'
	);
} );

add_action( 'save_post_' . QA_POST_CTA_POST_TYPE, function ( $post_id ) {
	if ( ! isset( $_POST['qa_post_cta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qa_post_cta_nonce'] ) ), 'qa_post_cta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$url = isset( $_POST['qa_post_cta_url'] ) ? esc_url_raw( wp_unslash( $_POST['qa_post_cta_url'] ) ) : '';
	if ( $url ) {
		update_post_meta( $post_id, QA_POST_CTA_META_KEY, $url );
	} else {
		delete_post_meta( $post_id, QA_POST_CTA_META_KEY );
	}
} );

/* Stylesheet on single Tax Q&A posts only. */
add_action( 'wp_enqueue_scripts', function () {
	if ( is_singular( QA_POST_CTA_POST_TYPE ) ) {
		wp_enqueue_style(
			'qa-post-cta',
			get_template_directory_uri() . '/assets/qa-post-cta.css',
			array(),
			'1.0.0'
		);
	}
} );
