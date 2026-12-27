<?php

namespace Tangibledesign\MyHome\Widgets\BlogArchive;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Category;
use Tangibledesign\Framework\Widgets\Helpers\BasePostArchiveWidget;

class BlogCategoriesArchiveWidget extends BasePostArchiveWidget
{
    public function getKey(): string
    {
        return 'blog_categories_archive';
    }

    public function getName(): string
    {
        return esc_html__('Blog Categories Archive', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();
        $this->addStyleSection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->add_control(
            'all_posts_label',
            [
                'label' => esc_html__('All Posts Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('All Posts', 'myhome-core'),
            ]
        );

        $this->add_control(
            'hide_empty_categories',
            [
                'label' => esc_html__('Hide Empty Categories', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'order_by',
            [
                'label' => esc_html__('Order By', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'name' => esc_html__('Name', 'myhome-core'),
                    'count' => esc_html__('Count', 'myhome-core'),
                    'id' => esc_html__('ID', 'myhome-core'),
                ],
                'default' => 'name',
            ]
        );

        $this->endControlsSection();
    }

    private function addStyleSection(): void
    {
        $this->startStyleControlsSection('categories_style', esc_html__('Categories Style', 'myhome-core'));

        $this->add_responsive_control(
            'gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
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
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-categories-archive' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-categories-archive__category' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-categories-archive__category' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .myhome-blog-categories-archive__category',
            ]
        );

        $this->start_controls_tabs('category_tabs');

        // Normal state
        $this->start_controls_tab(
            'category_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'normal_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-categories-archive__category' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'normal_text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-categories-archive__category' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'normal_border',
                'selector' => '{{WRAPPER}} .myhome-blog-categories-archive__category',
            ]
        );

        $this->end_controls_tab();

        // Hover state
        $this->start_controls_tab(
            'category_hover',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'hover_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-categories-archive__category:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'hover_text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-categories-archive__category:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'hover_border',
                'selector' => '{{WRAPPER}} .myhome-blog-categories-archive__category:hover',
            ]
        );

        $this->end_controls_tab();

        // Active state
        $this->start_controls_tab(
            'category_active',
            [
                'label' => esc_html__('Active', 'myhome-core'),
            ]
        );

        $this->add_control(
            'active_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-categories-archive__category--active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'active_text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-categories-archive__category--active' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'active_border',
                'selector' => '{{WRAPPER}} .myhome-blog-categories-archive__category--active',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    public function getCategories(): Collection
    {
        $args = [
            'taxonomy' => 'category',
            'hide_empty' => $this->hideEmptyCategories(),
        ];

        $orderBy = $this->getOrderBy();
        if ($orderBy === 'count') {
            $args['orderby'] = 'count';
            $args['order'] = 'DESC';
        } elseif ($orderBy === 'name') {
            $args['orderby'] = 'name';
            $args['order'] = 'ASC';
        } elseif ($orderBy === 'id') {
            $args['orderby'] = 'id';
            $args['order'] = 'ASC';
        }

        return tdf_collect(get_categories($args))->map(static function ($category) {
            return new Category($category);
        });
    }

    public function getAllPostsLabel(): string
    {
        $label = (string)$this->get_settings_for_display('all_posts_label');
        return !empty($label) ? $label : esc_html__('All Posts', 'myhome-core');
    }

    private function hideEmptyCategories(): bool
    {
        return !empty((int)$this->get_settings_for_display('hide_empty_categories'));
    }

    private function getOrderBy(): string
    {
        $orderBy = (string)$this->get_settings_for_display('order_by');
        if (!in_array($orderBy, ['name', 'count', 'id'], true)) {
            return 'name';
        }
        return $orderBy;
    }

    public function getActiveCategory(): ?int
    {
        if (is_category()) {
            return get_queried_object_id();
        }
        return null;
    }

    public function isAllPostsActive(): bool
    {
        return is_home() || (is_archive() && !is_category());
    }
}