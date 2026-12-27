<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\FlexAlignmentControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextAlignControl;

class DynamicTitleWidget extends BaseGeneralWidget
{
    use FlexAlignmentControl;
    use TextAlignControl;

    public function getKey(): string
    {
        return 'dynamic_title';
    }

    public function getName(): string
    {
        return esc_html__('Dynamic Title', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->add_control(
            'color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-dynamic-title' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .myhome-dynamic-title',
            ]
        );

        $this->addTextAlignControl('.myhome-dynamic-title');

        $this->endControlsSection();
    }
}