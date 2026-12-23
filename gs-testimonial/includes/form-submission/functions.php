<?php
namespace GSTMFORM;

/**
 * Whether Testimonial Forms can be used. The free version has one form with five
 * fields (see gstm_free_form_limits()); Pro has every form, field and setting.
 *
 * @since 3.3.11
 *
 * @return bool
 */
function gstm_forms_enabled() {
	return true;
}

/**
 * Whether the full form builder can be used.
 *
 * @since 3.4.1
 *
 * @return bool
 */
function gstm_forms_pro() {
	return (bool) \gstm_fs()->can_use_premium_code();
}

/**
 * Free version: start a locked part of the builder. Its settings stay visible but
 * cannot be changed; the saved values are kept (see Form_Shortcode::payload_to_save()).
 *
 * @since 3.4.1
 *
 * @param string $text What the locked part does.
 */
function gstm_free_lock_start( $text ) {
	if ( gstm_forms_pro() ) {
		return;
	}
	?>
	<div class="gstm-free-lock">
		<div class="gstm-free-lock__bar">
			<span class="gstm-free-lock__pill"><span class="dashicons dashicons-lock" aria-hidden="true"></span>PRO</span>
			<span><?php echo esc_html( $text ); ?></span>
			<a target="_blank" rel="noopener" href="<?php echo esc_url( \GSTM\pricing_url( 'testimonial-forms' ) ); ?>"><?php esc_html_e( 'Upgrade', 'gs-testimonial' ); ?></a>
		</div>
		<div class="gstm-free-lock__body" inert>
	<?php
}

/**
 * Free version: end a locked part of the builder.
 *
 * @since 3.4.1
 */
function gstm_free_lock_end() {
	if ( ! gstm_forms_pro() ) {
		echo '</div></div>';
	}
}

/**
 * Fields the free form can show.
 *
 * @since 3.4.1
 *
 * @return string[]
 */
function gstm_free_form_fields() {
	return array( 'gstm_name', 'gstm_email', 'gstm_content', 'gstm_rating', 'gstm_image' );
}

/**
 * Settings the free version can change: the free fields' own settings, the
 * success and error messages, and the spam and upload protection.
 *
 * @since 3.4.1
 *
 * @return string[]
 */
function gstm_free_form_keys() {
	$keys = array_merge(
		gstm_free_form_fields(),
		array(
			'gstm_field_order', 'toggle_switch', 'notice_label', 'notice_sub_label', 'gstm_char_counter',
			'sm_label', 'em_label', 'gs_submit_text',
			'gstm_enable_honeypot', 'gstm_enable_rate_limit', 'gstm_submission_limit', 'gstm_limit_duration',
			'gstm_max_file_size', 'gstm_allowed_file_types',
		)
	);

	foreach ( array( 'gstm_reviewer', 'gstm_email', 'gstm_content', 'gstm_rating', 'gstm_reviewer_img' ) as $prefix ) {
		foreach ( array( '_label', '_lebel', '_placeholder', '_before', '_after', '_checkbox' ) as $suffix ) {
			$keys[] = $prefix . $suffix;
		}
	}

	foreach ( gstm_free_form_fields() as $field ) {
		$keys[] = $field . '_col';
	}

	return $keys;
}

/**
 * The one form the free version shows: the oldest form that is not in the trash.
 *
 * @since 3.4.1
 *
 * @return int Form ID, or 0 when there is none yet.
 */
function gstm_free_form_id() {
	$cached = wp_cache_get( 'free_form_id', 'gstm' );
	if ( false !== $cached ) {
		return absint( $cached );
	}

	$ids = get_posts(
		array(
			'post_type'        => 'gs_testimonial_form',
			'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'orderby'          => 'ID',
			'order'            => 'ASC',
			'numberposts'      => 1,
			'fields'           => 'ids',
			'suppress_filters' => true,
		)
	);

	$id = $ids ? absint( $ids[0] ) : 0;
	wp_cache_set( 'free_form_id', $id, 'gstm' );

	return $id;
}

/**
 * Forget the free form when a form is added, trashed or deleted.
 */
function gstm_forget_free_form_id( $post_id ) {
	if ( 'gs_testimonial_form' === get_post_type( $post_id ) ) {
		wp_cache_delete( 'free_form_id', 'gstm' );
	}
}
add_action( 'save_post', __NAMESPACE__ . '\gstm_forget_free_form_id' );
add_action( 'trashed_post', __NAMESPACE__ . '\gstm_forget_free_form_id' );
add_action( 'untrashed_post', __NAMESPACE__ . '\gstm_forget_free_form_id' );
add_action( 'before_delete_post', __NAMESPACE__ . '\gstm_forget_free_form_id' );
add_action( 'deleted_post', __NAMESPACE__ . '\gstm_forget_free_form_id' );

/**
 * Whether this form can be shown and used here.
 *
 * @since 3.4.1
 *
 * @param int $form_id Form ID.
 * @return bool
 */
function gstm_form_allowed( $form_id ) {
	$form_id = absint( $form_id );
	return $form_id && ( gstm_forms_pro() || gstm_free_form_id() === $form_id );
}

/**
 * Settings as the free version uses them: Pro settings go back to their defaults,
 * so the form shows the five free fields in the default theme, and new
 * testimonials wait for review. The saved Pro values are kept for when Pro is back.
 *
 * @since 3.4.1
 *
 * @param array $settings Form settings.
 * @return array
 */
function gstm_free_form_limits( $settings ) {
	if ( gstm_forms_pro() ) {
		return $settings;
	}

	$defaults  = allow_defauls();
	$free_keys = array_flip( gstm_free_form_keys() );

	foreach ( $settings as $key => $value ) {
		if ( ! isset( $free_keys[ $key ] ) && array_key_exists( $key, $defaults ) ) {
			$settings[ $key ] = $defaults[ $key ];
		}
	}

	foreach ( array_keys( get_default_form_switchers() ) as $field ) {
		if ( ! in_array( $field, gstm_free_form_fields(), true ) ) {
			$settings[ $field ] = '';
		}
	}

	$settings['gstm_status_options'] = 'pending';
	$settings['ajax_toggle']         = 'on';

	return $settings;
}

/**
 * Cloudflare edge ranges, used to decide whether CF-Connecting-IP can be trusted.
 *
 * @see https://www.cloudflare.com/ips/
 * @return string[]
 */
function gstm_get_cloudflare_ranges() {
	return array(
		'173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18',
		'108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17',
		'162.158.0.0/15', '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
		'2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32',
		'2a06:98c0::/29', '2c0f:f248::/32',
	);
}

/**
 * Whether an IP falls inside a CIDR range (IPv4 or IPv6).
 *
 * @param string $ip   IP address.
 * @param string $cidr Range such as 10.0.0.0/8.
 * @return bool
 */
function gstm_ip_in_range( $ip, $cidr ) {
	$parts  = explode( '/', $cidr, 2 );
	$packed = @inet_pton( $ip );
	$subnet = @inet_pton( $parts[0] );

	if ( false === $packed || false === $subnet || strlen( $packed ) !== strlen( $subnet ) ) {
		return false;
	}

	$bits  = isset( $parts[1] ) ? (int) $parts[1] : strlen( $packed ) * 8;
	$bytes = (int) floor( $bits / 8 );

	if ( $bytes && 0 !== strncmp( $packed, $subnet, $bytes ) ) {
		return false;
	}

	$remainder = $bits % 8;
	if ( $remainder ) {
		$mask = chr( ( 0xFF << ( 8 - $remainder ) ) & 0xFF );
		return ( $packed[ $bytes ] & $mask ) === ( $subnet[ $bytes ] & $mask );
	}

	return true;
}

/**
 * Whether an IP is inside any of the given ranges.
 *
 * @param string   $ip     IP address.
 * @param string[] $ranges CIDR ranges.
 * @return bool
 */
function gstm_ip_in_ranges( $ip, array $ranges ) {
	foreach ( $ranges as $range ) {
		if ( gstm_ip_in_range( $ip, (string) $range ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Client address for rate limits.
 *
 * Proxy headers are honoured only when the TCP peer is itself a known proxy:
 * CF-Connecting-IP when the peer is a Cloudflare edge, X-Forwarded-For when it
 * is a private address or a range added through `gstm_trusted_proxy_ranges`.
 * X-Forwarded-For is read from the right, because everything to the left of the
 * last trusted hop is whatever the visitor chose to send.
 *
 * @return string
 */
function gstm_get_client_ip() {
	$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( ! filter_var( $remote, FILTER_VALIDATE_IP ) ) {
		return '0.0.0.0';
	}

	$cloudflare = gstm_get_cloudflare_ranges();

	if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) && gstm_ip_in_ranges( $remote, $cloudflare ) ) {
		$connecting = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) );
		if ( filter_var( $connecting, FILTER_VALIDATE_IP ) ) {
			return $connecting;
		}
	}

	$trusted  = (array) apply_filters( 'gstm_trusted_proxy_ranges', array() );
	$is_proxy = function ( $ip ) use ( $trusted ) {
		return ! filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE )
			|| gstm_ip_in_ranges( $ip, $trusted );
	};

	if ( $is_proxy( $remote ) && ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
		$forwarded = explode( ',', sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) );
		foreach ( array_reverse( $forwarded ) as $candidate ) {
			$candidate = trim( $candidate );
			if ( ! filter_var( $candidate, FILTER_VALIDATE_IP ) ) {
				break;
			}
			if ( ! $is_proxy( $candidate ) && ! gstm_ip_in_ranges( $candidate, $cloudflare ) ) {
				return $candidate;
			}
		}
	}

	return $remote;
}

/**
 * Whether a form exists and is published, so it can be shown and accept submissions.
 *
 * @param int $form_id Form post ID.
 * @return bool
 */
function gstm_is_active_form( $form_id ) {
	$form_id = absint( $form_id );
	// Testimonial Forms are a Pro feature: no form is active without it (covers AJAX and non-AJAX submits).
	return gstm_form_allowed( $form_id ) && 'gs_testimonial_form' === get_post_type( $form_id ) && 'publish' === get_post_status( $form_id );
}

/**
 * Theme slug to load for a form; unknown or empty values use the default theme.
 *
 * @param string $theme Saved theme value.
 * @return string
 */
function gstm_get_valid_form_theme( $theme ) {
	$theme = sanitize_key( (string) $theme );
	return array_key_exists( $theme, gstm_get_theme_presets() ) ? $theme : 'theme-default';
}

/**
 * Whether a form uses the Modern look. Forms saved before the setting existed are Modern too.
 *
 * @param string $look Saved gstm_form_look value.
 * @return bool
 */
function gstm_is_modern_form_look( $look ) {
	return 'classic' !== $look;
}

/**
 * Wrapper class for the chosen form look.
 *
 * @param string $look Saved gstm_form_look value.
 * @return string
 */
function gstm_form_look_class( $look ) {
	return gstm_is_modern_form_look( $look ) ? ' gstm-form-modern' : ' gstm-form-classic';
}

/**
 * Drop style values that only repeat the theme preset, so the Modern look shows through.
 * Values the user changed are kept.
 *
 * @param array $settings Form settings.
 * @return array
 */
function gstm_strip_preset_styles( $settings ) {
	$theme   = gstm_get_valid_form_theme( $settings['gstm_form_theme'] ?? '' );
	$presets = gstm_get_theme_presets();
	$styles  = $presets[ $theme ]['styles'] ?? array();
	foreach ( $styles as $key => $preset_value ) {
		if ( ! isset( $settings[ $key ] ) || is_array( $settings[ $key ] ) ) {
			continue;
		}
		if ( strtolower( trim( (string) $settings[ $key ] ) ) === strtolower( trim( (string) $preset_value ) ) ) {
			$settings[ $key ] = '';
		}
	}
	return $settings;
}

/**
 * Settings keys controlled by the Appearance tab.
 *
 * @return string[]
 */
function gstm_get_style_setting_keys() {
	return array(
		'gstm_layout', 'gstm_width', 'gstm_width_unit', 'gstm_alignment', 'gstm_font_family', 'gstm_label_color',
		'gstm_inp_width', 'gstm_input_type', 'gstm_input_color', 'gstm_bg_color', 'gstm_radius_width',
		'gstm_btn_color', 'gstm_btn_hover', 'gstm_btn_bg', 'gstm_btn_bg_hover',
		'gstm_submit_button', 'gstm_submit_btn_hover', 'gstm_submit_btn_bg', 'gstm_submit_btn_bg_hover',
		'gstm_rating_size', 'gstm_empty_color', 'gstm_hover_color', 'gstm_star_color',
		'gstm_form_background', 'gstm_border_width', 'gstm_border_type', 'gstm_border_color', 'gstm_border_radius',
		'box_shadow', 'gstm_box_shadow_color', 'gstm_x_offset', 'gstm_y_offset', 'gstm_shadow_blur', 'gstm_shadow_spread',
		'gstm_padding_top', 'gstm_padding_right', 'gstm_padding_bottom', 'gstm_padding_left',
	);
}

function required( $required ) {
	if ( is_admin() ) {
		return '';
	}
	if ( $required === 'on' ) {
		return 'required';
	}
}

function gs_get_terms( $term_name, $idsOnly = false ) {

	$_terms = get_terms(
		array(
			'taxonomy'   => $term_name,
			'hide_empty' => false,
		)
	);

	if ( is_wp_error( $_terms ) || empty( $_terms ) ) {
		return array();
	}

	if ( $idsOnly ) {
		return wp_list_pluck( $_terms, 'term_id' );
	}

	$terms = array();

	foreach ( $_terms as $term ) {
		$terms[] = array(
			'label' => $term->name,
			'value' => $term->term_id,
		);
	}

	return $terms;
}

function flatten_array( array $array ) {
	$result = array();

	foreach ( $array as $key => $value ) {
		if ( is_array( $value ) ) {
			$flattened = flatten_array( $value );
			$result    = array_merge( $result, $flattened );
		} else {
			$result[ $key ] = $value;
		}
	}

	return $result;
}

function select_builder( $name, $options, $selected = '', $selecttext = '', $class = '', $optionvalue = 'value' ) {

	if ( is_array( $options ) ) {

		// Array names (e.g. repeater rows) repeat on the page, so they get no id.
		$id_attr     = false === strpos( $name, '[' ) ? sprintf( ' id="%s"', esc_attr( $name ) ) : '';
		$select_html = sprintf( '<select name="%1$s"%3$s class="%2$s">', esc_attr( $name ), esc_attr( $class ), $id_attr );

		if ( $selecttext ) {
			$select_html .= sprintf( '<option value="">%s</option>', esc_html( $selecttext ) );
		}

		foreach ( $options as $key => $option ) {
			$value        = $optionvalue == 'value' ? $option : $key;
			$is_selected  = $value == $selected ? 'selected="selected"' : '';
			$select_html .= sprintf( '<option value="%s" %s>%s</option>', esc_attr( $value ), $is_selected, esc_html( $option ) );
		}

		$select_html .= '</select>';
		echo gs_wp_kses( $select_html );
	}
}

function gs_wp_kses( $content ) {

	$allowed_tags = wp_kses_allowed_html( 'post' );

	$input_common_atts = array(
		'class'       => true,
		'id'          => true,
		'style'       => true,
		'novalidate'  => true,
		'name'        => true,
		'width'       => true,
		'height'      => true,
		'data'        => true,
		'title'       => true,
		'placeholder' => true,
		'value'       => true,
	);

	$allowed_tags = array_merge_recursive(
		$allowed_tags,
		array(
			'select' => $input_common_atts,
			'input'  => array_merge(
				$input_common_atts,
				array(
					'type'    => true,
					'checked' => true,
				)
			),
			'option' => array(
				'class'    => true,
				'id'       => true,
				'selected' => true,
				'data'     => true,
				'value'    => true,
			),
		)
	);

	return wp_kses( stripslashes_deep( $content ), $allowed_tags );
}

function allow_defauls() {

	$admin_email = get_option( 'admin_email' );
	$site_title = get_bloginfo('name');

	if (empty($site_title)) {
		$site_title = get_bloginfo('url');
	}

	$defaults = array(
		'gstm_field_order'              => '',
		'gstm_title_label'              => 'Testimonial Title',
		'gstm_title_placeholder'        => 'Enter Title',
		'gstm_title_before'             => '',
		'gstm_title_after'              => '',
		'gstm_title_checkbox'            => '',
		'gstm_content_label'            => 'Testimonial',
		'gstm_content_placeholder'      => 'What do you think about us?',
		'gstm_content_before'           => '',
		'gstm_content_after'            => '',
		'gstm_content_checkbox'         => '',
		'gstm_reviewer_label'           => 'Full Name',
		'gstm_reviewer_placeholder'     => 'What is your full name?',
		'gstm_reviewer_checkbox'        => '',
		'gstm_reviewer_before'          => '',
		'gstm_reviewer_after'           => '',
		'gstm_rating_label'             => 'Star Rating',
		'gstm_rating_placeholder'       => 'Ratings',
		'gstm_rating_before'            => '',
		'gstm_rating_after'             => '',
		'gstm_custom_url'               => '',
		'gstm_rating_checkbox'          => '',
		'gstm_email_label'              => 'E-mail Address',
		'gstm_email_placeholder'        => 'What is your e-mail address?',
		'gstm_email_before'             => '',
		'gstm_email_after'              => '',
		'gstm_email_checkbox'           => '',
		'gstm_address_label'            => 'Location',
		'gstm_address_placeholder'      => 'What is your location?',
		'gstm_address_before'           => '',
		'gstm_address_after'            => '',
		'gstm_address_checkbox'         => '',
		'gstm_phone_label'              => 'Phone or Mobile',
		'gstm_phone_placeholder'        => 'What is your phone number?',
		'gstm_phone_before'             => '',
		'gstm_phone_after'              => '',
		'gstm_phone_checkbox'           => '',
		'gstm_designation_label'        => 'Designation',
		'gstm_designation_placeholder'  => 'What is your designation?',
		'gstm_designation_before'       => '',
		'gstm_designation_after'        => '',
		'gstm_designation_checkbox'     => '',
		'gstm_company_label'            => 'Company Name',
		'gstm_company_placeholder'      => 'What is your company name?',
		'gstm_company_before'           => '',
		'gstm_company_after'            => '',
		'gstm_company_checkbox'         => '',
		'gstm_company_url_label'        => 'Website',
		'gstm_company_url_placeholder'  => 'What is your website?',
		'gstm_company_url_before'       => '',
		'gstm_company_url_after'        => '',
		'gstm_company_url_checkbox'     => '',
		'gstm_awaiting_notification'    => '',
		'gstm_video_url_label'          => 'Video URL',
		'gstm_video_review'             => '',
		'gstm_button_review'            => '',
		'gstm_max_record_time'          => 2,
		'gstm_video_url_placeholder'    => 'Leave A Video Review',
		'gstm_video_url_before'         => '',
		'gstm_video_url_after'          => '',
		'gstm_video_url_checkbox'       => '',
		'gstm_video_record_time'        => '',
		'gstm_company_logo_label'       => 'Company Logo',
		'gstm_company_logo_placeholder' => 'Upload logo',
		'gstm_company_logo_before'      => '',
		'gstm_company_logo_after'       => '',
		'gstm_company_logo_checkbox'    => '',
		'gstm_social_lebel'             => 'Social Profile',
		'gstm_social_placeholder'       => 'Social URL',
		'gstm_social_before'            => '',
		'gstm_social_after'             => '',
		'gstm_social_checkbox'          => '',
		'gstm_category_lebel'           => 'Select Categories',
		'gstm_category_placeholder'     => 'Categories',
		'gstm_category_before'          => '',
		'gstm_category_after'           => '',
		'gstm_category_checkbox'        => '',
		'gstm_reviewer_img_lebel'       => 'Reviewer Image',
		'gstm_reviewer_img_placeholder' => 'Upload Image',
		'gstm_reviewer_img_before'      => '',
		'gstm_reviewer_img_after'       => '',
		'gstm_reviewer_img_checkbox'    => '',
		'gstm_title'                    => '',
		'gstm_content'                  => '',
		'gstm_name'                     => '',
		'gstm_rating'                   => '',
		'gstm_email'                    => '',
		'gstm_address'                  => '',
		'gstm_phone'                    => '',
		'gstm_designation'              => '',
		'gstm_company_name'             => '',
		'gstm_company_logo'             => '',
		'gstm_video_url'                => '',
		'gstm_company_url'              => '',
		'gstm_social_profiles'          => '',
		'gstm_categories'         	    => '',
		'gstm_image'                    => '',
		'gs_t_rating'                   => '',
		'toggle_switch'                 => '',
		'notice_label'                  => '',
		'notice_sub_label'              => '',
		'gstm_char_counter'             => 'on',
		'ajax_toggle'                   => '',
		'redirect_option'               => '',
		'sm_label'                      => 'Submission Done.',
		'em_label'                      => 'Submission Failed!',
		'tab_input'                     => 'gstm_top',
		'display_mode'                  => 'on_page',
		'popup_btn'                     => '',
		'btn_label'                     => '',
		'admin_toggle'                  => '',
		'gstm_status_options'           => '',
		'notification_to'               => $admin_email,
		'notification_from'             => "{{$site_title}} {{$admin_email}}",
		'notification_subject'          => 'New testimonial submitted on {site_name}',
		'notification_message'          => '',
		'gstm_admin_notification'       => '',
		'approval_notification_to'      => '',
		'approval_notification_from'    => '',
		'approval_notification_subject' => '',
		'gstm_approval_notification'    => '',
		'gstm_layout'                   => 'gstm_top',
		'gstm_width'                    => 800,
		'gstm_width_unit'               => 'px',
		'gstm_label_color'              => '#333333',
		'gstm_inp_width'                => '',
		'gstm_input_type'               => '',
		'gstm_form_theme'				=> '',
		'gstm_form_look'                => 'modern',
		'gstm_input_color'              => '',
		'gstm_bg_color'                 => '',
		'gstm_radius_width'             => '',
		'gstm_btn_color'                => '',
		'gstm_btn_hover'                => '',
		'gstm_btn_bg'                   => '',
		'gstm_btn_bg_hover'             => '',
		'gstm_rating_size'              => '',
		'gstm_empty_color'              => '',
		'gstm_hover_color'              => '',
		'gstm_star_color'               => '',
		'gstm_submit_button'            => '',
		'gstm_submit_btn_hover'         => '',
		'gstm_submit_btn_bg'            => '',
		'gstm_submit_btn_bg_hover'      => '',
		'gstm_form_background'          => '',
		'gstm_border_width'             => '',
		'gstm_border_type'              => '',
		'gstm_border_color'             => '',
		'gstm_box_shadow_color'         => '',
		'gstm_x_offset'         		=> 1,
		'gstm_y_offset'         		=> 1,
		'gstm_shadow_blur'         		=> 1,
		'gstm_shadow_spread'         	=> 1,
		'gstm_border_radius'            => '',
		'box_shadow'                    => 'none',
		'record_video'                  => 'video_record',
		'gstm_alignment'                => '',

		// Per-field column width: 'full' or 'half'
		'gstm_name_col' => '50',
		'gstm_email_col' => '50',
		'gstm_title_col' => '100',
		'gstm_content_col' => '100',
		'gstm_rating_col' => '100',
		'gstm_address_col' => '50',
		'gstm_phone_col' => '50',
		'gstm_designation_col' => '50',
		'gstm_company_name_col' => '50',
		'gstm_company_logo_col' => '100',
		'gstm_company_url_col' => '100',
		'gstm_video_url_col' => '100',
		'gstm_social_profiles_col' => '100',
		'gstm_categories_col' => '100',
		'gstm_image_col' => '100',

		// Previous theme undo support
		'gstm_prev_theme'               => '',
		'gstm_prev_theme_data'          => '',
		'gstm_padding_top'              => 0,
		'gstm_pages'                    => '',
		'gstm_padding_right'            => 0,
		'gstm_padding_bottom'           => 0,
		'gstm_padding_left'             => 0,
		'awaiting_notification'         => '',
		'gstm_inp_width'                => '',
		'gstm_radius_width'             => '',
		'awaiting_notification_to'      => '{email}',
		'awaiting_notification_from'    => "{{$site_title}} {{$admin_email}}",
		'awaiting_notification_subject' => 'We received your testimonial',
		'approval_notification'         => '',
		'approval_notification_to'      => '{email}',
		'approval_notification_from'    => "{{$site_title}} {{$admin_email}}",
		'approval_notification_subject' => 'Congratulations! Your Testimonial has been Approved!',
		'gstm_font_family'              => 'Poppins',
		'gs_submit_text'				=> 'Submit',

		// Spam Protection
		'gstm_enable_honeypot'          => 'on',
		'gstm_enable_recaptcha'         => 'off',
		'gstm_recaptcha_site_key'       => '',
		'gstm_recaptcha_secret_key'     => '',

		// Rate Limiting
		'gstm_enable_rate_limit'        => 'on',
		'gstm_submission_limit'         => '5',
		'gstm_limit_duration'           => '60', // in minutes

		// File Upload Security
		'gstm_max_file_size'            => '2', // in MB
		'gstm_allowed_file_types'       => 'jpg,jpeg,png',
	);

	return $defaults;
}

/**
 * CSS class for admin field-editor rows (hidden when field is disabled).
 *
 * @param string $value Saved visibility value ('on' or empty).
 * @return string
 */
function gstm_field_row_hidden_class( $value ) {
	return ( 'on' === $value ) ? '' : 'hidden';
}

function get_default_form_switchers() {
	return array(
		'gstm_title'           => 'on',
		'gstm_content'         => 'on',
		'gstm_name'            => 'on',
		'gstm_rating'          => 'on',
		'gstm_email'           => 'on',
		'gstm_address'         => 'on',
		'gstm_phone'           => 'on',
		'gstm_designation'     => 'on',
		'gstm_company_name'    => 'on',
		'gstm_company_logo'    => 'on',
		'gstm_video_url'       => 'on',
		'gstm_company_url'     => 'on',
		'gstm_social_profiles' => 'on',
		'gstm_categories' 	   => 'on',
		'gstm_image'           => 'on',
	);
}

function get_border_style_options( $gstm_input_type ) {
	$border_styles = array(
		'solid'  => 'Solid',
		'dashed' => 'Dashed',
		'dotted' => 'Dotted',
		'double' => 'Double',
		'inset'  => 'Inset',
		'outset' => 'Outset',
		'groove' => 'Groove',
		'ridge'  => 'Ridge',
		'none'   => 'None',
	);

	$options = '';
	foreach ( $border_styles as $value => $label ) {
		$options .= sprintf( '<option value="%s" %s>%s</option>', esc_attr($value), selected($gstm_input_type, $value, false), esc_html($label) );
	}

	return $options;
}

function gstm_inline_style( $css ) {
	if ( !empty($css) ) $css = minimize_css_simple($css);
	if ( !empty($css) ) wp_add_inline_style( 'gstm-public-css', wp_strip_all_tags($css) );
}

function minimize_css_simple( $css ) {
	// https://datayze.com/howto/minify-css-with-php
	$css = preg_replace( '/\/\*((?!\*\/).)*\*\//', '', $css ); // negative look ahead
	$css = preg_replace( '/\s{2,}/', ' ', $css );
	$css = preg_replace( '/\s*([:;{}])\s*/', '$1', $css );
	$css = preg_replace( '/;}/', '}', $css );
	return $css;
}

function get_form_settings( $form_id ) {
	$settings = get_post_meta( $form_id, 'gstm_form_data', true );
	if ( ! is_array( $settings ) ) {
		$settings = array();
	}
	$settings = wp_parse_args( $settings, allow_defauls() );

	if ( ! empty( $settings['gstm_category_lebel'] ) && preg_match( '/cate[a-z]ories/i', $settings['gstm_category_lebel'] ) ) {
		$settings['gstm_category_lebel'] = preg_replace( '/cate[a-z]ories/i', 'Categories', $settings['gstm_category_lebel'] );
	}

	return gstm_free_form_limits( $settings );
}

/**
 * Settings printed into the public data-settings attribute.
 *
 * This reaches every visitor, so it is an explicit list: never merge the saved
 * form settings in here, they hold the reCAPTCHA secret and notification emails.
 *
 * @param int        $form_id   Form post ID.
 * @param array|null $form_data Optional raw settings (preview/unsaved).
 * @return array
 */
function gstm_prepare_form_settings( $form_id, $form_data = null ) {
	$form_id   = absint( $form_id );
	$form_data = null === $form_data ? get_form_settings( $form_id ) : wp_parse_args( (array) $form_data, allow_defauls() );

	$redirect_url = '';
	if ( ! empty( $form_data['redirect_option'] ) && 'new-page' === $form_data['redirect_option'] && ! empty( $form_data['gstm_pages'] ) ) {
		$redirect_url = get_permalink( absint( $form_data['gstm_pages'] ) );
	} elseif ( ! empty( $form_data['redirect_option'] ) && 'custom-url' === $form_data['redirect_option'] && ! empty( $form_data['gstm_custom_url'] ) ) {
		$redirect_url = esc_url_raw( $form_data['gstm_custom_url'] );
	}

	return array(
		'id'                   => 'gstm_form_' . $form_id,
		'form_id'              => $form_id,
		'ajax_toggle'          => ( isset( $form_data['ajax_toggle'] ) && 'off' === $form_data['ajax_toggle'] ) ? 'off' : 'on',
		'redirect_url'         => $redirect_url,
		'ajax_url'             => admin_url( 'admin-ajax.php' ),
		'nonce'                => wp_create_nonce( 'gstm_form_submission_nonce' ),
		'recaptcha_enabled'    => $form_data['gstm_enable_recaptcha'] ?? 'off',
		'recaptcha_site_key'   => $form_data['gstm_recaptcha_site_key'] ?? '',
		'gstm_char_counter'    => $form_data['gstm_char_counter'] ?? 'on',
		'gstm_enable_honeypot' => $form_data['gstm_enable_honeypot'] ?? 'on',
	);
}

/**
 * Enqueue Google reCAPTCHA v3 when enabled for a form.
 *
 * @param array $form_data Form settings.
 */
function gstm_maybe_enqueue_recaptcha( $form_data ) {
	if (
		! empty( $form_data['gstm_enable_recaptcha'] )
		&& 'on' === $form_data['gstm_enable_recaptcha']
		&& ! empty( $form_data['gstm_recaptcha_site_key'] )
	) {
		wp_enqueue_script(
			'gstm-recaptcha',
			'https://www.google.com/recaptcha/api.js?render=' . rawurlencode( $form_data['gstm_recaptcha_site_key'] ),
			array(),
			null,
			true
		);
	}
}

/**
 * Whether the per-IP submission limit applies to a form.
 *
 * The builder has no rate-limit control, so every saved form carries the old
 * "off" default. The limit is therefore on for all forms; turn it off with the
 * `gstm_rate_limit_enabled` filter (limit and window still come from the settings).
 *
 * @param int   $form_id Form post ID.
 * @param array $data    Form settings.
 * @return bool
 */
function gstm_rate_limit_enabled( $form_id, $data = array() ) {
	return (bool) apply_filters( 'gstm_rate_limit_enabled', true, absint( $form_id ), $data );
}

/**
 * Shared submission validation (AJAX + non-AJAX).
 *
 * @param int $form_id Form post ID.
 * @return array{ok:bool,spam:bool,message:string}
 */
function gstm_validate_form_submission( $form_id ) {
	$data    = get_form_settings( $form_id );
	$success = ! empty( $data['sm_label'] ) ? $data['sm_label'] : __( 'Thank you for your submission.', 'gs-testimonial' );

	if ( ! empty( $data['gstm_enable_honeypot'] ) && 'on' === $data['gstm_enable_honeypot'] ) {
		if ( ! empty( $_POST['gstm_website_url_hp'] ) ) {
			return array(
				'ok'      => false,
				'spam'    => true,
				'message' => $success,
			);
		}
	}

	if ( ! empty( $data['gstm_enable_recaptcha'] ) && 'on' === $data['gstm_enable_recaptcha'] ) {
		$recaptcha_secret = $data['gstm_recaptcha_secret_key'] ?? '';
		$recaptcha_token  = isset( $_POST['gstm_recaptcha_token'] ) ? sanitize_text_field( wp_unslash( $_POST['gstm_recaptcha_token'] ) ) : '';

		if ( empty( $recaptcha_secret ) || empty( $recaptcha_token ) ) {
			return array(
				'ok'      => false,
				'spam'    => false,
				'message' => __( 'Spam protection check failed. Please refresh and try again.', 'gs-testimonial' ),
			);
		}

		$verify_response = wp_remote_post(
			'https://www.google.com/recaptcha/api/siteverify',
			array(
				'body' => array(
					'secret'   => $recaptcha_secret,
					'response' => $recaptcha_token,
					'remoteip' => gstm_get_client_ip(),
				),
			)
		);

		if ( is_wp_error( $verify_response ) ) {
			return array(
				'ok'      => false,
				'spam'    => false,
				'message' => __( 'Unable to reach reCAPTCHA server.', 'gs-testimonial' ),
			);
		}

		$response_data = json_decode( wp_remote_retrieve_body( $verify_response ) );

		if ( ! $response_data || ! $response_data->success || ( isset( $response_data->score ) && $response_data->score < 0.5 ) ) {
			return array(
				'ok'      => false,
				'spam'    => false,
				'message' => __( 'Spam detected by reCAPTCHA. Submission blocked.', 'gs-testimonial' ),
			);
		}
	}

	if ( gstm_rate_limit_enabled( $form_id, $data ) ) {
		$user_ip       = gstm_get_client_ip();
		$limit         = max( 1, (int) ( $data['gstm_submission_limit'] ?? 5 ) );
		$duration      = max( 1, (int) ( $data['gstm_limit_duration'] ?? 60 ) );
		$transient_key = 'gstm_rl_' . md5( $user_ip . $form_id );
		$current_count = (int) get_transient( $transient_key );

		if ( $current_count >= $limit ) {
			return array(
				'ok'      => false,
				'spam'    => false,
				'message' => sprintf(
					/* translators: %d: minutes */
					__( 'Too many submissions. Please try again after %d minutes.', 'gs-testimonial' ),
					$duration
				),
			);
		}
	}

	if ( ! empty( $_FILES ) ) {
		$max_size_mb = (float) ( $data['gstm_max_file_size'] ?? 2 );
		$max_size_b  = $max_size_mb * 1024 * 1024;
		$allowed_ext = gstm_form_allowed_extensions( $form_id );

		if ( ! function_exists( 'wp_check_filetype_and_ext' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		foreach ( $_FILES as $file ) {
			if ( empty( $file['name'] ) || ! is_string( $file['name'] ) ) {
				continue;
			}
			if ( empty( $file['tmp_name'] ) || ! is_uploaded_file( $file['tmp_name'] ) ) {
				return array(
					'ok'      => false,
					'spam'    => false,
					'message' => __( 'The uploaded file is not valid.', 'gs-testimonial' ),
				);
			}
			if ( ! empty( $file['size'] ) && $file['size'] > $max_size_b ) {
				return array(
					'ok'      => false,
					'spam'    => false,
					'message' => sprintf(
						/* translators: 1: file name, 2: max MB */
						__( 'File "%1$s" is too large. Max allowed size is %2$sMB.', 'gs-testimonial' ),
						$file['name'],
						$max_size_mb
					),
				);
			}
			$checked  = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'] );
			$file_ext = strtolower( (string) ( $checked['ext'] ?? '' ) );
			if ( ! in_array( $file_ext, $allowed_ext, true ) ) {
				return array(
					'ok'      => false,
					'spam'    => false,
					'message' => sprintf(
						/* translators: 1: extension, 2: allowed list */
						__( 'File type "%1$s" is not allowed. Allowed types: %2$s.', 'gs-testimonial' ),
						$file_ext,
						implode( ', ', $allowed_ext )
					),
				);
			}
		}
	}

	$field_error = gstm_validate_submission_fields( $data );
	if ( '' !== $field_error ) {
		return array(
			'ok'      => false,
			'spam'    => false,
			'message' => $field_error,
		);
	}

	if ( empty( $_POST['gstm_checkbox'] ) ) {
		return array(
			'ok'      => false,
			'spam'    => false,
			'message' => __( 'Please agree to publish the testimonial on the website.', 'gs-testimonial' ),
		);
	}

	return array(
		'ok'      => true,
		'spam'    => false,
		'message' => '',
	);
}

/**
 * Submission fields: toggle key => POST key, required toggle, label setting, type.
 *
 * @return array<string, array{post:string, required:string, label:string, type:string}>
 */
function gstm_get_submission_fields() {
	return array(
		'gstm_title'           => array( 'post' => 'gstm_name_title', 'required' => 'gstm_title_checkbox', 'label' => 'gstm_title_label', 'type' => 'text' ),
		'gstm_content'         => array( 'post' => 'gstm_name_content', 'required' => 'gstm_content_checkbox', 'label' => 'gstm_content_label', 'type' => 'content' ),
		'gstm_name'            => array( 'post' => 'gstm_client_name', 'required' => 'gstm_reviewer_checkbox', 'label' => 'gstm_reviewer_label', 'type' => 'text' ),
		'gstm_rating'          => array( 'post' => 'gs_t_rating', 'required' => 'gstm_rating_checkbox', 'label' => 'gstm_rating_label', 'type' => 'text' ),
		'gstm_email'           => array( 'post' => 'gstm_client_email_address', 'required' => 'gstm_email_checkbox', 'label' => 'gstm_email_label', 'type' => 'email' ),
		'gstm_address'         => array( 'post' => 'gstm_client_address', 'required' => 'gstm_address_checkbox', 'label' => 'gstm_address_label', 'type' => 'text' ),
		'gstm_phone'           => array( 'post' => 'gstm_client_phone', 'required' => 'gstm_phone_checkbox', 'label' => 'gstm_phone_label', 'type' => 'text' ),
		'gstm_designation'     => array( 'post' => 'gstm_client_design', 'required' => 'gstm_designation_checkbox', 'label' => 'gstm_designation_label', 'type' => 'text' ),
		'gstm_company_name'    => array( 'post' => 'gstm_client_company', 'required' => 'gstm_company_checkbox', 'label' => 'gstm_company_label', 'type' => 'text' ),
		'gstm_company_url'     => array( 'post' => 'gstm_company_url_info', 'required' => 'gstm_company_url_checkbox', 'label' => 'gstm_company_url_label', 'type' => 'url' ),
		'gstm_video_url'       => array( 'post' => 'gstm_video_url_info', 'required' => 'gstm_video_url_checkbox', 'label' => 'gstm_video_url_label', 'type' => 'url' ),
		'gstm_company_logo'    => array( 'post' => 'company_logo_file', 'required' => 'gstm_company_logo_checkbox', 'label' => 'gstm_company_logo_label', 'type' => 'file' ),
		'gstm_image'           => array( 'post' => 'rudr_img_file', 'required' => 'gstm_reviewer_img_checkbox', 'label' => 'gstm_reviewer_img_lebel', 'type' => 'file' ),
		'gstm_social_profiles' => array( 'post' => 'gs_t_social_profiles', 'required' => 'gstm_social_checkbox', 'label' => 'gstm_social_lebel', 'type' => 'social' ),
		'gstm_categories'      => array( 'post' => 'testimonial_categories', 'required' => 'gstm_category_checkbox', 'label' => 'gstm_category_lebel', 'type' => 'list' ),
	);
}

/**
 * Unslashed string from $_POST; anything other than a string reads as empty.
 *
 * @param string $key POST key.
 * @return string
 */
function gstm_post_string( $key ) {
	return ( isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ) ? trim( wp_unslash( $_POST[ $key ] ) ) : '';
}

/**
 * Social profile rows from $_POST as icon => URL.
 *
 * @return array<string, string>
 */
function gstm_get_posted_social_profiles() {
	$raw = ( isset( $_POST['gs_t_social_profiles'] ) && is_array( $_POST['gs_t_social_profiles'] ) ) ? wp_unslash( $_POST['gs_t_social_profiles'] ) : array();

	$icons = ( isset( $raw['icon'] ) && is_array( $raw['icon'] ) ) ? $raw['icon'] : array();
	$urls  = ( isset( $raw['url'] ) && is_array( $raw['url'] ) ) ? $raw['url'] : array();

	$profiles = array();
	foreach ( $icons as $index => $icon ) {
		if ( ! is_string( $icon ) || ! isset( $urls[ $index ] ) || ! is_string( $urls[ $index ] ) ) {
			continue;
		}
		$icon = sanitize_text_field( $icon );
		$url  = sanitize_url( $urls[ $index ] );
		if ( '' !== $icon && '' !== $url ) {
			$profiles[ $icon ] = $url;
		}
	}

	return $profiles;
}

/**
 * Server-side field rules. The browser's `required` and `maxlength` are only hints.
 *
 * @param array $data Form settings.
 * @return string Error message, or an empty string when the fields are valid.
 */
function gstm_validate_submission_fields( array $data ) {
	$limits = apply_filters(
		'gstm_submission_field_limits',
		array(
			'text'    => 255,
			'email'   => 254,
			'url'     => 2048,
			'content' => 5000,
		)
	);

	foreach ( gstm_get_submission_fields() as $toggle => $field ) {
		if ( ! gstm_field_is_enabled( $toggle, $data ) ) {
			continue;
		}

		$label = ! empty( $data[ $field['label'] ] ) ? $data[ $field['label'] ] : __( 'This field', 'gs-testimonial' );

		switch ( $field['type'] ) {
			case 'file':
				$has_value = isset( $_FILES[ $field['post'] ]['name'] ) && is_string( $_FILES[ $field['post'] ]['name'] ) && '' !== $_FILES[ $field['post'] ]['name'];
				break;
			case 'social':
				$has_value = (bool) gstm_get_posted_social_profiles();
				break;
			case 'list':
				$has_value = ! empty( $_POST[ $field['post'] ] ) && is_array( $_POST[ $field['post'] ] ) && array_filter( array_map( 'absint', $_POST[ $field['post'] ] ) );
				break;
			default:
				$has_value = '' !== gstm_post_string( $field['post'] );
		}

		if ( ! $has_value ) {
			if ( ! empty( $data[ $field['required'] ] ) && 'on' === $data[ $field['required'] ] ) {
				/* translators: %s: field label */
				return sprintf( __( '%s is required.', 'gs-testimonial' ), $label );
			}
			continue;
		}

		if ( isset( $limits[ $field['type'] ] ) && \GSTM\gstm_str_length( gstm_post_string( $field['post'] ) ) > (int) $limits[ $field['type'] ] ) {
			/* translators: %s: field label */
			return sprintf( __( '%s is too long.', 'gs-testimonial' ), $label );
		}

		if ( 'email' === $field['type'] && ! is_email( gstm_post_string( $field['post'] ) ) ) {
			/* translators: %s: field label */
			return sprintf( __( '%s is not a valid email address.', 'gs-testimonial' ), $label );
		}
	}

	$identity_fields = array(
		'gstm_title'   => 'gstm_name_title',
		'gstm_content' => 'gstm_name_content',
		'gstm_name'    => 'gstm_client_name',
	);
	foreach ( $identity_fields as $toggle => $post_key ) {
		if ( gstm_field_is_enabled( $toggle, $data ) && '' !== trim( wp_strip_all_tags( gstm_post_string( $post_key ) ) ) ) {
			return '';
		}
	}

	return __( 'Please fill in the form before submitting.', 'gs-testimonial' );
}

/**
 * Bump rate-limit counter after a successful insert.
 *
 * @param int $form_id Form post ID.
 */
function gstm_bump_submission_rate_limit( $form_id ) {
	$data = get_form_settings( $form_id );
	if ( ! gstm_rate_limit_enabled( $form_id, $data ) ) {
		return;
	}
	$user_ip       = gstm_get_client_ip();
	$duration      = max( 1, (int) ( $data['gstm_limit_duration'] ?? 60 ) );
	$transient_key = 'gstm_rl_' . md5( $user_ip . $form_id );
	$current_count = (int) get_transient( $transient_key );
	set_transient( $transient_key, $current_count + 1, $duration * MINUTE_IN_SECONDS );
}

/**
 * Build all form field HTML for theme templates.
 *
 * @param array $config layout, form_id.
 * @param array $scope  Variables from theme template (get_defined_vars()).
 * @return array{html: array<string, string>, order: string[]}
 */
function gstm_build_field_html( array $config, array $scope ) {
	if ( ! class_exists( __NAMESPACE__ . '\\Field_Renderer' ) ) {
		require_once GSTM_PLUGIN_DIR . 'includes/form-submission/class-field-renderer.php';
	}
	return Field_Renderer::build_from_scope( $config, $scope );
}

/**
 * Font Awesome social icon class names for the social profiles repeater.
 *
 * @return string[]
 */
function gstm_get_social_icons() {
	static $icons = null;
	if ( is_array( $icons ) ) {
		return $icons;
	}
	$icons = include GSTM_PLUGIN_DIR . 'includes/form-submission/social-icons.php';
	if ( ! is_array( $icons ) ) {
		$icons = array();
	}
	return $icons;
}

/**
 * The social icon <option> list, printed once per page in a <template>.
 *
 * Every social row on a front-end form used to carry all ~470 icon options (about 23 KB per
 * row, two rows per form). Rows now print only the placeholder option and gsmtm-metabox.js
 * copies these options in when the select is opened.
 *
 * @return string Template markup the first time it is asked for, then ''.
 */
function gstm_social_icon_options_template() {
	static $printed = false;

	if ( $printed ) {
		return '';
	}
	$printed = true;

	$options = '';
	foreach ( gstm_get_social_icons() as $icon ) {
		$options .= sprintf( '<option value="%1$s">%1$s</option>', esc_attr( $icon ) );
	}

	return '<template id="gstm-social-icon-options">' . $options . '</template>';
}

function gstm_normalize_submission_status( $status ) {
	$status  = sanitize_key( (string) $status );
	$allowed = array( 'draft', 'pending', 'private', 'publish' );
	return in_array( $status, $allowed, true ) ? $status : 'draft';
}

function gstm_sanitize_font_family( $family ) {
	$family = sanitize_text_field( (string) $family );
	if ( '' === $family || ! class_exists( '\GSTM\GSTM_SEC_Shortcode_Fonts' ) ) {
		return '';
	}
	$fonts = array_keys( \GSTM\GSTM_SEC_Shortcode_Fonts::get_fonts() );
	return in_array( $family, $fonts, true ) ? $family : '';
}

function gstm_form_allowed_extensions( $form_id ) {
	$data = $form_id ? get_form_settings( $form_id ) : array();
	$raw  = strtolower( (string) ( $data['gstm_allowed_file_types'] ?? 'jpg,jpeg,png' ) );
	$exts = array();
	foreach ( explode( ',', str_replace( ' ', '', $raw ) ) as $ext ) {
		$ext = preg_replace( '/[^a-z0-9]/', '', $ext );
		if ( $ext !== '' ) {
			$exts[] = $ext;
		}
	}
	return $exts ? array_values( array_unique( $exts ) ) : array( 'jpg', 'jpeg', 'png' );
}

function gstm_allowed_image_mimes( $form_id ) {
	$allowed_ext = gstm_form_allowed_extensions( $form_id );
	$mimes       = array();
	foreach ( wp_get_mime_types() as $exts => $mime ) {
		if ( 0 !== strpos( (string) $mime, 'image/' ) ) {
			continue;
		}
		$keep = array_values( array_intersect( explode( '|', $exts ), $allowed_ext ) );
		if ( $keep ) {
			$mimes[ implode( '|', $keep ) ] = $mime;
		}
	}
	return $mimes;
}

function gstm_insert_post()
{

	$form_id = isset($_POST['form_id']) ? absint( wp_unslash($_POST['form_id']) ) : 0;
	$data    = get_form_settings($form_id);
	$post_status = gstm_normalize_submission_status( $data['gstm_status_options'] ?? 'draft' );

	// Only fields switched on in this form are saved, whatever the request contains.
	$value = function ( $toggle, $post_key ) use ( $data ) {
		return gstm_field_is_enabled( $toggle, $data ) ? gstm_post_string( $post_key ) : '';
	};

	$rudr_img_attach_id = gstm_field_is_enabled( 'gstm_image', $data ) ? gstm_upload_image( 'rudr_img_file' ) : '';
	$company_logo_id    = gstm_field_is_enabled( 'gstm_company_logo', $data ) ? gstm_upload_image( 'company_logo_file', true ) : '';

	$profiles = gstm_field_is_enabled( 'gstm_social_profiles', $data ) ? gstm_get_posted_social_profiles() : array();

	$cat_ids = array();
	if ( gstm_field_is_enabled( 'gstm_categories', $data ) && ! empty( $_POST['testimonial_categories'] ) && is_array( $_POST['testimonial_categories'] ) ) {
		$cat_ids = array_values( array_filter( array_map( 'absint', wp_unslash( $_POST['testimonial_categories'] ) ) ) );
	}

	$client_name       = sanitize_text_field( $value( 'gstm_name', 'gstm_client_name' ) );
	$gstm_name_title   = sanitize_text_field( $value( 'gstm_title', 'gstm_name_title' ) );
	$gstm_name_content = wp_kses_post( $value( 'gstm_content', 'gstm_name_content' ) );

	// Visitors must not be able to run shortcodes: the single page uses the_content().
	$gstm_name_content = str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), $gstm_name_content );

	$rating_raw = $value( 'gstm_rating', 'gs_t_rating' );
	$rating     = '' !== $rating_raw ? \GSTM\gstm_normalize_rating( $rating_raw ) : '';

	$video_url = sanitize_url( $value( 'gstm_video_url', 'gstm_video_url_info' ) );
	if ( $video_url && 'video_by_url' !== ( $data['record_video'] ?? '' ) ) {
		// Recorded videos always live in this site's uploads.
		$uploads = wp_get_upload_dir();
		if ( 0 !== strpos( $video_url, trailingslashit( $uploads['baseurl'] ) ) ) {
			$video_url = '';
		}
	}

	$meta_input = array(
		'gs_t_client_name'          => $client_name,
		'gs_t_client_company'       => sanitize_text_field( $value( 'gstm_company_name', 'gstm_client_company' ) ),
		'gs_t_client_design'        => sanitize_text_field( $value( 'gstm_designation', 'gstm_client_design' ) ),
		'gs_t_rating'               => $rating,
		'gs_t_client_email_address' => sanitize_email( $value( 'gstm_email', 'gstm_client_email_address' ) ),
		'gs_t_client_location'      => sanitize_text_field( $value( 'gstm_address', 'gstm_client_address' ) ),
		'gs_t_client_phone'         => sanitize_text_field( $value( 'gstm_phone', 'gstm_client_phone' ) ),
		'gs_t_website_url'          => sanitize_url( $value( 'gstm_company_url', 'gstm_company_url_info' ) ),
		'gs_t_video_url'            => $video_url,
		'rudr_img'                  => $rudr_img_attach_id ? absint( $rudr_img_attach_id ) : '',
		'company_logo'              => $company_logo_id ? absint( $company_logo_id ) : '',
		'gs_t_social_profiles'      => $profiles,
		'gs_t_publish_testi'        => sanitize_text_field( gstm_post_string( 'gstm_checkbox' ) ),
		'_gstm_form_id'             => $form_id,
	);

	// wp_insert_post() expects slashed data and removes the slashes again,
	// so a backslash typed by the visitor would otherwise be lost.
	$post_id = wp_insert_post( wp_slash( array(
		'post_title'   => '' !== $gstm_name_title ? $gstm_name_title : $client_name,
		'post_content' => $gstm_name_content,
		'post_status'  => $post_status,
		'post_type'    => 'gs_testimonial',
		'meta_input'   => $meta_input,
	) ) );

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return new \WP_Error( 'gstm_insert_failed', __( 'Could not save your testimonial. Please try again.', 'gs-testimonial' ) );
	}

	if ( ! empty( $cat_ids ) ) {
		wp_set_object_terms( $post_id, $cat_ids, 'gs_testimonial_category', false );
	}

	if ( $rudr_img_attach_id ) {
		set_post_thumbnail( $post_id, $rudr_img_attach_id );
	}

	if ( $video_url ) {
		$video_attachment = attachment_url_to_postid( $video_url );
		if ( $video_attachment ) {
			delete_post_meta( $video_attachment, '_gstm_pending_video' );
		}
	}

	return $post_id;
}


/**
 * Default message body for a notification type.
 *
 * @param string $type admin|awaiting|approval.
 * @return string
 */
function gstm_get_default_notification_body( $type ) {
	$bodies = array(
		'admin'    => '<h2 style="text-align: center; font-size: 24px;">New Testimonial</h2><p>{name} submitted a new testimonial on {site_name}.</p><p><strong>{title}</strong></p>{content}<p>Rating: {rating}<br>Email: {email}</p>',
		'awaiting' => '<h2 style="text-align: center; font-size: 24px;">Thank You!</h2><p>Hi {name},<br>We received your testimonial and will review it shortly. We will let you know once it is approved.</p><p>Thank you!</p>',
		'approval' => '<h2 style="text-align: center; font-size: 24px;">Congrats, Your Testimonial Approved!</h2><p>Hi {name},<br>Congratulations! We are delighted to inform you that your testimonial has been approved. We appreciate your input and value your loyalty. You can now view it on the website.</p><p>Thank you!</p>',
	);

	return $bodies[ $type ] ?? '';
}

/**
 * Replace {placeholders} in a notification.
 *
 * @param string $text    Text holding placeholders.
 * @param int    $post_id Testimonial ID.
 * @param bool   $is_html Whether the result is HTML (values are escaped) or plain text.
 * @return string
 */
function gstm_replace_notification_placeholders( $text, $post_id, $is_html = true ) {
	$values = array(
		'{name}'      => (string) get_post_meta( $post_id, 'gs_t_client_name', true ),
		'{email}'     => (string) get_post_meta( $post_id, 'gs_t_client_email_address', true ),
		'{rating}'    => (string) get_post_meta( $post_id, 'gs_t_rating', true ),
		'{title}'     => (string) get_post_field( 'post_title', $post_id, 'raw' ),
		'{site_name}' => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
		'{site_url}'  => home_url( '/' ),
	);
	$content = (string) get_post_field( 'post_content', $post_id, 'raw' );

	if ( $is_html ) {
		$values              = array_map( 'esc_html', $values );
		$values['{content}'] = wp_kses_post( wpautop( $content ) );
	} else {
		$values['{content}'] = wp_strip_all_tags( $content );
	}

	return strtr( (string) $text, $values );
}

/**
 * Send one notification if its toggle is on.
 *
 * @param string $type    admin|awaiting|approval.
 * @param int    $form_id Form post ID.
 * @param int    $post_id Testimonial ID.
 * @return bool Whether an email was handed to wp_mail().
 */
function gstm_send_notification( $type, $form_id, $post_id ) {
	$data = get_form_settings( $form_id );

	$map = array(
		'admin'    => array( 'admin_toggle', 'notification_to', 'notification_from', 'notification_subject', 'gstm_admin_notification' ),
		'awaiting' => array( 'awaiting_notification', 'awaiting_notification_to', 'awaiting_notification_from', 'awaiting_notification_subject', 'gstm_awaiting_notification' ),
		'approval' => array( 'approval_notification', 'approval_notification_to', 'approval_notification_from', 'approval_notification_subject', 'gstm_approval_notification' ),
	);

	if ( ! isset( $map[ $type ] ) ) {
		return false;
	}

	list( $toggle, $to_key, $from_key, $subject_key, $body_key ) = $map[ $type ];

	if ( empty( $data[ $toggle ] ) || 'on' !== $data[ $toggle ] ) {
		return false;
	}

	$admin_email  = sanitize_email( get_option( 'admin_email' ) );
	$client_email = sanitize_email( (string) get_post_meta( $post_id, 'gs_t_client_email_address', true ) );
	$client_name  = sanitize_text_field( (string) get_post_meta( $post_id, 'gs_t_client_name', true ) );

	// Forms saved before {email} existed hold the admin address in these reviewer-facing fields.
	$to_raw = (string) ( $data[ $to_key ] ?? '' );
	if ( 'admin' !== $type && ( '' === trim( $to_raw ) || $to_raw === $admin_email ) ) {
		$to_raw = '{email}';
	}

	$recipients = array();
	foreach ( explode( ',', str_replace( '{email}', $client_email, $to_raw ) ) as $address ) {
		$address = sanitize_email( trim( $address ) );
		if ( $address && is_email( $address ) ) {
			$recipients[] = $address;
		}
	}
	if ( ! $recipients ) {
		return false;
	}

	// Older versions saved the approval subject as the default for every notification.
	$subject = (string) ( $data[ $subject_key ] ?? '' );
	if ( '' === $subject || ( 'approval' !== $type && 'Congratulations! Your Testimonial has been Approved!' === $subject ) ) {
		$defaults = array(
			'admin'    => 'New testimonial submitted on {site_name}',
			'awaiting' => 'We received your testimonial',
			'approval' => 'Congratulations! Your Testimonial has been Approved!',
		);
		$subject  = $defaults[ $type ];
	}
	$subject = str_replace( array( "\r", "\n" ), ' ', gstm_replace_notification_placeholders( $subject, $post_id, false ) );

	$body = ! empty( $data[ $body_key ] ) ? $data[ $body_key ] : gstm_get_default_notification_body( $type );
	$body = gstm_replace_notification_placeholders( $body, $post_id, true );

	$from_name  = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$from_email = $admin_email;
	$from_raw   = str_replace( array( '{', '}', '"', "\r", "\n" ), array( '', '', '', ' ', ' ' ), (string) ( $data[ $from_key ] ?? '' ) );
	if ( preg_match( '/[^\s<>]+@[^\s<>]+/', $from_raw, $match ) && is_email( $match[0] ) ) {
		$from_email = sanitize_email( $match[0] );
		$named      = trim( str_replace( $match[0], '', $from_raw ), " \t<>" );
		$from_name  = '' !== $named ? $named : $from_name;
	}

	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'From: ' . str_replace( array( '"', '<', '>' ), '', $from_name ) . ' <' . $from_email . '>',
	);

	if ( 'admin' === $type && $client_email ) {
		$headers[] = 'Reply-To: "' . str_replace( '"', '', $client_name ) . '" <' . $client_email . '>';
	}

	return wp_mail( $recipients, $subject, $body, $headers );
}

/**
 * Emails sent right after a submission. Approval is sent when the testimonial is published.
 *
 * @param int $form_id Form post ID.
 * @param int $post_id Testimonial ID.
 */
function gstm_mail_and_redirect( $form_id, $post_id ) {
	gstm_send_notification( 'admin', $form_id, $post_id );

	if ( 'publish' !== get_post_status( $post_id ) ) {
		gstm_send_notification( 'awaiting', $form_id, $post_id );
	}
}

/**
 * Success text after a same-page redirect.
 *
 * @param int $form_id Form post ID.
 * @return string
 */
function gstm_get_submission_notice( $form_id ) {
	$form_id = absint( $form_id );
	if ( ! $form_id || empty( $_GET['gstm_submitted'] ) || absint( wp_unslash( $_GET['gstm_submitted'] ) ) !== $form_id ) {
		return '';
	}

	$data = get_form_settings( $form_id );
	return ! empty( $data['sm_label'] ) ? $data['sm_label'] : __( 'Thank you for your submission.', 'gs-testimonial' );
}

/**
 * Redirect after a non-AJAX submission so a refresh does not insert again.
 *
 * @param int $form_id Form post ID.
 */
function gstm_redirect_after_submit( $form_id ) {
	$prepared = gstm_prepare_form_settings( $form_id );
	$target   = ! empty( $prepared['redirect_url'] ) ? $prepared['redirect_url'] : '';

	if ( $target ) {
		wp_redirect( $target );
		exit;
	}

	// The form posts back to its own page (action=""), so the current URL is the page to return to.
	$home   = wp_parse_url( home_url() );
	$origin = $home['scheme'] . '://' . $home['host'] . ( isset( $home['port'] ) ? ':' . $home['port'] : '' );
	$target = $origin . wp_unslash( $_SERVER['REQUEST_URI'] );

	wp_safe_redirect( add_query_arg( 'gstm_submitted', absint( $form_id ), $target ) );
	exit;
}


function gstm_get_form_themes($gstm_form_theme)
{
	$theme_styles = array(
		'theme-default'    => esc_html__('Default','gs-testimonial'),
		'theme-1'    	   => esc_html__('Theme 1','gs-testimonial'),
		'theme-2'    	   => esc_html__('Theme 2','gs-testimonial'),
		'theme-3'    	   => esc_html__('Theme 3','gs-testimonial'),
		'theme-4'    	   => esc_html__('Theme 4','gs-testimonial'),
		'theme-5'    	   => esc_html__('Theme 5','gs-testimonial')
	);

	$options = '';
	foreach ($theme_styles as $value => $label) {
		$options .= sprintf('<option value="%s" %s>%s</option>', esc_attr($value), selected($gstm_form_theme, $value, false), esc_html($label));
	}

	return $options;
}


function gstm_upload_image($file_key ,$img_id = false)
{
	if ( empty( $_FILES[ $file_key ]['name'] ) || empty( $_FILES[ $file_key ]['tmp_name'] ) || ! is_string( $_FILES[ $file_key ]['tmp_name'] ) || ! is_uploaded_file( $_FILES[ $file_key ]['tmp_name'] ) ) {
		return '';
	}

	$form_id = isset( $_POST['form_id'] ) ? absint( wp_unslash( $_POST['form_id'] ) ) : 0;
	$mimes   = gstm_allowed_image_mimes( $form_id );
	if ( ! $mimes ) {
		return '';
	}

	if ( ! function_exists( 'wp_check_filetype_and_ext' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}

	$file    = $_FILES[ $file_key ];
	$checked = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], $mimes );
	if ( empty( $checked['type'] ) || 0 !== strpos( $checked['type'], 'image/' ) ) {
		return '';
	}

	$settings = $form_id ? get_form_settings( $form_id ) : array();
	$max_mb   = (float) ( $settings['gstm_max_file_size'] ?? 2 );
	if ( $max_mb > 0 && ! empty( $file['size'] ) && $file['size'] > ( $max_mb * 1024 * 1024 ) ) {
		return '';
	}

	$movefile = wp_handle_upload(
		$file,
		array(
			'test_form' => false,
			'mimes'     => $mimes,
		)
	);

	if ( empty( $movefile['file'] ) || empty( $movefile['type'] ) || 0 !== strpos( $movefile['type'], 'image/' ) ) {
		if ( ! empty( $movefile['file'] ) && file_exists( $movefile['file'] ) ) {
			wp_delete_file( $movefile['file'] );
		}
		return '';
	}

	$attachment = array(
		'post_mime_type' => $movefile['type'],
		'post_title'     => sanitize_file_name( basename( $movefile['file'] ) ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	);
	$attach_id = wp_insert_attachment( $attachment, $movefile['file'] );

	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		wp_delete_file( $movefile['file'] );
		return '';
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$attach_data = wp_generate_attachment_metadata( $attach_id, $movefile['file'] );
	wp_update_attachment_metadata( $attach_id, $attach_data );
	return $attach_id;
}


/**
 * Legacy submit colors saved before theme-specific defaults — let theme CSS handle these.
 *
 * @param string $theme_key Theme key.
 * @return array<string, string[]>
 */
function gstm_get_legacy_submit_style_values( $theme_key ) {
	$legacy = array(
		'theme-1' => array(
			'gstm_submit_btn_bg'       => array( '#2563eb', '#1d4ed8', '#7b2fbe', '#6620a0', '#ca8a04' ),
			'gstm_submit_btn_bg_hover' => array( '#1d4ed8', '#6620a0' ),
		),
		'theme-2' => array(
			'gstm_submit_btn_bg'       => array( '#2563eb', '#1d4ed8', '#7b2fbe', '#6620a0', '#e8734a' ),
			'gstm_submit_btn_bg_hover' => array( '#1d4ed8', '#6620a0', '#d4612e' ),
		),
		'theme-3' => array(
			'gstm_submit_btn_bg'       => array( '#2563eb', '#1d4ed8', '#6620a0', '#e8734a', '#96391d' ),
			'gstm_submit_btn_bg_hover' => array( '#1d4ed8', '#6620a0', '#7f2f18' ),
		),
		'theme-4' => array(
			'gstm_submit_btn_bg'       => array( '#2563eb', '#1d4ed8', '#6620a0', '#6366f1', '#e8734a', '#96391d' ),
			'gstm_submit_btn_bg_hover' => array( '#1d4ed8', '#6620a0', '#4f46e5' ),
		),
		'theme-5' => array(
			'gstm_submit_btn_bg'       => array( '#2563eb', '#1d4ed8', '#6620a0', '#6366f1', '#7c3aed', '#e8734a' ),
			'gstm_submit_btn_bg_hover' => array( '#1d4ed8', '#6620a0', '#6d28d9', '#162d4a' ),
		),
	);

	return isset( $legacy[ $theme_key ] ) ? $legacy[ $theme_key ] : array();
}

/**
 * Emit inline submit styles only when the user chose a custom color (not theme default / legacy).
 *
 * @param array  $settings  Form settings.
 * @param string $style_key Setting key.
 * @return bool
 */
function gstm_should_emit_submit_style( $settings, $style_key ) {
	if ( empty( $settings[ $style_key ] ) ) {
		return false;
	}

	$theme_key = ! empty( $settings['gstm_form_theme'] ) ? sanitize_key( $settings['gstm_form_theme'] ) : 'theme-default';
	if ( 'theme-default' === $theme_key ) {
		return true;
	}

	$presets = gstm_get_theme_presets();
	$preset  = isset( $presets[ $theme_key ]['styles'][ $style_key ] ) ? $presets[ $theme_key ]['styles'][ $style_key ] : '';
	$value   = strtolower( (string) $settings[ $style_key ] );

	if ( $preset && $value === strtolower( (string) $preset ) ) {
		return false;
	}

	$legacy = gstm_get_legacy_submit_style_values( $theme_key );
	if ( ! empty( $legacy[ $style_key ] ) ) {
		foreach ( $legacy[ $style_key ] as $legacy_color ) {
			if ( $value === strtolower( (string) $legacy_color ) ) {
				return false;
			}
		}
	}

	return true;
}

/**
 * Emit inline wrapper border styles only when the user chose a custom value (not theme default / legacy).
 *
 * @param array  $settings  Form settings.
 * @param string $style_key Setting key.
 * @return bool
 */
function gstm_should_emit_border_style( $settings, $style_key ) {
	if ( ! isset( $settings[ $style_key ] ) || '' === (string) $settings[ $style_key ] ) {
		return false;
	}

	if ( 'gstm_border_width' === $style_key && '0' === (string) $settings[ $style_key ] ) {
		return false;
	}

	if ( 'gstm_border_color' === $style_key && 'transparent' === strtolower( (string) $settings[ $style_key ] ) ) {
		return false;
	}

	$theme_key = ! empty( $settings['gstm_form_theme'] ) ? sanitize_key( $settings['gstm_form_theme'] ) : 'theme-default';
	if ( 'theme-default' === $theme_key ) {
		return true;
	}

	$presets = gstm_get_theme_presets();
	$preset  = isset( $presets[ $theme_key ]['styles'][ $style_key ] ) ? $presets[ $theme_key ]['styles'][ $style_key ] : '';
	$value   = strtolower( (string) $settings[ $style_key ] );

	if ( '' !== (string) $preset && $value === strtolower( (string) $preset ) ) {
		return false;
	}

	$preset_width = isset( $presets[ $theme_key ]['styles']['gstm_border_width'] ) ? (string) $presets[ $theme_key ]['styles']['gstm_border_width'] : '';
	if ( '0' === $preset_width ) {
		if ( 'gstm_border_width' === $style_key && in_array( $value, array( '1', '2', '3' ), true ) ) {
			return false;
		}
		if ( 'gstm_border_type' === $style_key && 'solid' === $value ) {
			return false;
		}
		if ( 'gstm_border_color' === $style_key ) {
			$legacy_border_colors = array( '#d1d5db', '#e2e2e2', '#e5e7eb', '#030d1e', '#000', '#000000', '#111827' );
			if ( in_array( $value, $legacy_border_colors, true ) ) {
				return false;
			}
		}
	}

	return true;
}

/**
 * Emit inline wrapper padding only when the user chose a custom value (not theme default / legacy).
 *
 * @param array  $settings  Form settings.
 * @param string $style_key Setting key.
 * @return bool
 */
/**
 * Whether a frontend field is enabled in form settings.
 *
 * @param string $field_key Field toggle key (e.g. gstm_name).
 * @param array  $settings  Form settings.
 * @return bool
 */
function gstm_field_is_enabled( $field_key, $settings ) {
	return is_array( $settings ) && 'on' === ( $settings[ $field_key ] ?? '' );
}

/**
 * Ordered visible fields for a theme section/column/row.
 *
 * @param string[] $group_fields Fields in the section.
 * @param string[] $field_order  Global field order.
 * @param int      $form_id      Form post ID.
 * @return string[]
 */
function gstm_get_visible_group_fields( array $group_fields, array $field_order, $form_id ) {
	$settings = get_form_settings( absint( $form_id ) );
	$ordered  = array_values( array_intersect( $field_order, $group_fields ) );

	return array_values(
		array_filter(
			$ordered,
			function ( $field ) use ( $settings ) {
				return gstm_field_is_enabled( $field, $settings );
			}
		)
	);
}

/**
 * Emit inline wrapper background only when the user chose a custom value.
 *
 * @param array $settings Form settings.
 * @return bool
 */
function gstm_should_emit_form_background( $settings ) {
	if ( ! isset( $settings['gstm_form_background'] ) || '' === trim( (string) $settings['gstm_form_background'] ) ) {
		return false;
	}

	$value = strtolower( trim( (string) $settings['gstm_form_background'] ) );
	if ( in_array( $value, array( 'transparent', 'none' ), true ) ) {
		return false;
	}

	$theme_key = ! empty( $settings['gstm_form_theme'] ) ? sanitize_key( $settings['gstm_form_theme'] ) : 'theme-default';
	if ( 'theme-default' === $theme_key ) {
		return true;
	}

	$presets = gstm_get_theme_presets();
	$preset  = isset( $presets[ $theme_key ]['styles']['gstm_form_background'] )
		? strtolower( trim( (string) $presets[ $theme_key ]['styles']['gstm_form_background'] ) )
		: '';

	if ( '' !== $preset && $value === $preset ) {
		return false;
	}

	$legacy = array( '#ffffff', '#fff', '#f3f4f6', '#f0eeff', '#f8fafc' );
	if ( '' === $preset && in_array( $value, $legacy, true ) ) {
		return false;
	}

	return true;
}

/**
 * Emit inline wrapper box-shadow only when the user chose a custom value.
 *
 * @param array $settings Form settings.
 * @return bool
 */
function gstm_should_emit_box_shadow( $settings ) {
	if ( empty( $settings['box_shadow'] ) || 'none' === $settings['box_shadow'] ) {
		return false;
	}

	$theme_key = ! empty( $settings['gstm_form_theme'] ) ? sanitize_key( $settings['gstm_form_theme'] ) : 'theme-default';
	if ( 'theme-default' === $theme_key ) {
		return true;
	}

	$presets = gstm_get_theme_presets();
	$preset  = isset( $presets[ $theme_key ]['styles']['box_shadow'] )
		? (string) $presets[ $theme_key ]['styles']['box_shadow']
		: '';

	if ( '' !== $preset && (string) $settings['box_shadow'] === $preset ) {
		return false;
	}

	if ( 'none' === $preset && 'outset' === (string) $settings['box_shadow'] ) {
		return false;
	}

	return true;
}

function gstm_should_emit_padding_style( $settings, $style_key ) {
	if ( ! isset( $settings[ $style_key ] ) || '' === (string) $settings[ $style_key ] || '0' === (string) $settings[ $style_key ] ) {
		return false;
	}

	$theme_key = ! empty( $settings['gstm_form_theme'] ) ? sanitize_key( $settings['gstm_form_theme'] ) : 'theme-default';
	if ( 'theme-default' === $theme_key ) {
		return true;
	}

	$presets = gstm_get_theme_presets();
	$preset  = isset( $presets[ $theme_key ]['styles'][ $style_key ] ) ? (string) $presets[ $theme_key ]['styles'][ $style_key ] : '';
	$value   = (string) $settings[ $style_key ];

	if ( '' !== $preset && $value === $preset ) {
		return false;
	}

	$all_preset_zero = true;
	foreach ( array( 'gstm_padding_top', 'gstm_padding_right', 'gstm_padding_bottom', 'gstm_padding_left' ) as $pad_key ) {
		$p = isset( $presets[ $theme_key ]['styles'][ $pad_key ] ) ? (string) $presets[ $theme_key ]['styles'][ $pad_key ] : '';
		if ( '0' !== $p && '' !== $p ) {
			$all_preset_zero = false;
			break;
		}
	}

	if ( $all_preset_zero && in_array( $value, array( '24', '28', '32', '36', '40' ), true ) ) {
		return false;
	}

	return true;
}

/**
 * Returns predefined style + field presets for each form theme.
 * Each entry defines: style values, field visibility, and per-field column widths.
 */
function gstm_get_theme_presets() {
    return [

        // ------------------------------------------------------------------
        // Default: Classic label-left / input-right, white card, purple CTA
        // ------------------------------------------------------------------
        'theme-default' => [
            'styles' => [
                'gstm_form_background'      => '#f0eeff',
                'gstm_label_color'          => '#333333',
                'gstm_font_family'          => 'Poppins',
                'gstm_border_width'         => '0',
                'gstm_border_type'          => 'none',
                'gstm_border_color'         => '',
                'gstm_border_radius'        => '16',
                'box_shadow'                => 'none',
                'gstm_x_offset'             => '0',
                'gstm_y_offset'             => '0',
                'gstm_shadow_blur'          => '0',
                'gstm_shadow_spread'        => '0',
                'gstm_box_shadow_color'     => '',
                'gstm_input_color'          => '#cccccc',
                'gstm_bg_color'             => '#ffffff',
                'gstm_input_type'           => 'solid',
                'gstm_radius_width'         => '8',
                'gstm_submit_btn_bg'        => '#7B2FBE',
                'gstm_submit_button'        => '#ffffff',
                'gstm_submit_btn_bg_hover'  => '#6620a0',
                'gstm_submit_btn_hover'     => '#ffffff',
                'gstm_btn_bg'               => '#7B2FBE',
                'gstm_btn_color'            => '#ffffff',
                'gstm_btn_bg_hover'         => '#6620a0',
                'gstm_btn_hover'            => '#ffffff',
                'gstm_padding_top'          => '32',
                'gstm_padding_right'        => '32',
                'gstm_padding_bottom'       => '32',
                'gstm_padding_left'         => '32',
                'gstm_width'                => '700',
                'gstm_width_unit'           => 'px',
                'gs_submit_text'            => 'SUBMIT TESTIMONIAL',
            ],
            'fields' => [
                'gstm_name'             => 'on',
                'gstm_email'            => 'on',
                'gstm_content'          => 'on',
                'gstm_rating'           => 'on',
                'gstm_image'            => 'on',
                'gstm_title'            => '',
                'gstm_address'          => '',
                'gstm_phone'            => '',
                'gstm_designation'      => '',
                'gstm_company_name'     => '',
                'gstm_company_logo'     => '',
                'gstm_company_url'      => '',
                'gstm_video_url'        => '',
                'gstm_social_profiles'  => '',
                'gstm_categories'       => '',
            ],
            'columns' => [
                'gstm_name_col' => '100',
                'gstm_email_col' => '100',
                'gstm_content_col' => '100',
                'gstm_rating_col' => '100',
                'gstm_image_col' => '100',
                'gstm_title_col' => '100',
                'gstm_address_col' => '100',
                'gstm_phone_col' => '100',
                'gstm_designation_col' => '100',
                'gstm_company_name_col' => '100',
                'gstm_company_logo_col' => '100',
                'gstm_company_url_col' => '100',
                'gstm_video_url_col' => '100',
                'gstm_social_profiles_col' => '100',
                'gstm_categories_col' => '100',
            ],
        ],

        // ------------------------------------------------------------------
        // Theme 1: Modern Professional — 2-column grid, blue accent
        // ------------------------------------------------------------------
        'theme-1' => [
            'styles' => [
                'gstm_form_background'      => '',
                'gstm_label_color'          => '#1e293b',
                'gstm_font_family'          => 'Inter',
                'gstm_border_width'         => '0',
                'gstm_border_type'          => 'none',
                'gstm_border_color'         => 'transparent',
                'gstm_border_radius'        => '0',
                'box_shadow'                => 'none',
                'gstm_x_offset'             => '0',
                'gstm_y_offset'             => '0',
                'gstm_shadow_blur'          => '0',
                'gstm_shadow_spread'        => '0',
                'gstm_box_shadow_color'     => '',
                'gstm_input_color'          => '#cbd5e1',
                'gstm_bg_color'             => '#f8fafc',
                'gstm_input_type'           => 'solid',
                'gstm_radius_width'         => '8',
                'gstm_submit_btn_bg'        => '#e8734a',
                'gstm_submit_button'        => '#ffffff',
                'gstm_submit_btn_bg_hover'  => '#d4612e',
                'gstm_submit_btn_hover'     => '#ffffff',
                'gstm_btn_bg'               => '#e8734a',
                'gstm_btn_color'            => '#ffffff',
                'gstm_btn_bg_hover'         => '#d4612e',
                'gstm_btn_hover'            => '#ffffff',
                'gstm_padding_top'          => '0',
                'gstm_padding_right'        => '0',
                'gstm_padding_bottom'       => '0',
                'gstm_padding_left'         => '0',
                'gstm_width'                => '800',
                'gstm_width_unit'           => 'px',
                'gs_submit_text'            => 'Submit Testimonial',
            ],
            'fields' => [
                'gstm_name'             => 'on',
                'gstm_email'            => 'on',
                'gstm_designation'      => 'on',
                'gstm_company_name'     => 'on',
                'gstm_content'          => 'on',
                'gstm_rating'           => 'on',
                'gstm_image'            => 'on',
                'gstm_title'            => '',
                'gstm_address'          => '',
                'gstm_phone'            => '',
                'gstm_company_logo'     => '',
                'gstm_company_url'      => '',
                'gstm_video_url'        => '',
                'gstm_social_profiles'  => '',
                'gstm_categories'       => '',
            ],
            'columns' => [
                'gstm_name_col' => '50',
                'gstm_email_col' => '50',
                'gstm_designation_col' => '50',
                'gstm_company_name_col' => '50',
                'gstm_content_col' => '100',
                'gstm_rating_col' => '50',
                'gstm_image_col' => '50',
                'gstm_title_col' => '100',
                'gstm_address_col' => '50',
                'gstm_phone_col' => '50',
                'gstm_company_logo_col' => '100',
                'gstm_company_url_col' => '100',
                'gstm_video_url_col' => '100',
                'gstm_social_profiles_col' => '100',
                'gstm_categories_col' => '100',
            ],
        ],

        // ------------------------------------------------------------------
        // Theme 2: Two-column testimonial layout
        // ------------------------------------------------------------------
        'theme-2' => [
            'styles' => [
                'gstm_form_background'      => '',
                'gstm_label_color'          => '#96391d',
                'gstm_font_family'          => 'Inter',
                'gstm_border_width'         => '0',
                'gstm_border_type'          => 'none',
                'gstm_border_color'         => 'transparent',
                'gstm_border_radius'        => '0',
                'box_shadow'                => 'none',
                'gstm_x_offset'             => '0',
                'gstm_y_offset'             => '0',
                'gstm_shadow_blur'          => '0',
                'gstm_shadow_spread'        => '0',
                'gstm_box_shadow_color'     => '',
                'gstm_input_color'          => '#d1d5db',
                'gstm_bg_color'             => '#ffffff',
                'gstm_input_type'           => 'solid',
                'gstm_radius_width'         => '6',
                'gstm_submit_btn_bg'        => '#96391d',
                'gstm_submit_button'        => '#ffffff',
                'gstm_submit_btn_bg_hover'  => '#7f2f18',
                'gstm_submit_btn_hover'     => '#ffffff',
                'gstm_btn_bg'               => '#96391d',
                'gstm_btn_color'            => '#ffffff',
                'gstm_btn_bg_hover'         => '#7f2f18',
                'gstm_btn_hover'            => '#ffffff',
                'gstm_padding_top'          => '0',
                'gstm_padding_right'        => '0',
                'gstm_padding_bottom'       => '0',
                'gstm_padding_left'         => '0',
                'gstm_width'                => '900',
                'gstm_width_unit'           => 'px',
                'gs_submit_text'            => 'Submit',
                'toggle_switch'             => 'on',
                'notice_label'              => 'Submit a Testimonial',
                'notice_sub_label'          => 'Fields marked * are required',
            ],
            'fields' => [
                'gstm_name'             => 'on',
                'gstm_email'            => 'on',
                'gstm_designation'      => 'on',
                'gstm_company_name'     => 'on',
                'gstm_address'          => 'on',
                'gstm_phone'            => 'on',
                'gstm_image'            => 'on',
                'gstm_categories'       => 'on',
                'gstm_company_logo'     => 'on',
                'gstm_title'            => 'on',
                'gstm_content'          => 'on',
                'gstm_rating'           => 'on',
                'gstm_video_url'        => 'on',
                'gstm_company_url'      => 'on',
                'gstm_social_profiles'  => 'on',
            ],
            'columns' => [
                'gstm_name_col' => '100',
                'gstm_email_col' => '100',
                'gstm_designation_col' => '100',
                'gstm_company_name_col' => '100',
                'gstm_address_col' => '100',
                'gstm_phone_col' => '100',
                'gstm_image_col' => '100',
                'gstm_categories_col' => '100',
                'gstm_company_logo_col' => '100',
                'gstm_title_col' => '100',
                'gstm_content_col' => '100',
                'gstm_rating_col' => '100',
                'gstm_video_url_col' => '100',
                'gstm_company_url_col' => '100',
                'gstm_social_profiles_col' => '100',
            ],
        ],

        // ------------------------------------------------------------------
        // Theme 3: Share Your Experience — purple accent, row grid layout
        // ------------------------------------------------------------------
        'theme-3' => [
            'styles' => [
                'gstm_form_background'      => '',
                'gstm_label_color'          => '#7c3aed',
                'gstm_font_family'          => 'Inter',
                'gstm_border_width'         => '0',
                'gstm_border_type'          => 'none',
                'gstm_border_color'         => 'transparent',
                'gstm_border_radius'        => '0',
                'box_shadow'                => 'none',
                'gstm_x_offset'             => '0',
                'gstm_y_offset'             => '0',
                'gstm_shadow_blur'          => '0',
                'gstm_shadow_spread'        => '0',
                'gstm_box_shadow_color'     => '',
                'gstm_input_color'          => '#d1d5db',
                'gstm_bg_color'             => '#ffffff',
                'gstm_input_type'           => 'solid',
                'gstm_radius_width'         => '6',
                'gstm_submit_btn_bg'        => '#7c3aed',
                'gstm_submit_button'        => '#ffffff',
                'gstm_submit_btn_bg_hover'  => '#6d28d9',
                'gstm_submit_btn_hover'     => '#ffffff',
                'gstm_btn_bg'               => '#7c3aed',
                'gstm_btn_color'            => '#ffffff',
                'gstm_btn_bg_hover'         => '#6d28d9',
                'gstm_btn_hover'            => '#ffffff',
                'gstm_padding_top'          => '0',
                'gstm_padding_right'        => '0',
                'gstm_padding_bottom'       => '0',
                'gstm_padding_left'         => '0',
                'gstm_width'                => '720',
                'gstm_width_unit'           => 'px',
                'gs_submit_text'            => 'SUBMIT TESTIMONIAL',
                'toggle_switch'             => 'on',
                'notice_label'              => 'Share Your Experience',
                'notice_sub_label'          => 'Fields marked * are required',
            ],
            'fields' => [
                'gstm_name'             => 'on',
                'gstm_email'            => 'on',
                'gstm_designation'      => 'on',
                'gstm_company_name'     => 'on',
                'gstm_title'            => 'on',
                'gstm_content'          => 'on',
                'gstm_image'            => 'on',
                'gstm_video_url'        => 'on',
                'gstm_rating'           => 'on',
                'gstm_address'          => 'on',
                'gstm_phone'            => 'on',
                'gstm_company_url'      => 'on',
                'gstm_company_logo'     => 'on',
                'gstm_categories'       => 'on',
                'gstm_social_profiles'  => 'on',
            ],
            'columns' => [
                'gstm_name_col' => '50',
                'gstm_email_col' => '50',
                'gstm_designation_col' => '50',
                'gstm_company_name_col' => '50',
                'gstm_title_col' => '100',
                'gstm_content_col' => '100',
                'gstm_image_col' => '50',
                'gstm_video_url_col' => '50',
                'gstm_rating_col' => '100',
                'gstm_address_col' => '50',
                'gstm_phone_col' => '50',
                'gstm_company_url_col' => '100',
                'gstm_company_logo_col' => '100',
                'gstm_categories_col' => '100',
                'gstm_social_profiles_col' => '100',
            ],
        ],

        // ------------------------------------------------------------------
        // Theme 4: Bento cards — 2x2 grid, purple accent
        // ------------------------------------------------------------------
        'theme-4' => [
            'styles' => [
                'gstm_form_background'      => '',
                'gstm_label_color'          => '#374151',
                'gstm_font_family'          => 'Inter',
                'gstm_border_width'         => '0',
                'gstm_border_type'          => 'none',
                'gstm_border_color'         => 'transparent',
                'gstm_border_radius'        => '0',
                'box_shadow'                => 'none',
                'gstm_x_offset'             => '0',
                'gstm_y_offset'             => '0',
                'gstm_shadow_blur'          => '0',
                'gstm_shadow_spread'        => '0',
                'gstm_box_shadow_color'     => '',
                'gstm_input_color'          => '#e5e7eb',
                'gstm_bg_color'             => '#ffffff',
                'gstm_input_type'           => 'solid',
                'gstm_radius_width'         => '8',
                'gstm_submit_btn_bg'        => '#7c3aed',
                'gstm_submit_button'        => '#ffffff',
                'gstm_submit_btn_bg_hover'  => '#6d28d9',
                'gstm_submit_btn_hover'     => '#ffffff',
                'gstm_btn_bg'               => '#7c3aed',
                'gstm_btn_color'            => '#ffffff',
                'gstm_btn_bg_hover'         => '#6d28d9',
                'gstm_btn_hover'            => '#ffffff',
                'gstm_padding_top'          => '0',
                'gstm_padding_right'        => '0',
                'gstm_padding_bottom'       => '0',
                'gstm_padding_left'         => '0',
                'gstm_width'                => '920',
                'gstm_width_unit'           => 'px',
                'gs_submit_text'            => 'SUBMIT TESTIMONIAL',
                'toggle_switch'             => 'on',
                'notice_label'              => 'Share Your Experience',
                'notice_sub_label'          => 'Your feedback helps us grow and helps others choose with confidence.',
            ],
            'fields' => [
                'gstm_name'             => 'on',
                'gstm_email'            => 'on',
                'gstm_designation'      => 'on',
                'gstm_company_name'     => 'on',
                'gstm_title'            => 'on',
                'gstm_content'          => 'on',
                'gstm_rating'           => 'on',
                'gstm_image'            => 'on',
                'gstm_video_url'        => 'on',
                'gstm_address'          => 'on',
                'gstm_phone'            => 'on',
                'gstm_company_url'      => 'on',
                'gstm_company_logo'     => 'on',
                'gstm_categories'       => 'on',
                'gstm_social_profiles'  => 'on',
            ],
            'columns' => [
                'gstm_name_col' => '100',
                'gstm_email_col' => '100',
                'gstm_designation_col' => '100',
                'gstm_company_name_col' => '100',
                'gstm_title_col' => '100',
                'gstm_content_col' => '100',
                'gstm_rating_col' => '100',
                'gstm_image_col' => '100',
                'gstm_video_url_col' => '100',
                'gstm_address_col' => '100',
                'gstm_phone_col' => '100',
                'gstm_company_url_col' => '100',
                'gstm_company_logo_col' => '100',
                'gstm_categories_col' => '100',
                'gstm_social_profiles_col' => '100',
            ],
        ],

        // ------------------------------------------------------------------
        // Theme 5: Full — all fields shown, corporate navy
        // ------------------------------------------------------------------
        'theme-5' => [
            'styles' => [
                'gstm_form_background'      => '#ffffff',
                'gstm_label_color'          => '#1e3a5f',
                'gstm_font_family'          => 'Roboto',
                'gstm_border_width'         => '0',
                'gstm_border_type'          => 'solid',
                'gstm_border_color'         => 'transparent',
                'gstm_border_radius'        => '8',
                'box_shadow'                => 'none',
                'gstm_x_offset'             => '0',
                'gstm_y_offset'             => '0',
                'gstm_shadow_blur'          => '0',
                'gstm_shadow_spread'        => '0',
                'gstm_box_shadow_color'     => '',
                'gstm_input_color'          => '#dbe4ef',
                'gstm_bg_color'             => '#f8fafc',
                'gstm_input_type'           => 'solid',
                'gstm_radius_width'         => '12',
                'gstm_submit_btn_bg'        => '#1e3a5f',
                'gstm_submit_button'        => '#ffffff',
                'gstm_submit_btn_bg_hover'  => '#162d4a',
                'gstm_submit_btn_hover'     => '#ffffff',
                'gstm_btn_bg'               => '#1e3a5f',
                'gstm_btn_color'            => '#ffffff',
                'gstm_btn_bg_hover'         => '#162d4a',
                'gstm_btn_hover'            => '#ffffff',
                'gstm_padding_top'          => '0',
                'gstm_padding_right'        => '0',
                'gstm_padding_bottom'       => '0',
                'gstm_padding_left'         => '0',
                'gstm_width'                => '860',
                'gstm_width_unit'           => 'px',
                'gs_submit_text'            => 'SUBMIT TESTIMONIAL',
            ],
            'fields' => [
                'gstm_name'             => 'on',
                'gstm_email'            => 'on',
                'gstm_designation'      => 'on',
                'gstm_company_name'     => 'on',
                'gstm_title'            => 'on',
                'gstm_content'          => 'on',
                'gstm_image'            => 'on',
                'gstm_address'          => 'on',
                'gstm_phone'            => 'on',
                'gstm_company_url'      => 'on',
                'gstm_video_url'        => 'on',
                'gstm_social_profiles'  => 'on',
                'gstm_rating'           => 'on',
                'gstm_company_logo'     => '',
                'gstm_categories'       => '',
            ],
            'columns' => [
                'gstm_name_col' => '50',
                'gstm_email_col' => '50',
                'gstm_designation_col' => '50',
                'gstm_company_name_col' => '50',
                'gstm_title_col' => '100',
                'gstm_content_col' => '100',
                'gstm_image_col' => '50',
                'gstm_address_col' => '50',
                'gstm_phone_col' => '50',
                'gstm_company_url_col' => '50',
                'gstm_video_url_col' => '100',
                'gstm_social_profiles_col' => '100',
                'gstm_rating_col' => '100',
                'gstm_company_logo_col' => '100',
                'gstm_categories_col' => '100',
            ],
        ],
    ];
}


/**
 * AJAX handler: returns preset data for a given theme slug.
 */
function gstm_ajax_get_theme_preset() {
    check_ajax_referer( 'gstm_theme_preset_nonce', 'nonce' );

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( [ 'message' => 'Unauthorised request.' ], 403 );
    }

    $theme = isset( $_POST['theme'] ) ? sanitize_text_field( wp_unslash( $_POST['theme'] ) ) : '';
    $presets = gstm_get_theme_presets();

    if ( ! array_key_exists( $theme, $presets ) ) {
        wp_send_json_error( [ 'message' => 'Unknown theme.' ] );
    }

    wp_send_json_success( $presets[ $theme ] );
}
add_action( 'wp_ajax_gstm_get_theme_preset', 'GSTMFORM\gstm_ajax_get_theme_preset' );
