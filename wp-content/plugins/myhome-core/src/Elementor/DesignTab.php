<?php

namespace Tangibledesign\MyHome\Elementor;

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;
use Elementor\Group_Control_Typography;

class DesignTab extends Tab_Base
{
    public function get_id(): string
    {
        return 'myhome-design';
    }

    public function get_title(): string
    {
        return esc_html__('Design', 'myhome-core');
    }

    public function get_group(): string
    {
        return 'theme-style';
    }

    public function get_icon(): string
    {
        return 'fas fa-paint-brush';
    }

    protected function register_tab_controls(): void
    {
        $this->start_controls_section(
            'myhome_design',
            [
                'label' => esc_html__('MyHome Design', 'myhome-core'),
                'tab' => $this->get_id(),
            ]
        );

        $this->addLinkColorControl();

        $this->addBorderRadiusControls();

        $this->addSmallHeadingControls();

        $this->addHeadingControls();

        $this->addFormControlsBackgroundControl();

        $this->addFormControlsSpacingControl();

        $this->addFormInputIconControls();

        $this->addTabsControls();

        $this->addSelectControls();

        $this->addImagePlaceholderControls();

        $this->addSpacingSystemControls();

        $this->end_controls_section();
    }

    private function addFormControlsBackgroundControl(): void
    {
        $this->add_control(
            'design_form_controls_background_heading',
            [
                'label' => esc_html__('Form Controls', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $wrapper = $this->getWrapper();

        $this->add_control(
            'design_form_controls_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $wrapper => '--e-global-myhome-form-control-background: {{VALUE}};',
                ],
            ]
        );

        $this->start_controls_tabs('design_form_controls_border_color_tabs');

        $this->start_controls_tab(
            'design_form_controls_border_color_normal_tab',
            ['label' => esc_html__('Normal', 'myhome-core')]
        );

        $this->add_control(
            'design_form_controls_normal_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $wrapper => '--e-global-myhome-form-normal-border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'design_form_controls_border_color_hover_tab',
            ['label' => esc_html__('Hover', 'myhome-core')]
        );

        $this->add_control(
            'design_form_controls_hover_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $wrapper => '--e-global-myhome-form-hover-border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'design_form_controls_border_color_focus_tab',
            ['label' => esc_html__('Focus', 'myhome-core')]
        );

        $this->add_control(
            'design_form_controls_focus_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $wrapper => '--e-global-myhome-form-focus-border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'design_form_controls_border_color_active_tab',
            ['label' => esc_html__('Active', 'myhome-core')]
        );

        $this->add_control(
            'design_form_controls_active_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $wrapper => '--e-global-myhome-form-active-border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function addFormControlsSpacingControl(): void
    {
        $wrapper = $this->getWrapper();

        $this->add_responsive_control(
            'design_form_controls_horizontal_padding',
            [
                'label' => esc_html__('Horizontal Padding', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 40,
                    ],
                ],
                'selectors' => [
                    $wrapper => '--e-global-myhome-form-control-padding-x: {{SIZE}}{{UNIT}};',

                    // Elementor Contact Form widget native fields fallback.
                    $wrapper . ' .myhome-contact-form-widget__form input[type="text"]' => 'padding-left: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
                    $wrapper . ' .myhome-contact-form-widget__form input[type="email"]' => 'padding-left: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
                    $wrapper . ' .myhome-contact-form-widget__form input[type="tel"]' => 'padding-left: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
                    $wrapper . ' .myhome-contact-form-widget__form input[type="number"]' => 'padding-left: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
                    $wrapper . ' .myhome-contact-form-widget__form input[type="url"]' => 'padding-left: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
                    $wrapper . ' .myhome-contact-form-widget__form input[type="password"]' => 'padding-left: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
                    $wrapper . ' .myhome-contact-form-widget__form textarea' => 'padding-left: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
                    $wrapper . ' .myhome-contact-form-widget__form select' => 'padding-left: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    }

    private function addLinkColorControl(): void
    {
        $this->add_control(
            'design_link_color',
            [
                'label' => esc_html__('Link Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-widget-text-editor a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-single-post__content a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v1__text a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v2__text a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v3__text a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v4__text a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v5__text a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v6__text a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-section__content a' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'design_link_hover_color',
            [
                'label' => esc_html__('Link Hover Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-widget-text-editor a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .elementor-widget-text-editor a:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .elementor-widget-text-editor a:active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-single-post__content a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-single-post__content a:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-single-post__content a:active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v1__text a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v1__text a:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v1__text a:active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v2__text a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v2__text a:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v2__text a:active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v3__text a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v3__text a:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v3__text a:active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v4__text a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v4__text a:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v4__text a:active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v5__text a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v5__text a:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v5__text a:active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v6__text a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v6__text a:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-content-v6__text a:active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-section__content a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-section__content a:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-section__content a:active' => 'color: {{VALUE}};',
                ]
            ]
        );
    }

    private function addBorderRadiusControls(): void
    {
        $this->add_control(
            'design_border_radius_heading',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'design_border_radius',
            [
                'label' => esc_html__('Regular (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}}' => '--e-global-lborder-radius: {{VALUE}}px;',
                    '{{WRAPPER}} .myhome-input__clear' => 'border-radius: {{VALUE}}px;',
                    '{{WRAPPER}} .myhome-select__clear' => 'border-radius: {{VALUE}}px;',
                    '{{WRAPPER}} .myhome-select__arrow' => 'border-radius: {{VALUE}}px;',
                    '{{WRAPPER}} .myhome-autocomplete-input__clear' => 'border-radius: {{VALUE}}px;',
                ],
            ]
        );

        $this->add_control(
            'design_large_border_radius',
            [
                'label' => esc_html__('Larger (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}}' => '--e-global-lborder-radius-large: {{VALUE}}px;',
                ],
            ]
        );

        $this->add_control(
            'design_checkbox_border_radius',
            [
                'label' => esc_html__('Checkbox (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-checkbox' => 'border-radius: {{VALUE}}px;',
                ],
            ]
        );
    }

    private function addFormInputIconControls(): void
    {
        $this->add_control(
            'design_form_input_icon_label',
            [
                'label' => esc_html__('Form Input Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'design_form_input_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-icon svg path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-icon' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'design_form_input_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-icon' => 'background-color: {{VALUE}};'
                ]
            ]
        );
    }

    private function addHeadingControls(): void
    {
        $this->add_control(
            'design_heading_label',
            [
                'label' => esc_html__('Heading', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'design_heading_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-heading__text' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'design_heading_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => $this->getWrapper() . ' .myhome-heading__text',
            ]
        );
    }

    private function addSmallHeadingControls(): void
    {
        $this->add_control(
            'design_small_heading_label',
            [
                'label' => esc_html__('Small Heading', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'design_small_heading_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-heading__small-text' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'design_small_heading_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => $this->getWrapper() . ' .myhome-heading__small-text',
            ]
        );
    }

    private function addTabsControls(): void
    {
        $this->add_control(
            'tabs_heading',
            [
                'label' => esc_html__('Tabs', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'tabs_gap',
            [
                'label' => esc_html__('Tab Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 60,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-tabs__tab' => 'margin-left: {{SIZE}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-tabs__tab:first-child' => 'margin-left: 0;',
                    $this->getWrapper() . ' .myhome-listing-carousel-with-tabs__tab' => 'margin-right: {{SIZE}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-listing-carousel-with-tabs__tab:last-child' => 'margin-right: 0;',
                    $this->getWrapper() . ' .myhome-user-listings__tabs' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tabs_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-tab-v2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tabs_typography',
                'selector' => $this->getWrapper() . ' .myhome-tab-v2',
                'label' => esc_html__('Typography', 'myhome-core'),
            ]
        );

        $this->add_control(
            'tabs_border_radius',
            [
                'label' => esc_html__('Border Radius (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-tab-v2' => 'border-radius: {{VALUE}}px;',
                ]
            ]
        );

        $this->start_controls_tabs('tabs_style_tabs');

        $this->start_controls_tab('tabs_style_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'tabs_color',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-tab-v2:not(.myhome-tab-v2--active)' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'tabs_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-tab-v2:not(.myhome-tab-v2--active)' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('tabs_style_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'tabs_hover_color',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-tab-v2:not(.myhome-tab-v2--active):hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'tabs_hover_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-tab-v2:not(.myhome-tab-v2--active):hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('tabs_style_active', ['label' => esc_html__('Active', 'myhome-core')]);

        $this->add_control(
            'tabs_active_color',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-tab-v2--active' => 'color: {{VALUE}} !important;',
                ]
            ]
        );

        $this->add_control(
            'tabs_active_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-tab-v2--active' => 'background: {{VALUE}} !important;',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function addSelectControls(): void
    {
        $this->add_control(
            'dropdown_style_heading',
            [
                'label' => esc_html__('Dropdown', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'dropdown_disable_hover_shift',
            [
                'label' => esc_html__('Disable hover shift', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-hover-shift: 0px;',
                ],
            ]
        );

        $this->add_control(
            'dropdown_checkbox_border_width',
            [
                'label' => esc_html__('Checkbox Border Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 3,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-checkbox-border-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'dropdown_highlight_color',
            [
                'label' => esc_html__('Highlight', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-highlight-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'dropdown_highlight_background',
            [
                'label' => esc_html__('Highlight Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-highlight-bg: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'dropdown_active_color',
            [
                'label' => esc_html__('Active', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-active-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'dropdown_count_heading',
            [
                'label' => esc_html__('Dropdown Count', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'dropdown_count_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => $this->getWrapper() . ' .myhome-select__count, ' . $this->getWrapper() . ' .myhome-map-taxonomy__count',
            ]
        );

        $this->add_control(
            'dropdown_count_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-count-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'dropdown_count_hover_color',
            [
                'label' => esc_html__('Hover Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-count-hover-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'dropdown_count_active_color',
            [
                'label' => esc_html__('Active Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-count-active-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'dropdown_count_background',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-count-bg: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'dropdown_count_border_radius',
            [
                'label' => esc_html__('Border Radius (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-count-radius: {{VALUE}}px;',
                ],
            ]
        );

        $this->add_responsive_control(
            'dropdown_count_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    $this->getWrapper() => '--e-global-myhome-dropdown-count-padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
    }

    private function getWrapper(): string
    {
        if (is_rtl()) {
            return '[dir] {{WRAPPER}}';
        }

        return '{{WRAPPER}}';
    }

    private function addImagePlaceholderControls(): void
    {
        $this->add_control(
            'mh_image_placeholder_heading',
            [
                'label' => esc_html__('Image placeholder', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'mh_image_placeholder_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-image-placeholder' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'mh_image_placeholder_icon_color',
            [
                'label' => esc_html__('Icon color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    // Backward compatibility for older inline SVGs using fill
                    $this->getWrapper() . ' .myhome-image-placeholder__icon path' => 'fill: {{VALUE}};',
                    // New stroke-based Feather icon (cards/quick view placeholder)
                    $this->getWrapper() . ' .myhome-image-placeholder__icon svg' => 'stroke: {{VALUE}};',
                    // Gallery v2 placeholder icon
                    $this->getWrapper() . ' .myhome-gallery-v2__image--placeholder svg' => 'stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'mh_image_placeholder_text_color',
            [
                'label' => esc_html__('Text color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-image-placeholder__text' => 'color: {{VALUE}};',
                    // Gallery v2 placeholder uses bare text in the container
                    $this->getWrapper() . ' .myhome-gallery-v2__image--placeholder' => 'color: {{VALUE}};',
                ]
            ]
        );
    }

    private function addSpacingSystemControls(): void
    {
        $this->add_control(
            'mh_spacing_system_heading',
            [
                'label' => esc_html__('Spacing System', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'mh_spacing_system_info',
            [
                'type' => Controls_Manager::RAW_HTML,
                'raw' => esc_html__('Define global spacing values for consistent spacing throughout your site. These values are used by the MyHome Spacer widget.', 'myhome-core'),
                'content_classes' => 'elementor-descriptor',
            ]
        );

        // Hero Space
        $this->add_control(
            'mh_spacer_hero_heading',
            [
                'label' => esc_html__('Hero Space', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'mh_spacer_hero',
            [
                'label' => esc_html__('Hero Space (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'devices' => ['desktop', 'tablet', 'mobile'],
                'default' => 120,
                'tablet_default' => 90,
                'mobile_default' => 60,
                'selectors' => [
                    '{{WRAPPER}}' => '--e-global-myhome-spacer-hero: {{VALUE}}px;',
                ],
            ]
        );

        // Extra Large Space
        $this->add_control(
            'mh_spacer_extra_large_heading',
            [
                'label' => esc_html__('Extra Large Space', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'mh_spacer_extra_large',
            [
                'label' => esc_html__('Extra Large Space (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'devices' => ['desktop', 'tablet', 'mobile'],
                'default' => 90,
                'tablet_default' => 60,
                'mobile_default' => 45,
                'selectors' => [
                    '{{WRAPPER}}' => '--e-global-myhome-spacer-extra-large: {{VALUE}}px;',
                ],
            ]
        );

        // Large Space
        $this->add_control(
            'mh_spacer_large_heading',
            [
                'label' => esc_html__('Large Space', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'mh_spacer_large',
            [
                'label' => esc_html__('Large Space (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'devices' => ['desktop', 'tablet', 'mobile'],
                'default' => 60,
                'tablet_default' => 45,
                'mobile_default' => 30,
                'selectors' => [
                    '{{WRAPPER}}' => '--e-global-myhome-spacer-large: {{VALUE}}px;',
                ],
            ]
        );

        // Medium Space
        $this->add_control(
            'mh_spacer_medium_heading',
            [
                'label' => esc_html__('Medium Space', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'mh_spacer_medium',
            [
                'label' => esc_html__('Medium Space (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'devices' => ['desktop', 'tablet', 'mobile'],
                'default' => 30,
                'tablet_default' => 25,
                'mobile_default' => 20,
                'selectors' => [
                    '{{WRAPPER}}' => '--e-global-myhome-spacer-medium: {{VALUE}}px;',
                ],
            ]
        );

        // Small Space
        $this->add_control(
            'mh_spacer_small_heading',
            [
                'label' => esc_html__('Small Space', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'mh_spacer_small',
            [
                'label' => esc_html__('Small Space (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'devices' => ['desktop', 'tablet', 'mobile'],
                'default' => 20,
                'tablet_default' => 15,
                'selectors' => [
                    '{{WRAPPER}}' => '--e-global-myhome-spacer-small: {{VALUE}}px;',
                ],
            ]
        );

        // Tiny Space
        $this->add_control(
            'mh_spacer_tiny_heading',
            [
                'label' => esc_html__('Tiny Space', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'mh_spacer_tiny',
            [
                'label' => esc_html__('Tiny Space (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'devices' => ['desktop', 'tablet', 'mobile'],
                'default' => 10,
                'selectors' => [
                    '{{WRAPPER}}' => '--e-global-myhome-spacer-tiny: {{VALUE}}px;',
                ],
            ]
        );
    }
}
