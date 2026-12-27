<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields\SortByControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HeadingControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HighlightFeaturedListingsControl;

class ListingListV2Widget extends ListingListWidget
{
    use HeadingControls;
    use HighlightFeaturedListingsControl;
    use SortByControls;

    public function getKey(): string
    {
        return 'listing_list_v2';
    }

    public function getName(): string
    {
        return esc_html__('Ad List', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addHeadingControls();

        $this->addLimitControl();

        $this->addSortByControls(false);

        $this->addGridControls('.myhome-listing-list-v2__content');

        $this->addTermsControl();

        $this->addFeaturedOnlyControl();

        $this->addButtonHeading();

        $this->addButtonTextControl();

        $this->addButtonDestinationControl();

        $this->addShowDecorationControl();

        $this->addShowFeaturedLabelControl();

        $this->addHighlightFeaturedListingsControl();

        $this->addIncludeExcludedControl();

        $this->endControlsSection();
    }
}