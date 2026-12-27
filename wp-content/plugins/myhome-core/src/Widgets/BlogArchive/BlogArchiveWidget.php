<?php

namespace Tangibledesign\MyHome\Widgets\BlogArchive;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

class BlogArchiveWidget extends \Tangibledesign\Framework\Widgets\BlogArchiveWidget
{
    public function getKey(): string
    {
        return 'blog_archive';
    }

    public function getName(): string
    {
        return esc_html__('Blog Archive', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addGeneralContentSection();

        $this->addGeneralStyleSection();

        $this->addCardStyleSections();
    }

    private function addGeneralContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addLimitControl();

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

        $this->endControlsSection();
    }

    public function showCategories(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_categories'));
    }

    private function addGeneralStyleSection(): void
    {
        $this->startStyleControlsSection('general_style', esc_html__('General', 'myhome-core'));

        $this->add_responsive_control(
            'cards_per_row',
            [
                'label' => esc_html__('Cards per Row', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1' => esc_html__('1', 'myhome-core'),
                    '2' => esc_html__('2', 'myhome-core'),
                    '3' => esc_html__('3', 'myhome-core'),
                    '4' => esc_html__('4', 'myhome-core'),
                    '5' => esc_html__('5', 'myhome-core'),
                ],
                'default' => '2',
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-archive__grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ],
            ]
        );

        $this->add_responsive_control(
            'row_gap',
            [
                'label' => esc_html__('Row Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-archive__grid' => 'grid-row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'column_gap',
            [
                'label' => esc_html__('Column Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-archive__grid' => 'grid-column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'disable_hover_shadow',
            [
                'label' => esc_html__('Disable Hover Elevation', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5' => '--mh-blog-post-card-v5-hover-shadow: none; --mh-blog-post-card-v5-hover-image-scale: 1;',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addCardStyleSections(): void
    {
        // Categories
        $this->startStyleControlsSection('categories_style', esc_html__('Categories', 'myhome-core'));

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'categories_typography',
                'selector' => '{{WRAPPER}} .myhome-blog-post-card-v5__categories, {{WRAPPER}} .myhome-blog-post-card-v5__category',
            ]
        );

        $this->add_control(
            'categories_text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__categories' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-blog-post-card-v5__category' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'categories_separator_color',
            [
                'label' => esc_html__('Separator Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__category:not(:last-child)::after' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->endControlsSection();

        // Post Name
        $this->startStyleControlsSection('post_name_style', esc_html__('Post Name', 'myhome-core'));

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'post_name_typography',
                'selector' => '{{WRAPPER}} .myhome-blog-post-card-heading-selector',
            ]
        );

        $this->endControlsSection();

        // Meta
        $this->startStyleControlsSection('meta_style', esc_html__('Meta', 'myhome-core'));

        $this->add_responsive_control(
            'meta_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__meta' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'meta_value_margin',
            [
                'label' => esc_html__('Meta Value - Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__meta-value' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();

        // Content
        $this->startStyleControlsSection('content_style', esc_html__('Content', 'myhome-core'));

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'content_border',
                'label' => esc_html__('Border', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-blog-post-card-v5__content',
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();

        // Text
        $this->startStyleControlsSection('text_style', esc_html__('Text', 'myhome-core'));

        $this->add_responsive_control(
            'text_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-text-selector' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'text_max_lines',
            [
                'label' => esc_html__('Max Lines', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 6,
                'step' => 1,
                'default' => 2,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5' => '--mh-blog-post-card-v5-text-lines: {{VALUE}};',
                ],
            ]
        );

        $this->endControlsSection();

        // Read More
        $this->startStyleControlsSection('read_more_style', esc_html__('Read More', 'myhome-core'));

        $this->add_responsive_control(
            'read_more_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__read-more' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }
}
