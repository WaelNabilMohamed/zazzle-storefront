<?php get_header(); ?>
<main class="site-main">
<?php while (have_posts()) : the_post(); ?>
    <?php if (get_post_meta(get_the_ID(), '_elementor_edit_mode', true)) : ?>
        <?php the_content(); ?>
    <?php else : ?>
        <article <?php post_class('ugn-content'); ?>>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
        </article>
    <?php endif; ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
