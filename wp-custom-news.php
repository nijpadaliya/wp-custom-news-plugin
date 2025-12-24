<?php
/**
 * Plugin Name: WP Custom News Plugin
 * Description: Custom News post type with shortcode.
 * Version: 1.0
 * Author: Nij
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Register Custom Post Type
 */
function wcn_register_news_post_type() {

    register_post_type( 'news', array(
        'labels' => array(
            'name'          => 'News',
            'singular_name' => 'News Item',
        ),
        'public'        => true,
        'show_in_rest'  => true,
        'supports'      => array( 'title', 'editor', 'thumbnail' ),
        'menu_icon'     => 'dashicons-megaphone',
    ));

}
add_action( 'init', 'wcn_register_news_post_type' );

/**
 * Shortcode: [news_list posts="5"]
 */
function wcn_news_list_shortcode( $atts ) {

    $atts = shortcode_atts( array(
        'posts' => 5,
    ), $atts );

    $args = array(
        'post_type'      => 'news',
        'posts_per_page' => intval( $atts['posts'] ),
    );

    // 🔥 Extensible query
    $args = apply_filters( 'wcn_news_query_args', $args );

    $query = new WP_Query( $args );

    if ( ! $query->have_posts() ) {
        return '<p>No news found.</p>';
    }

    ob_start();

    echo '<ul class="wcn-news-list">';

    while ( $query->have_posts() ) {
        $query->the_post();
        echo '<li>';
        echo '<a href="' . esc_url( get_permalink() ) . '">';
        echo esc_html( get_the_title() );
        echo '</a>';
        echo '</li>';
    }

    echo '</ul>';

    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode( 'news_list', 'wcn_news_list_shortcode' );
