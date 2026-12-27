<?php

namespace Tangibledesign\MyHome\Integrations\IdxPlugin;

class IdxPluginClient
{
    public function getConsoleBaseUrl(): string
    {
        $defaultBaseUrl = 'https://dashboard.idxplugin.com';
        $baseUrl = apply_filters('myhome/idxplugin/console_base_url', $defaultBaseUrl);

        if (!is_string($baseUrl) || $baseUrl === '') {
            return $defaultBaseUrl;
        }

        return rtrim($baseUrl, '/');
    }

    public function buildAuthorizeUrl(string $state, string $siteUrl, string $redirectUri): string
    {
        return add_query_arg([
            'state' => $state,
            'site_url' => $siteUrl,
            'redirect_uri' => $redirectUri,
        ], $this->buildUrl('/integrations/myhome/authorize'));
    }

    public function exchangeCode(string $code, string $siteUrl, string $redirectUri): array
    {
        return $this->request(
            'POST',
            '/api/integrations/myhome/token',
            [
                'code' => $code,
                'site_url' => $siteUrl,
                'redirect_uri' => $redirectUri,
            ]
        );
    }

    public function fetchStatus(string $accessToken): array
    {
        return $this->request(
            'GET',
            '/api/integrations/myhome/status',
            [],
            $accessToken
        );
    }

    public function disconnect(string $accessToken): void
    {
        $this->request(
            'POST',
            '/api/integrations/myhome/disconnect',
            [],
            $accessToken
        );
    }

    public function fetchWidgets(string $accessToken, ?int $page = null, ?int $perPage = null): array
    {
        $path = '/api/integrations/myhome/widgets';
        $queryArgs = [];

        if ($page !== null && $page > 0) {
            $queryArgs['page'] = $page;
        }

        if ($perPage !== null && $perPage > 0) {
            $queryArgs['per_page'] = $perPage;
        }

        if (!empty($queryArgs)) {
            $path = add_query_arg($queryArgs, $path);
        }

        return $this->request(
            'GET',
            $path,
            [],
            $accessToken
        );
    }

    public function fetchTemplates(string $accessToken): array
    {
        return $this->request(
            'GET',
            '/api/integrations/myhome/templates',
            [],
            $accessToken
        );
    }

    public function deleteWidget(string $accessToken, int $widgetId): array
    {
        return $this->request(
            'DELETE',
            '/api/integrations/myhome/widgets/'.rawurlencode((string) $widgetId),
            [],
            $accessToken
        );
    }

    public function syncDesignSettings(string $accessToken, array $payload): array
    {
        return $this->request(
            'POST',
            '/api/integrations/myhome/design-settings/sync',
            $payload,
            $accessToken
        );
    }

    public function syncDynamicWrapperUrl(string $accessToken, string $wrapperUrl): array
    {
        return $this->request(
            'POST',
            '/api/integrations/myhome/dynamic-wrapper/sync',
            [
                'wrapper_url' => $wrapperUrl,
            ],
            $accessToken
        );
    }

    public function clearWrapperCache(string $accessToken): array
    {
        return $this->request(
            'POST',
            '/api/integrations/myhome/dynamic-wrapper/clear-cache',
            [],
            $accessToken
        );
    }

    public function syncManagedIdxTemplates(string $accessToken, bool $usesManagedIdxTemplates): array
    {
        return $this->request(
            'POST',
            '/api/integrations/myhome/managed-idx-templates/sync',
            [
                'uses_managed_idx_templates' => $usesManagedIdxTemplates,
            ],
            $accessToken
        );
    }

    private function buildUrl(string $path): string
    {
        return $this->getConsoleBaseUrl().'/'.ltrim($path, '/');
    }

    private function request(
        string $method,
        string $path,
        array $body = [],
        string $accessToken = ''
    ): array {
        $args = [
            'method' => $method,
            'timeout' => 15,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ];

        if ($accessToken !== '') {
            $args['headers']['Authorization'] = 'Bearer '.$accessToken;
        }

        if (!empty($body)) {
            $args['headers']['Content-Type'] = 'application/json';
            $args['body'] = wp_json_encode($body);
        }

        $response = wp_remote_request($this->buildUrl($path), $args);

        if (is_wp_error($response)) {
            throw new IdxPluginClientException($response->get_error_message());
        }

        $statusCode = (int) wp_remote_retrieve_response_code($response);
        $rawBody = wp_remote_retrieve_body($response);
        $responseBody = json_decode($rawBody, true);

        if (!is_array($responseBody)) {
            $responseBody = [];
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            $message = 'Console API request failed.';

            if (isset($responseBody['message']) && is_string($responseBody['message'])) {
                $message = $responseBody['message'];
            }

            throw new IdxPluginClientException($message, $statusCode);
        }

        return $responseBody;
    }
}
