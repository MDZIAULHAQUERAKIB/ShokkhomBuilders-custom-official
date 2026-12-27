<?php

use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\MyHome\Maps\MapsSettingsViewData;

/** @var MapsSettingsViewData $viewData */
$viewData = tdf_app('maps_settings_view_data');

$currentMode = $viewData->getCurrentMode();
$legacyCompatibilityProvider = $viewData->getLegacyCompatibilityProvider();
$initialLocation = $viewData->getInitialLocation();
$showLegacyOption = $viewData->showLegacyOption();
$currentZoomLevel = $viewData->getCurrentZoomLevel();
$zoomOptions = $viewData->getZoomOptions();
$mapAssetConfig = $viewData->getMapAssetConfig();
$storedGoogleMapsApiKey = $viewData->getStoredGoogleMapsApiKey();
$effectiveGoogleMapsApiKey = $viewData->getEffectiveGoogleMapsApiKeyForPreview();
$platformGoogleMapsFallbackActive = $viewData->isPlatformGoogleMapsFallbackActive();
$storedGoogleMapId = $viewData->getStoredGoogleMapId();
$locationIqRegistrationUrl = 'https://my.locationiq.com/register';

?>
<mh-maps-settings
        initial-mode="<?php echo esc_attr($currentMode); ?>"
        legacy-compatibility-provider="<?php echo esc_attr($legacyCompatibilityProvider); ?>"
        google-provider="<?php echo esc_attr(SettingKey::MAP_PROVIDER_GOOGLE_MAPS); ?>"
        legacy-provider="<?php echo esc_attr(SettingKey::MAP_PROVIDER_OPEN_STREET_MAP); ?>"
        google-api-key-field-id="<?php echo esc_attr(SettingKey::GOOGLE_MAPS_API_KEY); ?>"
        location-iq-api-key-field-id="<?php echo esc_attr(SettingKey::LOCATIONIQ_API_KEY); ?>"
        google-language-field-id="<?php echo esc_attr(SettingKey::MAP_LANGUAGE); ?>"
        location-iq-language-field-id="<?php echo esc_attr(SettingKey::LOCATIONIQ_LANGUAGE); ?>"
        zoom-level-field-id="<?php echo esc_attr(SettingKey::MAP_ZOOM_LEVEL); ?>"
        initial-google-api-key="<?php echo esc_attr($storedGoogleMapsApiKey); ?>"
        effective-google-api-key="<?php echo esc_attr($effectiveGoogleMapsApiKey); ?>"
        initial-location-iq-api-key="<?php echo esc_attr(tdf_settings()->getLocationIqApiKey()); ?>"
        initial-google-language="<?php echo esc_attr(tdf_settings()->getMapLanguage()); ?>"
        initial-location-iq-language="<?php echo esc_attr(tdf_settings()->getLocationIqLanguage()); ?>"
        :initial-zoom-level="<?php echo esc_attr($currentZoomLevel); ?>"
>
    <div slot-scope="mapsSettings" class="mh-maps-settings">
        <div class="mh-maps-settings__section">
            <div class="mh-maps-settings__section-header">
                <h2 class="mh-maps-settings__section-title">
                    <?php esc_html_e('Map settings', 'myhome-core'); ?>
                </h2>

                <?php if ($platformGoogleMapsFallbackActive) : ?>
                    <p v-show="mapsSettings.isGoogleMode" class="description mh-maps-settings__section-description">
                        <?php echo esc_html($viewData->getPlatformGoogleMapsNotice()); ?>
                    </p>
                <?php endif; ?>
            </div>

            <table class="form-table" role="presentation">
                <tbody>
                <tr>
                    <th scope="row">
                        <label for="myhome-map-mode-selector">
                            <?php esc_html_e('Map provider', 'myhome-core'); ?>
                        </label>
                    </th>

                    <td>
                        <select
                                id="myhome-map-mode-selector"
                                class="regular-text"
                                :value="mapsSettings.currentMode"
                                @change="mapsSettings.setMode($event.target.value)"
                        >
                            <option value="<?php echo esc_attr(SettingKey::MAP_MODE_GOOGLE); ?>">
                                <?php esc_html_e('Google', 'myhome-core'); ?>
                            </option>

                            <option value="<?php echo esc_attr(SettingKey::MAP_MODE_STARTER_OPEN); ?>">
                                <?php esc_html_e('Starter / Open', 'myhome-core'); ?>
                            </option>

                            <?php if ($showLegacyOption) : ?>
                                <option value="<?php echo esc_attr(SettingKey::MAP_MODE_OPEN_STREET_MAP); ?>">
                                    <?php esc_html_e('Open Street Map (Legacy)', 'myhome-core'); ?>
                                </option>
                            <?php endif; ?>
                        </select>

                        <input
                                type="hidden"
                                name="<?php echo esc_attr(SettingKey::MAP_MODE); ?>"
                                id="myhome-map-mode-input"
                                :value="mapsSettings.mapModeValue"
                        >

                        <input
                                type="hidden"
                                name="<?php echo esc_attr(SettingKey::MAP_PROVIDER); ?>"
                                id="myhome-map-provider-input"
                                :value="mapsSettings.rawProviderValue"
                        >
                    </td>
                </tr>

                <tr v-show="mapsSettings.isGoogleMode">
                    <th scope="row">
                        <label for="<?php echo esc_attr(SettingKey::GOOGLE_MAPS_API_KEY); ?>">
                            <?php esc_html_e('Google Maps API key', 'myhome-core'); ?>
                        </label>
                    </th>

                    <td>
                        <input
                                name="<?php echo esc_attr(SettingKey::GOOGLE_MAPS_API_KEY); ?>"
                                id="<?php echo esc_attr(SettingKey::GOOGLE_MAPS_API_KEY); ?>"
                                class="regular-text"
                                type="text"
                                value="<?php echo esc_attr($storedGoogleMapsApiKey); ?>"
                        >

                        <p class="description">
                            <a
                                    href="https://support-myhome.tangiblewp.com/support/solutions/articles/101000533828-how-to-enable-google-maps-and-get-a-google-maps-api-key"
                                    target="_blank"
                            >
                                <?php esc_html_e('Learn how to get API key', 'myhome-core'); ?>
                            </a>
                        </p>
                    </td>
                </tr>

                <tr v-show="mapsSettings.isGoogleMode">
                    <th scope="row">
                        <label for="<?php echo esc_attr(SettingKey::GOOGLE_PLACES_EDITOR_API); ?>">
                            <?php esc_html_e('Listing editor location suggestions', 'myhome-core'); ?>
                        </label>
                    </th>
                    <td>
                        <select name="<?php echo esc_attr(SettingKey::GOOGLE_PLACES_EDITOR_API); ?>"
                                id="<?php echo esc_attr(SettingKey::GOOGLE_PLACES_EDITOR_API); ?>" class="regular-text">
                            <option value="legacy" <?php selected(tdf_settings()->getGooglePlacesEditorApi(), 'legacy'); ?>>
                                <?php esc_html_e('Places API (Legacy) — existing setup', 'myhome-core'); ?>
                            </option>
                            <option value="new" <?php selected(tdf_settings()->getGooglePlacesEditorApi(), 'new'); ?>>
                                <?php esc_html_e('Places API (New)', 'myhome-core'); ?>
                            </option>
                        </select>
                        <p class="description">
                            <?php esc_html_e('Applies only to the address suggestions widget in Location fields of the WordPress listing editor. Front-end location search already uses Places API (New). Legacy is the default so existing installs keep the current editor widget; make sure Places API (New) is enabled in Google Cloud and allowed in your API key restrictions before switching. Existing addresses and coordinates are preserved.', 'myhome-core'); ?>
                        </p>
                        <p class="description">
                            <?php esc_html_e('The new API keeps country, city, region, geocode and establishment restrictions. The legacy address category has no equivalent and searches all place types in the new API, including named buildings and projects.', 'myhome-core'); ?>
                        </p>
                    </td>
                </tr>

                <tr v-show="mapsSettings.isStarterOpenMode">
                    <th scope="row">
                        <label for="<?php echo esc_attr(SettingKey::LOCATIONIQ_API_KEY); ?>">
                            <?php esc_html_e('LocationIQ API key', 'myhome-core'); ?>
                        </label>
                    </th>

                    <td>
                        <input
                                name="<?php echo esc_attr(SettingKey::LOCATIONIQ_API_KEY); ?>"
                                id="<?php echo esc_attr(SettingKey::LOCATIONIQ_API_KEY); ?>"
                                class="regular-text"
                                type="text"
                                value="<?php echo esc_attr(tdf_settings()->getLocationIqApiKey()); ?>"
                        >

                        <p class="description">
                            <?php
                            echo wp_kses(
                                sprintf(
                                    __(
                                        'To display maps for free, create an account at <a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>. You can skip the onboarding questions. Then go to Access Tokens, click Show Token, and paste it here.',
                                        'myhome-core'
                                    ),
                                    esc_url($locationIqRegistrationUrl),
                                    esc_html($locationIqRegistrationUrl)
                                ),
                                [
                                    'a' => [
                                        'href' => [],
                                        'target' => [],
                                        'rel' => [],
                                    ],
                                ]
                            );
                            ?>
                        </p>
                    </td>
                </tr>

                <tr v-show="mapsSettings.isGoogleMode">
                    <th scope="row">
                        <label for="<?php echo esc_attr(SettingKey::MAP_LANGUAGE); ?>">
                            <?php esc_html_e('Map language', 'myhome-core'); ?>
                        </label>
                    </th>

                    <td>
                        <select
                                name="<?php echo esc_attr(SettingKey::MAP_LANGUAGE); ?>"
                                id="<?php echo esc_attr(SettingKey::MAP_LANGUAGE); ?>"
                                class="regular-text"
                        >
                            <?php foreach (tdf_app('google_map_languages') as $mhLanguageCode => $mhLanguageName) : ?>
                                <option
                                        value="<?php echo esc_attr($mhLanguageCode); ?>"
                                    <?php selected(tdf_settings()->getMapLanguage(), $mhLanguageCode); ?>
                                >
                                    <?php echo esc_html($mhLanguageName); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>

                <tr v-show="mapsSettings.isStarterOpenMode">
                    <th scope="row">
                        <label for="<?php echo esc_attr(SettingKey::LOCATIONIQ_LANGUAGE); ?>">
                            <?php esc_html_e('Map language', 'myhome-core'); ?>
                        </label>
                    </th>

                    <td>
                        <select
                                name="<?php echo esc_attr(SettingKey::LOCATIONIQ_LANGUAGE); ?>"
                                id="<?php echo esc_attr(SettingKey::LOCATIONIQ_LANGUAGE); ?>"
                                class="regular-text"
                        >
                            <?php foreach (tdf_app('locationiq_languages') as $mhLanguageCode => $mhLanguageName) : ?>
                                <option
                                        value="<?php echo esc_attr($mhLanguageCode); ?>"
                                    <?php selected(tdf_settings()->getLocationIqLanguage(), $mhLanguageCode); ?>
                                >
                                    <?php echo esc_html($mhLanguageName); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                    </td>
                </tr>

                <?php if ($showLegacyOption) : ?>
                    <tr v-show="mapsSettings.isLegacyMode">
                        <th scope="row">
                            <?php esc_html_e('Legacy mode', 'myhome-core'); ?>
                        </th>

                        <td>
                            <p class="description">
                                <?php esc_html_e('Legacy Open Street Map stays in compatibility mode. The enhanced live picker below is available only for Google and Starter/Open.', 'myhome-core'); ?>
                            </p>
                        </td>
                    </tr>
                <?php endif; ?>

                <tr v-show="mapsSettings.isGoogleMode">
                    <th scope="row">
                        <label for="<?php echo esc_attr(SettingKey::GOOGLE_MAP_ID); ?>">
                            <?php esc_html_e('Google Map ID', 'myhome-core'); ?>
                        </label>
                    </th>

                    <td>
                        <input
                                name="<?php echo esc_attr(SettingKey::GOOGLE_MAP_ID); ?>"
                                id="<?php echo esc_attr(SettingKey::GOOGLE_MAP_ID); ?>"
                                class="regular-text"
                                type="text"
                                value="<?php echo esc_attr($storedGoogleMapId); ?>"
                        >

                        <p class="description">
                            <?php esc_html_e('Used to enable Google AdvancedMarkerElement support for the modern marker UI.', 'myhome-core'); ?>
                        </p>
                    </td>
                </tr>

                <tr v-if="!mapsSettings.isLegacyMode">
                    <th scope="row">
                        <label for="<?php echo esc_attr(SettingKey::MAP_INITIAL_LOCATION); ?>">
                            <?php esc_html_e('Map center', 'myhome-core'); ?>
                        </label>
                    </th>

                    <td>
                        <mh-map-center-picker
                                :mode="mapsSettings.currentMode"
                                :initial-location="<?php echo htmlspecialchars(wp_json_encode($initialLocation), ENT_QUOTES, 'UTF-8'); ?>"
                                :zoom-level="mapsSettings.zoomLevel"
                                :google-api-key="mapsSettings.effectiveGoogleApiKey"
                                :google-language="mapsSettings.googleLanguage"
                                :location-iq-api-key="mapsSettings.locationIqApiKey"
                                :location-iq-language="mapsSettings.locationIqLanguage"
                                :asset-config="<?php echo htmlspecialchars(wp_json_encode($mapAssetConfig), ENT_QUOTES, 'UTF-8'); ?>"
                                field-name-prefix="<?php echo esc_attr(SettingKey::MAP_INITIAL_LOCATION); ?>"
                        ></mh-map-center-picker>
                    </td>
                </tr>

                <tr v-else>
                    <th scope="row">
                        <label for="myhome-map-initial-location-lat">
                            <?php esc_html_e('Initial center', 'myhome-core'); ?>
                        </label>
                    </th>

                    <td>
                        <div class="mh-maps-settings__inline-controls">
                            <input
                                    class="regular-text"
                                    id="myhome-map-initial-location-lat"
                                    name="<?php echo esc_attr(SettingKey::MAP_INITIAL_LOCATION); ?>[lat]"
                                    type="text"
                                    value="<?php echo esc_attr($initialLocation['lat']); ?>"
                            >

                            <input
                                    class="regular-text"
                                    name="<?php echo esc_attr(SettingKey::MAP_INITIAL_LOCATION); ?>[lng]"
                                    type="text"
                                    value="<?php echo esc_attr($initialLocation['lng']); ?>"
                            >
                        </div>

                        <p class="description">
                            <?php esc_html_e('Legacy mode keeps manual latitude and longitude fields as a fallback.', 'myhome-core'); ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="<?php echo esc_attr(SettingKey::MAP_ZOOM_LEVEL); ?>">
                            <?php esc_html_e('Zoom level', 'myhome-core'); ?>
                        </label>
                    </th>

                    <td>
                        <select
                                name="<?php echo esc_attr(SettingKey::MAP_ZOOM_LEVEL); ?>"
                                id="<?php echo esc_attr(SettingKey::MAP_ZOOM_LEVEL); ?>"
                                class="regular-text"
                        >
                            <?php foreach ($zoomOptions as $zoomValue => $zoomLabel) : ?>
                                <option
                                        value="<?php echo esc_attr($zoomValue); ?>"
                                    <?php selected($currentZoomLevel, $zoomValue); ?>
                                >
                                    <?php echo esc_html($zoomLabel); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="<?php echo esc_attr(SettingKey::MAP_DEFAULT_RADIUS); ?>">
                            <?php esc_html_e('Default search radius', 'myhome-core'); ?>
                        </label>
                    </th>

                    <td>
                        <div class="mh-maps-settings__inline-controls">
                            <input
                                    name="<?php echo esc_attr(SettingKey::MAP_DEFAULT_RADIUS); ?>"
                                    id="<?php echo esc_attr(SettingKey::MAP_DEFAULT_RADIUS); ?>"
                                    class="regular-text"
                                    type="number"
                                    min="0"
                                    step="1"
                                    value="<?php echo esc_attr(tdf_settings()->getMapDefaultRadius()); ?>"
                            >

                            <select
                                    name="<?php echo esc_attr(SettingKey::MAP_RADIUS_UNIT); ?>"
                                    id="<?php echo esc_attr(SettingKey::MAP_RADIUS_UNIT); ?>"
                                    class="regular-text"
                            >
                                <option
                                        value="<?php echo esc_attr(SettingKey::MAP_RADIUS_UNIT_KM); ?>"
                                    <?php selected(tdf_settings()->getMapRadiusUnit(), SettingKey::MAP_RADIUS_UNIT_KM); ?>
                                >
                                    <?php esc_html_e('KM', 'myhome-core'); ?>
                                </option>

                                <option
                                        value="<?php echo esc_attr(SettingKey::MAP_RADIUS_UNIT_MILES); ?>"
                                    <?php selected(tdf_settings()->getMapRadiusUnit(), SettingKey::MAP_RADIUS_UNIT_MILES); ?>
                                >
                                    <?php esc_html_e('Miles', 'myhome-core'); ?>
                                </option>
                            </select>
                        </div>
                    </td>
                </tr>

                </tbody>
            </table>
        </div>

        <p class="submit">
            <button class="button button-primary">
                <?php esc_html_e('Save Changes', 'myhome-core'); ?>
            </button>
        </p>
    </div>
</mh-maps-settings>
