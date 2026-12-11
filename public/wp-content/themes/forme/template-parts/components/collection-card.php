<article>

    <div>

    </div>

    <h3>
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
    <article
