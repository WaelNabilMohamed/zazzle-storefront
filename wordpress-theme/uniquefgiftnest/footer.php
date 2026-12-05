<footer class="ugn-footer">
    <div class="ugn-footer-inner">
        <div><a class="ugn-brand" href="<?php echo esc_url(home_url('/')); ?>"><span class="ugn-brand-mark">🎁</span><span>UniqueGiftNest</span></a><p><?php esc_html_e('Personalized gifts for life’s special moments.', 'uniquefgiftnest'); ?></p></div>
        <div><h3><?php esc_html_e('Explore', 'uniquefgiftnest'); ?></h3><div class="ugn-footer-links"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><a href="<?php echo esc_url(get_post_type_archive_link('ugn_product')); ?>">Shop all gifts</a><a href="<?php echo esc_url(home_url('/about/')); ?>">About us</a></div></div>
        <div><h3><?php esc_html_e('A note about our products', 'uniquefgiftnest'); ?></h3><p><?php esc_html_e('Product details, availability, pricing, and personalization are provided by Zazzle. Select a gift to view it on Zazzle.', 'uniquefgiftnest'); ?></p></div>
    </div>
    <div class="ugn-footer-bottom"><span>© <?php echo esc_html(wp_date('Y')); ?> UniqueGiftNest</span><span><?php esc_html_e('Made for meaningful moments.', 'uniquefgiftnest'); ?></span></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
