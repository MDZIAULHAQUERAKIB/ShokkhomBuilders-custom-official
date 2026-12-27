<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\General\BaseContactFormWidget;
use Tangibledesign\MyHome\Traits\Widgets\FormFieldStyleControlsTrait;

class ContactFormWidget extends BaseContactFormWidget
{
    use FormFieldStyleControlsTrait;

    protected function register_controls(): void
    {
        $this->addGeneralContentSection();

        $this->addLabelStyleSection();

        // Style controls for labels of individual fields inside the form
        $this->addFieldLabelStyleSection();

        $this->addFieldsStyleSection();

        $this->addFormFieldStyleSection();

        $this->addFormDropdownStyleSection();

        $this->addButtonStyleSection();
    }

    private function addFieldsStyleSection(): void
    {
        $this->startStyleControlsSection('fields_style', esc_html__('Fields', 'myhome-core'));

        $this->add_responsive_control(
            'fields_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    // Vertical spacing between form rows/content blocks
                    '{{WRAPPER}} .myhome-contact-form-widget__form' => 'gap: {{SIZE}}{{UNIT}};',
                    // Grid gap for custom CF7 markup using our helper classes
                    '{{WRAPPER}} .myhome-contact-form-widget__form .myhome-contact-form-widget__row' => 'gap: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-contact-form-widget__form .form-row' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addFormFieldStyleSection(): void
    {
        $this->startStyleControlsSection('form_field_style', esc_html__('Form Field', 'myhome-core'));

        $this->formFieldStyleControls('.myhome-contact-form-widget__form');

        $this->endControlsSection();
    }

    private function addFormDropdownStyleSection(): void
    {
        $this->startStyleControlsSection('form_dropdown_style', esc_html__('Form Dropdown', 'myhome-core'));

        $this->formFieldDropdownStyleControls('.myhome-contact-form-widget__form');

        $this->endControlsSection();
    }

    private function addGeneralContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addLabelControl();

        $this->addContactFormControl();

        $this->endControlsSection();
    }

    private function addLabelStyleSection(): void
    {
        $this->startStyleControlsSection('label_style', esc_html__('Label', 'myhome-core'));

        $this->add_control(
            'label_color',
            [
                'label' => esc_html__('Label color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form-widget__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-form-widget__label',
            ]
        );

        $this->add_responsive_control(
            'label_alignment',
            [
                'label' => esc_html__('Alignment', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'myhome-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'myhome-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'myhome-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form-widget__label' => 'text-align: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'label_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form-widget__label' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'label_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form-widget__label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'label_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form-widget__label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->endControlsSection();
    }

    private function addFieldLabelStyleSection(): void
    {
        $this->startStyleControlsSection('field_label_style', esc_html__('Form Field Label', 'myhome-core'));

        $this->add_control(
            'field_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form-widget__form label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'field_label_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-form-widget__form label',
            ]
        );

        $this->add_responsive_control(
            'field_label_alignment',
            [
                'label' => esc_html__('Alignment', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [ 'title' => esc_html__('Left', 'myhome-core'), 'icon' => 'eicon-text-align-left' ],
                    'center' => [ 'title' => esc_html__('Center', 'myhome-core'), 'icon' => 'eicon-text-align-center' ],
                    'right' => [ 'title' => esc_html__('Right', 'myhome-core'), 'icon' => 'eicon-text-align-right' ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form-widget__form label' => 'text-align: {{VALUE}};',
                ]
            ]
        );

        // Spacing between label text and its control
        $this->add_responsive_control(
            'field_label_control_spacing',
            [
                'label' => esc_html__('Control Spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form-widget__form label input, {{WRAPPER}} .myhome-contact-form-widget__form label textarea, {{WRAPPER}} .myhome-contact-form-widget__form label select' => 'margin-top: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->endControlsSection();
    }

    private function addLabelControl(): void
    {
        $this->add_control(
            'label',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );
    }

    public function getLabel(): string
    {
        return (string)$this->get_settings_for_display('label');
    }

    private function addButtonStyleSection(): void
    {
        $this->startStyleControlsSection('button_style', esc_html__('Button', 'myhome-core'));

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .wpcf7-submit, {{WRAPPER}} .myhome-contact-form__button .myhome-button',
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_height',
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
                    '{{WRAPPER}} .wpcf7-submit' => 'height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button' => 'height: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->start_controls_tabs('button_style_tabs');

        $this->start_controls_tab(
            'normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'button_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-submit' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button' => 'color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->add_control(
            'button_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-submit' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button' => 'background-color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'hover',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'button_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-submit:hover' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button:hover' => 'color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->add_control(
            'button_hover_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-submit:hover' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button:hover' => 'background-color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }
}
