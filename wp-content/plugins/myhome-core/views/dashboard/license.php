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
    wp_die('License management is not available on this hosted MyHome site.', 'License', [
        'response' => 403,
    ]);
}

$store = class_exists(TangibleWpConnectionStore::class) ? new TangibleWpConnectionStore() : null;
$isConnected = $store instanceof TangibleWpConnectionStore && $store->isConnected();
$licenseRefreshFailed = false;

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
        $licenseRefreshFailed = true;
    }
}

$connectedDomain = $store instanceof TangibleWpConnectionStore ? $store->connectedDomain() : site_url();
$status = $store instanceof TangibleWpConnectionStore ? $store->status() : '';
$licenseDetails = $store instanceof TangibleWpConnectionStore ? $store->licenseDetails() : [];
$sourceLabel = !empty($licenseDetails['source_label']) ? $licenseDetails['source_label'] : '';
$purchaseCodeMask = !empty($licenseDetails['purchase_code_mask']) ? $licenseDetails['purchase_code_mask'] : '';
$purchasedAt = !empty($licenseDetails['purchased_at']) ? $licenseDetails['purchased_at'] : '';
$purchasedAtTimestamp = $purchasedAt !== '' ? strtotime($purchasedAt) : false;
$purchasedOn = $purchasedAtTimestamp !== false ? date_i18n(get_option('date_format'), $purchasedAtTimestamp) : '';
$manageUrl = !empty($licenseDetails['manage_url']) ? $licenseDetails['manage_url'] : '';
$environment = !empty($licenseDetails['activation_environment']) ? $licenseDetails['activation_environment'] : 'production';
$environmentLabel = $environment === 'staging'
    ? __('staging site', 'myhome-core')
    : __('main site', 'myhome-core');
$returnUrl = admin_url('admin.php?page=myhome_license');
?>

<div class="tdf-app wrap myhome-license-page">
    <h1 class="wp-heading-inline">
        <?php esc_html_e('License', 'myhome-core'); ?>
    </h1>

    <p class="myhome-license-page__subtitle">
        <?php if ($isConnected) : ?>
            <?php esc_html_e('Your MyHome license status for this site.', 'myhome-core'); ?>
        <?php else : ?>
            <?php esc_html_e('Activate your MyHome license to unlock protected MyHome services.', 'myhome-core'); ?>
        <?php endif; ?>
    </p>

    <div class="myhome-license-card myhome-license-card--status">
        <div class="myhome-license-card__content">
            <p class="myhome-license-card__label">
                <?php esc_html_e('License', 'myhome-core'); ?>
            </p>

            <p class="myhome-license-card__value">
                <span
                        class="myhome-license-card__dot <?php echo esc_attr($isConnected ? 'myhome-license-card__dot--active' : 'myhome-license-card__dot--inactive'); ?>"
                        aria-hidden="true"
                ></span>
                <?php echo esc_html($isConnected ? __('Activated', 'myhome-core') : __('Not activated', 'myhome-core')); ?>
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
        <?php endif; ?>
    </div>

    <?php if ($licenseRefreshFailed) : ?>
        <div class="notice notice-warning inline">
            <p><?php esc_html_e('License status could not be refreshed right now. Please try again in a moment.', 'myhome-core'); ?></p>
        </div>
    <?php endif; ?>

    <?php if (!$isConnected) : ?>
        <?php
        $myhomeLegacyPurchaseCodeContext = 'license';
        $myhomeLegacyPurchaseCodeReturnUrl = $returnUrl;
        require MYHOME_PATH . 'views/admin/legacy-purchase-code.php';
        ?>
    <?php endif; ?>

    <?php if ($isConnected) : ?>
        <div class="myhome-license-card">
            <p class="myhome-license-page__message">
                <span class="dashicons dashicons-yes" aria-hidden="true"></span>
                <?php esc_html_e("Everything is set up. This site is recognized as an activated MyHome installation.", 'myhome-core'); ?>
            </p>
        </div>

        <div class="myhome-license-card myhome-license-card--stacked">
            <h2><?php esc_html_e('License details', 'myhome-core'); ?></h2>

            <dl class="myhome-license-details">
                <dt><?php esc_html_e('Activated for', 'myhome-core'); ?></dt>
                <dd>
                    <?php echo esc_html($connectedDomain); ?>
                    <span class="myhome-license-details__muted">
                        <?php echo esc_html(sprintf('(%s)', $environmentLabel)); ?>
                    </span>
                </dd>

                <?php if ($sourceLabel !== '') : ?>
                    <dt><?php esc_html_e('Purchase source', 'myhome-core'); ?></dt>
                    <dd><?php echo esc_html($sourceLabel); ?></dd>
                <?php endif; ?>

                <?php if ($purchaseCodeMask !== '') : ?>
                    <dt><?php esc_html_e('Purchase code', 'myhome-core'); ?></dt>
                    <dd><span class="myhome-license-details__mono"><?php echo esc_html($purchaseCodeMask); ?></span></dd>
                <?php endif; ?>

                <?php if ($purchasedOn !== '') : ?>
                    <dt><?php esc_html_e('Purchased on', 'myhome-core'); ?></dt>
                    <dd><?php echo esc_html($purchasedOn); ?></dd>
                <?php endif; ?>
            </dl>

            <?php if ($manageUrl !== '') : ?>
                <div class="myhome-license-card__actions">
                    <a class="button button-primary" href="<?php echo esc_url($manageUrl); ?>" target="_blank" rel="noopener noreferrer">
                        <?php esc_html_e('Manage licenses', 'myhome-core'); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php else : ?>
        <div class="myhome-license-card myhome-license-card--stacked">
            <h2><?php esc_html_e('What activation gives you', 'myhome-core'); ?></h2>

            <ul class="myhome-license-benefits">
                <li>
                    <span class="dashicons dashicons-yes" aria-hidden="true"></span>
                    <?php esc_html_e('Official recognition of this site as your MyHome purchase.', 'myhome-core'); ?>
                </li>
                <li>
                    <span class="dashicons dashicons-yes" aria-hidden="true"></span>
                    <?php esc_html_e('One-click theme and core plugin updates, with rollback to previous releases.', 'myhome-core'); ?>
                </li>
                <li>
                    <span class="dashicons dashicons-yes" aria-hidden="true"></span>
                    <?php esc_html_e('Import ready-made demo websites.', 'myhome-core'); ?>
                </li>
            </ul>
        </div>
    <?php endif; ?>

    <p class="myhome-license-page__support-note">
        <?php esc_html_e('Need help with activation?', 'myhome-core'); ?>
        <a href="mailto:support@tangiblewp.com">support@tangiblewp.com</a>
    </p>
</div>
