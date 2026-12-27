<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\MyHome\Integrations\IdxPlugin\Admin\IdxMlsIntegrationViewDataBuilder;
use Tangibledesign\MyHome\Integrations\IdxPlugin\DesignSettingsSyncPayloadBuilder;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginClient;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginClientException;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginConnectionStore;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginStatusResolver;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginWrapperManager;
use Tangibledesign\MyHome\Providers\Settings\SettingsServiceProvider;
use RuntimeException;

class IdxPluginConnectionServiceProvider extends ServiceProvider
{
    private const ADMIN_PAGE_SLUG = 'myhome_idx_mls_integration';
    private const DEFAULT_ADMIN_TAB = 'welcome';
    private const ALLOWED_ADMIN_TABS = [
        'welcome',
        'templates',
        'widgets',
        'settings',
        'support',
    ];

    private const CONNECT_START_ACTION = 'myhome/idxplugin/connect/start';
    private const CONNECT_CALLBACK_ACTION = 'myhome/idxplugin/connect/callback';
    private const DISCONNECT_ACTION = 'myhome/idxplugin/disconnect';
    private const STATUS_REFRESH_ACTION = 'myhome/idxplugin/status/refresh';
    private const DESIGN_SYNC_ACTION = 'myhome/idxplugin/design/sync';
    private const DESIGN_SYNC_JSON_ACTION = 'myhome/idxplugin/design/sync/json';
    private const WRAPPER_SYNC_ACTION = 'myhome/idxplugin/wrapper/sync';
    private const WRAPPER_CLEAR_CACHE_ACTION = 'myhome/idxplugin/wrapper/clear-cache';
    private const MANAGED_IDX_TEMPLATES_SYNC_ACTION = 'myhome/idxplugin/managed-idx-templates/sync';
    private const WIDGET_DELETE_ACTION = 'myhome/idxplugin/widgets/delete';
    private const GATEWAY_SUPPORTED_ACTION = 'myhome/idxplugin/gateway/supported';
    private const GATEWAY_UNSUPPORTED_ACTION = 'myhome/idxplugin/gateway/unsupported';

    private const NONCE_CONNECT_START = 'myhome_idxplugin_connect_start';
    private const NONCE_DISCONNECT = 'myhome_idxplugin_disconnect';
    private const NONCE_STATUS_REFRESH = 'myhome_idxplugin_status_refresh';
    private const NONCE_DESIGN_SYNC = 'myhome_idxplugin_design_sync';
    private const NONCE_WRAPPER_SYNC = 'myhome_idxplugin_wrapper_sync';
    private const NONCE_WRAPPER_CLEAR_CACHE = 'myhome_idxplugin_wrapper_clear_cache';
    private const NONCE_MANAGED_IDX_TEMPLATES_SYNC = 'myhome_idxplugin_managed_idx_templates_sync';
    private const NONCE_WIDGET_DELETE = 'myhome_idxplugin_widget_delete';
    private const NONCE_GATEWAY_SUPPORTED = 'myhome_idxplugin_gateway_supported';
    private const NONCE_GATEWAY_UNSUPPORTED = 'myhome_idxplugin_gateway_unsupported';

    private const STATE_TRANSIENT_PREFIX = 'myhome_idxplugin_connect_state_';

    public function afterInitiation(): void
    {
        add_action('admin_menu', [$this, 'registerAdminMenu']);
        add_action('admin_post_' . self::CONNECT_START_ACTION, [$this, 'startConnect']);
        add_action('admin_post_' . self::CONNECT_CALLBACK_ACTION, [$this, 'handleCallback']);
        add_action('admin_post_' . self::DISCONNECT_ACTION, [$this, 'disconnect']);
        add_action('admin_post_' . self::STATUS_REFRESH_ACTION, [$this, 'refreshStatus']);
        add_action('admin_post_' . self::DESIGN_SYNC_ACTION, [$this, 'syncDesignSettings']);
        add_action('admin_post_' . self::DESIGN_SYNC_JSON_ACTION, [$this, 'syncDesignSettingsJson']);
        add_action('admin_post_' . self::WRAPPER_SYNC_ACTION, [$this, 'syncWrapperSettings']);
        add_action('admin_post_' . self::WRAPPER_CLEAR_CACHE_ACTION, [$this, 'clearWrapperCache']);
        add_action('admin_post_' . self::MANAGED_IDX_TEMPLATES_SYNC_ACTION, [$this, 'syncManagedIdxTemplatesSettings']);
        add_action('admin_post_' . self::WIDGET_DELETE_ACTION, [$this, 'deleteWidget']);
        add_action('admin_post_' . self::GATEWAY_SUPPORTED_ACTION, [$this, 'markGatewaySupported']);
        add_action('admin_post_' . self::GATEWAY_UNSUPPORTED_ACTION, [$this, 'markGatewayUnsupported']);
        add_action('tdf/settings/saved', [$this, 'handleSettingsSaved']);
    }

    public function registerAdminMenu(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        if (tdf_settings()->showIdxMlsIntegrationPage()) {
            add_menu_page(
                esc_html__('IDX / MLS Integration', 'myhome-core'),
                esc_html__('IDX / MLS Integration', 'myhome-core'),
                'manage_options',
                self::ADMIN_PAGE_SLUG,
                [$this, 'renderAdminPage'],
                'dashicons-admin-plugins',
                3
            );

            return;
        }

        add_submenu_page(
            tdf_prefix() . '_hidden',
            esc_html__('IDX / MLS Integration', 'myhome-core'),
            esc_html__('IDX / MLS Integration', 'myhome-core'),
            'manage_options',
            self::ADMIN_PAGE_SLUG,
            [$this, 'renderAdminPage']
        );
    }

    public function renderAdminPage(): void
    {
        $viewData = (new IdxMlsIntegrationViewDataBuilder())->build();

        require tdf_app('path') . 'views/dashboard/idx_mls_integration.php';
    }

    public function startConnect(): void
    {
        if (!$this->authorizeAction(self::NONCE_CONNECT_START)) {
            return;
        }

        $redirectTab = $this->requestedRedirectTab();
        $state = wp_generate_password(40, false, false);
        $siteUrl = rtrim(home_url(), '/');
        $redirectUri = tdf_action_url(self::CONNECT_CALLBACK_ACTION);

        set_transient(self::STATE_TRANSIENT_PREFIX . $state, [
            'admin_user_id' => get_current_user_id(),
            'site_url' => $siteUrl,
            'redirect_uri' => $redirectUri,
            'redirect_tab' => $redirectTab,
        ], 60 * MINUTE_IN_SECONDS);

        try {
            $url = $this->client()->buildAuthorizeUrl($state, $siteUrl, $redirectUri);
            wp_redirect($url);
            exit;
        } catch (IdxPluginClientException $exception) {
            $this->redirectWithNotice(
                'error',
                esc_html__('Unable to start the idxplugin connection flow.', 'myhome-core'),
                ['redirect_tab' => $redirectTab]
            );
        }
    }

    public function handleCallback(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized', 'Unauthorized', [
                'response' => 403,
            ]);
        }

        $state = isset($_GET['state']) ? sanitize_text_field(wp_unslash($_GET['state'])) : '';
        $code = isset($_GET['code']) ? sanitize_text_field(wp_unslash($_GET['code'])) : '';

        $redirectTab = self::DEFAULT_ADMIN_TAB;

        if ($state === '' || $code === '') {
            $this->redirectWithNotice(
                'error',
                esc_html__('Missing callback parameters from idxplugin.', 'myhome-core'),
                ['redirect_tab' => $redirectTab]
            );
        }

        $stateData = get_transient(self::STATE_TRANSIENT_PREFIX . $state);

        if (!is_array($stateData)) {
            $this->redirectWithNotice(
                'error',
                esc_html__('Connection state expired. Please try connecting again.', 'myhome-core'),
                ['redirect_tab' => $redirectTab]
            );
        }

        $redirectTab = $this->resolveAdminTab((string)($stateData['redirect_tab'] ?? self::DEFAULT_ADMIN_TAB));

        if ((int)($stateData['admin_user_id'] ?? 0) !== get_current_user_id()) {
            $this->redirectWithNotice(
                'error',
                esc_html__('Connection state does not match the current admin user.', 'myhome-core'),
                ['redirect_tab' => $redirectTab]
            );
        }

        delete_transient(self::STATE_TRANSIENT_PREFIX . $state);

        $siteUrl = isset($stateData['site_url']) ? (string)$stateData['site_url'] : '';
        $redirectUri = isset($stateData['redirect_uri']) ? (string)$stateData['redirect_uri'] : '';

        if ($siteUrl === '' || $redirectUri === '') {
            $this->redirectWithNotice(
                'error',
                esc_html__('Invalid connection state payload.', 'myhome-core'),
                ['redirect_tab' => $redirectTab]
            );
        }

        try {
            $response = $this->client()->exchangeCode($code, $siteUrl, $redirectUri);
        } catch (IdxPluginClientException $exception) {
            $this->redirectWithNotice(
                'error',
                $this->resolveErrorMessage($exception),
                ['redirect_tab' => $redirectTab]
            );
        }

        $accessToken = isset($response['access_token']) ? (string)$response['access_token'] : '';

        if ($accessToken === '') {
            $this->redirectWithNotice(
                'error',
                esc_html__('idxplugin did not return an access token.', 'myhome-core'),
                ['redirect_tab' => $redirectTab]
            );
        }

        $statusSnapshot = [];
        if (isset($response['connection']) && is_array($response['connection'])) {
            $statusSnapshot = $response['connection'];
        }

        $this->store()->saveConnected(
            $this->client()->getConsoleBaseUrl(),
            $siteUrl,
            $accessToken,
            $statusSnapshot
        );
        $this->statusResolver()->cacheStatus($statusSnapshot);

        $this->runPostConnectAutoSync($this->store(), $accessToken, $siteUrl);

        wp_safe_redirect(add_query_arg([
            'tab' => $redirectTab,
        ], admin_url('admin.php?page=' . self::ADMIN_PAGE_SLUG)));

        exit;
    }

    public function disconnect(): void
    {
        if (!$this->authorizeAction(self::NONCE_DISCONNECT)) {
            return;
        }

        $redirectTab = $this->requestedRedirectTab(self::DEFAULT_ADMIN_TAB);
        $store = $this->store();
        $connection = $store->get();

        if (!empty($connection['access_token'])) {
            try {
                $this->client()->disconnect((string)$connection['access_token']);
            } catch (IdxPluginClientException $exception) {
                // Local cleanup still runs to keep the UI state consistent.
            }
        }

        $this->statusResolver()->clearCache();
        $store->clear();

        $this->redirectWithNotice(
            'success',
            esc_html__('idxplugin connection has been disconnected.', 'myhome-core'),
            ['redirect_tab' => $redirectTab]
        );
    }

    public function markGatewaySupported(): void
    {
        if (!$this->authorizeAction(self::NONCE_GATEWAY_SUPPORTED)) {
            return;
        }

        $this->store()->markGatewaySupported();

        $this->redirectToAdminPage([
            'tab' => $this->requestedRedirectTab(self::DEFAULT_ADMIN_TAB),
        ]);
    }

    public function markGatewayUnsupported(): void
    {
        if (!$this->authorizeAction(self::NONCE_GATEWAY_UNSUPPORTED)) {
            return;
        }

        $store = $this->store();
        $store->markGatewayUnsupported();

        tdf_settings()->setShowIdxMlsIntegration(0);
        tdf_settings()->save();

        $this->redirectToAdminPage([
            'tab' => $this->requestedRedirectTab(self::DEFAULT_ADMIN_TAB),
        ]);
    }

    public function refreshStatus(): void
    {
        if (!$this->authorizeAction(self::NONCE_STATUS_REFRESH)) {
            return;
        }

        $redirectTab = $this->requestedRedirectTab('settings');
        $store = $this->store();
        $connection = $store->get();

        if (empty($connection['access_token'])) {
            $this->redirectWithNotice(
                'error',
                esc_html__('No active idxplugin token found. Connect the site first.', 'myhome-core'),
                ['redirect_tab' => $redirectTab]
            );
        }

        try {
            $status = $this->client()->fetchStatus((string)$connection['access_token']);
            $store->updateStatusSnapshot($status);
            $this->statusResolver()->cacheStatus($status);

            $this->redirectWithNotice(
                'success',
                esc_html__('idxplugin connection status refreshed.', 'myhome-core'),
                ['redirect_tab' => $redirectTab]
            );
        } catch (IdxPluginClientException $exception) {
            if (in_array($exception->getCode(), [401, 403], true)) {
                $this->statusResolver()->clearCache();
                $store->clear();

                $this->redirectWithNotice(
                    'error',
                    esc_html__('idxplugin token expired or was revoked. Please connect again.', 'myhome-core'),
                    ['redirect_tab' => $redirectTab]
                );
            }

            $this->redirectWithNotice(
                'error',
                $this->resolveErrorMessage($exception),
                ['redirect_tab' => $redirectTab]
            );
        }
    }

    public function syncDesignSettings(): void
    {
        if (!$this->authorizeAction(self::NONCE_DESIGN_SYNC)) {
            return;
        }

        $result = $this->performDesignSync();
        $extraQueryArgs = [
            'redirect_tab' => $this->requestedRedirectTab('settings'),
        ];

        if (!empty($result['reconnect_required'])) {
            $extraQueryArgs['idxplugin_reconnect_required'] = '1';
        }

        $this->redirectWithNotice(
            !empty($result['success']) ? 'success' : 'error',
            (string)$result['message'],
            $extraQueryArgs
        );
    }

    public function syncDesignSettingsJson(): void
    {
        if (!$this->authorizeJsonAction(self::NONCE_DESIGN_SYNC)) {
            return;
        }

        $result = $this->performDesignSync();
        wp_send_json($result);
    }

    public function syncWrapperSettings(): void
    {
        if (!$this->authorizeAction(self::NONCE_WRAPPER_SYNC)) {
            return;
        }

        $redirectTab = $this->requestedRedirectTab('settings');
        $extraQueryArgs = [
            'redirect_tab' => $redirectTab,
        ];

        $store = $this->store();
        $connection = $store->get();
        $accessToken = isset($connection['access_token']) ? trim((string)$connection['access_token']) : '';

        if ($accessToken === '') {
            $this->redirectWithNotice(
                'error',
                esc_html__('No active idxplugin token found. Connect the site first.', 'myhome-core'),
                $extraQueryArgs
            );
        }

        $layoutId = isset($_REQUEST['layout_id']) ? (int)sanitize_text_field(wp_unslash($_REQUEST['layout_id'])) : 0;
        if ($layoutId < 0) {
            $this->redirectWithNotice(
                'error',
                esc_html__('Selected layout is invalid.', 'myhome-core'),
                $extraQueryArgs
            );
        }

        $result = $this->performWrapperSync($accessToken, $layoutId, $store, true);

        if (empty($result['success'])) {
            $this->redirectWithNotice(
                'error',
                (string)$result['message'],
                $extraQueryArgs
            );
        }

        $this->redirectWithNotice(
            'success',
            esc_html__('Wrapper URL synced successfully.', 'myhome-core'),
            $extraQueryArgs
        );
    }

    public function clearWrapperCache(): void
    {
        if (!$this->authorizeAction(self::NONCE_WRAPPER_CLEAR_CACHE)) {
            return;
        }

        $redirectTab = $this->requestedRedirectTab('settings');
        $extraQueryArgs = [
            'redirect_tab' => $redirectTab,
        ];

        $store = $this->store();
        $connection = $store->get();
        $accessToken = isset($connection['access_token']) ? trim((string)$connection['access_token']) : '';

        if ($accessToken === '') {
            $this->redirectWithNotice(
                'error',
                esc_html__('No active idxplugin token found. Connect the site first.', 'myhome-core'),
                $extraQueryArgs
            );
        }

        $client = new IdxPluginClient();

        try {
            $client->clearWrapperCache($accessToken);
        } catch (IdxPluginClientException $exception) {
            $statusCode = $exception->getCode();

            if ($statusCode === 401 || $statusCode === 403) {
                $store->clear();

                $this->redirectWithNotice(
                    'error',
                    esc_html__('Session expired. Please reconnect the site.', 'myhome-core'),
                    $extraQueryArgs
                );
            }

            $this->redirectWithNotice(
                'error',
                $exception->getMessage() !== ''
                    ? $exception->getMessage()
                    : esc_html__('Failed to clear IDX Broker wrapper cache.', 'myhome-core'),
                $extraQueryArgs
            );
        }

        $this->redirectWithNotice(
            'success',
            esc_html__('IDX Broker wrapper cache cleared successfully.', 'myhome-core'),
            $extraQueryArgs
        );
    }

    public function syncManagedIdxTemplatesSettings(): void
    {
        if (!$this->authorizeAction(self::NONCE_MANAGED_IDX_TEMPLATES_SYNC)) {
            return;
        }

        $redirectTab = $this->requestedRedirectTab('settings');
        $extraQueryArgs = [
            'redirect_tab' => $redirectTab,
        ];

        $store = $this->store();
        $connection = $store->get();
        $accessToken = isset($connection['access_token']) ? trim((string)$connection['access_token']) : '';

        if ($accessToken === '') {
            $this->redirectWithNotice(
                'error',
                esc_html__('No active idxplugin token found. Connect the site first.', 'myhome-core'),
                $extraQueryArgs
            );
        }

        $usesManagedIdxTemplates = isset($_POST['uses_managed_idx_templates']);
        $result = $this->performManagedIdxTemplatesSync($accessToken, $usesManagedIdxTemplates, $store, true);

        if (empty($result['success'])) {
            if (!empty($result['reconnect_required'])) {
                $extraQueryArgs['idxplugin_reconnect_required'] = '1';
            }

            $this->redirectWithNotice(
                'error',
                (string)$result['message'],
                $extraQueryArgs
            );
        }

        $this->redirectWithNotice(
            'success',
            esc_html__('Managed IDX template styles updated.', 'myhome-core'),
            $extraQueryArgs
        );
    }

    public function deleteWidget(): void
    {
        if (!$this->authorizeAction(self::NONCE_WIDGET_DELETE)) {
            return;
        }

        $redirectTab = $this->requestedRedirectTab('widgets');
        $widgetsPage = $this->requestedWidgetsPage();
        $extraQueryArgs = [
            'redirect_tab' => $redirectTab,
            'widgets_page' => (string)$widgetsPage,
        ];

        $store = $this->store();
        $connection = $store->get();
        $accessToken = isset($connection['access_token']) ? trim((string)$connection['access_token']) : '';

        if ($accessToken === '') {
            $this->redirectWithNotice(
                'error',
                esc_html__('No active idxplugin token found. Connect the site first.', 'myhome-core'),
                $extraQueryArgs
            );
        }

        $widgetId = isset($_REQUEST['widget_id']) ? (int)sanitize_text_field(wp_unslash($_REQUEST['widget_id'])) : 0;
        if ($widgetId <= 0) {
            $this->redirectWithNotice(
                'error',
                esc_html__('Invalid widget identifier.', 'myhome-core'),
                $extraQueryArgs
            );
        }

        try {
            $this->client()->deleteWidget($accessToken, $widgetId);

            $this->redirectWithNotice(
                'success',
                esc_html__('Widget deleted successfully.', 'myhome-core'),
                $extraQueryArgs
            );
        } catch (IdxPluginClientException $exception) {
            if ($exception->getCode() === 401) {
                $store->clear();

                $this->redirectWithNotice(
                    'error',
                    esc_html__('idxplugin token expired. Please reconnect and try again.', 'myhome-core'),
                    $extraQueryArgs
                );
            }

            if ($exception->getCode() === 403) {
                $this->redirectWithNotice(
                    'error',
                    esc_html__('Reconnect idxplugin to grant permissions required for widget management.', 'myhome-core'),
                    $extraQueryArgs
                );
            }

            if ($exception->getCode() === 404) {
                $this->redirectWithNotice(
                    'error',
                    esc_html__('Widget not found in idxplugin. It may have already been deleted.', 'myhome-core'),
                    $extraQueryArgs
                );
            }

            $this->redirectWithNotice(
                'error',
                $this->resolveErrorMessage($exception),
                $extraQueryArgs
            );
        }
    }

    public function handleSettingsSaved(string $settingsType = ''): void
    {
        if ($settingsType !== SettingsServiceProvider::TYPE_ADVANCED) {
            return;
        }

        if (!tdf_settings()->showIdxMlsIntegrationPage()) {
            return;
        }

        $store = $this->store();
        if ($store->getGatewayState() !== IdxPluginConnectionStore::GATEWAY_STATE_UNSUPPORTED) {
            return;
        }

        $store->resetGatewayState();
    }

    private function authorizeAction(string $nonceAction): bool
    {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized', 'Unauthorized', [
                'response' => 403,
            ]);
        }

        $nonce = isset($_REQUEST['nonce']) ? sanitize_text_field(wp_unslash($_REQUEST['nonce'])) : '';

        if ($nonce === '' || !wp_verify_nonce($nonce, $nonceAction)) {
            $this->redirectWithNotice(
                'error',
                esc_html__('Security check failed. Refresh the page and try again.', 'myhome-core')
            );

            return false;
        }

        return true;
    }

    private function redirectWithNotice(string $type, string $message, array $extraQueryArgs = []): void
    {
        $redirectTab = self::DEFAULT_ADMIN_TAB;
        if (isset($extraQueryArgs['redirect_tab'])) {
            $redirectTab = $this->resolveAdminTab((string)$extraQueryArgs['redirect_tab']);
            unset($extraQueryArgs['redirect_tab']);
        }

        wp_safe_redirect(add_query_arg(array_merge([
            'tab' => $redirectTab,
            'idxplugin_notice_type' => $type,
            'idxplugin_notice' => $message,
        ], $extraQueryArgs), admin_url('admin.php?page=' . self::ADMIN_PAGE_SLUG)));

        exit;
    }

    private function redirectToAdminPage(array $queryArgs = []): void
    {
        wp_safe_redirect(add_query_arg($queryArgs, admin_url('admin.php?page=' . self::ADMIN_PAGE_SLUG)));

        exit;
    }

    private function requestedRedirectTab(string $fallback = self::DEFAULT_ADMIN_TAB): string
    {
        if (!isset($_REQUEST['redirect_tab'])) {
            return $this->resolveAdminTab($fallback);
        }

        $requestedTab = sanitize_key(sanitize_text_field(wp_unslash($_REQUEST['redirect_tab'])));
        if ($requestedTab === '') {
            return $this->resolveAdminTab($fallback);
        }

        return $this->resolveAdminTab($requestedTab);
    }

    private function requestedWidgetsPage(int $fallback = 1): int
    {
        if (!isset($_REQUEST['widgets_page'])) {
            return max(1, $fallback);
        }

        $requestedPage = (int)sanitize_text_field(wp_unslash($_REQUEST['widgets_page']));

        return $requestedPage > 0 ? $requestedPage : max(1, $fallback);
    }

    private function resolveAdminTab(string $tab): string
    {
        $safeTab = sanitize_key($tab);
        if (in_array($safeTab, self::ALLOWED_ADMIN_TABS, true)) {
            return $safeTab;
        }

        return self::DEFAULT_ADMIN_TAB;
    }

    private function authorizeJsonAction(string $nonceAction): bool
    {
        if (!current_user_can('manage_options')) {
            wp_send_json([
                'success' => false,
                'message' => esc_html__('Unauthorized', 'myhome-core'),
            ], 403);

            return false;
        }

        $nonce = isset($_REQUEST['nonce']) ? sanitize_text_field(wp_unslash($_REQUEST['nonce'])) : '';
        if ($nonce === '' || !wp_verify_nonce($nonce, $nonceAction)) {
            wp_send_json([
                'success' => false,
                'message' => esc_html__('Security check failed. Refresh the page and try again.', 'myhome-core'),
            ], 403);

            return false;
        }

        return true;
    }

    private function performDesignSync(): array
    {
        $store = $this->store();
        if (!$store->isConnected()) {
            return [
                'success' => false,
                'message' => esc_html__('Connect idxplugin before syncing design settings.', 'myhome-core'),
                'reconnect_required' => false,
            ];
        }

        $connection = $store->get();
        $accessToken = isset($connection['access_token']) ? (string)$connection['access_token'] : '';
        if ($accessToken === '') {
            return [
                'success' => false,
                'message' => esc_html__('No active idxplugin token found. Connect the site first.', 'myhome-core'),
                'reconnect_required' => false,
            ];
        }

        return $this->performDesignSyncWithAccessToken($accessToken, $store, true);
    }

    private function resolveErrorMessage(IdxPluginClientException $exception): string
    {
        if ($exception->getMessage() !== '') {
            return $exception->getMessage();
        }

        return esc_html__('Unable to communicate with idxplugin Console.', 'myhome-core');
    }

    private function buildDesignSyncPayload(): array
    {
        return (new DesignSettingsSyncPayloadBuilder())->build();
    }

    private function countSettingsLeafValues(array $settings): int
    {
        $count = 0;
        array_walk_recursive($settings, static function () use (&$count) {
            $count++;
        });

        return $count;
    }

    private function logDesignSyncPayloadBuilt(int $settingsCount): void
    {
        if (!defined('WP_DEBUG') || !WP_DEBUG) {
            return;
        }

        error_log(
            '[myhome][idxplugin] Built design sync payload with '
            . $settingsCount
            . ' mapped settings keys.'
        );
    }

    private function runPostConnectAutoSync(
        IdxPluginConnectionStore $store,
        string                   $accessToken,
        string                   $siteUrl
    ): void
    {
        $designSyncResult = $this->performDesignSyncWithAccessToken($accessToken, $store, false);
        if (empty($designSyncResult['success'])) {
            $this->logAutoSyncFailure('design_sync_failed', $siteUrl, $designSyncResult);
        }

        $wrapperManager = new IdxPluginWrapperManager();
        $wrapperSettings = $wrapperManager->get();
        $layoutId = isset($wrapperSettings['layout_id']) ? (int)$wrapperSettings['layout_id'] : 0;

        $wrapperSyncResult = $this->performWrapperSync($accessToken, $layoutId, $store, false);
        if (empty($wrapperSyncResult['success'])) {
            $this->logAutoSyncFailure('wrapper_sync_failed', $siteUrl, $wrapperSyncResult);
        }
    }

    private function performDesignSyncWithAccessToken(
        string                   $accessToken,
        IdxPluginConnectionStore $store,
        bool                     $clearStoreOnUnauthorized
    ): array
    {
        $payload = $this->buildDesignSyncPayload();
        $settings = isset($payload['settings']) && is_array($payload['settings']) ? $payload['settings'] : [];
        $settingsCount = $this->countSettingsLeafValues($settings);

        if ($settingsCount === 0) {
            return [
                'success' => false,
                'message' => esc_html__('No compatible MyHome design settings were found to sync.', 'myhome-core'),
                'reconnect_required' => false,
                'error_code' => null,
                'error_reason' => 'No compatible MyHome design settings were found to sync.',
            ];
        }

        $this->logDesignSyncPayloadBuilt($settingsCount);

        try {
            $this->client()->syncDesignSettings($accessToken, $payload);
            $store->markDesignSyncedNow();

            return [
                'success' => true,
                'message' => esc_html__('Design sync started. Changes in idxplugin can take a few minutes to become visible.', 'myhome-core'),
                'reconnect_required' => false,
                'error_code' => null,
                'error_reason' => '',
            ];
        } catch (IdxPluginClientException $exception) {
            if ($exception->getCode() === 403) {
                return [
                    'success' => false,
                    'message' => esc_html__('Reconnect idxplugin to grant permissions required for design sync.', 'myhome-core'),
                    'reconnect_required' => true,
                    'error_code' => 403,
                    'error_reason' => $this->resolveErrorMessage($exception),
                ];
            }

            if ($exception->getCode() === 401) {
                if ($clearStoreOnUnauthorized) {
                    $store->clear();
                }

                return [
                    'success' => false,
                    'message' => esc_html__('idxplugin token expired. Please reconnect and try again.', 'myhome-core'),
                    'reconnect_required' => true,
                    'error_code' => 401,
                    'error_reason' => $this->resolveErrorMessage($exception),
                ];
            }

            return [
                'success' => false,
                'message' => $this->resolveErrorMessage($exception),
                'reconnect_required' => false,
                'error_code' => (int)$exception->getCode(),
                'error_reason' => $this->resolveErrorMessage($exception),
            ];
        }
    }

    private function performWrapperSync(
        string                   $accessToken,
        int                      $layoutId,
        IdxPluginConnectionStore $store,
        bool                     $clearStoreOnUnauthorized
    ): array
    {
        if ($layoutId < 0) {
            return [
                'success' => false,
                'message' => esc_html__('Selected layout is invalid.', 'myhome-core'),
                'reconnect_required' => false,
                'error_code' => null,
                'error_reason' => 'Selected layout is invalid.',
            ];
        }

        $wrapperManager = new IdxPluginWrapperManager();

        try {
            $staged = $wrapperManager->prepareSyncPayload($layoutId);
        } catch (RuntimeException $exception) {
            return [
                'success' => false,
                'message' => $exception->getMessage(),
                'reconnect_required' => false,
                'error_code' => null,
                'error_reason' => $exception->getMessage(),
            ];
        }

        try {
            $this->client()->syncDynamicWrapperUrl($accessToken, (string)$staged['wrapper_url']);
        } catch (IdxPluginClientException $exception) {
            if ($exception->getCode() === 401) {
                if ($clearStoreOnUnauthorized) {
                    $store->clear();
                }

                return [
                    'success' => false,
                    'message' => esc_html__('idxplugin token expired. Please reconnect and try again.', 'myhome-core'),
                    'reconnect_required' => true,
                    'error_code' => 401,
                    'error_reason' => $this->resolveErrorMessage($exception),
                ];
            }

            if ($exception->getCode() === 403) {
                return [
                    'success' => false,
                    'message' => esc_html__('Reconnect idxplugin to grant permissions required for wrapper sync.', 'myhome-core'),
                    'reconnect_required' => true,
                    'error_code' => 403,
                    'error_reason' => $this->resolveErrorMessage($exception),
                ];
            }

            return [
                'success' => false,
                'message' => $this->resolveErrorMessage($exception),
                'reconnect_required' => false,
                'error_code' => (int)$exception->getCode(),
                'error_reason' => $this->resolveErrorMessage($exception),
            ];
        }

        try {
            $wrapperManager->commit($staged);
        } catch (RuntimeException $exception) {
            return [
                'success' => false,
                'message' => esc_html__('Wrapper URL synced in idxplugin, but local wrapper setup failed.', 'myhome-core'),
                'reconnect_required' => false,
                'error_code' => null,
                'error_reason' => $exception->getMessage(),
            ];
        }

        return [
            'success' => true,
            'message' => esc_html__('Wrapper URL synced successfully.', 'myhome-core'),
            'reconnect_required' => false,
            'error_code' => null,
            'error_reason' => '',
        ];
    }

    private function performManagedIdxTemplatesSync(
        string                   $accessToken,
        bool                     $usesManagedIdxTemplates,
        IdxPluginConnectionStore $store,
        bool                     $clearStoreOnUnauthorized
    ): array
    {
        try {
            $status = $this->client()->syncManagedIdxTemplates($accessToken, $usesManagedIdxTemplates);
            $store->updateStatusSnapshot($status);
            $this->statusResolver()->cacheStatus($status);

            return [
                'success' => true,
                'message' => esc_html__('Managed IDX template style refresh started. Changes should be visible shortly.', 'myhome-core'),
                'reconnect_required' => false,
                'error_code' => null,
                'error_reason' => '',
            ];
        } catch (IdxPluginClientException $exception) {
            if ($exception->getCode() === 401) {
                if ($clearStoreOnUnauthorized) {
                    $store->clear();
                }

                return [
                    'success' => false,
                    'message' => esc_html__('idxplugin token expired. Please reconnect and try again.', 'myhome-core'),
                    'reconnect_required' => true,
                    'error_code' => 401,
                    'error_reason' => $this->resolveErrorMessage($exception),
                ];
            }

            if ($exception->getCode() === 403) {
                return [
                    'success' => false,
                    'message' => esc_html__('Reconnect idxplugin to grant permissions required for managed template style sync.', 'myhome-core'),
                    'reconnect_required' => true,
                    'error_code' => 403,
                    'error_reason' => $this->resolveErrorMessage($exception),
                ];
            }

            return [
                'success' => false,
                'message' => $this->resolveErrorMessage($exception),
                'reconnect_required' => false,
                'error_code' => (int)$exception->getCode(),
                'error_reason' => $this->resolveErrorMessage($exception),
            ];
        }
    }

    private function logAutoSyncFailure(string $event, string $siteUrl, array $result): void
    {
        $context = [
            'event' => $event,
            'site_url' => rtrim(trim($siteUrl), '/'),
            'reason' => isset($result['error_reason']) && is_string($result['error_reason']) && $result['error_reason'] !== ''
                ? $result['error_reason']
                : (string)($result['message'] ?? 'Unknown error.'),
        ];

        $errorCode = $result['error_code'] ?? null;
        if (is_int($errorCode) && $errorCode > 0) {
            $context['http_code'] = $errorCode;
        }

        $encodedContext = wp_json_encode($context);
        if (!is_string($encodedContext) || $encodedContext === '') {
            $encodedContext = $event;
        }

        error_log('[myhome][idxplugin] ' . $encodedContext);
    }

    private function store(): IdxPluginConnectionStore
    {
        return new IdxPluginConnectionStore();
    }

    private function statusResolver(): IdxPluginStatusResolver
    {
        return new IdxPluginStatusResolver();
    }

    private function client(): IdxPluginClient
    {
        return new IdxPluginClient();
    }
}
