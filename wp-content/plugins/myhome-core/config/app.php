<?php

use Tangibledesign\MyHome\Widgets\Helpers\PostsWidget;

add_filter('tdf/prefix', function () {
    return 'myhome';
});

add_filter('tdf/shortPrefix', function () {
    return 'mh';
});

add_filter('tdf/config', function () {
    return [
        'name' => esc_html__('MyHome', 'myhome-core'),
        'prefix' => 'myhome',
        'slug' => 'myhome',
        'url' => MYHOME_URL,
        'path' => MYHOME_PATH,
        'version' => MYHOME_CORE_VERSION,
        'model_card_default_image_size' => 'myhome_720_540',
        'model_row_default_image_size' => 'myhome_720_540',
        'compare_model_image_size' => 'myhome_360_240',
    ];
});

add_filter('tdf/wpAllImporter/imagesDocUrl', static function () {
    return 'https://support.myhometheme.com/support/solutions/articles/101000373811';
});

add_filter('tdf/wpAllImporter/parentChildDocUrl', static function () {
    return 'https://support.myhometheme.com/support/solutions/articles/101000373816';
});

add_filter('tdf/wp/widgets', static function () {
    return [
        PostsWidget::class,
    ];
});