<?php

namespace Tangibledesign\MyHome\Elementor;

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;
use Elementor\Group_Control_Typography;

class ButtonsTab extends Tab_Base
{
    /**
     * @return string
     */
    public function get_id(): string
    {
        return 'myhome-buttons';
    }

    /**
     * @return string
     */
    public function get_title(): string
    {
        return esc_html__('Buttons', 'myhome-core');
    }

    /**
     * @return string
     */
    public function get_group(): string
    {
        return 'theme-style';
    }

    /**
     * @return string
     */
    public function get_icon(): string
    {
        return 'fas fa-paint-brush';
    }

    protected function register_tab_controls(): void
    {
        $this->start_controls_section(
            'myhome_buttons',
            [
                'label' => esc_html__('Button Styles', 'myhome-core'),
                'tab' => $this->get_id(),
            ]
        );

        $this->add_responsive_control(
            'global_button_height',
            [
                'label' => esc_html__('Height (px)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    $this->getWrapper() => '--myhome-global-button-height: {{SIZE}}{{UNIT}};',
                    'body' => '--myhome-global-button-height: {{SIZE}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-button' => 'height: {{SIZE}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-button .myhome-button__icon' => 'height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}}; border-bottom-width: {{SIZE}}{{UNIT}};',
                    '.myhome-button' => 'height: {{SIZE}}{{UNIT}};',
                    '.myhome-button .myhome-button__icon' => 'height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}}; border-bottom-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'global_button_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '.myhome-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->addDesignTabButtonControls();

        $this->addNavigationArrowControls();

        $this->end_controls_section();
    }

    private function addDesignTabButtonControls(): void
    {
        $this->add_control(
            'buttons_border_radius',
            [
                'label' => esc_html__('Border radius', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button--primary-1' => 'border-radius: {{VALUE}}px;',
                    $this->getWrapper() . ' .myhome-button-primary-1-selector' => 'border-radius: {{VALUE}}px;',
                    $this->getWrapper() . ' .myhome-button-primary-1-colors-selector' => 'border-radius: {{VALUE}}px;',
                    $this->getWrapper() . ' .myhome-button--regular' => 'border-radius: {{VALUE}}px;',
                    $this->getWrapper() . ' .myhome-button-border-radius-selector' => 'border-radius: {{VALUE}}px;'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'design_button_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => $this->getWrapper() . ' .myhome-button--primary-1, '
                    . $this->getWrapper() . ' .myhome-button-primary-1-selector, '
                    . $this->getWrapper() . ' .myhome-button-primary-1-colors-selector, '
                    . $this->getWrapper() . ' .myhome-button--secondary, '
                    . $this->getWrapper() . ' .myhome-button--regular, '
                    . $this->getWrapper() . ' .myhome-button-border-radius-selector, '
                    . $this->getWrapper() . ' .myhome-search-map-v2 .myhome-map-group__section .myhome-button-group__item, '
                    . $this->getWrapper() . ' .myhome-map-range__dropdown--beds-baths .myhome-map-group__section .myhome-button-group__item',
            ]
        );

        $this->add_control(
            'button_primary_heading',
            [
                'label' => esc_html__('Primary', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('button_primary_tabs');

        $this->start_controls_tab('button_primary_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'button_primary_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button--primary-1' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button--primary-1 path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-selector' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-selector path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-colors-selector' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-colors-selector path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-colors-selector circle' => 'fill: {{VALUE}};',
                    // Global fallback (outside Elementor wrapper)
                    '.myhome-button--primary-1' => 'color: {{VALUE}};',
                    '.myhome-button--primary-1 path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-1-selector' => 'color: {{VALUE}};',
                    '.myhome-button-primary-1-selector path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-1-colors-selector' => 'color: {{VALUE}};',
                    '.myhome-button-primary-1-colors-selector path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-1-colors-selector circle' => 'fill: {{VALUE}};',
                    // Primary 2 support
                    $this->getWrapper() . ' .myhome-button--primary-2' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button--primary-2 path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-selector' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-selector path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-colors-selector' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-colors-selector path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-colors-selector circle' => 'fill: {{VALUE}};',
                    // Global fallback (outside Elementor wrapper)
                    '.myhome-button--primary-2' => 'color: {{VALUE}};',
                    '.myhome-button--primary-2 path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-2-selector' => 'color: {{VALUE}};',
                    '.myhome-button-primary-2-selector path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-2-colors-selector' => 'color: {{VALUE}};',
                    '.myhome-button-primary-2-colors-selector path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-2-colors-selector circle' => 'fill: {{VALUE}};',
                    // Simple button support
                    $this->getWrapper() . ' .myhome-simple-button.myhome-button-primary-1-selector' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-simple-button.myhome-button-primary-2-selector' => 'color: {{VALUE}};',
                    '.myhome-simple-button.myhome-button-primary-1-selector' => 'color: {{VALUE}};',
                    '.myhome-simple-button.myhome-button-primary-2-selector' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'button_regular_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button--primary-1' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-selector' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-colors-selector' => 'background-color: {{VALUE}};',
                    // Ensure overlay inside button also reflects normal background
                    $this->getWrapper() . ' .myhome-button-primary-1-selector .myhome-sidebar-search__button-background' => 'background-color: {{VALUE}};',
                    // Global fallback (outside Elementor wrapper)
                    '.myhome-button--primary-1' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-1-selector' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-1-colors-selector' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-1-selector .myhome-sidebar-search__button-background' => 'background-color: {{VALUE}};',
                    // Primary 2 support
                    $this->getWrapper() . ' .myhome-button--primary-2' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-selector' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-colors-selector' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-selector .myhome-sidebar-search__button-background' => 'background-color: {{VALUE}};',
                    // Global fallback (outside Elementor wrapper)
                    '.myhome-button--primary-2' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-2-selector' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-2-colors-selector' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-2-selector .myhome-sidebar-search__button-background' => 'background-color: {{VALUE}};',
                    // Simple button support
                    $this->getWrapper() . ' .myhome-simple-button.myhome-button-primary-1-selector' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-simple-button.myhome-button-primary-2-selector' => 'background-color: {{VALUE}};',
                    '.myhome-simple-button.myhome-button-primary-1-selector' => 'background-color: {{VALUE}};',
                    '.myhome-simple-button.myhome-button-primary-2-selector' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('button_primary_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'button_primary_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button--primary-1:hover' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button--primary-1:hover path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-selector:hover' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-selector:hover path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-colors-selector:hover' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-colors-selector:hover path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-colors-selector:hover circle' => 'fill: {{VALUE}};',
                    // Global fallback (outside Elementor wrapper)
                    '.myhome-button--primary-1:hover' => 'color: {{VALUE}};',
                    '.myhome-button--primary-1:hover path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-1-selector:hover' => 'color: {{VALUE}};',
                    '.myhome-button-primary-1-selector:hover path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-1-colors-selector:hover' => 'color: {{VALUE}};',
                    '.myhome-button-primary-1-colors-selector:hover path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-1-colors-selector:hover circle' => 'fill: {{VALUE}};',
                    // Primary 2 support
                    $this->getWrapper() . ' .myhome-button--primary-2:hover' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button--primary-2:hover path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-selector:hover' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-selector:hover path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-colors-selector:hover' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-colors-selector:hover path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-colors-selector:hover circle' => 'fill: {{VALUE}};',
                    // Global fallback (outside Elementor wrapper)
                    '.myhome-button--primary-2:hover' => 'color: {{VALUE}};',
                    '.myhome-button--primary-2:hover path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-2-selector:hover' => 'color: {{VALUE}};',
                    '.myhome-button-primary-2-selector:hover path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-2-colors-selector:hover' => 'color: {{VALUE}};',
                    '.myhome-button-primary-2-colors-selector:hover path' => 'fill: {{VALUE}};',
                    '.myhome-button-primary-2-colors-selector:hover circle' => 'fill: {{VALUE}};',
                    // Simple button support
                    $this->getWrapper() . ' .myhome-simple-button.myhome-button-primary-1-selector:hover' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-simple-button.myhome-button-primary-2-selector:hover' => 'color: {{VALUE}};',
                    '.myhome-simple-button.myhome-button-primary-1-selector:hover' => 'color: {{VALUE}};',
                    '.myhome-simple-button.myhome-button-primary-2-selector:hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'button_primary_hover_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button--primary-1:hover' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-selector:hover' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-1-colors-selector:hover' => 'background-color: {{VALUE}};',
                    // Ensure overlay inside button updates on hover
                    $this->getWrapper() . ' .myhome-button-primary-1-selector:hover .myhome-sidebar-search__button-background' => 'background-color: {{VALUE}};',
                    // Global fallback (outside Elementor wrapper)
                    '.myhome-button--primary-1:hover' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-1-selector:hover' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-1-colors-selector:hover' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-1-selector:hover .myhome-sidebar-search__button-background' => 'background-color: {{VALUE}};',
                    // Primary 2 support
                    $this->getWrapper() . ' .myhome-button--primary-2:hover' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-selector:hover' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-colors-selector:hover' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button-primary-2-selector:hover .myhome-sidebar-search__button-background' => 'background-color: {{VALUE}};',
                    // Global fallback (outside Elementor wrapper)
                    '.myhome-button--primary-2:hover' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-2-selector:hover' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-2-colors-selector:hover' => 'background-color: {{VALUE}};',
                    '.myhome-button-primary-2-selector:hover .myhome-sidebar-search__button-background' => 'background-color: {{VALUE}};',
                    // Simple button support
                    $this->getWrapper() . ' .myhome-simple-button.myhome-button-primary-1-selector:hover' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-simple-button.myhome-button-primary-2-selector:hover' => 'background-color: {{VALUE}};',
                    '.myhome-simple-button.myhome-button-primary-1-selector:hover' => 'background-color: {{VALUE}};',
                    '.myhome-simple-button.myhome-button-primary-2-selector:hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'button_secondary_heading',
            [
                'label' => esc_html__('Secondary', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'button_secondary_border_width',
            [
                'label' => esc_html__('Border Width (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 10,
                'step' => 1,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button--secondary' => 'border-width: {{VALUE}}px;',
                ]
            ]
        );

        $this->start_controls_tabs('button_secondary_tabs');

        $this->start_controls_tab('button_secondary_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'button_secondary_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button--secondary' => 'color: {{VALUE}}; border-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button--secondary path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'button_secondary_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button--secondary' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('button_secondary_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'button_secondary_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button--secondary:hover' => 'color: {{VALUE}}; border-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-button--secondary:hover path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'button_secondary_hover_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-button--secondary:hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function addNavigationArrowControls(): void
    {
        $this->add_control(
            'mh_nav_arrow_heading',
            [
                'label' => esc_html__('Box Arrows', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'nav_arrow_border_radius',
            [
                'label' => esc_html__('Border Radius (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow' => 'border-radius: {{VALUE}}px;',
                ]
            ]
        );

        $this->add_control(
            'nav_arrow_size',
            [
                'label' => esc_html__('Size (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow' => 'width: {{VALUE}}px; height: {{VALUE}}px;',
                ]
            ]
        );

        $this->add_responsive_control(
            'nav_arrow_svg_height',
            [
                'label' => esc_html__('Icon Height (px)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow svg' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'nav_arrow_gap',
            [
                'label' => esc_html__('Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrows' => 'gap: {{VALUE}}px;',
                ]
            ]
        );

        $this->add_control(
            'nav_arrow_border_width',
            [
                'label' => esc_html__('Border Width (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow' => 'box-sizing: border-box; border-style: solid; border-width: {{VALUE}}px;',
                ]
            ]
        );

        $this->start_controls_tabs('mh_nav_arrow_tabs');

        $this->start_controls_tab('mh_nav_arrow_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'nav_arrow_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow:not(.myhome-box-arrow--disabled) path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'nav_arrow_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow:not(.myhome-box-arrow--disabled)' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'nav_arrow_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow:not(.myhome-box-arrow--disabled)' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('mh_nav_arrow_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'mh_nav_arrow_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow:not(.myhome-box-arrow--disabled):hover path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'mh_nav_arrow_hover_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow:not(.myhome-box-arrow--disabled):hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'mh_nav_arrow_hover_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow:not(.myhome-box-arrow--disabled):hover' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('mh_nav_arrow_disabled', ['label' => esc_html__('Disabled', 'myhome-core')]);

        $this->add_control(
            'mh_nav_arrow_disabled_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow--disabled path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'mh_nav_arrow_disabled_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow--disabled' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'mh_nav_arrow_disabled_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow--disabled' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'mh_nav_arrow_disabled_opacity',
            [
                'label' => esc_html__('Opacity', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.05,
                    ],
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-box-arrow--disabled' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function getWrapper(): string
    {
        if (is_rtl()) {
            return '[dir] {{WRAPPER}}';
        }

        return '{{WRAPPER}}';
    }

}
