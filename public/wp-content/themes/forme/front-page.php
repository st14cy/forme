<?php get_header(); ?>
    <main>
        <section class="projects site-container">
            <h1>Мои проекты</h1>
            <?php get_template_part('template-parts/section/hero'); ?>
            <?php get_template_part('template-parts/section/selected'); ?>
            <?php get_template_part('template-parts/section/collection'); ?>
            <?php get_template_part('template-parts/section/slogan'); ?>
        </section>
    </main>
<?php get_footer(); ?>