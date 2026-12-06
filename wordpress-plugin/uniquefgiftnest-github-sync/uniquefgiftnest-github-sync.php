<?php
/**
 * Plugin Name: UniqueGiftNest GitHub Sync
 * Description: Versioned WordPress content snapshots to a private GitHub repository.
 * Version: 0.1.0
 * Author: UniqueGiftNest
 * Requires at least: 6.0
 */

if (!defined('ABSPATH')) { exit; }

final class UGN_GitHub_Sync {
    const OPTION = 'ugn_github_sync_settings';
    const EVENT = 'ugn_github_sync_event';
    const VERSION = '0.1.0';

    public static function boot() {
        add_action('admin_menu', array(__CLASS__, 'admin_menu'));
        add_action('admin_init', array(__CLASS__, 'register_settings'));
        add_action('admin_post_ugn_github_sync_now', array(__CLASS__, 'handle_manual_sync'));
        add_action(self::EVENT, array(__CLASS__, 'run_sync'));
        add_action('save_post', array(__CLASS__, 'queue_sync'), 30, 3);
        add_action('deleted_post', array(__CLASS__, 'queue_sync_after_delete'), 30, 1);
        add_action('created_term', array(__CLASS__, 'queue_sync_after_term'), 30, 3);
        add_action('edited_term', array(__CLASS__, 'queue_sync_after_term'), 30, 3);
        add_action('delete_term', array(__CLASS__, 'queue_sync_after_term'), 30, 3);
        add_action('wp_update_nav_menu', array(__CLASS__, 'queue_sync'));
        add_action('customize_save_after', array(__CLASS__, 'queue_sync'));
        add_action('switch_theme', array(__CLASS__, 'queue_sync'));
    }

    public static function activate() {
        if (!wp_next_scheduled(self::EVENT)) {
            wp_schedule_single_event(time() + 90, self::EVENT);
        }
    }

    public static function deactivate() {
        $timestamp = wp_next_scheduled(self::EVENT);
        if ($timestamp) { wp_unschedule_event($timestamp, self::EVENT); }
    }

    public static function admin_menu() {
        add_management_page(
            'UniqueGiftNest GitHub Sync',
            'GitHub Sync',
            'manage_options',
            'ugn-github-sync',
            array(__CLASS__, 'render_page')
        );
    }

    public static function register_settings() {
        register_setting('ugn_github_sync_group', self::OPTION, array(
            'type' => 'array',
            'sanitize_callback' => array(__CLASS__, 'sanitize_settings'),
            'default' => array()
        ));
    }

    public static function sanitize_settings($input) {
        $old = self::settings();
        $token = isset($input['token']) ? trim((string) $input['token']) : '';
        return array(
            'owner' => sanitize_text_field($input['owner'] ?? ''),
            'repo' => sanitize_text_field($input['repo'] ?? ''),
            'branch' => sanitize_text_field($input['branch'] ?? 'feature/wordpress-github-sync'),
            'path' => sanitize_text_field($input['path'] ?? 'wordpress-backup/snapshots/latest.json'),
            'token' => $token !== '' ? $token : ($old['token'] ?? ''),
            'enabled' => !empty($input['enabled']) ? 1 : 0,
        );
    }

    private static function settings() {
        $value = get_option(self::OPTION, array());
        return is_array($value) ? $value : array();
    }

    public static function render_page() {
        if (!current_user_can('manage_options')) { return; }
        $s = self::settings();
        $status = get_transient('ugn_github_sync_last_status');
        ?>
        <div class="wrap">
            <h1>UniqueGiftNest GitHub Sync</h1>
            <p>Creates a versioned JSON snapshot of WordPress content and selected site settings in your GitHub repository. It never publishes or deploys the website.</p>
            <?php if (is_array($status)) : ?>
                <div class="notice <?php echo !empty($status['ok']) ? 'notice-success' : 'notice-error'; ?> is-dismissible">
                    <p><?php echo esc_html($status['message']); ?></p>
                </div>
            <?php endif; ?>
            <form method="post" action="options.php">
                <?php settings_fields('ugn_github_sync_group'); ?>
                <table class="form-table" role="presentation">
                    <tr><th scope="row">Enable automatic sync</th><td><label><input type="checkbox" name="<?php echo esc_attr(self::OPTION); ?>[enabled]" value="1" <?php checked(!empty($s['enabled'])); ?>> Queue a snapshot after content and menu changes</label></td></tr>
                    <tr><th scope="row">GitHub owner</th><td><input class="regular-text" name="<?php echo esc_attr(self::OPTION); ?>[owner]" value="<?php echo esc_attr($s['owner'] ?? ''); ?>" placeholder="WaelNabilMohamed" required></td></tr>
                    <tr><th scope="row">Repository</th><td><input class="regular-text" name="<?php echo esc_attr(self::OPTION); ?>[repo]" value="<?php echo esc_attr($s['repo'] ?? ''); ?>" placeholder="zazzle-storefront" required></td></tr>
                    <tr><th scope="row">Branch</th><td><input class="regular-text" name="<?php echo esc_attr(self::OPTION); ?>[branch]" value="<?php echo esc_attr($s['branch'] ?? 'feature/wordpress-github-sync'); ?>" required></td></tr>
                    <tr><th scope="row">Snapshot path</th><td><input class="regular-text" name="<?php echo esc_attr(self::OPTION); ?>[path]" value="<?php echo esc_attr($s['path'] ?? 'wordpress-backup/snapshots/latest.json'); ?>" required></td></tr>
                    <tr><th scope="row">GitHub token</th><td><input class="regular-text" type="password" autocomplete="new-password" name="<?php echo esc_attr(self::OPTION); ?>[token]" value="" placeholder="<?php echo !empty($s['token']) ? 'Saved — leave blank to keep current token' : 'Fine-grained token'; ?>"><p class="description">Required permissions: Contents read/write for this repository only. The token is stored in WordPress settings and is never included in snapshots.</p></td></tr>
                </table>
                <?php submit_button('Save Settings'); ?>
            </form>
            <hr>
            <h2>Manual backup</h2>
            <p>Push a fresh snapshot now. This is a content/settings snapshot; media file bytes and full restore tooling are not included in this first version.</p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('ugn_github_sync_now'); ?>
                <input type="hidden" name="action" value="ugn_github_sync_now">
                <?php submit_button('Backup Now', 'primary'); ?>
            </form>
            <p><strong>Safety:</strong> no WordPress content is deleted by this plugin. GitHub backup runs only against the configured branch and file path.</p>
        </div>
        <?php
    }

    public static function handle_manual_sync() {
        if (!current_user_can('manage_options')) { wp_die('Unauthorized'); }
        check_admin_referer('ugn_github_sync_now');
        $result = self::push_snapshot();
        set_transient('ugn_github_sync_last_status', $result, 5 * MINUTE_IN_SECONDS);
        wp_safe_redirect(admin_url('tools.php?page=ugn-github-sync'));
        exit;
    }

    public static function queue_sync($post_id = 0, $post = null, $update = null) {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
        if (wp_is_post_revision($post_id)) { return; }
        if (!empty(self::settings()['enabled'])) {
            if (!wp_next_scheduled(self::EVENT)) {
                wp_schedule_single_event(time() + 120, self::EVENT);
            }
        }
    }

    public static function queue_sync_after_delete($post_id) {
        self::queue_sync($post_id);
    }

    public static function queue_sync_after_term($term_id, $tt_id = 0, $taxonomy = '') {
        self::queue_sync();
    }

    public static function run_sync() {
        $s = self::settings();
        if (empty($s['enabled'])) { return; }
        $result = self::push_snapshot();
        set_transient('ugn_github_sync_last_status', $result, DAY_IN_SECONDS);
    }

    private static function github_request($method, $url, $body = null) {
        $s = self::settings();
        $args = array(
            'method' => $method,
            'timeout' => 30,
            'headers' => array(
                'Authorization' => 'Bearer ' . ($s['token'] ?? ''),
                'Accept' => 'application/vnd.github+json',
                'X-GitHub-Api-Version' => '2022-11-28',
                'User-Agent' => 'UniqueGiftNest-WordPress-Sync'
            )
        );
        if ($body !== null) {
            $args['headers']['Content-Type'] = 'application/json';
            $args['body'] = wp_json_encode($body);
        }
        return wp_remote_request($url, $args);
    }

    private static function safe_post_meta($post_id) {
        $all = get_post_meta($post_id);
        $allowed = array('_elementor_data', '_elementor_page_settings', '_elementor_edit_mode', '_wp_page_template', '_thumbnail_id');
        $out = array();
        foreach ($all as $key => $values) {
            if (in_array($key, $allowed, true) || strpos($key, '_ugn_') === 0) {
                $out[$key] = array_map('maybe_unserialize', $values);
            }
        }
        return $out;
    }

    private static function export_posts() {
        $types = get_post_types(array('show_ui' => true), 'names');
        unset($types['attachment']);
        $types = array_values($types);
        $posts = get_posts(array(
            'post_type' => $types,
            'post_status' => array('publish', 'draft', 'pending', 'private', 'future'),
            'numberposts' => -1,
            'orderby' => 'ID',
            'order' => 'ASC',
            'suppress_filters' => true
        ));
        $out = array();
        foreach ($posts as $p) {
            $out[] = array(
                'ID' => (int) $p->ID,
                'post_type' => $p->post_type,
                'post_status' => $p->post_status,
                'post_title' => $p->post_title,
                'post_name' => $p->post_name,
                'post_content' => $p->post_content,
                'post_excerpt' => $p->post_excerpt,
                'post_date' => $p->post_date,
                'post_date_gmt' => $p->post_date_gmt,
                'menu_order' => (int) $p->menu_order,
                'post_parent' => (int) $p->post_parent,
                'comment_status' => $p->comment_status,
                'ping_status' => $p->ping_status,
                'meta' => self::safe_post_meta($p->ID),
                'terms' => wp_get_object_terms($p->ID, get_object_taxonomies($p->post_type), array('fields' => 'all')),
            );
        }
        return $out;
    }

    private static function export_attachments() {
        $items = get_posts(array(
            'post_type' => 'attachment',
            'post_status' => 'inherit',
            'numberposts' => -1,
            'orderby' => 'ID',
            'order' => 'ASC'
        ));
        $out = array();
        foreach ($items as $item) {
            $out[] = array(
                'ID' => (int) $item->ID,
                'title' => $item->post_title,
                'mime_type' => $item->post_mime_type,
                'attached_file' => get_post_meta($item->ID, '_wp_attached_file', true),
                'url' => wp_get_attachment_url($item->ID),
                'metadata' => wp_get_attachment_metadata($item->ID)
            );
        }
        return $out;
    }

    private static function export_terms() {
        $out = array();
        foreach (get_taxonomies(array('public' => true), 'names') as $taxonomy) {
            $terms = get_terms(array('taxonomy' => $taxonomy, 'hide_empty' => false));
            if (is_wp_error($terms)) { continue; }
            foreach ($terms as $term) {
                $out[] = array(
                    'taxonomy' => $taxonomy,
                    'term_id' => (int) $term->term_id,
                    'name' => $term->name,
                    'slug' => $term->slug,
                    'description' => $term->description,
                    'parent' => (int) $term->parent
                );
            }
        }
        return $out;
    }

    private static function export_menus() {
        $out = array();
        $menus = wp_get_nav_menus();
        foreach ($menus as $menu) {
            $items = wp_get_nav_menu_items($menu->term_id);
            $rows = array();
            foreach ((array) $items as $item) {
                $rows[] = array(
                    'ID' => (int) $item->ID,
                    'title' => $item->title,
                    'url' => $item->url,
                    'object' => $item->object,
                    'object_id' => (int) $item->object_id,
                    'type' => $item->type,
                    'type_label' => $item->type_label,
                    'menu_item_parent' => (int) $item->menu_item_parent,
                    'menu_order' => (int) $item->menu_order,
                    'classes' => $item->classes,
                    'target' => $item->target,
                    'xfn' => $item->xfn,
                    'description' => $item->description
                );
            }
            $out[] = array('name' => $menu->name, 'slug' => $menu->slug, 'items' => $rows);
        }
        return array('menus' => $out, 'locations' => get_nav_menu_locations());
    }

    private static function build_snapshot() {
        $options = array();
        foreach (array('siteurl','home','blogname','blogdescription','permalink_structure','timezone_string','gmt_offset','date_format','time_format','show_on_front','page_on_front','page_for_posts','default_category') as $key) {
            $options[$key] = get_option($key);
        }
        return array(
            'schema_version' => 1,
            'plugin_version' => self::VERSION,
            'exported_at_utc' => gmdate('c'),
            'site_url' => home_url('/'),
            'wordpress_version' => get_bloginfo('version'),
            'active_theme' => wp_get_theme()->get_stylesheet(),
            'options' => $options,
            'theme_mods' => get_theme_mods(),
            'sidebars_widgets' => get_option('sidebars_widgets', array()),
            'posts' => self::export_posts(),
            'terms' => self::export_terms(),
            'menus' => self::export_menus(),
            'attachments' => self::export_attachments(),
            'notes' => array(
                'This snapshot contains post content, selected Elementor metadata, menu structure, public terms, selected options, theme mods, widget assignments and media metadata/URLs.',
                'Binary media files are not yet copied into this snapshot. A separate media backup to Cloudflare R2 or Git LFS/object storage is required before claiming a complete disaster-recovery backup.',
                'Secrets, user passwords, application passwords, API keys, private messages and customer contact submissions are intentionally excluded.'
            )
        );
    }

    private static function push_snapshot() {
        $s = self::settings();
        foreach (array('owner','repo','branch','path','token') as $key) {
            if (empty($s[$key])) {
                return array('ok' => false, 'message' => 'Missing GitHub setting: ' . $key . '. Configure it under Tools > GitHub Sync.');
            }
        }

        $snapshot = self::build_snapshot();
        $json = wp_json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (!$json) {
            return array('ok' => false, 'message' => 'Could not encode the WordPress snapshot.');
        }

        $api = 'https://api.github.com/repos/' . rawurlencode($s['owner']) . '/' . rawurlencode($s['repo']) . '/contents/' . implode('/', array_map('rawurlencode', explode('/', trim($s['path'], '/'))));
        $existing = self::github_request('GET', $api . '?ref=' . rawurlencode($s['branch']));
        $sha = null;
        if (!is_wp_error($existing) && wp_remote_retrieve_response_code($existing) === 200) {
            $data = json_decode(wp_remote_retrieve_body($existing), true);
            if (is_array($data) && !empty($data['sha'])) { $sha = $data['sha']; }
        } elseif (!is_wp_error($existing) && wp_remote_retrieve_response_code($existing) !== 404) {
            return array('ok' => false, 'message' => 'GitHub read failed: HTTP ' . wp_remote_retrieve_response_code($existing) . ' — ' . wp_strip_all_tags(wp_remote_retrieve_body($existing)));
        }

        $payload = array(
            'message' => 'WordPress backup snapshot ' . gmdate('Y-m-d H:i:s') . ' UTC',
            'content' => base64_encode($json),
            'branch' => $s['branch']
        );
        if ($sha) { $payload['sha'] = $sha; }

        $response = self::github_request('PUT', $api, $payload);
        if (is_wp_error($response)) {
            return array('ok' => false, 'message' => 'GitHub connection error: ' . $response->get_error_message());
        }
        $code = wp_remote_retrieve_response_code($response);
        if ($code < 200 || $code >= 300) {
            return array('ok' => false, 'message' => 'GitHub write failed: HTTP ' . $code . ' — ' . wp_strip_all_tags(wp_remote_retrieve_body($response)));
        }
        $result = json_decode(wp_remote_retrieve_body($response), true);
        $url = $result['content']['html_url'] ?? ('https://github.com/' . $s['owner'] . '/' . $s['repo'] . '/blob/' . $s['branch'] . '/' . $s['path']);
        return array('ok' => true, 'message' => 'Snapshot saved to GitHub. Commit: ' . ($result['commit']['sha'] ?? 'created') . ' | ' . $url);
    }
}

UGN_GitHub_Sync::boot();
register_activation_hook(__FILE__, array('UGN_GitHub_Sync', 'activate'));
register_deactivation_hook(__FILE__, array('UGN_GitHub_Sync', 'deactivate'));
