<?php

namespace Tangibledesign\MyHome\Elementor;

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Helpers\Data\AddressTypesHelper;
use Tangibledesign\Framework\Models\Field\Field;
use Tangibledesign\Framework\Models\Field\PriceField;
use Tangibledesign\Framework\Models\Field\SalaryField;
use Tangibledesign\MyHome\Enums\ListingAttributeType;
use Tangibledesign\MyHome\Enums\ListingRowCardBottomAttributeType;
use Tangibledesign\MyHome\Enums\RatingType;

class ListingCardTab extends Tab_Base
{
    public function get_id(): string
    {
        return 'myhome-listing-card';
    }

    public function get_title(): string
    {
        return esc_html__('Listing Card', 'myhome-core');
    }

    public function get_group(): string
    {
        return 'theme-style';
    }

    public function get_icon(): string
    {
        return 'fas fa-paint-brush';
    }

    protected function register_tab_controls(): void
    {
        $this->start_controls_section(
            'myhome_listing_card',
            [
                'label' => esc_html__('MyHome Listing Card', 'myhome-core'),
                'tab' => $this->get_id(),
            ]
        );

        $this->addNameControls();

        $this->addMainValueControls();

        $this->addLabelControls();

        $this->addCardAttributesControls();

        $this->addAdditionalDetailsControls();

        $this->addDescriptionControls();

        $this->addRowBottomControls();

        $this->addUserPhoneNumberControls();

        $this->addGalleryControls();

        $this->addRatingControls();

        $this->addUserControls();

        $this->addSpacingControls();

        $this->addBorderControls();

        $this->addHoverEffectsControls();

        $this->addIconButtonControls();

        $this->end_controls_section();
    }

    private function addMainValueControls(): void
    {
        $this->add_control(
            'myhome_listing_main_value_heading',
            [
                'label' => esc_html__('Main Value', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $fields = tdf_ordered_fields()->filter(static function ($field) {
            return $field instanceof PriceField || $field instanceof SalaryField;
        });

        $options = [];

        foreach ($fields as $field) {
            /*  @var Field $field */
            $options[$field->getKey()] = $field->getName();
        }

        $this->add_control(
            'myhome_listing_main_value',
            [
                'label' => esc_html__('Field', 'myhome-core'),
                'type' => Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $options,
            ]
        );

        $this->add_control(
            'myhome_listing_main_value_when_empty',
            [
                'label' => esc_html__('When Empty', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->add_control(
            'myhome_listing_card_price_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-main-value' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'myhome_listing_card_price_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => $this->getWrapper() . ' .myhome-listing-card-main-value',
            ]
        );
    }

    private function addBorderControls(): void
    {
        $this->add_control(
            'myhome_listing_card_border_heading',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'myhome_listing_card_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card' => '--mh-listing-border-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row' => '--mh-listing-border-color: {{VALUE}};',
                ],
            ]
        );
    }

    private function addCardAttributesControls(): void
    {
        $this->add_control(
            'myhome_listing_card_attributes_heading',
            [
                'label' => esc_html__('Attributes', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('myhome_listing_card_attributes_tabs');

        $this->start_controls_tab('myhome_listing_card_attributes_tab', ['label' => esc_html__('Regular', 'myhome-core')]);

        $this->addAttributesControl('myhome_listing_attributes');

        $this->end_controls_tab();

        $this->start_controls_tab('myhome_listing_card_row_attributes_tab', ['label' => esc_html__('Row', 'myhome-core')]);

        $this->addAttributesControl('myhome_row_listing_attributes');

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'myhome_listing_card_attributes_style_heading',
            [
                'label' => esc_html__('Attributes Style', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'attributes_icon_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-attribute__icon path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-attribute__icon i' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'attributes_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-attribute' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'attributes_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-attribute' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'attributes_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-attribute' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'attributes_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-attribute' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

    }

    private function addSpacingControls(): void
    {
        $this->add_control(
            'myhome_listing_card_spacing_heading',
            [
                'label' => esc_html__('Spacing', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('myhome_listing_card_spacing_tabs');

        $this->start_controls_tab('myhome_listing_card_spacing_regular_tab', ['label' => esc_html__('Regular', 'myhome-core')]);

        $this->add_responsive_control(
            'myhome_listing_card_content_padding',
            [
                'label' => esc_html__('Content Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_bottom_padding',
            [
                'label' => esc_html__('Bottom Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__bottom' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_title_to_address_spacing',
            [
                'label' => esc_html__('Additional Attributes Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__additional-attributes' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_address_to_price_spacing',
            [
                'label' => esc_html__('Price Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__value' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-listing-card .myhome-listing-card-main-value' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_price_to_attributes_spacing',
            [
                'label' => esc_html__('Attributes Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__attributes' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('myhome_listing_card_spacing_row_tab', ['label' => esc_html__('Row', 'myhome-core')]);

        $this->add_responsive_control(
            'myhome_listing_card_content_padding_row',
            [
                'label' => esc_html__('Content Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-row__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_bottom_padding_row',
            [
                'label' => esc_html__('Bottom Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-row__bottom' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_title_to_address_spacing_row',
            [
                'label' => esc_html__('Additional Attributes Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-row__additional-attributes' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_address_to_price_spacing_row',
            [
                'label' => esc_html__('Price Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-row__value' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-listing-row .myhome-listing-card-main-value' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_price_to_attributes_spacing_row',
            [
                'label' => esc_html__('Attributes Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-row__attributes' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_row_height',
            [
                'label' => esc_html__('Row Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 800,
                    ],
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-row' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function addAdditionalDetailsControls(): void
    {
        $this->add_control(
            'myhome_listing_card_additional_details_heading',
            [
                'label' => esc_html__('Additional Details', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('myhome_listing_card_additional_details_tabs');

        $this->start_controls_tab('myhome_listing_card_regular_additional_details_tab', ['label' => esc_html__('Regular', 'myhome-core')]);

        $this->addAdditionalDetailsFieldsControl('myhome_listing_card_regular_additional_details');

        $this->end_controls_tab();

        $this->start_controls_tab('myhome_listing_card_row_additional_details_tab', ['label' => esc_html__('Row', 'myhome-core')]);

        $this->addAdditionalDetailsFieldsControl('myhome_listing_card_row_additional_details');

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'myhome_listing_card_address_heading',
            [
                'label' => esc_html__('Address', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'card_address_lines',
            [
                'label' => esc_html__('Max Lines Number', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'step' => 1,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-additional-attribute--' . ListingAttributeType::ADDRESS . ' .myhome-listing-card-additional-attribute__value' => '-webkit-line-clamp: {{VALUE}}; line-clamp: {{VALUE}}; display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden;',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_additional_details_style_heading',
            [
                'label' => esc_html__('Additional Details Style', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'card_meta_icon_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-additional-attribute__icon path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'card_meta_text_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-additional-attribute__value' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'card_meta_typo',
                'selector' => $this->getWrapper() . ' .myhome-listing-card-additional-attribute__value',
            ]
        );
    }

    private function addRowBottomControls(): void
    {
        $this->add_control(
            'myhome_listing_card_row_bottom_heading',
            [
                'label' => esc_html__('Row Bottom Attributes', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'myhome_listing_card_row_bottom_left_type',
            [
                'label' => esc_html__('Bottom Left Attribute', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => ListingRowCardBottomAttributeType::getLabels(),
                'default' => ListingRowCardBottomAttributeType::USER,
            ]
        );

        $this->add_control(
            'myhome_listing_card_row_bottom_right_type',
            [
                'label' => esc_html__('Bottom Right Attribute', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => ListingRowCardBottomAttributeType::getLabels(),
                'default' => ListingRowCardBottomAttributeType::MAIN_VALUE,
            ]
        );
    }

    private function addAvatarControls(): void
    {
        $this->add_control(
            'myhome_listing_card_avatar_heading',
            [
                'label' => esc_html__('Avatar', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_avatar_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-user__icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; min-width: {{SIZE}}{{UNIT}}; --mh-user-placeholder-size: {{SIZE}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-listing-card-user__icon-wrapper' => 'flex: 0 0 {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_avatar_placeholder_font_size',
            [
                'label' => esc_html__('Placeholder Initials Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 6,
                        'max' => 120,
                    ],
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-user-image-placeholder__initials' => '--mh-user-placeholder-font-size: {{SIZE}}{{UNIT}}; --mh-user-placeholder-font-size-min: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_avatar_placeholder_background',
            [
                'label' => esc_html__('Placeholder Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-user-image-placeholder' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_avatar_placeholder_color',
            [
                'label' => esc_html__('Placeholder Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-user-image-placeholder' => 'color: {{VALUE}};',
                ],
            ]
        );
    }

    private function addAdditionalDetailsFieldsControl(string $key): void
    {
        $fields = new Repeater();

        $fields->add_control(
            'type',
            [
                'label' => esc_html__('Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => ListingAttributeType::getLabels(),
                'default' => 'address',
            ]
        );

        $fields->add_control(
            'address_type',
            [
                'label' => esc_html__('Address Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => AddressTypesHelper::make()->getAddressTypes(),
                'condition' => [
                    'type' => ListingAttributeType::ADDRESS,
                ],
            ]
        );

        $this->add_control(
            $key,
            [
                'label' => esc_html__('Fields', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $fields->get_controls(),
                'prevent_empty' => false,
            ]
        );
    }

    /** @noinspection DuplicatedCode */
    private function addAttributesControl(string $controlKey): void
    {
        $options = [];
        foreach (tdf_simple_text_value_fields() as $field) {
            $options[tdf_prefix() . '_' . $field->getId()] = $field->getName();
        }

        $fields = new Repeater();

        $fields->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::ICONS,
            ]
        );

        $fields->add_control(
            'field',
            [
                'label' => esc_html__('Field', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => $options,
            ]
        );

        $this->add_control(
            $controlKey,
            [
                'label' => esc_html__('Attributes', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $fields->get_controls(),
                'prevent_empty' => false,
            ]
        );
    }

    private function addLabelControls(): void
    {
        $this->add_control(
            'myhome_listing_card_labels_heading',
            [
                'label' => esc_html__('Labels', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $options = [
            'featured' => esc_html__('Featured', 'myhome-core'),
        ];

        foreach (tdf_taxonomy_fields() as $field) {
            $options[$field->getKey()] = $field->getName();
        }

        foreach (tdf_text_fields() as $field) {
            $options[$field->getKey()] = $field->getName();
        }

        $fields = new Repeater();

        $fields->add_control(
            'value',
            [
                'label' => esc_html__('Value', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => $options,
            ]
        );

        $this->add_control(
            'myhome_listing_card_label',
            [
                'label' => esc_html__('Labels', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $fields->get_controls(),
                'prevent_empty' => false,
            ]
        );

        $this->add_control(
            'myhome_listing_card_labels_style_heading',
            [
                'label' => esc_html__('Labels Style', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_labels_position_top',
            [
                'label' => esc_html__('Labels Offset (Top)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__labels' => 'top: {{SIZE}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-listing-row__labels' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_labels_position_left',
            [
                'label' => esc_html__('Labels Offset (Left)', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__labels' => 'left: {{SIZE}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-listing-row__labels' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_label_border_radius',
            [
                'label' => esc_html__('Label Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-listing-row__label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'myhome_listing_card_label_padding',
            [
                'label' => esc_html__('Label Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    $this->getWrapper() . ' .myhome-listing-row__label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_label_color',
            [
                'label' => esc_html__('Featured Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-featured-label-selector' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'myhome_listing_card_label_bg_color',
            [
                'label' => esc_html__('Featured Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-featured-label-selector' => 'background-color: {{VALUE}};',
                ]
            ]
        );
    }

    private function addDescriptionControls(): void
    {
        $this->add_control(
            'card_description_heading',
            [
                'label' => esc_html__('Description', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('card_description_tabs');

        $this->start_controls_tab('card_description_regular_tab', ['label' => esc_html__('Regular', 'myhome-core')]);

        $this->add_control(
            'card_description_regular_show',
            [
                'label' => esc_html__('Display', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );

        $this->add_control(
            'card_description_regular_lines',
            [
                'label' => esc_html__('Max Lines Number', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 2,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__description' => '-webkit-line-clamp: {{VALUE}};',
                ],
                'condition' => [
                    'card_description_regular_show' => '1',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('card_description_row_tab', ['label' => esc_html__('Row', 'myhome-core')]);

        $this->add_control(
            'card_description_row_show',
            [
                'label' => esc_html__('Display', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'card_description_row_lines',
            [
                'label' => esc_html__('Max Lines Number', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 2,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-row__description' => '-webkit-line-clamp: {{VALUE}};',
                ],
                'condition' => [
                    'card_description_row_show' => '1',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'card_description_style_heading',
            [
                'label' => esc_html__('Description Style', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'card_description_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-description-selector' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row-description-selector' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'card_description_typo',
                'selector' => $this->getWrapper() . ' .myhome-listing-card-description-selector, ' . $this->getWrapper() . ' .myhome-listing-row-description-selector',
            ]
        );
    }

    private function addRatingControls(): void
    {
        $this->add_control(
            'myhome_listing_card_rating_heading',
            [
                'label' => esc_html__('Rating', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('myhome_listing_card_rating_tabs');

        $this->start_controls_tab('myhome_listing_card_rating_regular_tab', ['label' => esc_html__('Regular', 'myhome-core')]);

        $this->add_control(
            'myhome_listing_card_regular_rating_show',
            [
                'label' => esc_html__('Display', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );

        $this->add_control(
            'myhome_listing_card_regular_rating_type',
            [
                'label' => esc_html__('Rating Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => RatingType::getLabels(),
                'default' => RatingType::USER,
                'condition' => [
                    'myhome_listing_card_regular_rating_show' => '1',
                ]
            ]
        );

        $this->add_control(
            'myhome_listing_card_regular_rating_count_show',
            [
                'label' => esc_html__('Display Ratings Number', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
                'condition' => [
                    'myhome_listing_card_regular_rating_show' => '1',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('myhome_listing_card_row_rating_tab', ['label' => esc_html__('Row', 'myhome-core')]);

        $this->add_control(
            'myhome_listing_card_row_rating_show',
            [
                'label' => esc_html__('Display', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );

        $this->add_control(
            'myhome_listing_card_row_rating_type',
            [
                'label' => esc_html__('Rating Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => RatingType::getLabels(),
                'default' => RatingType::USER,
                'condition' => [
                    'myhome_listing_card_row_rating_show' => '1',
                ]
            ]
        );

        $this->add_control(
            'myhome_listing_card_row_rating_count_show',
            [
                'label' => esc_html__('Display Ratings Number', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
                'condition' => [
                    'myhome_listing_card_row_rating_show' => '1',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'myhome_listing_card_rating_style_heading',
            [
                'label' => esc_html__('Rating Style', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'myhome_listing_card_rating_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card .myhome-rating__rating' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row .myhome-rating__rating' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'myhome_listing_card_rating_count_color',
            [
                'label' => esc_html__('Number Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card .myhome-rating__count' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row .myhome-rating__count' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->start_controls_tabs('myhome_listing_card_rating_star_tabs');

        $this->start_controls_tab('myhome_listing_card_rating_star_empty_tab', ['label' => esc_html__('Empty', 'myhome-core')]);

        $this->add_control(
            'myhome_listing_card_rating_star_empty_color',
            [
                'label' => esc_html__('Star Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card .myhome-rating__star path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row .myhome-rating__star path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('myhome_listing_card_rating_star_active_tab', ['label' => esc_html__('Active', 'myhome-core')]);

        $this->add_control(
            'myhome_listing_card_rating_star_active_color',
            [
                'label' => esc_html__('Star Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card .myhome-rating__star--active path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row .myhome-rating__star--active path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function addNameControls(): void
    {
        $this->add_control(
            'card_name_heading',
            [
                'label' => esc_html__('Name', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'card_name_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-name-selector' => 'color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row-name-selector' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'card_name_typo',
                'selector' => $this->getWrapper() . ' .myhome-listing-card-name-selector, ' . $this->getWrapper() . ' .myhome-listing-row-name-selector',
            ]
        );

        $this->add_control(
            'card_name_max_lines',
            [
                'label' => esc_html__('Max Lines Number', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'step' => 1,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__name' => '-webkit-line-clamp: {{VALUE}}; line-clamp: {{VALUE}}; display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden;',
                    $this->getWrapper() . ' .myhome-listing-row__name' => '-webkit-line-clamp: {{VALUE}}; line-clamp: {{VALUE}}; display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden;',
                ],
            ]
        );
    }

    private function addUserPhoneNumberControls(): void
    {
        $this->add_control(
            'myhome_listing_card_user_phone_number_heading',
            [
                'label' => esc_html__('User Phone Number', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('myhome_listing_card_user_phone_number_tabs');

        $this->start_controls_tab(
            'myhome_listing_card_user_phone_number_regular_tab',
            ['label' => esc_html__('Regular', 'myhome-core')]
        );

        $this->addUserPhoneNumberVisibilityControls('regular');

        $this->end_controls_tab();

        $this->start_controls_tab(
            'myhome_listing_card_user_phone_number_row_tab',
            ['label' => esc_html__('Row', 'myhome-core')]
        );

        $this->addUserPhoneNumberVisibilityControls('row');

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'myhome_listing_card_user_phone_number_style_heading',
            [
                'label' => esc_html__('User Phone Style', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'myhome_listing_card_user_phone_number_icon_color',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-user-phone .myhome-simple-button path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'myhome_listing_card_user_phone_number_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-user-phone .myhome-simple-button' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'myhome_listing_card_user_phone_number_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card-user-phone .myhome-simple-button' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'myhome_listing_card_user_phone_number_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => $this->getWrapper() . ' .myhome-listing-card-user-phone .myhome-simple-button',
            ]
        );
    }

    private function addUserPhoneNumberVisibilityControls(string $controlId): void
    {
        $this->add_control(
            'myhome_listing_card_' . $controlId . '_show_user_phone',
            [
                'label' => esc_html__('Display', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );

        $this->add_control(
            'myhome_listing_card_' . $controlId . '_hide_user_phone_at_start',
            [
                'label' => esc_html__('Initially Hidden', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
                'condition' => [
                    'myhome_listing_card_' . $controlId . '_show_user_phone' => '1',
                ]
            ]
        );
    }

    private function getWrapper(): string
    {
        if (is_rtl()) {
            return '[dir] {{WRAPPER}}';
        }

        return '{{WRAPPER}}';
    }

    protected function addGalleryControls(): void
    {
        $this->add_control(
            'myhome_listing_card_gallery_heading',
            [
                'label' => esc_html__('Image', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->addGalleryFieldControl();

        $this->add_control(
            'myhome_listing_card_gallery',
            [
                'label' => esc_html__('Gallery', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'myhome_listing_card_max_images',
            [
                'label' => esc_html__('Max Image Number', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 20,
                'condition' => [
                    'myhome_listing_card_gallery' => '1',
                ]
            ]
        );

        $this->add_control(
            'myhome_listing_card_active_color',
            [
                'label' => esc_html__('Active Dot Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__pagination .myhome-swiper-pagination-bullet-active:before' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row__pagination .myhome-swiper-pagination-bullet-active:before' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'myhome_listing_card_gallery' => '1',
                ]
            ]
        );

        $this->add_control(
            'myhome_listing_card_image_size_heading',
            [
                'label' => esc_html__('Image Size', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->start_controls_tabs('myhome_listing_card_image_size_tabs');

        $this->start_controls_tab('myhome_listing_card_image_size_regular_tab', ['label' => esc_html__('Regular', 'myhome-core')]);

        $this->add_control(
            'myhome_listing_card_image_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => tdf_app('image_size_options'),
                'default' => tdf_prefix() . '_360_240',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('myhome_listing_card_image_size_row_tab', ['label' => esc_html__('Row', 'myhome-core')]);

        $this->add_control(
            'myhome_listing_row_image_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => tdf_app('image_size_options'),
                'default' => tdf_prefix() . '_360_240',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function addGalleryFieldControl(): void
    {
        if (tdf_gallery_fields()->count() <= 1) {
            return;
        }

        $fields = tdf_gallery_fields();

        $options = [];
        foreach ($fields as $field) {
            $options[$field->getKey()] = $field->getName();
        }

        $this->add_control(
            'myhome_listing_card_gallery_field',
            [
                'label' => esc_html__('Gallery Field', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => $options,
            ]
        );
    }

    private function addUserControls(): void
    {
        $this->add_control(
            'myhome_listing_card_user_heading',
            [
                'label' => esc_html__('User', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'myhome_listing_card_show_user',
            [
                'label' => esc_html__('Display User', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->addAvatarControls();
    }

    private function addHoverEffectsControls(): void
    {
        $this->add_control(
            'myhome_listing_card_hover_effects_heading',
            [
                'label' => esc_html__('Hover Effects', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'myhome_listing_card_hover_effect_style',
            [
                'label' => esc_html__('Hover Effect Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => esc_html__('None', 'myhome-core'),
                    'modern-lift' => esc_html__('Modern Lift Effect', 'myhome-core'),
                ],
                'default' => 'none',
                'selectors_dictionary' => [
                    'none' => '',
                    'modern-lift' => 'translateY(-4px)',
                ],
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card:hover' => '--mh-listing-hover-transform: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row:hover' => '--mh-listing-hover-transform: {{VALUE}};',
                ],
            ]
        );

        // Modern lift shadow (conditional)
        $this->add_control(
            'myhome_listing_card_modern_lift_shadow',
            [
                'type' => Controls_Manager::HIDDEN,
                'default' => 'var(--mh-shadow-card-hover-light)',
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card:hover' => '--mh-listing-hover-shadow: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row:hover' => '--mh-listing-hover-shadow: {{VALUE}};',
                ],
                'condition' => [
                    'myhome_listing_card_hover_effect_style' => 'modern-lift',
                ],
            ]
        );

        // Modern lift outline color (conditional)
        $this->add_control(
            'myhome_listing_card_modern_lift_outline',
            [
                'type' => Controls_Manager::HIDDEN,
                'default' => 'transparent',
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card:hover' => '--mh-listing-hover-outline-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row:hover' => '--mh-listing-hover-outline-color: {{VALUE}};',
                ],
                'condition' => [
                    'myhome_listing_card_hover_effect_style' => 'modern-lift',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_disable_image_zoom',
            [
                'label' => esc_html__('Disable Image Zoom on Hover', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '',
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card .myhome-swiper-container' => 'transform: scale(1) !important;',
                    $this->getWrapper() . ' .myhome-listing-card:hover .myhome-swiper-container' => 'transform: scale(1) !important;',
                    $this->getWrapper() . ' .myhome-listing-row .myhome-swiper-container' => 'transform: scale(1) !important;',
                    $this->getWrapper() . ' .myhome-listing-row:hover .myhome-swiper-container' => 'transform: scale(1) !important;',
                ],
            ]
        );
    }

    private function addIconButtonControls(): void
    {
        $this->add_control(
            'myhome_listing_card_icon_buttons_heading',
            [
                'label' => esc_html__('Icon Buttons (Quick Preview & Compare)', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->start_controls_tabs('myhome_listing_card_icon_buttons_tabs');

        // === NORMAL TAB ===
        $this->start_controls_tab(
            'myhome_listing_card_icon_buttons_normal_tab',
            ['label' => esc_html__('Normal', 'myhome-core')]
        );

        $this->add_control(
            'myhome_listing_card_icon_button_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__icon' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row__icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_icon_button_border',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__icon' => 'border-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row__icon' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_icon_button_color',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__icon svg path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row__icon svg path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        // === HOVER TAB ===
        $this->start_controls_tab(
            'myhome_listing_card_icon_buttons_hover_tab',
            ['label' => esc_html__('Hover', 'myhome-core')]
        );

        $this->add_control(
            'myhome_listing_card_icon_button_bg_hover',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__icon:hover:not(.myhome-listing-card__icon--active)' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row__icon:hover:not(.myhome-listing-row__icon--active)' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_icon_button_border_hover',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__icon:hover:not(.myhome-listing-card__icon--active)' => 'border-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row__icon:hover:not(.myhome-listing-row__icon--active)' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_icon_button_color_hover',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__icon:hover:not(.myhome-listing-card__icon--active) svg path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row__icon:hover:not(.myhome-listing-row__icon--active) svg path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        // === ACTIVE TAB ===
        $this->start_controls_tab(
            'myhome_listing_card_icon_buttons_active_tab',
            ['label' => esc_html__('Active', 'myhome-core')]
        );

        $this->add_control(
            'myhome_listing_card_icon_button_bg_active',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__icon--active' => 'background-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row__icon--active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_icon_button_border_active',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__icon--active' => 'border-color: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row__icon--active' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'myhome_listing_card_icon_button_color_active',
            [
                'label' => esc_html__('Icon Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    $this->getWrapper() . ' .myhome-listing-card__icon--active svg path' => 'fill: {{VALUE}};',
                    $this->getWrapper() . ' .myhome-listing-row__icon--active svg path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }
}
