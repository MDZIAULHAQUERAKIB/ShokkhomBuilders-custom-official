<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextControls;

trait HeadingControls
{
    use Control;
    use TextControls;

    protected function addHeadingControls(): void
    {
        $this->addSmallHeadingControl();

        $this->addHeadingControl();
    }

    protected function addSmallHeadingControl(): void
    {
        $this->add_control(
            'small_heading',
            [
                'label' => esc_html__('Small Heading', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Example Small Heading',
            ]
        );
    }

    protected function addHeadingControl(): void
    {
        $this->add_control(
            'heading',
            [
                'label' => esc_html__('Heading', 'myhome-core'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => 'Example Heading',
            ]
        );
    }

    public function getSmallHeading(): string
    {
        return (string)$this->get_settings_for_display('small_heading');
    }

    public function hasSmallHeading(): bool
    {
        return !empty($this->getSmallHeading());
    }

    public function getHeading(): string
    {
        return (string)$this->get_settings_for_display('heading');
    }

    protected function addHeadingStyleSection(): void
    {
        $this->startStyleControlsSection('style_heading', esc_html__('Heading', 'myhome-core'));

        $this->addSmallHeadingStyleControls();

        $this->addHeadingStyleControls();

        $this->endControlsSection();
    }

    protected function addAlignmentControl(): void
    {
        $this->add_responsive_control(
            'alignment',
            [
                'label' => esc_html__('Alignment', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => tdf_admin_string('left'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => tdf_admin_string('center'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => tdf_admin_string('right'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
            ]
        );
    }

    public function getAlignment(): string
    {
        $alignment = $this->get_settings_for_display('alignment');
        if (empty($alignment)) {
            return 'center';
        }

        return $alignment;
    }

    public function getTabletAlignment(): string
    {
        $alignment = $this->get_settings_for_display('alignment_tablet');
        if (empty($alignment)) {
            return 'center';
        }

        return $alignment;
    }

    public function getMobileAlignment(): string
    {
        $alignment = $this->get_settings_for_display('alignment_mobile');
        if (empty($alignment)) {
            return 'center';
        }

        return $alignment;
    }

    protected function addSmallHeadingStyleControls(): void
    {
        $this->add_control(
            'small_heading_style_label',
            [
                'label' => esc_html__('Small heading', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'small_heading_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-heading__small-text' => 'color: {{VALUE}} !important;'
                ]
            ]
        );

        $this->addTypographyControl('.myhome-heading__small-text', 'small_heading_text');
    }

    protected function addHeadingStyleControls(): void
    {
        $this->add_control(
            'heading_style_label',
            [
                'label' => esc_html__('Heading', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'heading_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-heading__text' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'heading_accent_color',
            [
                'label' => esc_html__('Accent color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-heading__text span' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->addTypographyControl('.myhome-heading__text', 'heading_text');
    }
}