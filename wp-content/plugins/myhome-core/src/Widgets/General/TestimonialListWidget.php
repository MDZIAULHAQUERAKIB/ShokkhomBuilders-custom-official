<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\TestimonialsControls;

class TestimonialListWidget extends BaseGeneralWidget
{
    use TestimonialsControls;

    public function getKey(): string
    {
        return 'testimonial_list';
    }

    public function getName(): string
    {
        return esc_html__('Testimonials List', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addGeneralContentSection();

        $this->addTestimonialsStyleSection();

        $this->addTestimonialCardStyleSection();
    }

    private function addGeneralContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addTestimonialsControl();

        $this->endControlsSection();
    }

    private function addTestimonialsStyleSection(): void
    {
        $this->startStyleControlsSection('testimonials_style', esc_html__('Testimonials', 'myhome-core'));

        $this->add_responsive_control(
            'cards_per_row',
            [
                'label' => esc_html__('Cards Per Row', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => esc_html__('1', 'myhome-core'),
                    '2' => esc_html__('2', 'myhome-core'),
                    '3' => esc_html__('3', 'myhome-core'),
                    '4' => esc_html__('4', 'myhome-core'),
                    '5' => esc_html__('5', 'myhome-core'),
                    '6' => esc_html__('6', 'myhome-core'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-list' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ]
            ]
        );

        $this->add_responsive_control(
            'rows_gap',
            [
                'label' => esc_html__('Rows Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-list' => 'grid-row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'columns_gap',
            [
                'label' => esc_html__('Columns Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonial-list' => 'grid-column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }
}