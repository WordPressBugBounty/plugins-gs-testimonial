<?php

defined( 'ABSPATH' ) || exit;

$routes = [
	[
		'slug'  => '/',
		'title' => __( 'Shortcodes', 'gs-testimonial' )
	],
	[
		'slug'  => '/shortcode',
		'title' => __( 'Create New', 'gs-testimonial' )
	],
	[
		'slug'  => '/preferences',
		'title' => __( 'Preferences', 'gs-testimonial' )
	],
	[
		'slug'  => '/bulk-import',
		'title' => __( 'Bulk Import', 'gs-testimonial' )
	],
	[
		'slug'  => '/demo-data',
		'title' => __( 'Demo Data', 'gs-testimonial' )
	],
	[
		'slug'  => '/import-export',
		'title' => __( 'Export & Import', 'gs-testimonial' )
	]
];

if ( ! gstm_fs()->is_paying_or_trial() ) {
	$routes[] = [
		'slug'  => '/go-pro',
		'title' => __( 'Go Pro', 'gs-testimonial' ),
		'class' => 'menu-go-pro'
	];
}

?>
<div class="app-container">
	<div class="main-container">
		<div id="gstm-shortcode-app">
			<header class="gstm-header">
				<div class="gs-containeer-f">
					<div class="gs-roow">
						<div class="logo-area gs-col-xs-6 gs-col-sm-5 gs-col-md-3">
							<router-link to="/">
								<img src="<?php echo esc_url( GSTM_PLUGIN_URI . '/assets/img/logo.svg' ); ?>" alt="<?php esc_attr_e( 'Solid Testimonials Logo', 'gs-testimonial' ); ?>">
								<small>v<?php echo esc_html( GSTM_VERSION ); ?></small>
								<?php if ( gstm_fs()->is_trial() ) : ?>
									<small class="is-pro"><?php esc_html_e( 'Pro trial', 'gs-testimonial' ); ?></small>
								<?php elseif ( gstm_fs()->is_paying() ) : ?>
									<small class="is-pro"><?php esc_html_e( 'Pro', 'gs-testimonial' ); ?></small>
								<?php endif; ?>
							</router-link>
						</div>
						<div class="menu-area gs-col-xs-6 gs-col-sm-7 gs-col-md-9 text-right">
							<div class="gstm-header-nav-wrap">
							<ul>
								<?php
								foreach ( $routes as $route ) { ?>
									<router-link to=<?php echo esc_attr( $route['slug'] ); ?> custom v-slot="{ isActive, href, navigate, isExactActive }">
										<li class="<?php echo esc_attr( $route['class'] ?? '' ); ?>" :class="[isActive ? 'router-link-active' : '', isExactActive ? 'router-link-exact-active' : '']">
											<a :href="href" @click="navigate" @keypress.enter="navigate" role="link"><?php echo esc_html( $route['title'] ); ?></a>
										</li>
									</router-link>
								<?php
								}
								?>
							</ul>
							<div v-if="isBuilderFocusMode" class="gstm-header-builder-actions">
								<router-link to="/" class="btn btn-sm btn-default gstm-shortcode-builder-back">
									<i class="zmdi zmdi-arrow-left"></i>
									<span><?php echo esc_html__( 'Back To WP', 'gs-testimonial' ); ?></span>
								</router-link>
							</div>
							</div>
						</div>
					</div>
				</div>
			</header>

			<div class="gstm-app-view-container">
				<router-view :key="$route.fullPath"></router-view>
			</div>

			<div
				v-if="isBuilderFocusMode && wpMenuOverlayOpen"
				class="gstm-builder-wp-menu-backdrop"
				@click="closeWpMenuOverlay"
			></div>

			<button
				v-if="isBuilderFocusMode"
				type="button"
				class="gstm-builder-wp-menu-trigger"
				:class="{ 'is-pulse': !focusPulseSeen, 'is-open': wpMenuOverlayOpen }"
				@click="toggleWpMenuOverlay"
				:aria-expanded="wpMenuOverlayOpen ? 'true' : 'false'"
				aria-label="<?php echo esc_attr__( 'WP Menu', 'gs-testimonial' ); ?>"
			>
				<span class="dashicons dashicons-menu" aria-hidden="true"></span>
				<span class="gstm-builder-wp-menu-trigger__label"><?php echo esc_html__( 'WP Menu', 'gs-testimonial' ); ?></span>
			</button>

		</div>
	</div>
</div>
