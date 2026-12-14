<article>
    <a>

        <div class="bg-white">
            <h3 class="text-[18px] mb-[10px] md:mb-[15px] lg:mb-[18px] lg:text-[25px] uppercase font-semibold">
                <?php the_title(); ?>
            </h3>
            <p>
                <?php the_excerpt(); ?>
            </p>
            <div class="product-footer">
                <?php
                $price = get_post_meta(get_the_ID(), 'price', true);
                ?>
                <a href="#">Туда</a>
            </div>
        </div>

    </a>
    <article
