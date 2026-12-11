<section>
    <div>
        <div class="lg:gap-[220px] lg:flex">
            <h2 class="text-[42px]  mb-6 font-bold uppercase
                       md:col-span-2
                       md:text-[64px]
                       lg:text-[58px]
                       lg:leading-[127px]
                       lg:mb-[60px]">
                Избранные / 2026
            </h2>
            <p class="hidden uppercase font-semibold text-[#7A786F]
                lg:block
                lg:text-[18px]
                lg:leading-5">
                Каждый проект — отдельная история.
            </p>
        </div>

        <p>
            Каждый проект — отдельная история.
        </p>

        <div>
            <?php $selected = new WP_Query([
                    'post_type' => 'selected',
                    'posts_per_page' => 6,
            ]);
            ?>
            <?php while ($selected->have_posts()) : $selected->the_post(); ?>

                <?php get_template_part('template-parts/components/select-card'); ?>

            <?php endwhile; ?>

            <?php wp_reset_postdata(); ?>

        </div>


    </div>

</section>