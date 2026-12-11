<?php get_header(); ?>

<main>
    <?php while (have_posts()) : the_post(); ?>

        <article>
            <h1><?php the_title(); ?></h1>

            <?php the_post_thumbnail('large'); ?>

            <div class="content">
                <?php the_content(); ?>
            </div>
        </article>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>