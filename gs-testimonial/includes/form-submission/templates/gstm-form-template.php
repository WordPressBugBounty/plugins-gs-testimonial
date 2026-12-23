<?php
namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

$form_id         = get_the_ID();
$raw_form_meta   = get_post_meta( $form_id, 'gstm_form_data', true );
$saved_form_data = get_form_settings( $form_id );
$saved_form_data = shortcode_atts( allow_defauls(), $saved_form_data );

// Brand-new forms: enable default visible fields until the builder is saved once.
if ( ! is_array( $raw_form_meta ) || empty( $raw_form_meta ) ) {
	$gstm_new_switchers = get_default_form_switchers();
	if ( ! gstm_forms_pro() ) {
		$gstm_new_switchers = array_intersect_key( $gstm_new_switchers, array_flip( gstm_free_form_fields() ) );
	}
	$saved_form_data = wp_parse_args( $gstm_new_switchers, $saved_form_data );
}

extract( $saved_form_data );

wp_nonce_field( 'gstm_form_meta', 'gstm_nonce_field' );

$form_shortcode = '[gstm_form id="' . absint( $form_id ) . '"]';
$form_status    = get_post_status( $form_id );
$status_label   = $form_status ? get_post_status_object( $form_status ) : null;
$status_text    = $status_label && ! empty( $status_label->label ) ? $status_label->label : __( 'Draft', 'gs-testimonial' );

// The free version uses the builder with one form and five fields; the rest shows locked.
$gstm_builder_locked = false;
$gstm_free_id        = gstm_forms_pro() ? 0 : gstm_free_form_id();
?>

<div class="gstm-form-wrapper gstm-modern-builder">

	<div class="gstm-builder-topbar">
		<div class="gstm-builder-title-area">
			<span class="gstm-builder-icon dashicons dashicons-format-quote"></span>
			<div>
				<h2><?php esc_html_e( 'Testimonial Form Builder', 'gs-testimonial' ); ?></h2>
				<p><?php esc_html_e( 'Design the frontend submission form, control fields, messages, security, and visual style from one clean panel.', 'gs-testimonial' ); ?></p>
			</div>
		</div>

		<div class="gstm-builder-actions">
			<div class="gstm-builder-status">
				<span class="dashicons dashicons-yes-alt"></span>
				<strong><?php echo esc_html( $status_text ); ?></strong>
			</div>
			<div class="gstm-builder-shortcode" title="<?php esc_attr_e( 'Click to copy shortcode', 'gs-testimonial' ); ?>">
				<span class="dashicons dashicons-shortcode"></span>
				<code class="gstm_shortcode"><?php echo esc_html( $form_shortcode ); ?></code>
				<button type="button" class="button gstm_copy"><?php esc_html_e( 'Copy', 'gs-testimonial' ); ?></button>
			</div>
		</div>
	</div>

	<?php if ( $gstm_free_id && $gstm_free_id !== (int) $form_id ) : ?>
	<div class="gstm-free-form-note is-warning">
		<span class="dashicons dashicons-warning" aria-hidden="true"></span>
		<p>
			<?php
			/* translators: %s: title of the form the free version shows. */
			printf( esc_html__( 'The free version shows one form, %s. This form is kept, but visitors will not see it until you upgrade.', 'gs-testimonial' ), '<a href="' . esc_url( get_edit_post_link( $gstm_free_id ) ) . '">' . esc_html( get_the_title( $gstm_free_id ) ? get_the_title( $gstm_free_id ) : '#' . $gstm_free_id ) . '</a>' );
			?>
		</p>
		<a class="button button-primary" target="_blank" rel="noopener" href="<?php echo esc_url( \GSTM\pricing_url( 'testimonial-forms' ) ); ?>"><?php esc_html_e( 'Get unlimited forms', 'gs-testimonial' ); ?></a>
	</div>
	<?php elseif ( ! gstm_forms_pro() && ! empty( $_GET['gstm_one_form'] ) ) : ?>
	<div class="gstm-free-form-note">
		<span class="dashicons dashicons-info-outline" aria-hidden="true"></span>
		<p><?php esc_html_e( 'The free version includes one form, so here it is. More forms are part of Pro.', 'gs-testimonial' ); ?></p>
		<a class="button button-primary" target="_blank" rel="noopener" href="<?php echo esc_url( \GSTM\pricing_url( 'testimonial-forms' ) ); ?>"><?php esc_html_e( 'Get unlimited forms', 'gs-testimonial' ); ?></a>
	</div>
	<?php endif; ?>

	<?php if ( $gstm_builder_locked ) : ?>
	<div class="gstm-pro-lock gstm-pro-lock-builder">
		<div class="gstm-pro-lock-content" inert aria-hidden="true">
	<?php endif; ?>
	<div class="gstm-builder-shell">
		<aside class="gstm-builder-sidebar">
			<div class="gstm-builder-sidebar-inner">
				<div class="gstm-builder-sidebar-label"><?php esc_html_e( 'Builder Menu', 'gs-testimonial' ); ?></div>

				<nav class="gstm-form-header" aria-label="<?php esc_attr_e( 'Form builder sections', 'gs-testimonial' ); ?>">
				<div class="form-editor<?php echo $gstm_builder_locked ? ' active' : ''; ?>" data-tab="form-editor">
					<span class="dashicons dashicons-editor-table"></span>
					<span><?php esc_html_e( 'Fields', 'gs-testimonial' ); ?></span>
					<small><?php esc_html_e( 'Labels, order, width', 'gs-testimonial' ); ?></small>
				</div>
				<div class="form-styles" data-tab="form-styles">
					<span class="dashicons dashicons-admin-appearance"></span>
					<span><?php esc_html_e( 'Appearance', 'gs-testimonial' ); ?></span>
					<small><?php esc_html_e( 'Theme, colors, spacing', 'gs-testimonial' ); ?></small>
				</div>
				<div class="form-messages" data-tab="form-messages">
					<span class="dashicons dashicons-format-chat"></span>
					<span><?php esc_html_e( 'Messages', 'gs-testimonial' ); ?></span>
					<small><?php esc_html_e( 'Labels, redirect, success', 'gs-testimonial' ); ?></small>
				</div>
				<div class="form-status" data-tab="form-status">
					<span class="dashicons dashicons-email-alt2"></span>
					<span><?php esc_html_e( 'Notifications', 'gs-testimonial' ); ?></span>
					<small><?php esc_html_e( 'Status and emails', 'gs-testimonial' ); ?></small>
				</div>
				<div class="form-spam" data-tab="form-spam">
					<span class="dashicons dashicons-shield-alt"></span>
					<span><?php esc_html_e( 'Security', 'gs-testimonial' ); ?></span>
					<small><?php esc_html_e( 'reCAPTCHA, limits, uploads', 'gs-testimonial' ); ?></small>
				</div>
				</nav>

				<div class="gstm-builder-help-card">
				<span class="dashicons dashicons-info-outline"></span>
				<div>
					<strong><?php esc_html_e( 'Quick tip', 'gs-testimonial' ); ?></strong>
					<p><?php esc_html_e( 'Drag fields to reorder. Enable fields, edit labels, and keep the live preview open while designing.', 'gs-testimonial' ); ?></p>
				</div>
				</div>
			</div>
		</aside>

		<main class="gstm-builder-workspace">
			<div class="gstm-unsaved-bar hidden">
				<span class="dashicons dashicons-warning"></span>
				<?php esc_html_e( 'You have unsaved changes.', 'gs-testimonial' ); ?>
				<button type="button" class="button button-primary gstm-update-post"><?php esc_html_e( 'Save Now', 'gs-testimonial' ); ?></button>
			</div>

			<div class="gstm-contents">
				<?php require_once GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-editor.php'; ?>
				<?php require_once GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-styles.php'; ?>
				<?php require_once GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-messages.php'; ?>
				<?php require_once GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-status.php'; ?>
				<?php require_once GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-spam.php'; ?>
			</div>
		</main>

		<aside class="gstm-builder-preview-panel" aria-label="<?php esc_attr_e( 'Live form preview', 'gs-testimonial' ); ?>">
			<button type="button" class="gstm-preview-close" aria-label="<?php esc_attr_e( 'Close preview', 'gs-testimonial' ); ?>"><span class="dashicons dashicons-no-alt"></span></button>
			<div class="gstm-builder-preview-header">
				<div>
					<span class="gstm-panel-kicker"><?php esc_html_e( 'Live Preview', 'gs-testimonial' ); ?></span>
					<h3><?php esc_html_e( 'Frontend form preview', 'gs-testimonial' ); ?></h3>
					<p><?php esc_html_e( 'Preview updates after saving the form.', 'gs-testimonial' ); ?></p>
				</div>
				<div class="gstm-preview-device-switcher" role="group" aria-label="<?php esc_attr_e( 'Preview device size', 'gs-testimonial' ); ?>">
					<button type="button" class="is-active" data-preview-size="desktop"><span class="dashicons dashicons-desktop"></span></button>
					<button type="button" data-preview-size="tablet"><span class="dashicons dashicons-tablet"></span></button>
					<button type="button" data-preview-size="mobile"><span class="dashicons dashicons-smartphone"></span></button>
				</div>
			</div>
			<div class="gstm-preview-panel-body" data-preview-size="desktop">
				<div class="gstm-preview-loading">
					<span class="dashicons dashicons-visibility"></span>
					<?php esc_html_e( 'Loading preview...', 'gs-testimonial' ); ?>
				</div>
			</div>
		</aside>
	</div>
	<?php if ( $gstm_builder_locked ) : ?>
		</div>
		<div class="gstm-pro-lock-card">
			<span class="gstm-pro-lock-card-icon dashicons dashicons-lock" aria-hidden="true"></span>
			<h3><?php esc_html_e( 'Unlock the Testimonial Form Builder', 'gs-testimonial' ); ?></h3>
			<p><?php esc_html_e( 'Let customers send you testimonials from a form on your site. Review and publish them in one click.', 'gs-testimonial' ); ?></p>
			<ul>
				<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e( 'Drag and drop form fields', 'gs-testimonial' ); ?></li>
				<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e( 'Video testimonials and recording', 'gs-testimonial' ); ?></li>
				<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e( 'Ready-made themes and styling', 'gs-testimonial' ); ?></li>
				<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e( 'Email notifications and approval', 'gs-testimonial' ); ?></li>
				<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e( 'reCAPTCHA and spam protection', 'gs-testimonial' ); ?></li>
			</ul>
			<a class="button button-primary button-hero" target="_blank" rel="noopener" href="<?php echo esc_url( \GSTM\pricing_url( 'testimonial-forms' ) ); ?>"><?php esc_html_e( 'Upgrade to Pro', 'gs-testimonial' ); ?></a>
		</div>
	</div>
	<?php endif; ?>
	<div class="gstm-preview-backdrop" aria-hidden="true"></div>

	<?php if ( ! $gstm_builder_locked ) : ?>
	<div class="gstm-floating-action-bar" role="group" aria-label="<?php esc_attr_e( 'Form actions', 'gs-testimonial' ); ?>">
		<span class="gstm-floating-unsaved-indicator hidden">
			<span class="dashicons dashicons-warning"></span>
			<?php esc_html_e( 'Unsaved', 'gs-testimonial' ); ?>
		</span>
		<button type="button" class="button gstm-preview-button" data-preview="show">
			<span class="dashicons dashicons-visibility"></span>
			<?php esc_html_e( 'Preview', 'gs-testimonial' ); ?>
		</button>
		<button type="button" class="button button-primary gstm-update-post">
			<span class="dashicons dashicons-saved"></span>
			<?php esc_html_e( 'Save Changes', 'gs-testimonial' ); ?>
		</button>
	</div>
	<?php endif; ?>

</div>
