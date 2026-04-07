<?php

/**
 * Astra-Meddilink Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra-Meddilink
 * @since 1.0.0
 */

/**
 * Define Constants
 */
define('CHILD_THEME_ASTRA_MEDDILINK_VERSION', '1.0.0');

/**
 * Enqueue styles
 */
function child_enqueue_styles()
{

	wp_enqueue_style('astra-meddilink-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css'), CHILD_THEME_ASTRA_MEDDILINK_VERSION, 'all');
}

add_action('wp_enqueue_scripts', 'child_enqueue_styles', 15);


function kansoftware_add_custom_schemas_to_head() {
    if (is_singular()) {
        $product_schema = get_field('product_schema_json');
        $faq_schema = get_field('faq_schema_json');
 
        if (!empty($product_schema)) {
            echo '<script type="application/ld+json">' . trim($product_schema) . '</script>';
        }
 
        if (!empty($faq_schema)) {
            echo '<script type="application/ld+json">' . trim($faq_schema) . '</script>';
        }
    }
	if (is_page('ivf-emr-software-philippines')) {
        echo '<link rel="alternate" href="https://meddilink.com/ivf-emr-software-philippines/" hreflang="en-ph" />';
		echo '<link rel="alternate" href="https://meddilink.com/fil/ivf-emr-software-philippines/" hreflang="fil-ph" />';
		echo '<link rel="alternate" href="https://meddilink.com/ivf-emr-software-philippines/" hreflang="x-default" />';
    }
}
add_action('wp_head', 'kansoftware_add_custom_schemas_to_head');


/** * Add custom code to the head section of the website
 * add to url "https://meddilink.com/wp-admin/theme-editor.php?file=functions.php&theme=astra-meddilink"
 */
