<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait FieldStyleSection
{
    use Control;

    protected function addFieldStyleSection(string $selector = ''): void
    {
        $this->startStyleControlsSection('form_field_style', esc_html__('Form field', 'myhome-core'));

        $this->add_control(
            'form_input_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-input' => 'color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input input' => 'color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input input:placeholder' => 'color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select' => 'color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__placeholder' => 'color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option' => 'color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input' => 'color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input input' => 'color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input__option' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-input' => 'background: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input input' => 'background: {{VALUE}} !important;',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input__clear' => 'background: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select' => 'background: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__arrow' => 'background: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__clear' => 'background: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input' => 'background: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input input' => 'background: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input__placeholder' => 'background: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input__clear' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_dropdown_bg',
            [
                'label' => esc_html__('Dropdown background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__dropdown' => 'background: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input__dropdown' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_border_heading',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'form_input_border_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-input' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input input' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input__clear path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__arrow path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__clear path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input__clear path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_border_active_color',
            [
                'label' => esc_html__('Active color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-input--active' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-input--active input' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-select--active' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input--active' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_icon_heading',
            [
                'label' => esc_html__('Field icon', 'myhome-core'),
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
                    '{{WRAPPER}} ' . $selector . ' .myhome-icon' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_icon_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-icon' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_select_option_heading',
            [
                'label' => esc_html__('Dropdown option', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'form_input_match_color',
            [
                'label' => esc_html__('Match color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option--highlight-text' => 'color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input__option--highlight-text' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_highlight_color',
            [
                'label' => esc_html__('Highlight color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option:hover' => 'color:: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-autocomplete-input__option:hover' => 'color:: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_checkbox_heading',
            [
                'label' => esc_html__('Dropdown option checkbox', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'form_input_checkbox_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__checkbox path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-checkbox path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_checkbox_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__checkbox' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-checkbox' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_checkbox_active_bg',
            [
                'label' => esc_html__('Active background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__option--active .myhome-select__checkbox' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-checkbox--checked' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_checkbox_border',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__checkbox' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} ' . $selector . ' .myhome-checkbox' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_number_heading',
            [
                'label' => esc_html__('Number', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'form_input_number_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__count' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'form_input_number_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ' . $selector . ' .myhome-select__count' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->endControlsSection();
    }

    protected function renderCustomFieldStyles(): void
    {
        $settings = $this->get_settings_for_display();

        $variables = [
            'form_input_dropdown_bg' => [
                'attributes' => ['background', 'border-color'],
                'selectors' => ['.pac-container'],
            ],
            'form_input_color' => [
                'attributes' => ['color'],
                'selectors' => ['.pac-item', '.pac-item-query']
            ],
            'form_input_match_color' => [
                'attributes' => ['color'],
                'selectors' => ['.pac-matched'],
            ],
            'form_input_highlight_color' => [
                'attributes' => ['color'],
                'selectors' => ['.pac-item:hover .pac-item-query'],
            ]
        ];

        foreach ($variables as $var => $attributeData) {
            if (!empty($settings['__globals__'][$var])) {
                $value = 'var(--e-global-color-' . str_replace('globals/colors?id=', '', $settings['__globals__'][$var] . ')');
            } else {
                $value = $settings[$var] ?? '';
            }

            if (empty($value)) {
                continue;
            }

            add_action('wp_footer', static function () use ($attributeData, $value) {
                ?>
                <style>
                    <?php foreach ($attributeData['attributes'] as $attribute) { ?>
                    <?php foreach ($attributeData['selectors'] as $selector) { ?>
                    <?php echo esc_html($selector . ' {'.$attribute.': ' . $value) . ' !important;}'; ?>
                    <?php } ?>
                    <?php } ?>
                </style>
                <?php
            });
        }
    }

}