<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasLabelStyleSection;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasResponsiveBackgroundSection;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\ListingAttributesControl;

class ListingFeaturesWidget extends BaseModelSingleWidget
{
    use ListingAttributesControl;
    use HasLabelStyleSection;
    use HasResponsiveBackgroundSection;

    public function getKey(): string
    {
        return 'listing_features';
    }

    public function getName(): string
    {
        return esc_html__('Listing Features', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addLabelStyleSection();

        $this->addFeaturesStyleSection();

        $this->addFeatureStyleSection();

        $this->addResponsiveBackgroundSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addLabelControl();

        $this->addFieldsControl();

        $this->endControlsSection();
    }

    private function addFeaturesStyleSection(): void
    {
        $this->startStyleControlsSection('features_style', esc_html__('Features', 'myhome-core'));

        $this->add_responsive_control(
            'grid_cols',
            [
                'label' => esc_html__('Columns', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'repeat(1, minmax(0, 1fr))' => 1,
                    'repeat(2, minmax(0, 1fr))' => 2,
                    'repeat(3, minmax(0, 1fr))' => 3,
                    'repeat(4, minmax(0, 1fr))' => 4,
                ],
                'default' => 'repeat(2, minmax(0, 1fr))',
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-features' => 'grid-template-columns: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'grid_col_gap',
            [
                'label' => esc_html__('Columns Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-features' => 'grid-column-gap: {{VALUE}}px;',
                ]
            ]
        );

        $this->add_responsive_control(
            'grid_row_gap',
            [
                'label' => esc_html__('Rows Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-features' => 'grid-row-gap: {{VALUE}}px;',
                ]
            ]
        );

        $this->endControlsSection();
    }

    private function addFeatureStyleSection(): void
    {
        $this->startStyleControlsSection('feature_style', esc_html__('Feature', 'myhome-core'));

        $this->add_control(
            'icon_container',
            [
                'label' => esc_html__('Icon Container', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'icon_container_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-feature__icon' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'icon_container_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-feature__icon' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_container_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-feature__icon' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_container_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-feature__icon' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_label',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-feature__icon path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-feature__icon i' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-feature__icon path' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-listing-feature__icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'feature_label',
            [
                'label' => esc_html__('Feature', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'feature_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-feature__value' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'feature_typo',
                'selector' => '{{WRAPPER}} .myhome-listing-feature__value',
            ]
        );

        $this->add_control(
            'text_before_heading',
            [
                'label' => esc_html__('Text Before', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'text_before_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-feature__text-before' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'text_before_typo',
                'selector' => '{{WRAPPER}} .myhome-listing-feature__text-before',
            ]
        );

        $this->add_control(
            'text_after_heading',
            [
                'label' => esc_html__('Text After', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'text_after_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-feature__text-after' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'text_after_typo',
                'selector' => '{{WRAPPER}} .myhome-listing-feature__text-after',
            ]
        );

        $this->endControlsSection();
    }
}