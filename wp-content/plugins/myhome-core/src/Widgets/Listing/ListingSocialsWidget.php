<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\FlexAlignmentControl;

class ListingSocialsWidget extends BaseModelSingleWidget
{
    use FlexAlignmentControl;

    public function getKey(): string
    {
        return 'listing_socials';
    }

    public function getName(): string
    {
        return esc_html__('Listing Icons', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addIconsStyleSection();

        $this->addIconStyleSection();

        $this->addTooltipStyleSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->add_control(
            'show_tooltips',
            [
                'label' => esc_html__('Display Tooltips', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->addIconsControl();

        $this->endControlsSection();
    }

    public function showTooltips(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_tooltips'));
    }

    private function addIconsStyleSection(): void
    {
        $this->startStyleControlsSection('icons_style', esc_html__('Icons', 'myhome-core'));

        $this->addFlexAlignmentControl('.myhome-listing-socials');

        $this->add_responsive_control(
            'icons_gap',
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
                    '{{WRAPPER}} .myhome-social-icons' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addIconStyleSection(): void
    {
        $this->startStyleControlsSection('icon_style', esc_html__('Icon', 'myhome-core'));

        $this->add_control(
            'icon_container_heading',
            [
                'label' => esc_html__('Icon Container', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'icon_container_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_container_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_border_heading',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'icon_border_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_border_type',
            [
                'label' => esc_html__('Border Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'solid' => esc_html__('Solid', 'myhome-core'),
                    'double' => esc_html__('Double', 'myhome-core'),
                    'dotted' => esc_html__('Dotted', 'myhome-core'),
                    'dashed' => esc_html__('Dashed', 'myhome-core'),
                    'groove' => esc_html__('Groove', 'myhome-core'),
                    'ridge' => esc_html__('Ridge', 'myhome-core'),
                    'inset' => esc_html__('Inset', 'myhome-core'),
                    'outset' => esc_html__('Outset', 'myhome-core'),
                    'none' => esc_html__('None', 'myhome-core'),
                ],
                'default' => 'solid',
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon' => 'border-style: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_border_radius',
            [
                'label' => esc_html__('Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_style_heading',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'icon_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon svg' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-social-icons__icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('icon_style_tabs');

        $this->start_controls_tab(
            'icon_style_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon path' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icons__icon i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'icon_style_hover',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'icon_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon:hover:not(.myhome-social-icon--active) path' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icons__icon:hover:not(.myhome-social-icon--active) i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_hover_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon:hover:not(.myhome-social-icon--active)' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_hover_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icons__icon:hover:not(.myhome-social-icon--active)' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'icon_style_active',
            [
                'label' => esc_html__('Active', 'myhome-core'),
            ]
        );

        $this->add_control(
            'icon_active_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon--active path' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icon--active i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_active_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon--active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_active_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon--active' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    private function addTooltipStyleSection(): void
    {
        $this->startStyleControlsSection('tooltip_style', esc_html__('Tooltip', 'myhome-core'));

        $this->add_control(
            'tooltip_heading',
            [
                'label' => esc_html__('Tooltip', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'tooltip_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon__notice' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tooltip_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon__notice' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-social-icon__notice:before' => 'border-bottom-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tooltip_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-social-icon__notice',
            ]
        );

        $this->add_responsive_control(
            'tooltip_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-social-icon__notice' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addIconsControl(): void
    {
        $icons = new Repeater();

        $icons->add_control(
            'type',
            [
                'label' => esc_html__('Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'facebook' => esc_html__('Facebook', 'myhome-core'),
                    'twitter' => esc_html__('Twitter', 'myhome-core'),
                    'whatsapp' => esc_html__('WhatsApp', 'myhome-core'),
                    'messenger' => esc_html__('Messenger', 'myhome-core'),
                    'compare' => esc_html__('Compare', 'myhome-core'),
                    'email' => esc_html__('Email', 'myhome-core'),
                    'custom' => esc_html__('Custom', 'myhome-core'),
                ],
                'default' => 'facebook',
            ]
        );

        $icons->add_control(
            'mobile_only',
            [
                'label' => esc_html__('Mobile Only', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );

        $icons->add_control(
            'custom_icon',
            [
                'label' => esc_html__('Custom Icon', 'myhome-core'),
                'type' => Controls_Manager::ICONS,
                'condition' => [
                    'type' => 'custom',
                ],
            ]
        );

        $icons->add_control(
            'custom_icon_link',
            [
                'label' => esc_html__('Custom Icon Link', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => esc_html__('https://your-link.com', 'myhome-core'),
                'default' => [
                    'url' => '#',
                ],
                'condition' => [
                    'type' => 'custom',
                ],
            ]
        );

        $icons->add_control(
            'custom_icon_notice',
            [
                'label' => esc_html__('Custom Icon Notice', 'myhome-core'),
                'type' => 'notice',
                'notice_type' => 'info',
                'heading' => esc_html__('Notice', 'myhome-core'),
                'content' => esc_html__('[current_url] will be replaced with the current page URL.', 'myhome-core'),
                'condition' => [
                    'type' => 'custom',
                ],
            ]
        );

        $icons->add_control(
            'custom_icon_tooltip',
            [
                'label' => esc_html__('Custom Icon Tooltip', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'condition' => [
                    'type' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'icons',
            [
                'label' => esc_html__('Icons', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $icons->get_controls(),
                'default' => [
                    [
                        'type' => 'compare',
                    ],
                    [
                        'type' => 'facebook',
                    ],
                    [
                        'type' => 'twitter',
                    ],
                ],
            ]
        );
    }

    public function getIcons(): Collection
    {
        $icons = $this->get_settings_for_display('icons');

        if (empty($icons) || !is_array($icons)) {
            return tdf_collect();
        }

        return tdf_collect($icons);
    }
}