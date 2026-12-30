<?php
/** Small theme utilities. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function pc_field( $key, $post_id = 0 ) {
	return function_exists( 'hc_plugin_get_field' ) ? hc_plugin_get_field( $key, $post_id ) : get_post_meta( $post_id ?: get_the_ID(), '_hc_' . $key, true );
}

function pc_product_price( $post_id = 0 ) {
	$post_id = $post_id ?: get_the_ID();
	$price = pc_field( 'starting_price', $post_id );
	$interval = pc_field( 'billing_interval', $post_id );
	return $price ? $price . ( $interval ? '/' . $interval : '' ) : __( 'Pricing coming soon', 'plugin-crafter' );
}

function pc_product_status( $post_id = 0 ) {
	$status = pc_field( 'product_status', $post_id ?: get_the_ID() );
	return $status ? $status : 'coming_soon';
}

function pc_breadcrumbs() {
	if ( is_front_page() ) { return; }
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'plugin-crafter' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'plugin-crafter' ) . '</a> <span aria-hidden="true">/</span> ';
	if ( is_singular( 'hc_plugin' ) ) {
		$archive = get_post_type_archive_link( 'hc_plugin' );
		if ( $archive ) { echo '<a href="' . esc_url( $archive ) . '">' . esc_html__( 'Plugins', 'plugin-crafter' ) . '</a> <span aria-hidden="true">/</span> '; }
		echo esc_html( get_the_title() );
	} elseif ( is_singular( 'hc_documentation' ) || is_post_type_archive( 'hc_documentation' ) ) {
		$archive = get_post_type_archive_link( 'hc_documentation' );
		if ( is_singular( 'hc_documentation' ) && $archive ) { echo '<a href="' . esc_url( $archive ) . '">' . esc_html__( 'Documentation', 'plugin-crafter' ) . '</a> <span aria-hidden="true">/</span> '; echo esc_html( get_the_title() ); }
		else { echo esc_html__( 'Documentation', 'plugin-crafter' ); }
	} elseif ( is_page() ) { echo esc_html( get_the_title() ); }
	elseif ( is_category() || is_tag() ) { single_term_title(); }
	elseif ( is_search() ) { printf( esc_html__( 'Search: %s', 'plugin-crafter' ), esc_html( get_search_query() ) ); }
	else { echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); }
	echo '</nav>';
}

