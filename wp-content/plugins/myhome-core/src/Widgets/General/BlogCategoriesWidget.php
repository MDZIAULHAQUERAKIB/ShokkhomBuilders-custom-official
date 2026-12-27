<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Category;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;

class BlogCategoriesWidget extends BaseGeneralWidget
{
    public function getKey(): string
    {
        return 'blog_categories';
    }

    public function getName(): string
    {
        return esc_html__('Blog Categories', 'myhome-core');
    }

    public function getCategories(): Collection
    {
        return tdf_collect(get_categories($this->getQueryCategoriesArgs()))->map(static function ($category) {
            return new Category($category);
        });
    }

    private function getQueryCategoriesArgs(): array
    {
        $args = [
            'taxonomy' => 'category',
        ];

        if (!$this->includeSubcategories()) {
            $args['parent'] = 0;
        }

        $args['hide_empty'] = $this->hideEmptyCategories();

        if ($this->orderCategoriesBy() === 'count') {
            $args['orderby'] = 'count';
            $args['order'] = 'DESC';
        }

        if ($this->orderCategoriesBy() === 'name') {
            $args['orderby'] = 'name';
            $args['order'] = 'ASC';
        }

        if ($this->orderCategoriesBy() === 'id') {
            $args['orderby'] = 'id';
            $args['order'] = 'ASC';
        }

        $limit = $this->getLimit();
        if (!empty($limit)) {
            $args['number'] = $limit;
        }

        return apply_filters(tdf_prefix() . '/widget/blog_categories/args', $args);
    }

    protected function register_controls(): void
    {
        $this->addGeneralContentSection();

        $this->addGeneralStyleSection();

        $this->addLabelStyleSection();

        $this->addCategoryStyleSection();
    }

    private function addGeneralStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->addContentMarginControl();

        $this->endControlsSection();
    }

    private function addLabelStyleSection(): void
    {
        $this->startStyleControlsSection('label_style', esc_html__('Label', 'myhome-core'));

        $this->add_control(
            'label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-widget__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'label_typography',
                'selector' => '{{WRAPPER}} .myhome-sidebar-widget__label',
            ]
        );

        $this->endControlsSection();
    }

    private function addCategoryStyleSection(): void
    {
        $this->startStyleControlsSection('category_style', esc_html__('Category', 'myhome-core'));

        $this->add_control(
            'category_name_heading',
            [
                'label' => esc_html__('Name', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('category_name_tabs');

        $this->start_controls_tab('category_name_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'name_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-list__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'name_typography',
                'selector' => '{{WRAPPER}} .myhome-sidebar-list__label',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('category_name_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'name_hover_color',
            [
                'label' => esc_html__('Hover color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-list__item:hover .myhome-sidebar-list__label' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-sidebar-list__item:hover .myhome-sidebar-list__label:before' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->addNumberStyleControls();

        $this->endControlsSection();
    }

    private function addGeneralContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addCustomLabelControl();

        $this->addLimitControl();

        $this->addControlOnlyMainCategories();

        $this->addHideEmptyCategoriesControl();

        $this->addOrderCategoriesByControl();

        $this->endControlsSection();
    }

    private function addCustomLabelControl(): void
    {
        $this->add_control(
            'label',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => esc_html__('Categories', 'myhome-core'),
            ]
        );
    }

    public function getLabel(): string
    {
        $customLabel = (string)$this->get_settings_for_display('label');
        if (empty($customLabel)) {
            return tdf_string('categories');
        }

        return $customLabel;
    }

    private function addLimitControl(): void
    {
        $this->add_control(
            'limit',
            [
                'label' => esc_html__('Limit', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
            ]
        );
    }

    private function getLimit(): int
    {
        return (int)$this->get_settings_for_display('limit');
    }

    private function addNumberStyleControls(): void
    {
        $this->add_control(
            'number_heading',
            [
                'label' => esc_html__('Number', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'number_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-list__count' => 'color: {{VALUE}};'
                ]
            ]
        );
    }

    private function addControlOnlyMainCategories(): void
    {
        $this->add_control(
            'only_main_categories',
            [
                'label' => esc_html__('Only Main Categories', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => '1',
                'default' => '0',
            ]
        );
    }

    private function includeSubcategories(): bool
    {
        return empty((int)$this->get_settings_for_display('only_main_categories'));
    }

    private function addHideEmptyCategoriesControl(): void
    {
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
    }

    private function hideEmptyCategories(): bool
    {
        return !empty((int)$this->get_settings_for_display('hide_empty_categories'));
    }

    private function addOrderCategoriesByControl(): void
    {
        $this->add_control(
            'order_categories_by',
            [
                'label' => esc_html__('Order Categories By', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'name' => esc_html__('Name', 'myhome-core'),
                    'count' => esc_html__('Count', 'myhome-core'),
                    'id' => esc_html__('ID', 'myhome-core'),
                ],
                'default' => 'name',
            ]
        );
    }

    private function orderCategoriesBy(): string
    {
        $orderBy = (string)$this->get_settings_for_display('order_categories_by');
        if (!in_array($orderBy, ['name', 'count', 'id'], true)) {
            return 'name';
        }

        return $orderBy;
    }

    private function addContentMarginControl(): void
    {
        $this->add_control(
            'content_margin_heading',
            [
                'label' => esc_html__('Content', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-widget__content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
    }
}