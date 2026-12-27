<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;
use Tangibledesign\Framework\Widgets\Helpers\SelectRemoteControl;

trait ButtonControls
{
    use Control;

    protected function addButtonControls(): void
    {
        $this->add_control(
            'button_heading',
            [
                'label' => tdf_admin_string('button'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'custom_url_switch',
            [
                'label' => esc_html__('Use Custom URL', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '0',
                'return_value' => '1',
            ]
        );

        $this->add_control(
            'button_destination',
            [
                'label' => tdf_admin_string('destination'),
                'type' => SelectRemoteControl::TYPE,
                'source' => tdf_action_url(tdf_prefix() . '/button/destinations'),
                'condition' => [
                    'custom_url_switch!' => '1',
                ]
            ]
        );

        $this->add_control(
            'button_destination_custom',
            [
                'label' => esc_html__('Custom URL', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'condition' => [
                    'custom_url_switch' => '1',
                ],
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label' => tdf_admin_string('text'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Button', 'myhome-core'),
            ]
        );
    }

    public function getButtonText(): string
    {
        return (string)$this->get_settings_for_display('button_text');
    }

    public function getButtonUrl(): string
    {
        if ($this->get_settings_for_display('custom_url_switch') === '1') {
            return $this->get_settings_for_display('button_destination_custom');
        }

        return apply_filters(
            tdf_prefix() . '/button/destination',
            false,
            (string)$this->get_settings_for_display('button_destination')
        );
    }
}