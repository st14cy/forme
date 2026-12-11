<?php
/*
Plugin Name: Forme Collection
Description: Управление коллекциями
Version: 1.0.0
*/
if(!defined("ABSPATH")){
    exit;
}


function forme_register_collection() {
    register_post_type('collection',[
        'labels' => [
            'name' => 'Коллекции',
        'singular_name' => 'Коллекции',
        'add_new' => 'Добавить',
        'add_new_item' => 'Добавить в коллекцию',
        'edit_item' => 'Редактировать',
    ],
    'public' => true,
    'has_archive' => true,
    'show_in_rest' => true,
    'rewrite' => [
        'slug' => 'collection',
    ],

    'menu_icon' => 'dashicons-portfolio',

    'supports' => [
        'title',
        'editor',
        'thumbnail',
        'custom-fields',
        ],
    ]);
}


add_action('init', 'forme_register_collection');

register_activation_hook(__FILE__, function () {
    forme_register_collection();
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function () {
    unregister_post_type('collection');
    flush_rewrite_rules();
});