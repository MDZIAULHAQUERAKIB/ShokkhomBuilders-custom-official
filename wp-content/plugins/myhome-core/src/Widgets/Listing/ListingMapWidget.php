<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Tangibledesign\Framework\Helpers\ModelCard;
use Tangibledesign\Framework\Models\Field\LocationField;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\LocationFieldControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasLabelStyleSection;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasResponsiveBackgroundSection;

class ListingMapWidget extends BaseModelSingleWidget
{
    use LocationFieldControl;
    use HasLabelStyleSection;
    use HasResponsiveBackgroundSection;

    public function __construct($data = [], $args = null)
    {
        parent::__construct($data, $args);

        $this->registerMapDeps();
    }

    public function getKey(): string
    {
        return 'listing_map';
    }

    public function getName(): string
    {
        return esc_html__('Listing Map', 'myhome-core');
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
        $this->addContentSection();

        $this->addLabelStyleSection();

        $this->addMapStyleSection();

        $this->addResponsiveBackgroundSection();

        $this->addVisibilitySection();
    }

    private function addMapStyleSection(): void
    {
        $this->startStyleControlsSection('map_style', esc_html__('Map', 'myhome-core'));

        $this->add_responsive_control(
            'map_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-map' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addContentSection(): void
    {

        $this->startContentControlsSection();

        $this->addLabelControl();

        $this->addLocationFieldControl();

        $this->add_control(
            'marker_type',
            [
                'label' => esc_html__('Marker Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'content' => esc_html__('MyHome marker', 'myhome-core'),
                    'classic' => esc_html__('Provider default marker', 'myhome-core'),
                ],
                'default' => 'content',
            ]
        );

        $this->endControlsSection();
    }

    /**
     * @return false|float[]
     */
    public function getLocation()
    {
        $listing = $this->getModel();
        $locationField = $this->getLocationField();

        if (!$listing || !$locationField) {
            return false;
        }

        return $locationField->getLocation($listing);
    }

    public function getMapViewData(): ?array
    {
        $locationField = $this->getLocationField();

        $viewData = tdf_app('single_location_map_view_data_provider')->getViewData(
            $locationField instanceof LocationField ? $locationField : null,
            $this->getLocation()
        );

        if ($viewData === null) {
            return null;
        }

        $viewData['markerType'] = $this->getMarkerType();
        $viewData['markerPrice'] = $this->getMarkerPrice();
        $viewData['markerLabel'] = $this->getMarkerLabel();

        return $viewData;
    }

    public function getMarkerType(): string
    {
        return $this->get_settings_for_display('marker_type') === 'classic' ? 'classic' : 'content';
    }

    private function getMarkerPrice(): string
    {
        $listing = $this->getModel();
        if (!$listing instanceof Model) {
            return '';
        }

        return (new ModelCard($listing))->getMainValue();
    }

    private function getMarkerLabel(): string
    {
        $listing = $this->getModel();
        if (!$listing instanceof Model) {
            return '';
        }

        return $listing->getName();
    }
}
