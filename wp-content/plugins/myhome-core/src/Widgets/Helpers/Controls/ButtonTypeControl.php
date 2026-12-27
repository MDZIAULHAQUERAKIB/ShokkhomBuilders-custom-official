<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait ButtonTypeControl
{
    use Control;

    protected function addButtonTypeControl(string $default = 'primary_1', string $label = '', array $settings = []): void
    {
        if (empty($label)) {
            $label = esc_html__('Button type', 'myhome-core');
        }

        $this->add_control(
            'button_type',
            [
                'label' => $label,
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'primary_1' => esc_html__('Primary 1', 'myhome-core'),
                    'primary_2' => esc_html__('Primary 2', 'myhome-core'),
                ],
                'default' => $default,
            ] + $settings,
        );
    }

    public function isPrimary1ButtonType(): bool
    {
        return $this->get_settings_for_display('button_type') === 'primary_1';
    }

    public function isPrimary2ButtonType(): bool
    {
        return $this->get_settings_for_display('button_type') === 'primary_2';
    }
}