<?php

use Tangibledesign\Framework\Models\Field\LocationField;

/* @var LocationField $field */
global $field;

$mapsMode = tdf_app('maps_v2_runtime')->getMode();
$mapTypeOptions = LocationField::getMapTypeOptions($mapsMode);
$selectedMapType = $mapsMode === \Tangibledesign\Framework\Core\Settings\SettingKey::MAP_MODE_STARTER_OPEN
    ? LocationField::normalizeStarterOpenMapType($field->getMapType())
    : $field->getMapType();
$isStarterOpen = $mapsMode === \Tangibledesign\Framework\Core\Settings\SettingKey::MAP_MODE_STARTER_OPEN;
$rawSearchType = (string) $field->getMeta(LocationField::SEARCH_TYPE);
$rawInputType = (string) $field->getMeta(LocationField::INPUT_TYPE);
?>
<?php if (!$isStarterOpen) : ?>
    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(LocationField::MAP_TYPE); ?>">
                <?php esc_html_e('Map Type', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <select
                    name="<?php echo esc_attr(LocationField::MAP_TYPE); ?>"
                    id="<?php echo esc_attr(LocationField::MAP_TYPE); ?>"
            >
                <?php foreach ($mapTypeOptions as $mapType => $mapTypeLabel) : ?>
                    <option
                            value="<?php echo esc_attr($mapType); ?>"
                        <?php if ($selectedMapType === $mapType) : ?>
                            selected
                        <?php endif; ?>
                    >
                        <?php echo esc_html($mapTypeLabel); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
    </tr>
<?php endif; ?>

<?php if ($isStarterOpen) : ?>
    <tr style="display:none;">
        <td colspan="2">
            <input
                    type="hidden"
                    name="<?php echo esc_attr(LocationField::MAP_TYPE); ?>"
                    value="<?php echo esc_attr(LocationField::MAP_TYPE_ROADMAP); ?>"
            >

            <input
                    type="hidden"
                    name="<?php echo esc_attr(LocationField::SEARCH_TYPE); ?>"
                    value="<?php echo esc_attr($rawSearchType); ?>"
            >

            <input
                    type="hidden"
                    name="<?php echo esc_attr(LocationField::INPUT_TYPE); ?>"
                    value="<?php echo esc_attr($rawInputType); ?>"
            >
        </td>
    </tr>
<?php else : ?>
    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(LocationField::SEARCH_TYPE); ?>">
                <?php esc_html_e('Search Type', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <select
                    name="<?php echo esc_attr(LocationField::SEARCH_TYPE); ?>"
                    id="<?php echo esc_attr(LocationField::SEARCH_TYPE); ?>"
            >
                <option
                        value="<?php echo esc_attr(LocationField::SEARCH_TYPE_ALL); ?>"
                    <?php if ($field->getSearchType() === LocationField::SEARCH_TYPE_ALL) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php esc_html_e('All', 'myhome-core'); ?>
                </option>

                <option
                        value="<?php echo esc_attr(LocationField::SEARCH_TYPE_CITIES); ?>"
                    <?php if ($field->getSearchType() === LocationField::SEARCH_TYPE_CITIES) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php esc_html_e('Cities', 'myhome-core'); ?>
                </option>

                <option
                        value="<?php echo esc_attr(LocationField::SEARCH_TYPE_REGIONS); ?>"
                    <?php if ($field->getSearchType() === LocationField::SEARCH_TYPE_REGIONS) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php esc_html_e('Regions', 'myhome-core'); ?>
                </option>

                <option
                        value="<?php echo esc_attr(LocationField::SEARCH_TYPE_ADDRESS); ?>"
                    <?php if ($field->getSearchType() === LocationField::SEARCH_TYPE_ADDRESS) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php esc_html_e('Address', 'myhome-core'); ?>
                </option>
            </select>
        </td>
    </tr>


    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(LocationField::INPUT_TYPE); ?>">
                <?php esc_html_e('Input Type', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <select
                    name="<?php echo esc_attr(LocationField::INPUT_TYPE); ?>"
                    id="<?php echo esc_attr(LocationField::INPUT_TYPE); ?>"
            >
                <option
                        value="<?php echo esc_attr(LocationField::INPUT_TYPE_GEOCODE); ?>"
                    <?php if ($field->getInputType() === LocationField::INPUT_TYPE_GEOCODE) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php esc_html_e('Geocode', 'myhome-core'); ?>
                </option>

                <option
                        value="<?php echo esc_attr(LocationField::INPUT_TYPE_ESTABLISHMENT); ?>"
                    <?php if ($field->getInputType() === LocationField::INPUT_TYPE_ESTABLISHMENT) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php esc_html_e('Establishment', 'myhome-core'); ?>
                </option>

                <option
                        value="<?php echo esc_attr(LocationField::INPUT_TYPE_CITIES); ?>"
                    <?php if ($field->getInputType() === LocationField::INPUT_TYPE_CITIES) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php esc_html_e('Cities', 'myhome-core'); ?>
                </option>

                <option
                        value="<?php echo esc_attr(LocationField::INPUT_TYPE_REGIONS); ?>"
                    <?php if ($field->getInputType() === LocationField::INPUT_TYPE_REGIONS) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php esc_html_e('Regions', 'myhome-core'); ?>
                </option>

                <option
                        value="<?php echo esc_attr(LocationField::INPUT_TYPE_ADDRESS); ?>"
                    <?php if ($field->getInputType() === LocationField::INPUT_TYPE_ADDRESS) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php esc_html_e('Address', 'myhome-core'); ?>
                </option>
            </select>
        </td>
    </tr>
<?php endif; ?>

<tr>
    <th scope="row">
        <label for="<?php echo esc_attr(LocationField::COUNTRY_RESTRICTIONS); ?>">
            <?php if ($isStarterOpen) : ?>
                <?php esc_html_e('Country Restrictions', 'myhome-core'); ?>
            <?php else : ?>
                <?php esc_html_e('Country Restrictions (Max 5)', 'myhome-core'); ?>
            <?php endif; ?>
        </label>
    </th>

    <td>
        <select
                name="<?php echo esc_attr(LocationField::COUNTRY_RESTRICTIONS); ?>[]"
                id="<?php echo esc_attr(LocationField::COUNTRY_RESTRICTIONS); ?>"
                class="tdf-selectize-init"
                placeholder="<?php esc_attr_e('No Restrictions', 'myhome-core'); ?>"
                multiple
        >
            <?php foreach (LocationField::getCountries() as $country) : ?>
                <option
                        value="<?php echo esc_attr($country['alpha-2']); ?>"
                    <?php if ($field->isCountryRestricted($country['alpha-2'])) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php echo esc_html($country['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <?php if ($isStarterOpen) : ?>
            <p class="description">
                <?php esc_html_e('Starter/Open forwards the selected ISO country codes to LocationIQ autocomplete.', 'myhome-core'); ?>
            </p>
        <?php endif; ?>
    </td>
</tr>
