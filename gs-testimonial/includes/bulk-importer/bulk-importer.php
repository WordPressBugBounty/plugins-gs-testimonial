<?php

namespace GSTM;

/**
 * Protect direct access
 */
if (! defined('ABSPATH')) exit;

if (! class_exists(__NAMESPACE__ . '\\Bulk_Importer')) {

    final class Bulk_Importer
    {

        public function __construct()
        {

            if (gstm_fs()->is_paying_or_trial()) {
                add_action('wp_ajax_gs_testimonial_process_csv_file', array($this, 'process_csv_file'));
                add_action('wp_ajax_gs_testimonial_bulk_import', array($this, 'bulk_import'));
            }

            add_action('gs_tstm_after_shortcode_submenu', array($this, 'register_sub_menu'));
        }

        public function register_sub_menu()
        {

            $builder = plugin()->builder;

            add_submenu_page(
                'edit.php?post_type=gs_testimonial',
                'Bulk Import',
                'Bulk Import',
                'manage_options',
                'gst-shortcodes#/bulk-import',
                array($builder, 'view')
            );
        }



        public function csv_columns()
        {
            return array(
                'title',
                'details',
                'reviewer_name',
                'designation',
                'email',
                'phone',
                'organization_name',
                'address',
                'website_url',
                'video_url',
                'star_ratings',
                'image',
                'company_logo',
                'categories',
                'social_profiles',
            );
        }

        private function authorize_import()
        {
            check_ajax_referer( '_gstm_bulk_import_gs_' );

            if ( ! current_user_can( 'manage_options' ) ) {
                wp_send_json_error( __( 'Unauthorised Request', 'gs-testimonial' ), 403 );
            }
        }

        private function import_transient_key()
        {
            return 'gs_testimonial_bulk_import_rows_' . get_current_user_id();
        }

        public function bulk_import()
        {
            $this->authorize_import();

            $index = isset($_REQUEST['index']) ? (int) $_REQUEST['index'] : null;

            if (! is_numeric($index)) wp_send_json_error();

            $rows = get_transient( $this->import_transient_key() );

            if (! is_array($rows) || ! isset($rows[$index]) || ! is_array($rows[$index])) {
                wp_send_json_error();
            }

            $row = $this->map_row_data($rows[$index]);

            if (empty($row['title'])) wp_send_json_error();

            $member = [
                'post_title'    => $row['title'],
                'post_content'  => empty($row['details']) ? '' : $row['details'],
                'post_status'   => 'publish',
                'post_type'     => 'gs_testimonial',
                'meta_input'    => $this->get_row_meta_input($row)
            ];

            // wp_insert_post() expects slashed data and removes the slashes again.
            $post_id = wp_insert_post(wp_slash($member));

            if (is_wp_error($post_id) || ! $post_id) {
                wp_send_json_error();
            }

            if (! empty($row['image_id'])) {
                set_post_thumbnail($post_id, $row['image_id']);
            }

            if (! empty($row['categories'])) {
                $term_ids = $this->get_row_term_ids($row['categories'], 'gs_testimonial_category');
                if ($term_ids) {
                    wp_set_object_terms($post_id, $term_ids, 'gs_testimonial_category', false);
                }
            }

            if (! empty($row['tags'])) {
                $term_ids = $this->get_row_term_ids($row['tags'], 'gs_testimonial_tag');
                if ($term_ids) {
                    wp_set_object_terms($post_id, $term_ids, 'gs_testimonial_tag', false);
                }
            }

            wp_send_json_success();
        }


        public function get_row_meta_input($row)
        {

            $meta_input = [];

            if (! empty($row['image_id']))              $meta_input['rudr_img']                   = absint($row['image_id']);
            if (! empty($row['designation']))           $meta_input['gs_t_client_design']         = sanitize_text_field($row['designation']);
            if (isset($row['star_ratings']) && $row['star_ratings'] !== '') {
                $meta_input['gs_t_rating'] = gstm_normalize_rating($row['star_ratings']);
            }
            if (! empty($row['email']))                 $meta_input['gs_t_client_email_address']  = sanitize_email($row['email']);
            if (! empty($row['address']))               $meta_input['gs_t_client_location']       = sanitize_text_field($row['address']);
            if (! empty($row['website_url']))           $meta_input['gs_t_website_url']           = esc_url_raw($row['website_url']);
            if (! empty($row['video_url']))             $meta_input['gs_t_video_url']             = esc_url_raw($row['video_url']);
            if (! empty($row['company_logo_id']))       $meta_input['company_logo']               = absint($row['company_logo_id']);
            if (! empty($row['organization_name']))     $meta_input['gs_t_client_company']        = sanitize_text_field($row['organization_name']);
            if (! empty($row['reviewer_name']))         $meta_input['gs_t_client_name']           = sanitize_text_field($row['reviewer_name']);
            if (! empty($row['phone']))                 $meta_input['gs_t_client_phone']          = sanitize_text_field($row['phone']);
            if (! empty($row['social_profiles']) && is_array($row['social_profiles'])) {
                $meta_input['gs_t_social_profiles'] = $row['social_profiles'];
            }

            return $meta_input;
        }

        public function get_row_term_ids($terms, $taxonomy)
        {

            $term_ids = [];

            if ( ! is_array( $terms ) ) {
                return array();
            }

            foreach ($terms as $term) {

                $term = sanitize_text_field( (string) $term );
                if ( $term === '' ) {
                    continue;
                }

                $_term = get_term_by('name', $term, $taxonomy);

                if ($_term) {
                    $term_ids[] = $_term->term_id;
                } else {
                    $response = wp_insert_term($term, $taxonomy);
                    if (! is_wp_error($response)) {
                        $term_ids[] = $response['term_id'];
                    }
                }
            }

            return array_values(array_unique($term_ids));
        }

        public function process_csv_file()
        {
            $this->authorize_import();

            $rows = $this->get_rows_from_file();

            if (is_wp_error($rows)) wp_send_json_error(['message' => $rows->get_error_message()]);

            set_transient( $this->import_transient_key(), $rows, HOUR_IN_SECONDS );

            $allowed = array('details', 'designation', 'email', 'image', 'company_logo', 'reviewer_name', 'title');

            $rows = array_map(function ($row) use ($allowed) {
                $row = array_intersect_key($row, array_flip($allowed));
                foreach (array('image', 'company_logo') as $media_key) {
                    if (! empty($row[$media_key]) && is_numeric($row[$media_key])) {
                        $url = wp_get_attachment_url((int) $row[$media_key]);
                        if ($url) {
                            $row[$media_key] = $url;
                        }
                    }
                }
                return $row;
            }, $rows);


            wp_send_json_success($rows);
        }

        public function parse_to_array($array)
        {

            return array_map('trim', explode(',', str_replace(', ', ',', $array)));
        }

        public function parse_to_array_deep($array, $columns)
        {

            if (empty($array)) return [];

            $array = $this->parse_to_array($array);

            return array_map(function ($data) use ($columns) {
                $data = array_map('trim', explode('|', $data));
                if ( count( $data ) !== count( $columns ) ) {
                    return array();
                }
                $combined = array_combine($columns, $data);
                return is_array( $combined ) ? $combined : array();
            }, $array);
        }

        public function clean($string)
        {
            $string = str_replace([' ', '-'], '_', $string); // Replaces all spaces with hyphens.
            $string = strtolower(_wp_json_convert_string(trim($string)));
            return preg_replace('/[^A-Za-z0-9\_]/', '', $string); // Removes special chars.
        }


        public function get_rows_from_file()
        {

            $items = [];

            if (empty($_FILES['file']['name']) || empty($_FILES['file']['tmp_name']) || ! is_uploaded_file($_FILES['file']['tmp_name'])) {
                return new \WP_Error('file_not_valid', __('File is not valid', 'gs-testimonial'));
            }

            $extension = strtolower(pathinfo(sanitize_file_name(wp_unslash($_FILES['file']['name'])), PATHINFO_EXTENSION));

            if ($extension !== 'csv') {
                return new \WP_Error('file_not_valid', __('File is not valid', 'gs-testimonial'));
            }

            $csv_file = fopen($_FILES['file']['tmp_name'], 'r');

            if (! $csv_file) {
                return new \WP_Error('file_not_valid', __('File is not valid', 'gs-testimonial'));
            }

            $header_row = fgetcsv($csv_file);

            if (! is_array($header_row)) {
                fclose($csv_file);
                return new \WP_Error('file_not_valid', __('File is not valid', 'gs-testimonial'));
            }

            if ( isset( $header_row[0] ) ) {
                $header_row[0] = preg_replace( '/^\xEF\xBB\xBF/', '', (string) $header_row[0] );
            }

            $header_row = array_map([$this, 'clean'], $header_row);
            $missing    = array_diff($this->csv_columns(), $header_row);

            if ($missing) {
                fclose($csv_file);
                return new \WP_Error(
                    'file_not_valid',
                    sprintf(
                        /* translators: %s: comma-separated column names */
                        __('File is not valid. Required columns: %s', 'gs-testimonial'),
                        implode(', ', $this->csv_columns())
                    )
                );
            }

            $expected = count($header_row);

            while (($csv_data = fgetcsv($csv_file)) !== false) {

                // A blank line comes back as [null]; skip it instead of failing the whole file.
                if (array(null) === $csv_data) {
                    continue;
                }

                if (count($csv_data) !== $expected) {
                    fclose($csv_file);
                    return new \WP_Error('file_not_valid', __('File is not valid', 'gs-testimonial'));
                }

                $csv_data = array_map(function ($column) {
                    return _wp_json_convert_string(trim((string) $column));
                }, $csv_data);

                $items[] = array_combine($header_row, $csv_data);
            }

            fclose($csv_file);

            return $items;
        }


        public function resolve_attachment_id($value)
        {
            $value = trim((string) $value);

            if ($value === '') {
                return 0;
            }

            if (is_numeric($value)) {
                $id = absint($value);
                return ($id && 'attachment' === get_post_type($id)) ? $id : 0;
            }

            $id = attachment_url_to_postid($value);
            return $id ? absint($id) : 0;
        }


        public function map_row_data($data)
        {
            $data = is_array($data) ? $data : array();

            if (empty($data['title']) && ! empty($data['reviewer_name'])) {
                $data['title'] = $data['reviewer_name'];
            }

            if (empty($data['details']) && ! empty($data['description'])) {
                $data['details'] = $data['description'];
            }

            $data['title']   = isset($data['title']) ? sanitize_text_field($data['title']) : '';
            $data['details'] = isset($data['details']) ? wp_kses_post($data['details']) : '';

            if (! empty($data['categories'])) {
                $data['categories'] = $this->parse_to_array($data['categories']);
            }

            if (! empty($data['tags'])) {
                $data['tags'] = $this->parse_to_array($data['tags']);
            }

            $social_source = '';
            if (! empty($data['social_profiles'])) {
                $social_source = $data['social_profiles'];
            } elseif (! empty($data['socials'])) {
                $social_source = $data['socials'];
            }

            $profiles = array();
            if ($social_source) {
                foreach ($this->parse_to_array_deep($social_source, array('icon', 'url')) as $profile) {
                    if (! is_array($profile) || empty($profile['icon']) || empty($profile['url'])) {
                        continue;
                    }
                    $profiles[sanitize_text_field($profile['icon'])] = esc_url_raw($profile['url']);
                }
            }
            $data['social_profiles'] = $profiles;

            $data['image_id']        = $this->resolve_attachment_id($data['image'] ?? '');
            $data['company_logo_id'] = $this->resolve_attachment_id($data['company_logo'] ?? '');

            return $data;
        }
    }
}
