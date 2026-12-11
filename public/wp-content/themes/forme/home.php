<?php get_header(); ?>

<main class="blog">
    <h1>Блог</h1>

    <div class="posts-grid">

        <?php while (have_posts()) : the_post(); ?>

            <?php get_template_part('template-parts/components/post-card'); ?>

        <?php endwhile; ?>

    </div>

    <?php the_posts_pagination(); ?>
</main>

<?php get_footer(); ?>