<?php
/**
 * Plugin Name: List Post Tags Shortcode
 * Plugin URI: https://wordpress.andremoura.com
 * Description: Shortcode [list_post_tags] to list all post tags on the site with options for format, sorting, exclusion, and caching.
 * Version: 1.0.2
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Andre Moura
 * Author URI: https://www.andremoura.com/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: list-post-tags-shortcode
 *
 * @package List_Post_Tags_Shortcode
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WLPT_VERSION', '1.0.2' );

/**
 * Get the current cache generation.
 *
 * The generation is part of every transient key. Bumping it invalidates all
 * cached tag lists at once, even when an external object cache is in use.
 *
 * @return string
 */
function wlpt_get_cache_version() {
	$version = get_option( 'wlpt_cache_version', '1' );
	return is_scalar( $version ) ? (string) $version : '1';
}

/**
 * Invalidate every cached tag list.
 */
function wlpt_clear_cache() {
	static $already_cleared = false;

	// Avoid repeated writes during bulk operations (imports, bulk edits).
	if ( $already_cleared ) {
		return;
	}
	$already_cleared = true;

	update_option( 'wlpt_cache_version', (string) microtime( true ), false );
}
add_action( 'created_post_tag', 'wlpt_clear_cache' );
add_action( 'edited_post_tag', 'wlpt_clear_cache' );
add_action( 'delete_post_tag', 'wlpt_clear_cache' );

/**
 * Clear the cache when term counts change (post published, trashed, retagged...).
 *
 * @param int    $tt_id    Term taxonomy ID.
 * @param string $taxonomy Taxonomy slug.
 */
function wlpt_maybe_clear_cache_on_count( $tt_id, $taxonomy = '' ) {
	if ( 'post_tag' === $taxonomy ) {
		wlpt_clear_cache();
	}
}
add_action( 'edited_term_taxonomy', 'wlpt_maybe_clear_cache_on_count', 10, 2 );

/**
 * Build the HTML for a single tag link.
 *
 * @param WP_Term $tag        Tag object.
 * @param bool    $show_count Whether to append the post count.
 * @return string Escaped HTML, or an empty string if the link is unavailable.
 */
function wlpt_get_tag_link_html( $tag, $show_count ) {
	$link = get_term_link( $tag );

	if ( is_wp_error( $link ) ) {
		return '';
	}

	$html = '<a href="' . esc_url( $link ) . '" rel="tag">' . esc_html( $tag->name ) . '</a>';

	if ( $show_count ) {
		$html .= ' <span class="wlpt-count">(' . esc_html( number_format_i18n( (int) $tag->count ) ) . ')</span>';
	}

	return $html;
}

/**
 * Main shortcode function.
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function wlpt_list_post_tags_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'format'     => 'ul',
			'orderby'    => 'name',
			'order'      => 'ASC',
			'show_count' => 'false',
			'exclude'    => '',
			'hide_empty' => 'true',
			'cache'      => '3600',
			'class'      => '',
		),
		$atts,
		'list_post_tags'
	);

	// Sanitize and whitelist attributes.
	$format = sanitize_key( $atts['format'] );
	if ( ! in_array( $format, array( 'ul', 'inline', 'comma' ), true ) ) {
		$format = 'ul';
	}

	$orderby = sanitize_key( $atts['orderby'] );
	if ( ! in_array( $orderby, array( 'name', 'count', 'slug', 'term_group' ), true ) ) {
		$orderby = 'name';
	}

	$order = strtoupper( sanitize_text_field( $atts['order'] ) );
	if ( ! in_array( $order, array( 'ASC', 'DESC' ), true ) ) {
		$order = 'ASC';
	}

	$show_count = filter_var( $atts['show_count'], FILTER_VALIDATE_BOOLEAN );
	$hide_empty = filter_var( $atts['hide_empty'], FILTER_VALIDATE_BOOLEAN );
	$cache_time = max( 0, (int) $atts['cache'] );
	$class      = sanitize_html_class( $atts['class'] );

	$exclude = array();
	if ( '' !== trim( (string) $atts['exclude'] ) ) {
		$exclude = array_values( array_filter( array_map( 'absint', explode( ',', $atts['exclude'] ) ) ) );
	}

	// The cache key depends on the generation, the locale and every sanitized option.
	$cache_key = 'wlpt_tags_' . md5(
		wp_json_encode(
			array(
				wlpt_get_cache_version(),
				determine_locale(),
				$format,
				$orderby,
				$order,
				$show_count,
				$hide_empty,
				$exclude,
				$class,
			)
		)
	);

	if ( $cache_time > 0 ) {
		$cached = get_transient( $cache_key );
		if ( false !== $cached ) {
			return $cached;
		}
	}

	$tags = get_terms(
		array(
			'taxonomy'   => 'post_tag',
			'orderby'    => $orderby,
			'order'      => $order,
			'hide_empty' => $hide_empty,
			'exclude'    => $exclude,
		)
	);

	if ( is_wp_error( $tags ) || empty( $tags ) ) {
		return '';
	}

	$container_class = 'wlpt-tags' . ( $class ? ' ' . $class : '' );

	if ( 'ul' === $format ) {
		$output = '<ul class="' . esc_attr( $container_class ) . '">';
		foreach ( $tags as $tag ) {
			$item = wlpt_get_tag_link_html( $tag, $show_count );
			if ( '' !== $item ) {
				$output .= '<li>' . $item . '</li>';
			}
		}
		$output .= '</ul>';
	} else {
		$items = array();
		foreach ( $tags as $tag ) {
			$item = wlpt_get_tag_link_html( $tag, $show_count );
			if ( '' !== $item ) {
				$items[] = $item;
			}
		}
		$separator = ( 'comma' === $format ) ? ', ' : ' ';
		$output    = '<div class="' . esc_attr( $container_class ) . '">' . implode( $separator, $items ) . '</div>';
	}

	if ( $cache_time > 0 ) {
		set_transient( $cache_key, $output, $cache_time );
	}

	return $output;
}
add_shortcode( 'list_post_tags', 'wlpt_list_post_tags_shortcode' );

if ( is_admin() ) {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-wlpt-admin-settings.php';
	new WLPT_Admin_Settings();
}
