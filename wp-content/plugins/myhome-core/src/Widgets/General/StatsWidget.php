<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;

class StatsWidget extends BaseGeneralWidget
{
    public function getKey(): string
    {
        return 'stats';
    }

    public function getName(): string
    {
        return esc_html__('Stats', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();
        $this->addLayoutSection();
        $this->addValueStyleSection();
        $this->addLabelStyleSection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $repeater = new Repeater();

        $repeater->add_control(
            'value',
            [
                'label' => esc_html__('Value', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => '100+',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'label',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Happy Families', 'myhome-core'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'stats',
            [
                'label' => esc_html__('Stats Items', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'value' => '500+',
                        'label' => 'Happy Families',
                    ],
                    [
                        'value' => '$150M',
                        'label' => 'Total Sales Volume',
                    ],
                    [
                        'value' => '98%',
                        'label' => 'Client Satisfaction',
                    ],
                    [
                        'value' => '15',
                        'label' => 'Days Average Sale',
                    ],
                ],
                'title_field' => '{{{ value }}} - {{{ label }}}',
            ]
        );

        $this->endControlsSection();
    }

    private function addLayoutSection(): void
    {
        $this->startStyleControlsSection('layout', esc_html__('Layout', 'myhome-core'));

        $this->add_responsive_control(
            'columns',
            [
                'label' => esc_html__('Columns', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'default' => '4',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-stats' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->endControlsSection();
    }

    public function getStats(): Collection
    {
        $stats = $this->get_settings_for_display('stats');

        if (empty($stats) || !is_array($stats)) {
            return tdf_collect();
        }

        return tdf_collect($stats);
    }

    private function addValueStyleSection(): void
    {
        $this->startStyleControlsSection('value_style', esc_html__('Value', 'myhome-core'));

        $this->add_control(
            'value_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-stats__value' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'value_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-stats__value',
            ]
        );

        $this->endControlsSection();
    }

    private function addLabelStyleSection(): void
    {
        $this->startStyleControlsSection('label_style', esc_html__('Label', 'myhome-core'));

        $this->add_control(
            'label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-stats__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-stats__label',
            ]
        );

        $this->endControlsSection();
    }
}