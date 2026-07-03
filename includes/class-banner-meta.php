<?php

class HBP_Banner_Meta
{
    public function __construct()
    {
        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
        add_action('save_post', [$this, 'save']);
    }

    public function add_meta_boxes()
    {
        add_meta_box(
            'hbp_banner_settings',
            'Banner Settings',
            [$this, 'render'],
            'hero_banner',
            'normal',
            'high'
        );
    }

    public function render($post)
    {
        wp_nonce_field('hbp_save_banner', 'hbp_nonce');

        $enabled = get_post_meta($post->ID, '_hbp_enabled', true);
        $close_enabled = metadata_exists('post', $post->ID, '_hbp_close_enabled') ? get_post_meta($post->ID, '_hbp_close_enabled', true) : 1;
        $close_expiration = get_post_meta($post->ID, '_hbp_close_expiration', true);
        $custom_css = get_post_meta($post->ID, '_hbp_custom_css', true);
        $custom_js = get_post_meta($post->ID, '_hbp_custom_js', true);
        $logos = get_post_meta($post->ID, '_hbp_logos', true) ?: [];
        $bg_image = get_post_meta($post->ID, '_hbp_bg_image', true);
        $bg_image_mobile = get_post_meta($post->ID, '_hbp_bg_image_mobile', true);
        $heading = get_post_meta($post->ID, '_hbp_heading', true);
        $description = get_post_meta($post->ID, '_hbp_description', true);
        $h_font_size = get_post_meta($post->ID, '_hbp_heading_font_size', true);
        $h_font_family = get_post_meta($post->ID, '_hbp_heading_font_family', true);
        $h_font_style = get_post_meta($post->ID, '_hbp_heading_font_style', true);
        $h_color = get_post_meta($post->ID, '_hbp_heading_color', true);
        $d_font_size = get_post_meta($post->ID, '_hbp_desc_font_size', true);
        $d_font_family = get_post_meta($post->ID, '_hbp_desc_font_family', true);
        $d_font_style = get_post_meta($post->ID, '_hbp_desc_font_style', true);
        $d_color = get_post_meta($post->ID, '_hbp_desc_color', true);
        $buttons = get_post_meta($post->ID, '_hbp_buttons', true) ?: [];
        $bg_gradient_start = get_post_meta($post->ID, '_hbp_bg_gradient_start', true);
        $bg_gradient_end = get_post_meta($post->ID, '_hbp_bg_gradient_end', true);
        $bg_gradient_direction = get_post_meta($post->ID, '_hbp_bg_gradient_direction', true) ?: 'to right';
        $text_color = get_post_meta($post->ID, '_hbp_text_color', true);
        $font_size = get_post_meta($post->ID, '_hbp_font_size', true);
        $max_width = get_post_meta($post->ID, '_hbp_max_width', true);
        $position = get_post_meta($post->ID, '_hbp_position', true) ?: 'relative';
        $z_index = get_post_meta($post->ID, '_hbp_z_index', true);
        $logo_max_width = get_post_meta($post->ID, '_hbp_logo_max_width', true);
        $logo_max_width_mobile = get_post_meta($post->ID, '_hbp_logo_max_width_mobile', true);
        $logo_gap = get_post_meta($post->ID, '_hbp_logo_gap', true);
        $logo_gap_mobile = get_post_meta($post->ID, '_hbp_logo_gap_mobile', true);
        $aspect_ratio = get_post_meta($post->ID, '_hbp_aspect_ratio', true);
        $placement = get_post_meta($post->ID, '_hbp_placement', true) ?: 'body_open';
        if ($placement === 'header') {
            $placement = 'after_header';
        }
        $btn_bg_color = get_post_meta($post->ID, '_hbp_btn_bg_color', true);
        $btn_text_color = get_post_meta($post->ID, '_hbp_btn_text_color', true);
        $link = get_post_meta($post->ID, '_hbp_link', true);
        $btn_border_radius = get_post_meta($post->ID, '_hbp_btn_border_radius', true);
        $button_text = get_post_meta($post->ID, '_hbp_button_text', true);
        $button_url = get_post_meta($post->ID, '_hbp_button_url', true);
        $new_tab = get_post_meta($post->ID, '_hbp_new_tab', true);
        $priority = get_post_meta($post->ID, '_hbp_priority', true);
        $start = get_post_meta($post->ID, '_hbp_start', true);
        $end = get_post_meta($post->ID, '_hbp_end', true);
        $schedule_days = get_post_meta($post->ID, '_hbp_schedule_days', true) ?: [];
        $disabled_pages = get_post_meta($post->ID, '_hbp_disabled_pages', true) ?: [];
        $disable_all_posts = get_post_meta($post->ID, '_hbp_disable_all_posts', true);
        $disabled_paths = get_post_meta($post->ID, '_hbp_disabled_paths', true);
        $days_of_week = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        $font_families = [
            'System Fonts' => [
                'serif' => 'Serif',
                'sans-serif' => 'Sans-Serif',
                'monospace' => 'Monospace',
            ],
            'Web Safe Fonts' => [
                'Arial, Helvetica, sans-serif' => 'Arial',
                'Georgia, serif' => 'Georgia',
                '"Times New Roman", Times, serif' => 'Times New Roman',
                'Verdana, Geneva, sans-serif' => 'Verdana',
            ],
            'Google Fonts' => [
                'Lato, sans-serif' => 'Lato',
                'Montserrat, sans-serif' => 'Montserrat',
                'Open Sans, sans-serif' => 'Open Sans',
                'Roboto, sans-serif' => 'Roboto',
                'Playfair Display, serif' => 'Playfair Display',
            ]
        ];

        $fa_icons = $this->get_fontawesome_icons();
        ?>

        <div class="hbp-meta-grid">
            
            <!-- General Settings -->
            <div class="hbp-card">
                <div class="hbp-card-header">General Status</div>
                <div class="hbp-card-body">
                    <div class="hbp-field">
                        <label>Visibility Toggle</label>
                        <label class="hbp-switch">
                            <input type="checkbox" name="hbp_enabled" value="1" <?php checked($enabled, 1); ?>>
                            <span class="hbp-slider"></span>
                        </label>
                        <span class="description" style="margin-left: 10px;">Enable this banner</span>
                    </div>
                    <div class="hbp-field">
                        <label>Copy Shortcode</label>
                        <input type="text" readonly class="hbp-copy-shortcode" value='[hero_banner id="<?php echo $post->ID; ?>"]'>
                    </div>
                    <div class="hbp-field">
                        <label>Display Priority</label>
                        <input type="number" name="hbp_priority" value="<?php echo esc_attr($priority !== '' ? $priority : 100); ?>">
                    </div>
                    <div class="hbp-field">
                        <label>Close Button</label>
                        <label>
                            <input type="checkbox" name="hbp_close_enabled" value="1" <?php checked($close_enabled, 1); ?>>
                            Enable close button
                        </label>
                        <p class="description">Uses browser storage with key hbp_banner_closed_<?php echo esc_html($post->ID); ?>.</p>
                    </div>
                    <div class="hbp-field">
                        <label>Close Expiration</label>
                        <input type="text" name="hbp_close_expiration" value="<?php echo esc_attr($close_expiration); ?>" placeholder="e.g. 14 or 19 Jun 2026 11:12:00 UTC">
                        <p class="description">Enter days, fractions like 0.5, or an exact date/time. Leave blank to keep hidden until browser storage is cleared.</p>
                    </div>
                    <div class="hbp-field">
                        <label>Placement</label>
                        <div class="hbp-radio-group">
                            <label>
                                <input type="radio" name="hbp_placement" value="body_open" <?php checked($placement, 'body_open'); ?>>
                                Insert at top of &lt;body&gt; (Recommended)
                            </label>
                            <label>
                                <input type="radio" name="hbp_placement" value="after_header" <?php checked($placement, 'after_header'); ?>>
                                Insert after site header
                            </label>
                            <label>
                                <input type="radio" name="hbp_placement" value="manual" <?php checked($placement, 'manual'); ?>>
                                Manual shortcode only
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Media Assets -->
            <div class="hbp-card">
                <div class="hbp-card-header">Logos / Center Images</div>
                <div class="hbp-card-body">
                    <div class="hbp-flex">
                        <div class="hbp-field">
                            <label>Logo Max Width</label>
                            <input type="text" name="hbp_logo_max_width" value="<?php echo esc_attr($logo_max_width); ?>" placeholder="e.g. 60px">
                        </div>
                        <div class="hbp-field">
                            <label>Mobile Logo Max Width</label>
                            <input type="text" name="hbp_logo_max_width_mobile" value="<?php echo esc_attr($logo_max_width_mobile); ?>" placeholder="e.g. 40px">
                        </div>
                    </div>
                    <div class="hbp-flex">
                        <div class="hbp-field">
                            <label>Logo Gap</label>
                            <input type="text" name="hbp_logo_gap" value="<?php echo esc_attr($logo_gap); ?>" placeholder="e.g. 40px">
                        </div>
                        <div class="hbp-field">
                            <label>Mobile Logo Gap</label>
                            <input type="text" name="hbp_logo_gap_mobile" value="<?php echo esc_attr($logo_gap_mobile); ?>" placeholder="e.g. 20px">
                        </div>
                    </div>
                    <div id="hbp-logo-repeater">
                        <?php foreach ($logos as $logo_url) : ?>
                            <div class="hbp-logo-item">
                                <span class="dashicons dashicons-menu hbp-drag-handle" style="position: absolute; bottom: 5px; left: 5px;"></span>
                                <img src="<?php echo esc_url($logo_url); ?>" class="hbp-preview">
                                
                                <input type="hidden" name="hbp_logos[]" value="<?php echo esc_attr($logo_url); ?>">
                                
                                <button type="button" class="button button-small hbp-upload" style="position: absolute; bottom: 5px; right: 5px;" title="Select Image">
                                    <span class="dashicons dashicons-edit"></span>
                                </button>
                                <button type="button" class="hbp-remove-row">×</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" id="hbp-add-logo" class="button hbp-add-row" data-target="logo">Add Logo/Image</button>
                </div>
            </div>

            <!-- Banner Content -->
            <div class="hbp-card">
                <div class="hbp-card-header">Banner Content</div>
                <div class="hbp-card-body">
                    <div class="hbp-field">
                        <label>Heading</label>
                        <input type="text" name="hbp_heading" value="<?php echo esc_attr($heading); ?>" placeholder="e.g. Finding Freedom This Pesach">
                        <div class="hbp-flex" style="margin-top:10px;">
                            <div class="hbp-field"><label>H. Size</label><input type="text" name="hbp_heading_font_size" value="<?php echo esc_attr($h_font_size); ?>" placeholder="32px"></div>
                            <div class="hbp-field">
                                <label>H. Family</label>
                                <select name="hbp_heading_font_family">
                                    <?php foreach ($font_families as $group => $fonts) : ?>
                                        <optgroup label="<?php echo esc_attr($group); ?>">
                                            <?php foreach ($fonts as $value => $label) : ?>
                                                <option value="<?php echo esc_attr($value); ?>" <?php selected($h_font_family, $value); ?>><?php echo esc_html($label); ?></option>
                                            <?php endforeach; ?>
                                        </optgroup>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="hbp-field">
                                <label>H. Style</label>
                                <select name="hbp_heading_font_style">
                                    <option value="normal" <?php selected($h_font_style, 'normal'); ?>>Normal</option>
                                    <option value="italic" <?php selected($h_font_style, 'italic'); ?>>Italic</option>
                                </select>
                            </div>
                            <div class="hbp-field"><label>H. Color</label><input type="text" name="hbp_heading_color" value="<?php echo esc_attr($h_color); ?>" class="hbp-color-field"></div>
                        </div>
                    </div>
                    <div class="hbp-field">
                        <label>Description</label>
                        <textarea name="hbp_description" rows="3" style="width:100%;"><?php echo esc_textarea($description); ?></textarea>
                        <div class="hbp-flex" style="margin-top:10px;">
                            <div class="hbp-field"><label>D. Size</label><input type="text" name="hbp_desc_font_size" value="<?php echo esc_attr($d_font_size); ?>" placeholder="16px"></div>
                            <div class="hbp-field">
                                <label>D. Family</label>
                                <select name="hbp_desc_font_family">
                                    <?php foreach ($font_families as $group => $fonts) : ?>
                                        <optgroup label="<?php echo esc_attr($group); ?>">
                                            <?php foreach ($fonts as $value => $label) : ?>
                                                <option value="<?php echo esc_attr($value); ?>" <?php selected($d_font_family, $value); ?>><?php echo esc_html($label); ?></option>
                                            <?php endforeach; ?>
                                        </optgroup>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="hbp-field">
                                <label>D. Style</label>
                                <select name="hbp_desc_font_style">
                                    <option value="normal" <?php selected($d_font_style, 'normal'); ?>>Normal</option>
                                    <option value="italic" <?php selected($d_font_style, 'italic'); ?>>Italic</option>
                                </select>
                            </div>
                            <div class="hbp-field"><label>D. Color</label><input type="text" name="hbp_desc_color" value="<?php echo esc_attr($d_color); ?>" class="hbp-color-field"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appearance & Design -->
            <div class="hbp-card">
                <div class="hbp-card-header">Style & Layout</div>
                <div class="hbp-card-body">
                    <div class="hbp-field">
                        <label>Background Image</label>
                        <div class="hbp-img-upload">
                            <input type="text" name="hbp_bg_image" value="<?php echo esc_attr($bg_image); ?>">
                            <button class="button hbp-upload">Select</button>
                        </div>
                        <p class="description">Optional background image for the card.</p>
                    </div>
                    <div class="hbp-field">
                        <label>Mobile Background Image</label>
                        <div class="hbp-img-upload">
                            <input type="text" name="hbp_bg_image_mobile" value="<?php echo esc_attr($bg_image_mobile); ?>">
                            <button class="button hbp-upload">Select</button>
                        </div>
                        <p class="description">Optional. Overrides the main background image on screens less than 768px wide.</p>
                    </div>
                    <div class="hbp-flex">
                        <div class="hbp-field">
                            <label>Text Color</label>
                            <input type="text" name="hbp_text_color" value="<?php echo esc_attr($text_color); ?>" class="hbp-color-field">
                        </div>
                    </div>
                    <div class="hbp-flex">
                        <div class="hbp-field">
                            <label>Gradient Start</label>
                            <input type="text" name="hbp_bg_gradient_start" value="<?php echo esc_attr($bg_gradient_start); ?>" class="hbp-color-field">
                        </div>
                        <div class="hbp-field">
                            <label>Gradient End</label>
                            <input type="text" name="hbp_bg_gradient_end" value="<?php echo esc_attr($bg_gradient_end); ?>" class="hbp-color-field">
                        </div>
                        <div class="hbp-field">
                            <label>Gradient Direction</label>
                            <select name="hbp_bg_gradient_direction">
                                <option value="to right" <?php selected($bg_gradient_direction, 'to right'); ?>>To Right</option>
                                <option value="to left" <?php selected($bg_gradient_direction, 'to left'); ?>>To Left</option>
                                <option value="to top" <?php selected($bg_gradient_direction, 'to top'); ?>>To Top</option>
                                <option value="to bottom" <?php selected($bg_gradient_direction, 'to bottom'); ?>>To Bottom</option>
                                <option value="to top right" <?php selected($bg_gradient_direction, 'to top right'); ?>>To Top Right</option>
                                <option value="to top left" <?php selected($bg_gradient_direction, 'to top left'); ?>>To Top Left</option>
                                <option value="to bottom right" <?php selected($bg_gradient_direction, 'to bottom right'); ?>>To Bottom Right</option>
                                <option value="to bottom left" <?php selected($bg_gradient_direction, 'to bottom left'); ?>>To Bottom Left</option>
                            </select>
                        </div>
                    </div>
                    <div class="hbp-flex">
                        <div class="hbp-field">
                            <label>Font Size</label>
                            <input type="text" name="hbp_font_size" value="<?php echo esc_attr($font_size); ?>" placeholder="18px">
                        </div>
                        <div class="hbp-field">
                            <label>Max Width</label>
                            <input type="text" name="hbp_max_width" value="<?php echo esc_attr($max_width); ?>" placeholder="1200px">
                        </div>
                        <div class="hbp-field">
                            <label>Z-Index</label>
                            <input type="number" name="hbp_z_index" value="<?php echo esc_attr($z_index !== '' ? $z_index : 99999); ?>">
                        </div>
                    </div>
                    <div class="hbp-field">
                        <label>Position</label>
                        <div class="hbp-radio-group">
                            <label>
                                <input type="radio" name="hbp_position" value="relative" <?php checked($position, 'relative'); ?>>
                                Relative (default)
                            </label>
                            <label>
                                <input type="radio" name="hbp_position" value="static" <?php checked($position, 'static'); ?>>
                                Static
                            </label>
                            <label>
                                <input type="radio" name="hbp_position" value="absolute" <?php checked($position, 'absolute'); ?>>
                                Absolute
                            </label>
                            <label>
                                <input type="radio" name="hbp_position" value="fixed" <?php checked($position, 'fixed'); ?>>
                                Fixed
                            </label>
                            <label>
                                <input type="radio" name="hbp_position" value="sticky" <?php checked($position, 'sticky'); ?>>
                                Sticky
                            </label>
                            <label>
                                <input type="radio" name="hbp_position" value="footer_fixed" <?php checked($position, 'footer_fixed'); ?>>
                                Footer (fixed bottom)
                            </label>
                        </div>
                    </div>
                    <div class="hbp-flex">
                        <div class="hbp-field">
                            <label>Aspect Ratio</label>
                            <select name="hbp_aspect_ratio">
                                <option value="" <?php selected($aspect_ratio, ''); ?>>Auto / None</option>
                                <option value="16/9" <?php selected($aspect_ratio, '16/9'); ?>>16:9 (Widescreen)</option>
                                <option value="4/3" <?php selected($aspect_ratio, '4/3'); ?>>4:3 (Standard)</option>
                                <option value="1/1" <?php selected($aspect_ratio, '1/1'); ?>>1:1 (Square)</option>
                                <option value="21/9" <?php selected($aspect_ratio, '21/9'); ?>>21:9 (Cinematic)</option>
                                <option value="3/1" <?php selected($aspect_ratio, '3/1'); ?>>3:1 (Wide Banner)</option>
                                <option value="4/1" <?php selected($aspect_ratio, '4/1'); ?>>4:1 (Extra Wide Banner)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action & Link -->
            <div class="hbp-card">
                <div class="hbp-card-header">Buttons / CTA Actions</div>
                <div class="hbp-card-body">
                    <div class="hbp-field">
                        <label>Global Link</label>
                        <input type="url" name="hbp_link" value="<?php echo esc_attr($link); ?>">
                    </div>
                    <div class="hbp-field">
                        <label>Button Border Radius</label>
                        <input type="text" name="hbp_btn_border_radius" value="<?php echo esc_attr($btn_border_radius); ?>" placeholder="e.g. 50px or 0.5rem">
                    </div>
                    <div id="hbp-button-repeater">
                        <?php foreach ($buttons as $btn) : ?>
                            <div class="hbp-repeater-row hbp-card" style="padding:10px; margin-bottom:10px;">
                                <div class="hbp-flex" style="align-items: center;">
                                    <span class="dashicons dashicons-menu hbp-drag-handle"></span>
                                    <div class="hbp-field"><label>Text</label><input type="text" name="hbp_btn_text[]" value="<?php echo esc_attr($btn['text']); ?>"></div>
                                    <div class="hbp-field"><label>URL</label><input type="url" name="hbp_btn_url[]" value="<?php echo esc_attr($btn['url']); ?>"></div>
                                    <div class="hbp-field">
                                        <label>Icon</label>
                                        <select name="hbp_btn_icon[]" class="hbp-icon-picker" data-placeholder="Select an icon" style="width: 100%;">
                                            <option value="">No Icon</option>
                                            <?php foreach ($fa_icons as $class => $name) : ?>
                                                <option value="<?php echo esc_attr($class); ?>" <?php selected($btn['icon'] ?? '', $class); ?> data-icon="<?php echo esc_attr($class); ?>">
                                                    <?php echo esc_html($name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="hbp-flex">
                                    <div class="hbp-field"><label>BG</label><input type="text" name="hbp_btn_bg[]" value="<?php echo esc_attr($btn['bg']); ?>" class="hbp-color-field"></div>
                                    <div class="hbp-field"><label>Color</label><input type="text" name="hbp_btn_clr[]" value="<?php echo esc_attr($btn['clr']); ?>" class="hbp-color-field"></div>
                                    <div class="hbp-field"><label>Hover BG</label><input type="text" name="hbp_btn_hover_bg[]" value="<?php echo esc_attr($btn['hover_bg'] ?? ''); ?>" class="hbp-color-field"></div>
                                    <div class="hbp-field"><label>Hover Color</label><input type="text" name="hbp_btn_hover_clr[]" value="<?php echo esc_attr($btn['hover_clr'] ?? ''); ?>" class="hbp-color-field"></div>
                                </div>
                                <button type="button" class="button hbp-remove-row">Remove Button</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" id="hbp-add-button" class="button hbp-add-row" data-target="button">Add New Button</button>

                    <div class="hbp-flex">
                 
                    <div class="hbp-field" style="margin-top: 10px;">
                         <label>
                            <input type="checkbox" name="hbp_new_tab" value="1" <?php checked($new_tab,1); ?>>
                            Open in new tab
                        </label>
                    </div>
                       </div>
                </div>
            </div>

            <!-- Scheduling -->
            <div class="hbp-card">
                <div class="hbp-card-header">Schedule Banner</div>
                <div class="hbp-card-body">
                    <div class="hbp-flex" style="gap: 10px; margin-bottom: 10px;">
                        <div class="hbp-field">
                            <label for="hbp_start">Start After Date</label>
                            <input type="text" id="hbp_start" name="hbp_start" value="<?php echo esc_attr($start); ?>" class="hbp-datepicker" placeholder="Any time">
                        </div>
                        <div class="hbp-field">
                            <label for="hbp_end">Remove After Date</label>
                            <input type="text" id="hbp_end" name="hbp_end" value="<?php echo esc_attr($end); ?>" class="hbp-datepicker" placeholder="No expiry">
                        </div>
                    </div>
                     <div class="hbp-field">
                        <label>Display on Days</label>
                        <div class="hbp-days-switches" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: center; margin-top: 5px;">
                            <?php foreach ($days_of_week as $day) : ?>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <label class="hbp-switch">
                                        <input type="checkbox" name="hbp_schedule_days[]" value="<?php echo esc_attr($day); ?>" <?php checked(in_array($day, $schedule_days)); ?>>
                                        <span class="hbp-slider"></span>
                                    </label>
                                    <span style="font-size: 13px;"><?php echo esc_html(ucfirst($day)); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <p class="description">Enable the days this banner should be active. Leave all off to show every day.</p>
                    </div>
                </div>
            </div>

            <!-- Display Conditions -->
            <div class="hbp-card">
                <div class="hbp-card-header">Display Conditions</div>
                <div class="hbp-card-body">
                    <div class="hbp-field">
                        <label>Disable on All Posts</label>
                        <label class="hbp-switch">
                            <input type="checkbox" name="hbp_disable_all_posts" value="1" <?php checked($disable_all_posts, 1); ?>>
                            <span class="hbp-slider"></span>
                        </label>
                        <p class="description">Hide this banner on all standard blog posts.</p>
                    </div>
                    <div class="hbp-field">
                        <label for="hbp_disabled_pages">Disable on Specific Pages</label>
                        <div class="hbp-checkbox-list">
                            <?php
                            $pages = get_pages();
                            foreach ($pages as $page) {
                                echo '<label><input type="checkbox" name="hbp_disabled_pages[]" value="' . esc_attr($page->ID) . '"' . checked(in_array($page->ID, $disabled_pages), true, false) . '> ' . esc_html($page->post_title) . '</label>';
                            }
                            ?>
                        </div>
                        <p class="description">Select pages where this banner should NOT be displayed.</p>
                    </div>
                    <div class="hbp-field">
                        <label for="hbp_disabled_paths">Disable by Path</label>
                        <textarea id="hbp_disabled_paths" name="hbp_disabled_paths" rows="5" style="width:100%;" placeholder="/pricing
/blog/*
/limited-offer"><?php echo esc_textarea($disabled_paths); ?></textarea>
                        <p class="description">Enter one path per line. Use * as a wildcard. Query strings are ignored.</p>
                    </div>
                </div>
            </div>

            <!-- Site-wide Custom Code -->
            <div class="hbp-card">
                <div class="hbp-card-header">Site-wide Custom Code</div>
                <div class="hbp-card-body">
                    <div class="hbp-field">
                        <label>Website Custom CSS</label>
                        <textarea name="hbp_custom_css" rows="6" style="width:100%;" placeholder="/* Example: Make the banner heading uppercase */
.hbp-banner-heading {
  text-transform: uppercase !important;
}"><?php echo esc_textarea($custom_css); ?></textarea>
                    </div>
                    <div class="hbp-field">
                        <label>Website Custom JavaScript</label>
                        <textarea name="hbp_custom_js" rows="6" style="width:100%;" placeholder="// Example: Log a message when the banner is visible
document.addEventListener('DOMContentLoaded', function() {
  if (document.querySelector('.hbp-banner-wrapper')) {
    console.log('Hero banner is active on this page.');
  }
});"><?php echo esc_textarea($custom_js); ?></textarea>
                    </div>
                </div>
            </div>

        </div>

        <?php
    }

    private function get_fontawesome_icons() {
        // Abridged list for demonstration. A full list would be very long.
        // You can generate a full list from Font Awesome's metadata.
        return [
            'fas fa-arrow-right' => 'Arrow Right',
            'fas fa-arrow-left' => 'Arrow Left',
            'fas fa-chevron-right' => 'Chevron Right',
            'fas fa-chevron-left' => 'Chevron Left',
            'fas fa-angle-right' => 'Angle Right',
            'fas fa-angle-left' => 'Angle Left',
            'fas fa-check' => 'Check',
            'fas fa-plus' => 'Plus',
            'fas fa-search' => 'Search',
            'fas fa-user' => 'User',
            'fas fa-star' => 'Star',
            'fas fa-heart' => 'Heart',
            'fas fa-envelope' => 'Envelope',
            'fas fa-cog' => 'Cog',
            'fas fa-download' => 'Download',
            'fas fa-upload' => 'Upload',
            'fas fa-shopping-cart' => 'Shopping Cart',
            'fab fa-wordpress' => 'WordPress',
            'fab fa-facebook' => 'Facebook',
            'fab fa-twitter' => 'Twitter',
            'fab fa-instagram' => 'Instagram',
            'fab fa-youtube' => 'YouTube',
        ];
    }

    public function save($post_id)
    {
        if (
            !isset($_POST['hbp_nonce']) ||
            !wp_verify_nonce($_POST['hbp_nonce'], 'hbp_save_banner')
        ) {
            return;
        }

        $meta_fields = [
            '_hbp_enabled'        => ['type' => 'checkbox', 'key' => 'hbp_enabled'],
            '_hbp_close_enabled'  => ['type' => 'checkbox', 'key' => 'hbp_close_enabled'],
            '_hbp_close_expiration' => ['type' => 'text',   'key' => 'hbp_close_expiration'],
            '_hbp_custom_css'     => ['type' => 'code',     'key' => 'hbp_custom_css'],
            '_hbp_custom_js'      => ['type' => 'code',     'key' => 'hbp_custom_js'],
            '_hbp_bg_image'       => ['type' => 'text',     'key' => 'hbp_bg_image'],
            '_hbp_bg_image_mobile' => ['type' => 'text',    'key' => 'hbp_bg_image_mobile'],
            '_hbp_heading'        => ['type' => 'text',     'key' => 'hbp_heading'],
            '_hbp_description'    => ['type' => 'text',     'key' => 'hbp_description'],
            '_hbp_heading_font_size'   => ['type' => 'text', 'key' => 'hbp_heading_font_size'],
            '_hbp_heading_font_family' => ['type' => 'text', 'key' => 'hbp_heading_font_family'],
            '_hbp_heading_font_style'  => ['type' => 'text', 'key' => 'hbp_heading_font_style'],
            '_hbp_heading_color'       => ['type' => 'text', 'key' => 'hbp_heading_color'],
            '_hbp_desc_font_size'      => ['type' => 'text', 'key' => 'hbp_desc_font_size'],
            '_hbp_desc_font_family'    => ['type' => 'text', 'key' => 'hbp_desc_font_family'],
            '_hbp_desc_font_style'     => ['type' => 'text', 'key' => 'hbp_desc_font_style'],
            '_hbp_desc_color'          => ['type' => 'text', 'key' => 'hbp_desc_color'],
            '_hbp_bg_gradient_start' => ['type' => 'text', 'key' => 'hbp_bg_gradient_start'],
            '_hbp_bg_gradient_end' => ['type' => 'text', 'key' => 'hbp_bg_gradient_end'],
            '_hbp_bg_gradient_direction' => ['type' => 'text', 'key' => 'hbp_bg_gradient_direction'],
            '_hbp_text_color'     => ['type' => 'text',     'key' => 'hbp_text_color'],
            '_hbp_font_size'      => ['type' => 'text',     'key' => 'hbp_font_size'],
            '_hbp_max_width'      => ['type' => 'text',     'key' => 'hbp_max_width'],
            '_hbp_position'       => ['type' => 'text',     'key' => 'hbp_position'],
            '_hbp_z_index'        => ['type' => 'int',      'key' => 'hbp_z_index'],
            '_hbp_logo_max_width' => ['type' => 'text',     'key' => 'hbp_logo_max_width'],
            '_hbp_logo_max_width_mobile' => ['type' => 'text', 'key' => 'hbp_logo_max_width_mobile'],
            '_hbp_logo_gap'       => ['type' => 'text',     'key' => 'hbp_logo_gap'],
            '_hbp_logo_gap_mobile' => ['type' => 'text',    'key' => 'hbp_logo_gap_mobile'],
            '_hbp_aspect_ratio'   => ['type' => 'text',     'key' => 'hbp_aspect_ratio'],
            '_hbp_placement'      => ['type' => 'text',     'key' => 'hbp_placement'],
            '_hbp_btn_bg_color'   => ['type' => 'text',     'key' => 'hbp_btn_bg_color'],
            '_hbp_btn_text_color' => ['type' => 'text',     'key' => 'hbp_btn_text_color'],
            '_hbp_link'           => ['type' => 'url',      'key' => 'hbp_link'],
            '_hbp_btn_border_radius' => ['type' => 'text',  'key' => 'hbp_btn_border_radius'],
            '_hbp_button_text'    => ['type' => 'text',     'key' => 'hbp_button_text'],
            '_hbp_button_url'     => ['type' => 'url',      'key' => 'hbp_button_url'],
            '_hbp_new_tab'        => ['type' => 'checkbox', 'key' => 'hbp_new_tab'],
            '_hbp_priority'       => ['type' => 'int',      'key' => 'hbp_priority'],
            '_hbp_start'          => ['type' => 'text',     'key' => 'hbp_start'],
            '_hbp_end'            => ['type' => 'text',     'key' => 'hbp_end'],
            '_hbp_disable_all_posts' => ['type' => 'checkbox', 'key' => 'hbp_disable_all_posts'],
            '_hbp_disabled_paths' => ['type' => 'textarea', 'key' => 'hbp_disabled_paths'],
        ];

        // Handle Logos Array
        if (isset($_POST['hbp_logos'])) {
            $logos = array_filter(array_map('esc_url_raw', $_POST['hbp_logos']));
            update_post_meta($post_id, '_hbp_logos', $logos);
        } else {
            update_post_meta($post_id, '_hbp_logos', []);
        }

        // Handle Buttons Array
        if (isset($_POST['hbp_btn_text'])) {
            $btns = [];
            foreach ($_POST['hbp_btn_text'] as $index => $text) {
                if (!empty($text)) {
                    $btns[] = [
                        'text' => sanitize_text_field($text),
                        'url'  => esc_url_raw($_POST['hbp_btn_url'][$index]),
                        'icon' => sanitize_text_field($_POST['hbp_btn_icon'][$index] ?? ''),
                        'bg'   => sanitize_text_field($_POST['hbp_btn_bg'][$index]),
                        'clr'  => sanitize_text_field($_POST['hbp_btn_clr'][$index]),
                        'hover_bg'    => sanitize_text_field($_POST['hbp_btn_hover_bg'][$index] ?? ''),
                        'hover_clr'   => sanitize_text_field($_POST['hbp_btn_hover_clr'][$index] ?? ''),
                    ];
                }
            }
            update_post_meta($post_id, '_hbp_buttons', $btns);
        } else {
            update_post_meta($post_id, '_hbp_buttons', []);
        }

        // Handle Schedule Days Array
        if (isset($_POST['hbp_schedule_days'])) {
            $days = array_map('sanitize_key', (array) $_POST['hbp_schedule_days']);
            update_post_meta($post_id, '_hbp_schedule_days', $days);
        } else {
            update_post_meta($post_id, '_hbp_schedule_days', []);
        }

        // Handle Disabled Pages Array
        if (isset($_POST['hbp_disabled_pages'])) {
            $disabled_pages = array_map('intval', (array) $_POST['hbp_disabled_pages']);
            update_post_meta($post_id, '_hbp_disabled_pages', $disabled_pages);
        } else {
            update_post_meta($post_id, '_hbp_disabled_pages', []);
        }

        foreach ($meta_fields as $meta_key => $config) {
            $val = $_POST[$config['key']] ?? '';
            if ($config['type'] === 'checkbox') $val = isset($_POST[$config['key']]) ? 1 : 0;
            if ($config['type'] === 'url') $val = esc_url_raw($val);
            if ($config['type'] === 'int') $val = intval($val);
            if ($meta_key === '_hbp_z_index' && $val === 0 && ($_POST[$config['key']] ?? '') === '') {
                $val = 99999;
            }
            if ($config['type'] === 'code') $val = wp_unslash($val);
            if ($config['type'] === 'textarea') $val = sanitize_textarea_field(wp_unslash($val));
            if ($meta_key === '_hbp_placement' && !in_array($val, ['body_open', 'after_header', 'manual'], true)) {
                $val = 'body_open';
            }
            if ($meta_key === '_hbp_position' && !in_array($val, ['relative', 'static', 'absolute', 'fixed', 'sticky', 'footer_fixed'], true)) {
                $val = 'relative';
            }
            update_post_meta($post_id, $meta_key, $val);
        }
    }
}
