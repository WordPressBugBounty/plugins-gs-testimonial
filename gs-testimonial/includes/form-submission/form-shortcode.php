<?php

namespace GSTMFORM;

// if direct access than exit the file.
defined('ABSPATH') || exit;

/**
 * Handles plugin shortcode.
 *
 * @since 1.0.0
 */
class Form_Shortcode
{

	public function __construct()
	{
		add_action('init', array($this, 'register_form_post_type'), 99999);
		add_filter('views_edit-gs_testimonial_form', array($this, 'locked_list_notice'));
		add_action('load-edit.php', array($this, 'locked_list_redirect'));
		add_action('add_meta_boxes', array($this, 'add_form'));
		add_action('admin_init', array($this, 'publish_unpublished_saved_forms'));
		add_action('save_post', array($this, 'save_form_data'));
		add_action('wp_ajax_gstm_save_form_builder', array($this, 'ajax_save_form_builder'));
		add_action('wp_ajax_gstm_render_form_builder_preview', array($this, 'ajax_render_form_builder_preview'));
		add_action('wp_ajax_gstm_duplicate_form_builder', array($this, 'ajax_duplicate_form_builder'));
		add_action('wp_ajax_gstm_reset_form_styles', array($this, 'ajax_reset_form_styles'));
		add_filter('manage_gs_testimonial_form_posts_columns', array($this, 'add_custom_column'));
		add_action('manage_gs_testimonial_form_posts_custom_column', array($this, 'custom_column_content'), 10, 2);
		add_shortcode('gstm_form', array($this, 'form_render'));
	}

	public function register_form_post_type()
	{

		register_post_type(
			'gs_testimonial_form',
			array(
				'label'               => esc_html__('Forms', 'gs-testimonial'),
				'description'         => esc_html__('Generate forms for Frontend.', 'gs-testimonial'),
				'public'              => false,
				'has_archive'         => false,
				'publicaly_queryable' => false,
				'show_ui'             => true,
				'show_in_menu'        => 'edit.php?post_type=gs_testimonial',
				'hierarchical'        => false,
				'query_var'           => false,
				'supports'            => array('title'),
				'capability_type'     => 'post',
				// Forms send emails and redirect visitors, so only administrators manage them.
				'map_meta_cap'        => true,
				'capabilities'        => array(
					'create_posts'           => 'manage_options',
					'edit_posts'             => 'manage_options',
					'edit_others_posts'      => 'manage_options',
					'edit_private_posts'     => 'manage_options',
					'edit_published_posts'   => 'manage_options',
					'publish_posts'          => 'manage_options',
					'read_private_posts'     => 'manage_options',
					'delete_posts'           => 'manage_options',
					'delete_private_posts'   => 'manage_options',
					'delete_published_posts' => 'manage_options',
					'delete_others_posts'    => 'manage_options',
				),
				'labels'              => array(
					'name'               => esc_html__('Testimonial Forms', 'gs-testimonial'),
					'singular_name'      => esc_html__('Testimonial Form', 'gs-testimonial'),
					'menu_name'          => esc_html__('Testimonial Forms', 'gs-testimonial'),
					'add_new'            => esc_html__('Add New', 'gs-testimonial'),
					'add_new_item'       => esc_html__('Add New Form', 'gs-testimonial'),
					'edit'               => esc_html__('Edit', 'gs-testimonial'),
					'item_updated'       => esc_html__('Form updated', 'gs-testimonial'),
					'edit_item'          => esc_html__('Edit Form', 'gs-testimonial'),
					'new_item'           => esc_html__('New Form', 'gs-testimonial'),
					'search_items'       => esc_html__('Search Forms', 'gs-testimonial'),
					'not_found'          => esc_html__('No Form Found', 'gs-testimonial'),
					'not_found_in_trash' => esc_html__('No Form Found in Trash', 'gs-testimonial'),
					'parent'             => esc_html__('Parent Form', 'gs-testimonial'),
				),
			)
		);
	}

	public function add_form()
	{

		add_meta_box(
			'gs_testimonial_form',
			esc_html__('form', 'gs-testimonial'),
			array($this, 'gstm_form'),
			'gs_testimonial_form',
			'normal',
			'low'
		);

		if (gstm_forms_enabled()) {
			add_meta_box(
				'gs_testimonial_form_preview',
				esc_html__('Live Preview', 'gs-testimonial'),
				array($this, 'gstm_form_preview'),
				'gs_testimonial_form',
				'normal',
				'high'
			);
		}

		// The field switcher and shortcode controls are now part of the modern builder panel.
		// Keeping them out of the right sidebar gives the edit screen more room and avoids duplicate controls.
	}

	/**
	 * Free version: the Testimonial Forms menu link opens the builder (shown locked)
	 * instead of an empty list. Sites that still have forms from Pro keep the list.
	 *
	 * @since 3.3.11
	 */
	public function locked_list_redirect()
	{
		if (! $this->builder_locked() || ! isset($_GET['post_type']) || 'gs_testimonial_form' !== $_GET['post_type']) {
			return;
		}

		if ($this->has_saved_forms()) {
			return;
		}

		wp_safe_redirect(admin_url('post-new.php?post_type=gs_testimonial_form'));
		exit;
	}

	/**
	 * Whether any form exists other than unsaved auto-drafts.
	 *
	 * @since 3.3.11
	 *
	 * @return bool
	 */
	private function has_saved_forms()
	{
		$counts = (array) wp_count_posts('gs_testimonial_form');
		unset($counts['auto-draft']);

		return (bool) array_sum($counts);
	}

	/**
	 * Free version: show the upgrade card at the top of the Forms list, instead of
	 * an empty table. Add New still opens the builder, shown locked, so users can look around.
	 *
	 * @since 3.3.11
	 *
	 * @param array $views List table views.
	 * @return array
	 */
	public function locked_list_notice($views)
	{
		if (! $this->builder_locked()) {
			return $views;
		}

		$has_forms = $this->has_saved_forms();
		?>
		<style>
			<?php if (! $has_forms) : ?>
			.post-type-gs_testimonial_form .subsubsub,
			.post-type-gs_testimonial_form .tablenav,
			.post-type-gs_testimonial_form .wp-list-table,
			.post-type-gs_testimonial_form .search-box { display: none; }
			<?php endif; ?>
		</style>
		<div class="gstm-pro-lock-card gstm-pro-lock-card--inline">
			<span class="gstm-pro-lock-card-icon dashicons dashicons-lock" aria-hidden="true"></span>
			<h3><?php esc_html_e('Unlock the Testimonial Form Builder', 'gs-testimonial'); ?></h3>
			<p><?php esc_html_e('Let customers send you testimonials from a form on your site. Review and publish them in one click.', 'gs-testimonial'); ?></p>
			<ul>
				<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Drag and drop form fields', 'gs-testimonial'); ?></li>
				<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Video testimonials and recording', 'gs-testimonial'); ?></li>
				<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Ready-made themes and styling', 'gs-testimonial'); ?></li>
				<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Email notifications and approval', 'gs-testimonial'); ?></li>
				<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('reCAPTCHA and spam protection', 'gs-testimonial'); ?></li>
			</ul>
			<a class="button button-primary button-hero" target="_blank" rel="noopener" href="<?php echo esc_url(\GSTM\pricing_url('testimonial-forms')); ?>"><?php esc_html_e('Upgrade to Pro', 'gs-testimonial'); ?></a>
			<a class="gstm-pro-lock-card-secondary" href="<?php echo esc_url(admin_url('post-new.php?post_type=gs_testimonial_form')); ?>"><?php esc_html_e('Look inside the form builder', 'gs-testimonial'); ?></a>
		</div>
		<?php
		return $views;
	}

	/**
	 * Whether the form builder is locked (free version).
	 *
	 * @since 3.3.11
	 *
	 * @return bool
	 */
	private function builder_locked()
	{
		return ! gstm_forms_enabled();
	}

	public function save_form_data($post_id)
	{

		// If this is an autosave, our form has not been submitted, so we don't want to do anything.
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
			return;
		}

		// save_post fires for every post type, including posts created during this request.
		if ('gs_testimonial_form' !== get_post_type($post_id)) {
			return;
		}

		// The builder is a Pro feature: the free version never stores builder settings.
		if ($this->builder_locked()) {
			return;
		}

		if (! isset($_POST['gstm_nonce_field']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['gstm_nonce_field'])), 'gstm_form_meta')) {
			return;
		}

		if (isset($_POST['post_type']) && 'gs_testimonial_form' === $_POST['post_type']) {
			if (! current_user_can('edit_post', $post_id)) {
				return;
			}
		}

		$sanitized_data = $this->sanitize_form_builder_payload(wp_unslash($_POST));

		update_post_meta( $post_id, 'gstm_form_data', $sanitized_data );
	}


	/**
	 * Sanitize a single builder setting value.
	 *
	 * Keeps rich text notification fields HTML-safe while allowing normal scalar,
	 * checkbox, Select2, sortable/order, and repeater-style array fields to save
	 * without PHP warnings or accidental data loss.
	 */
	private function sanitize_builder_value($key, $value, $rich_text_fields = array())
	{
		if (is_array($value)) {
			$clean = array();
			foreach ($value as $item_key => $item_value) {
				$clean[sanitize_key((string) $item_key)] = $this->sanitize_builder_value($key, $item_value, $rich_text_fields);
			}
			return $clean;
		}

		$value = is_string($value) ? $value : (string) $value;

		if ( 'gstm_status_options' === $key ) {
			return gstm_normalize_submission_status( $value );
		}

		if ( 'gstm_font_family' === $key ) {
			return gstm_sanitize_font_family( $value );
		}

		if (in_array($key, $rich_text_fields, true)) {
			return wp_kses_post($value);
		}

		return sanitize_text_field($value);
	}

	/**
	 * Sanitize the complete form builder payload using the saved defaults map.
	 */
	private function sanitize_form_builder_payload($payload)
	{
		$payload       = is_array($payload) ? $payload : array();
		$filtered_data = shortcode_atts(allow_defauls(), $payload);
		$rich_text_fields = array(
			'notification_message',
			'gstm_admin_notification',
			'gstm_awaiting_notification',
			'gstm_approval_notification',
		);

		// Visibility toggles are omitted from POST when unchecked.
		foreach (array_keys(get_default_form_switchers()) as $visibility_key) {
			$filtered_data[$visibility_key] = (! empty($payload[$visibility_key]) && 'on' === sanitize_text_field($payload[$visibility_key])) ? 'on' : '';
		}

		$filtered_data['ajax_toggle'] = (! empty($payload['ajax_toggle']) && 'on' === sanitize_text_field((string) $payload['ajax_toggle'])) ? 'on' : 'off';

		$sanitized_data = array();
		foreach ($filtered_data as $key => $value) {
			$sanitized_data[$key] = $this->sanitize_builder_value($key, $value, $rich_text_fields);
		}

		return $sanitized_data;
	}


	/**
	 * Save form builder settings through AJAX without reloading the edit screen.
	 *
	 * This intentionally uses the same meta key and sanitization approach as the
	 * regular WordPress save flow, so existing forms and settings remain intact.
	 */
	public function ajax_save_form_builder()
	{
		if ($this->builder_locked()) {
			wp_send_json_error(array(
				'message' => esc_html__('The Testimonial Form Builder is a Pro feature. Please upgrade to use it.', 'gs-testimonial'),
			));
		}

		$post_id = isset($_POST['post_ID']) ? absint($_POST['post_ID']) : 0;

		if (! $post_id || get_post_type($post_id) !== 'gs_testimonial_form') {
			wp_send_json_error(array(
				'message' => esc_html__('Invalid testimonial form.', 'gs-testimonial'),
			));
		}

		if (! isset($_POST['gstm_nonce_field']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['gstm_nonce_field'])), 'gstm_form_meta')) {
			wp_send_json_error(array(
				'message' => esc_html__('Security check failed. Please refresh the page and try again.', 'gs-testimonial'),
			));
		}

		if (! current_user_can('edit_post', $post_id)) {
			wp_send_json_error(array(
				'message' => esc_html__('You do not have permission to edit this form.', 'gs-testimonial'),
			));
		}

		$update = array('ID' => $post_id);

		$title = isset($_POST['post_title']) ? sanitize_text_field(wp_unslash($_POST['post_title'])) : '';
		if ($title !== '') {
			$update['post_title'] = $title;
		}

		// "Save Changes" is the builder's only save button, and WordPress deletes auto-drafts after 7 days.
		if (in_array(get_post_status($post_id), array('auto-draft', 'draft'), true)) {
			$update['post_status'] = current_user_can('publish_post', $post_id) ? 'publish' : 'pending';
		}

		if (count($update) > 1) {
			wp_update_post($update);
		}

		$sanitized_data = $this->sanitize_form_builder_payload(wp_unslash($_POST));

		update_post_meta($post_id, 'gstm_form_data', $sanitized_data);

		$status_object = get_post_status_object(get_post_status($post_id));
		$status_label  = $status_object && ! empty($status_object->label) ? $status_object->label : esc_html__('Draft', 'gs-testimonial');

		wp_send_json_success(array(
			'message' => esc_html__('Form settings saved successfully.', 'gs-testimonial'),
			'status'  => $status_label,
		));
	}


	/**
	 * Render a frontend form preview from unsaved builder values.
	 *
	 * This does not update post meta. It only uses the submitted builder form data
	 * to generate temporary preview HTML, so users can preview changes before save.
	 */
	public function ajax_render_form_builder_preview()
	{
		if ($this->builder_locked()) {
			wp_send_json_error(array(
				'message' => esc_html__('The Testimonial Form Builder is a Pro feature. Please upgrade to use it.', 'gs-testimonial'),
			));
		}

		$post_id = isset($_POST['post_ID']) ? absint($_POST['post_ID']) : 0;

		if (! $post_id || get_post_type($post_id) !== 'gs_testimonial_form') {
			wp_send_json_error(array(
				'message' => esc_html__('Invalid testimonial form.', 'gs-testimonial'),
			));
		}

		if (! isset($_POST['gstm_nonce_field']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['gstm_nonce_field'])), 'gstm_form_meta')) {
			wp_send_json_error(array(
				'message' => esc_html__('Security check failed. Please refresh the page and try again.', 'gs-testimonial'),
			));
		}

		if (! current_user_can('edit_post', $post_id)) {
			wp_send_json_error(array(
				'message' => esc_html__('You do not have permission to preview this form.', 'gs-testimonial'),
			));
		}

		$form_data = $this->sanitize_form_builder_payload(wp_unslash($_POST));

		wp_send_json_success(array(
			'html'    => $this->render_form_builder_preview_html($post_id, $form_data),
			'message' => esc_html__('Preview updated from unsaved changes.', 'gs-testimonial'),
		));
	}

	/**
	 * Duplicate the current form and copy its builder settings.
	 */
	public function ajax_duplicate_form_builder()
	{
		if ($this->builder_locked()) {
			wp_send_json_error(array(
				'message' => esc_html__('The Testimonial Form Builder is a Pro feature. Please upgrade to use it.', 'gs-testimonial'),
			));
		}

		$post_id = isset($_POST['post_ID']) ? absint($_POST['post_ID']) : 0;

		if (! $post_id || get_post_type($post_id) !== 'gs_testimonial_form') {
			wp_send_json_error(array('message' => esc_html__('Invalid testimonial form.', 'gs-testimonial')));
		}

		if (! isset($_POST['nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'gstm_form_builder_power_nonce')) {
			wp_send_json_error(array('message' => esc_html__('Security check failed. Please refresh the page and try again.', 'gs-testimonial')));
		}

		if (! current_user_can('edit_post', $post_id)) {
			wp_send_json_error(array('message' => esc_html__('You do not have permission to duplicate this form.', 'gs-testimonial')));
		}

		$source = get_post($post_id);
		$new_id = wp_insert_post(array(
			'post_type'   => 'gs_testimonial_form',
			'post_status' => 'draft',
			'post_title'  => sprintf(esc_html__('%s Copy', 'gs-testimonial'), $source ? $source->post_title : esc_html__('Testimonial Form', 'gs-testimonial')),
		));

		if (is_wp_error($new_id) || ! $new_id) {
			wp_send_json_error(array('message' => esc_html__('Could not duplicate the form.', 'gs-testimonial')));
		}

		$form_data = get_post_meta($post_id, 'gstm_form_data', true);
		if (is_array($form_data)) {
			update_post_meta($new_id, 'gstm_form_data', $form_data);
		}

		wp_send_json_success(array(
			'message' => esc_html__('Form duplicated successfully.', 'gs-testimonial'),
			'editUrl' => get_edit_post_link($new_id, 'raw'),
			'id'      => $new_id,
		));
	}

	/**
	 * Reset only style-related settings to their default values and keep field/message settings intact.
	 */
	public function ajax_reset_form_styles()
	{
		if ($this->builder_locked()) {
			wp_send_json_error(array(
				'message' => esc_html__('The Testimonial Form Builder is a Pro feature. Please upgrade to use it.', 'gs-testimonial'),
			));
		}

		$post_id = isset($_POST['post_ID']) ? absint($_POST['post_ID']) : 0;

		if (! $post_id || get_post_type($post_id) !== 'gs_testimonial_form') {
			wp_send_json_error(array('message' => esc_html__('Invalid testimonial form.', 'gs-testimonial')));
		}

		if (! isset($_POST['nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'gstm_form_builder_power_nonce')) {
			wp_send_json_error(array('message' => esc_html__('Security check failed. Please refresh the page and try again.', 'gs-testimonial')));
		}

		if (! current_user_can('edit_post', $post_id)) {
			wp_send_json_error(array('message' => esc_html__('You do not have permission to reset this form.', 'gs-testimonial')));
		}

		$current  = (array) get_post_meta($post_id, 'gstm_form_data', true);
		$defaults = allow_defauls();
		$theme    = gstm_get_valid_form_theme($current['gstm_form_theme'] ?? '');
		$presets  = gstm_get_theme_presets();
		$preset   = $presets[$theme]['styles'] ?? array();

		// The theme stays selected: its look is reset, and a form without a theme would not render.
		foreach (gstm_get_style_setting_keys() as $key) {
			$current[$key] = array_key_exists($key, $preset) ? $preset[$key] : ($defaults[$key] ?? '');
		}
		$current['gstm_form_theme'] = $theme;

		$current = $this->sanitize_form_builder_payload(array_merge($defaults, $current));
		update_post_meta($post_id, 'gstm_form_data', $current);

		wp_send_json_success(array(
			'message' => esc_html__('Style settings reset successfully.', 'gs-testimonial'),
			'data'    => $current,
		));
	}

	/**
	 * Generate preview HTML from a temporary form settings array.
	 */
	private function render_form_builder_preview_html($form_id, $form_data)
	{
		$form_id = absint($form_id);
		$css     = Root()->generate_css->generate_custom_css($form_data, $form_id);
		$theme   = ! empty($form_data['gstm_form_theme']) ? sanitize_key($form_data['gstm_form_theme']) : '';
		$allowed_themes = array('theme-default', 'theme-1', 'theme-2', 'theme-3', 'theme-4', 'theme-5');

		ob_start();
		if (! empty($css)) {
			echo '<style class="gstm-unsaved-preview-style">' . wp_strip_all_tags($css) . '</style>';
		}

		if (! $theme || ! in_array($theme, $allowed_themes, true)) {
			echo '<div class="gstm-preview-empty"><p>' . esc_html__('Please select a theme under Form Styles → Select Theme to see the live preview.', 'gs-testimonial') . '</p></div>';
			return ob_get_clean();
		}

		$gstm_form_theme = $theme;
		$form_data       = $form_data;
		extract($form_data);

		// Force on-page mode so popup forms are visible inside the builder preview.
		$display_mode  = 'on_page';
		$preview_class = sanitize_html_class($gstm_form_theme . '-preview');

		gstm_maybe_enqueue_recaptcha( $form_data );
		$form_settings = gstm_prepare_form_settings( $form_id, $form_data );

		$template = GSTM_PLUGIN_DIR . 'includes/form-submission/templates/theme/gstm-' . $theme . '.php';
		if (file_exists($template)) {
			include $template;
		} else {
			echo '<div class="gstm-preview-empty"><p>' . esc_html__('The selected form theme could not be loaded.', 'gs-testimonial') . '</p></div>';
		}

		return ob_get_clean();
	}

	public function add_custom_column($columns)
	{

		unset($columns['date']);

		$columns['status']    = esc_html__('Testimonial Status', 'gs-testimonial');
		$columns['shortcode'] = esc_html__('Shortcode', 'gs-testimonial');
		$columns['date']      = esc_html__('Date', 'gs-testimonial');

		return $columns;
	}

	public function custom_column_content($columns, $post_id)
	{

		if ($columns === 'status') {
			echo esc_html(get_post_status($post_id));
		}

		if ($columns === 'shortcode') {
			echo '[gstm_form id="' . esc_attr($post_id) . '"]';
		}
	}

	/**
	 * One-time repair: forms saved through the builder could stay auto-draft or draft,
	 * because the builder has no publish button. Only forms that hold settings are touched.
	 */
	public function publish_unpublished_saved_forms()
	{
		if (get_option('gstm_saved_forms_published') || !current_user_can('manage_options')) {
			return;
		}

		$forms = get_posts(array(
			'post_type'   => 'gs_testimonial_form',
			'post_status' => array('auto-draft', 'draft'),
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_key'    => 'gstm_form_data',
		));

		foreach ($forms as $form_id) {
			wp_update_post(array('ID' => $form_id, 'post_status' => 'publish'));
		}

		update_option('gstm_saved_forms_published', 1);
	}

	public function gstm_form_preview()
	{ 
		$form_id   = isset($_GET['post']) ? $_GET['post']:"";
		$form_data = (array) get_form_settings($form_id);
		$css       = Root()->generate_css->generate_custom_css($form_data, $form_id);

?>

		<script>
			(function() {
				const style = document.createElement('style');
				style.innerHTML = <?php echo json_encode($css); ?>;
				document.head.appendChild(style);
			})();
		</script>
		
	<?php

		$form_id_int     = absint( $form_id );
		$gstm_form_theme = $form_data['gstm_form_theme'] ?? '';
		$form_id         = esc_attr( $form_id_int );
		extract( $form_data );

		// Force on_page mode so the form isn't hidden with 'mfp-hide' in admin preview
		$display_mode = 'on_page';

		$preview_class = $gstm_form_theme . '-preview';

		gstm_maybe_enqueue_recaptcha( $form_data );
		$form_settings = gstm_prepare_form_settings( $form_id_int, $form_data );

		if ($gstm_form_theme) {
			$gstm_form_theme = gstm_get_valid_form_theme($gstm_form_theme);
			include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/theme/gstm-' . $gstm_form_theme . '.php';
		} else {
			echo '<div class="gstm-preview-empty">';
			echo '<p>' . esc_html__('Please select a theme under Form Styles → Select Theme to see the live preview.', 'gs-testimonial') . '</p>';
			echo '</div>';
		}
	}

	public function gstm_form()
	{ 

		include_once GSTM_PLUGIN_DIR . 'includes/form-submission/templates/gstm-form-template.php';

	}

	public function gstm_form_switcher()
	{
		include_once GSTM_PLUGIN_DIR . 'includes/form-submission/templates/gstm-form-switcher.php';
	}

	public function gstm_display_shortcode()
	{
		echo '<div class="gstm-testimonial-form">';
		echo esc_html__('To display the Testimonial Form, copy and paste this shortcode.<br><br>', 'gs-testimonial');
		echo '<div class="copytoclip"><span class="gstm_shortcode">[gstm_form id="' . esc_attr(get_the_ID()) . '"] </span>';
		echo '<button class="gstm_copy">' . esc_html__('copy', 'gs-testimonial') . '</button>';
		echo '</div>';
		echo '</div>';
	}


	public function form_render($atts)
	{
		// Testimonial Forms are a Pro feature: the free version renders nothing for visitors.
		if (! gstm_forms_enabled()) {
			if (current_user_can('edit_posts')) {
				return '<p class="gstm-form-unpublished">' . esc_html__('Testimonial Forms is a Pro feature. Upgrade to Pro to show this form.', 'gs-testimonial') . '</p>';
			}
			return '';
		}

		if (empty($atts['id'])) {
			return;
		}

		$form_id = absint( $atts['id'] );

		if ( ! gstm_is_active_form( $form_id ) ) {
			if ( 'gs_testimonial_form' === get_post_type( $form_id ) && current_user_can( 'edit_post', $form_id ) ) {
				return '<p class="gstm-form-unpublished">' . esc_html__( 'This testimonial form is not published, so visitors cannot see it.', 'gs-testimonial' ) . '</p>';
			}
			return '';
		}

		// The assets are not loaded site-wide, so make sure this page gets them.
		Form_Scripts::enqueue_public_assets();

		$form_data = get_form_settings( $form_id );
		$css       = Root()->generate_css->generate_custom_css( $form_data, $form_id );
		ob_start();

	?>

		<script>
			(function() {
				const style = document.createElement('style');
				style.innerHTML = <?php echo json_encode($css); ?>;
				document.head.appendChild(style);
			})();
		</script>
<?php
		$form_id = esc_attr( $form_id );
		extract( $form_data );

		$gstm_form_theme = gstm_get_valid_form_theme( $form_data['gstm_form_theme'] ?? '' );

		gstm_maybe_enqueue_recaptcha( $form_data );
		$form_settings = gstm_prepare_form_settings( absint( $atts['id'] ), $form_data );

		include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/theme/gstm-' . $gstm_form_theme . '.php';

		return ob_get_clean();
	}
}
