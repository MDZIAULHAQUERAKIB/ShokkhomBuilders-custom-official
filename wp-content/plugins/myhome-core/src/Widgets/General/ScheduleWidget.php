<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\ScheduleControls;

class ScheduleWidget extends BaseGeneralWidget
{
    use ScheduleControls;

    public function getKey(): string
    {
        return 'schedule';
    }

    public function getName(): string
    {
        return tdf_admin_string('schedule');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();
        $this->addLayoutSection();
        $this->addCardStyleSection();
        $this->addFeaturedCardStyleSection();
        $this->addLabelStyleSection();
        $this->addHoursStyleSection();
        $this->addDescriptionStyleSection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addScheduleControl();

        $this->endControlsSection();
    }

    private function addLayoutSection(): void
    {
        $this->startContentControlsSection('layout', esc_html__('Layout', 'myhome-core'));

        $this->add_responsive_control(
            'columns',
            [
                'label' => esc_html__('Columns', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'default' => '4',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ],
            ]
        );

        $this->add_responsive_control(
            'gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addCardStyleSection(): void
    {
        $this->startStyleControlsSection('card_style', esc_html__('Card', 'myhome-core'));

        $this->add_control(
            'card_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card:not(.myhome-schedule-widget__card--featured)' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'selector' => '{{WRAPPER}} .myhome-schedule-widget__card:not(.myhome-schedule-widget__card--featured)',
            ]
        );

        $this->add_responsive_control(
            'card_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_shadow',
                'selector' => '{{WRAPPER}} .myhome-schedule-widget__card:not(.myhome-schedule-widget__card--featured)',
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],                
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'card_text_align',
            [
                'label' => esc_html__('Text Align', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'myhome-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'myhome-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'myhome-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->start_controls_tabs('card_hover_tabs');

        $this->start_controls_tab(
            'card_normal_tab',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'card_hover_tab',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'card_hover_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card:not(.myhome-schedule-widget__card--featured):hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_hover_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card:not(.myhome-schedule-widget__card--featured):hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_hover_shadow',
                'selector' => '{{WRAPPER}} .myhome-schedule-widget__card:not(.myhome-schedule-widget__card--featured):hover',
            ]
        );

        $this->add_control(
            'card_hover_transform',
            [
                'label' => esc_html__('Transform', 'myhome-core'),
                'type' => Controls_Manager::TEXT,                
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card:hover' => 'transform: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    private function addFeaturedCardStyleSection(): void
    {
        $this->startStyleControlsSection('featured_card_style', esc_html__('Featured Card', 'myhome-core'));

        $this->add_control(
            'featured_card_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2B4C7E',
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card--featured' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'featured_card_border',
                'selector' => '{{WRAPPER}} .myhome-schedule-widget__card--featured',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'featured_card_shadow',
                'selector' => '{{WRAPPER}} .myhome-schedule-widget__card--featured',
            ]
        );

        $this->add_control(
            'featured_label_color',
            [
                'label' => esc_html__('Label Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card--featured .myhome-schedule-widget__label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'featured_hours_color',
            [
                'label' => esc_html__('Hours Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFA726',
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card--featured .myhome-schedule-widget__hours' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'featured_description_color',
            [
                'label' => esc_html__('Description Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card--featured .myhome-schedule-widget__description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'featured_hover_heading',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'featured_card_hover_background',
            [
                'label' => esc_html__('Hover Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card--featured:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'featured_card_hover_shadow',
                'selector' => '{{WRAPPER}} .myhome-schedule-widget__card--featured:hover',
            ]
        );

        $this->endControlsSection();
    }

    private function addLabelStyleSection(): void
    {
        $this->startStyleControlsSection('label_style', esc_html__('Label', 'myhome-core'));

        $this->add_control(
            'label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card:not(.myhome-schedule-widget__card--featured) .myhome-schedule-widget__label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'selector' => '{{WRAPPER}} .myhome-schedule-widget__label',
            ]
        );

        $this->add_responsive_control(
            'label_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],                
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addHoursStyleSection(): void
    {
        $this->startStyleControlsSection('hours_style', esc_html__('Hours', 'myhome-core'));

        $this->add_control(
            'hours_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card:not(.myhome-schedule-widget__card--featured) .myhome-schedule-widget__hours' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'hours_typography',
                'selector' => '{{WRAPPER}} .myhome-schedule-widget__hours',
            ]
        );

        $this->add_responsive_control(
            'hours_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],                
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__hours' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addDescriptionStyleSection(): void
    {
        $this->startStyleControlsSection('description_style', esc_html__('Description', 'myhome-core'));

        $this->add_control(
            'description_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__card:not(.myhome-schedule-widget__card--featured) .myhome-schedule-widget__description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'selector' => '{{WRAPPER}} .myhome-schedule-widget__description',
            ]
        );

        $this->add_responsive_control(
            'description_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],                
                'selectors' => [
                    '{{WRAPPER}} .myhome-schedule-widget__description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }
}