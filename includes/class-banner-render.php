<?php 

class HBP_Banner_Render
{
    public function __construct()
    {
        add_action('template_redirect', [$this, 'setup_banner_hooks']);
        add_shortcode('hero_banner', [$this, 'render_shortcode']);
    }

    /**
     * Displays the banner on the selected frontend hook.
     */
    public function display_banner()
    {
        $banner = $this->get_displayable_banner();
        if (!$banner) {
            return;
        }

        echo $this->get_banner_html($banner->ID);
    }

    /**
     * Determines which hook to use for the banner based on its placement setting.
     */
    public function setup_banner_hooks()
    {
        $banner = $this->get_active_banner();
        if (!$banner) {
            return;
        }

        add_action('wp_head', [$this, 'print_custom_css']);
        add_action('wp_footer', [$this, 'print_custom_js'], 30);

        $placement = get_post_meta($banner->ID, '_hbp_placement', true) ?: 'body_open';

        if ($placement === 'after_header' || $placement === 'header') {
            add_action('wp_body_open', [$this, 'display_banner']);
            add_action('wp_footer', [$this, 'display_after_header_fallback_banner'], 5);
            add_action('wp_footer', [$this, 'move_banner_after_header_script'], 20);
        } elseif ($placement !== 'manual') {
            add_action('wp_body_open', [$this, 'display_banner']);
        }
    }

    /**
     * Renders the banner late only if the theme did not fire wp_body_open.
     */
    public function display_after_header_fallback_banner()
    {
        if (did_action('wp_body_open')) {
            return;
        }

        $this->display_banner();
    }

    /**
     * Moves the rendered banner after the theme header without buffering the page.
     */
    public function move_banner_after_header_script()
    {
        $banner = $this->get_displayable_banner();
        if (!$banner) {
            return;
        }
        ?>
        <script>
            (function () {
                var banner = document.getElementById('hbp-banner-<?php echo esc_js($banner->ID); ?>');
                var header = document.querySelector('header');

                if (banner && header && header.parentNode) {
                    header.parentNode.insertBefore(banner, header.nextSibling);
                }
            })();
        </script>
        <?php
    }

    public function print_custom_css()
    {
        $banner = $this->get_displayable_banner();
        if (!$banner) {
            return;
        }

        $custom_css = trim((string) get_post_meta($banner->ID, '_hbp_custom_css', true));
        if ($custom_css === '') {
            return;
        }
        ?>
        <style id="hbp-custom-css-<?php echo esc_attr($banner->ID); ?>">
            <?php echo wp_strip_all_tags($custom_css); ?>
        </style>
        <?php
    }

    public function print_custom_js()
    {
        $banner = $this->get_displayable_banner();
        if (!$banner) {
            return;
        }

        $custom_js = trim((string) get_post_meta($banner->ID, '_hbp_custom_js', true));
        if ($custom_js === '') {
            return;
        }
        ?>
        <script id="hbp-custom-js-<?php echo esc_attr($banner->ID); ?>">
            <?php echo str_replace('</script', '<\/script', $custom_js); ?>
        </script>
        <?php
    }

    /**
     * Renders the banner for the shortcode.
     * @param array $atts Shortcode attributes.
     * @return string The banner HTML.
     */
    public function render_shortcode($atts)
    {
        $atts = shortcode_atts(['id' => null], $atts, 'hero_banner');
        return $this->get_banner_html($atts['id']);
    }

    /**
     * Generates the HTML for a banner.
     * @param int|null $banner_id Optional. The ID of a specific banner to render. If null, the active banner is fetched.
     * @return string The generated banner HTML.     
     */
    public function get_banner_html($banner_id = null)
    {
        $banner = null;

        if ($banner_id) {
            $post = get_post($banner_id);
            if ($post && $post->post_type === 'hero_banner') {
                if ($this->is_banner_active($post)) {
                    $banner = $post;
                }
            }
        } else {
            // If no specific ID, get the highest priority active banner
            $banner = $this->get_active_banner();
        }

        if (!$banner) {
            return ''; // Return empty string if no banner found or active
        }

        $id = $banner->ID;
        $meta = get_post_meta($id);

        // Helper to get single meta value
        $get_meta = function ($key) use ($meta) {
            return isset($meta[$key][0]) ? maybe_unserialize($meta[$key][0]) : null;
        };

        $logos = $get_meta('_hbp_logos') ?: [];
        $buttons = $get_meta('_hbp_buttons') ?: [];
        $bg_image = $get_meta('_hbp_bg_image');
        $bg_image_mobile = $get_meta('_hbp_bg_image_mobile');
        $heading = $get_meta('_hbp_heading');
        $description = $get_meta('_hbp_description');
        $logo_max_width = $get_meta('_hbp_logo_max_width');
        $logo_max_width_mobile = $get_meta('_hbp_logo_max_width_mobile');
        $logo_gap = $get_meta('_hbp_logo_gap');
        $logo_gap_mobile = $get_meta('_hbp_logo_gap_mobile');
        $link = $get_meta('_hbp_link');
        $new_tab = $get_meta('_hbp_new_tab');
        $close_enabled = $get_meta('_hbp_close_enabled');
        $close_enabled = ($close_enabled === null || $close_enabled === '') ? 1 : (int) $close_enabled;
        $close_expiration = $get_meta('_hbp_close_expiration');
        
        $logo_style = '';
        if (!empty($logo_max_width)) {
            // Sanitize to ensure it's a valid CSS value (e.g., '60px', '5rem', '10%')
            $logo_style = 'style="max-width: ' . esc_attr($logo_max_width) . ';"';
        }

        $target = $new_tab ? '_blank' : '_self';

        $styles = [
            'wrapper' => $this->get_inline_styles('wrapper', $meta),
            'heading' => $this->get_inline_styles('heading', $meta),
            'description' => $this->get_inline_styles('description', $meta),
        ];

        ob_start(); // Start output buffering 

        $desktop_styles = [];
        if ($logo_gap) {
            $desktop_styles[] = "#hbp-banner-{$id} .hbp-logos-container { gap: " . esc_attr($logo_gap) . "; }";
        }

        $mobile_styles = [];
        if ($bg_image_mobile) {
            $mobile_styles[] = "#hbp-banner-{$id} { background-image: url('" . esc_url($bg_image_mobile) . "') !important; }";
        }
        if ($logo_max_width_mobile) {
            $mobile_styles[] = "#hbp-banner-{$id} .hbp-banner-logo { max-width: " . esc_attr($logo_max_width_mobile) . " !important; }";
        }
        if ($logo_gap_mobile) {
            $mobile_styles[] = "#hbp-banner-{$id} .hbp-logos-container { gap: " . esc_attr($logo_gap_mobile) . " !important; }";
        }
        ?>
        <?php if (!empty($desktop_styles) || !empty($mobile_styles)) : ?>
        <style>
            <?php echo implode("\n", $desktop_styles); ?>
            <?php if (!empty($mobile_styles)) : ?>
            @media (max-width: 767px) {
                <?php echo implode("\n", $mobile_styles); ?>
            }<?php endif; ?>
        </style>
        <?php endif; ?>

        <div id="hbp-banner-<?php echo esc_attr($id); ?>" class="hbp-banner-wrapper" data-banner-id="<?php echo esc_attr($id); ?>" data-close-enabled="<?php echo esc_attr($close_enabled ? '1' : '0'); ?>" data-close-expiration="<?php echo esc_attr($close_expiration); ?>" style="<?php echo esc_attr($styles['wrapper']); ?>">

            <?php if ($close_enabled) : ?>
            <button class="hbp-close">
                ×
            </button>
            <?php endif; ?>

            <?php if (!empty($link)) : ?>
                <a href="<?php echo esc_url($link); ?>"
                   target="<?php echo esc_attr($target); ?>">
            <?php endif; ?>

            <div class="hbp-logos-container">
                <?php if (is_array($logos)) foreach ($logos as $logo_url) : ?>
                    <img src="<?php echo esc_url($logo_url); ?>" class="hbp-banner-logo" <?php echo $logo_style; ?>>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($link)) : ?>
                </a>
            <?php endif; ?>

            <div class="hbp-text-container">
            <?php if ($heading) : ?>
                <?php 
                $h_style = [];
                ?>
                <h2 class="hbp-banner-heading" style="<?php echo esc_attr($styles['heading']); ?>"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>

            <?php if ($description) : ?>
                <p class="hbp-banner-description" style="<?php echo esc_attr($styles['description']); ?>"><?php echo wp_kses_post($description); ?></p>
            <?php endif; ?>
            </div>

            <?php if (!empty($buttons) && is_array($buttons)) : ?>
                <div class="hbp-buttons-container">
                    <?php foreach ($buttons as $btn) : 
                        $btn_style = $this->get_inline_styles('button', $btn);
                    ?>
                        <a href="<?php echo esc_url($btn['url']); ?>"
                           class="hbp-button"
                           style="<?php echo esc_attr($btn_style); ?>"
                           target="<?php echo esc_attr($target); ?>">
                            <?php if (!empty($btn['icon'])) : ?>
                                <span class="hbp-button-icon">
                                    <i class="<?php echo esc_attr($btn['icon']); ?>"></i>
                                </span>
                            <?php endif; ?>
                            <span class="hbp-button-text"><?php echo esc_html($btn['text']); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>

        <?php
        return ob_get_clean(); // Return the buffered content
    }

    /**
     * Generates sanitized inline styles for a banner element.
     *
     * @param string $element The element to generate styles for ('wrapper', 'heading', 'description', 'button').
     * @param array  $data    The data source (post meta array or button array).
     * @return string The sanitized inline style string.
     */
    private function get_inline_styles($element, $data)
    {
        $styles = [];

        // Helper to get single meta value from the pre-fetched meta array
        $get_meta = function ($key) use ($data) {
            return isset($data[$key][0]) ? maybe_unserialize($data[$key][0]) : null;
        };

        switch ($element) {
            case 'wrapper':
                $bg_image = $get_meta('_hbp_bg_image');
                $bg_gradient_start = esc_attr($get_meta('_hbp_bg_gradient_start'));
                $bg_gradient_end = esc_attr($get_meta('_hbp_bg_gradient_end'));
                $bg_gradient_direction = esc_attr($get_meta('_hbp_bg_gradient_direction')) ?: 'to right';

                if ($bg_image) {
                    $styles[] = "background-image: url(" . esc_url($bg_image) . "); background-size: cover; background-repeat: no-repeat; background-position: center;";
                } elseif ($bg_gradient_start && $bg_gradient_end) {
                    $styles[] = "background: linear-gradient({$bg_gradient_direction}, {$bg_gradient_start}, {$bg_gradient_end});";
                } else {
                    $styles[] = "background-color: #fff;"; // Default background
                }

                if ($text_color = sanitize_hex_color($get_meta('_hbp_text_color'))) $styles[] = "color: {$text_color};";
                if ($font_size = esc_attr($get_meta('_hbp_font_size'))) $styles[] = "font-size: {$font_size};";
                if ($aspect_ratio = esc_attr($get_meta('_hbp_aspect_ratio'))) $styles[] = "aspect-ratio: {$aspect_ratio};";

                $position = $get_meta('_hbp_position') ?: 'relative';
                if (!in_array($position, ['relative', 'static', 'absolute', 'fixed', 'sticky', 'footer_fixed'], true)) {
                    $position = 'relative';
                }

                $z_index = $get_meta('_hbp_z_index');
                $z_index = ($z_index === null || $z_index === '') ? 99999 : (int) $z_index;

                if ($position === 'footer_fixed') {
                    $styles[] = "position: fixed; right: 0; bottom: 0; left: 0; z-index: {$z_index};";
                } else {
                    $styles[] = "position: {$position}; z-index: {$z_index};";

                    if (in_array($position, ['fixed', 'sticky', 'absolute'], true)) {
                        $styles[] = "top: 0; right: 0; left: 0;";
                    }
                }
                
                $max_width = esc_attr($get_meta('_hbp_max_width')) ?: '1200px';
                $margin = in_array($position, ['absolute', 'fixed', 'footer_fixed'], true) ? '0 auto' : '20px auto';
                $styles[] = "max-width: {$max_width}; margin: {$margin};";
                break;

            case 'heading':
                if ($h_size = esc_attr($get_meta('_hbp_heading_font_size'))) $styles[] = "font-size: {$h_size};";
                if ($h_family = esc_attr($get_meta('_hbp_heading_font_family'))) $styles[] = "font-family: '{$h_family}';";
                if ($h_style = esc_attr($get_meta('_hbp_heading_font_style'))) $styles[] = "font-style: {$h_style};";
                if ($h_color = sanitize_hex_color($get_meta('_hbp_heading_color'))) $styles[] = "color: {$h_color};";
                break;

            case 'description':
                if ($d_size = esc_attr($get_meta('_hbp_desc_font_size'))) $styles[] = "font-size: {$d_size};";
                if ($d_family = esc_attr($get_meta('_hbp_desc_font_family'))) $styles[] = "font-family: '{$d_family}';";
                if ($d_style = esc_attr($get_meta('_hbp_desc_font_style'))) $styles[] = "font-style: {$d_style};";
                if ($d_color = sanitize_hex_color($get_meta('_hbp_desc_color'))) $styles[] = "color: {$d_color};";
                break;

            case 'button': // $data is the button array here
                if (!empty($data['bg']) && ($bg_color = sanitize_hex_color($data['bg']))) {
                    $styles[] = "--hbp-btn-bg: {$bg_color};";
                    $styles[] = "border-color: {$bg_color};";
                }
                if (!empty($data['clr']) && ($text_color = sanitize_hex_color($data['clr']))) {
                    $styles[] = "--hbp-btn-clr: {$text_color};";
                }
                if (!empty($data['hover_bg']) && ($hover_bg_color = sanitize_hex_color($data['hover_bg']))) {
                    $styles[] = "--hbp-btn-hover-bg: {$hover_bg_color};";
                }
                if (!empty($data['hover_clr']) && ($hover_text_color = sanitize_hex_color($data['hover_clr']))) {
                    $styles[] = "--hbp-btn-hover-clr: {$hover_text_color};";
                }
                break;
        }

        if ($element === 'button' && ($btn_border_radius = esc_attr($get_meta('_hbp_btn_border_radius')))) {
            $styles[] = "border-radius: {$btn_border_radius};";
        }

        return implode(' ', $styles);
    }

    private function get_active_banner()
    {
        $args = [
            'post_type' => 'hero_banner',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'meta_key' => '_hbp_priority',
            'orderby' => 'meta_value_num',
            'order' => 'DESC'
        ];

        $query = new WP_Query($args);

        if (!$query->have_posts()) {
            return false;
        }

        $banner = $query->posts[0];
        return $this->is_banner_active($banner) ? $banner : false;
    }

    public function get_displayable_banner()
    {
        $banner = $this->get_active_banner();

        if (!$banner) {
            return false;
        }

        $disabled_pages = get_post_meta($banner->ID, '_hbp_disabled_pages', true) ?: [];
        $disable_all_posts = get_post_meta($banner->ID, '_hbp_disable_all_posts', true);
        $disabled_paths = get_post_meta($banner->ID, '_hbp_disabled_paths', true);

        if (is_page() && in_array(get_the_ID(), $disabled_pages)) {
            return false;
        }

        if ($disable_all_posts && is_singular('post')) {
            return false;
        }

        if ($this->is_current_path_disabled($disabled_paths)) {
            return false;
        }

        return $banner;
    }

    private function is_current_path_disabled($disabled_paths)
    {
        if (empty($disabled_paths) || !is_string($disabled_paths)) {
            return false;
        }

        $request_uri = isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '/';
        $current_path = wp_parse_url($request_uri, PHP_URL_PATH);
        $current_path = $this->normalize_path($current_path ?: '/');

        $paths = preg_split('/\r\n|\r|\n/', $disabled_paths);
        foreach ($paths as $path) {
            $path = trim($path);
            if ($path === '') {
                continue;
            }

            $path = wp_parse_url($path, PHP_URL_PATH) ?: $path;
            $path = $this->normalize_path($path);

            if (strpos($path, '*') !== false) {
                $pattern = '#^' . str_replace('\*', '.*', preg_quote($path, '#')) . '$#i';
                if (preg_match($pattern, $current_path)) {
                    return true;
                }
                continue;
            }

            if ($current_path === $path) {
                return true;
            }
        }

        return false;
    }

    private function normalize_path($path)
    {
        $path = '/' . ltrim((string) $path, '/');
        $path = strtok($path, '?') ?: '/';

        if ($path !== '/') {
            $path = untrailingslashit($path);
        }

        return $path;
    }

    /**
     * Checks if a given banner post is active based on its settings.
     * @param WP_Post $banner The banner post object.
     * @return bool True if the banner is active, false otherwise.
     */
    private function is_banner_active($banner)
    {
        if ($banner->post_status !== 'publish') {
            return false;
        }
    
        $meta = get_post_meta($banner->ID);
    
        $get_meta = function ($key) use ($meta) {
            return isset($meta[$key][0]) ? maybe_unserialize($meta[$key][0]) : null;
        };
    
        $enabled = $get_meta('_hbp_enabled');
        if (!$enabled) {
            return false;
        }
    
        $now = current_time('timestamp');
        $current_day = strtolower(current_time('l')); // e.g., 'monday'
    
        // 1. Check Date Range
        $start_date = $get_meta('_hbp_start');
        $end_date = $get_meta('_hbp_end');
    
        if ($start_date && strtotime($start_date) > $now) {
            return false;
        }
        if ($end_date && strtotime($end_date . ' 23:59:59') < $now) {
            return false;
        }
    
        // 2. Check Day of the Week
        $schedule_days = $get_meta('_hbp_schedule_days');
        if (!empty($schedule_days) && is_array($schedule_days) && !in_array($current_day, $schedule_days)) {
            return false;
        }
    
        return true;
    }
}
