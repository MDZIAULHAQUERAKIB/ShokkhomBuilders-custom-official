<?php

add_filter('tdf/locationiq/languages', static function () {
    return [
        'en' => esc_html__('English', 'myhome-core'),
        'cs' => esc_html__('Czech', 'myhome-core'),
        'nl' => esc_html__('Dutch', 'myhome-core'),
        'fr' => esc_html__('French', 'myhome-core'),
        'de' => esc_html__('German', 'myhome-core'),
        'id' => esc_html__('Indonesian', 'myhome-core'),
        'it' => esc_html__('Italian', 'myhome-core'),
        'no' => esc_html__('Norwegian', 'myhome-core'),
        'pl' => esc_html__('Polish', 'myhome-core'),
        'es' => esc_html__('Spanish', 'myhome-core'),
        'ru' => esc_html__('Russian', 'myhome-core'),
        'sv' => esc_html__('Swedish', 'myhome-core'),
        'uk' => esc_html__('Ukrainian', 'myhome-core'),
    ];
});
