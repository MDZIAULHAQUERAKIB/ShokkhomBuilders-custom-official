<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;
use Tangibledesign\Framework\Widgets\Helpers\Controls\FlexAlignmentControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SimpleLabelControl;

trait HasLabelStyleSection
{
    use Control;
    use FlexAlignmentControl;
    use SimpleLabelControl;

    protected function addLabelStyleSection(): void
    {
        $this->startStyleControlsSection('label_style', esc_html__('Label', 'myhome-core'));

        $this->addLabelStyleControls('.myhome-listing-section__label', withHeading: false);

        $this->addFlexAlignmentControl('.myhome-listing-section__label');

        $this->add_responsive_control(
            'label_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-section__label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'label_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-section__label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'label_border_heading',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'label_border_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-section__label' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'label_border_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-section__label' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'label_border_style',
            [
                'label' => esc_html__('Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => esc_html__('None', 'myhome-core'),
                    'solid' => esc_html__('Solid', 'myhome-core'),
                    'dashed' => esc_html__('Dashed', 'myhome-core'),
                    'dotted' => esc_html__('Dotted', 'myhome-core'),
                    'double' => esc_html__('Double', 'myhome-core'),
                    'groove' => esc_html__('Groove', 'myhome-core'),
                    'ridge' => esc_html__('Ridge', 'myhome-core'),
                    'inset' => esc_html__('Inset', 'myhome-core'),
                    'outset' => esc_html__('Outset', 'myhome-core'),
                ],
                'default' => 'solid',
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-section__label' => 'border-style: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'label_border_radius',
            [
                'label' => esc_html__('Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-section__label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }
}