<?php

namespace Tangibledesign\MyHome\Maps;

use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\Framework\Core\Settings\Settings;
use Tangibledesign\Framework\Maps\MapsV2Runtime;
use Tangibledesign\MyHome\Integrations\TangibleWp\HostedPlatformMapsContext;

class MapsSettingsViewData
{
    private MapsV2Runtime $mapsRuntime;
    private Settings $settings;
    private string $pluginUrl;
    private HostedPlatformMapsContext $hostedPlatformMapsContext;

    public function __construct(
        MapsV2Runtime $mapsRuntime,
        Settings $settings,
        string $pluginUrl,
        HostedPlatformMapsContext $hostedPlatformMapsContext
    )
    {
        $this->mapsRuntime = $mapsRuntime;
        $this->settings = $settings;
        $this->pluginUrl = $pluginUrl;
        $this->hostedPlatformMapsContext = $hostedPlatformMapsContext;
    }

    public function getCurrentMode(): string
    {
        return $this->mapsRuntime->getMode();
    }

    public function getLegacyCompatibilityProvider(): string
    {
        $rawProvider = $this->settings->getRawMapProvider();

        return empty($rawProvider)
            ? SettingKey::MAP_PROVIDER_GOOGLE_MAPS
            : $rawProvider;
    }

    public function getInitialLocation(): array
    {
        return $this->settings->getMapInitialLocation();
    }

    public function showLegacyOption(): bool
    {
        return $this->mapsRuntime->isLegacyMode();
    }

    public function getCurrentZoomLevel(): int
    {
        return $this->settings->getMapZoomLevel();
    }

    public function getStoredGoogleMapsApiKey(): string
    {
        return $this->settings->getGoogleMapsApiKey();
    }

    public function getEffectiveGoogleMapsApiKeyForPreview(): string
    {
        return $this->mapsRuntime->getGoogleMapsApiKey();
    }

    public function isPlatformGoogleMapsFallbackActive(): bool
    {
        return $this->mapsRuntime->googleMapsPlatformFallbackActive();
    }

    public function getPlatformGoogleMapsNotice(): string
    {
        return $this->hostedPlatformMapsContext->getPlatformNotice();
    }

    public function getStoredGoogleMapId(): string
    {
        return $this->settings->getGoogleMapId();
    }

    public function getZoomOptions(): array
    {
        $currentZoomLevel = $this->getCurrentZoomLevel();

        $options = [
            3 => esc_html__('3 - continent', 'myhome-core'),
            5 => esc_html__('5 - country', 'myhome-core'),
            8 => esc_html__('8 - region', 'myhome-core'),
            10 => esc_html__('10 - city', 'myhome-core'),
            12 => esc_html__('12 - neighborhood', 'myhome-core'),
            14 => esc_html__('14 - district', 'myhome-core'),
            16 => esc_html__('16 - street', 'myhome-core'),
        ];

        if (!isset($options[$currentZoomLevel])) {
            $options = [$currentZoomLevel => sprintf(
                /* translators: %d: current stored zoom level */
                esc_html__('%d - current value', 'myhome-core'),
                $currentZoomLevel
            )] + $options;
        }

        return $options;
    }

    public function getMapAssetConfig(): array
    {
        return [
            'googleMapsUrlBase' => 'https://maps.googleapis.com/maps/api/js?libraries=places,marker&v=3.59&loading=async',
            'mapLibreCssUrl' => 'https://unpkg.com/maplibre-gl@5.20.0/dist/maplibre-gl.css',
            'mapLibreJsUrl' => 'https://unpkg.com/maplibre-gl@5.20.0/dist/maplibre-gl.js',
            'locationIqClientUrl' => $this->pluginUrl . 'assets/js/locationiq-client.js',
        ];
    }
}
