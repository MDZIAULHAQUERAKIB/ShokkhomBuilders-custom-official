<?php

$welcomeConnected = isset($viewData['welcomeConnected']) && is_array($viewData['welcomeConnected'])
    ? $viewData['welcomeConnected']
    : [];

$idxBrokerClientName = isset($welcomeConnected['idxBrokerClientName']) ? (string) $welcomeConnected['idxBrokerClientName'] : '-';
$idxBrokerUserAccountEmail = isset($welcomeConnected['idxBrokerUserAccountEmail']) ? (string) $welcomeConnected['idxBrokerUserAccountEmail'] : '-';
$idxPluginUserAccountEmail = isset($welcomeConnected['idxPluginUserAccountEmail']) ? (string) $welcomeConnected['idxPluginUserAccountEmail'] : '-';
$idxBrokerPlanName = isset($welcomeConnected['idxBrokerPlanName']) ? (string) $welcomeConnected['idxBrokerPlanName'] : '-';
$idxBrokerDashboardUrl = isset($welcomeConnected['idxBrokerDashboardUrl']) ? (string) $welcomeConnected['idxBrokerDashboardUrl'] : '';
$idxBrokerUpgradeUrl = isset($welcomeConnected['idxBrokerUpgradeUrl']) ? (string) $welcomeConnected['idxBrokerUpgradeUrl'] : '';
$idxPluginPlanName = isset($welcomeConnected['idxPluginPlanName']) ? (string) $welcomeConnected['idxPluginPlanName'] : '-';
$idxPluginPortalUrl = isset($welcomeConnected['idxPluginPortalUrl']) ? (string) $welcomeConnected['idxPluginPortalUrl'] : '';
$statusBanner = isset($welcomeConnected['statusBanner']) && is_array($welcomeConnected['statusBanner'])
    ? $welcomeConnected['statusBanner']
    : [];

$statusBannerVariant = isset($statusBanner['variant']) ? (string) $statusBanner['variant'] : 'none';
$statusBannerProgressPercent = isset($statusBanner['progressPercent']) && is_numeric($statusBanner['progressPercent'])
    ? (float) $statusBanner['progressPercent']
    : null;
$statusBannerMessage = isset($statusBanner['message']) ? (string) $statusBanner['message'] : '';
$statusBannerDescription = isset($statusBanner['description']) ? (string) $statusBanner['description'] : '';
$statusBannerCtaLabel = isset($statusBanner['ctaLabel']) ? (string) $statusBanner['ctaLabel'] : '';
$statusBannerCtaUrl = isset($statusBanner['ctaUrl']) ? (string) $statusBanner['ctaUrl'] : '';
$hasTrialStatusBanner = in_array($statusBannerVariant, ['trial_active', 'trial_warning', 'trial_ended'], true);
$showStatusBanner = $statusBannerVariant !== 'none' && $statusBannerMessage !== '';
$showStatusBannerProgress = $hasTrialStatusBanner
    && $statusBannerProgressPercent !== null
    && $statusBannerProgressPercent >= 0;
$statusBannerClass = 'myhome-idx-status-banner';
$statusBannerCtaClass = 'myhome-idx-status-banner__cta';
if ($showStatusBanner) {
    $statusBannerModifier = str_replace('_', '-', sanitize_html_class($statusBannerVariant));
    $statusBannerClass .= ' myhome-idx-status-banner--'.$statusBannerModifier;
    $statusBannerCtaClass .= ' myhome-idx-status-banner__cta--'.$statusBannerModifier;
}

$disconnectUrl = isset($viewData['disconnectUrl']) ? (string) $viewData['disconnectUrl'] : '';
?>
<div v-show="tabs.tab === 'welcome'" class="tabs-content">
    <div class="myhome-idx-connection-card">
        <div class="myhome-idx-connection-card__surface">
            <div class="myhome-idx-connection-card__header">
                <div class="myhome-idx-connection-card__status-badge">
                    <span class="myhome-idx-connection-card__status-dot" aria-hidden="true"></span>
                    <?php esc_html_e('Connected to IDX Plugin', 'myhome-core'); ?>
                </div>
            </div>

            <div class="myhome-idx-connection-card__body">
                <div class="myhome-idx-connection-card__detail">
                    <span class="myhome-idx-connection-card__label">
                        <?php esc_html_e('IDX Broker - Client Name', 'myhome-core'); ?>
                    </span>

                    <span class="myhome-idx-connection-card__value">
                        <?php echo tdf_filter(esc_html($idxBrokerClientName)); ?>
                    </span>
                </div>

                <div class="myhome-idx-connection-card__separator"></div>

                <div class="myhome-idx-connection-card__detail">
                    <span class="myhome-idx-connection-card__label">
                        <?php esc_html_e('IDX Broker - User Account Email', 'myhome-core'); ?>
                    </span>

                    <span class="myhome-idx-connection-card__value">
                        <?php echo tdf_filter(esc_html($idxBrokerUserAccountEmail)); ?>
                    </span>
                </div>

                <div class="myhome-idx-connection-card__separator"></div>

                <div class="myhome-idx-connection-card__detail">
                    <span class="myhome-idx-connection-card__label">
                        <?php esc_html_e('IDX Plugin - User Account Email', 'myhome-core'); ?>
                    </span>

                    <span class="myhome-idx-connection-card__value">
                        <?php echo tdf_filter(esc_html($idxPluginUserAccountEmail)); ?>
                    </span>
                </div>

                <div class="myhome-idx-connection-card__separator"></div>

                <div class="myhome-idx-connection-card__detail">
                    <span class="myhome-idx-connection-card__label">
                        <?php esc_html_e('IDX Broker Plan', 'myhome-core'); ?>

                        <?php if ($idxBrokerDashboardUrl !== '') : ?>
                            <a
                                class="myhome-idx-connection-card__label-link"
                                href="<?php echo esc_url($idxBrokerDashboardUrl); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <?php esc_html_e('IDX Broker Dashboard ↗', 'myhome-core'); ?>
                            </a>
                        <?php endif; ?>
                    </span>

                    <span class="myhome-idx-connection-card__value">
                        <span class="myhome-idx-connection-card__plan-row">
                            <span class="myhome-idx-connection-card__plan-name">
                                <?php echo tdf_filter(esc_html($idxBrokerPlanName)); ?>
                            </span>

                            <?php if ($idxBrokerUpgradeUrl !== '') : ?>
                                <a
                                    class="myhome-idx-connection-card__plan-upgrade"
                                    href="<?php echo esc_url($idxBrokerUpgradeUrl); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <?php esc_html_e('Upgrade Plan ↗', 'myhome-core'); ?>
                                </a>
                            <?php endif; ?>
                        </span>
                    </span>
                </div>

                <div class="myhome-idx-connection-card__separator"></div>

                <div class="myhome-idx-connection-card__detail">
                    <span class="myhome-idx-connection-card__label">
                        <?php esc_html_e('IDX Plugin Plan', 'myhome-core'); ?>

                        <?php if ($idxPluginPortalUrl !== '') : ?>
                            <a
                                class="myhome-idx-connection-card__label-link"
                                href="<?php echo esc_url($idxPluginPortalUrl); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <?php esc_html_e('IDX Plugin Dashboard ↗', 'myhome-core'); ?>
                            </a>
                        <?php endif; ?>
                    </span>

                    <span class="myhome-idx-connection-card__value">
                        <?php echo tdf_filter(esc_html($idxPluginPlanName)); ?>
                    </span>
                </div>

                <?php if ($showStatusBanner) : ?>
                    <div class="myhome-idx-connection-card__detail myhome-idx-connection-card__detail--trial">
                        <div class="myhome-idx-connection-card__label" aria-hidden="true"></div>

                        <div class="myhome-idx-connection-card__value">
                            <div class="<?php echo esc_attr($statusBannerClass); ?>">
                                <?php if ($showStatusBannerProgress) : ?>
                                    <div class="myhome-idx-status-banner__progress">
                                        <span
                                            class="myhome-idx-status-banner__progress-fill"
                                            style="<?php echo esc_attr('width: '.number_format($statusBannerProgressPercent, 1, '.', '').'%;'); ?>"
                                        ></span>
                                    </div>
                                <?php endif; ?>

                                <div class="myhome-idx-status-banner__content">
                                    <div class="myhome-idx-status-banner__message">
                                        <strong><?php echo tdf_filter(esc_html($statusBannerMessage)); ?></strong>
                                    </div>

                                    <?php if ($statusBannerDescription !== '') : ?>
                                        <div class="myhome-idx-status-banner__description">
                                            <?php echo tdf_filter(esc_html($statusBannerDescription)); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <?php if ($statusBannerCtaUrl !== '' && $statusBannerCtaLabel !== '') : ?>
                                    <a
                                        class="<?php echo esc_attr($statusBannerCtaClass); ?>"
                                        href="<?php echo esc_url($statusBannerCtaUrl); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <?php echo tdf_filter(esc_html($statusBannerCtaLabel)); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <p class="myhome-idx-connection-card__disconnect">
            <a
                class="myhome-idx-connection-card__disconnect-link"
                href="<?php echo esc_url($disconnectUrl); ?>"
                onclick="return confirm('<?php esc_attr_e('Disconnect idxplugin from this MyHome site?', 'myhome-core'); ?>');"
            >
                <?php esc_html_e('Disconnect this site from IDX Plugin', 'myhome-core'); ?>
            </a>
        </p>
    </div>
</div>
