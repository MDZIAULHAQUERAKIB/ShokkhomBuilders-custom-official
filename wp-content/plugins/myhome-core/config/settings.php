<?php

add_filter('tdf/settings', static function () {
    return new Tangibledesign\MyHome\Providers\Settings\Settings();
});