<?php

namespace Tangibledesign\MyHome\Integrations\IdxPlugin;

class IdxPluginStatusResolver
{
    private const TRANSIENT_KEY = 'myhome_idxplugin_status_runtime';
    private const CACHE_TTL = 60;

    private IdxPluginClient $client;
    private IdxPluginConnectionStore $store;

    public function __construct(
        ?IdxPluginClient $client = null,
        ?IdxPluginConnectionStore $store = null
    ) {
        $this->client = $client ?? new IdxPluginClient();
        $this->store = $store ?? new IdxPluginConnectionStore();
    }

    public function resolve(): array
    {
        $connection = $this->store->get();
        $snapshot = isset($connection['status_snapshot']) && is_array($connection['status_snapshot'])
            ? $connection['status_snapshot']
            : [];

        if (!$this->store->isConnected()) {
            return $snapshot;
        }

        $accessToken = isset($connection['access_token']) ? trim((string) $connection['access_token']) : '';
        if ($accessToken === '') {
            return $snapshot;
        }

        $cachedStatus = get_transient(self::TRANSIENT_KEY);
        if (is_array($cachedStatus)) {
            return $cachedStatus;
        }

        try {
            $status = $this->client->fetchStatus($accessToken);
            $this->store->updateStatusSnapshot($status);
            $this->cacheStatus($status);

            return $status;
        } catch (IdxPluginClientException $exception) {
            if (in_array($exception->getCode(), [401, 403], true)) {
                $this->clearCache();
                $this->store->clear();

                return $this->disconnectedSnapshot();
            }

            return $snapshot;
        }
    }

    public function cacheStatus(array $status): void
    {
        set_transient(self::TRANSIENT_KEY, $status, self::CACHE_TTL);
    }

    public function clearCache(): void
    {
        delete_transient(self::TRANSIENT_KEY);
    }

    private function disconnectedSnapshot(): array
    {
        return [
            'connected' => false,
            'site_url' => null,
            'account_email' => null,
            'integration' => [],
            'welcome' => [],
        ];
    }
}
