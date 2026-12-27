<?php

namespace Tangibledesign\MyHome\Providers\Maps;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\MyHome\Maps\SingleLocationMapViewDataProvider;

class SingleLocationMapViewDataServiceProvider extends ServiceProvider
{
    public function initiation(): void
    {
        $this->container['single_location_map_view_data_provider'] = static function () {
            return new SingleLocationMapViewDataProvider(
                tdf_app('maps_v2_runtime'),
                tdf_settings()
            );
        };
    }
}
