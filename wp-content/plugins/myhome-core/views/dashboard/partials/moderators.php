<?php

use Tangibledesign\Framework\Core\Settings\SettingKey;

?>
<div class="tdf-field">
    <label for="<?php echo esc_attr(SettingKey::MODERATORS); ?>">
        <i class="fas fa-folder-open"></i> <?php esc_html_e('Who has access to Moderation Page', 'myhome-core'); ?>
    </label>

    <select
            id="<?php echo esc_attr(SettingKey::MODERATORS); ?>"
            name="<?php echo esc_attr(SettingKey::MODERATORS); ?>[]"
            class="tdf-selectize tdf-selectize-init"
            placeholder="<?php esc_attr_e('Only Administrators', 'myhome-core'); ?>"
            multiple
    >
        <?php foreach (tdf_query_users()->roleNotIn('administrator')->get() as $mhUser) : ?>
            <option
                    value="<?php echo esc_attr($mhUser->getId()); ?>"
                <?php if (in_array($mhUser->getId(), tdf_settings()->getModeratorIds(), true)): ?>
                    selected
                <?php endif; ?>
            >
                <?php echo esc_html($mhUser->getDisplayName()); ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
