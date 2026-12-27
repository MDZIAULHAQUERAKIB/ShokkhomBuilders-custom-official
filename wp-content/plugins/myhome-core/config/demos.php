<?php

use Tangibledesign\Framework\Core\Demo;

add_filter('myhome/demoImporter/sourceUrl', static function () {
    return 'https://files.tangiblewp.com/myhome4/demo';
});

add_filter('myhome/demoImporter/demos', static function () {
    return [
        [
            Demo::KEY => 'demo3',
            Demo::NAME => esc_html__('Modern', 'myhome-core'),
            Demo::IMAGE => 'https://files.tangiblewp.com/myhome/demo-importer-previews/demo-3.webp',
            Demo::MEDIA_SOURCE => 'https://myhome3.tangiblewp.com',
            Demo::URL => 'https://myhome3.tangiblewp.com'
        ],
        [
            Demo::KEY => 'demo2',
            Demo::NAME => esc_html__('Luxury', 'myhome-core'),
            Demo::IMAGE => 'https://files.tangiblewp.com/myhome/demo-importer-previews/demo-2.webp',
            Demo::MEDIA_SOURCE => 'https://myhome2.tangiblewp.com',
            Demo::URL => 'https://myhome2.tangiblewp.com'
        ],
        [
            Demo::KEY => 'demo4',
            Demo::NAME => esc_html__('Waterfront', 'myhome-core'),
            Demo::IMAGE => 'https://files.tangiblewp.com/myhome/demo-importer-previews/demo-4.webp',
            Demo::MEDIA_SOURCE => 'https://myhome4.tangiblewp.com',
            Demo::URL => 'https://myhome4.tangiblewp.com'
        ],
        [
            Demo::KEY => 'demo1',
            Demo::NAME => esc_html__('Classic', 'myhome-core'),
            Demo::IMAGE => 'https://files.tangiblewp.com/myhome/demo-importer-previews/demo-1.webp',
            Demo::MEDIA_SOURCE => 'https://myhome1.tangiblewp.com',
            Demo::URL => 'https://myhome1.tangiblewp.com'
        ],
    ];
});
