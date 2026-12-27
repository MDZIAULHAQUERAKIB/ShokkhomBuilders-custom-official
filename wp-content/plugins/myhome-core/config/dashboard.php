<?php

use Tangibledesign\MyHome\Integrations\TangibleWp\HostedProfileContext;

add_filter('tdf/admin/dashboard', function () {
    $hostedContext = class_exists(HostedProfileContext::class) ? new HostedProfileContext() : null;
    $hideSelfHostedCommerceUi = $hostedContext instanceof HostedProfileContext
        && $hostedContext->shouldHideSelfHostedCommerceUi();

    $items = [
        [
            'name' => esc_html__('Settings', 'myhome-core'),
            'slug' => 'basic_setup',
        ],
        [
            'name' => esc_html__('Design', 'myhome-core'),
            'slug' => 'design',
        ],
        [
            'name' => esc_html__('Templates', 'myhome-core'),
            'slug' => 'templates',
        ],
        [
            'name' => esc_html__('Custom Fields', 'myhome-core'),
            'slug' => 'custom_fields',
        ],
        [
            'name' => esc_html__('Translate/Rename', 'myhome-core'),
            'slug' => 'translate_and_rename',
        ],
        [
            'name' => esc_html__('Advanced', 'myhome-core'),
            'slug' => 'advanced',
        ],
    ];

    if (!$hideSelfHostedCommerceUi) {
        $items[] = [
            'name' => esc_html__('License', 'myhome-core'),
            'slug' => 'license',
            'badge' => static function () {
                if (!class_exists(\Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpConnectionStore::class)) {
                    return [
                        'label' => esc_html__('Inactive', 'myhome-core'),
                        'status' => 'inactive',
                    ];
                }

                $store = new \Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpConnectionStore();

                if ($store->isConnected()) {
                    return [
                        'label' => esc_html__('Active', 'myhome-core'),
                        'status' => 'active',
                    ];
                }

                return [
                    'label' => esc_html__('Inactive', 'myhome-core'),
                    'status' => 'inactive',
                ];
            },
        ];

        $items[] = [
            'name' => esc_html__('Support', 'myhome-core'),
            'slug' => 'support',
            'badge' => static function () {
                if (!class_exists(\Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpConnectionStore::class)) {
                    return [
                        'label' => esc_html__('Inactive', 'myhome-core'),
                        'status' => 'inactive',
                    ];
                }

                $store = new \Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpConnectionStore();

                if ($store->isConnected() && $store->supportIsActive()) {
                    return [
                        'label' => esc_html__('Active', 'myhome-core'),
                        'status' => 'active',
                    ];
                }

                return [
                    'label' => esc_html__('Inactive', 'myhome-core'),
                    'status' => 'inactive',
                ];
            },
        ];
    }

    return [
        'name' => esc_html__('MyHome Panel', 'myhome-core'),
        'slug' => 'myhome_basic_setup',
        'items' => $items,
    ];
});
