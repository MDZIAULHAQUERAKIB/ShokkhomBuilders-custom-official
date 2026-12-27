<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Exception;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Term\CustomTerm;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields\SearchFieldsControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\FieldStyleSection;

class SearchFormWidget extends BaseGeneralWidget
{
    use SearchFieldsControl;
    use FieldStyleSection;

    /**
     * @param $data
     * @param $args
     * @throws Exception
     */
    public function __construct($data = [], $args = null)
    {
        parent::__construct($data, $args);

        $this->registerMapDeps();
    }

    public function getKey(): string
    {
        return 'search_form';
    }

    public function getName(): string
    {
        return esc_html__('Search form', 'myhome-core');
    }

    public function get_script_depends(): array
    {
        return $this->getMapScriptDeps();
    }

    protected function register_controls(): void
    {
        $this->addSearchFormControls();

        $this->addStyleSection();

        $this->addTabsStyleSection();

        $this->addFieldStyleSection('.myhome-search-form');

        $this->addButtonStyleSection();
    }

    /**
     * Returns dependency terms selected by provided initial filters.
     * Mirrors logic from framework SearchWidget for consistency.
     *
     * @param array $initialFilters
     * @return Collection
     */
    public function getSelectedDependencyTerms(array $initialFilters): Collection
    {
        $selectedTermIds = [];

        tdf_collect($initialFilters)
            ->filter(static function ($filter) {
                return isset($filter['type']) && $filter['type'] === 'taxonomy' && !empty($filter['values']);
            })
            ->each(static function ($filter) use (&$selectedTermIds) {
                foreach ($filter['values'] as $termId) {
                    $selectedTermIds[] = (int)$termId;
                }
            });

        /** @noinspection NullPointerExceptionInspection */
        return tdf_app('dependency_terms')->filter(static function ($term) use ($selectedTermIds) {
            /* @var CustomTerm $term */
            return in_array($term->getId(), $selectedTermIds, true);
        });
    }

    private function addTabsStyleSection(): void
    {
        $this->startStyleControlsSection('tabs', esc_html__('Tabs', 'myhome-core'));

        $this->add_responsive_control(
            'tabs_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tabs' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tabs_min_width',
            [
                'label' => esc_html__('Min Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tab' => 'min-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tabs_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tabs' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-search-form__tab' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tabs_offset_left',
            [
                'label' => esc_html__('Offset Left', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tabs' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tabs_alignment',
            [
                'label' => esc_html__('Alignment', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => tdf_admin_string('left'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => tdf_admin_string('center'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'flex-end' => [
                        'title' => tdf_admin_string('right'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tabs-wrapper' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tabs_item_margin',
            [
                'label' => esc_html__('Tab Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tab' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tabs_item_padding',
            [
                'label' => esc_html__('Tab Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tab' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'tabs_underline_show',
            [
                'label' => esc_html__('Underline', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => '',
                'prefix_class' => 'myhome-search-form--tabs-underline-',
                'selectors' => [
                    '{{WRAPPER}}.myhome-search-form--tabs-underline-yes .myhome-search-form__tabs-wrapper' => 'position: relative;',
                    '{{WRAPPER}}.myhome-search-form--tabs-underline-yes .myhome-search-form__tabs' => 'z-index: 1;',
                    '{{WRAPPER}}.myhome-search-form--tabs-underline-yes .myhome-search-form__tabs-wrapper::after' => 'content: ""; display: block; width: 100%; height: 1px; background: var(--e-global-color-lcolor3); position: absolute; bottom: 0; left: 0; z-index: 0;',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_style_tabs');

        $this->start_controls_tab('tabs_style_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'tabs_text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tab' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tabs_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-search-form__tab',
            ]
        );

        $this->add_control(
            'tabs_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(255, 255, 255, 0.8)',
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tab' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'tabs_border',
                'selector' => '{{WRAPPER}} .myhome-search-form__tab',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('tabs_style_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'tabs_hover_text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tab:not(.myhome-search-form__tab--active):hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tabs_hover_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-search-form__tab:not(.myhome-search-form__tab--active):hover',
            ]
        );

        $this->add_control(
            'tabs_hover_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tab:not(.myhome-search-form__tab--active):hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'tabs_hover_border',
                'selector' => '{{WRAPPER}} .myhome-search-form__tab:not(.myhome-search-form__tab--active):hover',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('tabs_style_active', ['label' => esc_html__('Active', 'myhome-core')]);

        $this->add_control(
            'tabs_active_text_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'default' => 'var(--e-global-color-lprimary1)',
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tab--active' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tabs_active_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-search-form__tab--active',
            ]
        );

        $this->add_control(
            'tabs_active_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__tab--active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'tabs_active_border',
                'selector' => '{{WRAPPER}} .myhome-search-form__tab--active',
                'fields_options' => [
                    'border' => ['default' => 'solid'],
                    'width' => [
                        'default' => [
                            'top' => '0',
                            'right' => '0',
                            'bottom' => '2',
                            'left' => '0',
                            'isLinked' => false,
                        ],
                    ],
                    'color' => ['default' => 'var(--e-global-color-lprimary1)'],
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    private function addStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->addFormBorderRadiusControl();

        $this->add_responsive_control(
            'form_inner_padding',
            [
                'label' => esc_html__('Inner Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'fields_gap',
            [
                'label' => esc_html__('Fields Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 60,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form' => '--mh-search-form-field-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'align',
            [
                'label' => esc_html__('Align', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => tdf_admin_string('left'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => tdf_admin_string('center'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'flex-end' => [
                        'title' => tdf_admin_string('right'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form--wrapper' => 'justify-content: {{VALUE}};'
                ]
            ]
        );

        $this->endControlsSection();
    }

    private function addSearchFormControls(): void
    {
        $this->startContentControlsSection(
            'search_form',
            esc_html__('Search Form', 'myhome-core')
        );

        $this->add_control(
            'button_text',
            [
                'label' => esc_html__('Button Text', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('search'),
            ]
        );

        $this->addMainFieldControls();

        $fields = new Repeater();

        $this->addSearchFieldsControls($fields);

        $this->add_control(
            'fields',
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

    public function getButtonText(): string
    {
        $text = (string)$this->get_settings_for_display('button_text');
        if (empty($text)) {
            return tdf_string('search');
        }

        return $text;
    }

    private function addFormBorderRadiusControl(): void
    {
        $this->add_control(
            'form_border_radius',
            [
                'label' => esc_html__('Form border radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
    }

    protected function render(): void
    {
        parent::render();

        $this->renderCustomFieldStyles();
    }

    private function addButtonStyleSection(): void
    {
        $this->startStyleControlsSection('button', esc_html__('Button', 'myhome-core'));

        $this->add_responsive_control(
            'button_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__button' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-search-form__mobile-button .myhome-button' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_min_width',
            [
                'label' => esc_html__('Min Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__button' => 'min-width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-search-form__mobile-button .myhome-button' => 'min-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_margin_left',
            [
                'label' => esc_html__('Margin Left', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__button' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_in_progress_color',
            [
                'label' => esc_html__('In Progress Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__button circle' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-search-form__mobile-button .myhome-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('button_style_tabs');

        $this->start_controls_tab('button_style_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'button_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__button' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-form__mobile-button .myhome-button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__button' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-form__mobile-button .myhome-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'button_typo',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-search-form__button, {{WRAPPER}} .myhome-search-form__mobile-button .myhome-button',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('button_style_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'button_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__button:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-form__mobile-button .myhome-button:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-form__button:hover' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-search-form__mobile-button .myhome-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'button_hover_typo',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-search-form__button:hover, {{WRAPPER}} .myhome-search-form__mobile-button .myhome-button:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }
}
