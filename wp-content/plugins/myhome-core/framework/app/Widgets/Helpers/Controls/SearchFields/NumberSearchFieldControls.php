<?php


namespace Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields;


use Elementor\Controls_Manager;
use Elementor\Repeater;
use Tangibledesign\Framework\Search\Field\NumberSearchField;
use Tangibledesign\Framework\Models\Field\NumberField;

/**
 * Trait NumberSearchFieldControls
 * @package Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields
 */
trait NumberSearchFieldControls
{
    /**
     * @param Repeater $fields
     * @param bool $sidebar
     * @return void
     */
    protected function addNumberFieldSettings(
        Repeater $fields,
        bool $sidebar = false,
        string $fieldControlKey = 'field',
        string $prefix = ''
    ): void
    {
        $numberFieldKeys = $this->getNumberFieldKeys();
        $controlKey = $this->getNumberFieldSettingKey($prefix, NumberSearchField::CONTROL);
        $placeholderKey = $this->getNumberFieldSettingKey($prefix, NumberSearchField::PLACEHOLDER);
        $placeholderFromKey = $this->getNumberFieldSettingKey($prefix, NumberSearchField::PLACEHOLDER_FROM);
        $placeholderToKey = $this->getNumberFieldSettingKey($prefix, NumberSearchField::PLACEHOLDER_TO);
        $compareTypeKey = $this->getNumberFieldSettingKey($prefix, NumberSearchField::COMPARE_TYPE);
        $valuesKey = $this->getNumberFieldSettingKey($prefix, NumberSearchField::VALUES);
        $addGreaterThanValueKey = $this->getNumberFieldSettingKey($prefix, NumberSearchField::ADD_GREATER_THAN_VALUE);

        $options = [
            NumberSearchField::CONTROL_TEXT_INPUT_RANGE => tdf_admin_string('text_input_range'),
            NumberSearchField::CONTROL_SELECT => tdf_admin_string('select'),
        ];

        if ($sidebar) {
            $options[NumberSearchField::CONTROL_RADIO] = tdf_admin_string('radio');
        }

        $fields->add_control(
            $controlKey,
            [
                'label' => tdf_admin_string('control'),
                'type' => Controls_Manager::SELECT,
                'options' => $options,
                'default' => NumberSearchField::CONTROL_TEXT_INPUT_RANGE,
                'condition' => array_merge([
                    $fieldControlKey => $numberFieldKeys,
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $placeholderKey,
            [
                'label' => tdf_admin_string('placeholder'),
                'type' => Controls_Manager::TEXT,
                'condition' => array_merge([
                    $fieldControlKey => $numberFieldKeys,
                    $controlKey => [
                        NumberSearchField::CONTROL_SELECT,
                    ],
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $placeholderFromKey,
            [
                'label' => tdf_admin_string('placeholder_from'),
                'type' => Controls_Manager::TEXT,
                'condition' => array_merge([
                    $fieldControlKey => $numberFieldKeys,
                    $controlKey => NumberSearchField::CONTROL_TEXT_INPUT_RANGE
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $placeholderToKey,
            [
                'label' => tdf_admin_string('placeholder_to'),
                'type' => Controls_Manager::TEXT,
                'condition' => array_merge([
                    $fieldControlKey => $numberFieldKeys,
                    $controlKey => NumberSearchField::CONTROL_TEXT_INPUT_RANGE
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $compareTypeKey,
            [
                'label' => tdf_admin_string('compare_type'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    NumberSearchField::COMPARE_TYPE_GREATER => tdf_admin_string('greater_than'),
                    NumberSearchField::COMPARE_TYPE_LESS => tdf_admin_string('less_than'),
                    NumberSearchField::COMPARE_TYPE_EQUAL => tdf_admin_string('equal'),
                ],
                'default' => NumberSearchField::COMPARE_TYPE_GREATER,
                'condition' => array_merge([
                    $fieldControlKey => $numberFieldKeys,
                    $controlKey => [
                        NumberSearchField::CONTROL_SELECT,
                        NumberSearchField::CONTROL_RADIO,
                        NumberSearchField::CONTROL_BUTTON_GROUP,
                    ],
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $valuesKey,
            [
                'label' => tdf_admin_string('values'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => '1000,2000,3000',
                'description' => tdf_admin_string('number_values'),
                'condition' => array_merge([
                    $fieldControlKey => $numberFieldKeys,
                    $controlKey => [
                        NumberSearchField::CONTROL_SELECT,
                        NumberSearchField::CONTROL_RADIO,
                        NumberSearchField::CONTROL_BUTTON_GROUP,
                    ],], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $addGreaterThanValueKey,
            [
                'label' => tdf_admin_string('add_greater_than_value'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
                'conditions' => [
                    'terms' => [
                        ...$this->getSingleFieldModeConditionTerms($fieldControlKey),
                        [
                            'name' => $fieldControlKey,
                            'operator' => 'in',
                            'value' => $numberFieldKeys
                        ],
                        [
                            'relation' => 'or',
                            'terms' => [
                                [
                                    'terms' => [
                                        [
                                            'name' => $controlKey,
                                            'operator' => 'in',
                                            'value' => [
                                                NumberSearchField::CONTROL_SELECT,
                                                NumberSearchField::CONTROL_RADIO,
                                                NumberSearchField::CONTROL_BUTTON_GROUP,
                                            ]
                                        ],
                                        [
                                            'name' => $compareTypeKey,
                                            'operator' => '=',
                                            'value' => NumberSearchField::COMPARE_TYPE_LESS
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                ]
            ]
        );
    }

    /**
     * @return array
     */
    private function getNumberFieldKeys(): array
    {
        return tdf_fields()
            ->filter(static function ($field) {
                return $field instanceof NumberField;
            })->map(static function ($field) {
                /* @var NumberField $field */
                return $field->getKey();
            })->values();
    }

    private function getNumberFieldSettingKey(string $prefix, string $key): string
    {
        return $prefix === '' ? $key : $prefix . $key;
    }

}
