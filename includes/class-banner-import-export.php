<?php

class HBP_Banner_Import_Export
{
    public function __construct()
    {
        add_action('admin_menu', [$this, 'add_submenu_page']);
        add_action('admin_init', [$this, 'handle_export']);
        add_action('admin_init', [$this, 'handle_import']);
    }

    /**
     * Add the import/export submenu page.
     */
    public function add_submenu_page()
    {
        add_submenu_page(
            'edit.php?post_type=hero_banner',
            'Import / Export Banners',
            'Import / Export',
            'manage_options',
            'hbp-import-export',
            [$this, 'render_page']
        );
    }

    /**
     * Render the import/export page content.
     */
    public function render_page()
    {
        ?>
        <div class="wrap">
            <h1>Import & Export Hero Banners</h1>

            <?php if (isset($_GET['imported']) && $_GET['imported'] == 'true') : ?>
                <div id="message" class="updated notice is-dismissible">
                    <p>Banners imported successfully.</p>
                </div>
            <?php endif; ?>

            <div class="card" style="max-width: 600px; margin-top: 20px;">
                <h2 style="margin-top: 0;">Export Banners</h2>
                <p>Export all your hero banners to a JSON file. This allows you to back them up or import them into another site.</p>
                <form method="post">
                    <input type="hidden" name="hbp_action" value="export_banners" />
                    <?php wp_nonce_field('hbp_export_nonce', 'hbp_export_nonce_field'); ?>
                    <?php submit_button('Export All Banners'); ?>
                </form>
            </div>

            <hr style="margin: 20px 0;">

            <div class="card" style="max-width: 600px;">
                <h2 style="margin-top: 0;">Import Banners</h2>
                <p>Import banners from a JSON file created by the export tool. This will create new banners and will not overwrite existing ones.</p>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="hbp_action" value="import_banners" />
                    <?php wp_nonce_field('hbp_import_nonce', 'hbp_import_nonce_field'); ?>
                    <p>
                        <label for="hbp_import_file">Select JSON file to import:</label>
                        <input type="file" id="hbp_import_file" name="hbp_import_file" accept=".json" required />
                    </p>
                    <?php submit_button('Import Banners'); ?>
                </form>
            </div>
        </div>
        <?php
    }

    /**
     * Handle the banner export request.
     */
    public function handle_export()
    {
        if (!isset($_POST['hbp_action']) || $_POST['hbp_action'] !== 'export_banners') {
            return;
        }

        if (!isset($_POST['hbp_export_nonce_field']) || !wp_verify_nonce($_POST['hbp_export_nonce_field'], 'hbp_export_nonce')) {
            wp_die('Security check failed.');
        }

        if (!current_user_can('manage_options')) {
            wp_die('You do not have sufficient permissions to export banners.');
        }

        $banners_query = new WP_Query(['post_type' => 'hero_banner', 'posts_per_page' => -1, 'post_status' => 'any']);
        $export_data = [];

        if ($banners_query->have_posts()) {
            foreach ($banners_query->posts as $banner) {
                $meta = get_post_meta($banner->ID);
                $export_data[] = [
                    'post' => (array) $banner,
                    'meta' => $meta,
                ];
            }
        }

        $filename = 'banners-export-' . date('Y-m-d') . '.json';
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename=' . $filename);
        echo wp_json_encode($export_data, JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Handle the banner import request.
     */
    public function handle_import()
    {
        if (!isset($_POST['hbp_action']) || $_POST['hbp_action'] !== 'import_banners') {
            return;
        }

        if (!isset($_POST['hbp_import_nonce_field']) || !wp_verify_nonce($_POST['hbp_import_nonce_field'], 'hbp_import_nonce')) {
            wp_die('Security check failed.');
        }

        if (!current_user_can('manage_options')) {
            wp_die('You do not have sufficient permissions to import banners.');
        }

        if (empty($_FILES['hbp_import_file']['tmp_name'])) {
            wp_die('Please select a file to import.');
        }

        $file_content = file_get_contents($_FILES['hbp_import_file']['tmp_name']);
        $data = json_decode($file_content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            wp_die('Invalid JSON file.');
        }

        foreach ($data as $item) {
            $post_data = $item['post'];
            unset($post_data['ID']); // Let WordPress create a new ID
            $post_data['post_type'] = 'hero_banner';

            $new_post_id = wp_insert_post($post_data, true);

            if (!is_wp_error($new_post_id) && isset($item['meta'])) {
                foreach ($item['meta'] as $meta_key => $meta_value) {
                    // We only need the first value as get_post_meta returns an array for each key.
                    update_post_meta($new_post_id, $meta_key, maybe_unserialize($meta_value[0]));
                }
            }
        }

        wp_redirect(admin_url('edit.php?post_type=hero_banner&page=hbp-import-export&imported=true'));
        exit;
    }
}

?>