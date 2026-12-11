
<?php

function portfolio_assets() {

    // Основной файл темы
    wp_enqueue_style(
        'portfolio-style',
        get_stylesheet_uri()
    );

    // Tailwind CSS
    $css_path = get_theme_file_path('/assets/css/output.css');

    if (file_exists($css_path)) {
        wp_enqueue_style(
            'forme-styles',
            get_theme_file_uri('/assets/css/output.css'),
            array('portfolio-style'),
            filemtime($css_path)
        );
    }

    // JavaScript
    wp_enqueue_script(
        'portfolio-script',
        get_theme_file_uri('/assets/js/main.js'),
        array(),
        '1.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'portfolio_assets');


function portfolio_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'primary' => 'Основная навигация',
    ]);
}

add_action('after_setup_theme', 'portfolio_setup');
