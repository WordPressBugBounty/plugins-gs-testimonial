<?php

namespace GSTM;

// if direct access than exit the file.
defined( 'ABSPATH' ) || exit;
/**
 * Registers meta boxes for the testimonial
 * 
 * @since 1.0.0
 */
class Meta_Fields {
    /**
     * Class constructor.
     * 
     * @since 1.0.0
     */
    public function __construct() {
        add_action( 'add_meta_boxes', [$this, 'meta_boxes'] );
        add_action( 'save_post', [$this, 'save_meta_box_data'] );
        add_action( 'add_meta_boxes', [$this, 'upgrade_to_pro'] );
    }

    /**
     * Adds a box to the main column on the Post and Page edit screens.
     * 
     * @since 1.0.0
     */
    public function meta_boxes() {
        add_meta_box(
            'gs_testimonial_sectionid',
            __( "Reviewer Information", 'gs-testimonial' ),
            [$this, 'reviewer_information'],
            'gs_testimonial',
            'normal',
            'high'
        );
    }

    public function pro_meta_boxes_premium_only() {
        add_meta_box(
            'gs_testimonial_sectionid_pro',
            __( 'Reviewer Extra Information', 'gs-testimonial' ),
            array($this, 'reviewerExtraInformation__premium_only'),
            'gs_testimonial',
            'normal',
            'high'
        );
        add_meta_box(
            'company_logo',
            __( 'Company Logo', 'gs-testimonial' ),
            [$this, 'add_media_uploader__premium_only'],
            'gs_testimonial',
            'normal',
            'high'
        );
        add_meta_box(
            'gs_testimonial_social_profiles',
            __( 'Social Profiles', 'gs-testimonial' ),
            array($this, 'social_profiles__premium_only'),
            'gs_testimonial',
            'normal',
            'high'
        );
    }

    /**
     * Registers upgrade to pro fields.
     *
     * @since 1.0.0
     */
    public function upgrade_to_pro() {
        add_meta_box(
            'gs_testimonial_sectionid_pro',
            __( "Reviewer Extra Information", 'gs-testimonial' ),
            [$this, 'get_reviewer_extra_information'],
            'gs_testimonial',
            'normal',
            'high'
        );
        add_meta_box(
            'gs_testimonial_social_profiles',
            __( "Social Profiles", 'gs-testimonial' ),
            [$this, 'get_social_profiles'],
            'gs_testimonial',
            'normal',
            'high'
        );
    }

    /**
     * Prints one label + text input row of the metabox.
     *
     * @since 3.3.11
     *
     * @param string $label  Field label (a trailing colon is dropped).
     * @param string $name   Input name, also used as the id.
     * @param string $value  Current value.
     * @param bool   $is_url Escape the value as a URL instead of plain text.
     * @param bool   $disabled Print the input disabled (locked pro preview).
     */
    private function text_row(
        $label,
        $name,
        $value = '',
        $is_url = false,
        $disabled = false
    ) {
        printf(
            '<div class="gstm-meta-row"><label for="%1$s">%2$s</label><div class="gstm-meta-field"><input class="large-text" type="text" name="%1$s" id="%1$s" value="%3$s"%4$s /></div></div>',
            esc_attr( $name ),
            esc_html( rtrim( $label, ': ' ) ),
            ( $is_url ? esc_url( $value ) : esc_attr( $value ) ),
            ( $disabled ? ' disabled="disabled" tabindex="-1"' : '' )
        );
    }

    /**
     * Prints one social profile row.
     *
     * @since 3.3.11
     *
     * @param array|null $icons    Icon list, or null to print a disabled placeholder select.
     * @param string     $selected Selected icon.
     * @param string     $url      Profile URL.
     * @param bool       $template Whether this is the hidden row that "Add Row" clones.
     */
    private function social_row(
        $icons,
        $selected = '',
        $url = '',
        $template = false
    ) {
        ?>
		<li class="gstm-repeater-item<?php 
        echo ( $template ? ' screen-reader-text' : '' );
        ?>">
			<div class="gstm-repeater-content">
				<div class="gstm-field">
					<?php 
        if ( is_array( $icons ) ) {
            ?>
						<?php 
            $this->build_select(
                'gs_t_social_profiles[icon][]',
                $icons,
                esc_attr( $selected ),
                __( 'Select icon', 'gs-testimonial' ),
                'widefat gstm-icon-select'
            );
            ?>
					<?php 
        } else {
            ?>
						<select name="" id="" class="widefat" disabled="disabled">
							<option value=""><?php 
            _e( 'Select icon', 'gs-testimonial' );
            ?></option>
						</select>
					<?php 
        }
        ?>
				</div>
				<div class="gstm-field gstm-field-text social-url">
					<input type="text" name="gs_t_social_profiles[url][]" id="" value="<?php 
        echo esc_url( $url );
        ?>"<?php 
        echo ( is_array( $icons ) ? '' : ' disabled="disabled"' );
        ?> />
				</div>
			</div>
			<div class="gstm-repeater-helper">
				<div class="gstm-repeater-helper-inner">
					<i class="gstm-repeater-sort fas fa-arrows-alt"></i>
					<span class="gstm-repeater-remove gstm-confirm" role="button" tabindex="0" data-confirm="<?php 
        esc_attr_e( 'Are you sure to delete this item?', 'gs-testimonial' );
        ?>"><?php 
        _e( 'Remove', 'gs-testimonial' );
        ?></span>
				</div>
			</div>
		</li>
		<?php 
    }

    /**
     * Prints the column titles above the social profile rows.
     *
     * @since 3.3.11
     */
    private function social_head() {
        ?>
		<div class="gstm-repeater-head">
			<span class="gstm-repeater-head-icon"><?php 
        _e( 'Icon', 'gs-testimonial' );
        ?></span>
			<span class="gstm-repeater-head-link"><?php 
        _e( 'Link', 'gs-testimonial' );
        ?></span>
		</div>
		<?php 
    }

    /**
     * Prints the upgrade prompt above a locked (free version) box.
     *
     * @since 3.3.11
     *
     * @param string $title  Bold first sentence, or empty.
     * @param string $text   What Pro adds.
     * @param string $button Button text.
     */
    private function pro_prompt( $title, $text, $button ) {
        printf(
            '<div class="gstm-pro-prompt"><p>%s%s</p><a class="button button-primary" href="%s" target="_blank" rel="noopener">%s</a></div>',
            ( $title ? '<strong>' . esc_html( $title ) . '</strong> ' : '' ),
            esc_html( $text ),
            esc_url( pricing_url( 'reviewer-fields' ) ),
            esc_html( $button )
        );
    }

    /**
     * Displays upgrade to pro to get reviewer extra information.
     *
     * @since  1.0.0
     * 
     * @param  \WP_Post|null $post The testimonial.
     * @return void
     */
    public function get_reviewer_extra_information( $post = null ) {
        $email = ( $post ? (string) get_post_meta( $post->ID, 'gs_t_client_email_address', true ) : '' );
        // An email sent through the testimonial form can be read here, but not edited.
        if ( '' !== $email ) {
            printf(
                '<p class="gstm-reviewer-email"><strong>%1$s</strong> <a href="%2$s">%3$s</a><br><span class="description">%4$s</span></p>',
                esc_html__( 'Email:', 'gs-testimonial' ),
                esc_url( 'mailto:' . $email ),
                esc_html( $email ),
                esc_html__( 'Only shown here in the dashboard. Visitors do not see it.', 'gs-testimonial' )
            );
        }
        $this->pro_prompt( __( 'Show that each review is real.', 'gs-testimonial' ), __( "Add the reviewer's organization, website, video, email, phone and address. Available in Pro.", 'gs-testimonial' ), __( 'Unlock reviewer details', 'gs-testimonial' ) );
        ?>
        <div class="gstm-pro-lock">
            <div class="gstm-pro-lock-content gstm-meta-rows" inert aria-hidden="true">
                <?php 
        $this->text_row(
            __( 'Email:', 'gs-testimonial' ),
            'email',
            '',
            false,
            true
        );
        $this->text_row(
            __( 'Address:', 'gs-testimonial' ),
            'address',
            '',
            false,
            true
        );
        $this->text_row(
            __( 'Phone/Mobile:', 'gs-testimonial' ),
            'phone',
            '',
            false,
            true
        );
        $this->text_row(
            __( 'Website URL:', 'gs-testimonial' ),
            'website',
            '',
            false,
            true
        );
        $this->text_row(
            __( 'Organization Name:', 'gs-testimonial' ),
            'gs_t_client_company',
            '',
            false,
            true
        );
        $this->text_row(
            __( 'Video URL:', 'gs-testimonial' ),
            'video',
            '',
            false,
            true
        );
        ?>
            </div>
        </div>
        <?php 
    }

    /**
     * Displays upgrade to pro to get social profiles.
     *
     * @since  1.0.0
     *
     * @param  WP_Post $post The object for the current post/page.
     * @return void
     */
    public function get_social_profiles( $post ) {
        ?>
        <?php 
        $this->pro_prompt( '', __( "Link each reviewer's social profiles, with more than 400 icons to choose from. Available in Pro.", 'gs-testimonial' ), __( 'Unlock social profiles', 'gs-testimonial' ) );
        ?>
        <div class="gstm-pro-lock">
            <div class="gstm-pro-lock-content" inert aria-hidden="true">
                <?php 
        $this->social_head();
        ?>
                <ul id="gstm_social_profiles">
                    <?php 
        $this->social_row( null );
        ?>
                </ul>
                <span class="button gstm-repeater-add"><?php 
        _e( 'Add Row', 'gs-testimonial' );
        ?></span>
            </div>
        </div>
	    <?php 
    }

    /**
     * Displays the reviewer information meta boxes.
     * 
     * @since 1.0.0
     * @param WP_Post $post The object for the current post/page.
     *
     * @return void
     */
    public function reviewer_information( $post ) {
        wp_nonce_field( 'gs_testimonial_meta_box', 'gs_testimonial_meta_box_nonce' );
        $rating = get_post_meta( $post->ID, 'gs_t_rating', true );
        $rating = ( !empty( $rating ) ? $rating : 2 );
        ?>

		<div class="gstm-meta-rows">
			<?php 
        $this->text_row( __( 'Reviewer Name:', 'gs-testimonial' ), 'gs_t_client_name', get_post_meta( $post->ID, 'gs_t_client_name', true ) );
        $this->text_row( __( 'Designation:', 'gs-testimonial' ), 'gs_t_client_design', get_post_meta( $post->ID, 'gs_t_client_design', true ) );
        ?>

			<div class="gstm-meta-row">
				<label for="gs_t_rating"><?php 
        echo esc_html( rtrim( __( 'Rating:', 'gs-testimonial' ), ': ' ) );
        ?></label>
				<div class="gstm-meta-field">
					<input
						name="gs_t_rating"
						type="range"
						value="<?php 
        echo esc_attr( $rating );
        ?>"
						step="0.25"
						id="gs_t_rating"
						style="display:none"
					/>
					<div
						class="rateit bigstars"
						data-rateit-starwidth="32"
						data-rateit-starheight="32"
						data-rateit-backingfld="#gs_t_rating"
						data-rateit-resetable="false"
						data-rateit-ispreset="true"
						data-rateit-min="0" data-rateit-max="5"
					>
					</div>
				</div>
			</div>
		</div>
		<?php 
        do_action( 'add_gstm_metabox', $post );
    }

    /**
     * When the post is saved, saves our custom data.
     *
     * @since 1.0.0
     * @param int $post_id The ID of the post being saved.
     */
    public function save_meta_box_data( $post_id ) {
        // Check if our nonce is set.
        if ( !isset( $_POST['gs_testimonial_meta_box_nonce'] ) ) {
            return;
        }
        // Verify that the nonce is valid.
        if ( !wp_verify_nonce( $_POST['gs_testimonial_meta_box_nonce'], 'gs_testimonial_meta_box' ) ) {
            return;
        }
        // If this is an autosave, our form has not been submitted, so we don't want to do anything.
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        // Check the user's permissions.
        if ( isset( $_POST['post_type'] ) && 'page' == $_POST['post_type'] ) {
            if ( !current_user_can( 'edit_page', $post_id ) ) {
                return;
            }
        } else {
            if ( !current_user_can( 'edit_post', $post_id ) ) {
                return;
            }
        }
        if ( isset( $_POST['gs_t_client_name'] ) ) {
            update_post_meta( $post_id, 'gs_t_client_name', sanitize_text_field( $_POST['gs_t_client_name'] ) );
        }
        if ( isset( $_POST['gs_t_client_design'] ) ) {
            update_post_meta( $post_id, 'gs_t_client_design', sanitize_text_field( $_POST['gs_t_client_design'] ) );
        }
        if ( isset( $_POST['gs_t_rating'] ) && '' !== $_POST['gs_t_rating'] ) {
            update_post_meta( $post_id, 'gs_t_rating', gstm_normalize_rating( wp_unslash( $_POST['gs_t_rating'] ) ) );
        }
    }

    /**
     * Build the select control with social icons.
     *
     * @param           $name
     * @param   string $selected
     * @param   string $selecttext
     * @param   string $class
     * @param   string $optionvalue
     */
    function build_select(
        $name,
        $options,
        $selected = '',
        $selecttext = '',
        $class = '',
        $optionvalue = 'value'
    ) {
        if ( is_array( $options ) ) {
            $select_html = sprintf( '<select name="%1$s" id="%1$s" class="%2$s">', esc_attr( $name ), esc_attr( $class ) );
            if ( $selecttext ) {
                $select_html .= sprintf( '<option value="">%s</option>', esc_html( $selecttext ) );
            }
            foreach ( $options as $key => $option ) {
                $value = ( $optionvalue == 'value' ? $option : $key );
                $is_selected = ( $value == $selected ? 'selected="selected"' : '' );
                $select_html .= sprintf(
                    '<option value="%s" %s>%s</option>',
                    esc_attr( $value ),
                    $is_selected,
                    esc_html( $option )
                );
            }
            $select_html .= '</select>';
            echo gs_wp_kses( $select_html );
        }
    }

}
