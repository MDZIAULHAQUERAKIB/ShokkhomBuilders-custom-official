<?php

namespace Tangibledesign\MyHome\Traits\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\ButtonTypeControl;

trait ReviewsStyleControlsTrait
{
    use Control;
    use ButtonTypeControl;

    protected function addReviewsBaseListStyleSection(): void
    {
        $this->startStyleControlsSection('reviews_base_list_style', esc_html__('Reviews Base List', 'myhome-core'));

        $this->add_control(
            'review_base_list_top_bg',
            [
                'label' => esc_html__('Top Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__top' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_base_list_bg',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_base_list_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'review_base_list_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'review_base_list_separator_color',
            [
                'label' => esc_html__('Separator Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review::after' => 'border-bottom-color: {{VALUE}}',
                    '{{WRAPPER}} .myhome-reviews__top::after' => 'background-color: {{VALUE}}',
                    '{{WRAPPER}} .myhome-reviews__button-wrapper' => 'border-top-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_base_list_spacing_heading',
            [
                'label' => esc_html__('Spacing', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'review_base_list_top_padding',
            [
                'label' => esc_html__('Top Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__top' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-reviews' => '--mh-reviews-top-separator-left: {{LEFT}}{{UNIT}}; --mh-reviews-top-separator-right: {{RIGHT}}{{UNIT}};',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-reviews__top' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-reviews' => '--mh-reviews-top-separator-left: {{LEFT}}{{UNIT}}; --mh-reviews-top-separator-right: {{RIGHT}}{{UNIT}};',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-reviews__top' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-reviews' => '--mh-reviews-top-separator-left: {{LEFT}}{{UNIT}}; --mh-reviews-top-separator-right: {{RIGHT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'review_base_list_button_wrapper_padding',
            [
                'label' => esc_html__('Button Wrapper Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__button-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-reviews__button-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-reviews__button-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_control(
            'review_base_list_label_heading',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_base_list_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_base_list_label_typography',
                'selector' => '{{WRAPPER}} .myhome-reviews__title',
            ]
        );

        $this->add_control(
            'review_base_list_count_heading',
            [
                'label' => esc_html__('Reviews Number', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_base_list_count_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__count' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_base_list_count_bg',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__count' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_base_list_count_typography',
                'selector' => '{{WRAPPER}} .myhome-reviews__count',
            ]
        );

        $this->add_control(
            'review_base_list_rating_heading',
            [
                'label' => esc_html__('Rating', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_base_list_rating_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__top .myhome-rating__rating' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_base_list_rating_typography',
                'selector' => '{{WRAPPER}} .myhome-reviews__top .myhome-rating__rating',
            ]
        );

        $this->add_control(
            'review_base_list_star_heading',
            [
                'label' => esc_html__('Star', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'review_base_list_star_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 80,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__top .myhome-rating' => '--mh-rating-star-width: {{SIZE}}{{UNIT}}; --mh-rating-star-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('review_base_list_star_tabs');

        $this->start_controls_tab(
            'review_base_list_star_normal_tab',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_base_list_star_normal_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__top .myhome-rating__star:not(.myhome-rating__star--active) path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_base_list_star_normal_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__top .myhome-rating__star:not(.myhome-rating__star--active) path' => 'stroke: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'review_base_list_star_active_tab',
            [
                'label' => esc_html__('Active', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_base_list_star_active_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__top .myhome-rating__star--active path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_base_list_star_active_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__top .myhome-rating__star--active path' => 'stroke: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'review_base_list_button_heading',
            [
                'label' => esc_html__('Button', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_base_list_button_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__button' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_base_list_button_bg',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__button' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_base_list_button_typography',
                'selector' => '{{WRAPPER}} .myhome-reviews__button',
            ]
        );

        $this->add_control(
            'review_base_list_button_count_heading',
            [
                'label' => esc_html__('Button Reviews Number', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_base_list_button_count_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__button span' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_base_list_button_count_bg',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-reviews__button span' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_base_list_button_count_typography',
                'selector' => '{{WRAPPER}} .myhome-reviews__button span',
            ]
        );

        $this->endControlsSection();
    }

    protected function addReviewStyleSection(): void
    {
        $this->startStyleControlsSection('review_style', esc_html__('Review', 'myhome-core'));

        $this->add_control(
            'review_layout_heading',
            [
                'label' => esc_html__('Layout', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'review_item_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; --mh-review-separator-left: {{LEFT}}{{UNIT}}; --mh-review-separator-right: {{RIGHT}}{{UNIT}};',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-review' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; --mh-review-separator-left: {{LEFT}}{{UNIT}}; --mh-review-separator-right: {{RIGHT}}{{UNIT}};',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-review' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; --mh-review-separator-left: {{LEFT}}{{UNIT}}; --mh-review-separator-right: {{RIGHT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'review_user_data_gap',
            [
                'label' => esc_html__('User Data Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 40,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review__user-data' => 'gap: {{SIZE}}{{UNIT}};',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-review__user-data' => 'gap: {{SIZE}}{{UNIT}};',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-review__user-data' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'review_user_name_heading',
            [
                'label' => esc_html__('User Name', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_user_name_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review__user-heading' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_user_name_typography',
                'selector' => '.myhome-review__user-heading',
            ]
        );

        $this->add_control(
            'review_user_subheading_heading',
            [
                'label' => esc_html__('User Subheading', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_user_subheading_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review__user-subheading' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_user_subheading_typography',
                'selector' => '.myhome-review__user-subheading',
            ]
        );


        $this->add_control(
            'review_star_rating_heading',
            [
                'label' => esc_html__('Star Rating', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('review_star_rating_tabs');

        $this->start_controls_tab(
            'review_star_rating_normal_tab',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_star_rating_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review__rating .myhome-rating__star:not(.myhome-rating__star--active) path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_star_rating_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review__rating .myhome-rating__star:not(.myhome-rating__star--active) path' => 'stroke: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'review_star_rating_active_tab',
            [
                'label' => esc_html__('Active', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_star_rating_active_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review__rating .myhome-rating__star--active path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_star_rating_active_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review__rating .myhome-rating__star--active path' => 'stroke: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'review_text_heading',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_text_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review__text' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_text_typography',
                'selector' => '.myhome-review__text',
            ]
        );

        $this->add_control(
            'review_thumbs_heading',
            [
                'label' => esc_html__('Thumbs', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('review_thumbs_tabs');

        $this->start_controls_tab(
            'review_thumbs_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_thumbs_normal_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb:not(.myhome-review-thumb--active)' => 'color: {{VALUE}};',
                    '.myhome-review-thumb:not(.myhome-review-thumb--active) svg path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'review_thumbs_normal_bg',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb:not(.myhome-review-thumb--active)' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'review_thumbs_normal_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb:not(.myhome-review-thumb--active)' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'review_thumbs_hover',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_thumbs_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb:not(.myhome-review-thumb--active):hover' => 'color: {{VALUE}};',
                    '.myhome-review-thumb:not(.myhome-review-thumb--active):hover svg path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'review_thumbs_hover_bg',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb:not(.myhome-review-thumb--active):hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'review_thumbs_hover_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb:not(.myhome-review-thumb--active):hover' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'review_thumb_hover_icon_heading',
            [
                'label' => esc_html__('Hover Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('review_thumb_hover_icon_tabs');

        $this->start_controls_tab(
            'review_thumb_hover_icon_up_tab',
            [
                'label' => esc_html__('Up', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_thumb_up_hover_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb:not(.myhome-review-thumb--active).myhome-review-thumb--up:hover' => 'color: {{VALUE}};',
                    '.myhome-review-thumb:not(.myhome-review-thumb--active).myhome-review-thumb--up:hover svg path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'review_thumb_up_hover_bg',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb:not(.myhome-review-thumb--active).myhome-review-thumb--up:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'review_thumb_hover_icon_down_tab',
            [
                'label' => esc_html__('Down', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_thumb_down_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb:not(.myhome-review-thumb--active).myhome-review-thumb--down:hover' => 'color: {{VALUE}};',
                    '.myhome-review-thumb:not(.myhome-review-thumb--active).myhome-review-thumb--down:hover svg path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'review_thumb_down_hover_bg',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb:not(.myhome-review-thumb--active).myhome-review-thumb--down:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'review_thumb_active_icon_heading',
            [
                'label' => esc_html__('Active Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('review_thumb_active_icon_tabs');

        $this->start_controls_tab(
            'review_thumb_up_active_icon_tab',
            [
                'label' => esc_html__('Up', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_thumb_up_active_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb--active.myhome-review-thumb--up' => 'color: {{VALUE}};',
                    '.myhome-review-thumb--active.myhome-review-thumb--up svg path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'review_thumb_up_active_icon_bg',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb--active.myhome-review-thumb--up' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'review_thumb_down_active_icon_tab',
            [
                'label' => esc_html__('Down', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_thumb_down_active_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb--active.myhome-review-thumb--down' => 'color: {{VALUE}};',
                    '.myhome-review-thumb--active.myhome-review-thumb--down svg path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'review_thumb_down_active_icon_bg',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-review-thumb--active.myhome-review-thumb--down' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    protected function addReviewFormStyleSection(): void
    {
        $this->startStyleControlsSection('review_form_style', esc_html__('Review Form', 'myhome-core'));

        $this->add_control(
            'review_form_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'review_form_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'review_form_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form' => 'border-color: {{VALUE}}',
                    '{{WRAPPER}} .myhome-review-form__top' => 'border-color: {{VALUE}}',
                    '{{WRAPPER}} .myhome-review-form__top::after' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_form_layout_heading',
            [
                'label' => esc_html__('Layout', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'review_form_top_padding',
            [
                'label' => esc_html__('Top Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__top' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-review-form__top' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-review-form__top' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'review_form_content_padding',
            [
                'label' => esc_html__('Content Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-review-form__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-review-form__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'review_form_heading_heading',
            [
                'label' => esc_html__('Heading', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_form_heading_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_form_heading_typography',
                'selector' => '{{WRAPPER}} .myhome-review-form__title',
            ]
        );

        $this->add_control(
            'review_form_star_rating_heading',
            [
                'label' => esc_html__('Star Rating', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'review_form_star_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 12,
                        'max' => 60,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__star' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'review_form_star_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__rating' => 'gap: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-review-form__star' => 'padding-right: 0;',
                    '[dir=rtl] {{WRAPPER}} .myhome-review-form__star' => 'padding-left: 0;',
                ],
            ]
        );

        $this->start_controls_tabs('review_form_star_rating_tabs');

        $this->start_controls_tab(
            'review_form_star_rating_normal_tab',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_form_star_rating_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__star:not(.myhome-review-form__star--hover, .myhome-review-form__star--active) path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_form_star_rating_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__star:not(.myhome-review-form__star--hover, .myhome-review-form__star--active) path' => 'stroke: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'review_form_star_rating_hover_tab',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_form_star_rating_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__star--hover path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_form_star_rating_hover_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__star--hover path' => 'stroke: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'review_form_star_rating_active_tab',
            [
                'label' => esc_html__('Active', 'myhome-core'),
            ]
        );

        $this->add_control(
            'review_form_star_rating_active_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__star--active path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_form_star_rating_active_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__star--active path' => 'stroke: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'review_form_user_name_heading',
            [
                'label' => esc_html__('User Name', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_form_user_name_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__user-heading' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_form_user_name_typography',
                'selector' => '{{WRAPPER}} .myhome-review-form__user-heading',
            ]
        );

        $this->add_control(
            'review_form_user_subheading_heading',
            [
                'label' => esc_html__('User Subheading', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_form_user_subheading_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__user-subheading' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_form_user_subheading_typography',
                'selector' => '{{WRAPPER}} .myhome-review-form__user-subheading',
            ]
        );

        $this->add_control(
            'review_form_image_upload_label_heading',
            [
                'label' => esc_html__('Images Upload Label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_form_image_upload_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__attachments-label' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-review-form__attachments-label path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_form_image_upload_label_typography',
                'selector' => '{{WRAPPER}} .myhome-review-form__attachments-label',
            ]
        );

        $this->add_control(
            'review_form_name_field_heading',
            [
                'label' => esc_html__('Name Field', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_form_name_field_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__name input' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-review-form__name input::placeholder' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_form_name_field_typography',
                'selector' => '{{WRAPPER}} .myhome-review-form__name input, {{WRAPPER}} .myhome-review-form__name input::placeholder',
            ]
        );

        $this->add_control(
            'review_form_name_field_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__name input' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'review_form_name_field_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__name input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'review_form_name_field_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__name input' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'review_form_textarea_heading',
            [
                'label' => esc_html__('Textarea', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'review_form_textarea_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__textarea' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-review-form__textarea::placeholder' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'review_form_textarea_typography',
                'selector' => '{{WRAPPER}} .myhome-review-form__textarea, {{WRAPPER}} .myhome-review-form__textarea::placeholder',
            ]
        );

        $this->add_control(
            'review_form_textarea_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__textarea' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'review_form_textarea_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'review_form_textarea_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__textarea' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->addButtonTypeControl();

        $this->add_responsive_control(
            'review_form_button_margin_top',
            [
                'label' => esc_html__('Button Top Margin', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__bottom' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-review-form__bottom' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-review-form__bottom' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'review_form_button_height',
            [
                'label' => esc_html__('Button Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-review-form__bottom .myhome-button' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    protected function addReviewsModalStyleSection(): void
    {
        $this->startStyleControlsSection('reviews_modal_style', esc_html__('Reviews Modal', 'myhome-core'));

        $this->add_control(
            'reviews_modal_header_background',
            [
                'label' => esc_html__('Header Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-reviews-modal__head' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'reviews_modal_filters_background',
            [
                'label' => esc_html__('Filters Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-reviews-modal__filters' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'reviews_modal_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-reviews-modal___content' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'reviews_modal_label_heading',
            [
                'label' => esc_html__('Reviews Label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'reviews_modal_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-reviews-modal__label' => 'color: {{VALUE}}',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'reviews_modal_label_typography',
                'selector' => '.myhome-reviews-modal__label',
            ]
        );

        $this->add_control(
            'reviews_modal_number_heading',
            [
                'label' => esc_html__('Reviews Number', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'reviews_modal_number_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-reviews-modal__label span' => 'color: {{VALUE}}',
                ]
            ]
        );

        $this->add_control(
            'reviews_modal_number_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-reviews-modal__label span' => 'background-color: {{VALUE}}',
                ]
            ]
        );

        $this->add_control(
            'reviews_modal_rating_heading',
            [
                'label' => esc_html__('Rating', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'reviews_modal_rating_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-reviews-modal__right .myhome-rating__rating' => 'color: {{VALUE}}',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'reviews_modal_rating_typography',
                'selector' => '.myhome-reviews-modal__right .myhome-rating__rating',
            ]
        );

        $this->add_control(
            'reviews_modal_star_heading',
            [
                'label' => esc_html__('Star Rating', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('reviews_modal_star_rating_tabs');

        $this->start_controls_tab(
            'reviews_modal_star_rating_normal_tab',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'reviews_modal_star_rating_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-reviews-modal__right .myhome-rating__star:not(.myhome-rating__star--active) path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'reviews_modal_star_rating_active_tab',
            [
                'label' => esc_html__('Active', 'myhome-core'),
            ]
        );

        $this->add_control(
            'reviews_modal_star_rating_active_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-reviews-modal__right .myhome-rating__star--active path' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'reviews_modal_filter_label_heading',
            [
                'label' => esc_html__('Filter Label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'reviews_modal_filter_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '.myhome-reviews-modal__filter-label' => 'color: {{VALUE}}',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'reviews_modal_filter_label_typography',
                'selector' => '.myhome-reviews-modal__filter-label',
            ]
        );

        $this->endControlsSection();
    }

    private function addUserAvatarPlaceholderStyleSection(): void
    {
        $this->startStyleControlsSection('user_avatar_placeholder_style', esc_html__('User Avatar Placeholder', 'myhome-core'));

        $this->add_control(
            'user_avatar_placeholder_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-image-placeholder' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'user_avatar_placeholder_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-user-image-placeholder path, {{WRAPPER}} .myhome-user-image-placeholder circle' => 'stroke: {{VALUE}}',
                ],
            ]
        );

        $this->endControlsSection();
    }
}
