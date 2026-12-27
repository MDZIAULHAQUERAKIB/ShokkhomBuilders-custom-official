<?php

namespace Tangibledesign\MyHome\Traits\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait FormFieldStyleControlsTrait
{
    use Control;

    public function formFieldStyleControls(string $selector = ''): void
    {
        $this->add_control(
            'form_input_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-input' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input input' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input input::placeholder' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__placeholder' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-textarea textarea' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-textarea textarea::placeholder' => 'color: {{VALUE}} !important;',
                    // CF7/native fields fallback
                    '{{WRAPPER}} ' . $selector . ' input[type="text"]' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="email"]' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="tel"]' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' textarea' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' select' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="text"]::placeholder' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="email"]::placeholder' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="tel"]::placeholder' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' textarea::placeholder' => 'color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'form_input_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '
                    {{WRAPPER}} ' . $selector . ' .myhome-input input, 
                    {{WRAPPER}} ' . $selector . ' .myhome-input input::placeholder,
                    {{WRAPPER}} ' . $selector . ' .myhome-select,
                    {{WRAPPER}} ' . $selector . ' .myhome-select__placeholder,
                    {{WRAPPER}} ' . $selector . ' .myhome-textarea textarea,
                    {{WRAPPER}} ' . $selector . ' .myhome-textarea textarea::placeholder,
                    {{WRAPPER}} ' . $selector . ' input[type="text"],
                    {{WRAPPER}} ' . $selector . ' input[type="text"]::placeholder,
                    {{WRAPPER}} ' . $selector . ' input[type="email"],
                    {{WRAPPER}} ' . $selector . ' input[type="email"]::placeholder,
                    {{WRAPPER}} ' . $selector . ' input[type="tel"],
                    {{WRAPPER}} ' . $selector . ' input[type="tel"]::placeholder,
                    {{WRAPPER}} ' . $selector . ' textarea,
                    {{WRAPPER}} ' . $selector . ' textarea::placeholder,
                    {{WRAPPER}} ' . $selector . ' select',
            ]
        );

        // Placeholder Font Size (force with !important to beat CF7/base styles)
        $this->add_responsive_control(
            'form_placeholder_font_size_force',
            [
                'label' => esc_html__('Placeholder Font Size (Force)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' input[type="text"]::placeholder' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="email"]::placeholder' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="tel"]::placeholder' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} ' . $selector . ' textarea::placeholder' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ]
            ]
        );

        $this->add_control(
            'form_input_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-input' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input input' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input__clear' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__arrow' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__clear' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-textarea textarea' => 'background-color: {{VALUE}} !important;',
                    // CF7/native fields fallback
                    '{{WRAPPER}} ' . $selector . ' input[type="text"]' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="email"]' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="tel"]' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' textarea' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' select' => 'background-color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->add_control(
            'form_input_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-input' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input input' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input__clear path' => 'fill: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__arrow path' => 'fill: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__clear path' => 'fill: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-textarea textarea' => 'border-color: {{VALUE}} !important;',
                    // CF7/native fields fallback
                    '{{WRAPPER}} ' . $selector . ' input[type="text"]' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="email"]' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' input[type="tel"]' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' textarea' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' select' => 'border-color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->add_control(
            'form_input_icon_heading',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'form_input_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-icon path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-icon i' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'form_input_icon_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-icon svg' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'form_input_icon_spacing',
            [
                'label' => esc_html__('Spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-input--with-icon input' => 'padding-left: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select--with-icon' => 'padding-left: {{SIZE}}{{UNIT}} !important;',
                ]
            ]
        );
    }

    private function formFieldDropdownStyleControls(string $selector = ''): void
    {
        $this->add_control(
            'form_input_dropdown_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__dropdown' => 'background-color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->add_responsive_control(
            'form_input_dropdown_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__dropdown' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ]
            ]
        );

        $this->add_control(
            'form_input_select_option_heading',
            [
                'label' => esc_html__('Option', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'form_input_select_option_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->start_controls_tabs('form_input_select_option_tabs');

        $this->start_controls_tab('form_input_select_option_normal_tab', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'form_input_select_option_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_select_option_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'form_input_select_option_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} ' . $selector . ' .myhome-select__option',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('form_input_select_option_hover_tab', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'form_input_select_option_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option:hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_select_option_hover_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option:hover' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'form_input_select_option_hover_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} ' . $selector . ' .myhome-select__option:hover',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('form_input_select_option_selected_tab', ['label' => esc_html__('Active', 'myhome-core')]);

        $this->add_control(
            'form_input_select_option_selected_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option--active' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_select_option_selected_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option--active' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'form_input_select_option_selected_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} ' . $selector . ' .myhome-select__option--active',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function formCheckboxStyleControls(string $selector): void
    {
        $this->add_responsive_control(
            'form_checkbox_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-checkbox' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->start_controls_tabs('form_checkbox_tabs');

        $this->start_controls_tab('form_checkbox_normal_tab', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'form_checkbox_color',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-checkbox:not(' . $selector . ' .myhome-checkbox--checked)' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_checkbox_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-checkbox:not(' . $selector . ' .myhome-checkbox--checked)' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('form_checkbox_checked_tab', ['label' => esc_html__('Checked', 'myhome-core')]);

        $this->add_control(
            'form_checkbox_checked_color',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-checkbox--checked' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_checkbox_checked_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-checkbox--checked' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }
}
