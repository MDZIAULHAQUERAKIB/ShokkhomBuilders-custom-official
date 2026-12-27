<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Tangibledesign\MyHome\Widgets\Helpers\Controls\HeadingControls;

class ListingListWithTabsV2Widget extends ListingListWithTabsWidget
{
    use HeadingControls;

    public function getKey(): string
    {
        return 'listing_list_with_tabs_v2';
    }

    public function getName(): string
    {
        return esc_html__('Listing List With Tabs V2', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addHeadingControls();

        $this->addModelTabsControls();

        $this->addGridControls();

        $this->addShowFeaturedLabelControl();

        $this->addHighlightFeaturedListingsControl();

        $this->endControlsSection();

        $this->addTabsStyleSection();
    }
}