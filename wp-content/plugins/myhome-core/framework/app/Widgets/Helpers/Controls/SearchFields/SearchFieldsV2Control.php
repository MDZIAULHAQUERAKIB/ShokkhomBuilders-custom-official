<?php

namespace Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Tangibledesign\Framework\Search\V2\SearchFieldSection;
use Tangibledesign\Framework\Search\V2\SearchFieldSectionKeys;

trait SearchFieldsV2Control
{
    protected function addSearchV2TopBarSection(
        string $controlKey = 'top_bar_fields',
        string $groupMode = 'item_mode'
    ): void
    {
        $this->addSearchV2FieldSectionControl(
            $controlKey,
            esc_html__('Top bar fields', 'myhome-core'),
            ['keyword', 'location', 'taxonomy', 'number', 'price', 'text'],
            true,
            ['number', 'price'],
            $groupMode
        );
    }

    protected function addSearchV2QuickFiltersSection(string $controlKey = 'quick_filters'): void
    {
        $this->addSearchV2FieldSectionControl(
            $controlKey,
            esc_html__('Quick filters', 'myhome-core'),
            ['taxonomy', 'number', 'price']
        );
    }

    protected function addSearchV2MoreFiltersSection(string $controlKey = 'more_filters'): void
    {
        $this->addSearchV2FieldSectionControl(
            $controlKey,
            esc_html__('More filters', 'myhome-core'),
            [],
            false,
            [],
            'item_mode',
            true
        );
    }

    protected function addSearchV2FieldSectionControl(
        string $controlKey,
        string $label,
        array $allowedFieldFamilies = [],
        bool $allowGroupedFields = false,
        array $groupedFieldFamilies = [],
        string $groupMode = 'item_mode',
        bool $enableListStyleTaxonomySettings = false
    ): void
    {
        $fields = new Repeater();
        $allowedFieldKeys = $this->resolveAllowedFieldKeys($allowedFieldFamilies);

        $this->addSearchFieldsControls(
            $fields,
            $allowedFieldKeys,
            $allowGroupedFields,
            $groupedFieldFamilies,
            $groupMode,
            $enableListStyleTaxonomySettings
        );

        $this->add_control(
            $controlKey,
            [
                'label' => $label,
                'type' => Controls_Manager::REPEATER,
                'fields' => $fields->get_controls(),
                'prevent_empty' => false,
                'title_field' => $this->getSearchFieldsRepeaterTitleTemplate(
                    $allowedFieldKeys,
                    $allowGroupedFields,
                    $groupMode
                ),
            ]
        );
    }

    /**
     * @return SearchFieldSection[]
     */
    protected function getSearchV2Sections(): array
    {
        $definitions = [
            [
                'key' => SearchFieldSectionKeys::TOP_BAR,
                'label' => esc_html__('Top bar', 'myhome-core'),
                'items' => $this->get_settings_for_display('top_bar_fields'),
            ],
            [
                'key' => SearchFieldSectionKeys::QUICK_FILTERS,
                'label' => esc_html__('Quick filters', 'myhome-core'),
                'items' => $this->get_settings_for_display('quick_filters'),
            ],
            [
                'key' => SearchFieldSectionKeys::MORE_FILTERS,
                'label' => esc_html__('More filters', 'myhome-core'),
                'items' => $this->get_settings_for_display('more_filters'),
            ],
        ];

        return tdf_app('search_v2_field_sections_resolver')->resolve($definitions, function (array $fieldData) {
            return $this->resolveSearchField($fieldData);
        });
    }
}
