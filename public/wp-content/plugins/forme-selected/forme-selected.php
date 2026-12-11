<?php
/*
Plugin Name: Forme Favorites
Description: Управление избранными проектами
Version: 1.0.0
*/

if (!defined('ABSPATH')) {
    exit;
}

function forme_register_selected() {

    register_post_type('selected', [
        'labels' => [
            'name' => 'Избранное',
            'singular_name' => 'Избранное',
            'add_new' => 'Добавить',
            'add_new_item' => 'Добавить в избранное',
            'edit_item' => 'Редактировать',
        ],

        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,

        'rewrite' => [
            'slug' => 'selected',
        ],

        'menu_icon' => 'dashicons-heart',

        'supports' => [
            'title',
            'editor',
            'thumbnail',
            'excerpt',
        ],
    ]);
}

add_action('init', 'forme_register_selected');

register_activation_hook(__FILE__, function () {
    forme_register_selected();
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function () {
    unregister_post_type('selected');
    flush_rewrite_rules();
});