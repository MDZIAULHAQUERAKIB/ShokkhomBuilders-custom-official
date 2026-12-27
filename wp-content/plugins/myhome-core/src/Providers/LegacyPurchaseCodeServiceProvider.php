<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\MyHome\Integrations\TangibleWp\HostedProfileContext;
use Tangibledesign\MyHome\Integrations\TangibleWp\LegacyPurchaseCodeStore;

class LegacyPurchaseCodeServiceProvider extends ServiceProvider
{
    public const REMOVE_ACTION = 'myhome_remove_legacy_purchase_code';
    public const NONCE = 'myhome_remove_legacy_purchase_code';
    private const TEST_STATE_QUERY_PARAM = 'myhome_test_legacy_purchase_code';
    private const TEST_PURCHASE_CODE = '00000000-0000-4000-8000-000000000000';

    public function afterInitiation(): void
    {
        add_action('admin_init', [$this, 'maybeSetTestState']);
        add_action('admin_post_' . self::REMOVE_ACTION, [$this, 'remove']);
    }

    public function maybeSetTestState(): void
    {
        if (
            !is_admin()
            || !current_user_can('manage_options')
            || !isset($_GET[self::TEST_STATE_QUERY_PARAM])
            || $this->shouldHideSelfHostedCommerceUi()
        ) {
            return;
        }

        $this->clearLicenseState();
        update_option('myhome_purchase_code', self::TEST_PURCHASE_CODE, false);
        delete_option('myhome_invalid_purchase_code');

        wp_safe_redirect(remove_query_arg(self::TEST_STATE_QUERY_PARAM, $this->currentAdminUrl()));
        exit;
    }

    public function remove(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized', 'Unauthorized', ['response' => 403]);
        }

        if ($this->shouldHideSelfHostedCommerceUi()) {
            wp_die('Legacy purchase code management is not available on this hosted MyHome site.', 'License activation', [
                'response' => 403,
            ]);
        }

        check_admin_referer(self::NONCE);

        (new LegacyPurchaseCodeStore())->remove();

        wp_safe_redirect($this->returnUrl());
        exit;
    }

    private function returnUrl(): string
    {
        $returnUrl = isset($_POST['return_url']) && is_string($_POST['return_url'])
            ? esc_url_raw(wp_unslash($_POST['return_url']))
            : '';

        return wp_validate_redirect($returnUrl, admin_url());
    }

    private function clearLicenseState(): void
    {
        delete_option('myhome_tangiblewp_access_token');
        delete_option('myhome_tangiblewp_connected_domain');
        update_option('myhome_tangiblewp_connection_status', 'invalid', false);
        delete_option('myhome_tangiblewp_connection_state');
        delete_option('myhome_tangiblewp_license_details');
        delete_option('myhome_tangiblewp_license_details_refreshed_at');
        delete_option('myhome_tangiblewp_update_manifest');
        delete_option('myhome_updates');
        delete_option('myhome_updates_last_checked_at');
    }

    private function shouldHideSelfHostedCommerceUi(): bool
    {
        return class_exists(HostedProfileContext::class)
            && (new HostedProfileContext())->shouldHideSelfHostedCommerceUi();
    }

    private function currentAdminUrl(): string
    {
        $requestUri = isset($_SERVER['REQUEST_URI']) && is_string($_SERVER['REQUEST_URI'])
            ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI']))
            : '';

        if ($requestUri === '') {
            return admin_url();
        }

        $path = preg_replace('#^.*?/wp-admin/?#', '', $requestUri);

        return admin_url(ltrim(is_string($path) ? $path : '', '/'));
    }
}
