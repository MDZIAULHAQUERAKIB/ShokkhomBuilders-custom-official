<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;

class CallToActionOptionsServiceProvider extends ServiceProvider
{

    public function afterInitiation(): void
    {
        add_action('admin_post_myhome/widget/callToActionSection/options', [$this, 'options']);
    }

    public function options(): void
    {
        $options = [
            [
                'id' => 'listing_archive',
                'name' => esc_html__('Search Results', 'myhome-core'),
            ],
            [
                'id' => 'custom_url',
                'name' => esc_html__('Custom Url', 'myhome-core'),
            ]
        ];

        foreach (tdf_pages() as $page) {
            $options[] = [
                'id' => $page->getId(),
                'name' => $page->getName(),
            ];
        }

        if (isset($_REQUEST['include'])) {
            $options = array_filter($options, static function ($option) {
                return (string)$option['id'] === $_REQUEST['include'];
            });
        }

        echo json_encode($options);
    }

}