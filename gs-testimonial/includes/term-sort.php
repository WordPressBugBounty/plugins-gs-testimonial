<?php

namespace GSTM;

/**
 * Protect direct access
 */
if (!defined('ABSPATH')) exit;

if (!class_exists('Term_Sort')) :

	class Term_Sort
	{

		var $ppp = '-1';

		public $data = [];

		public function __construct($data)
		{

			$this->data = array_map(function ($item) {
				return array_merge($this->get_default_data(), $item);
			}, $data);

			add_action('admin_init', array($this, 'migrate_term_order'));
			add_action('admin_menu', array($this, 'enable_sort'));
			add_filter('get_terms_orderby', array($this, 'get_terms_orderby'), 1, 2);
			add_filter('terms_clauses', array($this, 'terms_clauses'), 10, 3);

			if ($this->is_pro()) {
				add_action('wp_ajax_update_taxonomy_order', array($this, 'update_taxonomy_order'));
			}

			// Sortable
			add_filter('posts_orderby', array($this, 'order_posts'));
			add_action('admin_enqueue_scripts', array($this, 'sort_group_scripts'));

			if ($this->is_pro()) {
				add_action('wp_ajax_sort_gstm', array($this, 'save_sort_order'));
			}
		}

		public function is_pro()
		{
			return gstm_fs()->is_paying_or_trial();
		}

		/**
		 * Term meta key that stores the custom group order.
		 *
		 * Group order used to live in a `term_order` column added to the core
		 * `wp_terms` table. Core tables should not be altered, so the order is
		 * now kept in term meta.
		 */
		const ORDER_META_KEY = 'gstm_term_order';

		/**
		 * One-time copy of the old `wp_terms.term_order` values into term meta.
		 *
		 * The old column is left in place: other GS plugins may still read it.
		 *
		 * @since 3.3.11
		 */
		public function migrate_term_order()
		{
			if (get_option('gstm_term_order_migrated')) return;

			global $wpdb;

			$has_column = $wpdb->get_var($wpdb->prepare("SHOW COLUMNS FROM {$wpdb->terms} LIKE %s", 'term_order'));

			if ($has_column) {
				$rows = $wpdb->get_results($wpdb->prepare(
					"SELECT t.term_id, t.term_order FROM {$wpdb->terms} t INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_id = t.term_id WHERE tt.taxonomy = %s",
					'gs_testimonial_category'
				));

				foreach ((array) $rows as $row) {
					if ('' === get_term_meta((int) $row->term_id, self::ORDER_META_KEY, true)) {
						update_term_meta((int) $row->term_id, self::ORDER_META_KEY, (int) $row->term_order);
					}
				}
			}

			update_option('gstm_term_order_migrated', 1, false);
		}

		/**
		 * SQL expression that sorts by the stored group order.
		 *
		 * @return string
		 */
		private function order_sql()
		{
			return 'CAST(COALESCE(gstm_tm.meta_value, 0) AS SIGNED)';
		}

		/**
		 * Add Sort menu
		 */
		public function enable_sort()
		{
			add_submenu_page('edit.php?post_type=gs_testimonial', 'Sort Order', 'Sort Order', 'manage_options', 'sort_order_gs_testimonial', array($this, 'dhf_sort'), 3);
		}


		/**
		 * Sort Order page callback
		 */
		public function dhf_sort()
		{
			$object_type = isset($_GET['gs_object_type']) ? sanitize_key(wp_unslash($_GET['gs_object_type'])) : 'sort_gs_testimonial';

			if ($object_type !== 'sort_group_gs_testimonial') {
				$object_type = 'sort_gs_testimonial';
			}

			$is_group = $object_type === 'sort_group_gs_testimonial';

			// With nothing to sort, the upgrade prompt would only block the Add buttons.
			$has_items = $is_group ? $this->has_groups() : $this->has_testimonials();
			$locked    = ! gstm_fs()->can_use_premium_code() && $has_items;

			if ($locked) $this->print_pro_message();

			$base_url = admin_url('edit.php?post_type=gs_testimonial&page=sort_order_gs_testimonial');

		?>

			<div class="wrap">

				<div class="gs-plugins--sort-page">

					<div class="gs-plugins--sort-links">
						<a class="<?php echo ! $is_group ? 'gs-sort-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('gs_object_type', 'sort_gs_testimonial', $base_url)); ?>"><?php esc_html_e('Testimonials', 'gs-testimonial'); ?></a>
						<a class="<?php echo $is_group ? 'gs-sort-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('gs_object_type', 'sort_group_gs_testimonial', $base_url)); ?>"><?php esc_html_e('Categories', 'gs-testimonial'); ?></a>
					</div>

					<div class="gs-plugins--sort-content<?php echo $locked ? ' gstm-sort--locked' : ''; ?>"<?php echo $locked ? ' inert' : ''; ?>>
						<?php
						if ($is_group) {
							$this->gs_sort_member_groups();
						} else {
							$this->gs_sort_tstm_members();
						}
						?>
					</div>

				</div>

			</div>

		<?php
		}

		/**
		 * Whether there are any testimonials to sort
		 */
		private function has_testimonials()
		{
			return (new \WP_Query('post_type=gs_testimonial&post_status=any&posts_per_page=1&fields=ids'))->have_posts();
		}

		/**
		 * Whether there are any categories to sort
		 */
		private function has_groups()
		{
			$count = wp_count_terms(array('taxonomy' => 'gs_testimonial_category', 'hide_empty' => false));
			return ! is_wp_error($count) && (int) $count > 0;
		}

		/**
		 * Drag handle icon
		 */
		private function drag_icon()
		{
			return '<div class="sortable-content sortable-icon"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" aria-hidden="true"><path d="M28 14c0 0.266-0.109 0.516-0.297 0.703l-4 4c-0.187 0.187-0.438 0.297-0.703 0.297-0.547 0-1-0.453-1-1v-2h-6v6h2c0.547 0 1 0.453 1 1 0 0.266-0.109 0.516-0.297 0.703l-4 4c-0.187 0.187-0.438 0.297-0.703 0.297s-0.516-0.109-0.703-0.297l-4-4c-0.187-0.187-0.297-0.438-0.297-0.703 0-0.547 0.453-1 1-1h2v-6h-6v2c0 0.547-0.453 1-1 1-0.266 0-0.516-0.109-0.703-0.297l-4-4c-0.187-0.187-0.297-0.438-0.297-0.703s0.109-0.516 0.297-0.703l4-4c0.187-0.187 0.438-0.297 0.703-0.297 0.547 0 1 0.453 1 1v2h6v-6h-2c-0.547 0-1-0.453-1-1 0-0.266 0.109-0.516 0.297-0.703l4-4c0.187-0.187 0.438-0.297 0.703-0.297s0.516 0.109 0.703 0.297l4 4c0.187 0.187 0.297 0.438 0.297 0.703 0 0.547-0.453 1-1 1h-2v6h6v-2c0-0.547 0.453-1 1-1 0.266 0 0.516 0.109 0.703 0.297l4 4c0.187 0.187 0.297 0.438 0.297 0.703z"/></svg></div>';
		}

		/**
		 * Page title with the saving spinner
		 */
		private function page_title($title, $subtitle)
		{
		?>

			<h2 class="gs-plugin-title"><span><?php echo esc_html($title); ?></span> <img src="<?php echo esc_url(GSTM_PLUGIN_URI . '/assets/img/loader.svg'); ?>" id="loading-animation" alt="" /></h2>
			<p class="gs-plugin-subtitle"><?php echo esc_html($subtitle); ?></p>

		<?php
		}

		/**
		 * Note shown when there is nothing to sort
		 */
		private function empty_note($title, $text, $actions)
		{
		?>

			<div class="gstm-sort-empty">
				<span class="gstm-sort-empty--icon" aria-hidden="true"><span class="dashicons dashicons-sort"></span></span>
				<h3><?php echo esc_html($title); ?></h3>
				<p><?php echo esc_html($text); ?></p>
				<div class="gstm-sort-empty--actions">
					<?php foreach ($actions as $index => $action) : ?>
						<a class="button<?php echo 0 === $index ? ' button-primary' : ''; ?>" href="<?php echo esc_url($action['url']); ?>"><?php echo esc_html($action['label']); ?></a>
					<?php endforeach; ?>
				</div>
			</div>

		<?php
		}

		/**
		 * Side panel: a title, a line of text, optional steps and the help links
		 */
		private function side_panel($title, $text, $steps)
		{
		?>

			<div class="gstm-sort--side">
				<div class="gstm-sort--side-content">

					<h3><?php echo esc_html($title); ?></h3>
					<p><?php echo esc_html($text); ?></p>

					<?php if (! empty($steps)) : ?>
						<ol>
							<?php foreach ($steps as $step) : ?>
								<li><?php echo wp_kses_post($step); ?></li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>

					<div class="gstm-sort--side-links">
						<a href="https://docs.gsplugins.com/gs-testimonial-slider/manage-the-testimonials/sort-order/" target="_blank" rel="noopener"><span class="dashicons dashicons-book-alt" aria-hidden="true"></span><?php esc_html_e('Documentation', 'gs-testimonial'); ?></a>
						<a href="https://www.gsplugins.com/contact/" target="_blank" rel="noopener"><span class="dashicons dashicons-format-chat" aria-hidden="true"></span><?php esc_html_e('Contact Support', 'gs-testimonial'); ?></a>
					</div>

				</div>
			</div>

		<?php
		}

		/**
		 * Sort testimonial categories
		 */
		public function gs_sort_member_groups()
		{
			$terms = get_terms(
				array(
					'taxonomy'   => 'gs_testimonial_category',
					'hide_empty' => false,
				)
			);

			$this->page_title(
				__('Custom Order for Categories', 'gs-testimonial'),
				__('Drag the categories into the order you want. It saves automatically.', 'gs-testimonial')
			);

		?>

			<div class="gstm-sort--wrap">

				<div class="gstm-sort--area">

					<?php if (! is_wp_error($terms) && ! empty($terms)) : ?>

						<ul id="group-sortable-list">
							<?php foreach ($terms as $term) : ?>

								<li id="<?php echo esc_attr($term->term_id); ?>">
									<?php echo $this->drag_icon(); // phpcs:ignore WordPress.Security.EscapeOutput -- static markup. ?>
									<div class="sortable-content sortable-title"><?php echo esc_html($term->name); ?></div>
									<div class="sortable-content sortable-group">
										<span><?php echo esc_html(sprintf(
											/* translators: %s: number of testimonials. */
											_n('%s Testimonial', '%s Testimonials', (int) $term->count, 'gs-testimonial'),
											number_format_i18n((int) $term->count)
										)); ?></span>
									</div>
								</li>

							<?php endforeach; ?>
						</ul>

					<?php else : ?>

						<?php $this->empty_note(
							__('No categories yet', 'gs-testimonial'),
							__('Add your testimonial categories first, then drag them into the order you want.', 'gs-testimonial'),
							array(
								array('label' => __('Add New Category', 'gs-testimonial'), 'url' => admin_url('edit-tags.php?taxonomy=gs_testimonial_category&post_type=gs_testimonial')),
							)
						); ?>

					<?php endif; ?>

				</div>

				<?php $this->side_panel(
					__('Where This Order Is Used', 'gs-testimonial'),
					__('Category filters and lists on your site follow this order. No shortcode change is needed.', 'gs-testimonial'),
					array()
				); ?>

			</div>

		<?php
		}

		/**
		 * Sort testimonials
		 */
		public function gs_sort_tstm_members()
		{
			$sortable = new \WP_Query('post_type=gs_testimonial&posts_per_page=' . $this->ppp . '&orderby=menu_order&order=ASC');

			$strong = function ($text) {
				return '<strong>' . esc_html($text) . '</strong>';
			};

			/* translators: 1: setting name, 2: value to choose. */
			$set_text = __('Set %1$s to %2$s.', 'gs-testimonial');

			$this->page_title(
				__('Custom Order for Testimonials', 'gs-testimonial'),
				__('Drag the testimonials into the order you want. It saves automatically.', 'gs-testimonial')
			);

		?>

			<div class="gstm-sort--wrap">

				<div class="gstm-sort--area">

					<?php if ($sortable->have_posts()) : ?>

						<ul id="sortable-list">
							<?php
							while ($sortable->have_posts()) :

								$sortable->the_post();

								$post_id       = get_the_ID();
								$term_obj_list = get_the_terms($post_id, 'gs_testimonial_category');
								$terms_string  = '';

								if (is_array($term_obj_list)) {
									$terms_string = join('</span><span>', array_map('esc_html', wp_list_pluck($term_obj_list, 'name')));
								}

								if (! empty($terms_string)) $terms_string = '<span>' . $terms_string . '</span>';

								$reviewer = trim((string) get_post_meta($post_id, 'gs_t_client_name', true));
								$title    = get_the_title();
								$name     = '' !== $reviewer ? $reviewer : $title;

								// Designation and company, then the testimonial title when the reviewer name leads.
								$details = array_filter(array(
									trim((string) get_post_meta($post_id, 'gs_t_client_design', true)),
									trim((string) get_post_meta($post_id, 'gs_t_client_company', true)),
								));
								$subtitle = implode(', ', $details);

								if ('' !== $reviewer && '' !== $title && $title !== $reviewer) {
									$subtitle = '' !== $subtitle ? $subtitle . ' · ' . $title : $title;
								}

								$thumbnail = has_post_thumbnail() ? get_the_post_thumbnail($post_id, 'thumbnail', array('alt' => esc_attr($name))) : '';

								if (empty($thumbnail)) {
									$thumbnail = sprintf('<img src="%s" alt="" />', esc_url(GSTM_PLUGIN_URI . '/assets/img/no_img.png'));
								}

							?>
								<li id="<?php echo esc_attr($post_id); ?>">
									<?php echo $this->drag_icon(); // phpcs:ignore WordPress.Security.EscapeOutput -- static markup. ?>
									<div class="sortable-content sortable-thumbnail"><span><?php echo wp_kses_post($thumbnail); ?></span></div>
									<div class="sortable-content sortable-title">
										<?php echo esc_html($name); ?>
										<?php if (get_post_status() !== 'publish') : ?><em class="sortable-status"><?php echo esc_html(get_post_status_object(get_post_status())->label); ?></em><?php endif; ?>
										<?php if ('' !== $subtitle) : ?><small><?php echo esc_html($subtitle); ?></small><?php endif; ?>
									</div>
									<div class="sortable-content sortable-group"><?php echo wp_kses_post($terms_string); ?></div>
								</li>

							<?php endwhile;
							wp_reset_postdata();
							?>
						</ul>

					<?php else : ?>

						<?php $this->empty_note(
							__('No testimonials yet', 'gs-testimonial'),
							__('Add your testimonials first, then drag them into the order you want.', 'gs-testimonial'),
							array(
								array('label' => __('Add New Testimonial', 'gs-testimonial'), 'url' => admin_url('post-new.php?post_type=gs_testimonial')),
								array('label' => __('Install Demo Data', 'gs-testimonial'), 'url' => admin_url('edit.php?post_type=gs_testimonial&page=gst-shortcodes#/demo-data')),
							)
						); ?>

					<?php endif; ?>

				</div>

				<?php $this->side_panel(
					__('Query Settings for Testimonials', 'gs-testimonial'),
					__('Turn on your custom order in a shortcode.', 'gs-testimonial'),
					array(
						/* translators: %s: menu path. */
						sprintf(__('Create or edit a shortcode from %s.', 'gs-testimonial'), $strong(__('Solid Testimonials > Shortcodes', 'gs-testimonial'))),
						/* translators: %s: tab name. */
						sprintf(__('Open the %s tab.', 'gs-testimonial'), $strong(__('Query', 'gs-testimonial'))),
						sprintf($set_text, $strong(__('OrderBy', 'gs-testimonial')), $strong(__('Custom Order', 'gs-testimonial'))),
						sprintf($set_text, $strong(__('Order', 'gs-testimonial')), $strong('ASC')),
					)
				); ?>

			</div>

		<?php
		}

		/**
		 * Upgrade prompt shown over the page for free users
		 */
		public function print_pro_message()
		{
		?>

			<div class="gstm-sort-pro" role="note">
				<div class="gstm-sort-pro--card">
					<span class="gstm-sort-pro--icon" aria-hidden="true"><span class="dashicons dashicons-lock"></span></span>
					<p><strong><?php esc_html_e('Drag testimonials and categories into the exact order you want.', 'gs-testimonial'); ?></strong> <?php esc_html_e('Available in Pro.', 'gs-testimonial'); ?></p>
					<a class="button button-primary" href="<?php echo esc_url( pricing_url( 'sort-order' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e('Unlock custom order', 'gs-testimonial'); ?></a>
				</div>
			</div>

		<?php
		}


		/**
		 * Add JS and CSS to admin
		 */
		public function sort_group_scripts($hook)
		{

			if ($hook !== 'gs_testimonial_page_sort_order_gs_testimonial') return;

			wp_enqueue_style(
				'gstm-sort',
				GSTM_PLUGIN_URI . '/assets/admin/css/sort.min.css',
				array('dashicons'),
				GSTM_VERSION
			);

			// WordPress's page transition fades the previous page over this one on reload.
			wp_dequeue_style('wp-view-transitions-admin');

			wp_enqueue_script(
				'gstm-sort-order',
				GSTM_PLUGIN_URI . '/assets/admin/js/sort-group.min.js',
				array('jquery', 'jquery-ui-sortable'),
				GSTM_VERSION,
				true
			);

			wp_enqueue_script(
				'gstm-sort',
				GSTM_PLUGIN_URI . '/assets/admin/js/sort.min.js',
				array('jquery', 'jquery-ui-sortable'),
				GSTM_VERSION,
				true
			);

			wp_localize_script('gstm-sort-order', '_gstm_sort_group', array('nonce' => wp_create_nonce('_gstm_save_sort_group_order_')));
			wp_localize_script('gstm-sort', '_gstm_sort_data', array('nonce' => wp_create_nonce('_gstm_save_sort_order_gs_')));
		}


		public function get_terms_orderby($orderby, $args)
		{

			if (empty($args['taxonomy'])) return $orderby;

			if ($this->is_pro() && in_array('gs_testimonial_category', $args['taxonomy'])) {
				if (isset($args['orderby']) && $args['orderby'] == "term_order" && $orderby != "term_order") return $this->order_sql();
			}

			return $orderby;
		}

		public function terms_clauses($clauses, $taxonomies, $args)
		{

			if (empty($args['taxonomy'])) return $clauses;

			if (!$this->is_pro() || !in_array('gs_testimonial_category', $args['taxonomy'])) return $clauses;

			// A count query has no ORDER BY, so it needs no join either.
			if (isset($args['fields']) && 'count' === $args['fields']) return $clauses;

			global $wpdb;

			if (false === strpos($clauses['join'], 'gstm_tm')) {
				$clauses['join'] .= $wpdb->prepare(" LEFT JOIN {$wpdb->termmeta} AS gstm_tm ON (gstm_tm.term_id = t.term_id AND gstm_tm.meta_key = %s)", self::ORDER_META_KEY);
			}

			$options = [
				'adminsort' => '1',
				'autosort' => '1',
			];

			// if admin make sure use the admin setting
			if (is_admin()) {
				// return if use orderby columns
				if (isset($_GET['orderby']) && $_GET['orderby'] !=  'term_order') return $clauses;
				if ($options['adminsort'] == "1") $clauses['orderby'] = 'ORDER BY ' . $this->order_sql();
				return $clauses;
			}

			// if autosort, then force the menu_order
			if ($options['autosort'] == 1 && (!isset($args['ignore_term_order']) || (isset($args['ignore_term_order']) && $args['ignore_term_order'] !== TRUE))) {
				$clauses['orderby'] = 'ORDER BY ' . $this->order_sql();
			}

			return $clauses;
		}

		public function update_taxonomy_order()
		{

			if (!$this->is_pro()) wp_send_json_error();
			if (!current_user_can('manage_options')) {
				wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 403);
			}

			if (empty($_POST['_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_nonce'])), '_gstm_save_sort_group_order_')) {
				wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 401);
			}


			$order = isset($_POST['order']) ? explode(',', sanitize_text_field(wp_unslash($_POST['order']))) : array();
			$counter = 0;

			foreach ($order as $term_id) {
				$term_id = absint($term_id);
				$term    = $term_id ? get_term($term_id, 'gs_testimonial_category') : null;

				if (! $term || is_wp_error($term)) continue;

				update_term_meta($term_id, self::ORDER_META_KEY, $counter);
				$counter++;
			}

			return wp_send_json_success();
		}

		/**
		 * Alter the query on front and backend to order posts as desired.
		 */
		public function order_posts($orderby)
		{
			global $wpdb;
			global $wp_query;

			if (! isset($wp_query) || ! is_main_query()) return $orderby;

			if (is_post_type_archive('gs_testimonial')) {
				$orderby = "{$wpdb->posts}.menu_order, {$wpdb->posts}.post_date DESC";
			}

			return ($orderby);
		}

		/**
		 * Save the sort order to database
		 */
		public function save_sort_order()
		{
			if (!current_user_can('manage_options')) {
				wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 403);
			}

			if (empty($_POST['_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_nonce'])), '_gstm_save_sort_order_gs_')) {
				wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 401);
			}

			global $wpdb;
			$order   = explode(',', sanitize_text_field(wp_unslash($_POST['order'])));
			$counter = 0;

			foreach ($order as $post_id) {
				$post_id = intval($post_id);

				// Only testimonials can be reordered from this screen.
				if ( ! $post_id || 'gs_testimonial' !== get_post_type( $post_id ) ) {
					continue;
				}

				$update = $wpdb->update(
					$wpdb->posts,
					array('menu_order' => $counter),
					array('ID' => $post_id)
				);
				clean_post_cache($post_id);
				$counter++;
			}

			return wp_send_json_success();
		}

		public function get_default_data()
		{

			return [
				'post_type'  => 'gs_testimonial',
				'title'      => 'Sort Groups',
				'menu_title' => 'Sort Group Order',
				'menu_slug'  => 'sort_tax_group',
				'is_taxonomy' => false
			];
		}
	}

endif;
