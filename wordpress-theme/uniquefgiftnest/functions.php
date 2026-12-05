<?php
if (!defined('ABSPATH')) { exit; }

function uniquegiftnest_setup() {
    load_theme_textdomain('uniquefgiftnest', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 80, 'width' => 260, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_theme_support('align-wide');
    register_nav_menus(array('primary' => __('Primary Menu', 'uniquefgiftnest')));
}
add_action('after_setup_theme', 'uniquefgiftnest_setup');

function uniquegiftnest_assets() {
    wp_enqueue_style('uniquefgiftnest-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script('uniquefgiftnest-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'uniquefgiftnest_assets');

function uniquegiftnest_register_content() {
    register_post_type('ugn_product', array(
        'labels' => array('name' => __('Gift Products', 'uniquefgiftnest'), 'singular_name' => __('Gift Product', 'uniquefgiftnest'), 'add_new_item' => __('Add Gift Product', 'uniquefgiftnest'), 'edit_item' => __('Edit Gift Product', 'uniquefgiftnest')),
        'public' => true, 'has_archive' => true, 'show_in_rest' => true,
        'menu_icon' => 'dashicons-gifts',
        'rewrite' => array('slug' => 'products'),
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail'),
    ));
    register_taxonomy('ugn_gift_category', 'ugn_product', array(
        'labels' => array('name' => __('Gift Categories', 'uniquefgiftnest'), 'singular_name' => __('Gift Category', 'uniquefgiftnest')),
        'public' => true, 'hierarchical' => true, 'show_in_rest' => true,
        'rewrite' => array('slug' => 'gift-category'),
    ));
}
add_action('init', 'uniquefgiftnest_register_content');

function uniquegiftnest_product_meta_box() {
    add_meta_box('ugn-product-details', __('Zazzle Product Details', 'uniquefgiftnest'), 'uniquefgiftnest_product_meta_box_html', 'ugn_product', 'normal', 'high');
}
add_action('add_meta_boxes', 'uniquefgiftnest_product_meta_box');

function uniquegiftnest_product_meta_box_html($post) {
    wp_nonce_field('ugn_save_product_details', 'ugn_product_nonce');
    $url = get_post_meta($post->ID, '_ugn_zazzle_url', true);
    $label = get_post_meta($post->ID, '_ugn_button_label', true);
    ?>
    <p><label for="ugn_zazzle_url"><strong><?php esc_html_e('Zazzle product / self-promotion URL', 'uniquefgiftnest'); ?></strong></label></p>
    <input type="url" id="ugn_zazzle_url" name="ugn_zazzle_url" value="<?php echo esc_attr($url); ?>" class="widefat" placeholder="https://www.zazzle.com/..." />
    <p><label for="ugn_button_label"><strong><?php esc_html_e('Button label', 'uniquefgiftnest'); ?></strong></label></p>
    <input type="text" id="ugn_button_label" name="ugn_button_label" value="<?php echo esc_attr($label ?: 'View on Zazzle'); ?>" class="regular-text" />
    <?php
}

function uniquegiftnest_save_product_details($post_id) {
    if (!isset($_POST['ugn_product_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ugn_product_nonce'])), 'ugn_save_product_details')) { return; }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
    if (!current_user_can('edit_post', $post_id)) { return; }
    if (isset($_POST['ugn_zazzle_url'])) { update_post_meta($post_id, '_ugn_zazzle_url', esc_url_raw(wp_unslash($_POST['ugn_zazzle_url']))); }
    if (isset($_POST['ugn_button_label'])) { update_post_meta($post_id, '_ugn_button_label', sanitize_text_field(wp_unslash($_POST['ugn_button_label']))); }
}
add_action('save_post_ugn_product', 'uniquefgiftnest_save_product_details');

function uniquegiftnest_flush_rewrites() {
    uniquegiftnest_register_content();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'uniquefgiftnest_flush_rewrites');

function uniquefgiftnest_menu_fallback() {
    echo '<ul>';
    echo '<li><a href="' . esc_url(home_url('/#collections')) . '">' . esc_html__('Collections', 'uniquefgiftnest') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('ugn_product')) . '">' . esc_html__('Products', 'uniquefgiftnest') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/about/')) . '">' . esc_html__('About', 'uniquefgiftnest') . '</a></li>';
    echo '</ul>';
}
