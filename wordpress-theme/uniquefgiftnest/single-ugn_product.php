<?php get_header(); ?>
<main class="site-main ugn-container">
<?php while (have_posts()) : the_post(); $zazzle_url = get_post_meta(get_the_ID(), '_ugn_zazzle_url', true); $button_label = get_post_meta(get_the_ID(), '_ugn_button_label', true) ?: __('View on Zazzle', 'uniquefgiftnest'); ?>
<article <?php post_class('ugn-product-single'); ?>>
    <div class="ugn-product-image"><?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } else { ?><div class="ugn-product-placeholder">✳</div><?php } ?></div>
    <div class="ugn-product-info">
        <p class="ugn-eyebrow"><?php esc_html_e('A thoughtful find', 'uniquefgiftnest'); ?></p>
        <h1><?php the_title(); ?></h1>
        <div class="ugn-description"><?php the_content(); ?></div>
        <?php if ($zazzle_url) : ?><a class="ugn-button" href="<?php echo esc_url($zazzle_url); ?>" target="_blank" rel="nofollow sponsored noopener"><?php echo esc_html($button_label); ?> <span aria-hidden="true">↗</span></a><?php endif; ?>
    </div>
</article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
