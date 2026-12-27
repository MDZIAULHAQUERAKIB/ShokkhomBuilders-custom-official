<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait BlogWidgetStyleControls
{
    use Control;

    protected function addBlogWidgetStyleControls(): void
    {
        $this->add_control(
            'blog_widget_label_heading',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'blog_widget_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-widget__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'blog_widget_label_typography',
                'selector' => '{{WRAPPER}} .myhome-sidebar-widget__label',
            ]
        );
    }

}