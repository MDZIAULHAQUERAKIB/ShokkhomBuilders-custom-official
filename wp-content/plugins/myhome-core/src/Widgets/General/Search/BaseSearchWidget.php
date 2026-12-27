<?php

namespace Tangibledesign\MyHome\Widgets\General\Search;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Models\Field\LocationField;

abstract class BaseSearchWidget extends \Tangibledesign\Framework\Widgets\General\SearchWidget implements HasResults
{
    protected ?LocationField $locationField = null;

    /**
     * @var bool
     */
    protected $map = false;

    protected function addBasicSearchControls(): void
    {
        $this->addLimitControl(esc_html__('Listings Per Page', 'myhome-core'));

        $this->addHideSearchResultsBarControl();

        $this->addInitialViewControl();

        $this->addShowViewSelectorControl();

        $this->addGridControls();
    }

    public function isRowView(): bool
    {
        return $this->getInitialTemplate() === 'templates/widgets/general/search/partials/search_results_row';
    }

    public function isCardView(): bool
    {
        return $this->getInitialTemplate() === 'templates/widgets/general/search/partials/search_results_card';
    }

    protected function addHideSearchResultsBarControl(): void
    {
        $this->add_control(
            'hide_search_results_bar',
            [
                'label' => esc_html__('Hide Search Results Bar', 'myhome-core'),
                'label_block' => true,
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );
    }

    /**
     * @return bool
     */
    public function hideSearchResultsBar(): bool
    {
        return !empty($this->get_settings_for_display('hide_search_results_bar'));
    }

    protected function addInitialViewControl(): void
    {
        $this->add_control(
            'initial_view',
            [
                'label' => esc_html__('Initial View', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'card' => esc_html__('Card', 'myhome-core'),
                    'row' => esc_html__('Row', 'myhome-core'),
                ],
                'default' => 'row',
            ]
        );
    }

    protected function addShowViewSelectorControl(): void
    {
        $this->add_control(
            'show_view_selector',
            [
                'label' => esc_html__('Display View Selector (grid /list)', 'myhome-core'),
                'label_block' => true,
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );
    }

    public function showViewSelector(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_view_selector'));
    }

    protected function addGridControls(): void
    {
        $this->addGridColumnsControl();

        $this->addGridGapControls();
    }

    protected function addGridColumnsControl(): void
    {
        $this->add_responsive_control(
            'columns',
            [
                'label' => esc_html__('Columns (Cards)', 'myhome-core'),
                'type' => Controls_Manager::SELECT2,
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-grid--cards' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ]
            ]
        );
    }

    protected function addGridGapControls(): void
    {
        $this->add_responsive_control(
            'column_gap',
            [
                'label' => esc_html__('Columns Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-grid--cards' => 'grid-column-gap: {{VALUE}}px;'
                ]
            ]
        );

        $this->add_responsive_control(
            'row_gap',
            [
                'label' => esc_html__('Rows Gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-grid--rows' => 'grid-row-gap: {{VALUE}}px;',
                    '{{WRAPPER}} .myhome-listing-grid--rows-v2' => 'grid-row-gap: {{VALUE}}px;',
                    '{{WRAPPER}} .myhome-listing-grid--cards' => 'grid-row-gap: {{VALUE}}px;',
                ]
            ]
        );
    }

    protected function getTemplateFromUrl(): string
    {
        $view = $_GET[tdf_slug('view')] ?? '';

        if ($view === tdf_slug('row')) {
            return 'row';
        }

        if ($view === tdf_slug('card')) {
            return 'card';
        }

        return '';
    }

    protected function getViewFromSettings(): string
    {
        $view = $this->get_settings_for_display('initial_view');
        if ($view === 'row') {
            return $view;
        }

        return 'card';
    }

    public function getInitialTemplate(): string
    {
        $view = $this->getTemplateFromUrl();
        if (empty($view)) {
            $view = $this->getViewFromSettings();
        }

        if ($view === 'card') {
            return 'templates/widgets/general/search/partials/search_results_card';
        }

        return 'templates/widgets/general/search/partials/search_results_row';
    }

    public function getCardTemplatePath(): string
    {
        return 'templates/widgets/general/search/partials/search_results_card';
    }

    public function getRowCardTemplatePath(): string
    {
        return 'templates/widgets/general/search/partials/search_results_row';
    }


    protected function addPrimaryFieldsControls(): void
    {
        $this->add_control(
            'primary_fields_heading',
            [
                'label' => esc_html__('Primary fields', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'primary_fields_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__primary-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ],
            ]
        );

        $this->add_control(
            'primary_fields_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__primary-wrapper' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'primary_fields_col_gap',
            [
                'label' => esc_html__('Columns gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__primary' => 'grid-column-gap: {{VALUE}}px;',
                ]
            ]
        );

        $this->add_responsive_control(
            'primary_fields_row_gap',
            [
                'label' => esc_html__('Rows gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__primary' => 'grid-row-gap: {{VALUE}}px;',
                ]
            ]
        );

        $columnsOptions = [
            '' => esc_html__('Default', 'myhome-core'),
            'auto-fit' => esc_html__('Auto (Fit)', 'myhome-core'),
            '1' => '1',
            '2' => '2',
            '3' => '3',
            '4' => '4',
            '5' => '5',
            '6' => '6',
        ];

        $this->add_responsive_control(
            'primary_fields_columns',
            [
                'label' => esc_html__('Field Columns', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => $columnsOptions,
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__primary' => '{{VALUE}}',
                ],
                'selectors_dictionary' => [
                    '' => '',
                    'auto-fit' => '--mh-primary-columns: auto-fit; --mh-primary-min-width-auto: var(--mh-primary-min-width);',
                    '1' => '--mh-primary-columns: 1; --mh-primary-min-width-auto: 0px;',
                    '2' => '--mh-primary-columns: 2; --mh-primary-min-width-auto: 0px;',
                    '3' => '--mh-primary-columns: 3; --mh-primary-min-width-auto: 0px;',
                    '4' => '--mh-primary-columns: 4; --mh-primary-min-width-auto: 0px;',
                    '5' => '--mh-primary-columns: 5; --mh-primary-min-width-auto: 0px;',
                    '6' => '--mh-primary-columns: 6; --mh-primary-min-width-auto: 0px;',
                ],
            ]
        );

        $this->add_responsive_control(
            'primary_fields_min_width',
            [
                'label' => esc_html__('Field Min Width (px)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 600,
                        'step' => 5,
                    ],
                ],
                'default' => [
                    'size' => 450,
                    'unit' => 'px',
                ],
                'tablet_default' => [
                    'size' => 330,
                    'unit' => 'px',
                ],
                'mobile_default' => [
                    'size' => 0,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__primary' => '--mh-primary-min-width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'primary_fields_columns' => ['', 'auto-fit'],
                ],
            ]
        );
    }

    protected function addSecondaryFieldsControls(): void
    {
        $this->add_control(
            'secondary_fields_heading',
            [
                'label' => esc_html__('Secondary fields', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'secondary_fields_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__secondary-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ],
            ]
        );

        $this->add_control(
            'secondary_fields_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__secondary-wrapper' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'secondary_fields_col_gap',
            [
                'label' => esc_html__('Columns gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__secondary' => 'grid-column-gap: {{VALUE}}px;',
                ]
            ]
        );

        $this->add_responsive_control(
            'secondary_fields_row_gap',
            [
                'label' => esc_html__('Rows gap (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'selectors' => [
                    '{{WRAPPER}} .myhome-main-search-form__secondary' => 'grid-row-gap: {{VALUE}}px;',
                ]
            ]
        );
    }

    protected function addResultsControls(): void
    {
        $this->add_control(
            'results_heading',
            [
                'label' => esc_html__('Results', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'results_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-results' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ],
            ]
        );

        $this->add_control(
            'results_number_color',
            [
                'label' => esc_html__('Results number', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-results__results-number' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'results_title_color',
            [
                'label' => esc_html__('Results title', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-results__title' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'results_description_heading',
            [
                'label' => esc_html__('Results Description', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'results_description_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-results__description' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'results_description_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-search-results__description',
            ]
        );
    }
}
