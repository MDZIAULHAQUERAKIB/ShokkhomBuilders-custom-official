<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Field\Helpers\SimpleTextValue;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait ListingAttributesControl
{
    use Control;

    /**
     * @return Model|false
     */
    abstract public function getModel();

    private function addFieldsControl(): void
    {
        $fields = new Repeater();

        $options = $this->getFieldOptions();

        $fields->add_control(
            'id',
            [
                'label' => esc_html__('Field', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => $options,
            ]
        );

        $fields->add_control(
            'text_before',
            [
                'label' => esc_html__('Text Before', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $fields->add_control(
            'text_after',
            [
                'label' => esc_html__('Text After', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $fields->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::ICONS,
            ]
        );

        $this->add_control(
            'fields',
            [
                'label' => esc_html__('Fields', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $fields->get_controls(),
            ]
        );
    }

    private function getFieldOptions(): array
    {
        $options = [
            'featured' => esc_html__('Is Featured', 'myhome-core'),
        ];

        foreach (tdf_simple_text_value_fields() as $field) {
            $options[$field->getId()] = $field->getName();
        }

        return $options;
    }

    public function getAttributes(): Collection
    {
        $listing = $this->getModel();
        if (!$listing) {
            return tdf_collect();
        }

        $fields = $this->get_settings_for_display('fields');
        if (!is_array($fields) || empty($fields)) {
            return tdf_collect();
        }

        return tdf_collect($fields)->map(static function (array $field) use ($listing) {
            if ($field['id'] === 'featured') {
                if (!$listing->isFeatured()) {
                    return false;
                }

                $field['value'] = [tdf_string('featured')];

                return $field;
            }

            $fieldId = (int)$field['id'];

            $simpleTextValueField = tdf_simple_text_value_fields()->find(static function ($field) use ($fieldId) {
                /* @var SimpleTextValue $field */
                return $field->getId() === $fieldId;
            });

            if (!$simpleTextValueField instanceof SimpleTextValue) {
                return false;
            }

            $value = $simpleTextValueField->getSimpleTextValue($listing);
            if (empty($value)) {
                return false;
            }

            $field['value'] = $value;

            return $field;
        })->filter(static function ($field) {
            return $field !== false && $field !== null;
        });
    }
}