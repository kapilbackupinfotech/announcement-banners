<?php
/*
Plugin Name: Announcement Banners
Description: Advanced Banner Manager
Version: 1.0.0
Author: Amit
*/

if (!defined('ABSPATH')) {
    exit;
}

define('HBP_PATH', plugin_dir_path(__FILE__));
define('HBP_URL', plugin_dir_url(__FILE__));

require_once HBP_PATH . 'includes/class-banner-post-type.php';
require_once HBP_PATH . 'includes/class-banner-meta.php';
require_once HBP_PATH . 'includes/class-banner-render.php';
require_once HBP_PATH . 'includes/class-banner-svg.php';
require_once HBP_PATH . 'includes/class-banner-import-export.php';

new HBP_Banner_Post_Type();
new HBP_Banner_Meta();
new HBP_Banner_Render();
new HBP_Banner_SVG();
new HBP_Banner_Import_Export();

function hbp_enqueue_assets()   
{
    wp_enqueue_style(
        'hbp-style',
        HBP_URL . 'includes/assets/css/frontend.css',
        [],
        filemtime(HBP_PATH . 'includes/assets/css/frontend.css')
    );

    wp_enqueue_script(
        'hbp-script',
        HBP_URL . 'includes/assets/js/frontend.js',
        [],
        '1.0',
        true
    );

    // Conditionally enqueue Font Awesome if an active banner uses it.
    $render = new HBP_Banner_Render();
    if ($render->get_displayable_banner()) {
        // Enqueue Font Awesome for the icon picker
        wp_enqueue_style('hbp-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', [], '6.5.1');
    }
}
add_action('wp_enqueue_scripts', 'hbp_enqueue_assets');