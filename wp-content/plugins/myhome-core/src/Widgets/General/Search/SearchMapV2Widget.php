<?php

namespace Tangibledesign\MyHome\Widgets\General\Search;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\Framework\Models\Field\LocationField;
use Tangibledesign\Framework\Search\Field\LocationSearchField;
use Tangibledesign\Framework\Search\SearchResultsViewHelper;
use Tangibledesign\Framework\Search\V2\SearchFieldSection;
use Tangibledesign\Framework\Search\V2\SearchFieldSectionKeys;
use Tangibledesign\Framework\Search\V2\SearchMapRequest;
use Tangibledesign\Framework\Search\V2\SearchRequest;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields\SearchFieldsV2Control;
use WP_Post;

class SearchMapV2Widget extends BaseSearchWidget
{
    use SearchFieldsV2Control;

    /**
     * @var SearchFieldSection[]|null
     */
    private ?array $sections = null;

    private ?array $initialResponse = null;

    private ?array $initialMapResponse = null;

    private ?LocationField $viewportLocationField = null;

    private ?LocationField $mapMarkerLocationField = null;

    private ?array $initialViewportBounds = null;

    private ?array $initialViewportCenter = null;

    private ?int $initialViewportZoom = null;

    private ?SearchMapV2TemplateContext $templateContext = null;

    public function getKey(): string
    {
        return 'search_map_v2';
    }

    public function getName(): string
    {
        return esc_html__('Search Results', 'myhome-core');
    }

    public function get_style_depends(): array
    {
        return $this->getMapStyleDeps();
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->add_control(
            'listings_per_page',
            [
                'label' => esc_html__('Listings Per Page', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 12,
                'min' => 1,
            ]
        );

        $this->add_control(
            'initial_layout',
            [
                'label' => esc_html__('Initial Layout', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'split' => esc_html__('Split', 'myhome-core'),
                    'grid' => esc_html__('Grid', 'myhome-core'),
                    'map' => esc_html__('Map', 'myhome-core'),
                ],
                'default' => 'split',
            ]
        );

        $this->endControlsSection();

        $this->startContentControlsSection('search_map_v2_map_section', esc_html__('Map', 'myhome-core'));

        $this->add_control(
            'marker_type',
            [
                'label' => esc_html__('Marker Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'content' => esc_html__('Price', 'myhome-core'),
                    'icon' => esc_html__('Icon', 'myhome-core'),
                ],
                'default' => 'content',
            ]
        );

        $this->add_control(
            'marker_clustering',
            [
                'label' => esc_html__('Marker Clustering', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->endControlsSection();

        $this->startContentControlsSection('search_map_v2_top_bar_section', esc_html__('Top bar', 'myhome-core'));
        $this->addSearchMapV2TopBarSection();
        $this->endControlsSection();

        $this->startContentControlsSection('search_map_v2_more_filters_section', esc_html__('More filters', 'myhome-core'));
        $this->addSearchV2MoreFiltersSection();
        $this->endControlsSection();

        $this->addSortBySection();

        $this->startContentControlsSection('search_map_v2_results_section', esc_html__('Results', 'myhome-core'));
        $this->addSearchMapV2ResultsFilterPillsControls();
        $this->addGridGapControls();
        $this->endControlsSection();

        $this->addTopBarStyleSection();

        $this->addPopupStyleSection();
    }

    private function addSearchMapV2TopBarSection(): void
    {
        $fields = new Repeater();
        $allowedFieldKeys = $this->resolveAllowedFieldKeys(['keyword', 'location', 'taxonomy', 'number', 'price', 'text']);

        $this->addSearchFieldsControls(
            $fields,
            $allowedFieldKeys,
            true,
            ['number', 'price'],
            'field_option'
        );

        $this->addSearchMapV2LocationWidthControl($fields);
        $this->addSearchMapV2KeywordWidthControl($fields);

        $this->add_control(
            'top_bar_fields',
            [
                'label' => esc_html__('Top bar fields', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $fields->get_controls(),
                'prevent_empty' => false,
                'title_field' => $this->getSearchFieldsRepeaterTitleTemplate(
                    $allowedFieldKeys,
                    true,
                    'field_option'
                ),
            ]
        );
    }

    private function addSearchMapV2LocationWidthControl(Repeater $fields): void
    {
        $locationFieldKeys = $this->resolveAllowedFieldKeys(['location']);

        $fields->add_responsive_control(
            'search_map_v2_location_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-map-v2-rail__cluster{{CURRENT_ITEM}}' => '--mh-search-map-v2-location-field-width-value-desktop: {{SIZE}}{{UNIT}};',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-search-map-v2-rail__cluster{{CURRENT_ITEM}}' => '--mh-search-map-v2-location-field-width-value-tablet: {{SIZE}}{{UNIT}};',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-search-map-v2-rail__cluster{{CURRENT_ITEM}}' => '--mh-search-map-v2-location-field-width-value: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'field' => $locationFieldKeys,
                ],
            ]
        );
    }

    private function addSearchMapV2KeywordWidthControl(Repeater $fields): void
    {
        $keywordFieldKeys = $this->resolveAllowedFieldKeys(['keyword']);

        $fields->add_control(
            'search_map_v2_keyword_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-map-v2-rail__cluster{{CURRENT_ITEM}}' => '--mh-search-map-v2-keyword-width-desktop: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'field' => $keywordFieldKeys,
                ],
            ]
        );
    }

    private function addTopBarStyleSection(): void
    {
        $this->startStyleControlsSection('search_map_v2_top_bar_style', esc_html__('Top bar fields', 'myhome-core'));

        $this->add_responsive_control(
            'top_bar_fields_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-map-v2-rail' => '--mh-search-map-v2-rail-field-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'top_bar_fields_gap',
            [
                'label' => esc_html__('Fields Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-search-map-v2' => '--mh-search-map-v2-rail-gap-desktop: {{SIZE}}{{UNIT}};',
                ],
                'selectors_tablet' => [
                    '{{WRAPPER}} .myhome-search-map-v2' => '--mh-search-map-v2-rail-gap-tablet: {{SIZE}}{{UNIT}};',
                ],
                'selectors_mobile' => [
                    '{{WRAPPER}} .myhome-search-map-v2' => '--mh-search-map-v2-rail-gap-mobile: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addPopupStyleSection(): void
    {
        $this->startStyleControlsSection('search_map_v2_popup_style', esc_html__('InfoWindow', 'myhome-core'));

        $popupSelector = '.myhome-search-map-v2-popup[data-mh-popup-owner="{{ID}}"]';

        $this->add_control(
            'popup_title_heading',
            [
                'label' => esc_html__('Listing Name', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'popup_title_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $popupSelector . ' .myhome-search-map-v2-popup__title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'popup_title_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => $popupSelector . ' .myhome-search-map-v2-popup__title',
            ]
        );

        $this->add_control(
            'popup_price_heading',
            [
                'label' => esc_html__('Listing Price', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'popup_price_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $popupSelector . ' .myhome-search-map-v2-popup__price' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'popup_price_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => $popupSelector . ' .myhome-search-map-v2-popup__price',
            ]
        );

        $this->endControlsSection();
    }

    private function addSearchMapV2ResultsFilterPillsControls(): void
    {
        $this->add_control(
            'show_results_filter_pills',
            [
                'label' => esc_html__('Display filter pills with results', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'show_no_results_filter_pills',
            [
                'label' => esc_html__('Display filter pills on no results', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );
    }

    public function hideSearchResultsBar(): bool
    {
        return false;
    }

    public function showSearchFilters(): bool
    {
        return !empty((int) $this->get_settings_for_display('show_results_filter_pills'));
    }

    public function showNoResultsFilterPills(): bool
    {
        return !empty((int) $this->get_settings_for_display('show_no_results_filter_pills'));
    }

    public function getLimit(): int
    {
        $limit = (int) $this->get_settings_for_display('listings_per_page');
        return $limit > 0 ? $limit : 12;
    }

    public function getInitialLayout(): string
    {
        $layout = $this->getLayoutFromUrl();
        if ($layout !== '') {
            return $layout;
        }

        return $this->normalizeLayout((string) $this->get_settings_for_display('initial_layout'));
    }

    public function getLayoutOptions(): array
    {
        return [
            [
                'value' => 'split',
                'label' => tdf_string('split'),
            ],
            [
                'value' => 'grid',
                'label' => tdf_string('grid'),
            ],
            [
                'value' => 'map',
                'label' => tdf_string('map'),
            ],
        ];
    }

    public function getTemplateContext(): SearchMapV2TemplateContext
    {
        if ($this->templateContext instanceof SearchMapV2TemplateContext) {
            return $this->templateContext;
        }

        return $this->templateContext = new SearchMapV2TemplateContext($this);
    }

    protected function getViewFromSettings(): string
    {
        return SearchResultsViewHelper::VIEW_CARD;
    }

    protected function getTemplateFromUrl(): string
    {
        return '';
    }

    public function getMarkerType(): string
    {
        $type = (string) $this->get_settings_for_display('marker_type');
        return $type === 'icon' ? 'icon' : 'content';
    }

    public function isMarkerClusteringEnabled(): bool
    {
        return !empty($this->get_settings_for_display('marker_clustering'));
    }

    public function isInitialViewportSearchEnabled(): bool
    {
        return $this->isViewportSearchSupported() && !$this->hasInitialDrawFilter();
    }

    /**
     * @return SearchFieldSection[]
     */
    public function getSections(): array
    {
        if (is_array($this->sections)) {
            return $this->sections;
        }

        $definitions = [
            [
                'key' => SearchFieldSectionKeys::TOP_BAR,
                'label' => esc_html__('Top bar', 'myhome-core'),
                'items' => $this->get_settings_for_display('top_bar_fields'),
            ],
            [
                'key' => SearchFieldSectionKeys::MORE_FILTERS,
                'label' => esc_html__('More filters', 'myhome-core'),
                'items' => $this->get_settings_for_display('more_filters'),
            ],
        ];

        $this->sections = tdf_app('search_v2_field_sections_resolver')->resolve($definitions, function (array $fieldData) {
            return $this->resolveSearchField($fieldData);
        });

        return $this->sections;
    }

    public function getSection(string $key): ?SearchFieldSection
    {
        foreach ($this->getSections() as $section) {
            if ($section->getKey() === $key) {
                return $section;
            }
        }

        return null;
    }

    public function getBaseUrl(): string
    {
        if (is_author()) {
            $user = $this->getUser();
            if ($user) {
                return $user->getUrl();
            }
        }

        if (is_page()) {
            global $post;
            if ($post instanceof WP_Post && $post->post_type === 'page') {
                return get_permalink($post);
            }
        }

        return get_post_type_archive_link(tdf_model_post_type());
    }

    public function getUserIds(): array
    {
        if (!is_author()) {
            return [];
        }

        $user = $this->getUser();
        if (!$user) {
            return [];
        }

        return [$user->getId()];
    }

    public function getInitialResponse(): array
    {
        if (is_array($this->initialResponse)) {
            return $this->initialResponse;
        }

        $request = SearchRequest::fromArray([
            'filters' => $this->getInitialFilters(),
            'sort' => $this->getInitialSortBy(),
            'pagination' => [
                'page' => $this->getCurrentPage(),
                'perPage' => $this->getLimit(),
            ],
            'viewportSearchEnabled' => $this->isInitialViewportSearchEnabled(),
            'bounds' => $this->getInitialViewportBounds(),
            'mapViewportCenter' => $this->getInitialViewportCenter(),
            'mapViewportZoom' => $this->getInitialViewportZoom(),
            'locationFieldId' => $this->getLocationFieldId(),
            'userIds' => $this->getUserIds(),
        ]);

        $this->initialResponse = tdf_app('search_v2_service')->search($request);

        return $this->initialResponse;
    }

    public function getInitialMapResponse(): array
    {
        if (is_array($this->initialMapResponse)) {
            return $this->initialMapResponse;
        }

        $request = SearchMapRequest::fromArray([
            'filters' => $this->getInitialFilters(),
            'viewportSearchEnabled' => $this->isInitialViewportSearchEnabled(),
            'bounds' => $this->getInitialViewportBounds(),
            'mapViewportCenter' => $this->getInitialViewportCenter(),
            'mapViewportZoom' => $this->getInitialViewportZoom(),
            'zoom' => $this->getInitialViewportZoom(),
            'markerClustering' => $this->isMarkerClusteringEnabled(),
            'locationFieldId' => $this->getLocationFieldId(),
            'userIds' => $this->getUserIds(),
        ]);

        $this->initialMapResponse = tdf_app('search_v2_map_service')->search($request);

        return $this->initialMapResponse;
    }

    public function getInitialCount(): int
    {
        return (int)($this->getInitialResponse()['pagination']['totalItems'] ?? 0);
    }

    public function getInitialRenderedResultsHtml(): string
    {
        return (string)($this->getInitialResponse()['renderedResultsHtml'] ?? '');
    }

    public function getInitialSortByLabel(): string
    {
        $initialSortBy = $this->getInitialSortBy();

        foreach ($this->getSortByOptions() as $sortByOption) {
            if (($sortByOption['id'] ?? '') === $initialSortBy) {
                return (string)($sortByOption['name'] ?? '');
            }
        }

        $firstSortByOption = $this->getSortByOptions()[0] ?? [];
        return (string)($firstSortByOption['name'] ?? '');
    }

    public function getInitialResultsListMinHeight(string $layoutMode = 'split'): int
    {
        $visibleCount = min($this->getInitialCount(), $this->getLimit());
        if ($visibleCount <= 0) {
            return 220;
        }

        if ($layoutMode === 'mobile') {
            $columns = 1;
            $cardHeight = 286;
        } elseif ($layoutMode === 'grid') {
            $columns = 3;
            $cardHeight = 318;
        } else {
            $columns = 2;
            $cardHeight = 334;
        }

        $rows = (int)ceil(max(1, min($visibleCount, $columns * 3)) / $columns);
        return ($rows * $cardHeight) + (max(0, $rows - 1) * 24);
    }

    public function isInitialMapUnsupported(): bool
    {
        return $this->getMapMode() === 'open_street_map';
    }

    public function getLocationFieldId(): int
    {
        $locationField = $this->getMapMarkerLocationField();
        return $locationField instanceof LocationField ? $locationField->getId() : 0;
    }

    public function getLocationFieldKey(): string
    {
        $locationField = $this->getMapMarkerLocationField();
        return $locationField instanceof LocationField ? $locationField->getKey() : '';
    }

    public function getMapMode(): string
    {
        return tdf_app('maps_v2_runtime')->getMode();
    }

    public function getMapStyleChoices(): array
    {
        $choices = [];
        $mapTypeOptions = $this->getMapMode() === SettingKey::MAP_MODE_GOOGLE
            ? [
                LocationField::MAP_TYPE_ROADMAP => tdf_string('street'),
                LocationField::MAP_TYPE_HYBRID => tdf_string('satellite'),
            ]
            : $this->applyMapTypeStrings(LocationField::getMapTypeOptions($this->getMapMode()));

        foreach ($mapTypeOptions as $value => $label) {
            $choices[] = [
                'value' => $value,
                'label' => $label,
            ];
        }

        return $choices;
    }

    private function applyMapTypeStrings(array $mapTypeOptions): array
    {
        $stringKeys = [
            LocationField::MAP_TYPE_ROADMAP => 'roadmap',
            LocationField::MAP_TYPE_SATELLITE => 'satellite',
            LocationField::MAP_TYPE_HYBRID => 'hybrid',
        ];

        foreach ($mapTypeOptions as $value => $label) {
            if (isset($stringKeys[$value])) {
                $mapTypeOptions[$value] = tdf_string($stringKeys[$value]);
            }
        }

        return $mapTypeOptions;
    }

    public function isMapStyleSelectorSupported(): bool
    {
        return $this->getMapMode() === SettingKey::MAP_MODE_GOOGLE;
    }

    public function getInitialMapStyle(): string
    {
        $locationField = $this->getMapMarkerLocationField();
        if (!$locationField instanceof LocationField) {
            return LocationField::MAP_TYPE_ROADMAP;
        }

        $mapType = $locationField->getMapType();
        if ($this->getMapMode() === SettingKey::MAP_MODE_STARTER_OPEN) {
            return LocationField::normalizeStarterOpenMapType($mapType);
        }

        if ($mapType === LocationField::MAP_TYPE_SATELLITE) {
            return LocationField::MAP_TYPE_HYBRID;
        }

        $googleMapTypeOptions = LocationField::getGoogleMapTypeOptions();
        unset($googleMapTypeOptions[LocationField::MAP_TYPE_SATELLITE]);
        if (!isset($googleMapTypeOptions[$mapType])) {
            return LocationField::MAP_TYPE_ROADMAP;
        }

        return $mapType;
    }

    public function isViewportSearchSupported(): bool
    {
        return $this->getViewportLocationField() instanceof LocationField
            && $this->getMapMode() !== SettingKey::MAP_MODE_OPEN_STREET_MAP;
    }

    public function getInitialViewportBounds(): array
    {
        if (is_array($this->initialViewportBounds)) {
            return $this->initialViewportBounds;
        }

        $this->initialViewportBounds = SearchRequest::fromArray([
            'bounds' => [
                'swLat' => $_GET[SearchRequest::MAP_VIEWPORT_SW_LAT] ?? null,
                'swLng' => $_GET[SearchRequest::MAP_VIEWPORT_SW_LNG] ?? null,
                'neLat' => $_GET[SearchRequest::MAP_VIEWPORT_NE_LAT] ?? null,
                'neLng' => $_GET[SearchRequest::MAP_VIEWPORT_NE_LNG] ?? null,
            ],
        ])->getBounds();

        if (!$this->hasInitialViewportUrlStateFlag() || empty($this->initialViewportBounds)) {
            $this->initialViewportBounds = [];
        }

        return $this->initialViewportBounds;
    }

    public function getInitialViewportCenter(): array
    {
        if (is_array($this->initialViewportCenter)) {
            return $this->initialViewportCenter;
        }

        if (!$this->hasInitialViewportUrlStateFlag() || empty($this->getInitialViewportBounds())) {
            return $this->initialViewportCenter = [];
        }

        $this->initialViewportCenter = SearchRequest::fromArray([
            'mapViewportCenter' => [
                'lat' => $_GET[SearchRequest::MAP_VIEWPORT_CENTER_LAT] ?? null,
                'lng' => $_GET[SearchRequest::MAP_VIEWPORT_CENTER_LNG] ?? null,
            ],
        ])->getMapViewportCenter();

        return $this->initialViewportCenter;
    }

    public function getInitialViewportZoom(): int
    {
        if ($this->initialViewportZoom !== null) {
            return $this->initialViewportZoom;
        }

        if (!$this->hasInitialViewportUrlStateFlag() || empty($this->getInitialViewportBounds())) {
            return $this->initialViewportZoom = 0;
        }

        $this->initialViewportZoom = SearchRequest::fromArray([
            'mapViewportZoom' => $_GET[SearchRequest::MAP_VIEWPORT_ZOOM] ?? 0,
        ])->getMapViewportZoom();

        return $this->initialViewportZoom;
    }

    private function getViewportLocationField(): ?LocationField
    {
        if ($this->viewportLocationField instanceof LocationField) {
            return $this->viewportLocationField;
        }

        foreach ([
            'top_bar_fields',
            'more_filters',
        ] as $settingsKey) {
            $fields = $this->get_settings_for_display($settingsKey);
            if (!is_array($fields) || empty($fields)) {
                continue;
            }

            foreach ($fields as $fieldData) {
                if (!is_array($fieldData)) {
                    continue;
                }

                $field = $this->resolveSearchField($fieldData);
                if ($field instanceof LocationSearchField) {
                    $locationField = $field->getField();
                    if ($locationField instanceof LocationField) {
                        $this->viewportLocationField = $locationField;
                        return $this->viewportLocationField;
                    }
                }
            }
        }

        return null;
    }

    private function getMapMarkerLocationField(): ?LocationField
    {
        if ($this->mapMarkerLocationField instanceof LocationField) {
            return $this->mapMarkerLocationField;
        }

        $locationField = $this->getViewportLocationField();
        if ($locationField instanceof LocationField) {
            $this->mapMarkerLocationField = $locationField;
            return $this->mapMarkerLocationField;
        }

        $locationField = tdf_settings()->getCardLocationField();
        if ($locationField instanceof LocationField) {
            $this->mapMarkerLocationField = $locationField;
            return $this->mapMarkerLocationField;
        }

        $locationField = tdf_location_fields()->first();
        if ($locationField instanceof LocationField) {
            $this->mapMarkerLocationField = $locationField;
            return $this->mapMarkerLocationField;
        }

        return null;
    }

    private function hasInitialViewportUrlState(): bool
    {
        if (!$this->isViewportSearchSupported()) {
            return false;
        }

        if (!$this->hasInitialViewportUrlStateFlag()) {
            return false;
        }

        return !empty($this->getInitialViewportBounds());
    }

    private function hasInitialViewportUrlStateFlag(): bool
    {
        $flag = $_GET[SearchRequest::MAP_VIEWPORT_FLAG] ?? '';

        return in_array((string) $flag, ['1', 'true', 'yes'], true);
    }

    private function hasInitialDrawFilter(): bool
    {
        foreach ($this->getInitialFilters() as $filter) {
            if (!is_array($filter) || ($filter['type'] ?? '') !== 'location' || empty($filter['values'][0]['placeId'])) {
                continue;
            }

            if ($filter['values'][0]['placeId'] === 'draw_polygon') {
                return true;
            }
        }

        return false;
    }

    private function getLayoutFromUrl(): string
    {
        if (!isset($_GET['layout'])) {
            return '';
        }

        return $this->normalizeLayout((string) sanitize_text_field(wp_unslash($_GET['layout'])));
    }

    private function normalizeLayout(string $layout): string
    {
        if ($layout === 'grid') {
            return 'grid';
        }

        if ($layout === 'map') {
            return 'map';
        }

        return 'split';
    }
}
