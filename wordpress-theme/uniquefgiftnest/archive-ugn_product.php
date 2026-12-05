<?php get_header(); ?>
<main class="site-main">
    <section class="ugn-page-intro"><p class="ugn-eyebrow"><?php esc_html_e('The collection', 'uniquefgiftnest'); ?></p><h1><?php post_type_archive_title(); ?></h1><p><?php esc_html_e('Thoughtful designs for celebrations, milestones, and everyday moments.', 'uniquefgiftnest'); ?></p></section>
    <section class="ugn-products ugn-container">
        <?php if (have_posts()) : ?><div class="ugn-product-grid"><?php while (have_posts()) : the_post(); get_template_part('template-parts/product-card'); endwhile; ?></div><div class="ugn-pagination"><?php the_posts_pagination(); ?></div>
        <?php else : ?><div class="ugn-empty"><div class="ugn-product-placeholder">✳</div><h2><?php esc_html_e('Your next favorite find belongs here.', 'uniquefgiftnest'); ?></h2><p><?php esc_html_e('Gift products will appear here when they are added from the WordPress dashboard.', 'uniquefgiftnest'); ?></p></div><?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>
