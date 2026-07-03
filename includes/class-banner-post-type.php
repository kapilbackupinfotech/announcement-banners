<?php

class HBP_Banner_Post_Type
{
    public function __construct()
    {
        add_action('init', [$this, 'register']);
        add_filter('manage_hero_banner_posts_columns', [$this, 'add_columns']);
        add_action('manage_hero_banner_posts_custom_column', [$this, 'render_columns'], 10, 2);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    public function register()
    {
        $labels = [
            'name'                  => _x('Announcement Banners', 'Post type general name', 'hero-banner-pro'),
            'singular_name'         => _x('Banner', 'Post type singular name', 'hero-banner-pro'),
            'menu_name'             => _x('Announcement Banners', 'Admin Menu text', 'hero-banner-pro'),
            'name_admin_bar'        => _x('Banner', 'Add New on Toolbar', 'hero-banner-pro'),
            'add_new'               => __('Add New', 'hero-banner-pro'),
            'add_new_item'          => __('Add New Banner', 'hero-banner-pro'),
            'new_item'              => __('New Banner', 'hero-banner-pro'),
            'edit_item'             => __('Edit Banner', 'hero-banner-pro'),
            'view_item'             => __('View Banner', 'hero-banner-pro'),
            'all_items'             => __('All Banners', 'hero-banner-pro'),
            'search_items'          => __('Search Banners', 'hero-banner-pro'),
            'parent_item_colon'     => __('Parent Banners:', 'hero-banner-pro'),
            'not_found'             => __('No banners found.', 'hero-banner-pro'),
            'not_found_in_trash'    => __('No banners found in Trash.', 'hero-banner-pro'),
            'featured_image'        => _x('Banner Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'hero-banner-pro'),
            'set_featured_image'    => _x('Set banner image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'hero-banner-pro'),
            'remove_featured_image' => _x('Remove banner image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'hero-banner-pro'),
            'use_featured_image'    => _x('Use as banner image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'hero-banner-pro'),
        ];

        register_post_type('hero_banner', [
            'labels' => $labels,
            'public' => false,
            'show_ui' => true,
            'menu_icon' => 'dashicons-images-alt2',
            'supports' => [
                'title'
            ],
        ]);
    }

    public function add_columns($columns)
    {
        $new_columns = [];
        $new_columns['cb'] = $columns['cb'];
        $new_columns['title'] = $columns['title'];
        $new_columns['shortcode'] = 'Shortcode';
        $new_columns['date'] = $columns['date'];
        return $new_columns;
    }

    public function render_columns($column, $post_id)
    {
        if ($column === 'shortcode') {
            $shortcode = '[hero_banner id="' . $post_id . '"]';
            echo '<code>' . esc_html($shortcode) . '</code>';
        }
    }

    /**
     * Enqueue admin-specific scripts and styles for the banner post type.
     */
    public function enqueue_assets($hook)
    {
        global $post;
        $screen = get_current_screen();

        // Enqueue on the banner list screen (for preview) and the edit screen (for meta boxes).
        if ($screen && $screen->id === 'hero_banner' && in_array($hook, ['post.php', 'post-new.php'])) {
            wp_enqueue_media();

            // Enqueue Font Awesome for the icon picker
            wp_enqueue_style('hbp-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', [], '6.5.1');

            // Enqueue Select2 for searchable dropdowns
            wp_enqueue_style('hbp-select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', [], '4.1.0-rc.0');
            wp_enqueue_script('hbp-select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], '4.1.0-rc.0', true);

            // Enqueue main admin style
            wp_enqueue_style('hbp-admin-style', plugins_url('../includes/assets/css/admin.css', __FILE__), ['wp-color-picker', 'hbp-select2'], '1.0.4');

            // Enqueue flatpickr from CDN
            wp_enqueue_style('flatpickr', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css', [], '4.6.13');
            wp_enqueue_script('flatpickr', 'https://cdn.jsdelivr.net/npm/flatpickr', [], '4.6.13', true);

            // Enqueue your admin script which initializes flatpickr
            wp_enqueue_script('hbp-admin-js', plugins_url('../includes/assets/js/admin.js', __FILE__), ['jquery', 'jquery-ui-sortable', 'wp-color-picker', 'flatpickr', 'hbp-select2'], '1.0.4', true);
        }
    }
}
