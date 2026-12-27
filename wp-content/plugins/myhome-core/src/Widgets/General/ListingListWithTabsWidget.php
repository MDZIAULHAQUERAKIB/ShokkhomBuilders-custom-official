<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\ModelTabsControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HighlightFeaturedListingsControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\ListingGridControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\TabsStyleControls;

class ListingListWithTabsWidget extends BaseGeneralWidget
{
    use ModelTabsControl;
    use TabsStyleControls;
    use HighlightFeaturedListingsControl;
    use ListingGridControls;

    public function getKey(): string
    {
        return 'listing_list_with_tabs';
    }

    public function getName(): string
    {
        return esc_html__('Listing List With Tabs', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addShowFeaturedLabelControl();

        $this->addHighlightFeaturedListingsControl();

        $this->addGridControls();

        $this->addModelTabsControls();

        $this->endControlsSection();

        $this->addTabsStyleSection();
    }
}