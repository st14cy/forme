<section>
    <div>
        <div class="mb-[30px] md:mb-[32px] lg:gap-[220px] lg:flex  lg:mb-[48px]">
            <h2 class="text-[42px]  font-bold uppercase
                       md:col-span-2
                       md:text-[64px]
                       lg:text-[58px]
                       lg:leading-[127px]">
                Избранные / 2026
            </h2>
            <p class="hidden uppercase font-semibold text-[#7A786F]
                lg:block
                lg:text-[18px]
                lg:leading-5">
                Каждый проект — отдельная история.
            </p>

            <p class="text-[19px] text-[#7A786F] uppercase lg:hidden">
                ПРОЕКТЫ / 2026
            </p>
        </div>


        <div class="flex flex-col md:flex-row md:justify-between  gap-[44px] mb:gap-[22px] lg:gap-[20px]">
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