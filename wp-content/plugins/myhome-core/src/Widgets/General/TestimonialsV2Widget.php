<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextareaControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HeadingControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\TestimonialsControls;

class TestimonialsV2Widget extends BaseGeneralWidget
{
    use HeadingControls;
    use TextareaControl;
    use TestimonialsControls;

    public function getKey(): string
    {
        return 'testimonials_v2';
    }

    public function getName(): string
    {
        return esc_html__('Testimonials', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addHeadingControls();

        $this->addTextControl();

        $this->addTestimonialsControl();

        $this->endControlsSection();

        $this->startStyleControlsSection();

        $this->addHeadingStyleControls();

        $this->addTextColorControl();

        $this->addArrowsControls();

        $this->endControlsSection();

        $this->addTestimonialCardStyleSection();
    }

    private function addHeadingStyleControls(): void
    {
        $this->add_control(
            'small_heading_label',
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
                    '{{WRAPPER}} .myhome-heading__small-text' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'small_heading_bg_color',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-heading__small-text' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'heading_label',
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
    }

    private function addTextColorControl(): void
    {

        $this->add_control(
            'text_style_label',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Text color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-v2__text' => 'color: {{VALUE}};'
                ]
            ]
        );
    }

    private function addArrowsControls(): void
    {
        $this->add_control(
            'arrows_label',
            [
                'label' => esc_html__('Arrows', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'arrows_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow path' => 'fill: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'arrows_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'arrows_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'border-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'arrows_border_width',
            [
                'label' => esc_html__('Border Width (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-box-arrow' => 'box-sizing: border-box; border-style: solid; border-width: {{VALUE}}px;'
                ]
            ]
        );
    }
}
