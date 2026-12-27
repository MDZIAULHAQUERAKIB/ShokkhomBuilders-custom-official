<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\General\BaseSimpleMenuWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextAlignControl;

class SimpleMenuWidget extends BaseSimpleMenuWidget
{
    use TextAlignControl;

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addMenuControl();

        $this->addTextAlignControl('li');

        $this->endControlsSection();

        $this->startStyleControlsSection();

        $this->addSpaceBetweenLinksControl();
        $this->addMobileLinkVerticalPaddingControl();
        $this->addMobileSeparatorColorControl();

        $this->endControlsSection();

        $this->addMenuItemsStyleSection();
    }


    private function addSpaceBetweenLinksControl(): void
    {
        $this->add_responsive_control(
            'space_between_links',
            [
                'label' => esc_html__('Space between links', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-vertical-link-list .menu-item:not(:first-child) a' => 'margin-top: {{SIZE}}{{UNIT}} !important',
                ]
            ]
        );
    }

    private function addMobileSeparatorColorControl(): void
    {
        $this->add_control(
            'mobile_separator_color',
            [
                'label' => esc_html__('Separator Color (Mobile)', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-vertical-link-list .menu-item a' => 'border-color: {{VALUE}};',
                ],
            ]
        );
    }

    private function addMobileLinkVerticalPaddingControl(): void
    {
        $this->add_control(
            'mobile_link_vertical_padding',
            [
                'label' => esc_html__('Mobile Link Vertical Padding', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 120,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-vertical-link-list .menu-item a' => '--mh-simple-menu-mobile-link-padding-y: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    }

    private function addMenuItemsStyleSection(): void
    {
        $this->startStyleControlsSection('menu_items', esc_html__('Menu Items', 'myhome-core'));

        $this->start_controls_tabs('menu_items_tabs');

        // Normal state tab
        $this->start_controls_tab(
            'menu_items_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .menu-item a:not(:hover)' => 'color: {{VALUE}} !important;'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'menu_typography',
                'selector' => '{{WRAPPER}} a',
            ]
        );

        $this->end_controls_tab();

        // Hover state tab
        $this->start_controls_tab(
            'menu_items_hover',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'color_hover',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .menu-item a:hover' => 'color: {{VALUE}} !important',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'menu_hover_typography',
                'selector' => '{{WRAPPER}} .menu-item a:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }
}
