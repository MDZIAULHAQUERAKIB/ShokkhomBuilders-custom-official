<?php

namespace Tangibledesign\MyHome\Widgets\BlogPost;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BasePostSingleWidget;

class BlogPostContentWidget extends BasePostSingleWidget
{
    public function getKey(): string
    {
        return 'blog_post_content';
    }

    public function getName(): string
    {
        return esc_html__('Blog Post Content', 'myhome-core');
    }

    protected function loadTemplate(): void
    {
        get_template_part('templates/widgets/blog-post/blog_post_content');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();
        $this->addImageStyleSection();
        $this->addContentStyleSection();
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
            'show_featured_image',
            [
                'label' => esc_html__('Show Featured Image', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->end_controls_section();
    }

    public function showFeaturedImage(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_featured_image'));
    }

    private function addImageStyleSection(): void
    {
        $this->startStyleControlsSection('image_style_section', esc_html__('Featured Image', 'myhome-core'));

        $this->add_responsive_control(
            'image_aspect_ratio',
            [
                'label' => esc_html__('Aspect ratio', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1/1' => '1:1',
                    '4/3' => '4:3',
                    '16/9' => '16:9',
                    '3/2' => '3:2',
                    '2/1' => '2:1',
                    '3/1' => '3:1',
                    '3/4' => '3:4',
                    '9/16' => '9:16',
                    '2/3' => '2:3',
                    '1/2' => '1:2',
                ],
                'default' => '16/9',
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-content-widget__image img' => 'aspect-ratio: {{VALUE}};'
                ],
                'condition' => [
                    'show_featured_image' => '1',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-content-widget__image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'show_featured_image' => '1',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-content-widget__image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'show_featured_image' => '1',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addContentStyleSection(): void
    {
        $this->startStyleControlsSection('content_style_section', esc_html__('Content', 'myhome-core'));

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-content-widget__content' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-blog-content-widget__content',
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-content-widget__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-content-widget__content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->endControlsSection();
    }
}