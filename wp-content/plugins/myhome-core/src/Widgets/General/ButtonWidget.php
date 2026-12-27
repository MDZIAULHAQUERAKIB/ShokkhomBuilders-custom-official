<?php


namespace Tangibledesign\MyHome\Widgets\General;


use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Tangibledesign\Framework\Widgets\General\BaseButtonWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\FlexAlignmentControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\IconControl;

class ButtonWidget extends BaseButtonWidget
{
    use FlexAlignmentControl;
    use IconControl;

    public function getKey(): string
    {
        return 'button';
    }

    public function getName(): string
    {
        return esc_html__('Button', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addButtonTextControl();

        $this->addButtonDestinationControl();

        $this->addButtonTypeControl();

        $this->addIconControl();

        $this->addFlexAlignmentControl('.myhome-button-wrapper');

        $this->endControlsSection();

        $this->addButtonStyleSection();
    }

    private function addButtonTypeControl(): void
    {
        $this->add_control(
            'button_type',
            [
                'label' => esc_html__('Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'primary_1' => esc_html__('Primary 1', 'myhome-core'),
                    'primary_2' => esc_html__('Primary 2', 'myhome-core'),
                ],
                'default' => 'primary_1',
            ]
        );
    }

    public function getButtonType(): string
    {
        $buttonType = $this->get_settings_for_display('button_type');

        if (empty($buttonType) || !in_array($buttonType, [
                'primary_1',
                'primary_2',
            ], true)) {
            return 'primary_1';
        }

        return $buttonType;
    }

    public function isPrimary1Type(): bool
    {
        return $this->getButtonType() === 'primary_1';
    }

    public function isPrimary2Type(): bool
    {
        return $this->getButtonType() === 'primary_2';
    }

    private function addButtonStyleSection(): void
    {
        $this->startStyleControlsSection('button_style', esc_html__('Button Style', 'myhome-core'));

        $this->start_controls_tabs('button_style_tabs');

        // Normal state tab
        $this->start_controls_tab(
            'button_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'button_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-button' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-button svg path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .myhome-button svg rect' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'button_border',
                'selector' => '{{WRAPPER}} .myhome-button',
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        // Hover state tab
        $this->start_controls_tab(
            'button_hover',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'button_hover_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-button:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-button:hover svg path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .myhome-button:hover svg rect' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'button_hover_border',
                'selector' => '{{WRAPPER}} .myhome-button:hover',
            ]
        );

        $this->add_control(
            'button_hover_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Removed overlay opacity control as .myhome-button no longer uses a :before overlay

        $this->end_controls_tab();

        $this->end_controls_tabs();
        // Responsive min-width control
        $this->add_responsive_control(
            'button_min_width',
            [
                'label' => esc_html__('Min Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 800,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-button' => 'min-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }
}
