<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Widgets\General\BlogPostsWidget;

class BlogPostListWidget extends BlogPostsWidget
{
    public function getKey(): string
    {
        return 'blog_post_list';
    }

    public function getName(): string
    {
        return esc_html__('Blog Post List', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addGeneralStyleSection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addQueryBlogPostsControls();

        $this->add_control(
            'show_categories',
            [
                'label' => esc_html__('Show Categories', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'show_read_more',
            [
                'label' => esc_html__('Show Read More Button', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->endControlsSection();
    }

    private function addGeneralStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->add_responsive_control(
            'columns',
            [
                'label' => esc_html__('Columns', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'default' => '4',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-list' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));'
                ],
            ]
        );

        $this->add_responsive_control(
            'cols_gap',
            [
                'label' => esc_html__('Columns Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-list' => 'grid-column-gap: {{SIZE}}{{UNIT}};'
                ],
            ]
        );

        $this->add_responsive_control(
            'rows_gap',
            [
                'label' => esc_html__('Rows Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-list' => 'grid-row-gap: {{SIZE}}{{UNIT}};'
                ],
            ]
        );

        $this->add_responsive_control(
            'image_aspect_ratio',
            [
                'label' => esc_html__('Image Aspect Ratio', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    '' => esc_html__('Default', 'myhome-core'),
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
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__image img' => 'aspect-ratio: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'title_max_lines',
            [
                'label' => esc_html__('Title Max Lines', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 6,
                'step' => 1,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__heading' => 'display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: {{VALUE}}; overflow: hidden;',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'meta_margin',
            [
                'label' => esc_html__('Meta Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__meta' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->endControlsSection();
    }

    public function showCategories(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_categories'));
    }

    public function showReadMoreButton(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_read_more'));
    }
}