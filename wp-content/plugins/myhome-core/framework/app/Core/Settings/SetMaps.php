<?php


namespace Tangibledesign\Framework\Core\Settings;


/**
 * Trait SetMaps
 * @package Tangibledesign\Framework\Core\Settings
 */
trait SetMaps
{
    use Setting;

    public function setGooglePlacesEditorApi($value): void
    {
        $this->setSetting(SettingKey::GOOGLE_PLACES_EDITOR_API, $value === 'new' ? 'new' : 'legacy');
    }

    public function getGooglePlacesEditorApi(): string
    {
        return $this->getSetting(SettingKey::GOOGLE_PLACES_EDITOR_API) === 'new' ? 'new' : 'legacy';
    }

    /**
     * @param int $zoomLevel
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setMapZoomLevel($zoomLevel): void
    {
        $this->setSetting(SettingKey::MAP_ZOOM_LEVEL, (int)$zoomLevel);
    }

    /**
     * @return int
     */
    public function getMapZoomLevel(): int
    {
        $zoomLevel = (int)$this->getSetting(SettingKey::MAP_ZOOM_LEVEL);

        if (empty($zoomLevel)) {
            return 6;
        }

        return $zoomLevel;
    }

    /**
     * @param string $language
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setMapLanguage($language): void
    {
        $this->setSetting(SettingKey::MAP_LANGUAGE, (string)$language);
    }

    /**
     * @return string
     */
    public function getMapLanguage(): string
    {
        $lang = (string)$this->getSetting(SettingKey::MAP_LANGUAGE);

        if (empty($lang)) {
            return 'en';
        }

        return $lang;
    }

    /**
     * @param string $language
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setLocationIqLanguage($language): void
    {
        $this->setSetting(SettingKey::LOCATIONIQ_LANGUAGE, (string)$language);
    }

    public function getLocationIqLanguage(): string
    {
        $lang = (string)$this->getSetting(SettingKey::LOCATIONIQ_LANGUAGE);

        if (empty($lang)) {
            return 'en';
        }

        return $lang;
    }

    /**
     * @param string $apiKey
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setGoogleMapsApiKey($apiKey): void
    {
        $this->setSetting(SettingKey::GOOGLE_MAPS_API_KEY, (string)$apiKey);
    }

    /**
     * @return string
     */
    public function getGoogleMapsApiKey(): string
    {
        return (string)$this->getSetting(SettingKey::GOOGLE_MAPS_API_KEY);
    }

    /**
     * @param string $mapId
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setGoogleMapId($mapId): void
    {
        $this->setSetting(SettingKey::GOOGLE_MAP_ID, (string)$mapId);
    }

    public function getGoogleMapId(): string
    {
        return (string)$this->getSetting(SettingKey::GOOGLE_MAP_ID);
    }

    /**
     * @param string $apiKey
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setLocationIqApiKey($apiKey): void
    {
        $this->setSetting(SettingKey::LOCATIONIQ_API_KEY, (string)$apiKey);
    }

    public function getLocationIqApiKey(): string
    {
        return (string)$this->getSetting(SettingKey::LOCATIONIQ_API_KEY);
    }

    /**
     * @param array $location
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setMapInitialLocation($location): void
    {
        $this->setSetting(SettingKey::MAP_INITIAL_LOCATION, $location);
    }

    /**
     * @return array
     */
    public function getMapInitialLocation(): array
    {
        $location = $this->getSetting(SettingKey::MAP_INITIAL_LOCATION);

        if (!is_array($location) || !isset($location['lat'], $location['lng'])) {
            return [
                'lng' => -74.0060,
                'lat' => 40.7128,
            ];
        }

        return [
            'lat' => (double)$location['lat'],
            'lng' => (double)$location['lng'],
        ];
    }

    /**
     * @param string $provider
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setMapProvider($provider): void
    {
        $this->setSetting(SettingKey::MAP_PROVIDER, $provider);
    }

    /**
     * @param string $mode
     * @noinspection PhpMissingParamTypeInspection
     */
    public function setMapMode($mode): void
    {
        $mode = (string)$mode;
        if (!in_array($mode, [
            SettingKey::MAP_MODE_GOOGLE,
            SettingKey::MAP_MODE_STARTER_OPEN,
        ], true)) {
            $mode = '';
        }

        $this->setSetting(SettingKey::MAP_MODE, $mode);
    }

    public function getMapMode(): string
    {
        $mode = (string)$this->getSetting(SettingKey::MAP_MODE);
        if (in_array($mode, [
            SettingKey::MAP_MODE_GOOGLE,
            SettingKey::MAP_MODE_STARTER_OPEN,
        ], true)) {
            return $mode;
        }

        if ($this->hasLegacyMapProvider()) {
            return SettingKey::MAP_MODE_OPEN_STREET_MAP;
        }

        return SettingKey::MAP_MODE_GOOGLE;
    }

    public function getRawMapProvider(): string
    {
        return (string)$this->getSetting(SettingKey::MAP_PROVIDER);
    }

    public function hasLegacyMapProvider(): bool
    {
        return $this->getRawMapProvider() === SettingKey::MAP_PROVIDER_OPEN_STREET_MAP
            && (string)$this->getSetting(SettingKey::MAP_MODE) === '';
    }

    /**
     * @return string
     */
    public function getMapProvider(): string
    {
        $provider = $this->getRawMapProvider();
        if (empty($provider)) {
            return SettingKey::MAP_PROVIDER_GOOGLE_MAPS;
        }

        return $provider;
    }

}
