<?php

namespace Tangibledesign\MyHome\Widgets\PrintModel;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextControls;

class PrintListingAddressWidget extends BasePrintModelWidget
{
    use TextControls;

    public function getKey(): string
    {
        return 'print_listing_address';
    }

    public function getName(): string
    {
        return esc_html__('Listing Address', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->addMarginControl();

        $this->addTextControls('.myhome-print-address-wrapper');

        $this->endControlsSection();
    }

    private function addMarginControl(): void
    {
        $this->add_control(
            'margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .myhome-print-address' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ]
            ]
        );
    }
}