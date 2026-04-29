<?php
namespace RMP;

if (!defined('ABSPATH')) {
    exit;
}

class Recipe_CPT
{
    public const POST_TYPE = 'recipe';

    public function register(): void
    {
        add_action('init', [$this, 'register_post_type']);
        add_action('init', [$this, 'register_taxonomies']);
        add_action('acf/init', [$this, 'register_field_group']);
    }

    public function register_post_type(): void
    {
        register_post_type(self::POST_TYPE, [
            'labels' => [
                'name'          => 'Recipes',
                'singular_name' => 'Recipe',
                'add_new_item'  => 'Add new recipe',
                'edit_item'     => 'Edit recipe',
            ],
            'public'       => true,
            'show_in_rest' => true,
            'has_archive'  => 'recipes',
            'rewrite'      => ['slug' => 'recipes'],
            'menu_icon'    => 'dashicons-food',
            'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
        ]);
    }

    public function register_taxonomies(): void
    {
        register_taxonomy('cuisine', self::POST_TYPE, [
            'label'        => 'Cuisine',
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite'      => ['slug' => 'cuisine'],
        ]);

        register_taxonomy('technique', self::POST_TYPE, [
            'label'        => 'Technique',
            'hierarchical' => false,
            'show_in_rest' => true,
            'rewrite'      => ['slug' => 'technique'],
        ]);
    }

    public function register_field_group(): void
    {
        if (!function_exists('acf_add_local_field_group')) {
            return;
        }

        acf_add_local_field_group([
            'key'    => 'group_recipe_meta',
            'title'  => 'Recipe details',
            'fields' => [
                [
                    'key'     => 'field_recipe_difficulty',
                    'label'   => 'Difficulty',
                    'name'    => 'difficulty',
                    'type'    => 'select',
                    'choices' => [
                        'beginner'     => 'Beginner',
                        'intermediate' => 'Intermediate',
                        'advanced'     => 'Advanced',
                    ],
                ],
                [
                    'key'   => 'field_recipe_minutes',
                    'label' => 'Time to prepare (minutes)',
                    'name'  => 'minutes',
                    'type'  => 'number',
                ],
                [
                    'key'   => 'field_recipe_ingredients',
                    'label' => 'Ingredients',
                    'name'  => 'ingredients',
                    'type'  => 'textarea',
                ],
                [
                    'key'   => 'field_recipe_video_path',
                    'label' => 'Premium video path (BunnyCDN object key)',
                    'name'  => 'video_path',
                    'type'  => 'text',
                ],
                [
                    'key'   => 'field_recipe_pdf_path',
                    'label' => 'Premium PDF path (BunnyCDN object key)',
                    'name'  => 'pdf_path',
                    'type'  => 'text',
                ],
            ],
            'location' => [[[
                'param'    => 'post_type',
                'operator' => '==',
                'value'    => self::POST_TYPE,
            ]]],
        ]);
    }
}
