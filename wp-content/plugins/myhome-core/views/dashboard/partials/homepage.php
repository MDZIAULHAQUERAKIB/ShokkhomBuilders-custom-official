<?php

use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\Framework\Models\Page;

?>
<div class="tdf-field">
    <label for="<?php echo esc_attr(SettingKey::HOMEPAGE); ?>">
        <i class="fas fa-home"></i> <?php esc_html_e('Homepage', 'myhome-core'); ?>
    </label>

    <select
            id="<?php echo esc_attr(SettingKey::HOMEPAGE); ?>"
            name="<?php echo esc_attr(SettingKey::HOMEPAGE); ?>"
            class="tdf-selectize tdf-selectize-init"
    >
        <option value="0">
            <?php esc_html_e('Not set', 'myhome-core'); ?>
        </option>

        <?php foreach (tdf_app('pages') as $mhPage) : /* @var Page $mhPage */ ?>
            <option
                    value="<?php echo esc_attr($mhPage->getId()); ?>"
                <?php if (tdf_settings()->getHomepageId() === $mhPage->getId()) : ?>
                    selected
                <?php endif; ?>
            >
                <?php echo esc_html($mhPage->getName()); ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>