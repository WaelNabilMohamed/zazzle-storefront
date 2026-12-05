<?php
if (!defined('ABSPATH')) { exit; }

function uniquegiftnest_setup() {
    load_theme_textdomain('uniquefgiftnest', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 80, 'width' => 260, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    register_nav_menus(array('primary' => __('Primary Menu', 'uniquefgiftnest')));
}
add_action('after_setup_theme', 'uniquegiftnest_setup');

function uniquegiftnest_assets() {
    wp_enqueue_style('uniquefgiftnest-style', get_stylesheet_uri(), array(), '1.1.0');
    wp_enqueue_script('uniquefgiftnest-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), '1.1.0', true);
}
add_action('wp_enqueue_scripts', 'uniquegiftnest_assets');

function uniquegiftnest_register_content() {
    register_post_type('ugn_product', array(
        'labels' => array('name' => __('Gift Products', 'uniquefgiftnest'), 'singular_name' => __('Gift Product', 'uniquefgiftnest')),
        'public' => true, 'has_archive' => true, 'show_in_rest' => true,
        'menu_icon' => 'dashicons-gifts', 'rewrite' => array('slug' => 'products'),
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
    ));
    register_taxonomy('ugn_gift_category', 'ugn_product', array(
        'labels' => array('name' => __('Gift Categories', 'uniquefgiftnest'), 'singular_name' => __('Gift Category', 'uniquefgiftnest')),
        'public' => true, 'hierarchical' => true, 'show_in_rest' => true,
        'rewrite' => array('slug' => 'gift-category'),
    ));
}
add_action('init', 'uniquegiftnest_register_content');

function uniquegiftnest_register_product_meta() {
    $fields = array(
        '_ugn_zazzle_url' => 'string',
        '_ugn_image_url' => 'string',
        '_ugn_price' => 'string',
        '_ugn_button_label' => 'string',
    );
    foreach ($fields as $key => $type) {
        register_post_meta('ugn_product', $key, array(
            'type' => $type, 'single' => true, 'show_in_rest' => true,
            'sanitize_callback' => $key === '_ugn_zazzle_url' || $key === '_ugn_image_url' ? 'esc_url_raw' : 'sanitize_text_field',
            'auth_callback' => function() { return current_user_can('edit_posts'); },
        ));
    }
}
add_action('init', 'uniquegiftnest_register_product_meta', 20);

function uniquegiftnest_product_image_url($post_id, $size = 'large') {
    $external = get_post_meta($post_id, '_ugn_image_url', true);
    if ($external) { return esc_url($external); }
    if (has_post_thumbnail($post_id)) { return get_the_post_thumbnail_url($post_id, $size); }
    return '';
}

function uniquegiftnest_product_image($post_id, $size = 'large') {
    $url = uniquegiftnest_product_image_url($post_id, $size);
    if ($url) {
        echo '<img src="' . esc_url($url) . '" alt="' . esc_attr(get_the_title($post_id)) . '" loading="lazy">';
    } else {
        echo '<div class="ugn-product-placeholder" aria-hidden="true">🎁</div>';
    }
}

function uniquegiftnest_flush_rewrites() {
    uniquegiftnest_register_content();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'uniquegiftnest_flush_rewrites');

function uniquefgiftnest_menu_fallback() {
    echo '<ul>';
    echo '<li><a href="' . esc_url(home_url('/#collections')) . '">' . esc_html__('Occasions', 'uniquefgiftnest') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('ugn_product')) . '">' . esc_html__('Shop', 'uniquefgiftnest') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/about/')) . '">' . esc_html__('About', 'uniquefgiftnest') . '</a></li>';
    echo '</ul>';
}
