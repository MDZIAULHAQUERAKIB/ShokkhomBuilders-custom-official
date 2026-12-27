<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;

class SpacerWidget extends BaseGeneralWidget
{
    public function getKey(): string
    {
        return 'spacer';
    }

    public function getName(): string
    {
        return esc_html__('MyHome Spacer', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->add_control(
            'spacer_type',
            [
                'label' => esc_html__('Spacing Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'hero' => esc_html__('Hero Space', 'myhome-core'),
                    'extra-large' => esc_html__('Extra Large Space', 'myhome-core'),
                    'large' => esc_html__('Large Space', 'myhome-core'),
                    'medium' => esc_html__('Medium Space', 'myhome-core'),
                    'small' => esc_html__('Small Space', 'myhome-core'),
                    'tiny' => esc_html__('Tiny Space', 'myhome-core'),
                ],
                'default' => 'medium',
            ]
        );

        $this->add_responsive_control(
            'custom_height',
            [
                'label' => esc_html__('Custom Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 400,
                    ],
                    'vh' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-spacer' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'spacer_info',
            [
                'type' => Controls_Manager::RAW_HTML,
                'raw' => $this->getSpacerInfoHtml(),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
            ]
        );

        $this->endControlsSection();
    }

    private function getSpacerInfoHtml(): string
    {
        return '<strong>' . esc_html__('Spacing Types:', 'myhome-core') . '</strong><br>' .
            esc_html__('• Hero Space (largest)', 'myhome-core') . '<br>' .
            esc_html__('• Extra Large Space', 'myhome-core') . '<br>' .
            esc_html__('• Large Space', 'myhome-core') . '<br>' .
            esc_html__('• Medium Space', 'myhome-core') . '<br>' .
            esc_html__('• Small Space', 'myhome-core') . '<br>' .
            esc_html__('• Tiny Space (smallest)', 'myhome-core') . '<br><br>' .
            '<small>' . esc_html__('Values are responsive and can be customized in Site Settings → Design → Spacing System', 'myhome-core') . '</small>';
    }

    public function getSpacerType(): string
    {
        $type = $this->get_settings_for_display('spacer_type');
        return !empty($type) ? $type : 'medium';
    }

    public function getSpacerClass(): string
    {
        $classes = ['myhome-spacer', 'myhome-spacer--' . $this->getSpacerType()];

        if ($this->hasCustomHeight()) {
            $classes[] = 'myhome-spacer--custom';
        }

        return implode(' ', $classes);
    }

    public function hasCustomHeight(): bool
    {
        return $this->getCustomHeightValue() !== null
            || $this->getCustomHeightValue('tablet') !== null
            || $this->getCustomHeightValue('mobile') !== null;
    }

    public function getCustomHeightValue(?string $device = null): ?string
    {
        $key = 'custom_height';

        if (!empty($device)) {
            $key .= '_' . $device;
        }

        $value = $this->get_settings_for_display($key);

        if (is_array($value)) {
            $size = $value['size'] ?? null;

            if ($size === '' || $size === null) {
                return null;
            }

            $unit = $value['unit'] ?? 'px';

            return $size . $unit;
        }

        if ($value === '' || $value === null) {
            return null;
        }

        return (string)$value;
    }
}
