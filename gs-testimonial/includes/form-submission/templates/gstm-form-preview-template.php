<?php

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

?>

<div class="gsp-form-wrapper-div gsp-preview-form-wrapper">

	<form id="gstm_form_preview" action="" class="gstm_form_<?php echo esc_attr($form_id); ?> gstm-form-wrapper <?php if ($display_mode === 'popup') {
																													echo 'mfp-hide';
																												} ?>" id="gstm_form_<?php echo esc_attr($form_id); ?>" method="post">

		<?php include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-header-notice.php'; ?>

		<!-- gsp-form-title -->
		<?php

		if ($gstm_title !== 'on') {
			$title_class = 'hidden';
		}


		?>

		<!-- gsp-form-title -->
		<div class="gsp-form-title gstm_title gsp-form-input-wrapper <?php echo $title_class ?? ''; ?>">

			<!-- gsp-form-title -->
			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="title"><?php echo esc_html($gstm_name_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_title_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>

			<!-- before label -->
			<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html($gstm_name_before); ?></span>

			<!-- input title -->
			<input type="text" name="gstm_name_title" id="title" placeholder="<?php echo esc_attr($gstm_name_placeholder); ?>">

			<!-- after label -->
			<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html($gstm_name_after); ?></span>

		</div>


		<!-- gsp-form-content -->
		<?php
		if ($gstm_content !== 'on') {
			$content_class = 'hidden';
		}

		?>

		<!-- gsp-form-content -->
		<div class="gsp-form-content gstm_content gsp-form-input-wrapper <?php echo $content_class; ?>">

			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="content"><?php echo esc_html($gstm_content_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_content_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>

			<!-- before label -->
			<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html($gstm_content_before); ?></span>

			<!-- input content -->
			<input type="text" name="gstm_name_content" id="content" placeholder="<?php echo esc_attr($gstm_content_placeholder); ?>">

			<!-- after label -->
			<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html($gstm_content_after); ?></span>

		</div>


		<!-- gsp-form-user name -->
		<?php

		if ($gstm_name !== 'on') {
			$name_class = 'hidden';
		}

		?>

		<!-- gsp-form-user name -->
		<div class="gsp-form-user-name gstm_name gsp-form-input-wrapper <?php echo $name_class; ?>">

			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="name"><?php echo esc_html($gstm_reviewer_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_reviewer_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>

			<!-- before label -->
			<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html($gstm_reviewer_before); ?></span>

			<!-- input name -->
			<input type="text" name="gstm_client_name" id="name" placeholder="<?php echo esc_attr($gstm_reviewer_placeholder); ?>">

			<!-- after label -->
			<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html($gstm_reviewer_after); ?></span>

		</div>

		<!-- Rating -->
		<?php
		if ($gstm_rating !== 'on') {
			$rating_class = 'hidden';
		}

		?>

		<!-- gstm_rating -->
		<div class="gstm_rating gsp-form-input-wrapper <?php echo $rating_class; ?>">

			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="rating"><?php echo esc_html($gstm_rating_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_rating_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>



			<!-- before label -->
			<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html($gstm_rating_before); ?></span>

			<!-- rating input -->
			<input
				name="gs_t_rating"
				type="range"
				value="<?php echo esc_attr('4'); ?>"
				step="0.25"
				id="gs_t_rating"
				style="display:none" />
			<div
				class="rateit bigstars"
				data-rateit-starwidth="32"
				data-rateit-starheight="32"
				data-rateit-backingfld="#gs_t_rating"
				data-rateit-resetable="false"
				data-rateit-ispreset="true"
				data-rateit-min="0"
				data-rateit-max="5">
			</div>

			<!-- after label -->
			<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html($gstm_rating_after); ?></span>

		</div>


		<?php
		if ($gstm_email !== 'on') {
			$email_class = 'hidden';
		}

		?>

		<div class="gstm_email gsp-form-user-email gstm_email gsp-form-input-wrapper <?php echo $email_class; ?>">

			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="email"><?php echo esc_html($gstm_email_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_email_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>



			<!-- before label -->
			<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html($gstm_email_before); ?></span>

			<!-- email input -->
			<input type="text" name="gstm_client_email_address" id="email" placeholder="<?php echo esc_attr($gstm_email_placeholder); ?>">

			<!-- after label -->
			<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html($gstm_email_after); ?></span>

		</div>


		<?php
		if ($gstm_address !== 'on') {
			$address_class = 'hidden';
		}

		?>

		<!-- User Address -->
		<div class="gsp-form-user-address gstm_address gsp-form-input-wrapper <?php echo $address_class; ?>">

			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="address"><?php echo esc_html($gstm_address_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_address_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>

			<!-- before label -->
			<span class="before_name gsp-form-beaf-label"><?php echo esc_html($gstm_address_before); ?></span>

			<!-- address input -->
			<input type="text" name="gstm_client_address" id="address" placeholder="<?php echo esc_attr($gstm_address_placeholder); ?>">

			<!-- after label -->
			<span class="after_name gsp-form-beaf-label"><?php echo esc_html($gstm_address_after); ?></span>


		</div>


		<?php

		if ($gstm_phone !== 'on') {
			$phone_class = 'hidden';
		}

		?>

		<!-- User Phone -->
		<div class="gstm_phone gsp-form-input-wrapper <?php echo $phone_class; ?>">

			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="phone"><?php echo esc_html($gstm_phone_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_phone_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>

			<!-- before label -->
			<span class="before_phone_no gsp-form-beaf-label"><?php echo esc_html($gstm_phone_before); ?></span>

			<!-- phone input -->
			<input type="text" name="gstm_client_phone" id="phone" placeholder="<?php echo esc_attr($gstm_phone_placeholder); ?>">

			<!-- after label -->
			<span class="after_name gsp-form-beaf-label"><?php echo esc_html($gstm_phone_after); ?></span>

		</div>

		<?php

		if ($gstm_designation !== 'on') {
			$designation_class = 'hidden';
		}

		?>

		<!-- User Designation -->
		<div class="gstm_designation gsp-form-input-wrapper <?php echo $designation_class; ?>">

			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="designation"><?php echo esc_html($gstm_designation_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_designation_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>

			<!-- before label -->
			<span class="before_phone_no gsp-form-beaf-label"><?php echo esc_html($gstm_designation_before); ?></span>

			<!-- designation input -->
			<input type="text" name="gstm_client_design" id="designation" placeholder="<?php echo esc_attr($gstm_designation_placeholder); ?>">

			<!-- after label -->
			<span class="after_name gsp-form-beaf-label"><?php echo esc_html($gstm_designation_after); ?></span>

		</div>


		<?php
		if ($gstm_company_name !== 'on') {
			$company_name_class = 'hidden';
		}
		?>

		<!-- User Company Name -->
		<div class="gstm_company_name gsp-form-input-wrapper <?php echo $company_name_class; ?>">

			<div class="gsp-form-input-label">

				<label for="company_name"><?php echo esc_html($gstm_company_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_company_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>


			<!-- before label -->
			<span class="before_phone_no gsp-form-beaf-label"><?php echo esc_html($gstm_company_before); ?></span>

			<!-- company name input -->
			<input type="text" name="gstm_client_company" id="company_name" placeholder="<?php echo esc_attr($gstm_company_placeholder); ?>">

			<!-- after label -->
			<span class="after_name gsp-form-beaf-label"><?php echo esc_html($gstm_company_after); ?></span>

		</div>



		<!-- User Company Logo -->
		<?php
		if ($gstm_company_logo !== 'on') {
			$company_logo_class = 'hidden';
		}
		?>

		<div class="gstm_company_logo gsp-form-input-wrapper <?php echo $company_logo_class; ?>">

			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="company_logo"><?php echo esc_html($gstm_company_logo_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_company_logo_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>

			<!-- before label -->
			<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html($gstm_company_logo_before); ?></span>

			<?php
			$image_id     = get_post_meta(get_the_ID(), 'company_logo');
			$image_str_id = $image_id[0] ?? '';

			echo '<div class="gs-tm-company-thumb">';

			if ($image = wp_get_attachment_image_url($image_str_id, 'full')) :
			?>
				<div class="uploaded-image-preview">
					<?php echo wp_get_attachment_image($image_str_id, 'full'); ?>
				</div>

				<a href="#" class="rudr-remove"><?php echo esc_html__('Remove Logo', 'gs-testimonial'); ?></a>

				<input type="file" name="company_logo_file" id="company_logo_file" accept="image/*" style="display: none;">
				<input type="hidden" name="company_logo" value="<?php echo absint($image_str_id); ?>">

			<?php else : ?>
				<input type="file" name="company_logo_file" id="company_logo_file" accept="image/*">
				<a href="#" class="rudr-remove" style="display:none"><?php esc_html_e('Remove Logo', 'gs-testimonial'); ?></a>
				<input type="hidden" name="company_logo" value="">
			<?php
			endif;

			echo '</div>';
			?>

			<!-- after company logo -->
			<span class="after_company_logo gsp-form-beaf-label"><?php echo esc_html($gstm_company_logo_after); ?></span>
		</div>


		<!-- User Company URL -->
		<?php
		if ($gstm_company_url !== 'on') {
			$company_url_class = 'hidden';
		}
		?>

		<div class="gstm_company_url <?php echo $company_url_class; ?>">

			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="company_url"><?php echo esc_html($gstm_company_url_label); ?></label>

				<!-- required star -->
				<span class="gsp-form-required-star"><?php ($gstm_company_url_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>


			</div>


			<!-- before label -->
			<span class="before_company_url gsp-form-beaf-label"><?php echo esc_html($gstm_company_url_before); ?></span>

			<!-- company URL input -->
			<input type="text" name="gstm_company_url_info" id="company_url" placeholder="<?php echo esc_attr($gstm_company_url_placeholder); ?>">

			<!-- after label -->
			<span class="after_company_url gsp-form-beaf-label"><?php echo esc_html($gstm_company_url_after); ?></span>

		</div>


		<!-- Video URL or Record -->
		<?php
		if ($gstm_video_url !== 'on') {
			$video_url_class = 'hidden';
		}
		?>

		<?php if ($record_video === 'video_by_url'):  ?>

			<div class="gstm_video_url <?php echo $video_url_class; ?>">

				<div class="gsp-form-input-label">

					<!-- label -->
					<label for="company_url"><?php echo esc_html($gstm_video_url_label); ?></label>

					<!-- required star -->
					<span class="gsp-form-required-star"><?php ($gstm_video_url_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

				</div>


				<!-- before label -->
				<span class="before_company_url gsp-form-beaf-label"><?php echo esc_html($gstm_video_url_before); ?></span>

				<!-- video URL input -->
				<input type="text" name="gstm_video_url_info" id="video_url" placeholder="<?php echo esc_attr($gstm_video_url_placeholder); ?>">

				<!-- after label -->
				<span class="after_company_url gsp-form-beaf-label"><?php echo esc_html($gstm_video_url_after); ?></span>

			</div>

		<?php else: ?>
			<div class="gstm_video_url <?php echo $video_url_class; ?>">

				<div class="gsp-form-input-label">

					<!-- label -->
					<label class="gsp-form-input-label" for="video_record"><?php echo esc_html($gstm_video_review); ?></label>

				</div>

				<div class="gstm_video_wrapper">
					<div id="test-popup" class="white-popup mfp-hide">

						<h3 class="gstm_video_preview"><img src="<?php echo GSTM_PLUGIN_URI . '/includes/form-submission/assets/img/video-icon.svg'; ?>" alt="Record Preview"><?php esc_html_e('Record Preview', 'gs-testimonial'); ?></h3>

						<video id="gstm_recording_preview" controls autoplay muted></video>

						<button id="stop-recording" style="display: none;"><?php esc_html_e('Stop Recording', 'gs-testimonial'); ?></button>

						<button id="upload-video" style="display: none;"><?php esc_html_e('Upload Video', 'gs-testimonial'); ?></button>

					</div>

					<input class="video_url" type="hidden" name="gstm_video_url_info">

					<video class="video_preview" style="display: none;" controls muted></video>

					<a href="#test-popup" class="open-popup-link"> <button id="start-recording"><?php esc_html_e('Start Recording', 'gs-testimonial'); ?></button></a>

				</div>
			</div>
		<?php endif; ?>


		<?php if ($gstm_social_profiles === 'on') {
			 $social_icons = gstm_get_social_icons();
		} else {
			$social_profiles_class = 'hidden';
		}
		?>

		<div class="gstm_social_lebel gstm_social_profiles <?php echo $social_profiles_class; ?>">

			<div class="gsp-form-input-label">

				<label for="social_profile"><?php echo esc_html($gstm_social_lebel); ?></label>

				<!-- required star -->
				<span class="gstm_star"><?php ($gstm_social_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>

			<!-- before label -->
			<span class="before_social_profile"><?php echo esc_html($gstm_social_before); ?></span>

			<ul id="gstm_social_profiles">
				<li class="gstm-repeater-item">
					<div class="gstm-repeater-content">
						<div class="gstm-field">
							<?php echo select_builder('gs_t_social_profiles[icon][]', $social_icons, '', __('Select icon', 'gs-testimonial'), 'widefat gstm-icon-select'); ?>
						</div>
						<div class="gstm-field gstm-field-text social-url">
							<input type="text" name="gs_t_social_profiles[url][]" id="" value="" />
						</div>
					</div>
				</li>

				<li class="gstm-repeater-item screen-reader-text">
					<div class="gstm-repeater-content">
						<div class="gstm-field">
							<?php echo select_builder('gs_t_social_profiles[icon][]', $social_icons, '', __('Select icon', 'gs-testimonial'), 'widefat gstm-icon-select'); ?>
						</div>
						<div class="gstm-field gstm-field-text social-url">
							<input type="text" name="gs_t_social_profiles[url][]" id="" value="" />
						</div>
					</div>
					<div class="gstm-repeater-helper">
						<div class="gstm-repeater-helper-inner">
							<i class="gstm-repeater-sort fas fa-arrows"></i>
							<i class="gstm-repeater-remove gstm-confirm fas fa-times" data-confirm="<?php echo esc_html__('Are you sure to delete this item?', 'gs-testimonial'); ?>"></i>
						</div>
					</div>
				</li>
			</ul>

			<a href="#" id="<?php echo esc_attr($form_id) ?>" class="button button-primary gstm-repeater-add"><?php esc_html_e('Add Row', 'gs-testimonial'); ?></a>

			<span class="after_name"><?php echo esc_html($gstm_social_after); ?></span>

		</div>


		<?php if ($gstm_categories !== 'on') {
			$categories_list_class = 'hidden';
		} 

		$category_array = gs_get_terms('gs_testimonial_category');

		?>

		<div class="gstm_categories_lebel gstm_categories_list <?php echo $categories_list_class; ?>">

			<div class="gsp-form-input-label">

				<label for="categories"><?php echo esc_html($gstm_category_lebel); ?></label>

				<span class="gstm_star"><?php ($gstm_category_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>

			<span class="before_social_profile"><?php echo esc_html($gstm_category_before); ?></span>

			<select class="" name="testimonial_categories[]" multiple="multiple">
				<?php
				if (!empty($category_array)):
					foreach ($category_array as $category) : ?>
						<option value="<?php echo esc_attr($category['value']); ?>"><?php echo esc_html($category['label']); ?></option>
				<?php
					endforeach;
				endif;
				?>
			</select>

			<span class="after_name"><?php echo esc_html($gstm_category_after); ?></span>

		</div>

		<!-- gsp user image -->
		<?php

		if ($gstm_image !== 'on') {
			$image_class = 'hidden';
		}
		?>

		<div class="gstm_img_lebel gstm_image gsp-form-input-wrapper <?php echo $image_class; ?>">

			<div class="gsp-form-input-label">

				<!-- label -->
				<label for="image"><?php echo esc_html($gstm_reviewer_img_lebel); ?></label>

				<!-- required star -->
				<span class="gstm_star"><?php ($gstm_reviewer_img_checkbox === 'on') ? esc_html_e('*', 'gs-testimonial') : ''; ?></span>

			</div>

			<!-- before label -->
			<span class="before_image_label gsp-form-beaf-label"><?php echo esc_html($gstm_reviewer_img_before); ?></span>

			<?php
			$image_id     = get_post_meta(get_the_ID(), 'rudr_img');
			$image_str_id = $image_id[0] ?? '';

			echo '<div class="gs-tm-company-thumb">';

			if ($image = wp_get_attachment_image_url($image_str_id, 'full')) :
			?>
				<div class="uploaded-image-preview">
					<?php echo wp_get_attachment_image($image_str_id, 'full'); ?>
				</div>

				<a href="#" class="rudr-remove"><?php echo esc_html__('Remove image', 'gs-testimonial'); ?></a>

				<input type="file" name="rudr_img_file" id="rudr_img_file" accept="image/*" style="display: none;">
				<input type="hidden" name="rudr_img" value="<?php echo absint($image_str_id); ?>">

			<?php else : ?>
				<input type="file" name="rudr_img_file" id="rudr_img_file" accept="image/*">
				<a href="#" class="rudr-remove" style="display:none"><?php esc_html_e('Remove Image', 'gs-testimonial'); ?></a>
				<input type="hidden" name="rudr_img" value="">
			<?php
			endif;

			echo '</div>';
			?>
			<span class="after_name gsp-form-beaf-label"><?php echo esc_html($gstm_reviewer_img_after); ?></span>
		</div>

		<input type="submit" style="opacity: 0.6; pointer-events: none; cursor: not-allowed;" class="">

		<div class="gstm_shortcode_template"><?php echo esc_html( gstm_get_submission_notice( $form_id ) ); ?></div>

	</form>

</div>

<?php


if ($display_mode === 'popup' && $popup_btn === 'gstm_text_link') { ?>
	<a href="#gstm_popup_form_<?php echo esc_attr($form_id); ?>" class="gstm_popup_text"><?php echo esc_html($btn_label); ?></a>
<?php
}
if ($display_mode === 'popup' && $popup_btn === 'gstm_btn') { ?>
	<a href="#gstm_popup_form_<?php echo esc_attr($form_id); ?>" class="gstm_popup_text"><button><?php echo esc_html($btn_label); ?></button></a>
<?php
}

?>