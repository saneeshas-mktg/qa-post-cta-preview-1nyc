<?php
/**
 * qa-post-cta: per-post custom link override + stylesheet.
 *
 * Load from functions.php:
 *     require get_template_directory() . '/inc/qa-post-cta-fields.php';
 *
 * Adds one optional field to Tax Q&A posts (post type: tax_qa):
 * "CTA custom link". Leave it empty to open the Get Started modal.
 * If the theme already uses ACF for the landing CTA link, an ACF URL
 * field named _qa_cta_custom_url can replace the meta box below.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const QA_POST_CTA_POST_TYPE = 'tax_qa';
const QA_POST_CTA_META_KEY  = '_qa_cta_custom_url';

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
