<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait FaqControls
{
    use Control;

    protected function addFaqItemsControl(): void
    {
        $faq = new Repeater();

        $faq->add_control(
            'question',
            [
                'label' => esc_html__('Question', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('What areas do you serve?', 'myhome-core'),
                'label_block' => true,
            ]
        );

        $faq->add_control(
            'answer',
            [
                'label' => esc_html__('Answer', 'myhome-core'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('We proudly serve the entire metropolitan area including downtown, suburbs, and surrounding communities within a 50-mile radius.', 'myhome-core'),
                'rows' => 4,
            ]
        );

        $this->add_control(
            'faq_items',
            [
                'label' => esc_html__('FAQ Items', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $faq->get_controls(),
                'default' => [
                    [
                        'question' => esc_html__('What areas do you serve?', 'myhome-core'),
                        'answer' => esc_html__('We proudly serve the entire metropolitan area including downtown, suburbs, and surrounding communities within a 50-mile radius.', 'myhome-core'),
                    ],
                    [
                        'question' => esc_html__('How quickly can I schedule a viewing?', 'myhome-core'),
                        'answer' => esc_html__('Most viewings can be scheduled within 24-48 hours. For urgent requests, we often accommodate same-day viewings based on availability.', 'myhome-core'),
                    ],
                    [
                        'question' => esc_html__('Do you offer virtual tours?', 'myhome-core'),
                        'answer' => esc_html__('Yes! We provide comprehensive virtual tours for all our listings, perfect for out-of-state buyers or initial screenings.', 'myhome-core'),
                    ],
                    [
                        'question' => esc_html__('What documents do I need to get started?', 'myhome-core'),
                        'answer' => esc_html__('For buyers: pre-approval letter and ID. For sellers: property deed and recent utility bills. We\'ll guide you through everything else!', 'myhome-core'),
                    ],
                ],
                'title_field' => '{{{ question }}}',
            ]
        );
    }
}