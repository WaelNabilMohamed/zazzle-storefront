<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="ugn-promo"><?php esc_html_e('Personalized gifts for life’s special moments  ·  Discover something made just for them', 'uniquefgiftnest'); ?></div>
<header class="ugn-header">
    <?php if (has_custom_logo()) : ?><div class="ugn-brand"><?php the_custom_logo(); ?></div><?php else : ?>
        <a class="ugn-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('UniqueGiftNest home', 'uniquefgiftnest'); ?>"><span class="ugn-brand-mark">🎁</span><span>UniqueGiftNest</span></a>
    <?php endif; ?>
    <button class="ugn-menu-toggle" aria-expanded="false" aria-controls="ugn-primary-menu" aria-label="<?php esc_attr_e('Toggle menu', 'uniquefgiftnest'); ?>">☰</button>
    <nav id="ugn-primary-menu" class="ugn-nav" aria-label="<?php esc_attr_e('Main navigation', 'uniquefgiftnest'); ?>">
        <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'uniquefgiftnest_menu_fallback')); ?>
    </nav>
    <div class="ugn-header-actions"><form class="ugn-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"><input type="search" name="s" placeholder="<?php esc_attr_e('Search gifts…', 'uniquefgiftnest'); ?>" value="<?php echo get_search_query(); ?>"></form></div>
</header>
