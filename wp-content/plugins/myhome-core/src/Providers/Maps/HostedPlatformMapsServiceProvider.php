<?php

namespace Tangibledesign\MyHome\Providers\Maps;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\MyHome\Integrations\TangibleWp\HostedPlatformMapsContext;

class HostedPlatformMapsServiceProvider extends ServiceProvider
{
    public function initiation(): void
    {
        $this->container['hosted_platform_maps_context'] = static function () {
            return new HostedPlatformMapsContext();
        };
    }

    public function afterInitiation(): void
    {
        add_filter('tdf/maps/google_maps_api_key', static function ($apiKey): string {
            return tdf_app('hosted_platform_maps_context')->getEffectiveGoogleMapsApiKey((string)$apiKey);
        });

        add_filter('tdf/maps/google_map_id', static function ($mapId, $storedApiKey = ''): string {
            return tdf_app('hosted_platform_maps_context')->getEffectiveGoogleMapId((string)$mapId, (string)$storedApiKey);
        }, 10, 2);

        add_filter('tdf/maps/google_maps_platform_fallback_active', static function ($active, $storedApiKey): bool {
            return tdf_app('hosted_platform_maps_context')->isPlatformGoogleMapsFallbackActive((string)$storedApiKey);
        }, 10, 2);

    }
}
