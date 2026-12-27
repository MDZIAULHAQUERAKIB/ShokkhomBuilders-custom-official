<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;

class TestimonialsWidget extends BaseGeneralWidget
{
    public function getKey(): string
    {
        return 'testimonials';
    }

    public function getName(): string
    {
        return tdf_admin_string('testimonials');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();
        $this->addLayoutSection();
        $this->addTestimonialCardStyleSection();
        $this->addTestimonialTitleStyleSection();
        $this->addTestimonialTextStyleSection();
        $this->addTestimonialClientStyleSection();
        $this->addTestimonialAvatarStyleSection();
        $this->addQuotationMarkStyleSection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addTestimonialsControl();

        $this->endControlsSection();
    }

    protected function addTestimonialsControl(): void
    {
        $testimonials = new Repeater();

        $testimonials->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Exceptional Service', 'myhome-core'),
                'placeholder' => esc_html__('Enter testimonial title', 'myhome-core'),
            ]
        );

        $testimonials->add_control(
            'testimonial_text',
            [
                'label' => esc_html__('Testimonial Text', 'myhome-core'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('MyHome provided exceptional service throughout our entire home buying process. Their expertise and attention to detail made all the difference.', 'myhome-core'),
                'placeholder' => esc_html__('Enter the testimonial content', 'myhome-core'),
                'rows' => 4,
            ]
        );

        $testimonials->add_control(
            'client_name',
            [
                'label' => esc_html__('Client Name', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('John & Jane Smith', 'myhome-core'),
                'placeholder' => esc_html__('Enter client name', 'myhome-core'),
            ]
        );

        $testimonials->add_control(
            'client_location',
            [
                'label' => esc_html__('Client Location/Description', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Sold in Brooklyn Heights', 'myhome-core'),
                'placeholder' => esc_html__('e.g. Sold in Brooklyn Heights, Bought in Queens', 'myhome-core'),
            ]
        );

        $testimonials->add_control(
            'avatar',
            [
                'label' => esc_html__('Avatar Image', 'myhome-core'),
                'type' => Controls_Manager::MEDIA,
                'description' => esc_html__('Optional. If not provided, initials will be displayed', 'myhome-core'),
            ]
        );

        $testimonials->add_control(
            'initials',
            [
                'label' => esc_html__('Initials', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => 'JS',
                'placeholder' => esc_html__('e.g. JS, SC', 'myhome-core'),
                'description' => esc_html__('Displayed when no avatar image is provided', 'myhome-core'),
                'condition' => [
                    'avatar[id]' => '',
                ],
            ]
        );

        $this->add_control(
            'testimonials',
            [
                'label' => esc_html__('Testimonials', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $testimonials->get_controls(),
                'default' => [
                    [
                        'title' => esc_html__('Sold Above Asking Price!', 'myhome-core'),
                        'testimonial_text' => esc_html__('MyHome helped us sell our house in just 12 days, and for $15,000 above asking price! Their marketing strategy was incredible, and they handled every detail professionally.', 'myhome-core'),
                        'client_name' => esc_html__('Sarah & Michael Chen', 'myhome-core'),
                        'client_location' => esc_html__('Sold in Brooklyn Heights', 'myhome-core'),
                        'initials' => 'SC',
                    ],
                    [
                        'title' => esc_html__('First-Time Buyer Dream', 'myhome-core'),
                        'testimonial_text' => esc_html__('As first-time buyers, we were overwhelmed by the process. The MyHome team guided us every step of the way, explaining everything clearly and negotiating a great deal.', 'myhome-core'),
                        'client_name' => esc_html__('Jessica Thompson', 'myhome-core'),
                        'client_location' => esc_html__('Bought in Queens', 'myhome-core'),
                        'initials' => 'JT',
                    ],
                    [
                        'title' => esc_html__('Exceptional Service', 'myhome-core'),
                        'testimonial_text' => esc_html__('I\'ve bought and sold multiple properties, and MyHome provided the best experience by far. Their market knowledge is unmatched, and they truly care about their clients.', 'myhome-core'),
                        'client_name' => esc_html__('Robert Martinez', 'myhome-core'),
                        'client_location' => esc_html__('Multiple Transactions', 'myhome-core'),
                        'initials' => 'RM',
                    ],
                ],
                'title_field' => '{{{ title }}}',
                'prevent_empty' => false,
            ]
        );
    }

    public function getTestimonials(): Collection
    {
        $testimonials = $this->get_settings_for_display('testimonials');
        
        if (empty($testimonials) || !is_array($testimonials)) {
            return tdf_collect();
        }

        return tdf_collect($testimonials);
    }

    private function addLayoutSection(): void
    {
        $this->startContentControlsSection('layout', esc_html__('Layout', 'myhome-core'));

        $this->add_responsive_control(
            'columns',
            [
                'label' => esc_html__('Columns', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'default' => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->add_responsive_control(
            'column_gap',
            [
                'label' => esc_html__('Column Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 30,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__grid' => 'column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'row_gap',
            [
                'label' => esc_html__('Row Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 30,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__grid' => 'row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'text_align',
            [
                'label' => esc_html__('Text Align', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'myhome-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'myhome-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'myhome-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_height',
            [
                'label' => esc_html__('Equal Height Cards', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'default' => 'yes',
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card' => 'height: 100%;',
                ],
            ]
        );

        $this->endControlsSection();
    }

    protected function addTestimonialCardStyleSection(): void
    {
        $this->startStyleControlsSection('testimonial_card_style', esc_html__('Card', 'myhome-core'));

        $this->start_controls_tabs('testimonial_card_tabs');

        // Normal state
        $this->start_controls_tab(
            'testimonial_card_normal_tab',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'card_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'selector' => '{{WRAPPER}} .myhome-testimonials-widget__card',
            ]
        );

        $this->add_responsive_control(
            'card_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .myhome-testimonials-widget__card',
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        // Hover state
        $this->start_controls_tab(
            'testimonial_card_hover_tab',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'card_hover_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_hover_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_hover_box_shadow',
                'selector' => '{{WRAPPER}} .myhome-testimonials-widget__card:hover',
            ]
        );

        $this->add_control(
            'card_hover_transform',
            [
                'label' => esc_html__('Transform', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => '',
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card:hover' => 'transform: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    protected function addTestimonialTitleStyleSection(): void
    {
        $this->startStyleControlsSection('testimonial_title_style', esc_html__('Title', 'myhome-core'));

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .myhome-testimonials-widget__title',
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    protected function addTestimonialTextStyleSection(): void
    {
        $this->startStyleControlsSection('testimonial_text_style', esc_html__('Testimonial Text', 'myhome-core'));

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'selector' => '{{WRAPPER}} .myhome-testimonials-widget__text',
            ]
        );

        $this->add_responsive_control(
            'text_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    protected function addTestimonialClientStyleSection(): void
    {
        $this->startStyleControlsSection('testimonial_client_style', esc_html__('Client Info', 'myhome-core'));

        $this->add_control(
            'client_name_color',
            [
                'label' => esc_html__('Name Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__client-name' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'client_name_typography',
                'selector' => '{{WRAPPER}} .myhome-testimonials-widget__client-name',
            ]
        );

        $this->add_control(
            'client_location_color',
            [
                'label' => esc_html__('Location Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__client-location' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'client_location_typography',
                'selector' => '{{WRAPPER}} .myhome-testimonials-widget__client-location',
            ]
        );

        $this->endControlsSection();
    }

    protected function addTestimonialAvatarStyleSection(): void
    {
        $this->startStyleControlsSection('testimonial_avatar_style', esc_html__('Avatar', 'myhome-core'));

        $this->add_responsive_control(
            'avatar_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 50,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__avatar' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'avatar_background_color',
            [
                'label' => esc_html__('Background Color (for initials)', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__avatar--initials' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'avatar_text_color',
            [
                'label' => esc_html__('Text Color (for initials)', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__avatar--initials' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'avatar_typography',
                'selector' => '{{WRAPPER}} .myhome-testimonials-widget__avatar--initials',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'avatar_border',
                'selector' => '{{WRAPPER}} .myhome-testimonials-widget__avatar',
            ]
        );

        $this->endControlsSection();
    }

    protected function addQuotationMarkStyleSection(): void
    {
        $this->startStyleControlsSection('quotation_mark_style', esc_html__('Quotation Mark', 'myhome-core'));

        $this->add_control(
            'show_quotation_mark',
            [
                'label' => esc_html__('Show Quotation Mark', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'default' => 'yes',
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card::before' => 'content: \'"\';',
                    '{{WRAPPER}}.elementor-widget-testimonials--no-quote .myhome-testimonials-widget__card::before' => 'display: none;',
                ],
            ]
        );

        $this->add_control(
            'quotation_mark_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card::before' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_quotation_mark' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'quotation_mark_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 200,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 1,
                        'max' => 10,
                        'step' => 0.1,
                    ],
                    'rem' => [
                        'min' => 1,
                        'max' => 10,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card::before' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_quotation_mark' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'quotation_mark_opacity',
            [
                'label' => esc_html__('Opacity', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.01,
                    ],
                ],
                'default' => [
                    'size' => 0.1,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card::before' => 'opacity: {{SIZE}};',
                ],
                'condition' => [
                    'show_quotation_mark' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'quotation_mark_top',
            [
                'label' => esc_html__('Top Position', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => -50,
                        'max' => 50,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card::before' => 'top: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_quotation_mark' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'quotation_mark_left',
            [
                'label' => esc_html__('Left Position', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => -50,
                        'max' => 50,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-testimonials-widget__card::before' => 'left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_quotation_mark' => 'yes',
                ],
            ]
        );

        $this->endControlsSection();
    }
}