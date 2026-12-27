<?php


add_filter('tdf/posttypes', static function ($postTypesData) {
    return array_merge($postTypesData, [
        [
            'key' => tdf_prefix() . '_field',
            'name' => esc_html__('Fields', 'myhome-core'),
            'singular_name' => esc_html__('Field', 'myhome-core'),
            'settings' => [
                'public' => false,
                'show_ui' => true,
                'show_in_menu' => tdf_app('slug'),
                'menu_position' => 3,
                'has_archive' => false,
                'hierarchical' => false,
                'taxonomies' => [],
                'map_meta_cap' => true,
                'capability_type' => 'post',
                'supports' => ['title'],
                'query_var' => true,
                'publicly_queryable' => true,
            ]
        ],
        [
            'key' => tdf_prefix() . '_template',
            'name' => esc_html__('Templates', 'myhome-core'),
            'singular_name' => esc_html__('Template', 'myhome-core'),
            'settings' => [
                'public' => true,
                'show_ui' => true,
                'show_in_menu' => tdf_app('slug'),
                'menu_position' => 3,
                'has_archive' => false,
                'hierarchical' => false,
                'taxonomies' => [],
                'map_meta_cap' => true,
                'capability_type' => 'post',
                'supports' => ['title'],
                'query_var' => true,
                'publicly_queryable' => true,
            ]
        ],
        [
            'key' => tdf_model_post_type(),
            'name' => tdf_string('listings'),
            'singular_name' => esc_html__('Listing', 'myhome-core'),
            'settings' => [
                'public' => true,
                'show_ui' => true,
                'menu_position' => 2,
                'has_archive' => tdf_slug('listings'),
                'hierarchical' => false,
                'taxonomies' => [],
                'map_meta_cap' => true,
                'capability_type' => 'post',
                'supports' => ['title', 'author', 'editor'],
                'query_var' => true,
                'publicly_queryable' => true,
                'rewrite' => [
                    'slug' => tdf_slug('listing'),
                    'with_front' => false,
                ],
                'show_in_rest' => true,
                'rest_base' => 'listings',
            ]
        ],
        [
            'key' => tdf_prefix() . '_review',
            'name' => esc_html__('Reviews', 'myhome-core'),
            'singular_name' => esc_html__('Review', 'myhome-core'),
            'settings' => [
                'menu_position' => 4,
                'public' => false,
                'publicly_queryable' => false,
                'show_ui' => true,
                'show_in_menu' => true,
                'query_var' => false,
                'has_archive' => false,
                'hierarchical' => false,
                'taxonomies' => [],
                'map_meta_cap' => true,
                'capability_type' => 'post',
                'supports' => ['author', 'editor'],
                'show_in_rest' => true,
                'rest_base' => 'reviews',
            ]
        ]
    ]);
});
