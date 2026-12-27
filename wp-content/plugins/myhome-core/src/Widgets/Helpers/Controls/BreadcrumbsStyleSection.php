<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait BreadcrumbsStyleSection
{
    use Control;

    protected function addBreadcrumbsStyleSection(): void
    {
        $this->startStyleControlsSection('breadcrumbs_style', esc_html__('Breadcrumbs', 'myhome-core'));

        $this->add_responsive_control(
            'height',
            [
                'label' => esc_html__('Height (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-breadcrumbs' => 'height: {{VALUE}}px;',
                ]
            ]
        );


        $this->add_control(
            'item_separator_color',
            [
                'label' => esc_html__('Separator color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-breadcrumbs__separator path' => 'fill: {{VALUE}};'
                ]
            ]
        );


        $this->add_control(
            'item_heading',
            [
                'label' => esc_html__('Item', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'item_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-breadcrumbs__item',
            ]
        );

        $this->add_control(
            'item_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-breadcrumbs__item' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'item_hover_color',
            [
                'label' => esc_html__('Hover color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-breadcrumbs__item:not(.myhome-breadcrumbs__item:last-child):hover' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'item_active_heading',
            [
                'label' => esc_html__('Current item', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'item_active_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-breadcrumbs__item:last-child' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'item_active_hover_color',
            [
                'label' => esc_html__('Hover color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-breadcrumbs__item:last-child:hover' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->addBackgroundStyleControls();

        $this->endControlsSection();
    }

    private function addBackgroundStyleControls(): void
    {
        $this->add_control(
            'background_heading',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'has_background',
            [
                'label' => esc_html__('Enabled', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-breadcrumbs:before' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'background_opacity',
            [
                'label' => esc_html__('Opacity', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'max' => 1,
                        'min' => 0,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-breadcrumbs:before' => 'opacity: {{SIZE}};',
                ],
            ]
        );
    }

    /**
     * @return bool
     */
    public function hasBackground(): bool
    {
        return !empty((int)$this->get_settings_for_display('has_background'));
    }

}
