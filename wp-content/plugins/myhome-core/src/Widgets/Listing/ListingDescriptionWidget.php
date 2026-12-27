<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasLabelStyleSection;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasResponsiveBackgroundSection;

class ListingDescriptionWidget extends BaseModelSingleWidget
{
    use TextControls;
    use HasLabelStyleSection;
    use HasResponsiveBackgroundSection;

    public function getKey(): string
    {
        return 'listing_description';
    }

    public function getName(): string
    {
        return esc_html__('Listing Description', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addLabelStyleSection();

        $this->addTextStyleSection();

        $this->addResponsiveBackgroundSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addLabelControl();

        $this->endControlsSection();
    }

    private function addTextStyleSection(): void
    {
        $this->startStyleControlsSection('text_style', esc_html__('Text', 'myhome-core'));

        $this->addTextControls('.myhome-listing-section__content');

        $this->endControlsSection();
    }
}