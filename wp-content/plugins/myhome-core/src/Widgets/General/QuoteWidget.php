<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;

class QuoteWidget extends BaseGeneralWidget
{
    public function getKey(): string
    {
        return 'quote';
    }

    public function getName(): string
    {
        return esc_html__('Quote', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();
        $this->addTextStyleSection();
        $this->addBarStyleSection();
        $this->addContainerStyleSection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->add_control(
            'quote_text',
            [
                'label' => esc_html__('Quote Text', 'myhome-core'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('This is an example quote. Replace this text with your own inspirational message.', 'myhome-core'),
                'rows' => 5,
            ]
        );

        $this->add_control(
            'quote_author',
            [
                'label' => esc_html__('Author', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => esc_html__('John Doe', 'myhome-core'),
            ]
        );

        $this->endControlsSection();
    }

    private function addTextStyleSection(): void
    {
        $this->startStyleControlsSection('text_style', esc_html__('Text', 'myhome-core'));

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'quote_typography',
                'selector' => '{{WRAPPER}} .myhome-quote__text',
            ]
        );

        $this->add_control(
            'quote_text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-quote__text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'quote_text_margin',
            [
                'label' => esc_html__('Bottom Spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-quote__text' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'author_heading',
            [
                'label' => esc_html__('Author', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'author_typography',
                'selector' => '{{WRAPPER}} .myhome-quote__author',
            ]
        );

        $this->add_control(
            'author_text_color',
            [
                'label' => esc_html__('Author Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-quote__author' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addBarStyleSection(): void
    {
        $this->startStyleControlsSection('bar_style', esc_html__('Bar', 'myhome-core'));

        $this->add_control(
            'bar_color',
            [
                'label' => esc_html__('Bar Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .myhome-quote__bar' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'bar_width',
            [
                'label' => esc_html__('Bar Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 4,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-quote__bar' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'bar_spacing',
            [
                'label' => esc_html__('Spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-quote__bar' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addContainerStyleSection(): void
    {
        $this->startStyleControlsSection('container_style', esc_html__('Container', 'myhome-core'));

        $this->add_control(
            'container_background',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-quote' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-quote' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'container_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-quote' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    public function getQuoteText(): string
    {
        return (string)$this->get_settings_for_display('quote_text');
    }

    public function getQuoteAuthor(): string
    {
        return (string)$this->get_settings_for_display('quote_author');
    }

    public function hasAuthor(): bool
    {
        return !empty($this->getQuoteAuthor());
    }
}