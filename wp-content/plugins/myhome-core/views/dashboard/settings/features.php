<?php

use Tangibledesign\Framework\Core\Settings\SettingKey;

?>
<table class="form-table">
    <tbody>
    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::COMPARE_MODELS); ?>">
                <?php esc_html_e('Compare', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <label for="<?php echo esc_attr(SettingKey::COMPARE_MODELS); ?>">
                <input
                        name="<?php echo esc_attr(SettingKey::COMPARE_MODELS); ?>"
                        id="<?php echo esc_attr(SettingKey::COMPARE_MODELS); ?>"
                        type="checkbox"
                        value="1"
                    <?php if (tdf_settings()->isCompareModelsEnabled()) : ?>
                        checked
                    <?php endif; ?>
                >

                <?php esc_html_e('Possibility to compare offers.', 'myhome-core'); ?>
            </label>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::QUICK_VIEW); ?>">
                <?php esc_html_e('Quick View', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <label for="<?php echo esc_attr(SettingKey::QUICK_VIEW); ?>">
                <input
                        name="<?php echo esc_attr(SettingKey::QUICK_VIEW); ?>"
                        id="<?php echo esc_attr(SettingKey::QUICK_VIEW); ?>"
                        type="checkbox"
                        value="1"
                    <?php if (tdf_settings()->isQuickViewEnabled()) : ?>
                        checked
                    <?php endif; ?>
                >

                <?php esc_html_e('Adds a button to the offer card that opens a popup displaying key information.', 'myhome-core'); ?>
            </label>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::LISTING_LINK_TARGET); ?>">
                <?php esc_html_e('Listing Links', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <label for="<?php echo esc_attr(SettingKey::LISTING_LINK_TARGET); ?>">
                <input
                        name="<?php echo esc_attr(SettingKey::LISTING_LINK_TARGET); ?>"
                        id="<?php echo esc_attr(SettingKey::LISTING_LINK_TARGET); ?>"
                        type="checkbox"
                        value="<?php echo esc_attr(SettingKey::LISTING_LINK_TARGET_NEW_TAB); ?>"
                    <?php if (tdf_settings()->openListingLinksInNewTab()) : ?>
                        checked
                    <?php endif; ?>
                >

                <?php esc_html_e('Open in new tab', 'myhome-core'); ?>
            </label>

            <p class="description">
                <?php esc_html_e('Applies to listing cards and Search Map V2 listing popups. When disabled, listing links open in the current tab.', 'myhome-core'); ?>
            </p>
        </td>
    </tr>
    </tbody>
</table>

<p class="submit">
    <button class="button button-primary">
        <?php esc_html_e('Save Changes', 'myhome-core'); ?>
    </button>
</p>
