<?php

namespace Tangibledesign\MyHome\Widgets\PrintModel;

use Tangibledesign\Framework\Widgets\Helpers\Controls\MarginControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextControls;

class PrintListingNameWidget extends BasePrintModelWidget
{
    use TextControls;
    use MarginControl;

    /**
     * @return string
     */
    public function getKey(): string
    {
        return 'print_listing_name';
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return esc_html__('Listing Name', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->addTextControls('.myhome-print-name');

        $this->addMarginControl('.myhome-print-name');

        $this->endControlsSection();
    }

}