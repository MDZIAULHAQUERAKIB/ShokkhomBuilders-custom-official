<?php

namespace Tangibledesign\MyHome\Widgets\PrintModel;

use Tangibledesign\Framework\Widgets\Helpers\Controls\MarginControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SimpleLabelControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextControls;

class PrintListingDescriptionWidget extends BasePrintModelWidget
{
    use TextControls;
    use SimpleLabelControl;
    use MarginControl;

    /**
     * @return string
     */
    public function getKey(): string
    {
        return 'print_listing_description';
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return esc_html__('Listing Description', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->addLabelControl();

        $this->addTextControls('.myhome-print-description');

        $this->addMarginControl('.myhome-print-description-wrapper');

        $this->endControlsSection();
    }

}