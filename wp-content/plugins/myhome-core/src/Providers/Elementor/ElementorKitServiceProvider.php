<?php

namespace Tangibledesign\Framework\Core\ServiceProvider\Elementor;

use Elementor\Core\Kits\Documents\Kit;
use Elementor\Plugin;
use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\MyHome\Elementor\BlogCardTab;
use Tangibledesign\MyHome\Elementor\ButtonsTab;
use Tangibledesign\MyHome\Elementor\ComparePreviewTab;
use Tangibledesign\MyHome\Elementor\DesignTab;
use Tangibledesign\MyHome\Elementor\ListingCardTab;
use Tangibledesign\MyHome\Elementor\PaginationTab;
use Tangibledesign\MyHome\Elementor\QuickViewTab;

class ElementorKitServiceProvider extends ServiceProvider
{
    public function initiation(): void
    {
        $this->container['current_kit'] = static function () {
            return Plugin::instance()->kits_manager->get_active_kit();
        };
    }

    public function afterInitiation(): void
    {
        add_action('elementor/kit/register_tabs', [$this, 'registerTabs']);
    }

    public function registerTabs(Kit $kit): void
    {
        $kit->register_tab('myhome-design', DesignTab::class);

        $kit->register_tab('myhome-buttons', ButtonsTab::class);

        $kit->register_tab('myhome-listing-card', ListingCardTab::class);

        $kit->register_tab('myhome-quick-view', QuickViewTab::class);

        $kit->register_tab('myhome-compare-preview', ComparePreviewTab::class);

        $kit->register_tab('myhome-blog-card', BlogCardTab::class);

        $kit->register_tab('myhome-pagination', PaginationTab::class);
    }
}
