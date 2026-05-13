<?php

define('FRYCUISINE_VERSION', '1.0.0');

function frycuisine_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    add_theme_support('responsive-embeds');

    register_nav_menus([
        'primary' => __('Primary Menu', 'frycuisine'),
    ]);
}
add_action('after_setup_theme', 'frycuisine_setup');

function frycuisine_assets() {
    wp_enqueue_style('frycuisine-tailwind', get_template_directory_uri() . '/style.css', [], FRYCUISINE_VERSION);
    wp_enqueue_style('frycuisine-google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap', [], null);
    wp_enqueue_style('frycuisine-material-icons', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap', [], null);
    wp_enqueue_script('frycuisine-main', get_template_directory_uri() . '/assets/js/main.js', [], FRYCUISINE_VERSION, true);
}
add_action('wp_enqueue_scripts', 'frycuisine_assets');

function frycuisine_register_cpt() {
    $labels = [
        'name'               => __('Recipes', 'frycuisine'),
        'singular_name'      => __('Recipe', 'frycuisine'),
        'add_new'            => __('Add New Recipe', 'frycuisine'),
        'add_new_item'       => __('Add New Recipe', 'frycuisine'),
        'edit_item'          => __('Edit Recipe', 'frycuisine'),
        'new_item'           => __('New Recipe', 'frycuisine'),
        'view_item'          => __('View Recipe', 'frycuisine'),
        'search_items'       => __('Search Recipes', 'frycuisine'),
        'not_found'          => __('No recipes found', 'frycuisine'),
        'not_found_in_trash' => __('No recipes found in Trash', 'frycuisine'),
        'menu_name'          => __('Recipes', 'frycuisine'),
    ];

    register_post_type('recipe', [
        'labels'        => $labels,
        'public'        => true,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-food',
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'author'],
        'rewrite'       => ['slug' => 'recipes'],
        'show_in_rest'  => true,
    ]);
}
add_action('init', 'frycuisine_register_cpt');

function frycuisine_register_taxonomy() {
    $labels = [
        'name'          => __('Recipe Categories', 'frycuisine'),
        'singular_name' => __('Recipe Category', 'frycuisine'),
        'search_items'  => __('Search Categories', 'frycuisine'),
        'all_items'     => __('All Categories', 'frycuisine'),
        'edit_item'     => __('Edit Category', 'frycuisine'),
        'update_item'   => __('Update Category', 'frycuisine'),
        'add_new_item'  => __('Add New Category', 'frycuisine'),
        'menu_name'     => __('Categories', 'frycuisine'),
    ];

    register_taxonomy('recipe_category', 'recipe', [
        'labels'       => $labels,
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'recipe-category'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'frycuisine_register_taxonomy');

function frycuisine_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_recipe_details',
        'title'  => 'Recipe Details',
        'fields' => [
            [
                'key'   => 'field_prep_time',
                'name'  => 'prep_time',
                'label' => 'Prep Time',
                'type'  => 'text',
                'placeholder' => 'e.g. 20 mins',
                'wrapper' => ['width' => '25'],
            ],
            [
                'key'   => 'field_cook_time',
                'name'  => 'cook_time',
                'label' => 'Cook Time',
                'type'  => 'text',
                'placeholder' => 'e.g. 1 hr 15 mins',
                'wrapper' => ['width' => '25'],
            ],
            [
                'key'   => 'field_difficulty',
                'name'  => 'difficulty',
                'label' => 'Difficulty',
                'type'  => 'select',
                'choices' => [
                    'easy'         => 'Easy',
                    'intermediate' => 'Intermediate',
                    'advanced'     => 'Advanced',
                ],
                'default_value' => 'intermediate',
                'wrapper' => ['width' => '25'],
            ],
            [
                'key'   => 'field_servings',
                'name'  => 'servings',
                'label' => 'Servings',
                'type'  => 'number',
                'placeholder' => 'e.g. 4',
                'wrapper' => ['width' => '25'],
            ],
            [
                'key'   => 'field_ingredients',
                'name'  => 'ingredients',
                'label' => 'Ingredients',
                'type'  => 'repeater',
                'layout' => 'table',
                'sub_fields' => [
                    [
                        'key'   => 'field_ingredient_item',
                        'name'  => 'ingredient',
                        'label' => 'Ingredient',
                        'type'  => 'text',
                    ],
                ],
            ],
            [
                'key'   => 'field_chef_notes',
                'name'  => 'chef_notes',
                'label' => "Chef's Notes",
                'type'  => 'textarea',
                'rows'  => 4,
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'recipe',
                ],
            ],
        ],
    ]);
}
add_action('acf/init', 'frycuisine_acf_fields');

function frycuisine_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'frycuisine_excerpt_length');
