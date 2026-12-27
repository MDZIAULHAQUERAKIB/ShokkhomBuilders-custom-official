<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait ListingCardStyleControls
{
    use Control;

    protected function addListingCardStyleSection(): void
    {
        $this->startStyleControlsSection('listing_card_style', esc_html__('Listing Cards', 'myhome-core'));

        $this->addCardContainerControls();

        $this->addCardContentControls();

        $this->endControlsSection();
    }

    private function addCardContainerControls(): void
    {
        $this->add_control(
            'card_container_heading',
            [
                'label' => esc_html__('Card Container', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'card_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-card__inner' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'selector' => '{{WRAPPER}} .myhome-listing-card',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'card_inner_border',
                'label' => esc_html__('Card Inner Border', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-card__inner',
            ]
        );

        $this->add_responsive_control(
            'card_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-listing-card__gallery' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} 0 0;',
                    '{{WRAPPER}} .myhome-listing-card__inner' => 'border-radius: 0 0 {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .myhome-listing-card',
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label' => esc_html__('Content Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-card__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
    }

    private function addCardContentControls(): void
    {
        $this->add_control(
            'card_content_heading',
            [
                'label' => esc_html__('Card Content', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'card_title_color',
            [
                'label' => esc_html__('Title Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-card__name' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-card__name:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'card_title_typography',
                'label' => esc_html__('Title Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-card__name',
            ]
        );

        $this->add_control(
            'card_price_color',
            [
                'label' => esc_html__('Price Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-card__value' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-card__value strong' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'card_price_typography',
                'label' => esc_html__('Price Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-card__value',
            ]
        );

        $this->add_control(
            'card_attributes_color',
            [
                'label' => esc_html__('Attributes Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-card__attributes' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-attribute__value' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-attribute__text-before, {{WRAPPER}} .myhome-attribute__text-after' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_attributes_icon_color',
            [
                'label' => esc_html__('Attributes Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-attribute__icon path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .myhome-attribute__icon svg' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_attributes_background_color',
            [
                'label' => esc_html__('Attributes Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-attribute' => 'background-color: {{VALUE}}; background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_bottom_border_color',
            [
                'label' => esc_html__('Bottom Section Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-card__bottom' => 'border-top-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_label_color',
            [
                'label' => esc_html__('Label Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-card__label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_label_background',
            [
                'label' => esc_html__('Label Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-card__label' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_additional_attributes_color',
            [
                'label' => esc_html__('Additional Attributes Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-card__additional-attributes' => 'color: {{VALUE}};',
                ],
            ]
        );
    }
}
