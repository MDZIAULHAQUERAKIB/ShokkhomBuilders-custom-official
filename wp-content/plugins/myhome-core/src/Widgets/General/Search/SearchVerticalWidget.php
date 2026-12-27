<?php

namespace Tangibledesign\MyHome\Widgets\General\Search;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Search\SearchField;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\FieldStyleSection;
use Tangibledesign\MyHome\Widgets\Helpers\HasBreadcrumbs;

class SearchVerticalWidget extends BaseSearchWidget implements HasSidebarFields, HasPrimaryFields
{
    use ViewSelectorStyleSection;
    use SearchFiltersControls;
    use FieldStyleSection;
    use HasBreadcrumbs;

    public function getKey(): string
    {
        return 'search_vertical';
    }

    public function getName(): string
    {
        return esc_html__('Search Vertical', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addStickySidebarControl();

        $this->addBasicSearchControls();

        $this->addShowSearchFiltersControl();

        $this->endControlsSection();

        $this->addPrimaryFieldsSection();

        $this->addSidebarFieldsSection();

        $this->addSortBySection();

        $this->addGeneralStyleSection();

        $this->addSidebarStyleSection();

        $this->addViewSelectorStyleSection();

        $this->addSearchFilterStyleSection();

        $this->addFieldStyleSection();

        $this->addBreadcrumbsStyleSection();
    }

    private function addPrimaryFieldsSection(): void
    {
        $this->startContentControlsSection('primary_fields_section', esc_html__('Primary fields', 'myhome-core'));

        $fields = new Repeater();

        $this->addSearchFieldsControls($fields);

        $this->add_control(
            'primary_fields',
            [
                'label' => esc_html__('Fields', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $fields->get_controls(),
                'prevent_empty' => false,
                'title_field' => "<# "
                    . "let labels = " . json_encode($this->getFieldOptions()) . "; "
                    . "let label = labels[field]; "
                    . "#>"
                    . "{{{ label }}}",
            ]
        );

        $this->endControlsSection();
    }

    protected function addPrimaryFieldsControls(): void
    {
        parent::addPrimaryFieldsControls();

        $this->add_control(
            'primary_range_separator_heading',
            [
                'label' => esc_html__('Range separator', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'primary_range_separator_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__primary .myhome-range-field__separator' => 'color: {{VALUE}};',
                ],
            ]
        );
    }

    private function addSidebarFieldsSection(): void
    {
        $this->startContentControlsSection('sidebar_fields_section', esc_html__('Sidebar fields', 'myhome-core'));

        $fields = new Repeater();

        $fields->add_control(
            'field',
            [
                'label' => tdf_admin_string('field'),
                'type' => Controls_Manager::SELECT,
                'options' => $this->getFieldOptions(),
            ]
        );

        $this->addTaxonomyFieldSettings($fields, true);

        $this->addNumberFieldSettings($fields, true);

        $this->addPriceFieldSettings($fields, true);

        $this->addTextFieldSettings($fields);

        $this->addLocationFieldSettings($fields);

        $this->addKeywordFieldSettings($fields);

        $this->add_control(
            'sidebar_fields',
            [
                'label' => esc_html__('Fields', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $fields->get_controls(),
                'prevent_empty' => false,
                'title_field' => "<# "
                    . "let labels = " . json_encode($this->getFieldOptions()) . "; "
                    . "let label = labels[field]; "
                    . "#>"
                    . "{{{ label }}}",
            ]
        );

        $this->endControlsSection();
    }

    /**
     * @return Collection|SearchField[]
     */
    public function getSidebarFields(): Collection
    {
        return $this->getSearchFields('sidebar_fields');
    }

    /**
     * @return Collection|SearchField[]
     */
    public function getPrimaryFields(): Collection
    {
        return $this->getSearchFields('primary_fields');
    }

    private function addSidebarStyleSection(): void
    {
        $this->startStyleControlsSection('search_sidebar_style', esc_html__('Sidebar', 'myhome-core'));

        $this->add_responsive_control(
            'sidebar_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors' => [
                    ':root' => '--mh-search-sidebar-width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-search-v2' => '--mh-search-sidebar-width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-search-v2__sidebar' => '--mh-search-sidebar-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'sidebar_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-sidebar' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'sidebar_border_color',
            [
                'label' => esc_html__('Border color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-sidebar' => 'border-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'sidebar_border_radius',
            [
                'label' => esc_html__('Border radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-sidebar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'sidebar_padding_top',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-sidebar' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'sidebar_active_option_color',
            [
                'label' => esc_html__('Active option', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-sidebar .myhome-checkbox--checked' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-sidebar .myhome-radio--active' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-sidebar .myhome-radio--active:before' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-sidebar .myhome-search-panel__item:hover .myhome-radio' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-sidebar .myhome-search-panel__item:hover .myhome-search-panel__item-label' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-sidebar .myhome-search-panel__item--active .myhome-search-panel__item-label' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-sidebar .myhome-search-panel__term-item-icon path' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-sidebar .myhome-search-panel__term-item span' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-sidebar .myhome-search-panel__term-item span:before' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'sidebar_field_label_heading',
            [
                'label' => esc_html__('Field label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'sidebar_field_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-panel__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'sidebar_field_label_typo',
                'selector' => '{{WRAPPER}} .myhome-search-panel__label',
            ]
        );

        $this->add_control(
            'sidebar_field_dot_heading',
            [
                'label' => esc_html__('Label dot', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'sidebar_field_dot_color',
            [
                'label' => esc_html__('Inactive', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-panel__circle:not(.myhome-search-panel__circle--active)' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'sidebar_field_label_padding',
            [
                'label' => esc_html__('Label padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-panel__top' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'sidebar_field_dot_active_color',
            [
                'label' => esc_html__('Active', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-panel__circle--active' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'sidebar_field_content_padding',
            [
                'label' => esc_html__('Field padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-panel__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'sidebar_field_separator_heading',
            [
                'label' => esc_html__('Separator', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'sidebar_field_separator_show',
            [
                'label' => esc_html__('Show', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => '',
                'prefix_class' => 'myhome-search-vertical--sidebar-separator-',
                'selectors' => [
                    '{{WRAPPER}}.myhome-search-vertical--sidebar-separator-yes .myhome-search-sidebar > .myhome-search-form-field:not(:last-child)' => 'padding-bottom: 24px;',
                    '{{WRAPPER}}.myhome-search-vertical--sidebar-separator-yes .myhome-search-sidebar > .myhome-search-form-field:not(:last-child)::after' => 'content: ""; display: block; height: 1px; margin: 0 24px; background: var(--e-global-color-lcolor3);',
                ],
            ]
        );

        $this->add_responsive_control(
            'sidebar_field_separator_spacing',
            [
                'label' => esc_html__('Spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 24,
                ],
                'condition' => [
                    'sidebar_field_separator_show' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}}.myhome-search-vertical--sidebar-separator-yes .myhome-search-sidebar > .myhome-search-form-field:not(:last-child)' => 'padding-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'sidebar_field_separator_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'condition' => [
                    'sidebar_field_separator_show' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}}.myhome-search-vertical--sidebar-separator-yes .myhome-search-sidebar > .myhome-search-form-field:not(:last-child)::after' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'sidebar_field_count_heading',
            [
                'label' => esc_html__('Field count', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'sidebar_field_count_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-panel__item-count' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'sidebar_field_count_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-panel__item-count' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->endControlsSection();
    }

    private function addGeneralStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->addPrimaryFieldsControls();

        $this->addResultsControls();

        $this->add_responsive_control(
            'content_gap',
            [
                'label' => esc_html__('Content gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-v2__content' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'results_toolbar_height_mode',
            [
                'label' => esc_html__('Results toolbar height', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__('Default', 'myhome-core'),
                    'auto' => esc_html__('Auto', 'myhome-core'),
                    'custom' => esc_html__('Custom', 'myhome-core'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-results__row-right' => '{{VALUE}}',
                ],
                'selectors_dictionary' => [
                    'auto' => '--mh-search-results-row-right-height: auto;',
                ],
            ]
        );

        $this->add_responsive_control(
            'results_toolbar_height',
            [
                'label' => esc_html__('Custom height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'condition' => [
                    'results_toolbar_height_mode' => 'custom',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-results__row-right' => '--mh-search-results-row-right-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    protected function render(): void
    {
        parent::render();

        $this->renderCustomFieldStyles();
    }

    private function addStickySidebarControl(): void
    {
        $this->add_control(
            'sticky_sidebar',
            [
                'label' => esc_html__('Sticky Sidebar', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );
    }

    public function isStickySidebar(): bool
    {
        return !empty((int)$this->get_settings_for_display('sticky_sidebar'));
    }

    private function addBreadcrumbsStyleSection(): void
    {
        $this->startStyleControlsSection('breadcrumbs_style', esc_html__('Breadcrumbs', 'myhome-core'));

        $this->add_control(
            'breadcrumbs_separator_color',
            [
                'label' => esc_html__('Separator Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-v2__breadcrumbs .myhome-breadcrumbs__separator path' => 'fill: {{VALUE}};'
                ]
            ]
        );

        $this->add_control(
            'breadcrumbs_item_heading',
            [
                'label' => esc_html__('Item', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'breadcrumbs_item_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-search-v2__breadcrumbs .myhome-breadcrumbs__item',
            ]
        );

        $this->start_controls_tabs('breadcrumbs_item_tabs');

        $this->start_controls_tab('breadcrumbs_item_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'breadcrumbs_item_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-v2__breadcrumbs .myhome-breadcrumbs__item:not(:last-child)' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('breadcrumbs_item_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'breadcrumbs_item_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-v2__breadcrumbs .myhome-breadcrumbs__item:not(:last-child):hover' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'breadcrumbs_current_item_heading',
            [
                'label' => esc_html__('Current Item', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->start_controls_tabs('breadcrumbs_current_item_tabs');

        $this->start_controls_tab('breadcrumbs_current_item_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'breadcrumbs_current_item_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-v2__breadcrumbs .myhome-breadcrumbs__item:last-child' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('breadcrumbs_current_item_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'breadcrumbs_current_item_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-v2__breadcrumbs .myhome-breadcrumbs__item:last-child:hover' => 'color: {{VALUE}};'
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }
}
