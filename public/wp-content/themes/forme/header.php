<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="w-full border-b border-ink py-5.5 md:pt-5.5 mb:pb-6.5 lg:pt-6 lg:pb-5">
    <div class="site-container w-full flex items-center justify-between">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="text-2xl font-semibold uppercase">
            FORME
        </a>
        <p class="hidden text-[14px] font-semibold uppercase lg:block">
            Студия пермонентого дизайна
        </p>
        <nav class="navigation" aria-label="Основная навигация">
            <?php
            wp_nav_menu([
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'navigation__list',
                    'fallback_cb' => false,
                    'depth' => 1,
            ]);
            ?>
        </nav>
    </div>

</header>