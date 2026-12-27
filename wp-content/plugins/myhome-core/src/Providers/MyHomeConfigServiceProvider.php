<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;

class MyHomeConfigServiceProvider extends ServiceProvider
{
    public function afterInitiation(): void
    {
        add_filter('tdf/reviews/load/template', static function () {
            return 'templates/widgets/shared/reviews/review';
        });
    }
}