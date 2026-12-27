<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\FlexAlignmentControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\ListingMainValueControl;

class ListingPriceWidget extends BaseModelSingleWidget
{
    use ListingMainValueControl;
    use FlexAlignmentControl;

    public function getKey(): string
    {
        return 'listing_price';
    }

    public function getName(): string
    {
        return esc_html__('Listing Price', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addStyleSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addCurrencyFieldsControl();

        $this->addTextWhenEmptyControl();

        $this->endControlsSection();
    }

    private function addStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->add_control(
            'color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-price' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'price_typo',
                'selector' => '{{WRAPPER}} .myhome-listing-price',
            ]
        );

        $this->addFlexAlignmentControl('.myhome-listing-price');

        $this->endControlsSection();
    }

    private function addTextWhenEmptyControl(): void
    {
        $this->add_control(
            'text_when_empty',
            [
                'label' => esc_html__('Text When Empty', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );
    }

    public function getTextWhenEmpty(): string
    {
        return (string)$this->get_settings_for_display('text_when_empty');
    }
}