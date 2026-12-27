<?php

use Tangibledesign\Framework\Core\Settings\SettingKey;

?>
<table class="form-table">
    <tbody>
    <?php if (tdf_settings()->showDemoImporterVisibilitySetting()) : ?>
    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::DISABLE_DEMO_IMPORTER); ?>">
                <?php esc_html_e('Disable Demo Importer', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <label for="<?php echo esc_attr(SettingKey::DISABLE_DEMO_IMPORTER); ?>">
                <input
                        name="<?php echo esc_attr(SettingKey::DISABLE_DEMO_IMPORTER); ?>"
                        id="<?php echo esc_attr(SettingKey::DISABLE_DEMO_IMPORTER); ?>"
                        type="checkbox"
                        value="1"
                    <?php if (!tdf_settings()->showDemoImporter()) : ?>
                        checked
                    <?php endif; ?>
                >

                <?php esc_html_e('Remove demo importer from the menu.', 'myhome-core'); ?>
            </label>
        </td>
    </tr>
    <?php endif; ?>
    </tbody>
</table>

<p class="submit">
    <button class="button button-primary">
        <?php esc_html_e('Save Changes', 'myhome-core'); ?>
    </button>
</p>
