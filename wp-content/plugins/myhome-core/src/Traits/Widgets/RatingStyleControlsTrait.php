<?php

namespace Tangibledesign\MyHome\Traits\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait RatingStyleControlsTrait
{
    use Control;

    protected function addRatingStyleSection(): void
    {
        $this->startStyleControlsSection('rating_style', esc_html__('Rating', 'myhome-core'));

        $this->addRatingStyleControls();

        $this->endControlsSection();
    }

    protected function addRatingStyleControls(): void
    {
        $this->add_control(
            'rating_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-rating__rating' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'rating_typography',
                'selector' => '{{WRAPPER}} .myhome-rating__rating',
            ]
        );
    }

    protected function addStarsStyleSection(): void
    {
        $this->startStyleControlsSection('rating_stars_style', esc_html__('Stars', 'myhome-core'));

        $this->addStarsStyleControls();

        $this->endControlsSection();
    }

    protected function addStarsStyleControls(): void
    {
        $this->start_controls_tabs('rating_stars_tabs');

        $this->start_controls_tab(
            'rating_stars_normal_tab',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'rating_stars_normal_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-rating__star:not(.myhome-rating__star--active) path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'rating_stars_active_tab',
            [
                'label' => esc_html__('Active', 'myhome-core'),
            ]
        );

        $this->add_control(
            'rating_stars_active_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-rating__star--active path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    protected function addRatingCountStyleSection(): void
    {
        $this->startStyleControlsSection('rating_count_style', esc_html__('Count', 'myhome-core'));

        $this->addRatingCountStyleControls();

        $this->endControlsSection();
    }

    protected function addRatingCountStyleControls(): void
    {
        $this->start_controls_tabs('rating_count_tabs');

        $this->start_controls_tab(
            'rating_count_normal_tab',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'rating_count_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-rating__count' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'rating_count_typography',
                'selector' => '{{WRAPPER}} .myhome-rating__count',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'rating_count_hover_tab',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'rating_count_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-rating__count--clickable:hover' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'rating_count_hover_typography',
                'selector' => '{{WRAPPER}} .myhome-rating__count--clickable:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    protected function addAllRatingStyleControls(): void
    {
        $this->add_control(
            'rating_style_heading',
            [
                'label' => esc_html__('Rating', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->addRatingStyleControls();

        $this->add_control(
            'stars_style_heading',
            [
                'label' => esc_html__('Stars', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->addStarsStyleControls();

        $this->add_control(
            'rating_count_style_heading',
            [
                'label' => esc_html__('Count', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->addRatingCountStyleControls();
    }
}