<?php

namespace Tangibledesign\MyHome\Integrations\IdxPlugin;

class IdxPluginConnectionStore
{
    public const OPTION_KEY = 'myhome_idxplugin_connection';
    public const GATEWAY_STATE_UNKNOWN = 'unknown';
    public const GATEWAY_STATE_SUPPORTED = 'supported';
    public const GATEWAY_STATE_UNSUPPORTED = 'unsupported';

    public function get(): array
    {
        $connection = get_option(self::OPTION_KEY, []);

        if (!is_array($connection)) {
            $connection = [];
        }

        $connection = array_merge($this->defaults(), $connection);
        $connection['connected'] = !empty($connection['connected']);

        if (!is_array($connection['status_snapshot'])) {
            $connection['status_snapshot'] = [];
        }

        if (!in_array($connection['gateway_state'], [
            self::GATEWAY_STATE_UNKNOWN,
            self::GATEWAY_STATE_SUPPORTED,
            self::GATEWAY_STATE_UNSUPPORTED,
        ], true)) {
            $connection['gateway_state'] = self::GATEWAY_STATE_UNKNOWN;
        }

        return $connection;
    }

    public function isConnected(): bool
    {
        $connection = $this->get();

        return $connection['connected'] && !empty($connection['access_token']);
    }

    public function saveConnected(
        string $consoleBaseUrl,
        string $siteUrl,
        string $accessToken,
        array $statusSnapshot
    ): void {
        update_option(self::OPTION_KEY, [
            'connected' => true,
            'console_base_url' => $this->normalizeUrl($consoleBaseUrl),
            'site_url' => $this->normalizeUrl($siteUrl),
            'access_token' => $accessToken,
            'connected_at' => gmdate('c'),
            'status_snapshot' => $statusSnapshot,
            'status_checked_at' => gmdate('c'),
            'gateway_state' => self::GATEWAY_STATE_UNKNOWN,
        ], false);
    }

    public function updateStatusSnapshot(array $statusSnapshot): void
    {
        $connection = $this->get();

        if (array_key_exists('connected', $statusSnapshot)) {
            $connection['connected'] = !empty($statusSnapshot['connected']);
        }

        if (!empty($statusSnapshot['site_url']) && is_string($statusSnapshot['site_url'])) {
            $connection['site_url'] = $this->normalizeUrl($statusSnapshot['site_url']);
        }

        $connection['status_snapshot'] = $statusSnapshot;
        $connection['status_checked_at'] = gmdate('c');

        update_option(self::OPTION_KEY, $connection, false);
    }

    public function markDesignSyncedNow(): void
    {
        $connection = $this->get();
        $connection['design_synced_at'] = gmdate('c');

        update_option(self::OPTION_KEY, $connection, false);
    }

    public function getGatewayState(): string
    {
        $connection = $this->get();

        return $connection['gateway_state'];
    }

    public function setGatewayState(string $gatewayState): void
    {
        if (!in_array($gatewayState, [
            self::GATEWAY_STATE_UNKNOWN,
            self::GATEWAY_STATE_SUPPORTED,
            self::GATEWAY_STATE_UNSUPPORTED,
        ], true)) {
            return;
        }

        $connection = $this->get();
        $connection['gateway_state'] = $gatewayState;

        update_option(self::OPTION_KEY, $connection, false);
    }

    public function markGatewaySupported(): void
    {
        $this->setGatewayState(self::GATEWAY_STATE_SUPPORTED);
    }

    public function markGatewayUnsupported(): void
    {
        $this->setGatewayState(self::GATEWAY_STATE_UNSUPPORTED);
    }

    public function resetGatewayState(): void
    {
        $this->setGatewayState(self::GATEWAY_STATE_UNKNOWN);
    }

    public function clear(): void
    {
        delete_option(self::OPTION_KEY);
    }

    private function defaults(): array
    {
        return [
            'connected' => false,
            'console_base_url' => '',
            'site_url' => '',
            'access_token' => '',
            'connected_at' => '',
            'status_snapshot' => [],
            'status_checked_at' => '',
            'design_synced_at' => '',
            'gateway_state' => self::GATEWAY_STATE_UNKNOWN,
        ];
    }

    private function normalizeUrl(string $url): string
    {
        return rtrim(trim($url), '/');
    }
}
