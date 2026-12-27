<?php

add_filter('tdf/taxonomies', static function ($taxonomies) {
    return array_merge($taxonomies, [
        [
            'key' => 'myhome_currency',
            'object_type' => 'myhome_field',
            'label' => esc_html__('Currency', 'myhome-core'),
            'settings' => [
                'query_var' => false,
                'show_in_quick_edit' => false,
                'meta_box_cb' => false,
            ]
        ]
    ]);
});