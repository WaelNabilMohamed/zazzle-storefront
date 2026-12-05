<?php get_header(); ?>
<main class="site-main">
    <section class="ugn-page-intro"><p class="ugn-eyebrow"><?php esc_html_e('Made personal, picked with care', 'uniquefgiftnest'); ?></p><h1><?php esc_html_e('All Gifts', 'uniquefgiftnest'); ?></h1><p><?php esc_html_e('Discover thoughtful designs for celebrations, milestones, and everyday moments.', 'uniquefgiftnest'); ?></p></section>
    <section class="ugn-products ugn-container">
        <?php if (have_posts()) : ?><div class="ugn-product-grid"><?php while (have_posts()) : the_post(); get_template_part('template-parts/product-card'); endwhile; ?></div><div class="ugn-pagination"><?php the_posts_pagination(); ?></div>
        <?php else : ?><div class="ugn-empty"><div class="ugn-category-icon" style="margin:0 auto 15px">🎁</div><h2><?php esc_html_e('New gifts are on their way.', 'uniquefgiftnest'); ?></h2><p><?php esc_html_e('When a product is approved by the publishing workflow, it will appear here automatically.', 'uniquefgiftnest'); ?></p></div><?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>
