<article>
    <a>
        <div class="favorite-card__image">
            <?php the_post_thumbnail('large'); ?>
        </div>

        <h3 class="text-[18px] mb-[10px] md:mb-[15px] lg:mb-[18px] lg:text-[25px] uppercase font-semibold"><?php the_title(); ?></h3>
        <p class="text-[15px]  text-[#7A786F] mb:text-[14px] lg-[17px]">
            <?php the_excerpt(); ?>
        </p>
    </a>
</article>