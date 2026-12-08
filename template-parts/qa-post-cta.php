<?php
/**
 * Template part: qa-post-cta
 *
 * CTA card shown after the answer on every Tax Q&A post (post type: tax_qa).
 * Include it in the single tax_qa template, after the post content and
 * before the "Last updated" line:
 *
 *     get_template_part( 'template-parts/qa-post-cta' );
 *
 * Copy is fixed here. The button opens the existing Get Started (signup)
 * modal by default. If the post has a custom URL saved in the
 * "_qa_cta_custom_url" meta field, the button links there instead.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$qa_cta_title  = "Your Situation Has Details a Short Answer Can’t Cover";
$qa_cta_text   = 'Share them in a free account, and a dedicated expat tax accountant will review them and handle the filing.';
$qa_cta_button = 'Create My Free Account';

/**
 * Design option chosen in review: 'a' (forest card) or 'b' (white card with forest lines).
 */
$qa_cta_variant = apply_filters( 'qa_post_cta_variant', 'a' );
$qa_cta_class   = 'b' === $qa_cta_variant ? 'qa-post-cta qa-post-cta--light' : 'qa-post-cta';

$qa_cta_custom_url = get_post_meta( get_the_ID(), '_qa_cta_custom_url', true );

/**
 * Selector of the existing Get Started modal.
 * Point this at the same modal the landing page background CTA opens.
 */
$qa_cta_modal_target = apply_filters( 'qa_post_cta_modal_target', '#get-started-modal' );
?>
<aside class="<?php echo esc_attr( $qa_cta_class ); ?>" aria-labelledby="qa-post-cta-title">
	<div class="qa-post-cta__inner">
		<h2 id="qa-post-cta-title" class="qa-post-cta__title"><?php echo esc_html( $qa_cta_title ); ?></h2>
		<p class="qa-post-cta__text"><?php echo esc_html( $qa_cta_text ); ?></p>

		<?php if ( ! empty( $qa_cta_custom_url ) ) : ?>
			<a class="qa-post-cta__button" href="<?php echo esc_url( $qa_cta_custom_url ); ?>">
				<?php echo esc_html( $qa_cta_button ); ?>
			</a>
		<?php else : ?>
			<button type="button" class="qa-post-cta__button"
				data-bs-toggle="modal"
				data-bs-target="<?php echo esc_attr( $qa_cta_modal_target ); ?>">
				<?php echo esc_html( $qa_cta_button ); ?>
			</button>
		<?php endif; ?>
	</div>
</aside>
