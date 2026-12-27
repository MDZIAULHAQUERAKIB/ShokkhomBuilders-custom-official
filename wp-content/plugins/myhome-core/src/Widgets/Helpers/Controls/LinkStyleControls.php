<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait LinkStyleControls
{
    use Control;

    protected function addLinkStyleControls(string $selector): void
    {
        $this->start_controls_tabs('link_style_style');

        $this->start_controls_tab('link_style_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . '' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} ' . $selector . '',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('link_style_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ':hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'hover_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} ' . $selector . ':hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }
}