<?php

namespace Tangibledesign\MyHome\Widgets\PrintModel;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Models\Field\LocationField;
use Tangibledesign\Framework\Models\Model;

class PrintListingMapWidget extends BasePrintModelWidget
{
    public function getKey(): string
    {
        return 'print_listing_map';
    }

    public function getName(): string
    {
        return esc_html__('Listing Map', 'myhome-core');
    }

    public function __construct($data = [], $args = null)
    {
        parent::__construct($data, $args);

        $this->registerMapDeps();
    }

    public function get_style_depends(): array
    {
        return $this->getMapStyleDeps();
    }

    public function get_script_depends(): array
    {
        return $this->getMapScriptDeps();
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->add_responsive_control(
            'height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-map' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    public function getLocationField(): ?LocationField
    {
        /** @noinspection NullPointerExceptionInspection */
        return tdf_app('card_location_field')->first();
    }

    public function getMapViewData(): ?array
    {
        $model = $this->getModel();
        if (!$model instanceof Model) {
            return null;
        }

        $locationField = $this->getLocationField();
        if (!$locationField instanceof LocationField) {
            return null;
        }

        return tdf_app('single_location_map_view_data_provider')->getViewData(
            $locationField,
            $locationField->getLocation($model)
        );
    }
}
