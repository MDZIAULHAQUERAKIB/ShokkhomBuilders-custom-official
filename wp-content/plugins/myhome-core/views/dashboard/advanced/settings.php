<?php

use Tangibledesign\Framework\Core\Settings\SettingKey;
use Tangibledesign\Framework\Models\ContactForm;
use Tangibledesign\Framework\Models\Page;
use Tangibledesign\MyHome\Providers\Settings\Settings;
use Tangibledesign\MyHome\Providers\Settings\SettingsServiceProvider;

?>
<form
        action="<?php echo esc_url(tdf_action_url(tdf_prefix() . '/settings/save&type=' . SettingsServiceProvider::TYPE_ADVANCED)); ?>"
        method="post"
>
    <input
            type="hidden"
            name="redirect"
            value="<?php echo esc_url(admin_url('admin.php?page=myhome_advanced')); ?>"
    >

    <table class="form-table">
        <tbody>
        <tr>
            <th scope="row">
                <?php esc_html_e('Sidebar Menu Pages', 'myhome-core'); ?>
            </th>

            <td>
                <fieldset>
                    <?php if (tdf_settings()->showDemoImporterVisibilitySetting()) : ?>
                    <label for="<?php echo esc_attr(SettingKey::DISABLE_DEMO_IMPORTER); ?>">
                        <strong><?php esc_html_e('Demo Importer', 'myhome-core'); ?></strong>
                    </label>

                    <div>
                        <input
                                type="hidden"
                                name="<?php echo esc_attr(SettingKey::DISABLE_DEMO_IMPORTER); ?>"
                                value="1"
                        >

                        <label for="<?php echo esc_attr(SettingKey::DISABLE_DEMO_IMPORTER); ?>">
                            <input
                                    name="<?php echo esc_attr(SettingKey::DISABLE_DEMO_IMPORTER); ?>"
                                    id="<?php echo esc_attr(SettingKey::DISABLE_DEMO_IMPORTER); ?>"
                                    type="checkbox"
                                    value="0"
                                <?php if (tdf_settings()->showDemoImporter()) : ?>
                                    checked
                                <?php endif; ?>
                            >

                            <?php esc_html_e('Show the Demo Importer page in the sidebar menu.', 'myhome-core'); ?>
                        </label>
                    </div>

                    <br>
                    <?php endif; ?>

                    <label for="<?php echo esc_attr(Settings::SHOW_IDX_MLS_INTEGRATION); ?>">
                        <strong><?php esc_html_e('IDX/MLS Integration', 'myhome-core'); ?></strong>
                    </label>

                    <div>
                        <input
                                type="hidden"
                                name="<?php echo esc_attr(Settings::SHOW_IDX_MLS_INTEGRATION); ?>"
                                value="0"
                        >

                        <label for="<?php echo esc_attr(Settings::SHOW_IDX_MLS_INTEGRATION); ?>">
                            <input
                                    name="<?php echo esc_attr(Settings::SHOW_IDX_MLS_INTEGRATION); ?>"
                                    id="<?php echo esc_attr(Settings::SHOW_IDX_MLS_INTEGRATION); ?>"
                                    type="checkbox"
                                    value="1"
                                <?php if (tdf_settings()->showIdxMlsIntegrationPage()) : ?>
                                    checked
                                <?php endif; ?>
                            >

                            <?php esc_html_e('Show the IDX/MLS Integration page in the sidebar menu.', 'myhome-core'); ?>
                        </label>
                    </div>
                </fieldset>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="<?php echo esc_attr(SettingKey::ADDITIONAL_SEARCH_PAGES); ?>">
                    <?php esc_html_e('Additional Search Pages', 'myhome-core'); ?>
                </label>
            </th>

            <td>
                <select
                        id="<?php echo esc_attr(SettingKey::ADDITIONAL_SEARCH_PAGES); ?>"
                        name="<?php echo esc_attr(SettingKey::ADDITIONAL_SEARCH_PAGES); ?>[]"
                        class="tdf-selectize tdf-selectize-init"
                        placeholder="<?php esc_attr_e('Not Set', 'myhome-core'); ?>"
                        multiple
                >
                    <?php foreach (tdf_app('pages') as $mhPage) : /* @var Page $mhPage */ ?>
                        <option
                                value="<?php echo esc_attr($mhPage->getId()); ?>"
                            <?php if (in_array($mhPage->getId(), tdf_settings()->getAdditionalSearchPagesIds(), true)) : ?>
                                selected
                            <?php endif; ?>
                        >
                            <?php echo esc_html($mhPage->getName()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="<?php echo esc_attr(SettingKey::COMPARE_PAGE); ?>">
                    <?php esc_html_e('Compare Page', 'myhome-core'); ?>
                </label>
            </th>

            <td>
                <select
                        id="<?php echo esc_attr(SettingKey::COMPARE_PAGE); ?>"
                        name="<?php echo esc_attr(SettingKey::COMPARE_PAGE); ?>"
                        class="tdf-selectize tdf-selectize-init"
                >
                    <option value="0">
                        <?php esc_html_e('Not set', 'myhome-core'); ?>
                    </option>

                    <?php foreach (tdf_app('pages') as $mhPage) : /* @var Page $mhPage */ ?>
                        <option
                                value="<?php echo esc_attr($mhPage->getId()); ?>"
                            <?php if (tdf_settings()->getComparePageId() === $mhPage->getId()) : ?>
                                selected
                            <?php endif; ?>
                        >
                            <?php echo esc_html($mhPage->getName()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="<?php echo esc_attr(SettingKey::BLOG_PAGE); ?>">
                    <?php esc_html_e('Blog Page', 'myhome-core'); ?>
                </label>
            </th>

            <td>
                <select
                        id="<?php echo esc_attr(SettingKey::BLOG_PAGE); ?>"
                        name="<?php echo esc_attr(SettingKey::BLOG_PAGE); ?>"
                        class="tdf-selectize tdf-selectize-init"
                >
                    <option value="0">
                        <?php esc_html_e('Not set', 'myhome-core'); ?>
                    </option>

                    <?php foreach (tdf_app('pages') as $mhPage) : /* @var Page $mhPage */ ?>
                        <option
                                value="<?php echo esc_attr($mhPage->getId()); ?>"
                            <?php if (tdf_settings()->getBlogPageId() === $mhPage->getId()) : ?>
                                selected
                            <?php endif; ?>
                        >
                            <?php echo esc_html($mhPage->getName()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="<?php echo esc_attr(SettingKey::ERROR_PAGE); ?>">
                    <?php esc_html_e('Error Page', 'myhome-core'); ?>
                </label>
            </th>

            <td>
                <select
                        id="<?php echo esc_attr(SettingKey::ERROR_PAGE); ?>"
                        name="<?php echo esc_attr(SettingKey::ERROR_PAGE); ?>"
                        class="tdf-selectize tdf-selectize-init"
                >
                    <option value="0">
                        <?php esc_html_e('Not set', 'myhome-core'); ?>
                    </option>

                    <?php foreach (tdf_app('pages') as $mhPage) : /* @var Page $mhPage */ ?>
                        <option
                                value="<?php echo esc_attr($mhPage->getId()); ?>"
                            <?php if (tdf_settings()->getErrorPageId() === $mhPage->getId()) : ?>
                                selected
                            <?php endif; ?>
                        >
                            <?php echo esc_html($mhPage->getName()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="<?php echo esc_attr(SettingKey::CONTACT_USER_FORM); ?>">
                    <?php esc_html_e('Contact User Form', 'myhome-core'); ?>
                </label>
            </th>

            <td>
                <select
                        id="<?php echo esc_attr(SettingKey::CONTACT_USER_FORM); ?>"
                        name="<?php echo esc_attr(SettingKey::CONTACT_USER_FORM); ?>"
                        class="tdf-selectize tdf-selectize-init"
                >
                    <option value="0">
                        <?php esc_html_e('Not set', 'myhome-core'); ?>
                    </option>

                    <?php foreach (tdf_app('contact_forms') as $mhContactForm) : /* @var ContactForm $mhContactForm */ ?>
                        <option
                                value="<?php echo esc_attr($mhContactForm->getId()); ?>"
                            <?php if (tdf_settings()->getContactUserFormId() === $mhContactForm->getId()) : ?>
                                selected
                            <?php endif; ?>
                        >
                            <?php echo esc_html($mhContactForm->getName()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="<?php echo esc_attr(SettingKey::ENABLE_CACHE); ?>">
                    <?php esc_html_e('Search Activate Caching', 'myhome-core'); ?>
                </label>
            </th>

            <td>
                <label for="<?php echo esc_attr(SettingKey::ENABLE_CACHE); ?>">
                    <input
                            name="<?php echo esc_attr(SettingKey::ENABLE_CACHE); ?>"
                            id="<?php echo esc_attr(SettingKey::ENABLE_CACHE); ?>"
                            type="checkbox"
                            value="1"
                        <?php if (tdf_settings()->isCacheEnabled()) : ?>
                            checked
                        <?php endif; ?>
                    >
                    <?php esc_html_e('Activates caching of results, enhancing performance by storing frequently used data.', 'myhome-core'); ?>
                </label>

                <p class="description">
                    <a
                            class="button button-secondary"
                            href="<?php echo esc_url(admin_url('admin-post.php?action=tdf/cache/clear')); ?>"
                    >
                        <?php esc_html_e('Clear Cache', 'myhome-core'); ?>
                    </a>
                </p>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="<?php echo esc_attr(SettingKey::CACHE_DURATION); ?>">
                    <?php esc_html_e('Search Cache Duration (in seconds)', 'myhome-core'); ?>
                </label>
            </th>

            <td>
                <input
                        name="<?php echo esc_attr(SettingKey::CACHE_DURATION); ?>"
                        id="<?php echo esc_attr(SettingKey::CACHE_DURATION); ?>"
                        type="text"
                        value="<?php echo esc_attr(tdf_settings()->getCacheDuration()); ?>"
                >

                <p class="description">
                    <?php esc_html_e('Determines the duration of the cache.', 'myhome-core'); ?>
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
</form>
