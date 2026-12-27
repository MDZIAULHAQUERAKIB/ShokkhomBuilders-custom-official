<?php

use Tangibledesign\MyHome\Integrations\TangibleWp\HostedProfileContext;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpConnectionStore;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpClient;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpClientException;
use Tangibledesign\MyHome\Providers\TangibleWpConnectionServiceProvider;

if (
    class_exists(HostedProfileContext::class)
    && (new HostedProfileContext())->shouldHideSelfHostedCommerceUi()
) {
    wp_die('Support license management is not available on this hosted MyHome site.', 'Support', [
        'response' => 403,
    ]);
}

$store = class_exists(TangibleWpConnectionStore::class) ? new TangibleWpConnectionStore() : null;
$isConnected = $store instanceof TangibleWpConnectionStore && $store->isConnected();
$supportRefreshFailed = false;

if ($isConnected && class_exists(TangibleWpClient::class)) {
    try {
        $payload = (new TangibleWpClient($store))->licenseDetails();
        $licenseDetails = isset($payload['license']) && is_array($payload['license'])
            ? $payload['license']
            : [];
        $activation = isset($payload['activation']) && is_array($payload['activation'])
            ? $payload['activation']
            : [];
        $environment = isset($activation['environment']) && is_string($activation['environment'])
            ? $activation['environment']
            : '';

        if ($environment !== '') {
            $licenseDetails['activation_environment'] = $environment;
        }

        $store->saveLicenseDetails($licenseDetails);
    } catch (TangibleWpClientException $exception) {
        // Keep rendering the cached connection state when the metadata refresh is temporarily unavailable.
        $supportRefreshFailed = true;
    }
}

$licenseDetails = $store instanceof TangibleWpConnectionStore ? $store->licenseDetails() : [];
$supportDetails = isset($licenseDetails['support']) && is_array($licenseDetails['support'])
    ? $licenseDetails['support']
    : [];
$supportIsActive = $isConnected && !empty($supportDetails['active']);
$supportExpiresAt = !empty($supportDetails['expires_at']) ? $supportDetails['expires_at'] : '';
$supportExpiresAtTimestamp = $supportExpiresAt !== '' ? strtotime($supportExpiresAt) : false;
$supportExpiresOn = $supportExpiresAtTimestamp !== false ? date_i18n(get_option('date_format'), $supportExpiresAtTimestamp) : '';
$supportDaysLeft = $supportExpiresAtTimestamp !== false
    ? max(0, (int)ceil(($supportExpiresAtTimestamp - current_time('timestamp')) / DAY_IN_SECONDS))
    : null;
$supportDaysAgo = $supportExpiresAtTimestamp !== false
    ? max(0, (int)floor((current_time('timestamp') - $supportExpiresAtTimestamp) / DAY_IN_SECONDS))
    : null;
$manageUrl = !empty($supportDetails['manage_url']) ? $supportDetails['manage_url'] : (!empty($licenseDetails['manage_url']) ? $licenseDetails['manage_url'] : '');
$supportRenewUrl = !empty($supportDetails['renew_url']) ? $supportDetails['renew_url'] : '';
$supportRenewButtonLabel = $supportIsActive
    ? __('Extend by 1 year', 'myhome-core')
    : __('Renew support', 'myhome-core');
$supportRenewButtonClass = 'button button-primary';
$supportStatusLabel = $supportIsActive
    ? ($supportExpiresOn !== ''
        ? sprintf(
            __('Active until %1$s (%2$s)', 'myhome-core'),
            $supportExpiresOn,
            sprintf(
                _n('%s day left', '%s days left', $supportDaysLeft, 'myhome-core'),
                number_format_i18n($supportDaysLeft)
            )
        )
        : __('Active', 'myhome-core'))
    : ($supportExpiresOn !== ''
        ? sprintf(
            __('Expired on %1$s (%2$s)', 'myhome-core'),
            $supportExpiresOn,
            sprintf(
                _n('%s day ago', '%s days ago', $supportDaysAgo, 'myhome-core'),
                number_format_i18n($supportDaysAgo)
            )
        )
        : __('Inactive', 'myhome-core'));
$returnUrl = admin_url('admin.php?page=myhome_support');
?>

<div class="tdf-app wrap myhome-license-page">
    <h1 class="wp-heading-inline">
        <?php esc_html_e('Support', 'myhome-core'); ?>
    </h1>

    <p class="myhome-license-page__subtitle">
        <?php if ($isConnected) : ?>
            <?php esc_html_e('Your technical support access for MyHome.', 'myhome-core'); ?>
        <?php else : ?>
            <?php esc_html_e('Activate your MyHome license to check support access.', 'myhome-core'); ?>
        <?php endif; ?>
    </p>

    <div class="myhome-license-card myhome-license-card--status">
        <div class="myhome-license-card__content">
            <p class="myhome-license-card__label">
                <?php esc_html_e('Technical support', 'myhome-core'); ?>
            </p>

            <p class="myhome-license-card__value">
                <span
                        class="myhome-license-card__dot <?php echo esc_attr($supportIsActive ? 'myhome-license-card__dot--active' : 'myhome-license-card__dot--inactive'); ?>"
                        aria-hidden="true"
                ></span>
                <?php echo esc_html($supportStatusLabel); ?>
            </p>

        </div>

        <?php if (!$isConnected && class_exists(TangibleWpConnectionServiceProvider::class)) : ?>
            <form
                    action="<?php echo esc_url(admin_url('admin-post.php?action=' . TangibleWpConnectionServiceProvider::CONNECT_ACTION)); ?>"
                    method="post"
                    target="_blank"
                    rel="noopener noreferrer"
            >
                <?php wp_nonce_field(TangibleWpConnectionServiceProvider::NONCE); ?>
                <input type="hidden" name="return_url" value="<?php echo esc_url($returnUrl); ?>">
                <input type="hidden" name="activation_context" value="<?php echo esc_attr(TangibleWpConnectionServiceProvider::CONTEXT_GENERAL); ?>">
                <button type="submit" class="button button-primary">
                    <?php esc_html_e('Activate license', 'myhome-core'); ?>
                </button>
            </form>
        <?php elseif ($isConnected && $supportRenewUrl !== '') : ?>
            <a class="<?php echo esc_attr($supportRenewButtonClass); ?>" href="<?php echo esc_url($supportRenewUrl); ?>" target="_blank" rel="noopener noreferrer">
                <?php echo esc_html($supportRenewButtonLabel); ?>
            </a>
        <?php endif; ?>
    </div>

    <?php if (!$isConnected) : ?>
        <?php
        $myhomeLegacyPurchaseCodeContext = 'support';
        $myhomeLegacyPurchaseCodeReturnUrl = $returnUrl;
        require MYHOME_PATH . 'views/admin/legacy-purchase-code.php';
        ?>
    <?php endif; ?>

    <?php if ($supportRefreshFailed) : ?>
        <div class="notice notice-warning inline">
            <p><?php esc_html_e('Support status could not be refreshed right now. Please try again in a moment.', 'myhome-core'); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($isConnected) : ?>
        <?php if ($supportIsActive) : ?>
        <div class="myhome-license-card myhome-license-card--stacked">
            <h2><?php esc_html_e('Need help with MyHome?', 'myhome-core'); ?></h2>
            <p class="myhome-license-page__empty">
                <?php
                printf(
                    wp_kses(
                        __('Email us at <a href="%s">support@tangiblewp.com</a> and our team will get back to you.', 'myhome-core'),
                        [
                            'a' => [
                                'href' => [],
                            ],
                        ]
                    ),
                    esc_url('mailto:support@tangiblewp.com')
                );
                ?>
            </p>
        </div>
        <?php endif; ?>

        <div class="myhome-license-card myhome-license-card--stacked">
            <h2>
                <?php if ($supportIsActive) : ?>
                    <?php esc_html_e("What's included with MyHome theme support", 'myhome-core'); ?>
                <?php else : ?>
                    <?php esc_html_e('Extend to get back', 'myhome-core'); ?>
                <?php endif; ?>
            </h2>

            <ul class="myhome-license-benefits">
                <li>
                    <span class="dashicons dashicons-yes" aria-hidden="true"></span>
                    <?php esc_html_e('Direct help from the MyHome team', 'myhome-core'); ?>
                </li>
                <li>
                    <span class="dashicons dashicons-yes" aria-hidden="true"></span>
                    <?php esc_html_e('How-to and technical questions', 'myhome-core'); ?>
                </li>
                <li>
                    <span class="dashicons dashicons-yes" aria-hidden="true"></span>
                    <?php esc_html_e('Help with bundled plugins and assets', 'myhome-core'); ?>
                </li>
                <li>
                    <span class="dashicons dashicons-yes" aria-hidden="true"></span>
                    <?php esc_html_e('Reported bug fixes', 'myhome-core'); ?>
                </li>
                <li>
                    <span class="dashicons dashicons-yes" aria-hidden="true"></span>
                    <?php esc_html_e('Best-practice advice for MyHome', 'myhome-core'); ?>
                </li>
            </ul>

            <?php if ($supportIsActive && $supportRenewUrl !== '') : ?>
                <p class="myhome-license-page__empty">
                    <?php esc_html_e('Add another year to your current support period. The new period starts after your current support ends.', 'myhome-core'); ?>
                </p>

                <div class="myhome-license-card__actions">
                    <a class="<?php echo esc_attr($supportRenewButtonClass); ?>" href="<?php echo esc_url($supportRenewUrl); ?>" target="_blank" rel="noopener noreferrer">
                        <?php echo esc_html($supportRenewButtonLabel); ?>
                    </a>
                </div>
            <?php elseif (!$supportIsActive && $supportRenewUrl !== '') : ?>
                <p class="myhome-license-page__empty">
                    <?php esc_html_e('Your support period has ended. Extend it for another year below', 'myhome-core'); ?>
                </p>

                <div class="myhome-license-card__actions myhome-license-card__actions--flush">
                    <a class="<?php echo esc_attr($supportRenewButtonClass); ?>" href="<?php echo esc_url($supportRenewUrl); ?>" target="_blank" rel="noopener noreferrer">
                        <?php echo esc_html($supportRenewButtonLabel); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (!$isConnected) : ?>
        <p class="myhome-license-page__support-note">
            <?php
            printf(
                wp_kses(
                    __("Trouble activating? Email us at <a href=\"%s\">support@tangiblewp.com</a> and we'll help.", 'myhome-core'),
                    [
                        'a' => [
                            'href' => [],
                        ],
                    ]
                ),
                esc_url('mailto:support@tangiblewp.com')
            );
            ?>
        </p>
    <?php endif; ?>
</div>
