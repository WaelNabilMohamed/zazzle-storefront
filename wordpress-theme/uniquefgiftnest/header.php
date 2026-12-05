<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="ugn-topbar">
  <div class="ugn-topbar-promises"><span>🚚 <b>Free Shipping on Orders Over $50</b></span><i></i><span>♥ <b>Perfect Gifts for Every Occasion</b></span></div>
  <div class="ugn-socials" aria-label="Social media"><a href="#" aria-label="Facebook">f</a><a href="#" aria-label="Instagram">◎</a><a href="#" aria-label="Pinterest">p</a><a href="#" aria-label="YouTube">▶</a></div>
</div>
<header class="ugn-header">
  <a class="ugn-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="UniqueGiftNest home">
    <span class="ugn-brand-mark">🎁</span><span class="ugn-brand-word">UniqueGift<span>Nest</span><small>Personalized Gifts, Lasting Memories</small></span>
  </a>
  <button class="ugn-menu-toggle" aria-expanded="false" aria-controls="ugn-primary-menu" aria-label="<?php esc_attr_e('Toggle menu', 'uniquefgiftnest'); ?>">☰</button>
  <nav id="ugn-primary-menu" class="ugn-nav" aria-label="<?php esc_attr_e('Main navigation', 'uniquefgiftnest'); ?>">
    <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>'uniquefgiftnest_menu_fallback')); ?>
  </nav>
  <div class="ugn-header-actions">
    <form class="ugn-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"><input type="search" name="s" placeholder="Search for gifts..." value="<?php echo get_search_query(); ?>"><button aria-label="Search">⌕</button></form>
    <a class="ugn-cart" href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>" aria-label="Shop gifts">🛒<b>0</b></a>
  </div>
</header>
