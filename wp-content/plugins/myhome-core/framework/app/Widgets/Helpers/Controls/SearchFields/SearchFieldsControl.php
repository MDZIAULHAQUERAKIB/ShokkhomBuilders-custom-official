<?php

namespace Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Field\TaxonomyField;
use Tangibledesign\Framework\Models\Term\CustomTerm;
use Tangibledesign\Framework\Search\Field\GroupedSearchField;
use Tangibledesign\Framework\Search\Field\KeywordSearchField;
use Tangibledesign\Framework\Search\Field\NumberSearchField;
use Tangibledesign\Framework\Search\Field\PriceSearchField;
use Tangibledesign\Framework\Search\Field\SalarySearchField;
use Tangibledesign\Framework\Search\Searchable;
use Tangibledesign\Framework\Search\SearchField;
use Tangibledesign\Framework\Search\SearchModels;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;
use Tangibledesign\Framework\Widgets\Helpers\SelectRemoteControl;

trait SearchFieldsControl
{
    use Control;
    use TaxonomySearchFieldControls;
    use NumberSearchFieldControls;
    use PriceSearchFieldControls;
    use TextSearchFieldControls;
    use LocationSearchFieldControls;
    use KeywordSearchFieldControls;

    private bool $useSearchFieldItemModeConditions = false;
    private string $searchFieldGroupMode = 'item_mode';

    private function getItemModeGroupMode(): string
    {
        return 'item_mode';
    }

    private function getFieldOptionGroupMode(): string
    {
        return 'field_option';
    }

    private function getBedsBathsFieldOption(): string
    {
        return '__beds_baths';
    }

    private function getBedsBathsBedroomsFieldKey(): string
    {
        return 'bedrooms_field';
    }

    private function getBedsBathsBathroomsFieldKey(): string
    {
        return 'bathrooms_field';
    }

    private function getBedsBathsBedLabelFieldKey(): string
    {
        return 'bed_label';
    }

    private function getBedsBathsBathLabelFieldKey(): string
    {
        return 'bath_label';
    }

    private function getBedsBathsPresetKey(): string
    {
        return 'beds_baths';
    }

    private function getBedsBathsValues(): string
    {
        return '1,2,3,4,5';
    }

    private function getBedsBathsDefaultBedLabel(): string
    {
        return tdf_string('beds');
    }

    private function getBedsBathsDefaultBathLabel(): string
    {
        return tdf_string('baths');
    }

    protected function addSearchFieldsControls(
        Repeater $fields,
        array $allowedFieldKeys = [],
        bool $allowGroupedFields = false,
        array $groupedFieldFamilies = [],
        string $groupMode = 'item_mode',
        bool $enableListStyleTaxonomySettings = false
    ): void
    {
        $previousItemModeConditionsState = $this->useSearchFieldItemModeConditions;
        $previousGroupMode = $this->searchFieldGroupMode;
        $this->useSearchFieldItemModeConditions = $allowGroupedFields;
        $this->searchFieldGroupMode = $allowGroupedFields ? $groupMode : $this->getItemModeGroupMode();

        if ($allowGroupedFields && $this->useItemModeGroupedFieldControls()) {
            $fields->add_control(
                'item_mode',
                [
                    'label' => tdf_admin_string('type'),
                    'type' => Controls_Manager::SELECT,
                    'options' => [
                        'single' => esc_html__('Single field', 'myhome-core'),
                        'group' => esc_html__('Grouped fields', 'myhome-core'),
                    ],
                    'default' => 'single',
                ]
            );
        }

        $singleIconControlConfig = [
            'label' => tdf_admin_string('icon'),
            'type' => Controls_Manager::ICONS,
        ];

        if ($allowGroupedFields) {
            $singleIconControlConfig['condition'] = $this->getSingleFieldModeCondition('field');
        }

        $fieldOptions = $this->getSearchFieldControlOptions($allowedFieldKeys, $allowGroupedFields);

        $fields->add_control(
            'icon',
            $singleIconControlConfig
        );

        $singleFieldControlConfig = [
            'label' => tdf_admin_string('field'),
            'type' => Controls_Manager::SELECT,
            'options' => $fieldOptions,
        ];

        if ($allowGroupedFields && $this->useItemModeGroupedFieldControls()) {
            $singleFieldControlConfig['condition'] = [
                'item_mode' => 'single',
            ];
        }

        $fields->add_control(
            'field',
            $singleFieldControlConfig
        );

        $this->addTaxonomyFieldSettings($fields, false, 'field', $enableListStyleTaxonomySettings);

        $this->addNumberFieldSettings($fields);

        $this->addPriceFieldSettings($fields, false, 'field', '');

        $this->addTextFieldSettings($fields);

        $this->addLocationFieldSettings($fields);

        $this->addKeywordFieldSettings($fields);

        if ($allowGroupedFields) {
        $this->addGroupedFieldControls(
                $fields,
                $this->resolveAllowedFieldKeys($groupedFieldFamilies)
            );
        }

        $this->useSearchFieldItemModeConditions = $previousItemModeConditionsState;
        $this->searchFieldGroupMode = $previousGroupMode;
    }

    protected function getFieldOptions(array $allowedFieldKeys = []): array
    {
        $options = [
            'keyword' => tdf_admin_string('keyword'),
        ];

        foreach (tdf_ordered_fields() as $field) {
            if ($field instanceof Searchable) {
                $options[$field->getKey()] = $field->getName();
            }
        }

        if (!empty($allowedFieldKeys)) {
            $options = array_filter($options, static function ($label, $key) use ($allowedFieldKeys) {
                return in_array($key, $allowedFieldKeys, true);
            }, ARRAY_FILTER_USE_BOTH);
        }

        return $options;
    }

    protected function getSearchFieldControlOptions(
        array $allowedFieldKeys = [],
        bool $allowGroupedFields = false,
        string $groupMode = ''
    ): array
    {
        if ($groupMode === '') {
            $groupMode = $this->searchFieldGroupMode;
        }

        $options = $this->getFieldOptions($allowedFieldKeys);

        if ($allowGroupedFields && $groupMode === $this->getFieldOptionGroupMode()) {
            $options[$this->getBedsBathsFieldOption()] = tdf_admin_string('beds_baths');
        }

        return $options;
    }

    protected function resolveAllowedFieldKeys(array $allowedFieldKeysOrFamilies = []): array
    {
        if (empty($allowedFieldKeysOrFamilies)) {
            return [];
        }

        $resolvedFieldKeys = [];

        foreach ($allowedFieldKeysOrFamilies as $allowedFieldKeyOrFamily) {
            $resolvedFieldKeys = array_merge(
                $resolvedFieldKeys,
                $this->resolveAllowedFieldKeysOrFamily((string) $allowedFieldKeyOrFamily)
            );
        }

        return array_values(array_unique($resolvedFieldKeys));
    }

    private function resolveAllowedFieldKeysOrFamily(string $allowedFieldKeyOrFamily): array
    {
        if ($allowedFieldKeyOrFamily === '') {
            return [];
        }

        if ($allowedFieldKeyOrFamily === 'keyword') {
            return ['keyword'];
        }

        if ($allowedFieldKeyOrFamily === 'taxonomy') {
            return $this->getTaxonomyFieldKeys();
        }

        if ($allowedFieldKeyOrFamily === 'number') {
            return $this->getNumberFieldKeys();
        }

        if ($allowedFieldKeyOrFamily === 'price') {
            return $this->getPriceFieldKeys();
        }

        if ($allowedFieldKeyOrFamily === 'text') {
            return $this->getTextFieldKeys();
        }

        if ($allowedFieldKeyOrFamily === 'location') {
            return $this->getLocationFieldKeys();
        }

        return [$allowedFieldKeyOrFamily];
    }

    /**
     * @param string $optionKey
     * @return Collection|SearchField[]
     */
    protected function getSearchFields(string $optionKey): Collection
    {
        $fields = $this->get_settings_for_display($optionKey);

        if (!is_array($fields) || empty($fields)) {
            return tdf_collect();
        }

        return tdf_collect($fields)->map(function ($fieldData) {
            return $this->resolveSearchField($fieldData);
        })->filter(static function ($searchField) {
            return $searchField instanceof SearchField;
        });
    }

    protected function resolveSearchField(array $fieldData)
    {
        if ($this->isGroupedField($fieldData)) {
            return $this->resolveGroupedSearchField($fieldData);
        }

        return $this->resolveSingleSearchField($fieldData);
    }

    protected function resolveSingleSearchField(array $fieldData)
    {
        if (($fieldData['field'] ?? '') === 'keyword') {
            return new KeywordSearchField($fieldData);
        }

        $field = $this->findSearchableField((string) ($fieldData['field'] ?? ''));
        if (!$field) {
            return false;
        }

        return $field->getSearchField($fieldData);
    }

    protected function getSearchFieldsRepeaterTitleTemplate(
        array $allowedFieldKeys = [],
        bool $allowGroupedFields = false,
        string $groupMode = 'item_mode'
    ): string
    {
        $template = "<# "
            . "let labels = "
            . json_encode($this->getSearchFieldControlOptions($allowedFieldKeys, $allowGroupedFields, $groupMode))
            . "; "
            . "let selectedField = typeof field !== 'undefined' ? field : ''; "
            . "let label = labels[selectedField] || " . json_encode(tdf_admin_string('field')) . "; ";

        if ($allowGroupedFields) {
            if ($groupMode === $this->getFieldOptionGroupMode()) {
                $template .= "if (selectedField === " . json_encode($this->getBedsBathsFieldOption()) . ") { label = "
                    . json_encode(tdf_admin_string('beds_baths'))
                    . "; } ";
            } else {
                $template .= "if (typeof item_mode !== 'undefined' && item_mode === 'group') { label = group_label || "
                    . json_encode(esc_html__('Grouped fields', 'myhome-core'))
                    . "; } ";
            }
        }

        return $template . "#>{{{ label }}}";
    }

    private function addGroupedFieldControls(Repeater $fields, array $allowedFieldKeys): void
    {
        if ($this->useFieldOptionGroupedFieldControls()) {
            $this->addBedsBathsPresetControls($fields);
            return;
        }

        if (empty($allowedFieldKeys)) {
            return;
        }

        $fields->add_control(
            'group_label',
            [
                'label' => esc_html__('Group label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'condition' => $this->getGroupedFieldModeCondition(),
            ]
        );

        $fields->add_control(
            'group_icon',
            [
                'label' => esc_html__('Group icon', 'myhome-core'),
                'type' => Controls_Manager::ICONS,
                'condition' => $this->getGroupedFieldModeCondition(),
            ]
        );

        $this->addGroupedFieldSlotControls($fields, 'slot_1_', esc_html__('Field 1', 'myhome-core'), $allowedFieldKeys);
        $this->addGroupedFieldSlotControls($fields, 'slot_2_', esc_html__('Field 2', 'myhome-core'), $allowedFieldKeys);
    }

    private function addGroupedFieldSlotControls(
        Repeater $fields,
        string $prefix,
        string $label,
        array $allowedFieldKeys
    ): void
    {
        $fieldControlKey = $prefix . 'field';

        $fields->add_control(
            $fieldControlKey,
            [
                'label' => $label,
                'type' => Controls_Manager::SELECT,
                'options' => $this->getFieldOptions($allowedFieldKeys),
                'condition' => $this->getGroupedFieldModeCondition(),
            ]
        );

        $this->addNumberFieldSettings($fields, false, $fieldControlKey, $prefix);
        $this->addPriceFieldSettings($fields, false, $fieldControlKey, $prefix);
    }

    private function isGroupedField(array $fieldData): bool
    {
        if (($fieldData['field'] ?? '') === $this->getBedsBathsFieldOption()) {
            return true;
        }

        return ($fieldData['item_mode'] ?? 'single') === 'group';
    }

    private function resolveGroupedSearchField(array $fieldData)
    {
        if (($fieldData['field'] ?? '') === $this->getBedsBathsFieldOption()) {
            return $this->resolveBedsBathsSearchField($fieldData);
        }

        $children = [];

        foreach (['slot_1_', 'slot_2_'] as $prefix) {
            $childFieldData = $this->extractGroupedFieldData($fieldData, $prefix);
            if (empty($childFieldData['field'])) {
                return false;
            }

            $childField = $this->resolveSingleSearchField($childFieldData);
            if (!$childField instanceof SearchField || !GroupedSearchField::supportsChild($childField)) {
                return false;
            }

            $children[] = $childField;
        }

        if (count($children) !== 2) {
            return false;
        }

        return new GroupedSearchField(
            [
                '_id' => $fieldData['_id'] ?? '',
                'group_label' => $fieldData['group_label'] ?? '',
                'icon' => $fieldData['group_icon'] ?? [],
            ],
            $children
        );
    }

    private function extractGroupedFieldData(array $fieldData, string $prefix): array
    {
        $result = [];

        foreach ($fieldData as $key => $value) {
            if (strpos((string) $key, $prefix) !== 0) {
                continue;
            }

            $result[substr((string) $key, strlen($prefix))] = $value;
        }

        return $result;
    }

    protected function getSingleFieldModeCondition(string $fieldControlKey): array
    {
        if ($fieldControlKey === 'field' && $this->useSearchFieldItemModeConditions) {
            if ($this->useFieldOptionGroupedFieldControls()) {
                return [
                    'field!' => $this->getBedsBathsFieldOption(),
                ];
            }

            return [
                'item_mode' => 'single',
            ];
        }

        if (strpos($fieldControlKey, 'slot_') === 0) {
            if ($this->useFieldOptionGroupedFieldControls()) {
                return [
                    'field' => $this->getBedsBathsFieldOption(),
                ];
            }

            return [
                'item_mode' => 'group',
            ];
        }

        return [];
    }

    private function addBedsBathsPresetControls(Repeater $fields): void
    {
        $fields->add_control(
            'beds_baths_info',
            [
                'type' => Controls_Manager::RAW_HTML,
                'raw' => tdf_admin_string('map_fields_combined_value'),
                'content_classes' => 'elementor-descriptor',
                'condition' => $this->getGroupedFieldModeCondition(),
            ]
        );

        $fields->add_control(
            $this->getBedsBathsBedroomsFieldKey(),
            [
                'label' => tdf_admin_string('bedrooms'),
                'type' => Controls_Manager::SELECT,
                'options' => $this->getNumberFieldSelectOptions(),
                'condition' => $this->getGroupedFieldModeCondition(),
            ]
        );

        $fields->add_control(
            $this->getBedsBathsBathroomsFieldKey(),
            [
                'label' => tdf_admin_string('bathrooms'),
                'type' => Controls_Manager::SELECT,
                'options' => $this->getNumberFieldSelectOptions(),
                'condition' => $this->getGroupedFieldModeCondition(),
            ]
        );

        $fields->add_control(
            $this->getBedsBathsBedLabelFieldKey(),
            [
                'label' => esc_html__('Bed Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => $this->getBedsBathsDefaultBedLabel(),
                'condition' => $this->getGroupedFieldModeCondition(),
            ]
        );

        $fields->add_control(
            $this->getBedsBathsBathLabelFieldKey(),
            [
                'label' => esc_html__('Bath Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => $this->getBedsBathsDefaultBathLabel(),
                'condition' => $this->getGroupedFieldModeCondition(),
            ]
        );
    }

    private function getNumberFieldSelectOptions(): array
    {
        return ['' => esc_html__('Select field', 'myhome-core')] + $this->getFieldOptions($this->getNumberFieldKeys());
    }

    private function resolveBedsBathsSearchField(array $fieldData)
    {
        $bedroomsField = $this->resolveBedsBathsChildField(
            (string) ($fieldData[$this->getBedsBathsBedroomsFieldKey()] ?? '')
        );
        $bathroomsField = $this->resolveBedsBathsChildField(
            (string) ($fieldData[$this->getBedsBathsBathroomsFieldKey()] ?? '')
        );

        if (!$bedroomsField instanceof SearchField || !$bathroomsField instanceof SearchField) {
            return false;
        }

        return new GroupedSearchField(
            [
                '_id' => $fieldData['_id'] ?? '',
                'group_label' => tdf_string('beds_baths'),
                'icon' => [],
                'preset' => $this->getBedsBathsPresetKey(),
                'bed_label' => $this->resolveBedsBathsLabel(
                    $fieldData[$this->getBedsBathsBedLabelFieldKey()] ?? '',
                    $this->getBedsBathsDefaultBedLabel()
                ),
                'bath_label' => $this->resolveBedsBathsLabel(
                    $fieldData[$this->getBedsBathsBathLabelFieldKey()] ?? '',
                    $this->getBedsBathsDefaultBathLabel()
                ),
            ],
            [$bedroomsField, $bathroomsField]
        );
    }

    private function resolveBedsBathsLabel($value, string $default): string
    {
        $label = trim((string) $value);

        if ($label === '') {
            return $default;
        }

        return $label;
    }

    private function resolveBedsBathsChildField(string $fieldKey)
    {
        if ($fieldKey === '') {
            return false;
        }

        $field = $this->resolveSingleSearchField([
            'field' => $fieldKey,
            NumberSearchField::CONTROL => NumberSearchField::CONTROL_BUTTON_GROUP,
            NumberSearchField::COMPARE_TYPE => NumberSearchField::COMPARE_TYPE_GREATER,
            NumberSearchField::VALUES => $this->getBedsBathsValues(),
        ]);

        return $field instanceof NumberSearchField ? $field : false;
    }

    protected function getSingleFieldModeConditionTerms(string $fieldControlKey): array
    {
        if ($fieldControlKey === 'field' && $this->useSearchFieldItemModeConditions) {
            if ($this->useFieldOptionGroupedFieldControls()) {
                return [
                    [
                        'name' => 'field',
                        'operator' => '!==',
                        'value' => $this->getBedsBathsFieldOption(),
                    ],
                ];
            }

            return [
                [
                    'name' => 'item_mode',
                    'operator' => '===',
                    'value' => 'single',
                ],
            ];
        }

        if (strpos($fieldControlKey, 'slot_') === 0) {
            if ($this->useFieldOptionGroupedFieldControls()) {
                return [
                    [
                        'name' => 'field',
                        'operator' => '===',
                        'value' => $this->getBedsBathsFieldOption(),
                    ],
                ];
            }

            return [
                [
                    'name' => 'item_mode',
                    'operator' => '===',
                    'value' => 'group',
                ],
            ];
        }

        return [];
    }

    protected function getGroupedFieldModeCondition(): array
    {
        if ($this->useFieldOptionGroupedFieldControls()) {
            return [
                'field' => $this->getBedsBathsFieldOption(),
            ];
        }

        return [
            'item_mode' => 'group',
        ];
    }

    private function useItemModeGroupedFieldControls(): bool
    {
        return $this->searchFieldGroupMode === $this->getItemModeGroupMode();
    }

    private function useFieldOptionGroupedFieldControls(): bool
    {
        return $this->searchFieldGroupMode === $this->getFieldOptionGroupMode();
    }

    /**
     * @param string $key
     * @return Searchable|false
     */
    protected function findSearchableField(string $key)
    {
        return tdf_fields()->find(static function ($field) use ($key) {
            return $field instanceof Searchable && $field->getKey() === $key;
        });
    }

    protected function addMainFieldControls(bool $images = false): void
    {
        $this->add_control(
            'main_field_taxonomy',
            [
                'label' => tdf_admin_string('taxonomy'),
                'type' => Controls_Manager::SELECT,
                'options' => tdf_app('taxonomy_list'),
            ]
        );

        $this->add_control(
            'main_field_all',
            [
                'label' => tdf_admin_string('all_option'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );

        if ($images) {
            $this->add_control(
                'main_field_all_image',
                [
                    'label' => tdf_admin_string('all_tab_image'),
                    'type' => Controls_Manager::MEDIA,
                    'condition' => [
                        'main_field_all' => '1',
                    ]
                ]
            );
        }

        foreach (tdf_taxonomy_fields() as $taxonomyField) {
            $terms = new Repeater();

            if ($images) {
                $terms->add_control(
                    'image',
                    [
                        'label' => tdf_admin_string('image'),
                        'type' => Controls_Manager::MEDIA,
                    ]
                );
            }


            $terms->add_control(
                'term',
                [
                    'label' => tdf_admin_string('term'),
                    'type' => SelectRemoteControl::TYPE,
                    'source' => $taxonomyField->getApiEndpoint(),
                ]
            );

            $this->add_control(
                'main_field_terms_' . $taxonomyField->getKey(),
                [
                    'label' => tdf_admin_string('terms'),
                    'type' => Controls_Manager::REPEATER,
                    'fields' => $terms->get_controls(),
                    'prevent_empty' => false,
                    'condition' => [
                        'main_field_taxonomy' => $taxonomyField->getKey(),
                    ]
                ]
            );
        }
    }

    public function hasMainFieldAllOption(): bool
    {
        return !empty($this->get_settings_for_display('main_field_all'));
    }

    public function getMainFieldAllImage(): string
    {
        $image = $this->get_settings_for_display('main_field_all_image');

        return $image['url'] ?? '';
    }

    /**
     * @param Collection $termsData
     * @return Collection|CustomTerm[]
     */
    public function getMainFieldTerms(Collection $termsData): Collection
    {
        return $termsData->map(static function ($termData) {
            return $termData['term'];
        });
    }

    public function getMainFieldTermsData(): Collection
    {
        $taxonomyKey = $this->get_settings_for_display('main_field_taxonomy');
        if (empty($taxonomyKey)) {
            return tdf_collect();
        }

        $taxonomyField = tdf_taxonomy_fields()->find(static function ($taxonomy) use ($taxonomyKey) {
            /* @var TaxonomyField $taxonomy */
            return $taxonomy->getKey() === $taxonomyKey;
        });

        if (!$taxonomyField instanceof TaxonomyField) {
            return tdf_collect();
        }

        $termsData = $this->get_settings_for_display('main_field_terms_' . $taxonomyKey);
        if (empty($termsData)) {
            return tdf_collect();
        }

        return tdf_collect($termsData)
            ->map(static function ($termData) {
                return [
                    'term' => tdf_term_factory()->create((int)$termData['term']),
                    'image' => $termData['image'] ?? false,
                ];
            })
            ->filter(static function ($termData) {
                return $termData['term'] instanceof CustomTerm;
            });
    }

    /**
     * @return TaxonomyField|false
     */
    public function getMainFieldTaxonomy()
    {
        $taxonomyKey = $this->get_settings_for_display('main_field_taxonomy');
        if (empty($taxonomyKey)) {
            return false;
        }

        return tdf_taxonomy_fields()->find(static function ($taxonomy) use ($taxonomyKey) {
            /* @var TaxonomyField $taxonomy */
            return $taxonomy->getKey() === $taxonomyKey;
        });
    }

    /**
     * @return Collection|SearchField[]
     */
    public function getFields(): Collection
    {
        return $this->getSearchFields('fields');
    }

	public function getTermCount(array $params = []): array
	{
		if (!isset($params['filters'])) {
			return (new SearchModels($params))->getTermsCount();
		}

		return (new SearchModels($params))
			->getTermsCount($params['filters']);
	}

	public function getInitialFilters(CustomTerm $term): array
	{
		return [
			[
				'key' => $term->getTaxonomyKey(),
				'values' => [$term->getId()],
				'type' => 'taxonomy',
                'terms' => [$term],
			]
		];
	}
}
