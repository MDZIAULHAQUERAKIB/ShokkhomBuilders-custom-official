<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Field\Field;
use Tangibledesign\Framework\Models\Field\Helpers\SimpleTextValue;
use Tangibledesign\Framework\Models\Field\NumberField;
use Tangibledesign\Framework\Models\Field\PriceField;
use Tangibledesign\Framework\Models\Field\SalaryField;
use Tangibledesign\Framework\Models\Field\TaxonomyField;
use Tangibledesign\Framework\Models\Field\TextField;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextareaControl;

class CompareAreaWidget extends BaseGeneralWidget
{
    use TextareaControl;

    public function getKey(): string
    {
        return 'compare_area';
    }

    public function getName(): string
    {
        return esc_html__('Compare Listings', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addFieldsControl();

        $this->endControlsSection();

        $this->addStyleControls();
    }

    private function addFieldsControl(): void
    {
        $fields = new Repeater();

        $fields->add_control(
            'field',
            [
                'label' => esc_html__('Field', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => $this->getFieldsControlOptions(),
            ]
        );

        $this->add_control(
            'fields',
            [
                'label' => esc_html__('Fields', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $fields->get_controls(),
                'prevent_empty' => false,
            ]
        );
    }

    private function addStyleControls(): void
    {
        $this->startStyleControlsSection('compare_area_style', esc_html__('Compare Area', 'myhome-core'));

        $this->add_control(
            'compare_area_image_heading',
            [
                'label' => esc_html__('Image', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'compare_area_image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__image' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'compare_area_row_border_heading',
            [
                'label' => esc_html__('Row Border', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'compare_area_row_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__row--with-border' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'compare_area_count_heading',
            [
                'label' => esc_html__('Count', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'compare_area_count_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__heading-count' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'compare_area_count_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__heading-count' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'compare_area_count_typography',
                'selector' => '{{WRAPPER}} .myhome-compare-area__heading-count',
            ]
        );

        $this->add_control(
            'compare_area_count_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 6,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__heading-count' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'compare_area_lock_heading',
            [
                'label' => esc_html__('Lock Button', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'compare_area_lock_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__lock' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'compare_area_remove_heading',
            [
                'label' => esc_html__('Remove Button', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'compare_area_remove_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__remove' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'compare_area_remove_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__remove' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'compare_area_remove_icon_size',
            [
                'label' => esc_html__('Icon Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 8,
                        'max' => 64,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__remove svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('compare_area_remove_tabs');

        $this->start_controls_tab(
            'compare_area_remove_tab_normal',
            [
                'label' => esc_html__('Normal', 'myhome-core'),
            ]
        );

        $this->add_control(
            'compare_area_remove_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__remove' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'compare_area_remove_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__remove' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'compare_area_remove_icon_heading',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'compare_area_remove_icon_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__remove svg path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'compare_area_remove_tab_hover',
            [
                'label' => esc_html__('Hover', 'myhome-core'),
            ]
        );

        $this->add_control(
            'compare_area_remove_background_hover',
            [
                'label' => esc_html__('Background Hover', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__remove:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'compare_area_remove_border_color_hover',
            [
                'label' => esc_html__('Border Color Hover', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__remove:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'compare_area_remove_icon_hover_heading',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'compare_area_remove_icon_color_hover',
            [
                'label' => esc_html__('Icon Color Hover', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-compare-area__remove:hover svg path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    private function getFieldsControlOptions(): array
    {
        $options = [];

        foreach (tdf_ordered_fields()->filter(static function ($field) {
            return $field instanceof TaxonomyField
                || $field instanceof PriceField
                || $field instanceof SalaryField
                || $field instanceof TextField
                || $field instanceof NumberField;
        }) as $field) {
            /* @var Field $field */
            $options[$field->getKey()] = $field->getName();
        }

        return $options;
    }

    /**
     * @return Collection|Field[]
     */
    public function getFields(): Collection
    {
        $fields = $this->get_settings_for_display('fields');
        if (empty($fields) || !is_array($fields)) {
            return tdf_collect();
        }

        return tdf_collect($fields)
            ->map(static function ($field) {
                return $field['field'];
            })
            ->map(static function ($fieldKey) {
                return tdf_fields()->find(static function ($field) use ($fieldKey) {
                    /* @var Field $field */
                    return $field->getKey() === $fieldKey &&
                        (
                            $field instanceof TaxonomyField
                            || $field instanceof PriceField
                            || $field instanceof SalaryField
                            || $field instanceof NumberField
                            || $field instanceof TextField
                        );
                });
            })->filter(static function ($field) {
                return $field !== false && $field !== null;
            });
    }

    /**
     * @param SimpleTextValue $field
     * @return Collection|false
     */
    public function getValues(SimpleTextValue $field)
    {
        $values = tdf_collect();

        foreach (tdf_app('compareModels') as $mhListing) {
            /* @var Model $mhListing */
            $values[] = implode(', ', $field->getSimpleTextValue($mhListing));
        }

        $check = $values->find(static function ($value) {
            return !empty($value);
        });

        if (!$check) {
            return false;
        }

        return $values;
    }

    public function getBreakpoints(): array
    {
        return [
            'mobile' => 767,
            'tablet' => 1024,
        ];
    }

    public function getItemsToShow(): array
    {
        return [
            'mobile' => 1,
            'tablet' => 2,
            'desktop' => 3,
        ];
    }
}
