<?php

$templatesTab = isset($viewData['templatesTab']) && is_array($viewData['templatesTab'])
    ? $viewData['templatesTab']
    : [];
$templatesState = isset($templatesTab['state']) ? (string) $templatesTab['state'] : 'empty';
$templatesItems = isset($templatesTab['items']) && is_array($templatesTab['items']) ? $templatesTab['items'] : [];
$templatesErrorMessage = isset($templatesTab['errorMessage']) ? (string) $templatesTab['errorMessage'] : '';
$usesOurDevCode = !empty($templatesTab['usesOurDevCode']);
$hasLockedItems = !empty($templatesTab['hasLockedItems']);
$idxBrokerPageTemplatesUrl = isset($templatesTab['idxBrokerPageTemplatesUrl']) ? (string) $templatesTab['idxBrokerPageTemplatesUrl'] : '';
$unlockTemplatesUrl = isset($templatesTab['unlockTemplatesUrl']) ? (string) $templatesTab['unlockTemplatesUrl'] : '';
$freshnessWarning = isset($templatesTab['freshnessWarning']) ? (string) $templatesTab['freshnessWarning'] : '';
$freshnessFetchedAt = isset($templatesTab['freshnessFetchedAt']) ? (string) $templatesTab['freshnessFetchedAt'] : '';

$showUnlockBanner = !$usesOurDevCode && $hasLockedItems && $unlockTemplatesUrl !== '';
?>
<div v-show="tabs.tab === 'templates'" class="tabs-content">
    <div class="myhome-idx-templates">
        <h2 class="myhome-idx-templates__heading"><?php esc_html_e('IDX Broker Pages', 'myhome-core'); ?></h2>

        <?php if ($templatesState === 'error' && $templatesErrorMessage !== '') : ?>
            <div class="notice notice-error inline myhome-idx-templates__inline-notice">
                <p><?php echo tdf_filter(esc_html($templatesErrorMessage)); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($freshnessWarning !== '') : ?>
            <div class="notice notice-warning inline myhome-idx-templates__inline-notice">
                <p>
                    <?php echo tdf_filter(esc_html($freshnessWarning)); ?>

                    <?php if ($freshnessFetchedAt !== '') : ?>
                        <?php
                        echo tdf_filter(
                            esc_html(
                                ' '.sprintf(
                                    esc_html__('Last successful refresh: %s', 'myhome-core'),
                                    $freshnessFetchedAt
                                )
                            )
                        );
                        ?>
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

        <?php if ($showUnlockBanner) : ?>
            <div class="myhome-idx-templates__unlock-banner">
                <span class="myhome-idx-templates__unlock-text">
                    <?php esc_html_e('Unlock additional templates from IDX Plugin for free.', 'myhome-core'); ?>
                </span>

                <a
                    class="button button-primary myhome-idx-templates__unlock-cta"
                    href="<?php echo esc_url($unlockTemplatesUrl); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?php esc_html_e('Activate Partner Plan - Free ->', 'myhome-core'); ?>
                </a>
            </div>
        <?php endif; ?>

        <div class="myhome-idx-info-box">
            <p>
                <?php esc_html_e('Each IDX Broker page needs a specific template to work with MyHome. Open your', 'myhome-core'); ?>

                <?php if ($idxBrokerPageTemplatesUrl !== '') : ?>
                    <a href="<?php echo esc_url($idxBrokerPageTemplatesUrl); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('IDX Broker Page Templates', 'myhome-core'); ?></a>
                <?php else : ?>
                    <?php esc_html_e('IDX Broker Page Templates', 'myhome-core'); ?>
                <?php endif; ?>

                <?php esc_html_e(', then for each page click Edit in the Layout column and activate the Recommended Template listed below.', 'myhome-core'); ?>
            </p>

            <div class="myhome-idx-info-box__actions">
                <a
                    class="button button-primary myhome-idx-info-box__cta"
                    href="<?php echo esc_url('https://support-myhome.tangiblewp.com/support/solutions/articles/101000577321-how-to-select-the-recommended-idx-broker-template'); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?php esc_html_e('How to Select the Recommended IDX Broker Template', 'myhome-core'); ?>
                </a>
            </div>
        </div>

        <?php if (!empty($templatesItems)) : ?>
            <table class="widefat striped myhome-idx-admin-table">
                <thead>
                <tr>
                    <th><?php esc_html_e('IDX Broker Page', 'myhome-core'); ?></th>
                    <th><?php esc_html_e('Recommended Template', 'myhome-core'); ?></th>
                    <th><?php esc_html_e('MyHome Demo', 'myhome-core'); ?></th>
                    <th><?php esc_html_e('Your Site Preview', 'myhome-core'); ?></th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($templatesItems as $templateItem) :
                    $idxBrokerPage = isset($templateItem['idxBrokerPage']) ? (string) $templateItem['idxBrokerPage'] : '';
                    $templateLabel = isset($templateItem['templateLabel']) ? (string) $templateItem['templateLabel'] : '';
                    $locked = !empty($templateItem['locked']);
                    $demoUrl = isset($templateItem['demoUrl']) ? (string) $templateItem['demoUrl'] : '';
                    $sitePreviewUrl = isset($templateItem['sitePreviewUrl']) ? (string) $templateItem['sitePreviewUrl'] : '';
                    $rowUnlockUrl = isset($templateItem['unlockUrl']) ? (string) $templateItem['unlockUrl'] : '';
                    ?>
                    <tr>
                        <td><?php echo tdf_filter(esc_html($idxBrokerPage)); ?></td>

                        <td>
                            <?php if ($locked && $rowUnlockUrl !== '') : ?>
                                <a
                                    class="myhome-idx-templates__unlock-link"
                                    href="<?php echo esc_url($rowUnlockUrl); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <?php esc_html_e('Get free from IDX Plugin ->', 'myhome-core'); ?>
                                </a>
                            <?php else : ?>
                                <strong class="myhome-idx-templates__template-label">
                                    <?php echo tdf_filter(esc_html($templateLabel)); ?>
                                </strong>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($demoUrl !== '') : ?>
                                <a
                                    class="myhome-idx-templates__link"
                                    href="<?php echo esc_url($demoUrl); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <?php esc_html_e('Demo preview', 'myhome-core'); ?>
                                </a>
                            <?php else : ?>
                                <span class="myhome-idx-admin-table__empty-value">-</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($sitePreviewUrl !== '') : ?>
                                <a
                                    class="myhome-idx-templates__link"
                                    href="<?php echo esc_url($sitePreviewUrl); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <?php esc_html_e('View your page', 'myhome-core'); ?>
                                </a>
                            <?php else : ?>
                                <span class="myhome-idx-admin-table__empty-value">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif ($templatesState !== 'error') : ?>
            <p class="myhome-idx-admin-table__empty">
                <?php esc_html_e('No templates found.', 'myhome-core'); ?>
            </p>
        <?php endif; ?>
    </div>
</div>
