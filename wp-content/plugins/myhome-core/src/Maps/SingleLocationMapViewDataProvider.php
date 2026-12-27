<?php

namespace Tangibledesign\MyHome\Maps;

use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\Framework\Core\Settings\Settings;
use Tangibledesign\Framework\Maps\MapsV2Runtime;
use Tangibledesign\Framework\Models\Field\LocationField;

class SingleLocationMapViewDataProvider
{
    private MapsV2Runtime $mapsRuntime;
    private Settings $settings;

    public function __construct(MapsV2Runtime $mapsRuntime, Settings $settings)
    {
        $this->mapsRuntime = $mapsRuntime;
        $this->settings = $settings;
    }

    public function getViewData(?LocationField $locationField, array|false $location): ?array
    {
        if (!$locationField || !$location || !$this->hasMapCredentials()) {
            return null;
        }

        return [
            'mapType' => $this->getInitialMapStyle($locationField),
            'mapStyleChoices' => $this->getMapStyleChoices(),
            'mapStyleSelectorSupported' => $this->isMapStyleSelectorSupported(),
            'zoom' => $this->settings->getMapZoomLevel(),
            'position' => $location,
            'mapsV2' => $this->mapsRuntime->toArray(),
        ];
    }

    private function getMapStyleChoices(): array
    {
        $choices = [];
        $mapTypeOptions = $this->mapsRuntime->getMode() === SettingKey::MAP_MODE_GOOGLE
            ? [
                LocationField::MAP_TYPE_ROADMAP => esc_html__('Street', 'myhome-core'),
                LocationField::MAP_TYPE_HYBRID => esc_html__('Satellite', 'myhome-core'),
            ]
            : LocationField::getMapTypeOptions($this->mapsRuntime->getMode());

        foreach ($mapTypeOptions as $value => $label) {
            $choices[] = [
                'value' => $value,
                'label' => $label,
            ];
        }

        return $choices;
    }

    private function isMapStyleSelectorSupported(): bool
    {
        return $this->mapsRuntime->getMode() === SettingKey::MAP_MODE_GOOGLE;
    }

    private function getInitialMapStyle(LocationField $locationField): string
    {
        $mapType = $locationField->getMapType();

        if ($this->mapsRuntime->getMode() === SettingKey::MAP_MODE_STARTER_OPEN) {
            return LocationField::normalizeStarterOpenMapType($mapType);
        }

        if ($mapType === LocationField::MAP_TYPE_SATELLITE) {
            return LocationField::MAP_TYPE_HYBRID;
        }

        $googleMapTypeOptions = LocationField::getGoogleMapTypeOptions();
        unset($googleMapTypeOptions[LocationField::MAP_TYPE_SATELLITE]);
        if (!isset($googleMapTypeOptions[$mapType])) {
            return LocationField::MAP_TYPE_ROADMAP;
        }

        return $mapType;
    }

    private function hasMapCredentials(): bool
    {
        $mapsMode = $this->mapsRuntime->getMode();

        if ($mapsMode === SettingKey::MAP_MODE_GOOGLE) {
            return $this->mapsRuntime->googleMapsApiKeyConfigured();
        }

        if ($mapsMode === SettingKey::MAP_MODE_STARTER_OPEN) {
            return !empty($this->settings->getLocationIqApiKey());
        }

        return true;
    }
}
