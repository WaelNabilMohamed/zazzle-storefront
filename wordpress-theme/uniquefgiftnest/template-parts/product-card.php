<article <?php post_class('ugn-product-card'); ?>>
    <a class="ugn-product-card-image" href="<?php the_permalink(); ?>"><?php uniquegiftnest_product_image(get_the_ID(), 'medium_large'); ?></a>
    <div class="ugn-product-card-content">
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <?php if (has_excerpt()) : ?><p><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
        <?php $price = get_post_meta(get_the_ID(), '_ugn_price', true); if ($price !== '') : ?><div class="ugn-product-price"><?php echo esc_html($price); ?></div><?php endif; ?>
        <?php $zazzle_url = get_post_meta(get_the_ID(), '_ugn_zazzle_url', true); ?>
        <a class="ugn-button" href="<?php echo esc_url($zazzle_url ?: get_permalink()); ?>" <?php if ($zazzle_url) : ?>target="_blank" rel="nofollow sponsored noopener"<?php endif; ?>><?php esc_html_e('View on Zazzle', 'uniquefgiftnest'); ?> ↗</a>
    </div>
</article>
