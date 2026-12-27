<?php

$wrapperSyncUrl = isset($viewData['wrapperSyncUrl']) ? (string) $viewData['wrapperSyncUrl'] : '';
$wrapperClearCacheUrl = isset($viewData['wrapperClearCacheUrl']) ? (string) $viewData['wrapperClearCacheUrl'] : '';
$syncDesignJsonUrl = isset($viewData['syncDesignJsonUrl']) ? (string) $viewData['syncDesignJsonUrl'] : '';
$connectUrl = isset($viewData['connectUrl']) ? (string) $viewData['connectUrl'] : '';
$designSyncLastSyncedText = isset($viewData['designSyncLastSyncedText'])
    ? trim((string) $viewData['designSyncLastSyncedText'])
    : '';
$layoutOptions = isset($viewData['layoutOptions']) && is_array($viewData['layoutOptions'])
    ? $viewData['layoutOptions']
    : [];
$wrapperSettings = isset($viewData['wrapperSettings']) && is_array($viewData['wrapperSettings'])
    ? $viewData['wrapperSettings']
    : [];
$defaultLayoutId = isset($viewData['defaultLayoutId']) ? (int) $viewData['defaultLayoutId'] : 0;
$currentLayoutId = isset($wrapperSettings['layout_id']) ? (int) $wrapperSettings['layout_id'] : 0;
$managedIdxTemplatesSyncUrl = isset($viewData['managedIdxTemplatesSyncUrl']) ? (string) $viewData['managedIdxTemplatesSyncUrl'] : '';
$usesManagedIdxTemplates = !array_key_exists('usesManagedIdxTemplates', $viewData) || !empty($viewData['usesManagedIdxTemplates']);
$managedIdxTemplatesAffectedPages = isset($viewData['managedIdxTemplatesAffectedPages']) && is_array($viewData['managedIdxTemplatesAffectedPages'])
    ? $viewData['managedIdxTemplatesAffectedPages']
    : [];
$hasLayouts = !empty($layoutOptions);
$hasDefaultLayout = $defaultLayoutId > 0;
$canSyncWrapper = $hasLayouts || $hasDefaultLayout;
$canSyncDesign = $syncDesignJsonUrl !== '' && $connectUrl !== '';
?>
<div v-show="tabs.tab === 'settings'" class="tabs-content">
    <div class="myhome-idx-settings">
        <h2 class="myhome-idx-integration__section-title">
            <?php esc_html_e('Settings', 'myhome-core'); ?>
        </h2>

        <div class="myhome-idx-settings-card">
            <h2 class="myhome-idx-settings-card__heading">
                <?php esc_html_e('Sync Styles to IDX Plugin', 'myhome-core'); ?>
            </h2>

            <div class="myhome-idx-settings-card__body">
                <p>
                    <?php esc_html_e('Sends your Elementor Global Settings (colors, typography, spacing, and more) to IDXPlugin.com.', 'myhome-core'); ?>
                </p>

                <?php if ($canSyncDesign) : ?>
                    <div class="myhome-idx-settings-card__sync-row">
                        <mh-idxplugin-design-sync
                            request-url="<?php echo esc_url($syncDesignJsonUrl); ?>"
                            connect-url="<?php echo esc_url($connectUrl); ?>"
                            confirm-title="<?php echo esc_attr__('Sync Styles to IDX Plugin', 'myhome-core'); ?>"
                            confirm-warning="<?php echo esc_attr__('This will overwrite the current style settings in IDXPlugin.com.', 'myhome-core'); ?>"
                            confirm-delay="<?php echo esc_attr__('Changes may take a few minutes to become visible.', 'myhome-core'); ?>"
                            confirm-button-text="<?php echo esc_attr__('Sync now', 'myhome-core'); ?>"
                            cancel-button-text="<?php echo esc_attr__('Cancel', 'myhome-core'); ?>"
                            loading-title="<?php echo esc_attr__('Sync in progress', 'myhome-core'); ?>"
                            loading-text="<?php echo esc_attr__('Applying style settings in idxplugin Console...', 'myhome-core'); ?>"
                            success-title="<?php echo esc_attr__('Sync started', 'myhome-core'); ?>"
                            error-title="<?php echo esc_attr__('Sync failed', 'myhome-core'); ?>"
                            reconnect-button-text="<?php echo esc_attr__('Reconnect now', 'myhome-core'); ?>"
                        >
                            <a
                                slot-scope="props"
                                class="button button-primary"
                                href="<?php echo esc_url($syncDesignJsonUrl); ?>"
                                @click.stop.prevent="props.onSync"
                                :style="props.isProcessing ? 'pointer-events:none;opacity:0.7;' : ''"
                                :aria-disabled="props.isProcessing ? 'true' : 'false'"
                            >
                                <span v-if="props.isProcessing"><?php esc_html_e('Syncing...', 'myhome-core'); ?></span>
                                <span v-else><?php esc_html_e('Sync Now', 'myhome-core'); ?></span>
                            </a>
                        </mh-idxplugin-design-sync>

                        <span class="myhome-idx-settings-card__sync-info">
                            <?php echo esc_html($designSyncLastSyncedText !== '' ? $designSyncLastSyncedText : __('Not synced yet', 'myhome-core')); ?>
                        </span>
                    </div>
                <?php else : ?>
                    <p class="myhome-idx-settings-card__note">
                        <?php esc_html_e('Unable to initialize design sync. Refresh the page and try again.', 'myhome-core'); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <div class="myhome-idx-settings-card">
            <h2 class="myhome-idx-settings-card__heading">
                <?php esc_html_e('IDX Broker Page Layout', 'myhome-core'); ?>
            </h2>

            <div class="myhome-idx-settings-card__body">
                <p>
                    <?php esc_html_e('IDX Broker property pages are displayed with your menu on top and footer on the bottom, choose a layout:', 'myhome-core'); ?>
                </p>

                <form method="post" action="<?php echo esc_url($wrapperSyncUrl); ?>" class="myhome-idx-layout-form">
                    <div class="myhome-idx-layout-form__row">
                        <label for="myhome-idx-wrapper-layout" class="screen-reader-text">
                            <?php esc_html_e('Layout', 'myhome-core'); ?>
                        </label>

                        <select
                            id="myhome-idx-wrapper-layout"
                            name="layout_id"
                            class="myhome-idx-layout-form__select"
                            <?php disabled(!$canSyncWrapper); ?>
                        >
                            <?php if ($hasDefaultLayout) : ?>
                                <option value="0" <?php selected($currentLayoutId <= 0, true); ?>>
                                    <?php esc_html_e('Default', 'myhome-core'); ?>
                                </option>
                            <?php endif; ?>

                            <?php foreach ($layoutOptions as $layoutOption) : ?>
                                <?php
                                $layoutId = isset($layoutOption['id']) ? (int) $layoutOption['id'] : 0;
                                $layoutName = isset($layoutOption['name']) ? (string) $layoutOption['name'] : '';
                                if ($layoutId <= 0 || $layoutName === '') {
                                    continue;
                                }
                                ?>
                                <option value="<?php echo esc_attr((string) $layoutId); ?>" <?php selected($layoutId === $currentLayoutId, true); ?>>
                                    <?php echo esc_html($layoutName); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="myhome-idx-layout-form__actions">
                        <button type="submit" class="button button-primary" <?php disabled(!$canSyncWrapper); ?>>
                            <?php esc_html_e('Save Changes', 'myhome-core'); ?>
                        </button>
                    </div>
                </form>

                <?php if (!$canSyncWrapper) : ?>
                    <p class="myhome-idx-layout-form__note">
                        <?php esc_html_e('No published layout templates found. Create a layout template first, then return here.', 'myhome-core'); ?>
                    </p>
                <?php endif; ?>

                <div class="myhome-idx-layout-form__cache-divider"></div>

                <p>
                    <?php esc_html_e('IDX Broker pages cache your site\'s header and footer so they load faster without repeatedly requesting them from your server. This cache does not update automatically. If you\'ve made changes (e.g. updated your menu links or layout) and they\'re not showing on IDX Broker pages, use the button below to clear the cache.', 'myhome-core'); ?>
                </p>

                <form method="post" action="<?php echo esc_url($wrapperClearCacheUrl); ?>">
                    <div class="myhome-idx-layout-form__actions">
                        <button type="submit" class="button button-primary">
                            <?php esc_html_e('Clear Cache', 'myhome-core'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="myhome-idx-settings-card">
            <h2 class="myhome-idx-settings-card__heading">
                Match Your IDX Broker Pages to Your Site
            </h2>

            <div class="myhome-idx-settings-card__body">
                <p>
                    <?php esc_html_e('IDX Plugin always applies your synced design tokens (colors, fonts, spacing, buttons) to hosted IDX Broker pages. Enable this option to also apply additional template overrides to the recommended IDX Broker templates. Disable it to keep the original IDX Broker template styling while still using your synced design tokens.', 'myhome-core'); ?>
                </p>

                <form method="post" action="<?php echo esc_url($managedIdxTemplatesSyncUrl); ?>" class="myhome-idx-managed-templates">
                    <label class="myhome-idx-managed-templates__toggle">
                        <input
                            type="checkbox"
                            name="uses_managed_idx_templates"
                            value="1"
                            <?php checked($usesManagedIdxTemplates); ?>
                        >

                        <span><?php esc_html_e('Apply additional IDX Plugin template overrides to IDX Broker templates', 'myhome-core'); ?></span>
                    </label>

                    <div class="myhome-idx-managed-templates__pages">
                        <div class="myhome-idx-managed-templates__pages-label">
                            Affected pages
                        </div>

                        <?php foreach ($managedIdxTemplatesAffectedPages as $page) : ?>
                            <?php
                            $pageLabel = isset($page['label']) ? trim((string) $page['label']) : '';
                            $pageTemplate = isset($page['template']) ? trim((string) $page['template']) : '';
                            if ($pageLabel === '' || $pageTemplate === '') {
                                continue;
                            }
                            ?>
                            <div class="myhome-idx-managed-templates__page">
                                <div class="myhome-idx-managed-templates__page-label">
                                    <?php echo esc_html($pageLabel); ?>
                                </div>

                                <div class="myhome-idx-managed-templates__page-template">
                                    <?php echo esc_html($pageTemplate); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="myhome-idx-managed-templates__actions">
                        <button type="submit" class="button button-primary">
                            <?php esc_html_e('Save Changes', 'myhome-core'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
