<?php

use Tangibledesign\Framework\Core\Settings\SettingKey;

?>
<table class="form-table">
    <tbody>
    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::FACEBOOK_PROFILE); ?>">
                <?php esc_html_e('Facebook', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <input
                    id="<?php echo esc_attr(SettingKey::FACEBOOK_PROFILE); ?>"
                    name="<?php echo esc_attr(SettingKey::FACEBOOK_PROFILE); ?>"
                    class="regular-text"
                    type="text"
                    value="<?php echo esc_attr(tdf_settings()->getFacebookProfile()); ?>"
            >
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::TWITTER_PROFILE); ?>">
                <?php esc_html_e('Twitter', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <input
                    id="<?php echo esc_attr(SettingKey::TWITTER_PROFILE); ?>"
                    name="<?php echo esc_attr(SettingKey::TWITTER_PROFILE); ?>"
                    class="regular-text"
                    type="text"
                    value="<?php echo esc_attr(tdf_settings()->getTwitterProfile()); ?>"
            >
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::INSTAGRAM_PROFILE); ?>">
                <?php esc_html_e('Instagram', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <input
                    id="<?php echo esc_attr(SettingKey::INSTAGRAM_PROFILE); ?>"
                    name="<?php echo esc_attr(SettingKey::INSTAGRAM_PROFILE); ?>"
                    class="regular-text"
                    type="text"
                    value="<?php echo esc_attr(tdf_settings()->getInstagramProfile()); ?>"
            >
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::LINKED_IN_PROFILE); ?>">
                <?php esc_html_e('LinkedIn', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <input
                    id="<?php echo esc_attr(SettingKey::LINKED_IN_PROFILE); ?>"
                    name="<?php echo esc_attr(SettingKey::LINKED_IN_PROFILE); ?>"
                    class="regular-text"
                    type="text"
                    value="<?php echo esc_attr(tdf_settings()->getLinkedInProfile()); ?>"
            >
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::YOU_TUBE_PROFILE); ?>">
                <?php esc_html_e('YouTube', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <input
                    id="<?php echo esc_attr(SettingKey::YOU_TUBE_PROFILE); ?>"
                    name="<?php echo esc_attr(SettingKey::YOU_TUBE_PROFILE); ?>"
                    class="regular-text"
                    type="text"
                    value="<?php echo esc_attr(tdf_settings()->getYouTubeProfile()); ?>"
            >
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::TIKTOK_PROFILE); ?>">
                <?php esc_html_e('TikTok', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <input
                    id="<?php echo esc_attr(SettingKey::TIKTOK_PROFILE); ?>"
                    name="<?php echo esc_attr(SettingKey::TIKTOK_PROFILE); ?>"
                    class="regular-text"
                    type="text"
                    value="<?php echo esc_attr(tdf_settings()->getTiktokProfile()); ?>"
            >
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::TELEGRAM_PROFILE); ?>">
                <?php esc_html_e('Telegram', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <input
                    id="<?php echo esc_attr(SettingKey::TELEGRAM_PROFILE); ?>"
                    name="<?php echo esc_attr(SettingKey::TELEGRAM_PROFILE); ?>"
                    class="regular-text"
                    type="text"
                    value="<?php echo esc_attr(tdf_settings()->getTelegramProfile()); ?>"
            >
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="<?php echo esc_attr(SettingKey::FACEBOOK_API_KEY); ?>">
                <?php esc_html_e('Facebook API Key', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <input
                    id="<?php echo esc_attr(SettingKey::FACEBOOK_API_KEY); ?>"
                    name="<?php echo esc_attr(SettingKey::FACEBOOK_API_KEY); ?>"
                    class="regular-text"
                    type="text"
                    value="<?php echo esc_attr(tdf_settings()->getFacebookApiKey()); ?>"
            >

            <p class="description">
                <a
                        target="_blank"
                        href="https://support-myhome.tangiblewp.com/support/solutions/articles/101000533800-activating-the-share-on-facebook-feature-with-an-image"
                >
                    <?php esc_html_e('Create a new api key', 'myhome-core'); ?>
                </a>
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