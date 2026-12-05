<?php get_header(); ?>
<main class="site-main">
    <section class="ugn-hero">
        <div class="ugn-hero-copy">
            <p class="ugn-eyebrow"><?php esc_html_e('Make it personal ♡', 'uniquefgiftnest'); ?></p>
            <h1><?php echo wp_kses_post(__('Unique Gifts<br><em>for Life’s Special Moments</em>', 'uniquefgiftnest')); ?></h1>
            <p class="ugn-intro"><?php esc_html_e('Personalized T-shirts, mugs, keepsakes and more — thoughtful finds for birthdays, weddings, new babies and every reason to celebrate.', 'uniquefgiftnest'); ?></p>
            <a class="ugn-button" href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>"><?php esc_html_e('Shop personalized gifts', 'uniquefgiftnest'); ?> <span aria-hidden="true">→</span></a>
            <div class="ugn-hero-points"><span><?php esc_html_e('Unique designs', 'uniquefgiftnest'); ?></span><span><?php esc_html_e('Made personal', 'uniquefgiftnest'); ?></span><span><?php esc_html_e('Shop on Zazzle', 'uniquefgiftnest'); ?></span></div>
        </div>
        <div class="ugn-hero-visual" role="img" aria-label="<?php esc_attr_e('A colorful personalized gift box illustration', 'uniquefgiftnest'); ?>">
            <span class="ugn-floating-tag one">A gift with love ♡</span><div class="ugn-hero-gift"><span>Made for you</span></div><span class="ugn-floating-tag two">Little details. Big smiles.</span>
        </div>
    </section>

    <section class="ugn-section ugn-container" id="collections">
        <div class="ugn-section-heading"><p class="ugn-eyebrow"><?php esc_html_e('Find the right little something', 'uniquefgiftnest'); ?></p><h2><?php esc_html_e('Shop by Occasion', 'uniquefgiftnest'); ?></h2></div>
        <div class="ugn-category-grid">
            <a class="ugn-category" href="<?php echo esc_url(home_url('/gift-category/wedding/')); ?>"><span class="ugn-category-icon">💍</span><strong>Wedding</strong><small>Celebrate together</small></a>
            <a class="ugn-category" href="<?php echo esc_url(home_url('/gift-category/birthday/')); ?>"><span class="ugn-category-icon">🎂</span><strong>Birthday</strong><small>Make a wish</small></a>
            <a class="ugn-category" href="<?php echo esc_url(home_url('/gift-category/new-baby/')); ?>"><span class="ugn-category-icon">🧸</span><strong>New Baby</strong><small>Welcome little one</small></a>
            <a class="ugn-category" href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>"><span class="ugn-category-icon">🎁</span><strong>More Gifts</strong><small>Find your favorite</small></a>
        </div>
    </section>

    <?php
    $featured = new WP_Query(array('post_type' => 'ugn_product', 'posts_per_page' => 4, 'post_status' => 'publish'));
    if ($featured->have_posts()) : ?>
    <section class="ugn-section ugn-featured">
        <div class="ugn-container">
            <div class="ugn-section-heading"><p class="ugn-eyebrow"><?php esc_html_e('Picked for meaningful moments', 'uniquefgiftnest'); ?></p><h2><?php esc_html_e('Featured Gifts', 'uniquefgiftnest'); ?></h2></div>
            <div class="ugn-product-grid"><?php while ($featured->have_posts()) : $featured->the_post(); get_template_part('template-parts/product-card'); endwhile; ?></div>
        </div>
    </section>
    <?php endif; wp_reset_postdata(); ?>

    <section class="ugn-cta"><p class="ugn-eyebrow"><?php esc_html_e('A little something they’ll remember', 'uniquefgiftnest'); ?></p><h2><?php esc_html_e('Make their next moment unforgettable.', 'uniquefgiftnest'); ?></h2><a href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>" class="ugn-button"><?php esc_html_e('Explore all gifts', 'uniquefgiftnest'); ?> →</a></section>
</main>
<?php get_footer(); ?>
