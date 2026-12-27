<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Field\Helpers\SimpleTextValue;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasLabelStyleSection;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasResponsiveBackgroundSection;

class ListingAttributesWidget extends BaseModelSingleWidget
{
    use HasLabelStyleSection;
    use HasResponsiveBackgroundSection;

    public function getKey(): string
    {
        return 'listing_attributes';
    }

    public function getName(): string
    {
        return esc_html__('Listing Attributes', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addLabelStyleSection();

        $this->addAttributesStyleSection();

        $this->addAttributeStyleSection();

        $this->addBottomSeparatorStyleSection();

        $this->addBottomAttributesStyleSection();

        $this->addBottomAttributeStyleSection();

        $this->addResponsiveBackgroundSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addLabelControl();

        $this->addFieldsControl();

        $this->addBottomAttributesControl();

        $this->endControlsSection();
    }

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
            'icon',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::ICONS,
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
        $options = [];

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

    private function addBottomAttributesControl(): void
    {
        $attributes = new Repeater();

        $attributes->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::ICONS,
            ]
        );

        $attributes->add_control(
            'type',
            [
                'label' => esc_html__('Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'publish_date_diff' => esc_html__('Publish Date Difference', 'myhome-core'),
                    'listing_id' => esc_html__('Listing ID', 'myhome-core'),
                    'views' => esc_html__('Views', 'myhome-core'),
                    'publish_date' => esc_html__('Publish Date', 'myhome-core'),
                    'update_date' => esc_html__('Update Date', 'myhome-core'),
                ],
                'default' => 'publish_date_diff',
            ]
        );

        $attributes->add_control(
            'text_before',
            [
                'label' => esc_html__('Text Before', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $attributes->add_control(
            'text_after',
            [
                'label' => esc_html__('Text After', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->add_control(
            'bottom_attributes',
            [
                'label' => esc_html__('Bottom Attributes', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $attributes->get_controls(),
                'prevent_empty' => false,
            ]
        );
    }

    public function getBottomAttributes(): Collection
    {
        $listing = $this->getModel();
        if (!$listing) {
            return tdf_collect();
        }

        $fields = $this->get_settings_for_display('bottom_attributes');
        if (!is_array($fields) || empty($fields)) {
            return tdf_collect();
        }

        return tdf_collect($fields)->map(static function (array $field) use ($listing) {
            $value = '';
            switch ($field['type']) {
                case 'publish_date_diff':
                    $value = $listing->getPublishDateDiff();
                    break;
                case 'views':
                    $value = $listing->getViews();
                    break;
                case 'listing_id':
                    $value = $listing->getId();
                    break;
                case 'publish_date':
                    $value = $listing->getPublishDate();
                    break;
                case 'update_date':
                    $value = $listing->getModifiedDate();
                    break;
            }

            if (empty($value)) {
                return false;
            }

            $field['value'] = $value;

            return $field;
        })->filter(static function ($field) {
            return $field !== false && $field !== null;
        });
    }

    private function addAttributesStyleSection(): void
    {
        $this->startStyleControlsSection('myhome_listing_attributes', esc_html__('Attributes', 'myhome-core'));

        // Columns control - allow setting responsive number of columns
        $this->add_responsive_control(
            'attributes_columns',
            [
                'label' => esc_html__('Columns', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__('Default (auto)', 'myhome-core'),
                    'grid-template-columns: repeat(1, 1fr)' => '1',
                    'grid-template-columns: repeat(2, 1fr)' => '2',
                    'grid-template-columns: repeat(3, 1fr)' => '3',
                    'grid-template-columns: repeat(4, 1fr)' => '4',
                    'grid-template-columns: repeat(5, 1fr)' => '5',
                    'grid-template-columns: repeat(6, 1fr)' => '6',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes__grid' => '{{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control('attributes_column_gap', [
            'label' => esc_html__('Columns Gap', 'myhome-core'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .myhome-listing-attributes__grid' => 'column-gap: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('attributes_row_gap', [
            'label' => esc_html__('Rows Gap', 'myhome-core'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .myhome-listing-attributes__grid' => 'row-gap: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->endControlsSection();
    }

    private function addAttributeStyleSection(): void
    {
        $this->startStyleControlsSection('myhome_listing_attributes_attribute', esc_html__('Attribute', 'myhome-core'));

        $this->add_control(
            'attribute_icon_heading',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'attribute_icon_color',
            [
                'label' => esc_html__('Fill', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute__icon i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-attribute__icon svg' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-attribute__icon path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'attribute_icon_stroke_color',
            [
                'label' => esc_html__('Stroke', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute__icon svg' => 'stroke: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-attribute__icon path' => 'stroke: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'attribute_icon_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute__icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-listing-attribute__icon svg' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'attribute_value_text_heading',
            [
                'label' => esc_html__('Value', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'attribute_value_text_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute__value-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'attribute_value_text_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-attribute__value-text',
            ]
        );

        $this->add_control(
            'attribute_text_before_heading',
            [
                'label' => esc_html__('Text Before', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'attribute_text_before_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute__text-before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'attribute_text_before_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-attribute__text-before',
            ]
        );

        $this->add_control(
            'attribute_text_after_heading',
            [
                'label' => esc_html__('Text After', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'attribute_text_after_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute__text-after' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'attribute_text_after_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-attribute__text-after',
            ]
        );

        $this->endControlsSection();
    }

    private function addBottomSeparatorStyleSection(): void
    {
        $this->startStyleControlsSection('myhome_listing_bottom_separator', esc_html__('Bottom Separator', 'myhome-core'));

        $this->add_control(
            'bottom_separator_heading',
            [
                'label' => esc_html__('Separator', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'bottom_separator_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes__bottom' => 'border-top-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bottom_separator_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes__bottom' => 'border-top-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'bottom_separator_style',
            [
                'label' => esc_html__('Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => esc_html__('None', 'myhome-core'),
                    'solid' => esc_html__('Solid', 'myhome-core'),
                    'double' => esc_html__('Double', 'myhome-core'),
                    'dotted' => esc_html__('Dotted', 'myhome-core'),
                    'dashed' => esc_html__('Dashed', 'myhome-core'),
                    'groove' => esc_html__('Groove', 'myhome-core'),
                    'ridge' => esc_html__('Ridge', 'myhome-core'),
                    'inset' => esc_html__('Inset', 'myhome-core'),
                    'outset' => esc_html__('Outset', 'myhome-core'),
                ],
                'default' => 'solid',
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes__bottom' => 'border-top-style: {{VALUE}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addBottomAttributesStyleSection(): void
    {
        $this->startStyleControlsSection('myhome_listing_bottom_attributes', esc_html__('Bottom Attributes', 'myhome-core'));

        $this->add_responsive_control(
            'bottom_attributes_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes__bottom' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bottom_attributes_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes__bottom' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bottom_attributes_column_gap',
            [
                'label' => esc_html__('Columns Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes__bottom' => 'column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bottom_attributes_row_gap',
            [
                'label' => esc_html__('Rows Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes__bottom' => 'row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addBottomAttributeStyleSection(): void
    {
        $this->startStyleControlsSection('myhome_listing_bottom_attribute', esc_html__('Bottom Attribute', 'myhome-core'));

        $this->add_control(
            'bottom_attribute_icon_heading',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'bottom_attribute_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-bottom-attribute__icon i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-listing-bottom-attribute__icon path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bottom_attribute_icon_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-bottom-attribute__icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-listing-bottom-attribute__icon svg' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'bottom_attribute_value_text_heading',
            [
                'label' => esc_html__('Value', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'bottom_attribute_value_text_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-bottom-attribute__value' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'bottom_attribute_value_text_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-bottom-attribute__value',
            ]
        );

        $this->add_control(
            'bottom_attribute text_before_heading',
            [
                'label' => esc_html__('Text Before', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'bottom_attribute_text_before_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-bottom-attribute__text-before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'bottom_attribute_text_before_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-bottom-attribute__text-before',
            ]
        );

        $this->add_control(
            'bottom_attribute_text_after_heading',
            [
                'label' => esc_html__('Text After', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'bottom_attribute_text_after_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-bottom-attribute__text-after' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'bottom_attribute_text_after_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-bottom-attribute__text-after',
            ]
        );

        $this->endControlsSection();
    }
}
