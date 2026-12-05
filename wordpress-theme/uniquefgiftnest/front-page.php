<?php get_header(); ?>
<main class="site-main">
  <section class="ugn-hero">
    <div class="ugn-hero-copy">
      <span class="ugn-hero-label">MAKE IT PERSONAL</span>
      <h1>Unique Gifts for<br>Life’s Special <em>Moments</em></h1>
      <p class="ugn-intro">Personalized T-shirts, mugs, keepsakes and gifts for birthdays, weddings and new babies.</p>
      <a class="ugn-button" href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>">Shop personalized gifts <span>→</span></a>
      <div class="ugn-trust-row"><span><b>◆</b><strong>Secure Shopping<small>Your data is safe</small></strong></span><span><b>🚚</b><strong>Free Shipping<small>On orders over $50</small></strong></span><span><b>♥</b><strong>Thousands of Happy<small>Customers</small></strong></span></div>
    </div>
    <div class="ugn-hero-art" role="img" aria-label="A beautifully wrapped purple and pink personalized gift box">
      <span class="ugn-heart heart-one">♡</span><span class="ugn-heart heart-two">♥</span><span class="ugn-heart heart-three">♡</span>
      <div class="ugn-gift-box"><div class="ugn-gift-lid"></div><div class="ugn-gift-ribbon"></div><div class="ugn-gift-bow"></div><div class="ugn-gift-tag">Perfect<br>Gift ♡</div></div>
    </div>
  </section>

  <section class="ugn-section ugn-container ugn-occasions" id="collections">
    <div class="ugn-section-heading"><h2><span></span>Shop by Occasion<span></span></h2></div>
    <div class="ugn-category-grid">
      <a class="ugn-category wedding" href="<?php echo esc_url(home_url('/gift-category/wedding/')); ?>"><span class="ugn-category-icon">💍</span><strong>Wedding</strong><small>Find the perfect gift →</small></a>
      <a class="ugn-category birthday" href="<?php echo esc_url(home_url('/gift-category/birthday/')); ?>"><span class="ugn-category-icon">🎂</span><strong>Birthday</strong><small>Celebrate in style →</small></a>
      <a class="ugn-category baby" href="<?php echo esc_url(home_url('/gift-category/new-baby/')); ?>"><span class="ugn-category-icon">🧸</span><strong>New Baby</strong><small>Welcome with love →</small></a>
      <a class="ugn-category more" href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>"><span class="ugn-category-icon">🎁</span><strong>More Gifts</strong><small>Explore more →</small></a>
    </div>
  </section>

  <section class="ugn-section ugn-featured">
    <div class="ugn-container">
      <div class="ugn-section-heading"><h2><span></span>Featured Gifts<span></span></h2></div>
      <?php $featured = new WP_Query(array('post_type'=>'ugn_product','posts_per_page'=>4,'post_status'=>'publish')); ?>
      <?php if ($featured->have_posts()) : ?>
        <div class="ugn-product-grid"><?php while ($featured->have_posts()) : $featured->the_post(); get_template_part('template-parts/product-card'); endwhile; ?></div>
      <?php else : ?>
        <div class="ugn-empty-products"><span>🎁</span><strong>Beautiful gifts are on their way!</strong><p>Our publishing workflow will add the latest personalized finds here automatically.</p></div>
      <?php endif; wp_reset_postdata(); ?>
    </div>
  </section>

  <section class="ugn-cta">
    <div class="ugn-cta-gifts">🎁 🎀 🎁</div>
    <div><h2>Turn Your Ideas into Unforgettable Gifts</h2><p>Personalized with love. Perfect for any occasion.</p></div>
    <a href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>" class="ugn-button">Shop Now <span>→</span></a>
  </section>
</main>
<?php get_footer(); ?>
