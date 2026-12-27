<?php

namespace Tangibledesign\MyHome\Providers\Maps;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\Framework\Maps\AssetManifest;
use Tangibledesign\Framework\Maps\CapabilityMatrix;
use Tangibledesign\Framework\Maps\GenericClusterProvider;
use Tangibledesign\Framework\Maps\GenericMapProvider;
use Tangibledesign\Framework\Maps\GenericPlaceProvider;
use Tangibledesign\Framework\Maps\ProviderDefinition;

class MapsV2ConfigServiceProvider extends ServiceProvider
{
    public function initiation(): void
    {
        add_filter('tdf/maps/v2/providerDefinitions', static function (array $definitions) {
            $definitions[SettingKey::MAP_MODE_GOOGLE] = new ProviderDefinition(
                SettingKey::MAP_MODE_GOOGLE,
                'Google',
                new GenericMapProvider('google_maps', 'Google Maps', 'google'),
                new GenericPlaceProvider('google_places', 'Google Places / Geocoding', 'google'),
                new GenericClusterProvider('google_marker_clusterer', 'Google Marker Clusterer', 'google'),
                new CapabilityMatrix([
                    'v2_capable' => true,
                    'requires_attribution' => false,
                    'google_dependency' => true,
                    'google_styling' => true,
                ]),
                [
                    'frontend' => new AssetManifest('frontend', ['google-maps']),
                    'admin' => new AssetManifest('admin', ['google-maps']),
                ]
            );

            $definitions[SettingKey::MAP_MODE_STARTER_OPEN] = new ProviderDefinition(
                SettingKey::MAP_MODE_STARTER_OPEN,
                'Starter/Open',
                new GenericMapProvider('maplibre', 'MapLibre', 'maplibre'),
                new GenericPlaceProvider('locationiq', 'LocationIQ', 'locationiq'),
                new GenericClusterProvider('maplibre_cluster', 'MapLibre Native Clustering', 'maplibre'),
                new CapabilityMatrix([
                    'v2_capable' => true,
                    'requires_attribution' => true,
                    'google_dependency' => false,
                    'google_styling' => false,
                ]),
                [
                    'frontend' => new AssetManifest(
                        'frontend',
                        ['maplibre-gl', 'myhome-locationiq-client'],
                        ['maplibre-gl'],
                        false,
                        false,
                        ['declaredOnly' => true]
                    ),
                    'admin' => new AssetManifest(
                        'admin',
                        ['maplibre-gl', 'myhome-locationiq-client'],
                        ['maplibre-gl'],
                        false,
                        false,
                        ['declaredOnly' => true]
                    ),
                ]
            );

            $definitions[SettingKey::MAP_MODE_OPEN_STREET_MAP] = new ProviderDefinition(
                SettingKey::MAP_MODE_OPEN_STREET_MAP,
                'Open Street Map (Legacy)',
                new GenericMapProvider('leaflet', 'Leaflet', 'openstreetmap'),
                new GenericPlaceProvider('legacy_google_bridge', 'Legacy Google Bridge', 'google'),
                new GenericClusterProvider('leaflet_marker_cluster', 'Leaflet Marker Cluster', 'leaflet'),
                new CapabilityMatrix([
                    'v2_capable' => false,
                    'requires_attribution' => true,
                    'google_dependency' => true,
                    'google_styling' => false,
                ]),
                [
                    'frontend' => new AssetManifest(
                        'frontend',
                        ['leaflet', 'leaflet-oms', 'leaflet-cluster', 'leaflet-gesture', 'google-maps'],
                        ['leaflet', 'leaflet-cluster-default', 'leaflet-cluster', 'leaflet-gesture'],
                        true,
                        true
                    ),
                    'admin' => new AssetManifest(
                        'admin',
                        ['leaflet', 'google-maps'],
                        ['leaflet'],
                        true,
                        true
                    ),
                ],
                true,
                false
            );

            return $definitions;
        });
    }
}
