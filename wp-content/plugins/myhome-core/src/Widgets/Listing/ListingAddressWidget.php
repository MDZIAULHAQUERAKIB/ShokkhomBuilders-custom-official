<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;

class ListingAddressWidget extends BaseModelSingleWidget
{
    public function getKey(): string
    {
        return 'listing_address';
    }

    public function getName(): string
    {
        return esc_html__('Listing Address', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addIconStyleSection();

        $this->addAddressStyleSection();

        $this->addLinkToMapStyleSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->add_control(
            'link_to_map_text',
            [
                'label' => esc_html__('Link to Map Text', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('see_on_the_map'),
            ]
        );

        $this->add_control(
            'link_to_map_type',
            [
                'label' => esc_html__('Link to Map Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'default' => 'scroll',
                'options' => [
                    'scroll' => esc_html__('Scroll to the map', 'myhome-core'),
                    'open_new_window' => esc_html__('Open the map in a new window', 'myhome-core'),
                ]
            ]
        );

        $this->endControlsSection();
    }

    private function addIconStyleSection(): void
    {
        $this->startStyleControlsSection('icon_style', esc_html__('Icon', 'myhome-core'));

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-address__icon path' => 'fill: {{VALUE}};',
                ]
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
                    '{{WRAPPER}} .myhome-listing-address__icon svg' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-listing-address__icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_gap',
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
                    '{{WRAPPER}} .myhome-listing-address__icon' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addAddressStyleSection(): void
    {
        $this->startStyleControlsSection('address_style', esc_html__('Address', 'myhome-core'));

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-address__value' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'text_typo',
                'selector' => '{{WRAPPER}} .myhome-listing-address__value',
            ]
        );

        $this->endControlsSection();
    }

    private function addLinkToMapStyleSection(): void
    {
        $this->startStyleControlsSection('link_to_map_style', esc_html__('Link to Map', 'myhome-core'));

        $this->add_responsive_control(
            'link_to_map_gap',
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
                    '{{WRAPPER}} .myhome-listing-address__link-to-map' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('link_to_map_style_tabs');

        $this->start_controls_tab(
            'normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'link_to_map_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-address__link-to-map' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'link_to_map_typo',
                'selector' => '{{WRAPPER}} .myhome-listing-address__link-to-map',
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
            'link_to_map_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-address__link-to-map:hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'link_to_map_hover_typo',
                'selector' => '{{WRAPPER}} .myhome-listing-address__link-to-map:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    public function getLinkToMapType(): string
    {
        $type = $this->get_settings_for_display('link_to_map_type');
        if (empty($type)) {
            return 'scroll';
        }

        return $type;
    }

    public function getLinkToMapText(): string
    {
        $text = (string)$this->get_settings_for_display('link_to_map_text');
        if (empty($text)) {
            return tdf_string('see_on_the_map');
        }

        return $text;
    }
}