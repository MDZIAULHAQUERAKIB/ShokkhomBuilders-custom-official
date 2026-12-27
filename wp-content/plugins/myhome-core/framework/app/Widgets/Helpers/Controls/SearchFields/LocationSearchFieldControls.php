<?php


namespace Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields;


use Elementor\Controls_Manager;
use Elementor\Repeater;
use Tangibledesign\Framework\Search\Field\LocationSearchField;
use Tangibledesign\Framework\Models\Field\LocationField;

/**
 * Trait LocationSearchFieldControls
 * @package Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields
 */
trait LocationSearchFieldControls
{
    /**
     * @param Repeater $fields
     * @param bool $showRadiusField
     */
    protected function addLocationFieldSettings(
        Repeater $fields,
        bool $showRadiusField = true,
        string $fieldControlKey = 'field',
        string $prefix = ''
    ): void
    {
        $locationFieldKeys = $this->getLocationFieldKeys();
        $placeholderKey = $prefix . LocationSearchField::PLACEHOLDER;
        $askForLocationKey = $prefix . LocationSearchField::ASK_FOR_LOCATION;
        $showMyLocationButtonKey = $prefix . LocationSearchField::SHOW_MY_LOCATION_BUTTON;
        $showRadiusKey = $prefix . LocationSearchField::SHOW_RADIUS;
        $radiusPlaceholderKey = $prefix . LocationSearchField::RADIUS_PLACEHOLDER;
        $radiusValuesKey = $prefix . LocationSearchField::RADIUS_VALUES;
        $defaultRadiusKey = $prefix . LocationSearchField::DEFAULT_RADIUS;

        $fields->add_control(
            $placeholderKey,
            [
                'label' => tdf_admin_string('placeholder'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'condition' => array_merge([
                    $fieldControlKey => $locationFieldKeys
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $askForLocationKey,
            [
                'label' => tdf_admin_string('ask_for_location'),
                'label_block' => true,
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
                'condition' => array_merge([
                    $fieldControlKey => $locationFieldKeys
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $showMyLocationButtonKey,
            [
                'label' => tdf_admin_string('display_my_location_button'),
                'label_block' => true,
                'type' => Controls_Manager::SWITCHER,
                'default' => '1',
                'return_value' => '1',
                'condition' => array_merge([
                    $fieldControlKey => $locationFieldKeys
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        if ($showRadiusField) {
            $this->addRadiusControls(
                $fields,
                $locationFieldKeys,
                $fieldControlKey,
                $showRadiusKey,
                $radiusPlaceholderKey,
                $radiusValuesKey,
                $defaultRadiusKey
            );
        } else {
            $fields->add_control(
                $showRadiusKey,
                [
                    'type' => Controls_Manager::HIDDEN,
                    'default' => '0',
                    'return_value' => '0',
                    'condition' => array_merge([
                        $fieldControlKey => $locationFieldKeys
                    ], $this->getSingleFieldModeCondition($fieldControlKey))
                ]
            );
        }
    }

    /**
     * @param Repeater $fields
     * @param array $locationFieldKeys
     */
    private function addRadiusControls(
        Repeater $fields,
        array $locationFieldKeys,
        string $fieldControlKey,
        string $showRadiusKey,
        string $radiusPlaceholderKey,
        string $radiusValuesKey,
        string $defaultRadiusKey
    ): void
    {
        $fields->add_control(
            $showRadiusKey,
            [
                'label' => tdf_admin_string('display_radius_control'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '0',
                'return_value' => '1',
                'condition' => array_merge([
                    $fieldControlKey => $locationFieldKeys
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $radiusPlaceholderKey,
            [
                'label' => tdf_admin_string('radius_placeholder'),
                'type' => Controls_Manager::TEXT,
                'condition' => array_merge([
                    $fieldControlKey => $locationFieldKeys,
                    $showRadiusKey => '1'
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $radiusValuesKey,
            [
                'label' => tdf_admin_string('radius_values'),
                'type' => Controls_Manager::TEXT,
                'default' => '10,20,30,50,75,100,200,500',
                'condition' => array_merge([
                    $fieldControlKey => $locationFieldKeys,
                    $showRadiusKey => '1'
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );

        $fields->add_control(
            $defaultRadiusKey,
            [
                'label' => tdf_admin_string('initial_radius_value'),
                'type' => Controls_Manager::TEXT,
                'default' => '30',
                'description' => tdf_admin_string('initial_radius_value_description'),
                'condition' => array_merge([
                    $fieldControlKey => $locationFieldKeys,
                    $showRadiusKey => '1'
                ], $this->getSingleFieldModeCondition($fieldControlKey))
            ]
        );
    }

    /**
     * @return array
     */
    private function getLocationFieldKeys(): array
    {
        return tdf_fields()
            ->filter(static function ($field) {
                return $field instanceof LocationField;
            })
            ->map(static function ($field) {
                /* @var LocationField $field */
                return $field->getKey();
            })
            ->values();
    }

}
