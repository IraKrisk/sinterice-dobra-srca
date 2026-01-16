<?php
/**
 * Plugin Name: Macke Filter
 * Description: Custom filter plugin for Macke CPT (filter by spol, birth_year, keyword). Filtered results only on Macka archive.
 * Version: 1.5
 * Author: Ira
 * Text Domain: macke-filter
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Load plugin text domain for translations
 */
function macke_filter_load_textdomain() {
    load_plugin_textdomain( 'macke-filter', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'macke_filter_load_textdomain' );

/**
 * Enqueue styles
 */
function macke_filter_enqueue_styles() {
    wp_enqueue_style( 'macke-filter-css', plugin_dir_url( __FILE__ ) . 'macke-filter.css' );
}
add_action( 'wp_enqueue_scripts', 'macke_filter_enqueue_styles' );

/**
 * Shortcode output – filter form only
 */
function macke_filter_shortcode() {

    // Static strings registered for translation
    $label_zenka       = __( '&#381;enka', 'macke-filter' );
    $label_muzjak      = __( 'Mu&#382;jak', 'macke-filter' );
    $select_placeholder= __( 'Godina ro&#273;enja', 'macke-filter' );
    $search_placeholder= __( 'Potra&#382;i', 'macke-filter' );
    $apply_text        = __( 'Apply', 'macke-filter' );
    $reset_text        = __( 'Reset', 'macke-filter' );

    ob_start();

    // Begin form
    echo '<form method="get" class="macke-filter-form">';

    // Search box
    echo '<div class="macke-filter-group search-group">';
        echo '<input type="text" name="s" placeholder="' . esc_attr( $search_placeholder ) . '" value="' . (isset($_GET['s']) ? esc_attr($_GET['s']) : '') . '">';
    echo '</div>';

    // Gender checkboxes
    echo '<div class="macke-filter-group spol-group">';
        echo '<label class="macke-toggle">';
            echo '<input type="checkbox" name="spol[]" value="zenka" ' . (isset($_GET['spol']) && in_array('zenka', (array)$_GET['spol']) ? 'checked' : '') . '>';
            echo '<span>' . esc_html( $label_zenka ) . '</span>';
        echo '</label>';
        echo '<label class="macke-toggle">';
            echo '<input type="checkbox" name="spol[]" value="muzjak" ' . (isset($_GET['spol']) && in_array('muzjak', (array)$_GET['spol']) ? 'checked' : '') . '>';
            echo '<span>' . esc_html( $label_muzjak ) . '</span>';
        echo '</label>';
    echo '</div>';

    // Birth year dropdown
    echo '<div class="macke-filter-group year-group">';
        echo '<select name="birth_year">';
            echo '<option value="">' . esc_html( $select_placeholder ) . '</option>';

            $years = get_terms( array(
                'taxonomy'   => 'birth_year',
                'hide_empty' => false,
                'orderby'    => 'name',
                'order'      => 'DESC'
            ) );

            if ( ! empty($years) && ! is_wp_error($years) ) {
                foreach ( $years as $year ) {
                    $selected = (isset($_GET['birth_year']) && $_GET['birth_year'] == $year->slug) ? 'selected' : '';
                    echo '<option value="' . esc_attr($year->slug) . '" ' . $selected . '>' . esc_html( $year->name ) . '</option>';
                }
            }

        echo '</select>';
    echo '</div>';


    // Apply / Reset buttons
    echo '<div class="macke-filter-buttons">';
        echo '<a href="' . esc_url( get_post_type_archive_link('macka') ) . '" class="reset-button">' . esc_html( $reset_text ) . '</a>';
        echo '<button type="submit" class="apply-button">' . esc_html( $apply_text ) . '</button>';
    echo '</div>';

    echo '</form>';

    return ob_get_clean();
}
add_shortcode( 'macke_filter', 'macke_filter_shortcode' );

/**
 * Modify main query only on Macka archive
 */
function macke_filter_query( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) return;

    if ( is_post_type_archive('macka') ) {
        $tax_query = array();

        if ( !empty($_GET['spol']) ) {
            $tax_query[] = array(
                'taxonomy' => 'spol',
                'field'    => 'slug',
                'terms'    => (array) $_GET['spol'],
            );
        }

        if ( !empty($_GET['birth_year']) ) {
            $tax_query[] = array(
                'taxonomy' => 'birth_year',
                'field'    => 'slug',
                'terms'    => sanitize_text_field($_GET['birth_year']),
            );
        }

        if ( !empty($tax_query) ) {
            $query->set( 'tax_query', $tax_query );
        }

        if ( !empty($_GET['s']) ) {
            $query->set( 's', sanitize_text_field($_GET['s']) );
        }

        $query->set( 'posts_per_page', get_option('posts_per_page') );
    }
}
add_action( 'pre_get_posts', 'macke_filter_query' );