<?php

namespace Tangibledesign\Framework\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Maps\AssetResolver;
use Tangibledesign\Framework\Maps\MapsV2Runtime;
use Tangibledesign\Framework\Maps\ProviderRegistry;

class MapsV2ServiceProvider extends ServiceProvider
{
    public function initiation(): void
    {
        $this->container['maps_v2_registry'] = static function () {
            return new ProviderRegistry(
                apply_filters('tdf/maps/v2/providerDefinitions', [])
            );
        };

        $this->container['maps_v2_asset_resolver'] = static function () {
            return new AssetResolver();
        };

        $this->container['maps_v2_runtime'] = static function () {
            return new MapsV2Runtime(
                tdf_settings(),
                tdf_app('maps_v2_registry'),
                tdf_app('maps_v2_asset_resolver')
            );
        };
    }

    public function afterInitiation(): void
    {
        add_filter(tdf_prefix() . '/core/sharedState', static function (array $sharedState) {
            $sharedState['mapsV2'] = tdf_app('maps_v2_runtime')->toArray();

            return $sharedState;
        });
    }
}
