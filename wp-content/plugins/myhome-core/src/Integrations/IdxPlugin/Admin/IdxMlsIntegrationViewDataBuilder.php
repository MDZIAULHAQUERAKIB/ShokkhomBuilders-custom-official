<?php

namespace Tangibledesign\MyHome\Integrations\IdxPlugin\Admin;

use Tangibledesign\Framework\Models\Template\LayoutTemplate;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginClient;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginConnectionStore;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginStatusResolver;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginWrapperManager;
use Tangibledesign\Framework\Models\Template\TemplateType\TemplateType;

class IdxMlsIntegrationViewDataBuilder
{
    private const DEFAULT_TAB = 'welcome';

    private const ALLOWED_TABS = [
        'welcome',
        'templates',
        'widgets',
        'settings',
        'support',
    ];

    private const CONNECT_START_ACTION = 'myhome/idxplugin/connect/start';
    private const STATUS_REFRESH_ACTION = 'myhome/idxplugin/status/refresh';
    private const DISCONNECT_ACTION = 'myhome/idxplugin/disconnect';
    private const DESIGN_SYNC_ACTION = 'myhome/idxplugin/design/sync';
    private const DESIGN_SYNC_JSON_ACTION = 'myhome/idxplugin/design/sync/json';
    private const WRAPPER_SYNC_ACTION = 'myhome/idxplugin/wrapper/sync';
    private const WRAPPER_CLEAR_CACHE_ACTION = 'myhome/idxplugin/wrapper/clear-cache';
    private const MANAGED_IDX_TEMPLATES_SYNC_ACTION = 'myhome/idxplugin/managed-idx-templates/sync';
    private const GATEWAY_SUPPORTED_ACTION = 'myhome/idxplugin/gateway/supported';
    private const GATEWAY_UNSUPPORTED_ACTION = 'myhome/idxplugin/gateway/unsupported';

    private const NONCE_CONNECT_START = 'myhome_idxplugin_connect_start';
    private const NONCE_STATUS_REFRESH = 'myhome_idxplugin_status_refresh';
    private const NONCE_DISCONNECT = 'myhome_idxplugin_disconnect';
    private const NONCE_DESIGN_SYNC = 'myhome_idxplugin_design_sync';
    private const NONCE_WRAPPER_SYNC = 'myhome_idxplugin_wrapper_sync';
    private const NONCE_WRAPPER_CLEAR_CACHE = 'myhome_idxplugin_wrapper_clear_cache';
    private const NONCE_MANAGED_IDX_TEMPLATES_SYNC = 'myhome_idxplugin_managed_idx_templates_sync';
    private const NONCE_GATEWAY_SUPPORTED = 'myhome_idxplugin_gateway_supported';
    private const NONCE_GATEWAY_UNSUPPORTED = 'myhome_idxplugin_gateway_unsupported';

    private const ADMIN_PAGE_SLUG = 'myhome_idx_mls_integration';
    private const SUPPORT_EMAIL = 'support@tangiblewp.com';
    private const IDX_BROKER_URL = 'https://idxbroker.com';
    private const IDX_PLUGIN_URL = 'https://idxplugin.com';
    private const DEMO_HOMEPAGE_URL = 'https://idx-demo1.tangiblewp.com/';
    private const DEMO_SEARCH_RESULTS_URL = 'https://idx-demo1-tangiblewp.idxbroker.com/idx/results/listings?srt=newest';
    private const DEMO_SINGLE_LISTING_URL = 'https://idx-demo1-tangiblewp.idxbroker.com/idx/details/listing/a000/M1345810/230-WATER-WY-Miami-Beach-FL-33141';
    private const DEMO_ADVANCED_SEARCH_URL = 'https://idx-demo1-tangiblewp.idxbroker.com/idx/search/advanced';
    private const GUIDE_LISTING_CARDS_URL = 'https://idxplugin.com/guides/idx-plugin-listing-cards';
    private const GUIDE_SEARCH_WIDGETS_URL = 'https://idxplugin.com/guides/idx-plugin-search-widgets';
    private const TRIAL_BANNER_STATE_NONE = 'none';
    private const TRIAL_BANNER_STATE_ACTIVE = 'trial_active';
    private const TRIAL_BANNER_STATE_WARNING = 'trial_warning';
    private const TRIAL_BANNER_STATE_ENDED = 'trial_ended';
    public function build(): array
    {
        $store = new IdxPluginConnectionStore();
        $statusSnapshot = (new IdxPluginStatusResolver(null, $store))->resolve();
        $connection = $store->get();
        $gatewayState = $store->getGatewayState();

        $integrationSnapshot = isset($statusSnapshot['integration']) && is_array($statusSnapshot['integration'])
            ? $statusSnapshot['integration']
            : [];

        $client = new IdxPluginClient();
        $consoleBaseUrl = $client->getConsoleBaseUrl();

        $integrationWebsiteUrl = is_string($integrationSnapshot['website_url'] ?? null)
            ? trim($integrationSnapshot['website_url'])
            : '';
        $welcomeConnected = $this->buildWelcomeConnected(
            $statusSnapshot,
            $integrationSnapshot,
            $integrationWebsiteUrl,
            $consoleBaseUrl
        );
        $templatesTab = (new IdxMlsIntegrationTemplatesViewDataBuilder($client, $store))->build();
        $widgetsTab = (new IdxMlsIntegrationWidgetsViewDataBuilder($client, $store))->build();
        $wrapperManager = new IdxPluginWrapperManager();
        $wrapperSettings = $wrapperManager->get();
        $defaultLayout = $this->resolveDefaultLayoutMeta();
        $usesManagedIdxTemplates = $this->resolveUsesManagedIdxTemplates($integrationSnapshot);
        $designSyncLastSyncedText = $this->buildDesignSyncLastSyncedText(
            isset($connection['design_synced_at']) ? (string) $connection['design_synced_at'] : ''
        );

        return [
            'tab' => $this->resolveTab(),
            'connected' => $store->isConnected(),
            'gatewayState' => $gatewayState,
            'showTransitionStep' => !$store->isConnected()
                && $gatewayState === IdxPluginConnectionStore::GATEWAY_STATE_UNKNOWN,
            'noticeMessage' => $this->readQueryText('idxplugin_notice', ''),
            'noticeType' => $this->resolveNoticeType(),
            'reconnectRequired' => $this->isReconnectRequired(),
            'adminPageUrl' => admin_url('admin.php?page='.self::ADMIN_PAGE_SLUG),
            'connectUrl' => $this->buildActionUrl(
                self::CONNECT_START_ACTION,
                self::NONCE_CONNECT_START,
                self::DEFAULT_TAB
            ),
            'refreshStatusUrl' => $this->buildActionUrl(
                self::STATUS_REFRESH_ACTION,
                self::NONCE_STATUS_REFRESH,
                'settings'
            ),
            'disconnectUrl' => $this->buildActionUrl(
                self::DISCONNECT_ACTION,
                self::NONCE_DISCONNECT,
                self::DEFAULT_TAB
            ),
            'syncDesignUrl' => $this->buildActionUrl(
                self::DESIGN_SYNC_ACTION,
                self::NONCE_DESIGN_SYNC,
                'settings'
            ),
            'syncDesignJsonUrl' => $this->buildActionUrl(
                self::DESIGN_SYNC_JSON_ACTION,
                self::NONCE_DESIGN_SYNC,
                'settings'
            ),
            'wrapperSyncUrl' => $this->buildActionUrl(
                self::WRAPPER_SYNC_ACTION,
                self::NONCE_WRAPPER_SYNC,
                'settings'
            ),
            'wrapperClearCacheUrl' => $this->buildActionUrl(
                self::WRAPPER_CLEAR_CACHE_ACTION,
                self::NONCE_WRAPPER_CLEAR_CACHE,
                'settings'
            ),
            'managedIdxTemplatesSyncUrl' => $this->buildActionUrl(
                self::MANAGED_IDX_TEMPLATES_SYNC_ACTION,
                self::NONCE_MANAGED_IDX_TEMPLATES_SYNC,
                'settings'
            ),
            'gatewayYesUrl' => $this->buildActionUrl(
                self::GATEWAY_SUPPORTED_ACTION,
                self::NONCE_GATEWAY_SUPPORTED,
                self::DEFAULT_TAB
            ),
            'gatewayNoUrl' => $this->buildActionUrl(
                self::GATEWAY_UNSUPPORTED_ACTION,
                self::NONCE_GATEWAY_UNSUPPORTED,
                self::DEFAULT_TAB
            ),
            'connection' => $connection,
            'statusSnapshot' => $statusSnapshot,
            'integrationSnapshot' => $integrationSnapshot,
            'consoleBaseUrl' => $consoleBaseUrl,
            'integrationWebsiteUrl' => $integrationWebsiteUrl,
            'welcomeConnected' => $welcomeConnected,
            'templatesTab' => $templatesTab,
            'widgetsTab' => $widgetsTab,
            'wrapperSettings' => $wrapperSettings,
            'layoutOptions' => $this->buildLayoutOptions(),
            'defaultLayoutId' => $defaultLayout['id'],
            'defaultLayoutName' => $defaultLayout['name'],
            'usesManagedIdxTemplates' => $usesManagedIdxTemplates,
            'managedIdxTemplatesAffectedPages' => $this->buildManagedIdxTemplatesAffectedPages(),
            'designSyncLastSyncedText' => $designSyncLastSyncedText,
            'detailValues' => [
                'accountEmail' => $this->displayValue($statusSnapshot['account_email'] ?? ''),
                'clientName' => $this->displayValue($integrationSnapshot['client_name'] ?? ''),
                'integrationWebsiteUrl' => $this->displayValue($integrationWebsiteUrl),
                'siteUrl' => $this->displayValue($connection['site_url'] ?? ''),
                'connectedAt' => $this->displayValue($connection['connected_at'] ?? ''),
                'statusCheckedAt' => $this->displayValue($connection['status_checked_at'] ?? ''),
                'consoleBaseUrl' => $this->displayValue($consoleBaseUrl),
            ],
            'supportEmail' => self::SUPPORT_EMAIL,
            'supportEmailUrl' => 'mailto:'.self::SUPPORT_EMAIL,
            'idxBrokerUrl' => self::IDX_BROKER_URL,
            'idxPluginUrl' => self::IDX_PLUGIN_URL,
            'gatewayIntroText' => esc_html__(
                'IDX / MLS Integration lets you display live property listings directly on your website. This optional module is powered by IDX Broker, which currently operates in:',
                'myhome-core'
            ),
            'gatewayQuestionText' => esc_html__('Are you in a supported region?', 'myhome-core'),
            'supportedRegions' => $this->supportedRegions(),
            'unsupportedState' => [
                'title' => esc_html__('Got it, thanks!', 'myhome-core'),
                'message' => esc_html__(
                    'MyHome will hide this page from your admin menu to keep things clean.',
                    'myhome-core'
                ),
                'hintPrefix' => esc_html__('You can re-enable it anytime in', 'myhome-core'),
                'hintPath' => esc_html__('MyHome Panel → Advanced', 'myhome-core'),
            ],
            'featureIcons' => $this->featureIcons(),
            'featureIconAllowedHtml' => $this->featureIconAllowedHtml(),
            'featureCards' => $this->featureCards(),
            'flowSteps' => $this->flowSteps(),
        ];
    }

    /**
     * @return array<int, array{id: int, name: string}>
     */
    private function buildLayoutOptions(): array
    {
        $layouts = tdf_query_templates(TemplateType::LAYOUT)
            ->orderByName()
            ->get()
            ->values();

        $options = [];

        foreach ($layouts as $layout) {
            if (!is_object($layout) || !method_exists($layout, 'getId') || !method_exists($layout, 'getName')) {
                continue;
            }

            $layoutId = (int) $layout->getId();
            $layoutName = trim((string) $layout->getName());

            if ($layoutId <= 0 || $layoutName === '') {
                continue;
            }

            $options[] = [
                'id' => $layoutId,
                'name' => $layoutName,
            ];
        }

        return $options;
    }

    /**
     * @return array{id: int, name: string}
     */
    private function resolveDefaultLayoutMeta(): array
    {
        $defaultLayout = tdf_app('default_layout');
        if (!$defaultLayout instanceof LayoutTemplate) {
            return [
                'id' => 0,
                'name' => '',
            ];
        }

        return [
            'id' => (int) $defaultLayout->getId(),
            'name' => trim((string) $defaultLayout->getName()),
        ];
    }

    private function resolveTab(): string
    {
        $requestedTab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : self::DEFAULT_TAB;
        if (in_array($requestedTab, self::ALLOWED_TABS, true)) {
            return $requestedTab;
        }

        return self::DEFAULT_TAB;
    }

    private function resolveNoticeType(): string
    {
        $noticeType = $this->readQueryText('idxplugin_notice_type', 'success');

        return $noticeType === 'error' ? 'error' : 'success';
    }

    private function isReconnectRequired(): bool
    {
        return (int) $this->readQueryText('idxplugin_reconnect_required', '0') === 1;
    }

    private function readQueryText(string $key, string $default): string
    {
        if (!isset($_GET[$key])) {
            return $default;
        }

        return sanitize_text_field(wp_unslash($_GET[$key]));
    }

    private function buildActionUrl(string $action, string $nonceAction, string $redirectTab): string
    {
        return add_query_arg([
            'nonce' => wp_create_nonce($nonceAction),
            'redirect_tab' => $redirectTab,
        ], tdf_action_url($action));
    }

    private function displayValue(mixed $value): string
    {
        if (!is_scalar($value)) {
            return '-';
        }

        $normalized = trim((string) $value);
        if ($normalized === '') {
            return '-';
        }

        return $normalized;
    }

    private function buildDesignSyncLastSyncedText(string $syncedAt): string
    {
        $timestamp = strtotime($syncedAt);
        if ($timestamp === false || $timestamp <= 0) {
            return (string) __('Not synced yet', 'myhome-core');
        }

        $now = current_time('timestamp', true);
        if (!is_int($now)) {
            $now = time();
        }

        if ($timestamp > $now) {
            $timestamp = $now;
        }

        return sprintf(
            /* translators: %s: human readable time difference */
            __('Last synced: %s ago', 'myhome-core'),
            human_time_diff($timestamp, $now)
        );
    }

    private function resolveUsesManagedIdxTemplates(array $integrationSnapshot): bool
    {
        if (!array_key_exists('uses_managed_idx_templates', $integrationSnapshot)) {
            return true;
        }

        return !empty($integrationSnapshot['uses_managed_idx_templates']);
    }

    /**
     * @return array<int, array{label: string, template: string}>
     */
    private function buildManagedIdxTemplatesAffectedPages(): array
    {
        return [
            [
                'label' => 'Mortgage Calculator',
                'template' => 'precisionListingsMortgage',
            ],
            [
                'label' => 'Contact',
                'template' => 'precisionListingsContact',
            ],
            [
                'label' => 'Home Valuation',
                'template' => 'precisionListingsContact',
            ],
            [
                'label' => 'More Info',
                'template' => 'precisionListingsContact',
            ],
            [
                'label' => 'Schedule Showing',
                'template' => 'precisionListingsContact',
            ],
            [
                'label' => 'My Account',
                'template' => 'My Listings Manager',
            ],
            [
                'label' => 'User Login',
                'template' => 'Mobile Responsive Login',
            ],
            [
                'label' => 'User Signup',
                'template' => 'Mobile Responsive Signup',
            ],
        ];
    }

    private function buildWelcomeConnected(
        array $statusSnapshot,
        array $integrationSnapshot,
        string $integrationWebsiteUrl,
        string $consoleBaseUrl
    ): array {
        $welcome = isset($statusSnapshot['welcome']) && is_array($statusSnapshot['welcome'])
            ? $statusSnapshot['welcome']
            : [];
        $idxBroker = isset($welcome['idx_broker']) && is_array($welcome['idx_broker'])
            ? $welcome['idx_broker']
            : [];
        $idxPlugin = isset($welcome['idx_plugin']) && is_array($welcome['idx_plugin'])
            ? $welcome['idx_plugin']
            : [];
        $trialBanner = isset($welcome['trial_banner']) && is_array($welcome['trial_banner'])
            ? $welcome['trial_banner']
            : [];
        $trialBannerState = $this->resolveTrialBannerState($trialBanner['state'] ?? '');
        $trialBannerDaysRemaining = $this->normalizeNullableInt($trialBanner['days_remaining'] ?? null);
        $trialBannerDaysTotal = $this->normalizeNullableInt($trialBanner['days_total'] ?? null);
        $trialBannerProgressPercent = $this->resolveTrialBannerProgressPercent(
            $trialBannerState,
            $trialBannerDaysRemaining,
            $trialBannerDaysTotal
        );
        $trialBannerMessage = $this->normalizeText($trialBanner['message'] ?? '');
        $trialBannerDescription = $this->normalizeText($trialBanner['description'] ?? '');
        $trialBannerCtaLabel = $this->normalizeText($trialBanner['cta_label'] ?? '');
        $trialBannerCtaUrl = $this->buildConsoleUrl($consoleBaseUrl, $trialBanner['cta_path'] ?? '');
        $idxPluginPlanName = $this->normalizePlanNameCasing($this->displayValue($idxPlugin['plan_name'] ?? ''));
        $idxPluginPortalUrl = $this->buildConsoleUrl($consoleBaseUrl, $idxPlugin['portal_path'] ?? '');
        $idxBrokerClientName = $this->displayValue($integrationSnapshot['client_name'] ?? '');
        $idxBrokerUserAccountEmail = $this->resolveWelcomeAccountEmail($idxBroker);
        $idxPluginUserAccountEmail = $this->resolveWelcomeAccountEmail($idxPlugin);
        $statusBanner = $this->buildStatusBanner(
            $trialBannerState,
            $trialBannerProgressPercent,
            $trialBannerMessage,
            $trialBannerDescription,
            $trialBannerCtaLabel,
            $trialBannerCtaUrl
        );

        return [
            'accountEmail' => $this->displayValue($statusSnapshot['account_email'] ?? ''),
            'clientName' => $this->displayValue($integrationSnapshot['client_name'] ?? ''),
            'idxBrokerClientName' => $idxBrokerClientName,
            'idxBrokerUserAccountEmail' => $idxBrokerUserAccountEmail,
            'idxPluginUserAccountEmail' => $idxPluginUserAccountEmail,
            'integrationWebsiteUrl' => $integrationWebsiteUrl,
            'idxBrokerPlanName' => $this->normalizePlanNameCasing($this->displayValue($idxBroker['plan_name'] ?? '')),
            'idxBrokerDashboardUrl' => $this->normalizeAbsoluteUrl($idxBroker['dashboard_url'] ?? ''),
            'idxBrokerUpgradeUrl' => $this->normalizeAbsoluteUrl($idxBroker['upgrade_url'] ?? ''),
            'idxPluginPlanName' => $idxPluginPlanName,
            'idxPluginPortalUrl' => $idxPluginPortalUrl,
            'trialBanner' => [
                'state' => $trialBannerState,
                'daysRemaining' => $trialBannerDaysRemaining,
                'daysTotal' => $trialBannerDaysTotal,
                'progressPercent' => $trialBannerProgressPercent,
                'message' => $trialBannerMessage,
                'description' => $trialBannerDescription,
                'ctaLabel' => $trialBannerCtaLabel,
                'ctaUrl' => $trialBannerCtaUrl,
            ],
            'statusBanner' => $statusBanner,
        ];
    }

    private function resolveTrialBannerState(mixed $state): string
    {
        if (!is_string($state)) {
            return self::TRIAL_BANNER_STATE_NONE;
        }

        $normalized = trim($state);
        if (in_array($normalized, [
            self::TRIAL_BANNER_STATE_NONE,
            self::TRIAL_BANNER_STATE_ACTIVE,
            self::TRIAL_BANNER_STATE_WARNING,
            self::TRIAL_BANNER_STATE_ENDED,
        ], true)) {
            return $normalized;
        }

        return self::TRIAL_BANNER_STATE_NONE;
    }

    private function normalizeAbsoluteUrl(mixed $url): string
    {
        if (!is_string($url)) {
            return '';
        }

        $normalized = trim($url);
        if ($normalized === '' || !preg_match('#^https?://#i', $normalized)) {
            return '';
        }

        return $normalized;
    }

    private function buildConsoleUrl(string $consoleBaseUrl, mixed $pathOrUrl): string
    {
        if (!is_string($pathOrUrl)) {
            return '';
        }

        $normalized = trim($pathOrUrl);
        if ($normalized === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $normalized)) {
            return $normalized;
        }

        return rtrim($consoleBaseUrl, '/').'/'.ltrim($normalized, '/');
    }

    private function normalizeText(mixed $value): string
    {
        if (!is_string($value)) {
            return '';
        }

        return trim($value);
    }

    private function normalizeNullableInt(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value >= 0 ? $value : null;
        }

        if (is_string($value)) {
            $normalized = trim($value);
            if ($normalized === '' || !preg_match('/^\d+$/', $normalized)) {
                return null;
            }

            return (int) $normalized;
        }

        return null;
    }

    private function resolveTrialBannerProgressPercent(
        string $trialBannerState,
        ?int $daysRemaining,
        ?int $daysTotal
    ): ?float {
        if ($trialBannerState === self::TRIAL_BANNER_STATE_ENDED) {
            return 100.0;
        }

        if ($daysRemaining === null || $daysTotal === null || $daysTotal <= 0) {
            return null;
        }

        $progress = round(($daysRemaining / $daysTotal) * 100, 1);

        return (float) max(0.0, min(100.0, $progress));
    }

    private function buildStatusBanner(
        string $trialBannerState,
        ?float $trialBannerProgressPercent,
        string $trialBannerMessage,
        string $trialBannerDescription,
        string $trialBannerCtaLabel,
        string $trialBannerCtaUrl
    ): array {
        if (in_array($trialBannerState, [
            self::TRIAL_BANNER_STATE_ACTIVE,
            self::TRIAL_BANNER_STATE_WARNING,
            self::TRIAL_BANNER_STATE_ENDED,
        ], true)) {
            return [
                'variant' => $trialBannerState,
                'progressPercent' => $trialBannerProgressPercent,
                'message' => $trialBannerMessage,
                'description' => $trialBannerDescription,
                'ctaLabel' => $trialBannerCtaLabel,
                'ctaUrl' => $trialBannerCtaUrl,
            ];
        }

        return [
            'variant' => self::TRIAL_BANNER_STATE_NONE,
            'progressPercent' => null,
            'message' => '',
            'description' => '',
            'ctaLabel' => '',
            'ctaUrl' => '',
        ];
    }

    private function resolveWelcomeAccountEmail(array $source): string
    {
        foreach ([
            'user_account_email',
            'account_email',
            'user_email',
            'email',
        ] as $key) {
            if (!array_key_exists($key, $source)) {
                continue;
            }

            $value = $this->displayValue($source[$key]);
            if ($value !== '-') {
                return $value;
            }
        }

        return '-';
    }

    private function normalizePlanNameCasing(string $planName): string
    {
        $normalizedPlanName = preg_replace('/\bidx\b/i', 'IDX', $planName);

        return is_string($normalizedPlanName) ? $normalizedPlanName : $planName;
    }

    private function supportedRegions(): array
    {
        return [
            [
                'flag' => '🇺🇸',
                'label' => esc_html__('United States', 'myhome-core'),
            ],
            [
                'flag' => '🇨🇦',
                'label' => esc_html__('Canada', 'myhome-core'),
            ],
            [
                'flag' => '🇲🇽',
                'label' => esc_html__('Mexico', 'myhome-core'),
            ],
            [
                'flag' => '🇯🇲',
                'label' => esc_html__('Jamaica', 'myhome-core'),
            ],
            [
                'flag' => '🇧🇸',
                'label' => esc_html__('Bahamas', 'myhome-core'),
            ],
        ];
    }

    private function featureIcons(): array
    {
        return [
            'idx-broker-pages' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M9 21V9"></path></svg>',
            'search-widgets' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="8"></circle><path d="M21 21l-4.35-4.35"></path></svg>',
            'listing-cards' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><rect x="2" y="3" width="6" height="8" rx="1"></rect><rect x="9" y="3" width="6" height="8" rx="1"></rect><rect x="16" y="3" width="6" height="8" rx="1"></rect><path d="M2 14h20"></path><path d="M5 17h3M10 17h3M17 17h3"></path></svg>',
            'auto-updating' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M23 4v6h-6"></path><path d="M1 20v-6h6"></path><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>',
            'lead-capture' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            'inherits-brand' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path></svg>',
        ];
    }

    private function featureIconAllowedHtml(): array
    {
        return [
            'svg' => [
                'viewbox' => true,
                'fill' => true,
                'stroke' => true,
                'stroke-width' => true,
                'aria-hidden' => true,
                'focusable' => true,
            ],
            'rect' => [
                'x' => true,
                'y' => true,
                'width' => true,
                'height' => true,
                'rx' => true,
            ],
            'path' => [
                'd' => true,
            ],
            'circle' => [
                'cx' => true,
                'cy' => true,
                'r' => true,
            ],
        ];
    }

    private function featureCards(): array
    {
        return [
            [
                'icon' => 'idx-broker-pages',
                'icon_variant' => 'blue',
                'title' => esc_html__('IDX Broker pages', 'myhome-core'),
                'description' => esc_html__('Dedicated pages for browsing search results, viewing single listings, and running advanced searches. Hosted by IDX Broker, styled by IDX Plugin to match your MyHome design.', 'myhome-core'),
                'links_label' => esc_html__('Live Examples', 'myhome-core'),
                'links' => [
                    [
                        'label' => esc_html__('Homepage ↗', 'myhome-core'),
                        'url' => self::DEMO_HOMEPAGE_URL,
                    ],
                    [
                        'label' => esc_html__('Search Results ↗', 'myhome-core'),
                        'url' => self::DEMO_SEARCH_RESULTS_URL,
                    ],
                    [
                        'label' => esc_html__('Single Listing Page ↗', 'myhome-core'),
                        'url' => self::DEMO_SINGLE_LISTING_URL,
                    ],
                    [
                        'label' => esc_html__('Advanced Search ↗', 'myhome-core'),
                        'url' => self::DEMO_ADVANCED_SEARCH_URL,
                    ],
                ],
                'meta' => [],
            ],
            [
                'icon' => 'search-widgets',
                'icon_variant' => 'blue',
                'title' => esc_html__('IDX Plugin Search Widgets', 'myhome-core'),
                'description' => esc_html__('Modern, user-friendly search forms that let visitors find properties fast. Choose from multiple layouts for hero sections, sidebars, and landing pages, or build your own from scratch, all styled to match MyHome.', 'myhome-core'),
                'links_label' => '',
                'links' => [
                    [
                        'label' => esc_html__('Learn More ↗', 'myhome-core'),
                        'url' => self::GUIDE_SEARCH_WIDGETS_URL,
                    ],
                ],
                'meta' => [],
            ],
            [
                'icon' => 'listing-cards',
                'icon_variant' => 'blue',
                'title' => esc_html__('Listing cards for any page', 'myhome-core'),
                'description' => esc_html__('Display property cards filtered by location, price range, or property type anywhere on your site. Highlight featured listings on your homepage, build local area pages, or add MLS listings to any page. Cards stay up to date as listings change.', 'myhome-core'),
                'links_label' => '',
                'links' => [
                    [
                        'label' => esc_html__('Learn More ↗', 'myhome-core'),
                        'url' => self::GUIDE_LISTING_CARDS_URL,
                    ],
                ],
                'meta' => [],
            ],
            [
                'icon' => 'auto-updating',
                'icon_variant' => 'blue',
                'title' => esc_html__('Auto-updating listings', 'myhome-core'),
                'description' => esc_html__('Listings sync with MLS every few hours with no manual work. New properties appear, sold ones disappear, and price changes reflect on your site. Set it once and forget it.', 'myhome-core'),
                'links_label' => '',
                'links' => [],
                'meta' => [
                    [
                        'label' => esc_html__('Fully automatic', 'myhome-core'),
                        'variant' => 'green',
                    ],
                ],
            ],
            [
                'icon' => 'lead-capture',
                'icon_variant' => 'blue',
                'title' => esc_html__('Built-in lead capture', 'myhome-core'),
                'description' => esc_html__('Visitors register, save searches, favorite listings, and request showings. You get their name, email, phone number, and browsing activity, all managed through your IDX Broker account panel.', 'myhome-core'),
                'links_label' => '',
                'links' => [],
                'meta' => [],
            ],
            [
                'icon' => 'inherits-brand',
                'icon_variant' => 'green',
                'title' => esc_html__('Your brand, reflected across IDX pages and widgets', 'myhome-core'),
                'description' => esc_html__('IDX pages and widgets use your MyHome colors, fonts, and styles out of the box. Change your primary color or swap a font in MyHome, and sync it all to your IDX pages with one click.', 'myhome-core'),
                'links_label' => '',
                'links' => [],
                'meta' => [],
            ],
        ];
    }

    private function flowSteps(): array
    {
        return [
            [
                'step' => '1',
                'title' => esc_html__('Your MLS', 'myhome-core'),
                'items' => [
                    esc_html__('Listings data', 'myhome-core'),
                    esc_html__('Photos & media', 'myhome-core'),
                    esc_html__('Prices & status', 'myhome-core'),
                ],
                'accent_color' => '#6B7280',
                'border_color' => '#D1D5DB',
                'background_color' => '#F9FAFB',
            ],
            [
                'step' => '2',
                'title' => esc_html__('IDX Broker', 'myhome-core'),
                'items' => [
                    esc_html__('Displays MLS data', 'myhome-core'),
                    esc_html__('Hosts IDX pages', 'myhome-core'),
                    esc_html__('Lead capture system', 'myhome-core'),
                ],
                'accent_color' => '#2563EB',
                'border_color' => '#BFDBFE',
                'background_color' => '#EFF6FF',
            ],
            [
                'step' => '3',
                'title' => esc_html__('IDX Plugin', 'myhome-core'),
                'items' => [
                    esc_html__('Additional search widgets', 'myhome-core'),
                    esc_html__('Additional IDX templates', 'myhome-core'),
                    esc_html__('Extended design options', 'myhome-core'),
                ],
                'accent_color' => '#16A34A',
                'border_color' => '#86EFAC',
                'background_color' => '#F0FDF4',
            ],
            [
                'step' => '4',
                'title' => esc_html__('Your Site', 'myhome-core'),
                'items' => [
                    esc_html__('Up-to-date MLS listings', 'myhome-core'),
                    esc_html__('IDX matching your brand', 'myhome-core'),
                    esc_html__('Leads stay yours', 'myhome-core'),
                ],
                'accent_color' => '#7C3AED',
                'border_color' => '#C4B5FD',
                'background_color' => '#F5F3FF',
            ],
        ];
    }
}
