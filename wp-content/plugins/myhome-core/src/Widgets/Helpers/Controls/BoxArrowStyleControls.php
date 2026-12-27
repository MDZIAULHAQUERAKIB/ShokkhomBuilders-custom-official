<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait BoxArrowStyleControls
{
    use Control;

    private function addBoxArrowStyleControls():void
    {
        $this->add_control(
            'arrows_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow path' => 'fill: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'arrows_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'arrows_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'border-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'arrows_border_width',
            [
                'label' => esc_html__('Border Width (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'box-sizing: border-box; border-style: solid; border-width: {{VALUE}}px;'
                ]
            ]
        );
    }

    protected function addBoxArrowStyleSection(): void
    {
        $this->startStyleControlsSection('box_arrow_style', esc_html__('Navigation', 'myhome-core'));

        $this->addBoxArrowStyleControls();

        $this->endControlsSection();
    }

}
