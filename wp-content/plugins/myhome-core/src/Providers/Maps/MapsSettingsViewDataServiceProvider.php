<?php

namespace Tangibledesign\MyHome\Providers\Maps;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\MyHome\Maps\MapsSettingsViewData;

class MapsSettingsViewDataServiceProvider extends ServiceProvider
{
    public function initiation(): void
    {
        $this->container['maps_settings_view_data'] = static function () {
            return new MapsSettingsViewData(
                tdf_app('maps_v2_runtime'),
                tdf_settings(),
                tdf_app('url'),
                tdf_app('hosted_platform_maps_context')
            );
        };
    }
}
