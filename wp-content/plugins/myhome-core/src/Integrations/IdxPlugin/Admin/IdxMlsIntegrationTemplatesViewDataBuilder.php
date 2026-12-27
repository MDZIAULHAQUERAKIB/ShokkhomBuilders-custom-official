<?php

namespace Tangibledesign\MyHome\Integrations\IdxPlugin\Admin;

use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginClient;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginClientException;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginConnectionStore;

class IdxMlsIntegrationTemplatesViewDataBuilder
{
    private const DEFAULT_PAGE_TEMPLATES_URL = 'https://middleware.idxbroker.com/mgmt/pages';
    private const FRESHNESS_STATUS_FRESH = 'fresh';
    private const FRESHNESS_STATUS_STALE_CACHE = 'stale_cache';
    private const FRESHNESS_STATUS_SNAPSHOT_FALLBACK = 'snapshot_fallback';

    private IdxPluginClient $client;
    private IdxPluginConnectionStore $store;

    public function __construct(
        ?IdxPluginClient $client = null,
        ?IdxPluginConnectionStore $store = null
    ) {
        $this->client = $client ?? new IdxPluginClient();
        $this->store = $store ?? new IdxPluginConnectionStore();
    }

    public function build(): array
    {
        if (!$this->store->isConnected()) {
            return $this->emptyState('not_connected');
        }

        $connection = $this->store->get();
        $accessToken = isset($connection['access_token']) ? trim((string) $connection['access_token']) : '';

        if ($accessToken === '') {
            return $this->errorState(esc_html__('No active idxplugin token found. Connect the site first.', 'myhome-core'));
        }

        try {
            $payload = $this->client->fetchTemplates($accessToken);
        } catch (IdxPluginClientException $exception) {
            if (in_array($exception->getCode(), [401, 403], true)) {
                $this->store->clear();
            }

            return $this->errorState($this->resolveErrorMessage($exception));
        }

        $actions = isset($payload['actions']) && is_array($payload['actions'])
            ? $payload['actions']
            : [];
        $meta = isset($payload['meta']) && is_array($payload['meta'])
            ? $payload['meta']
            : [];
        $freshness = isset($meta['freshness']) && is_array($meta['freshness'])
            ? $meta['freshness']
            : [];

        $idxBrokerPageTemplatesUrl = $this->normalizeAbsoluteUrl($actions['idx_broker_page_templates_url'] ?? '');
        if ($idxBrokerPageTemplatesUrl === '') {
            $idxBrokerPageTemplatesUrl = self::DEFAULT_PAGE_TEMPLATES_URL;
        }

        $unlockTemplatesUrl = $this->normalizeAbsoluteUrl($actions['unlock_templates_url'] ?? '');
        $usesOurDevCode = !empty($meta['uses_our_dev_code']);
        $items = $this->normalizeTemplates($payload['templates'] ?? [], $unlockTemplatesUrl);
        $hasLockedItems = !empty(array_filter($items, static fn(array $item): bool => !empty($item['locked'])));
        $freshnessStatus = $this->normalizeFreshnessStatus($freshness['status'] ?? '');
        $freshnessWarning = $this->normalizeText($freshness['warning'] ?? '');
        $freshnessFetchedAt = $this->formatFetchedAt($freshness['fetched_at'] ?? '');

        if (empty($items)) {
            return [
                'state' => 'empty',
                'items' => [],
                'errorMessage' => '',
                'usesOurDevCode' => $usesOurDevCode,
                'hasLockedItems' => false,
                'idxBrokerPageTemplatesUrl' => $idxBrokerPageTemplatesUrl,
                'unlockTemplatesUrl' => $unlockTemplatesUrl,
                'freshnessStatus' => $freshnessStatus,
                'freshnessWarning' => $freshnessWarning,
                'freshnessFetchedAt' => $freshnessFetchedAt,
            ];
        }

        return [
            'state' => 'ready',
            'items' => $items,
            'errorMessage' => '',
            'usesOurDevCode' => $usesOurDevCode,
            'hasLockedItems' => $hasLockedItems,
            'idxBrokerPageTemplatesUrl' => $idxBrokerPageTemplatesUrl,
            'unlockTemplatesUrl' => $unlockTemplatesUrl,
            'freshnessStatus' => $freshnessStatus,
            'freshnessWarning' => $freshnessWarning,
            'freshnessFetchedAt' => $freshnessFetchedAt,
        ];
    }

    private function emptyState(string $state): array
    {
        return [
            'state' => $state,
            'items' => [],
            'errorMessage' => '',
            'usesOurDevCode' => false,
            'hasLockedItems' => false,
            'idxBrokerPageTemplatesUrl' => self::DEFAULT_PAGE_TEMPLATES_URL,
            'unlockTemplatesUrl' => '',
            'freshnessStatus' => self::FRESHNESS_STATUS_FRESH,
            'freshnessWarning' => '',
            'freshnessFetchedAt' => '',
        ];
    }

    private function errorState(string $message): array
    {
        $state = $this->emptyState('error');
        $state['errorMessage'] = $message;

        return $state;
    }

    private function normalizeTemplates(mixed $templates, string $fallbackUnlockUrl): array
    {
        if (!is_array($templates)) {
            return [];
        }

        $normalized = [];

        foreach ($templates as $template) {
            if (!is_array($template)) {
                continue;
            }

            $idxBrokerPage = isset($template['idx_broker_page']) ? trim((string) $template['idx_broker_page']) : '';
            $templateLabel = isset($template['template_label']) ? trim((string) $template['template_label']) : '';

            if ($idxBrokerPage === '' || $templateLabel === '') {
                continue;
            }

            $locked = !empty($template['locked']);
            $unlockUrl = $this->normalizeAbsoluteUrl($template['unlock_url'] ?? '');

            if ($locked && $unlockUrl === '' && $fallbackUnlockUrl !== '') {
                $unlockUrl = $fallbackUnlockUrl;
            }

            if (!$locked) {
                $unlockUrl = '';
            }

            $normalized[] = [
                'idxBrokerPage' => $idxBrokerPage,
                'systemLinkName' => isset($template['system_link_name']) ? trim((string) $template['system_link_name']) : '',
                'templateLabel' => $templateLabel,
                'requiresDevCode' => !empty($template['requires_dev_code']),
                'locked' => $locked,
                'demoUrl' => $this->normalizeAbsoluteUrl($template['demo_url'] ?? ''),
                'sitePreviewUrl' => $this->normalizeAbsoluteUrl($template['site_preview_url'] ?? ''),
                'unlockUrl' => $unlockUrl,
            ];
        }

        return $normalized;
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

    private function resolveErrorMessage(IdxPluginClientException $exception): string
    {
        if ($exception->getMessage() !== '') {
            return $exception->getMessage();
        }

        return esc_html__('Unable to communicate with idxplugin Console.', 'myhome-core');
    }

    private function normalizeFreshnessStatus(mixed $status): string
    {
        if (!is_string($status)) {
            return self::FRESHNESS_STATUS_SNAPSHOT_FALLBACK;
        }

        $normalized = trim($status);

        if (in_array($normalized, [
            self::FRESHNESS_STATUS_FRESH,
            self::FRESHNESS_STATUS_STALE_CACHE,
            self::FRESHNESS_STATUS_SNAPSHOT_FALLBACK,
        ], true)) {
            return $normalized;
        }

        return self::FRESHNESS_STATUS_SNAPSHOT_FALLBACK;
    }

    private function normalizeText(mixed $value): string
    {
        if (!is_scalar($value)) {
            return '';
        }

        return trim((string) $value);
    }

    private function formatFetchedAt(mixed $value): string
    {
        if (!is_scalar($value)) {
            return '';
        }

        $normalized = trim((string) $value);
        if ($normalized === '') {
            return '';
        }

        $timestamp = strtotime($normalized);
        if ($timestamp === false) {
            return '';
        }

        return wp_date(
            get_option('date_format').' '.get_option('time_format'),
            $timestamp
        );
    }
}
