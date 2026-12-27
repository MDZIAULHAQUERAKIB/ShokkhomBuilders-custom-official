<?php

namespace Tangibledesign\MyHome\Widgets\General\Search;

use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Search\Field\GroupedSearchField;
use Tangibledesign\Framework\Search\Field\KeywordSearchField;
use Tangibledesign\Framework\Search\Field\LocationSearchField;
use Tangibledesign\Framework\Search\Field\NumberSearchField;
use Tangibledesign\Framework\Search\Field\PriceSearchField;
use Tangibledesign\Framework\Search\Field\SalarySearchField;
use Tangibledesign\Framework\Search\Field\TaxonomySearchField;
use Tangibledesign\Framework\Search\V2\SearchFieldSection;
use Tangibledesign\Framework\Search\V2\SearchFieldSectionItem;
use Tangibledesign\Framework\Search\V2\SearchFieldSectionKeys;

class SearchMapV2TemplateContext
{
    private SearchMapV2Widget $widget;

    private ?SearchFieldSection $topBarSection = null;

    private ?SearchFieldSection $moreFiltersSection = null;

    /**
     * @var SearchFieldSectionItem[]|null
     */
    private ?array $topBarItems = null;

    /**
     * @var SearchFieldSectionItem[]|null
     */
    private ?array $moreFilterItems = null;

    private ?array $mapStyleChoices = null;

    private ?array $layoutOptions = null;

    private ?Collection $selectedDependencyTerms = null;

    public function __construct(SearchMapV2Widget $widget)
    {
        $this->widget = $widget;
    }

    public function getTopBarSection(): ?SearchFieldSection
    {
        if ($this->topBarSection !== null) {
            return $this->topBarSection;
        }

        return $this->topBarSection = $this->widget->getSection(SearchFieldSectionKeys::TOP_BAR);
    }

    public function getMoreFiltersSection(): ?SearchFieldSection
    {
        if ($this->moreFiltersSection !== null) {
            return $this->moreFiltersSection;
        }

        return $this->moreFiltersSection = $this->widget->getSection(SearchFieldSectionKeys::MORE_FILTERS);
    }

    public function getTopBarItems(): array
    {
        if (is_array($this->topBarItems)) {
            return $this->topBarItems;
        }

        $section = $this->getTopBarSection();

        return $this->topBarItems = $section ? $section->getItems() : [];
    }

    public function getMoreFilterItems(): array
    {
        if (is_array($this->moreFilterItems)) {
            return $this->moreFilterItems;
        }

        $section = $this->getMoreFiltersSection();

        return $this->moreFilterItems = $section ? $section->getItems() : [];
    }

    public function hasMoreFilters(): bool
    {
        return !empty($this->getMoreFilterItems());
    }

    public function getMapSearchPortalTarget(): string
    {
        return 'myhome-search-map-v2-overlay-' . $this->widget->get_id();
    }

    public function getMapStyleChoices(): array
    {
        if (is_array($this->mapStyleChoices)) {
            return $this->mapStyleChoices;
        }

        return $this->mapStyleChoices = $this->widget->getMapStyleChoices();
    }

    public function getLayoutOptions(): array
    {
        if (is_array($this->layoutOptions)) {
            return $this->layoutOptions;
        }

        return $this->layoutOptions = $this->widget->getLayoutOptions();
    }

    public function getRailFieldConfig(SearchFieldSectionItem $sectionItem): array
    {
        $field = $sectionItem->getField();

        if ($field instanceof GroupedSearchField) {
            return $this->createFieldConfig('map');
        }

        if ($field instanceof TaxonomySearchField && !$field->isMultilevel()) {
            return $this->createFieldConfig('map');
        }

        if ($field instanceof NumberSearchField) {
            return $this->createFieldConfig('map');
        }

        if ($field instanceof PriceSearchField || $field instanceof SalarySearchField) {
            return $this->createFieldConfig('map');
        }

        if ($field instanceof LocationSearchField) {
            return $this->createFieldConfig('map', $this->getLocationExternalArgs());
        }

        if ($field instanceof KeywordSearchField) {
            return $this->createFieldConfig('map');
        }

        return $this->createFieldConfig('horizontal');
    }

    public function getMoreFiltersFieldConfig(SearchFieldSectionItem $sectionItem): array
    {
        $field = $sectionItem->getField();
        $args = [
            'show_label' => true,
            'filters' => 'props.filters',
            'dependencies' => 'props.dependencies',
            'term_count' => 'props.termCount',
            'event_channel' => 'props.eventChannel',
            'use_fixed_dropdown' => true,
            'force_list_controls' => true,
        ];

        if ($field instanceof LocationSearchField) {
            $args = array_merge($args, $this->getLocationExternalArgs());
        }

        if ($field instanceof GroupedSearchField || $field instanceof NumberSearchField || $field instanceof PriceSearchField || $field instanceof SalarySearchField) {
            return $this->createFieldConfig('map_more_filters', $args);
        }

        return $this->createFieldConfig('vertical', $args);
    }

    public function isLocationField(SearchFieldSectionItem $sectionItem): bool
    {
        return $sectionItem->getField() instanceof LocationSearchField;
    }

    /**
     * @return SearchFieldSectionItem[]
     */
    public function getNonLocationTopBarItems(): array
    {
        return array_values(array_filter($this->getTopBarItems(), function (SearchFieldSectionItem $item) {
            return !($item->getField() instanceof LocationSearchField);
        }));
    }

    public function hasNonLocationTopBarItems(): bool
    {
        return !empty($this->getNonLocationTopBarItems());
    }

    public function getSelectedDependencyTerms(): Collection
    {
        if ($this->selectedDependencyTerms instanceof Collection) {
            return $this->selectedDependencyTerms;
        }

        return $this->selectedDependencyTerms = $this->widget->getSelectedDependencyTerms($this->widget->getInitialFilters());
    }

    public function shouldRenderTopBarItem(SearchFieldSectionItem $sectionItem): bool
    {
        return $sectionItem->getField()->displayAtStart($this->getSelectedDependencyTerms());
    }

    public function getRailFieldFallbackData(SearchFieldSectionItem $sectionItem): array
    {
        $field = $sectionItem->getField();
        $label = $field instanceof NumberSearchField && $field->isSelectControl()
            ? $field->getSelectPlaceholder()
            : (method_exists($field, 'getPlaceholder') ? $field->getPlaceholder() : $field->getName());
        $variant = 'default';

        if ($field instanceof LocationSearchField) {
            $variant = 'location';
        } elseif ($field instanceof GroupedSearchField) {
            $variant = 'group';
            $label = $field->getName();
        } elseif ($field instanceof TaxonomySearchField) {
            $variant = 'taxonomy';
        } elseif ($field instanceof NumberSearchField || $field instanceof PriceSearchField || $field instanceof SalarySearchField) {
            $variant = 'range';
        }

        return [
            'label' => $label,
            'variant' => $variant,
        ];
    }

    public function getFieldType(SearchFieldSectionItem $sectionItem): string
    {
        return $sectionItem->getField()->getType();
    }

    private function createFieldConfig(string $layout, array $args = []): array
    {
        return [
            'layout' => $layout,
            'args' => $args,
        ];
    }

    private function getLocationExternalArgs(): array
    {
        return [
            'external_active' => 'props.locationDisplayField && props.locationDisplayField.active',
            'external_label' => 'props.locationDisplayField ? props.locationDisplayField.label : ' . "'" . esc_js(tdf_string('area_visible_on_map')) . "'",
            'external_override_label' => 'props.locationDisplayField ? props.locationDisplayField.label : ' . "'" . esc_js(tdf_string('area_visible_on_map')) . "'",
            'clear_external' => 'props.locationDisplayField.clear',
            'clear_external_for_commit' => 'props.locationDisplayField.clearForCommit',
        ];
    }
}
