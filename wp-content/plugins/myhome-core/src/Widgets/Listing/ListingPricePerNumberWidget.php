<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\FlexAlignmentControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\NumberFieldControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\PriceFieldControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TypographyControl;

class ListingPricePerNumberWidget extends BaseModelSingleWidget
{
    use PriceFieldControl;
    use NumberFieldControl;
    use FlexAlignmentControl;
    use TypographyControl;

    public function getKey(): string
    {
        return 'listing_price_per_number';
    }

    public function getName(): string
    {
        return esc_html__('Listing Price Per Number', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addPriceFieldControl();

        $this->addNumberFieldControl();

        $this->addSuffixControl();

        $this->addFallbackTextControl();

        $this->endControlsSection();

        $this->startStyleControlsSection();

        $this->addFlexAlignmentControl('.myhome-price-per-number-widget');

        $this->add_control(
            'price_heading',
            [
                'label' => esc_html__('Price', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'price_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-price-per-number-widget__price' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'price_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-price-per-number-widget__price',
            ]
        );

        $this->add_control(
            'fallback_heading',
            [
                'label' => esc_html__('Fallback Text', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'fallback_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-price-per-number-widget__fallback' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'fallback_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-price-per-number-widget__fallback',
            ]
        );

        $this->add_control(
            'suffix_heading',
            [
                'label' => esc_html__('Suffix', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'suffix_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-price-per-number-widget__suffix' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'suffix_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-price-per-number-widget__suffix',
            ]
        );

        $this->endControlsSection();

        $this->addVisibilitySection();
    }

    private function addSuffixControl(): void
    {
        $this->add_control(
            'suffix',
            [
                'label' => esc_html__('Suffix', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );
    }

    private function addFallbackTextControl(): void
    {
        $this->add_control(
            'fallback_text',
            [
                'label' => esc_html__('Fallback Text', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'placeholder' => esc_html__('Displayed when price is unavailable.', 'myhome-core'),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );
    }

    public function getSuffix(): string
    {
        return $this->get_settings_for_display('suffix');
    }

    public function getFallbackText(): string
    {
        return $this->get_settings_for_display('fallback_text');
    }

    public function getPrice(): string
    {
        $listing = $this->getModel();
        if (!$listing) {
            return '';
        }

        $numberField = $this->getNumberField();
        if (!$numberField) {
            return '';
        }

        $numberValue = $numberField->getValue($listing);
        if (empty($numberValue)) {
            return '';
        }

        $priceFields = $this->getPriceFields();

        foreach ($priceFields as $priceField) {
            $price = $priceField->getRawValueByCurrency($listing);
            if (!empty($price)) {
                $value = round($price / $numberValue);
                return ($priceField->rawToFormatted($value, tdf_current_currency()));
            }
        }

        return '';
    }
}
