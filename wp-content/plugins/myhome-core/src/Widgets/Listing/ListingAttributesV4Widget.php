<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Field\Helpers\SimpleTextValue;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasLabelStyleSection;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasResponsiveBackgroundSection;

class ListingAttributesV4Widget extends BaseModelSingleWidget
{
    use HasLabelStyleSection;
    use HasResponsiveBackgroundSection;

    public function getKey(): string
    {
        return 'listing_attributes_v4';
    }

    public function getName(): string
    {
        return esc_html__('Listing Attributes V2', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addLabelStyleSection();

        $this->addAttributesStyleSection();

        $this->addAttributeStyleSection();

        $this->addResponsiveBackgroundSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addLabelControl(esc_html__('Listing Attributes', 'myhome-core'));

        $this->addAttributesControl();

        $this->endControlsSection();
    }

    private function addAttributesControl(): void
    {
        $fields = new Repeater();

        $fields->add_control(
            'field',
            [
                'label' => esc_html__('Field', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => $this->getOptions(),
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

    private function getOptions(): array
    {
        $fields = [
            'listing_id' => 'Listing ID',
            'listing_publish_date' => 'Publish Date',
            'listing_publish_date_diff' => 'Publish Date Difference',
            'listing_update_date' => 'Update Date',
        ];

        foreach (tdf_simple_text_value_fields() as $field) {
            $fields[$field->getKey()] = $field->getName();
        }

        return $fields;
    }

    /**
     * @return Collection|SimpleTextValue[]
     */
    protected function getFields(): Collection
    {
        $fields = $this->get_settings_for_display('fields');

        return tdf_collect($fields)->map(function ($fieldValue) {
            if (in_array($fieldValue['field'], ['listing_id', 'listing_publish_date', 'listing_update_date'])) {
                return $fieldValue['field'];
            }

            return tdf_simple_text_value_fields()->find(static function ($field) use ($fieldValue) {
                return $field->getKey() === $fieldValue['field'];
            });
        })->filter(static function ($field) {
            return $field !== false && $field !== null;
        });
    }

    public function getValues(Model $model): Collection
    {
        return $this->getFields()->map(static function ($field) use ($model) {
            if ($field === 'listing_id') {
                return [
                    'name' => tdf_string('listing_id'),
                    'value' => [$model->getId()],
                ];
            }

            if ($field === 'listing_publish_date') {
                return [
                    'name' => tdf_string('publish_date'),
                    'value' => [$model->getPublishDate()],
                ];
            }

            if ($field === 'listing_publish_date_diff') {
                return [
                    'name' => tdf_string('publish_date_diff'),
                    'value' => [$model->getPublishDateDiff()],
                ];
            }

            if ($field === 'listing_update_date') {
                return [
                    'name' => tdf_string('update_date'),
                    'value' => [$model->getModifiedDate()],
                ];
            }

            /** @var SimpleTextValue $field */
            return [
                'name' => $field->getName(),
                'value' => $field->getSimpleTextValue($model),
            ];
        })->filter(static function ($field) {
            return !empty($field['value']);
        });
    }

    private function addAttributesStyleSection(): void
    {
        $this->startStyleControlsSection('attributes_style', esc_html__('Attributes', 'myhome-core'));

        $this->add_responsive_control(
            'columns',
            [
                'label' => esc_html__('Columns', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'grid-template-columns: repeat(1, 1fr)' => '1',
                    'grid-template-columns: repeat(2, 1fr)' => '2',
                    'grid-template-columns: repeat(3, 1fr)' => '3',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes-v4__list' => '{{VALUE}}',
                ],
                'default' => 'grid-template-columns: repeat(1, 1fr)',
            ]
        );

        $this->add_responsive_control(
            'gap_between_columns',
            [
                'label' => esc_html__('Gap Between Columns (px)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes-v4__list' => 'grid-column-gap: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'gap_between_rows',
            [
                'label' => esc_html__('Gap Between Rows (px)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attributes-v4__list' => 'grid-row-gap: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addAttributeStyleSection(): void
    {
        $this->startStyleControlsSection('attribute_style', esc_html__('Attribute', 'myhome-core'));

        $this->add_control(
            'attribute_label',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'attribute_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v4__label' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'attribute_label_typography',
                'selector' => '{{WRAPPER}} .myhome-listing-attribute-v4__label',
            ]
        );

        $this->add_control(
            'attribute_value',
            [
                'label' => esc_html__('Value', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'attribute_value_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v4__value' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'attribute_value_typography',
                'selector' => '{{WRAPPER}} .myhome-listing-attribute-v4__value',
            ]
        );

        $this->add_control(
            'attribute_bottom_line_heading',
            [
                'label' => esc_html__('Bottom Line', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'attribute_bottom_line_margin',
            [
                'label' => esc_html__('Space Between Line and Text (px)', 'myhome-core'),
                'label_block' => true,
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v4' => 'padding-bottom: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_control(
            'attribute_bottom_line_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v4' => 'border-bottom-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'attribute_bottom_line_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v4' => 'border-bottom-width: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_control(
            'attribute_bottom_line_style',
            [
                'label' => esc_html__('Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'solid' => 'Solid',
                    'dashed' => 'Dashed',
                    'dotted' => 'Dotted',
                    'double' => 'Double',
                    'groove' => 'Groove',
                    'ridge' => 'Ridge',
                    'inset' => 'Inset',
                    'outset' => 'Outset',
                    'none' => 'None',
                ],
                'default' => 'solid',
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-attribute-v4' => 'border-bottom-style: {{VALUE}}',
                ],
            ]
        );

        $this->endControlsSection();
    }
}