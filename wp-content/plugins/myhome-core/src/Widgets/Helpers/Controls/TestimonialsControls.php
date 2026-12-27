<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait TestimonialsControls
{
    use Control;

    protected function addTestimonialsControl(): void
    {
        $testimonials = new Repeater();

        $testimonials->add_control(
            'heading',
            [
                'label' => esc_html__('Heading', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $testimonials->add_control(
            'text',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::TEXTAREA,
            ]
        );

        $testimonials->add_control(
            'avatar',
            [
                'label' => esc_html__('Avatar', 'myhome-core'),
                'type' => Controls_Manager::MEDIA,
            ]
        );

        $testimonials->add_control(
            'author',
            [
                'label' => esc_html__('Author', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $testimonials->add_control(
            'job_title',
            [
                'label' => esc_html__('Job Title', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->add_control(
            'testimonials',
            [
                'label' => esc_html__('Testimonials', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $testimonials->get_controls(),
                'prevent_empty' => false,
                'title_field' => '{{{ heading }}}',
            ]
        );
    }

    public function getTestimonials(): array
    {
        $testimonials = $this->get_settings_for_display('testimonials');
        if (empty($testimonials) || !is_array($testimonials)) {
            return [];
        }

        return $testimonials;
    }

    protected function addTestimonialCardStyleSection(): void
    {
        $this->startStyleControlsSection('testimonial_style', esc_html__('Testimonial', 'myhome-core'));

        $this->add_control(
            'testimonial_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-card' => 'background-color: {{VALUE}};'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'testimonial_border',
                'label' => esc_html__('Border', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-testimonial-card',
            ]
        );

        $this->add_responsive_control(
            'testimonial_content_padding',
            [
                'label' => esc_html__('Content Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-card__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'testimonial_bottom_padding',
            [
                'label' => esc_html__('Bottom Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-card__bottom' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'testimonial_title_color',
            [
                'label' => esc_html__('Title', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-card__heading' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'testimonial_title_typography',
                'selector' => '{{WRAPPER}} .myhome-testimonial-card__heading',
            ]
        );

        $this->add_responsive_control(
            'testimonial_title_margin',
            [
                'label' => esc_html__('Title Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-card__heading' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_control(
            'testimonial_text_color',
            [
                'label' => esc_html__('Text', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-card__text' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'testimonial_icon_color',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-card__icon path' => 'fill: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'testimonial_line_color',
            [
                'label' => esc_html__('Line', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-card__icon' => 'border-color: {{VALUE}}; background-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-testimonial-card__bottom' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'testimonial_name_color',
            [
                'label' => esc_html__('Name', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-card__name' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'testimonial_job_title_color',
            [
                'label' => esc_html__('Job title', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-card__job-title' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->endControlsSection();
    }
}
