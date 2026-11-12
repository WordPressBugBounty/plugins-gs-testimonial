<?php
namespace GSTM;

/**
 * Solid Testimonials - No Testimonials
 *
 * Shown when a shortcode has no testimonials to display. Admins (and the builder
 * preview) see why and what to do; visitors see a short line.
 *
 * This template can be overridden by copying it to yourtheme/solid-testimonials/partials/gs-layout-no-testimonial.php
 *
 * @package Solid_Testimonial/Templates
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$gstm_can_manage = is_preview() || current_user_can( 'publish_pages' );

if ( $gstm_can_manage ) {
	$gstm_counts           = wp_count_posts( 'gs_testimonial' );
	$gstm_has_testimonials = $gstm_counts && (int) $gstm_counts->publish > 0;
}
?>

<div class="gs-col-md-12 gstm-no-testimonials">

	<?php if ( $gstm_can_manage ) : ?>

		<div class="gstm-empty">

			<span class="gstm-empty__icon" aria-hidden="true">
				<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 9h8"/><path d="M8 13h5"/></svg>
			</span>

			<?php if ( $gstm_has_testimonials ) : ?>

				<h3 class="gstm-empty__title"><?php esc_html_e( 'No testimonials match this shortcode', 'gs-testimonial' ); ?></h3>
				<p class="gstm-empty__text"><?php esc_html_e( 'Check the Include and Exclude filters in the Query tab. Testimonials must also be published to show here.', 'gs-testimonial' ); ?></p>

			<?php else : ?>

				<h3 class="gstm-empty__title"><?php esc_html_e( 'No testimonials yet', 'gs-testimonial' ); ?></h3>
				<p class="gstm-empty__text"><?php esc_html_e( 'Add your first testimonial, or install the demo data to try every design.', 'gs-testimonial' ); ?></p>

				<div class="gstm-empty__actions">
					<a class="gstm-empty__btn gstm-empty__btn--primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=gs_testimonial' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Add New Testimonial', 'gs-testimonial' ); ?></a>
					<a class="gstm-empty__btn" href="<?php echo esc_url( admin_url( 'edit.php?post_type=gs_testimonial&page=gst-shortcodes#/demo-data' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Install Demo Data', 'gs-testimonial' ); ?></a>
				</div>

			<?php endif; ?>

			<?php if ( ! is_preview() ) : ?>
				<p class="gstm-empty__note"><?php esc_html_e( 'Only site editors see this message.', 'gs-testimonial' ); ?></p>
			<?php endif; ?>

		</div>

	<?php else : ?>

		<p class="gstm-empty__visitor"><?php esc_html_e( 'No testimonials to show right now.', 'gs-testimonial' ); ?></p>

	<?php endif; ?>

</div>

<?php do_action( 'gs_testimonial_after_no_testimonials' ); ?>
