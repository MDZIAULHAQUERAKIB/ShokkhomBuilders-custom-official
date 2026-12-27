<?php

use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\Framework\Models\Page;

?>
<div class="myhome-backend-content">
    <mh-strings>
        <div slot-scope="props">
            <div class="myhome-backend-strings-radios">
                <div class="myhome-backend-strings-radio">
                    <input
                            @click="props.setAll"
                            id="all"
                            type="radio"
                            :checked="props.type === 'all'"
                    >

                    <label for="all"><?php esc_html_e('All', 'myhome-core'); ?></label>
                </div>

                <div class="myhome-backend-strings-radio">
                    <input
                            @click="props.setTranslated"
                            id="translated"
                            type="radio"
                            :checked="props.type === 'translated'"
                    >

                    <label for="translated"><?php esc_html_e('Renamed', 'myhome-core'); ?></label>
                </div>

                <div class="myhome-backend-strings-radio">
                    <input
                            @click="props.setNotTranslated"
                            type="radio"
                            id="not_translated"
                            :checked="props.type === 'not-translated'"
                    >

                    <label for="not_translated"><?php esc_html_e('Not renamed', 'myhome-cor'); ?></label>
                </div>
            </div>

            <p class="submit">
                <button class="button button-primary">
                    <?php esc_html_e('Save Changes', 'myhome-core'); ?>
                </button>
            </p>

            <table class="form-table">
                <tbody>
                <?php foreach (tdf_app('strings') as $mhString) : ?>
                    <tr class="myhome-translate-string">
                        <th scope="row">
                            <label for=myhome-"<?php echo esc_attr($mhString['key']); ?>">
                                <?php echo esc_html($mhString['name']); ?>
                            </label>
                        </th>

                        <td>
                            <input
                                    id="myhome-<?php echo esc_attr($mhString['key']); ?>"
                                    name="strings[<?php echo esc_attr($mhString['key']); ?>]"
                                    class="regular-text"
                                    type="text"
                                    placeholder="<?php esc_attr_e('Translate / rename here', 'myhome-core'); ?>"
                                <?php if ($mhString['value'] !== $mhString['name']) : ?>
                                    value="<?php echo esc_attr($mhString['value']); ?>"
                                <?php endif; ?>
                            >
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </mh-strings>

    <p class="submit">
        <button class="button button-primary">
            <?php esc_html_e('Save Changes', 'myhome-core'); ?>
        </button>
    </p>
</div>