<?php get_header(); ?>
<main class="site-main ugn-container">
<?php while (have_posts()) : the_post(); $zazzle_url = get_post_meta(get_the_ID(), '_ugn_zazzle_url', true); ?>
<article <?php post_class('ugn-product-single'); ?>>
    <div class="ugn-product-image"><?php uniquegiftnest_product_image(get_the_ID(), 'large'); ?></div>
    <div class="ugn-product-info">
        <p class="ugn-eyebrow"><?php esc_html_e('A gift picked for you', 'uniquefgiftnest'); ?></p>
        <h1><?php the_title(); ?></h1>
        <?php $price = get_post_meta(get_the_ID(), '_ugn_price', true); if ($price !== '') : ?><div class="ugn-product-price"><?php echo esc_html($price); ?></div><?php endif; ?>
        <div class="ugn-description"><?php the_content(); ?></div>
        <?php if ($zazzle_url) : ?><a class="ugn-button" href="<?php echo esc_url($zazzle_url); ?>" target="_blank" rel="nofollow sponsored noopener"><?php esc_html_e('Personalize & shop on Zazzle', 'uniquefgiftnest'); ?> ↗</a><?php endif; ?>
    </div>
</article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
