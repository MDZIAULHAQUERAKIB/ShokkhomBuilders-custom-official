<?php

namespace Tangibledesign\Framework\Maps;

use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\Framework\Core\Settings\Settings;

class MapsV2Runtime
{
    private Settings $settings;
    private ProviderRegistry $providerRegistry;
    private AssetResolver $assetResolver;

    public function __construct(Settings $settings, ProviderRegistry $providerRegistry, AssetResolver $assetResolver)
    {
        $this->settings = $settings;
        $this->providerRegistry = $providerRegistry;
        $this->assetResolver = $assetResolver;
    }

    public function getMode(): string
    {
        $mode = (string) apply_filters('tdf/maps/v2/mode', $this->settings->getMapMode());
        if ($this->providerRegistry->has($mode)) {
            return $mode;
        }

        return SettingKey::MAP_MODE_GOOGLE;
    }

    public function getRawProvider(): string
    {
        return $this->settings->getRawMapProvider();
    }

    public function getGoogleMapId(): string
    {
        return (string) apply_filters(
            'tdf/maps/google_map_id',
            $this->settings->getGoogleMapId(),
            $this->settings->getGoogleMapsApiKey()
        );
    }

    public function getGoogleMapsApiKey(): string
    {
        return (string) apply_filters('tdf/maps/google_maps_api_key', $this->settings->getGoogleMapsApiKey());
    }

    public function googleMapsApiKeyConfigured(): bool
    {
        return trim($this->getGoogleMapsApiKey()) !== '';
    }

    public function googleMapsPlatformFallbackActive(): bool
    {
        return (bool) apply_filters(
            'tdf/maps/google_maps_platform_fallback_active',
            false,
            $this->settings->getGoogleMapsApiKey()
        );
    }

    public function locationIqApiKeyConfigured(): bool
    {
        return trim($this->settings->getLocationIqApiKey()) !== '';
    }

    public function isLegacyMode(): bool
    {
        return $this->getDefinition()->isLegacyOnly();
    }

    public function getDefinition(): ProviderDefinition
    {
        $definition = $this->providerRegistry->get($this->getMode());
        if ($definition instanceof ProviderDefinition) {
            return $definition;
        }

        $fallback = $this->providerRegistry->get(SettingKey::MAP_MODE_GOOGLE);
        if ($fallback instanceof ProviderDefinition) {
            return $fallback;
        }

        throw new \RuntimeException('Maps V2 provider definitions are not configured.');
    }

    public function getMapProvider(): MapProviderInterface
    {
        return $this->getDefinition()->getMapProvider();
    }

    public function getPlaceProvider(): PlaceProviderInterface
    {
        return $this->getDefinition()->getPlaceProvider();
    }

    public function getClusterProvider(): ClusterProviderInterface
    {
        return $this->getDefinition()->getClusterProvider();
    }

    public function getCapabilities(): CapabilityMatrix
    {
        return $this->getDefinition()->getCapabilities();
    }

    public function getAssetManifest(string $surface): AssetManifest
    {
        return $this->assetResolver->forRuntime($this, $surface);
    }

    public function toArray(): array
    {
        return [
            'mode' => $this->getMode(),
            'rawProvider' => $this->getRawProvider(),
            'googleMapId' => $this->getGoogleMapId(),
            'googleMapsApiKeyConfigured' => $this->googleMapsApiKeyConfigured(),
            'googleMapsPlatformFallbackActive' => $this->googleMapsPlatformFallbackActive(),
            'locationIqApiKeyConfigured' => $this->locationIqApiKeyConfigured(),
            'isLegacyMode' => $this->isLegacyMode(),
            'mapProvider' => $this->getMapProvider()->toArray(),
            'placeProvider' => $this->getPlaceProvider()->toArray(),
            'clusterProvider' => $this->getClusterProvider()->toArray(),
            'capabilities' => $this->getCapabilities()->toArray(),
            'assets' => [
                'frontend' => $this->getAssetManifest('frontend')->toArray(),
                'admin' => $this->getAssetManifest('admin')->toArray(),
            ],
        ];
    }
}
