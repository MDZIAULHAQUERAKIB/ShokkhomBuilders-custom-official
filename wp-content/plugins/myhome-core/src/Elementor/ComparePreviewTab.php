<?php

namespace Tangibledesign\MyHome\Elementor;

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;
use Elementor\Group_Control_Typography;

class ComparePreviewTab extends Tab_Base
{
    public function get_id(): string
    {
        return 'myhome-compare-preview';
    }

    public function get_title(): string
    {
        return esc_html__('Compare Preview', 'myhome-core');
    }

    public function get_group(): string
    {
        return 'theme-style';
    }

    public function get_icon(): string
    {
        return 'fas fa-paint-brush';
    }

    protected function register_tab_controls(): void
    {
        $this->start_controls_section(
            'myhome_compare_preview',
            [
                'label' => esc_html__('MyHome Compare Preview', 'myhome-core'),
                'tab' => $this->get_id(),
            ]
        );

        $this->addOverlayControls();
        $this->addTitleControls();
        $this->addCountControls();
        $this->addActionsControls();
        $this->addCompareButtonControls();
        $this->addCloseButtonControls();
        $this->addCardsControls();
        $this->addRemoveButtonControls();

        $this->end_controls_section();
    }

    private function addOverlayControls(): void
    {
        $this->add_control(
            'myhome_compare_preview_overlay_heading',
            [
                'label' => esc_html__('Overlay', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'myhome_compare_preview_overlay_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__overlay' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_responsive_control(
            'myhome_compare_preview_overlay_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__overlay' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_overlay_shadow_heading',
            [
                'label' => esc_html__('Shadow', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'myhome_compare_preview_overlay_shadow',
            [
                'label' => esc_html__('Box Shadow', 'myhome-core'),
                'type' => Controls_Manager::BOX_SHADOW,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__overlay' => 'box-shadow: {{HORIZONTAL}}px {{VERTICAL}}px {{BLUR}}px {{SPREAD}}px {{COLOR}};'
                ],
            ]
        );
    }

    private function addTitleControls(): void
    {
        $this->add_control(
            'myhome_compare_preview_title_heading',
            [
                'label' => esc_html__('Title Label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'myhome_compare_preview_title_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__title-label' => 'color: {{VALUE}};'
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'myhome_compare_preview_title_typography',
                'selector' => '{{WRAPPER}} .myhome-compare-preview__title-label',
            ]
        );
    }

    private function addCountControls(): void
    {
        $this->add_control(
            'myhome_compare_preview_count_heading',
            [
                'label' => esc_html__('Count', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'myhome_compare_preview_count_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__title-count' => 'background-color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_count_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__title-count' => 'color: {{VALUE}};'
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'myhome_compare_preview_count_typography',
                'selector' => '{{WRAPPER}} .myhome-compare-preview__title-count',
            ]
        );

        $this->add_responsive_control(
            'myhome_compare_preview_count_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__title-count' => 'border-radius: {{SIZE}}{{UNIT}};'
                ],
            ]
        );
    }

    private function addActionsControls(): void
    {
        $this->add_control(
            'myhome_compare_preview_actions_heading',
            [
                'label' => esc_html__('Actions', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'myhome_compare_preview_actions_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 60,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__actions' => 'gap: {{SIZE}}{{UNIT}};'
                ],
            ]
        );
    }

    private function addCompareButtonControls(): void
    {
        $this->add_control(
            'myhome_compare_preview_compare_button_heading',
            [
                'label' => esc_html__('Compare Button', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'myhome_compare_preview_compare_button_typography',
                'selector' => '{{WRAPPER}} .myhome-compare-preview__badge',
            ]
        );

        $this->start_controls_tabs('myhome_compare_preview_compare_button_tabs');

        $this->start_controls_tab(
            'myhome_compare_preview_compare_button_tab_normal',
            ['label' => esc_html__('Normal', 'myhome-core')]
        );

        $this->add_control(
            'myhome_compare_preview_compare_button_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__badge' => 'color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_compare_button_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__badge' => 'background-color: {{VALUE}};'
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'myhome_compare_preview_compare_button_tab_hover',
            ['label' => esc_html__('Hover', 'myhome-core')]
        );

        $this->add_control(
            'myhome_compare_preview_compare_button_color_hover',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__badge:hover' => 'color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_compare_button_background_hover',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__badge:hover' => 'background-color: {{VALUE}};'
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function addCloseButtonControls(): void
    {
        $this->add_control(
            'myhome_compare_preview_close_button_heading',
            [
                'label' => esc_html__('Close Button', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('myhome_compare_preview_close_button_tabs');

        $this->start_controls_tab(
            'myhome_compare_preview_close_button_tab_normal',
            ['label' => esc_html__('Normal', 'myhome-core')]
        );

        $this->add_control(
            'myhome_compare_preview_close_button_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__close-button' => 'color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_close_button_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__close-button' => 'background-color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_close_button_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__close-button' => 'border-color: {{VALUE}};'
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'myhome_compare_preview_close_button_tab_hover',
            ['label' => esc_html__('Hover', 'myhome-core')]
        );

        $this->add_control(
            'myhome_compare_preview_close_button_color_hover',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__close-button:hover' => 'color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_close_button_background_hover',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__close-button:hover' => 'background-color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_close_button_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview__close-button:hover' => 'border-color: {{VALUE}};'
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function addCardsControls(): void
    {
        $this->add_control(
            'myhome_compare_preview_cards_heading',
            [
                'label' => esc_html__('Cards', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'myhome_compare_preview_cards_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 60,
                    ],
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_cards_shadow_heading',
            [
                'label' => esc_html__('Shadow', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'myhome_compare_preview_cards_shadow',
            [
                'label' => esc_html__('Box Shadow', 'myhome-core'),
                'type' => Controls_Manager::BOX_SHADOW,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card' => 'box-shadow: {{HORIZONTAL}}px {{VERTICAL}}px {{BLUR}}px {{SPREAD}}px {{COLOR}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_cards_border_heading',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'myhome_compare_preview_cards_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card' => 'border-color: {{VALUE}};'
                ],
            ]
        );
    }

    private function addRemoveButtonControls(): void
    {
        $this->add_control(
            'myhome_compare_preview_remove_button_heading',
            [
                'label' => esc_html__('Remove Button', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'myhome_compare_preview_remove_button_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card__remove' => 'width: {{SIZE}}{{UNIT}};'
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_compare_preview_remove_button_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card__remove' => 'height: {{SIZE}}{{UNIT}};'
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_compare_preview_remove_button_icon_size',
            [
                'label' => esc_html__('Icon Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 60,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card__remove svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};'
                ],
            ]
        );

        $this->start_controls_tabs('myhome_compare_preview_remove_button_tabs');

        $this->start_controls_tab(
            'myhome_compare_preview_remove_button_tab_normal',
            ['label' => esc_html__('Normal', 'myhome-core')]
        );

        $this->add_control(
            'myhome_compare_preview_remove_button_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card__remove' => 'background-color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_remove_button_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card__remove' => 'border-color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_remove_button_icon_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card__remove svg path' => 'fill: {{VALUE}};'
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'myhome_compare_preview_remove_button_tab_hover',
            ['label' => esc_html__('Hover', 'myhome-core')]
        );

        $this->add_control(
            'myhome_compare_preview_remove_button_background_hover',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card__remove:hover' => 'background-color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_remove_button_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card__remove:hover' => 'border-color: {{VALUE}};'
                ],
            ]
        );

        $this->add_control(
            'myhome_compare_preview_remove_button_icon_color_hover',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-preview-card__remove:hover svg path' => 'fill: {{VALUE}};'
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }
}
