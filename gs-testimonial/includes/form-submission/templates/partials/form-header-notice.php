<?php

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

if ( ! isset( $toggle_switch ) || $toggle_switch !== 'on' ) {
	return;
}

$heading = isset( $notice_label ) ? trim( (string) $notice_label ) : '';
$sub     = isset( $notice_sub_label ) ? trim( (string) $notice_sub_label ) : '';

if ( $heading === '' && $sub === '' ) {
	return;
}

$variant    = isset( $gstm_notice_header_variant ) ? $gstm_notice_header_variant : 'simple';
$is_fancy   = ( $variant === 'fancy' );
$is_theme_2 = ( $variant === 'theme-2' );
$is_theme_3 = ( $variant === 'theme-3' );
$is_theme_4 = ( $variant === 'theme-4' );
$close      = '</' . 'div>';

if ( $is_theme_4 ) :
	?>
	<div class="gstm-theme-4-header gstm-form-notice-header">
		<div class="gstm-theme-4-header-icon" aria-hidden="true">
			<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
				<path d="M8 10h8M8 14h5M12 3C7.03 3 3 6.58 3 11c0 2.02.9 3.84 2.36 5.17L4 21l5.12-2.56C10.4 18.81 11.17 19 12 19c4.97 0 9-3.58 9-8s-4.03-8-9-8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</div>
		<div class="gstm-theme-4-header-text">
			<?php if ( $heading !== '' ) : ?>
				<h4 class="notice_label"><?php echo esc_html( $heading ); ?></h4>
			<?php endif; ?>
			<?php if ( $sub !== '' ) : ?>
				<p class="notice_sub_label"><?php echo esc_html( $sub ); ?></p>
			<?php endif; ?>
		<?php echo $close; ?>
	<?php echo $close; ?>
	<?php
elseif ( $is_theme_3 ) :
	?>
	<div class="gstm-theme-3-header gstm-form-notice-header">
		<span class="gstm-theme-3-accent" aria-hidden="true"></span>
		<div class="gstm-theme-3-header-text">
			<?php if ( $heading !== '' ) : ?>
				<h4 class="notice_label"><?php echo esc_html( $heading ); ?></h4>
			<?php endif; ?>
			<?php if ( $sub !== '' ) : ?>
				<p class="notice_sub_label"><?php echo esc_html( $sub ); ?></p>
			<?php endif; ?>
		<?php echo $close; ?>
	<?php echo $close; ?>
	<?php
elseif ( $is_theme_2 ) :
	?>
	<div class="gstm-theme-2-header gstm-form-notice-header">
		<span class="gstm-theme-2-quote" aria-hidden="true">&ldquo;</span>
		<div class="gstm-theme-2-header-text">
			<?php if ( $heading !== '' ) : ?>
				<h4 class="notice_label"><?php echo esc_html( $heading ); ?></h4>
			<?php endif; ?>
			<?php if ( $sub !== '' ) : ?>
				<p class="notice_sub_label"><?php echo esc_html( $sub ); ?></p>
			<?php endif; ?>
		<?php echo $close; ?>
	<?php echo $close; ?>
	<?php
elseif ( $is_fancy ) :
	?>
	<div class="gstm-theme-1-main-header gstm-form-notice-header">
		<div class="gstm-mh-icon" aria-hidden="true">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
				<path d="M8 10h8M8 14h5M12 3C7.03 3 3 6.58 3 11c0 2.02.9 3.84 2.36 5.17L4 21l5.12-2.56C10.4 18.81 11.17 19 12 19c4.97 0 9-3.58 9-8s-4.03-8-9-8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
				<path d="M16.5 6.5l1 1.5 2.5.5-1.75 1.75.5 2.5-1.75-1-1.75 1 .5-2.5L15 8.5l2.5-.5 1-1.5z" fill="currentColor"/>
			</svg>
		<?php echo $close; ?>
		<div class="gstm-mh-text">
			<?php if ( $heading !== '' ) : ?>
				<h4 class="notice_label"><?php echo esc_html( $heading ); ?></h4>
			<?php endif; ?>
			<?php if ( $sub !== '' ) : ?>
				<p class="notice_sub_label"><?php echo esc_html( $sub ); ?></p>
			<?php endif; ?>
		<?php echo $close; ?>
	<?php echo $close; ?>
	<?php
else :
	?>
	<div class="gstm-form-notice-header">
		<?php if ( $heading !== '' ) : ?>
			<h4 class="notice_label"><?php echo esc_html( $heading ); ?></h4>
		<?php endif; ?>
		<?php if ( $sub !== '' ) : ?>
			<p class="notice_sub_label"><?php echo esc_html( $sub ); ?></p>
		<?php endif; ?>
	<?php echo $close; ?>
	<?php
endif;
