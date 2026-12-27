<?php

namespace Tangibledesign\MyHome\Providers;

use Elementor\Plugin;
use Tangibledesign\Framework\Core\ServiceProvider;

class UpdateServiceProvider extends ServiceProvider
{

    public function afterInitiation(): void
    {
        add_action('admin_init', [$this, 'afterUpdate']);
    }

    public function afterUpdate(): void
    {
        $version = get_option('myhome_version');
        if ($version === MYHOME_CORE_VERSION) {
            return;
        }

        Plugin::instance()->files_manager->clear_cache();

        update_option(tdf_prefix() . '_flush_urls', 1);

        update_option('myhome_version', MYHOME_CORE_VERSION, true);

        do_action(tdf_prefix() . '/settings/saved');

        $this->fixElementor();
    }

    private function fixElementor(): void
    {
        /* @var \Elementor\Core\Kits\Documents\Kit $kit */
        $kit = Plugin::instance()->kits_manager->get_active_kit_for_frontend();
        if (!$kit) {
            return;
        }

        $kit->set_settings('space_between_widgets', [
            "column" => "0",
            "row" => "0",
            "isLinked" => true,
            "unit" => "px",
            "size" => 0,
            "sizes" => []
        ]);

        $kit->set_settings('site_favicon', [
            'url' => '',
            'id' => get_option('site_icon', '0'),
            'size' => '',
        ]);

        $kit->save(['settings' => $kit->get_settings()]);
    }
}