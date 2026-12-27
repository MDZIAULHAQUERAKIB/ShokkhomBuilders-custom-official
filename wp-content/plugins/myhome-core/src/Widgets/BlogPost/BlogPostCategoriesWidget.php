<?php

namespace Tangibledesign\MyHome\Widgets\BlogPost;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Widgets\Helpers\BasePostSingleWidget;

class BlogPostCategoriesWidget extends BasePostSingleWidget
{
    public function getKey(): string
    {
        return 'blog_post_categories';
    }

    public function getName(): string
    {
        return esc_html__('Blog Post Categories', 'myhome-core');
    }

    protected function loadTemplate(): void
    {
        get_template_part('templates/widgets/blog-post/blog_post_categories');
    }

    public function getCategories(): Collection
    {
        $blogPost = $this->getBlogPost();
        if (!$blogPost) {
            return tdf_collect();
        }
        return $blogPost->getCategories();
    }

    protected function register_controls(): void
    {
        $this->addStyleSection();
    }

    private function addStyleSection(): void
    {
        $this->startStyleControlsSection('categories_style', esc_html__('Categories', 'myhome-core'));

        $this->add_responsive_control(
            'alignment',
            [
                'label' => esc_html__('Alignment', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'default' => 'flex-start',
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Left', 'myhome-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'myhome-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Right', 'myhome-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-categories-widget' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'separator_spacing',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-categories-widget__category:not(:first-child)::before' => 'margin: 0 {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .myhome-blog-post-categories-widget__category',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-categories-widget' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-blog-post-categories-widget__category' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'hover_color',
            [
                'label' => esc_html__('Hover Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-categories-widget__category:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'separator_color',
            [
                'label' => esc_html__('Separator Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-categories-widget__category:not(:first-child)::before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->endControlsSection();
    }
}
