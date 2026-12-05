<?php
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main class="site-main ugn-content">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<article <?php post_class(); ?>>
<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
<?php the_excerpt(); ?>
</article>
<?php endwhile; the_posts_pagination(); else : ?>
<h1><?php esc_html_e('Nothing found', 'uniquefgiftnest'); ?></h1>
<?php endif; ?>
</main>
<?php get_footer(); ?>
