<?php

use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\Framework\Models\Page;

?>
<p class="submit">
    <button class="button button-primary">
        <?php esc_html_e('Save Changes', 'myhome-core'); ?>
    </button>
</p>

<table class="form-table">
    <tbody>
    <?php foreach (tdf_app('slugs') as $mhSlug) : ?>
        <tr>
            <th scope="row">
                <label for="<?php echo esc_attr($mhSlug['key']); ?>">
                    <?php echo esc_html($mhSlug['name']); ?>
                </label>
            </th>

            <td>
                <input
                        id="<?php echo esc_attr($mhSlug['key']); ?>"
                        name="slugs[<?php echo esc_attr($mhSlug['key']); ?>]"
                        class="regular-text"
                        type="text"
                        placeholder="<?php esc_attr_e('Translate / rename here', 'myhome-core'); ?>"
                        value="<?php echo esc_attr($mhSlug['value']); ?>"
                >
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<p class="submit">
    <button class="button button-primary">
        <?php esc_html_e('Save Changes', 'myhome-core'); ?>
    </button>
</p>