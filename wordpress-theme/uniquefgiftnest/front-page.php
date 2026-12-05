<?php get_header(); ?>
<main class="site-main">
<?php
$front_id = get_queried_object_id();
$elementor_edit = $front_id && get_post_meta($front_id, '_elementor_edit_mode', true);
if ($elementor_edit || ($front_id && trim((string) get_post_field('post_content', $front_id)) !== '')) :
?>
    <div class="ugn-elementor-content"><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></div>
<?php else : ?>
    <section class="ugn-hero">
        <div class="ugn-hero-copy">
            <p class="ugn-eyebrow"><?php esc_html_e('Gifts made more personal', 'uniquefgiftnest'); ?></p>
            <h1><?php echo wp_kses_post(__('Make every moment<br><em>feel like yours.</em>', 'uniquefgiftnest')); ?></h1>
            <p class="ugn-intro"><?php esc_html_e('Discover personalized gifts and distinctive designs for the people and moments that matter most.', 'uniquefgiftnest'); ?></p>
            <a class="ugn-button" href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>"><?php esc_html_e('Explore products', 'uniquefgiftnest'); ?> <span aria-hidden="true">→</span></a>
        </div>
        <div class="ugn-hero-art" role="img" aria-label="<?php esc_attr_e('Decorative gift-inspired artwork', 'uniquefgiftnest'); ?>">
            <div class="ugn-sun"></div><div class="ugn-arch"></div><div class="ugn-gift"></div><span class="ugn-art-note"><?php esc_html_e('A little more personal', 'uniquefgiftnest'); ?></span>
        </div>
    </section>
    <section class="ugn-section" id="collections">
        <div class="ugn-section-heading"><p class="ugn-eyebrow"><?php esc_html_e('Find something meaningful', 'uniquefgiftnest'); ?></p><h2><?php esc_html_e('Shop by occasion', 'uniquefgiftnest'); ?></h2></div>
        <div class="ugn-collection-grid">
            <a class="ugn-collection ugn-wedding" href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>"><span>01 / CELEBRATE LOVE</span><strong>Wedding</strong><small>Personal details for the big day</small></a>
            <a class="ugn-collection ugn-birthday" href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>"><span>02 / MAKE A WISH</span><strong>Birthday</strong><small>Gifts as one-of-a-kind as they are</small></a>
            <a class="ugn-collection ugn-baby" href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>"><span>03 / WELCOME LITTLE ONE</span><strong>New Baby</strong><small>Sweet keepsakes for new beginnings</small></a>
        </div>
    </section>
    <?php
    $featured = new WP_Query(array('post_type' => 'ugn_product', 'posts_per_page' => 3, 'post_status' => 'publish'));
    if ($featured->have_posts()) : ?>
    <section class="ugn-products ugn-container">
        <div class="ugn-section-heading"><p class="ugn-eyebrow"><?php esc_html_e('Thoughtful finds', 'uniquefgiftnest'); ?></p><h2><?php esc_html_e('Featured gifts', 'uniquefgiftnest'); ?></h2></div>
        <div class="ugn-product-grid">
        <?php while ($featured->have_posts()) : $featured->the_post(); get_template_part('template-parts/product-card'); endwhile; ?>
        </div>
    </section>
    <?php endif; wp_reset_postdata(); ?>
    <section class="ugn-cta"><p class="ugn-eyebrow"><?php esc_html_e('A thoughtful gift starts here', 'uniquefgiftnest'); ?></p><h2><?php esc_html_e('Find a design worth remembering.', 'uniquefgiftnest'); ?></h2><a href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>" class="ugn-text-link"><?php esc_html_e('Browse all products', 'uniquefgiftnest'); ?> →</a></section>
<?php endif; ?>
</main>
<?php get_footer(); ?>
