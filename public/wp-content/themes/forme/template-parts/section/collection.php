<section>
    <h2>
        Коллекция / shop
    </h2>
    <div>
        <?php $collection = new WP_Query([
                'post_type' => 'collection',
                'posts_per_page' => 2,
        ]) ?>

        <?php while ($collection->have_posts()) : $collection->the_post(); ?>
            <?php get_template_part('template-parts/components/collection-card', get_post_type()); ?>
        <?php endwhile; ?>

        <?php wp_reset_postdata(); ?>
    </div>
</section>