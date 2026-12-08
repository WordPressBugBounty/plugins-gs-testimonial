<?php

namespace GSTM;

if (!defined('ABSPATH')) exit;

class Import_Export
{
    private $zip_instance;
    private $zip_file;
    private $upload_dir;

    public function __construct()
    {
        add_action('wp_ajax_gs_tm_export_data', array($this, 'gs_tm_export_data'));
        add_action('wp_ajax_gs_tm_import_data', array($this, 'gs_tm_import_data'));
        add_action('gs_tstm_after_shortcode_submenu', array($this, 'register_sub_menu'));
    }

    public function register_sub_menu()
    {

        $builder = plugin()->builder;

        add_submenu_page(
            'edit.php?post_type=gs_testimonial',
            'Import & Export',
            'Import & Export',
            'publish_pages',
            'gst-shortcodes#/import-export',
            array($builder, 'view')
        );
    }

    public function gs_tm_export_data()
    {

        // Check for valid nonce
        check_ajax_referer('_gstm_export_gstm_data_');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(esc_html__('Unauthorised Request', 'gs-testimonial'), 403);
        }

        // Check for required data
        $payload = isset($_POST['export_data']) ? wp_unslash($_POST['export_data']) : [];
        if (!is_array($payload)) {
            wp_send_json_error(esc_html__('No export data provided', 'gs-testimonial'), 400);
        }
        $export_data = $payload;

        // Validate the export data
        $export_shortcodes  = wp_validate_boolean($export_data['shortcodes']);
        $export_settings    = wp_validate_boolean($export_data['settings']);
        $export_testimonial = wp_validate_boolean($export_data['testimonial']);

        // Check for valid export data
        if (!$export_shortcodes && !$export_settings && !$export_testimonial) wp_send_json_error(esc_html__('No export data provided', 'gs-testimonial'), 400);

        // Init the zip archive
        $this->init_zip_file();

        // Init the JSON data
        $json_data = [];

        // Add Shortcodes Data to the zip file
        if ($export_shortcodes) $json_data = $this->export__shortcodes($json_data);

        // Add Settings Data to the zip file
        if ($export_settings) $json_data = $this->export__settings($json_data);

        // Add Posts Data to the zip file
        if ($export_testimonial) $json_data = $this->export__testimonial($json_data);

        // Add the JSON data to the zip file
        $this->zip_instance->addFromString('data.json', json_encode($json_data, JSON_PRETTY_PRINT));

        // Send the zip file
        $this->send_zip_file_data();
    }

    public function export__testimonial($json_data = [])
    {


        $json_data['posts']             = [];
        $json_data['attachments']       = [];
        $json_data['terms']             = [];

        $posts = get_posts([
            'posts_per_page'    => -1,
            'post_type'         => 'gs_testimonial',
            'post_status'       => 'any',
        ]);


        // Add Posts Data to the zip file
        foreach ($posts as $post) {

            $post_data = array(
                'ID'                  => $post->ID,
                'post_date'           => $post->post_date,
                'post_date_gmt'       => $post->post_date_gmt,
                'post_content'        => $post->post_content,
                'post_title'          => $post->post_title,
                'post_excerpt'        => $post->post_excerpt,
                'post_status'         => $post->post_status,
                'comment_status'      => $post->comment_status,
                'ping_status'         => $post->ping_status,
                'post_password'       => $post->post_password,
                'post_name'           => $post->post_name,
                'post_modified'       => $post->post_modified,
                'post_modified_gmt'   => $post->post_modified_gmt,
                'post_parent'         => $post->post_parent,
                'menu_order'          => $post->menu_order,
                'post_type'           => $post->post_type,
            );

            $post_data['meta_input'] = get_post_meta($post->ID, '', true);

            foreach ($post_data['meta_input'] as $meta_key => $meta_value) {
                foreach ($meta_value as $key => $value) {
                    if (is_serialized($value)) {
                        // Never build objects from stored data; keep the raw string if it can't be read safely.
                        $unserialized = @unserialize($value, ['allowed_classes' => false]);
                        if (false !== $unserialized || 'b:0;' === $value) {
                            $meta_value[$key] = $unserialized;
                        }
                    }
                }
                $post_data['meta_input'][$meta_key] = $meta_value;
            }

            $post_data['tax_input'] = [];
            foreach ($this->get_taxonomy_list() as $taxonomy) {
                $term_ids = wp_get_post_terms($post->ID, $taxonomy, ['fields' => 'ids']);
                $post_data['tax_input'][$taxonomy] = is_wp_error($term_ids) ? [] : $term_ids;
            }

            unset($post_data['meta_input']['_edit_last']);
            unset($post_data['meta_input']['_edit_lock']);
            unset($post_data['meta_input']['gstm-demo_data']);

            $json_data['posts'][] = $post_data;
        }


        // Generate Attachments Data (each image once, even when several posts share it)
        $exported_attachments = [];

        foreach ($posts as $post) {

            $attachment_ids = [
                get_post_thumbnail_id($post->ID),
                get_post_meta($post->ID, 'second_featured_img', true),
                get_post_meta($post->ID, 'rudr_img', true),
                get_post_meta($post->ID, 'company_logo', true),
            ];

            foreach ($attachment_ids as $attachment_id) {
                $attachment_id = absint($attachment_id);

                if (!$attachment_id || isset($exported_attachments[$attachment_id])) continue;

                $exported_attachments[$attachment_id] = true;

                $attachment_data = $this->get_attachment_export_data($attachment_id);
                if (!empty($attachment_data)) {
                    $json_data['attachments'][] = $attachment_data;
                }
            }
        }

        // Add Attachments Data to the zip file
        foreach ($json_data['attachments'] as $key => $attachment) {
            $file_name = basename($attachment['file_path']);
            $this->zip_instance->addFile($attachment['file_path'], 'attachments/' . basename($attachment['file_path']));
            $json_data['attachments'][$key]['file_name'] = $file_name;
            unset($json_data['attachments'][$key]['file_path']);
        }

        // Add Terms Data to the zip file
        $terms = get_terms([
            'taxonomy' => $this->get_taxonomy_list(),
            'hide_empty' => false
        ]);
        $json_data['terms'] = is_wp_error( $terms ) ? [] : $terms;


        return $json_data;
    }

    public function get_taxonomy_list()
    {
        $taxonomies = ['gs_testimonial_category', 'gs_testimonial_tag'];

        return array_filter($taxonomies, 'taxonomy_exists');
    }

    public function get_attachment_export_data($attachment_id)
    {
        $attachment = get_post($attachment_id);

        if (empty($attachment) || !is_object($attachment)) return false;
        if ($attachment->post_type !== 'attachment') return false;
        if (empty(get_attached_file($attachment_id))) return false;

        $attachment_data = array(
            'ID' => $attachment->ID,
            'title' => $attachment->post_title,
            'description' => $attachment->post_content,
            'caption' => $attachment->post_excerpt,
            'alt_text' => get_post_meta($attachment_id, '_wp_attachment_image_alt', true),
            'file_path' => get_attached_file($attachment_id)
        );
        return $attachment_data;
    }

    public function export__shortcodes($json_data = [])
    {

        // Add Shortcodes Data to the zip file
        $json_data['shortcodes'] = $this->get_shortcode_list();

        // Return the generated data
        return $json_data;
    }

    public function export__settings($json_data = [])
    {

        // Add Shortcodes Data to the zip file
        $json_data['settings'] = plugin()->builder->_get_shortcode_pref(false);

        // Return the generated data
        return $json_data;
    }

    public function get_shortcode_list()
    {
        global $wpdb;

        $shortcodes = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}gstm_shortcodes", ARRAY_A);
        if (empty($shortcodes)) return [];

        $builder = plugin()->builder;

        foreach ($shortcodes as $shortcode) {
            $shortcode["shortcode_settings"] = json_decode($shortcode["shortcode_settings"], true);
            $shortcode["shortcode_settings"] = $builder->validate_shortcode_settings($shortcode["shortcode_settings"]);
        }

        return $shortcodes;
    }

    public function gs_tm_import_data()
    {
        // Check for valid nonce
        check_ajax_referer('_gstm_import_gstm_data_');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(esc_html__('Unauthorised Request', 'gs-testimonial'), 403);
        }

        // Check for required data
        if (empty($_FILES['import_file'])) wp_send_json_error(__('No import file provided', 'gs-testimonial'), 400);


        // Save the uploaded file
        $this->upload_dir = $this->save_imported_file();

        // Check if the data.json file exists
        $json_import_file = $this->upload_dir . '/data.json';
        if (!file_exists($json_import_file)) wp_send_json_error(__('Invalid file', 'gs-testimonial'), 400);


        // Read the JSON data
        $json_data = @file_get_contents($this->upload_dir . '/data.json');
        $json_data = json_decode($json_data, true);


        // Check for valid JSON data
        if (empty($json_data)) wp_send_json_error(__('Invalid file content', 'gs-testimonial'), 400);

        // Initiate the Import Process
        $this->import__tm_data($json_data);

        // Delete the uploaded files
        $this->delete_directory($this->upload_dir);

        // Send the success message
        wp_send_json_success(__('Data imported successfully', 'gs-testimonial'), 200);
    }

    public function import__tm_data($json_data)
    {

        // Import the Settings Data
        if (!empty($json_data['settings']) && is_array($json_data['settings'])) {
            plugin()->builder->_save_shortcode_pref($json_data['settings'], false);
        }

        // Import the Shortcodes Data
        if (!empty($json_data['shortcodes']) && is_array($json_data['shortcodes'])) {
            $this->import__shortcodes($json_data['shortcodes']);
        }
 
        // Import the Attachments Data
        if (!empty($json_data['attachments']) && is_array($json_data['attachments'])) {
            $this->import__attachments($json_data['attachments']);
        }

        // Import the Terms Data
        if (!empty($json_data['terms']) && is_array($json_data['terms'])) {
            plugin()->cpt->register_taxonomies();
            $this->import__terms($json_data['terms']);
        }

        // Import the Posts Data
        if (!empty($json_data['posts']) && is_array($json_data['posts'])) {
            $this->import__posts($json_data['posts']);
        }
    }


    public function import__posts($posts)
    {

        foreach ($posts as $post) {

            if (!is_array($post)) continue;

            // Only known post fields are taken from the file; author, parent, guid etc. are ignored.
            $post = $this->sanitize_import_post($post);

            $meta_input = isset($post['meta_input']) && is_array($post['meta_input']) ? $post['meta_input'] : [];

            $meta_input = array_map(function ($value) {
                if (!empty($value)) {
                    if (is_array($value)) {
                        return $value[0];
                    } else {
                        return $value;
                    }
                }
                return '';
            }, $meta_input);

            // Only this plugin's own meta keys are imported, each cleaned like the edit screen does.
            $meta_input = $this->sanitize_import_meta($meta_input);

            $meta_input['_gs_tm_import_id'] = isset($post['ID']) ? absint($post['ID']) : '';

            unset($post['ID'], $post['import_id']);

            if (isset($meta_input['_thumbnail_id'])) {
                $thumbnail_id = $this->get_imported_post_id($meta_input['_thumbnail_id']);
                if ($thumbnail_id) {
                    $meta_input['_thumbnail_id'] = $thumbnail_id;
                } else {
                    unset($meta_input['_thumbnail_id']);
                }
            }


            // Image ids point at the old site, so swap them for the imported copies.
            foreach (['second_featured_img', 'rudr_img', 'company_logo'] as $image_key) {
                if (empty($meta_input[$image_key])) continue;

                $image_id = $this->get_imported_post_id($meta_input[$image_key]);
                if ($image_id) {
                    $meta_input[$image_key] = $image_id;
                } else {
                    unset($meta_input[$image_key]);
                }
            }

            $post['meta_input'] = $meta_input;

            $tax_input = isset($post['tax_input']) && is_array($post['tax_input']) ? $post['tax_input'] : [];
            $post['tax_input'] = $tax_input;

            foreach ($tax_input as $taxonomy => $terms) {

                if (! is_array($terms)) {
                    unset($post['tax_input'][$taxonomy]);
                    continue;
                }

                if (! taxonomy_exists($taxonomy)) {
                    unset($post['tax_input'][$taxonomy]);
                    continue;
                }

                foreach ($terms as $key => $term) {
                    $term_id = (int) $this->get_imported_term_id($term);
                    if ($term_id) {
                        $terms[$key] = $term_id;
                    } else {
                        unset($terms[$key]);
                    }
                }

                $post['tax_input'][$taxonomy] = $terms;
            }

            // wp_insert_post() expects slashed data and removes the slashes again.
            wp_insert_post(wp_slash($post));
        }
    }


    /**
     * Keep only the post fields an export file is expected to carry.
     */
    private function sanitize_import_post($post)
    {
        $clean = array(
            'post_type'      => 'gs_testimonial',
            'post_title'     => sanitize_text_field($post['post_title'] ?? ''),
            'post_content'   => current_user_can('unfiltered_html') ? (string) ($post['post_content'] ?? '') : wp_kses_post($post['post_content'] ?? ''),
            'post_excerpt'   => wp_kses_post($post['post_excerpt'] ?? ''),
            'post_name'      => sanitize_title($post['post_name'] ?? ''),
            'menu_order'     => (int) ($post['menu_order'] ?? 0),
            'comment_status' => ('open' === ($post['comment_status'] ?? '')) ? 'open' : 'closed',
            'ping_status'    => ('open' === ($post['ping_status'] ?? '')) ? 'open' : 'closed',
            'post_status'    => in_array($post['post_status'] ?? '', array('publish', 'draft', 'pending', 'private'), true) ? $post['post_status'] : 'draft',
        );

        foreach (array('post_date', 'post_date_gmt') as $date_key) {
            if (!empty($post[$date_key]) && is_string($post[$date_key]) && preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $post[$date_key])) {
                $clean[$date_key] = $post[$date_key];
            }
        }

        foreach (array('ID', 'meta_input', 'tax_input') as $keep) {
            if (isset($post[$keep])) $clean[$keep] = $post[$keep];
        }

        return $clean;
    }

    /**
     * Allow-list and clean imported testimonial meta.
     */
    private function sanitize_import_meta($meta_input)
    {
        $text  = array('gs_t_client_name', 'gs_t_client_design', 'gs_t_client_company', 'gs_t_client_location', 'gs_t_client_phone', 'gs_t_publish_testi');
        $urls  = array('gs_t_website_url', 'gs_t_video_url');
        $ids   = array('_thumbnail_id', 'rudr_img', 'company_logo', 'second_featured_img', '_gstm_form_id');
        $clean = array();

        foreach ($meta_input as $key => $value) {
            if (in_array($key, $text, true)) {
                $clean[$key] = sanitize_text_field(is_scalar($value) ? (string) $value : '');
            } elseif (in_array($key, $urls, true)) {
                $clean[$key] = esc_url_raw(is_scalar($value) ? (string) $value : '');
            } elseif (in_array($key, $ids, true)) {
                $clean[$key] = absint($value);
            } elseif ('gs_t_client_email_address' === $key) {
                $clean[$key] = sanitize_email(is_scalar($value) ? (string) $value : '');
            } elseif ('gs_t_rating' === $key) {
                $clean[$key] = ('' === $value || null === $value) ? '' : gstm_normalize_rating($value);
            } elseif ('gs_t_social_profiles' === $key) {
                $profiles = array();
                foreach ((array) $value as $icon => $url) {
                    if (is_scalar($icon) && is_scalar($url) && '' !== (string) $icon && '' !== (string) $url) {
                        $profiles[sanitize_text_field((string) $icon)] = esc_url_raw((string) $url);
                    }
                }
                $clean[$key] = $profiles;
            }
        }

        return $clean;
    }

    public function import__attachments($attachments)
    {

        require_once(ABSPATH . 'wp-admin/includes/image.php');

        wp_raise_memory_limit('image');

        foreach ($attachments as $attachment) {

            $file_name = isset($attachment['file_name']) ? wp_basename((string) $attachment['file_name']) : '';

            if ($file_name === '') continue;

            $file = $this->upload_dir . '/attachments/' . $file_name;

            if (!is_file($file)) continue;

            $mirror = wp_upload_bits(basename($file), null, file_get_contents($file));

            if (!empty($mirror['error'])) continue;

            $attachment_data = array(
                'guid'           => $mirror['url'],
                'post_mime_type' => $mirror['type'],
                'post_title'     => sanitize_text_field($attachment['title'] ?? ''),
                'post_content'   => wp_kses_post($attachment['description'] ?? ''),
                'post_status'    => 'inherit',
                'post_excerpt'   => wp_kses_post($attachment['caption'] ?? ''),
                'meta_input'     => array(
                    '_wp_attachment_image_alt' => sanitize_text_field($attachment['alt_text'] ?? ''),
                    '_gs_tm_import_id' => absint($attachment['ID'] ?? 0)
                )
            );


            $attachment_id = wp_insert_attachment($attachment_data, $mirror['file']);

            if (is_wp_error($attachment_id)) continue;

            $attach_data = wp_generate_attachment_metadata($attachment_id, $mirror['file']);

            wp_update_attachment_metadata($attachment_id, $attach_data);
        }
    }

    public function import__terms($terms)
    {

        // Parents first, so a child can find its imported parent.
        usort($terms, function ($a, $b) {
            return (int) ($a['parent'] ?? 0) <=> (int) ($b['parent'] ?? 0);
        });

        foreach ($terms as $term) {

            if (empty($term['name']) || empty($term['taxonomy']) || !taxonomy_exists($term['taxonomy'])) continue;

            $term_data = array(
                'slug' => isset($term['slug']) ? sanitize_title($term['slug']) : '',
                'description' => isset($term['description']) ? wp_kses_post($term['description']) : '',
                'parent' => (int) $this->get_imported_term_id(isset($term['parent']) ? $term['parent'] : 0)
            );

            $inserted_term = wp_insert_term(sanitize_text_field($term['name']), $term['taxonomy'], $term_data);

            if (is_wp_error($inserted_term)) {
                // The term is already on this site: use it instead of dropping it from the posts.
                $existing_term_id = (int) $inserted_term->get_error_data('term_exists');
                if (!$existing_term_id) continue;

                $inserted_term = ['term_id' => $existing_term_id];
            }

            add_term_meta($inserted_term['term_id'], '_gs_tm_import_id', absint($term['term_id'] ?? 0));
        }
    }

    public function get_imported_post_id($post_id)
    {

        global $wpdb;

        $post_id = (int) $post_id;

        if (!$post_id) return false;

        $post_id = $wpdb->get_var($wpdb->prepare("SELECT post_id FROM $wpdb->postmeta WHERE meta_key = '_gs_tm_import_id' AND meta_value = %d LIMIT 1", $post_id));

        if (!$post_id) return false;

        return $post_id;
    }

    function delete_directory($dir)
    {
        if (!file_exists($dir)) {
            return false;
        }
        if (!is_dir($dir)) {
            return unlink($dir);
        }
        foreach (scandir($dir) as $item) {
            if ($item == '.' || $item == '..') {
                continue;
            }
            if (!$this->delete_directory($dir . DIRECTORY_SEPARATOR . $item)) {
                return false;
            }
        }
        return @rmdir($dir);
    }


    public function save_imported_file()
    {

        $import_file     = $_FILES['import_file'];
        $file_tmp_path   = $import_file['tmp_name'];
        $file_name       = sanitize_file_name( wp_basename( wp_unslash( $import_file['name'] ) ) );
        $file_name_cmps  = explode(".", $file_name);
        $file_extension  = strtolower(end($file_name_cmps));

        if ($file_extension != 'zip') wp_send_json_error( esc_html__('Invalid file type', 'gs-testimonial'), 400);

        $upload_file_dir = get_temp_dir() . 'gs-plugins/gs-testimonial';

        if (is_dir($upload_file_dir)) $this->delete_directory($upload_file_dir);

        wp_mkdir_p($upload_file_dir);

        $dest_file_path  = $upload_file_dir . '/' . ( '' !== $file_name ? $file_name : 'import.zip' );

        if (move_uploaded_file($file_tmp_path, $dest_file_path)) {
            $zip = new \ZipArchive;
            if ($zip->open($dest_file_path) === true) {
                $this->extract_zip_safely($zip, $upload_file_dir);
                $zip->close();
                unlink($dest_file_path);
            } else {
                wp_send_json_error(esc_html__('File upload failed', 'gs-testimonial'), 400);
            }
        } else {
            wp_send_json_error( esc_html__('File upload failed', 'gs-testimonial'), 400);
        }

        return $upload_file_dir;
    }

    private function extract_zip_safely($zip, $target_dir)
    {
        $allowed_prefixes = ['data.json', 'attachments/'];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry_name = $zip->getNameIndex($i);
            if (!$this->is_valid_import_entry($entry_name, $allowed_prefixes)) {
                $zip->close();
                wp_send_json_error(esc_html__('Invalid file content', 'gs-testimonial'), 400);
            }
        }

        $zip->extractTo($target_dir);
    }

    private function is_valid_import_entry($entry_name, $allowed_prefixes)
    {
        if (!is_string($entry_name) || $entry_name === '') {
            return false;
        }

        $entry_name = str_replace('\\', '/', $entry_name);

        if (strpos($entry_name, '../') !== false || strpos($entry_name, '/..') !== false || strpos($entry_name, "\0") !== false) {
            return false;
        }

        if (substr($entry_name, -1) === '/') {
            return strpos($entry_name, 'attachments/') === 0;
        }

        foreach ($allowed_prefixes as $prefix) {
            if ($entry_name === $prefix || strpos($entry_name, $prefix) === 0) {
                return true;
            }
        }

        return false;
    }

    public function import__shortcodes($shortcodes)
    {

        global $wpdb;

        $builder = plugin()->builder;

        foreach ($shortcodes as $shortcode) {

            // Validate the shortcode settings
            if (!is_array($shortcode)) continue;

            $raw_settings       = $shortcode['shortcode_settings'] ?? '';
            $shortcode_settings = is_array($raw_settings) ? $raw_settings : json_decode((string) $raw_settings, true);
            $shortcode_settings = $builder->validate_shortcode_settings($shortcode_settings);

            // Replace the old term IDs with the new term IDs
            // $shortcode_settings['group']         = $this->replace_with_imported_terms($shortcode_settings['group']);
            // $shortcode_settings['exclude_group'] = $this->replace_with_imported_terms($shortcode_settings['exclude_group']);
            // $shortcode_settings['location']      = $this->replace_with_imported_terms($shortcode_settings['location']);
            // $shortcode_settings['language']      = $this->replace_with_imported_terms($shortcode_settings['language']);
            // $shortcode_settings['specialty']     = $this->replace_with_imported_terms($shortcode_settings['specialty']);
            // $shortcode_settings['gender']        = $this->replace_with_imported_terms($shortcode_settings['gender']);

            // $shortcode_settings['include_extra_one']    = $this->replace_with_imported_terms($shortcode_settings['include_extra_one']);
            // $shortcode_settings['include_extra_two']    = $this->replace_with_imported_terms($shortcode_settings['include_extra_two']);
            // $shortcode_settings['include_extra_three']  = $this->replace_with_imported_terms($shortcode_settings['include_extra_three']);
            // $shortcode_settings['include_extra_four']   = $this->replace_with_imported_terms($shortcode_settings['include_extra_four']);
            // $shortcode_settings['include_extra_five']   = $this->replace_with_imported_terms($shortcode_settings['include_extra_five']);

            // Build the row from known columns only: keys from the file must never reach the SQL.
            $now       = current_time('mysql');
            $shortcode = array(
                'shortcode_name'     => sanitize_text_field($shortcode['shortcode_name'] ?? __('Untitled', 'gs-testimonial')),
                'shortcode_settings' => wp_json_encode($shortcode_settings),
                'created_at'         => $now,
                'updated_at'         => $now,
            );

            // Insert the shortcode
            $wpdb->insert($wpdb->prefix . 'gstm_shortcodes', $shortcode, [
                'shortcode_name'     => '%s',
                'shortcode_settings' => '%s',
                'created_at'         => '%s',
                'updated_at'         => '%s',
            ]);


            // Trigger the shortcode created action
            do_action('gstm_shortcode_created', $wpdb->insert_id);
            do_action('gsp_shortcode_created', $wpdb->insert_id);
        }

        // Delete the shortcode cache
        wp_cache_delete('gstm_shortcodes', 'gs_testimonials');
    }

    public function replace_with_imported_terms($terms)
    {

        if (empty($terms)) return '';

        $terms = explode(',', $terms);

        $terms = array_map(function ($term) {
            $term_id = $this->get_imported_term_id((int) $term);
            return $term_id ? $term_id : '';
        }, $terms);

        $terms = array_filter($terms);

        return implode(',', $terms);
    }

    public function get_imported_term_id($term_id)
    {

        global $wpdb;

        $term_id = (int) $term_id;

        if (!$term_id) return false;

        $term_id = $wpdb->get_var($wpdb->prepare("SELECT term_id FROM $wpdb->termmeta WHERE meta_key = '_gs_tm_import_id' AND meta_value = %d LIMIT 1", $term_id));

        if (!$term_id) return false;

        return $term_id;
    }

    public function init_zip_file()
    {

        // Init the zip archive
        $this->zip_instance = new \ZipArchive();

        // Init the zip file
        $this->zip_file = get_temp_dir() . '/gs-plugins/gs-team-plugin--export.zip';

        // Delete the zip file if it exists
        if (file_exists($this->zip_file)) unlink($this->zip_file);

        // Create the zip file
        wp_mkdir_p(dirname($this->zip_file));

        // Open the zip file
        $this->zip_instance->open($this->zip_file, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
    }

    public function send_zip_file_data()
    {

        // Close the zip file
        $this->zip_instance->close();

        // Send the zip file
        header('Content-Description: File Transfer');
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="export.zip"');
        header('Content-Length: ' . filesize($this->zip_file));
        readfile($this->zip_file);

        // Delete the zip file
        if (file_exists($this->zip_file)) unlink($this->zip_file);
        exit;
    }
}
