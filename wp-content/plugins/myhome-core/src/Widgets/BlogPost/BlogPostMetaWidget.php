<?php

namespace Tangibledesign\MyHome\Widgets\BlogPost;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BasePostSingleWidget;

class BlogPostMetaWidget extends BasePostSingleWidget
{
    public function getKey(): string
    {
        return 'blog_post_meta';
    }

    public function getName(): string
    {
        return esc_html__('Blog Post Meta', 'myhome-core');
    }

    protected function loadTemplate(): void
    {
        get_template_part('templates/widgets/blog-post/blog_post_meta');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();
        $this->addStyleSection();
    }

    private function addContentSection(): void
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'myhome-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_author',
            [
                'label' => esc_html__('Show Author', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'show_avatar',
            [
                'label' => esc_html__('Show Author Avatar', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '1',
                'condition' => [
                    'show_author' => '1',
                ],
            ]
        );

        $this->add_control(
            'show_date',
            [
                'label' => esc_html__('Show Date', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'show_comments',
            [
                'label' => esc_html__('Show Comments', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->end_controls_section();
    }

    private function addStyleSection(): void
    {
        $this->startStyleControlsSection('meta_style', esc_html__('Meta Style', 'myhome-core'));

        $this->add_responsive_control(
            'alignment',
            [
                'label' => esc_html__('Alignment', 'myhome-core'),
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
                    '{{WRAPPER}} .myhome-blog-meta-widget' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'gap',
            [
                'label' => esc_html__('Items Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-meta-widget' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .myhome-blog-meta-widget__item',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-meta-widget__item' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_heading',
            [
                'label' => esc_html__('Icons', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Icon Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 30,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 16,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-meta-widget__icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-blog-meta-widget__icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-meta-widget__icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-blog-meta-widget__icon svg' => 'stroke: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_spacing',
            [
                'label' => esc_html__('Icon Spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-meta-widget__icon' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'avatar_heading',
            [
                'label' => esc_html__('Author Avatar', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'show_author' => '1',
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->add_responsive_control(
            'avatar_size',
            [
                'label' => esc_html__('Avatar Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 60,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 32,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-meta-widget__avatar' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_author' => '1',
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->add_control(
            'avatar_background_color',
            [
                'label' => esc_html__('Avatar Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '#DAA520',
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-meta-widget__avatar' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'show_author' => '1',
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->add_control(
            'avatar_text_color',
            [
                'label' => esc_html__('Avatar Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-meta-widget__avatar' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_author' => '1',
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->add_control(
            'avatar_border_radius',
            [
                'label' => esc_html__('Avatar Border Radius', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 50,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-meta-widget__avatar' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_author' => '1',
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->add_responsive_control(
            'avatar_spacing',
            [
                'label' => esc_html__('Avatar Spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-meta-widget__avatar' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_author' => '1',
                    'show_avatar' => '1',
                ],
            ]
        );

        $this->endControlsSection();
    }
}
