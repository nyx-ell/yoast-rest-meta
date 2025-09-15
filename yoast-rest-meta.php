<?php
/**
 * Plugin Name: Yoast REST Meta Support
 * Description: Adds REST API read/write support for Yoast SEO fields (focus keyphrase and meta description).
 * Version: 1.0.0
 * Author: Lin Websites
 * License: GPL2
 */

// Register Yoast SEO meta keys in the REST API
function koekoek_register_yoast_meta() {

    // Meta Description
    register_post_meta('post', '_yoast_wpseo_metadesc', [
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    // Focus Keyphrase
    register_post_meta('post', '_yoast_wpseo_focuskw', [
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
}
add_action('init', 'koekoek_register_yoast_meta');
