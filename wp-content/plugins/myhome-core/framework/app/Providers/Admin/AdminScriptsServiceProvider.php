<?php

namespace Tangibledesign\Framework\Providers\Admin;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\Framework\Models\Field\Field;

class AdminScriptsServiceProvider extends ServiceProvider
{
    private const GOOGLE_MAPS_LEGACY_VERSION = '3.59';
    private const GOOGLE_MAPS_PLACES_NEW_VERSION = '3.61';


    public function afterInitiation(): void
    {
        add_action('admin_enqueue_scripts', [$this, 'load']);

        add_action('elementor/editor/before_enqueue_scripts', [$this, 'load']);
    }

    public function load(): void
    {
        $this->loadSweetAlert2();

        $this->loadMainJs();

        $this->loadMainCss();

        $this->loadSelectize();

        $this->loadTreeSelect();

        $this->loadMapAssets();

        $this->loadElementor();

        $this->loadFontAwesome();

        $this->loadVueSelect();

        wp_enqueue_media();
    }

    private function loadVueSelect(): void
    {
        wp_enqueue_style('vue-select', tdf_app('url').'assets/css/vue-select.min.css');
    }

    private function loadFontAwesome(): void
    {
        wp_enqueue_style('font-awesome', tdf_app('url').'framework/assets/css/all.min.css');
    }

    private function loadMainCss(): void
    {
        $mainCssPath = tdf_app('path') . 'assets/css/main.css';
        $mainCssVersion = file_exists($mainCssPath) ? (string)filemtime($mainCssPath) : tdf_app('version');

        wp_enqueue_style(tdf_prefix().'-core', tdf_app('url').'assets/css/main.css', ['selectize'],
            $mainCssVersion);

        wp_enqueue_style('google-font-roboto',
            'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
    }

    private function loadElementor(): void
    {
        wp_enqueue_script(tdf_prefix().'-elementor', tdf_app('url').'/framework/assets/js/elementor.js', ['jquery'],
            '1.0.0', true);

        wp_localize_script(tdf_prefix().'-elementor', 'tdfElementor', [
            'fields' => tdf_fields()->map(static function ($field) {
                /* @var Field $field */
                return [
                    'key' => $field->getKey(),
                    'name' => $field->getName(),
                ];
            })->values()
        ]);
    }

    private function loadMainJs(): void
    {
        wp_enqueue_media();

        wp_enqueue_script(tdf_prefix().'-admin', tdf_app('url').'assets/js/backend.min.js', ['jquery'],
            tdf_app('version'), true);

        ob_start();
        ?>
        jQuery(document).ready(function() {
        jQuery('body').attr('data-prefix', '<?php echo esc_attr(tdf_prefix()); ?>');
        });
        <?php

        wp_add_inline_script(tdf_prefix().'-admin', ob_get_clean(), 'before');
    }

    private function loadSelectize(): void
    {
        wp_enqueue_script('selectize', tdf_app('url').'/framework/assets/js/selectize.min.js', ['jquery'], '0.13.0',
            true);

        ob_start();
        ?>
        jQuery(document).ready(function() {
        if (jQuery('.tdf-selectize-init').length > 0) {
        jQuery('.tdf-selectize-init').selectize();
        }
        });
        <?php
        wp_add_inline_script('selectize', ob_get_clean());

        wp_enqueue_style('selectize', tdf_app('url').'/framework/assets/css/selectize.min.css');
    }

    private function loadTreeSelect(): void
    {
        wp_enqueue_style('tree-select', tdf_app('url').'/framework/assets/css/treeselect.min.css');
    }

    private function loadOpenStreetMap(): void
    {
        wp_enqueue_style('leaflet', 'https://unpkg.com/leaflet@1.7.1/dist/leaflet.css');

        wp_enqueue_script('leaflet', 'https://unpkg.com/leaflet@1.7.1/dist/leaflet.js', [], false, true);
    }

    /** @noinspection DuplicatedCode */
    private function loadGoogleMaps(): void
    {
        $apiKey = tdf_app('maps_v2_runtime')->getGoogleMapsApiKey();
        if (empty($apiKey)) {
            return;
        }

        // PlaceAutocompleteElement (Places API New) is GA since 3.60; keep 3.59 for the legacy widget so existing
        // installs are unaffected. Pin instead of "weekly" so map and widget behaviour stays reproducible.
        $version = tdf_settings()->getGooglePlacesEditorApi() === 'new' ? self::GOOGLE_MAPS_PLACES_NEW_VERSION : self::GOOGLE_MAPS_LEGACY_VERSION;
        $url = '//maps.googleapis.com/maps/api/js?key='.rawurlencode($apiKey).'&libraries=places,marker&callback=mapLoaded&v='.$version;
        if (!empty(tdf_settings()->getMapLanguage())) {
            $url .= '&language='.tdf_settings()->getMapLanguage();
        }

        wp_enqueue_script('google-maps', $url, [], false, true);

    }

    private function loadStarterOpenAssets(): void
    {
        wp_enqueue_style('maplibre-gl', 'https://unpkg.com/maplibre-gl@5.20.0/dist/maplibre-gl.css', [],
            '5.20.0');

        wp_enqueue_script('maplibre-gl', 'https://unpkg.com/maplibre-gl@5.20.0/dist/maplibre-gl.js', [], '5.20.0',
            true);

        wp_enqueue_script(
            'myhome-locationiq-client',
            tdf_app('url') . 'assets/js/locationiq-client.js',
            ['jquery'],
            tdf_app('version'),
            true
        );

        wp_add_inline_script(
            'myhome-locationiq-client',
            'window.myhomeLocationIqApiKey = ' . wp_json_encode(tdf_settings()->getLocationIqApiKey()) . ';'
            . 'window.myhomeLocationIqLanguage = ' . wp_json_encode(tdf_settings()->getLocationIqLanguage()) . ';',
            'before'
        );
    }

    private function loadMapAssets(): void
    {
        $runtime = tdf_app('maps_v2_runtime');
        $mode = $runtime->getMode();

        if ($mode === SettingKey::MAP_MODE_GOOGLE) {
            $this->loadGoogleMaps();
            return;
        }

        if ($mode === SettingKey::MAP_MODE_STARTER_OPEN) {
            $this->loadStarterOpenAssets();
            return;
        }

        $this->loadOpenStreetMap();

        if (tdf_app('maps_v2_runtime')->googleMapsApiKeyConfigured()) {
            $this->loadGoogleMaps();
        }
    }

    private function loadSweetAlert2(): void
    {
        wp_enqueue_script('sweetalert2', tdf_app('url').'/assets/js/sweetalert2.min.js', ['jquery'], '11.0.12', true);

        wp_enqueue_style('sweetalert2', tdf_app('url').'/assets/css/sweetalert2.min.css', [], '11.0.12');
    }

}
