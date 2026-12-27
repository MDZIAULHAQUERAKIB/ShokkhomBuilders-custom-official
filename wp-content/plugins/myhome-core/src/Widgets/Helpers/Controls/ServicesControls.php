<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait ServicesControls
{
    use Control;

    protected function addServicesControl(): void
    {
        $services = new Repeater();

        $services->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-home',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $services->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Service Title', 'myhome-core'),
            ]
        );

        $services->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'myhome-core'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Service description goes here. Describe what this service offers and its benefits.', 'myhome-core'),
            ]
        );

        $services->add_control(
            'link_type',
            [
                'label' => esc_html__('Link Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'default' => 'url',
                'options' => [
                    'url' => esc_html__('URL', 'myhome-core'),
                    'phone' => esc_html__('Phone', 'myhome-core'),
                    'email' => esc_html__('Email', 'myhome-core'),
                    'none' => esc_html__('None', 'myhome-core'),
                ],
            ]
        );

        $services->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'myhome-core'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'myhome-core'),
                'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                ],
                'condition' => [
                    'link_type' => 'url',
                ],
            ]
        );

        $services->add_control(
            'phone_number',
            [
                'label' => esc_html__('Phone Number', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => esc_html__('+1 (555) 123-4567', 'myhome-core'),
                'condition' => [
                    'link_type' => 'phone',
                ],
            ]
        );

        $services->add_control(
            'email_address',
            [
                'label' => esc_html__('Email Address', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => esc_html__('example@email.com', 'myhome-core'),
                'condition' => [
                    'link_type' => 'email',
                ],
            ]
        );

        $services->add_control(
            'open_in_new_window',
            [
                'label' => esc_html__('Open in New Window', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'default' => 'yes',
                'condition' => [
                    'link_type!' => 'none',
                ],
            ]
        );

        $services->add_control(
            'button_text',
            [
                'label' => esc_html__('Button Text', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Learn More', 'myhome-core'),
            ]
        );

        $this->add_control(
            'services',
            [
                'label' => esc_html__('Services', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $services->get_controls(),
                'default' => [
                    [
                        'title' => esc_html__('Call Us', 'myhome-core'),
                        'description' => esc_html__('Speak directly with one of our agents for immediate assistance', 'myhome-core'),
                        'button_text' => esc_html__('(123) 345-6789', 'myhome-core'),
                        'link_type' => 'phone',
                        'phone_number' => '+11233456789',
                        'icon' => [
                            'value' => 'fas fa-phone',
                            'library' => 'fa-solid',
                        ],
                    ],
                    [
                        'title' => esc_html__('Email Us', 'myhome-core'),
                        'description' => esc_html__('Send us your questions and we\'ll respond within 24 hours', 'myhome-core'),
                        'button_text' => esc_html__('support@myhome.com', 'myhome-core'),
                        'link_type' => 'email',
                        'email_address' => 'support@myhome.com',
                        'icon' => [
                            'value' => 'fas fa-envelope',
                            'library' => 'fa-solid',
                        ],
                    ],
                    [
                        'title' => esc_html__('Visit Our Office', 'myhome-core'),
                        'description' => esc_html__('Meet our team in person at our welcoming office space', 'myhome-core'),
                        'button_text' => esc_html__('Get Directions', 'myhome-core'),
                        'link_type' => 'url',
                        'link' => [
                            'url' => '#',
                            'is_external' => true,
                            'nofollow' => false,
                        ],
                        'icon' => [
                            'value' => 'fas fa-map-marker-alt',
                            'library' => 'fa-solid',
                        ],
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );
    }

    public function getServices(): Collection
    {
        $services = $this->get_settings_for_display('services');

        if (empty($services) || !is_array($services)) {
            return tdf_collect();
        }

        return tdf_collect($services);
    }
}