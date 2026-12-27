<?php

namespace Tangibledesign\MyHome\Integrations\TangibleWp;

class TangibleWpClient
{
    public const DEFAULT_APP_URL = 'https://app.tangiblewp.com';
    public const PRODUCT_SLUG = 'myhome';

    /**
     * @var TangibleWpConnectionStore
     */
    private $store;

    public function __construct(TangibleWpConnectionStore $store)
    {
        $this->store = $store;
    }

    public function connectUrl(
        string $state,
        string $callbackUrl,
        ?string $updaterVersion = null,
        string $activationContext = 'general'
    ): string
    {
        return add_query_arg(
            [
                'domain' => site_url(),
                'callback_url' => $callbackUrl,
                'state' => $state,
                'activation_context' => $activationContext,
                ...$this->context($updaterVersion),
            ],
            $this->store->appUrl().'/connect/themes/'.self::PRODUCT_SLUG
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function exchangeCode(string $code, string $state): array
    {
        $response = wp_remote_post($this->store->appUrl().'/api/v1/theme-connections/exchange', [
            'headers' => [
                'Accept' => 'application/json',
            ],
            'body' => [
                'code' => $code,
                'state' => $state,
                'domain' => site_url(),
            ],
            'timeout' => 20,
        ]);

        if ($response instanceof \WP_Error) {
            throw new TangibleWpClientException($response->get_error_message());
        }

        if ((int)wp_remote_retrieve_response_code($response) !== 200) {
            throw new TangibleWpClientException('TangibleWP connection exchange failed.');
        }

        $payload = json_decode(wp_remote_retrieve_body($response), true);

        if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
            throw new TangibleWpClientException('TangibleWP connection exchange returned an invalid response.');
        }

        return $payload['data'];
    }

    /**
     * @return array<string, mixed>
     */
    public function updateManifest(?string $updaterVersion = null): array
    {
        $response = $this->authorizedGet(add_query_arg(
            $this->context($updaterVersion),
            $this->store->appUrl().'/api/v1/products/'.self::PRODUCT_SLUG.'/updates'
        ));

        $payload = json_decode(wp_remote_retrieve_body($response), true);

        if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
            throw new TangibleWpClientException('TangibleWP update manifest returned an invalid response.');
        }

        return $payload['data'];
    }

    /**
     * @return array<string, mixed>
     */
    public function licenseDetails(): array
    {
        $response = $this->authorizedGet(add_query_arg(
            ['domain' => site_url()],
            $this->store->appUrl().'/api/v1/products/'.self::PRODUCT_SLUG.'/license'
        ));

        $payload = json_decode(wp_remote_retrieve_body($response), true);

        if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
            throw new TangibleWpClientException('TangibleWP license details returned an invalid response.');
        }

        return $payload['data'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function demoImports(): array
    {
        $response = $this->authorizedGet(add_query_arg(
            $this->demoContext(),
            $this->store->appUrl().'/api/v1/products/'.self::PRODUCT_SLUG.'/demo-imports'
        ));

        $payload = json_decode(wp_remote_retrieve_body($response), true);

        if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
            throw new TangibleWpClientException('TangibleWP demo imports returned an invalid response.');
        }

        return $payload['data'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function publicDemoImportCatalog(): array
    {
        $response = $this->publicGet(add_query_arg(
            ['theme_version' => $this->themeVersion()],
            $this->store->appUrl().'/api/v1/products/'.self::PRODUCT_SLUG.'/demo-import-catalog'
        ));

        $payload = json_decode(wp_remote_retrieve_body($response), true);

        if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
            throw new TangibleWpClientException('TangibleWP demo import catalog returned an invalid response.');
        }

        return $payload['data'];
    }

    /**
     * @return array<string, mixed>
     */
    public function publicUpdateSummary(?string $updaterVersion = null): array
    {
        $response = $this->publicGet(add_query_arg(
            $this->context($updaterVersion),
            $this->store->appUrl().'/api/v1/products/'.self::PRODUCT_SLUG.'/updates/summary'
        ));

        $payload = json_decode(wp_remote_retrieve_body($response), true);

        if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
            throw new TangibleWpClientException('TangibleWP update summary returned an invalid response.');
        }

        return $payload['data'];
    }

    /**
     * @return array<string, mixed>
     */
    public function demoImportManifest(string $manifestUrl): array
    {
        $this->assertAppUrl($manifestUrl);

        $response = $this->authorizedGet($manifestUrl);

        $payload = json_decode(wp_remote_retrieve_body($response), true);

        if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
            throw new TangibleWpClientException('TangibleWP demo import manifest returned an invalid response.');
        }

        return $payload['data'];
    }

    /**
     * @return mixed
     */
    public function demoImportJsonArtifact(string $url)
    {
        $response = $this->authorizedGet($url);
        $payload = json_decode(wp_remote_retrieve_body($response), true);

        if (!is_array($payload)) {
            throw new TangibleWpClientException('TangibleWP demo import artifact returned invalid JSON.');
        }

        return $payload;
    }

    public function download(string $url): string
    {
        $response = $this->authorizedGet($url, 60);

        return wp_remote_retrieve_body($response);
    }

    public function authorizedGet(string $url, int $timeout = 20): array
    {
        $token = $this->store->accessToken();

        if ($token === '') {
            throw new TangibleWpClientException('TangibleWP connection token is missing.');
        }

        $response = wp_remote_get($url, [
            'headers' => [
                'Authorization' => 'Bearer '.$token,
                'Accept' => 'application/json',
            ],
            'timeout' => $timeout,
        ]);

        if ($response instanceof \WP_Error) {
            throw new TangibleWpClientException($response->get_error_message());
        }

        $statusCode = (int)wp_remote_retrieve_response_code($response);

        if ($statusCode === 401 || $statusCode === 403) {
            $this->store->markStatus(TangibleWpConnectionStore::STATUS_INVALID);
            throw new TangibleWpClientException('TangibleWP connection token is invalid.', 0, null, true);
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new TangibleWpClientException('TangibleWP request failed.');
        }

        return $response;
    }

    private function publicGet(string $url, int $timeout = 20): array
    {
        $this->assertAppUrl($url);

        $response = wp_remote_get($url, [
            'headers' => [
                'Accept' => 'application/json',
            ],
            'timeout' => $timeout,
        ]);

        if ($response instanceof \WP_Error) {
            throw new TangibleWpClientException($response->get_error_message());
        }

        $statusCode = (int)wp_remote_retrieve_response_code($response);

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new TangibleWpClientException('TangibleWP public request failed.');
        }

        return $response;
    }

    private function assertAppUrl(string $url): void
    {
        $target = parse_url($url);
        $app = parse_url($this->store->appUrl());

        if (!is_array($target) || !is_array($app)) {
            throw new TangibleWpClientException('TangibleWP demo import manifest URL is invalid.');
        }

        $targetScheme = $target['scheme'] ?? '';
        if ($targetScheme !== 'https' && $targetScheme !== 'http') {
            throw new TangibleWpClientException('TangibleWP demo import manifest URL is invalid.');
        }

        if (($target['host'] ?? null) !== ($app['host'] ?? null) || ($target['port'] ?? null) !== ($app['port'] ?? null)) {
            throw new TangibleWpClientException('TangibleWP demo import manifest URL is not trusted.');
        }
    }

    /**
     * @return array<string, string|null>
     */
    public function context(?string $updaterVersion = null): array
    {
        $context = [
            'domain' => site_url(),
            'theme_version' => $this->themeVersion(),
            'core_version' => $this->coreVersion(),
            'wp_version' => get_bloginfo('version'),
            'php_version' => PHP_VERSION,
            'builder' => 'elementor',
            'channel' => 'stable',
        ];

        if ($updaterVersion !== null && $updaterVersion !== '') {
            $context['updater_version'] = $updaterVersion;
        }

        return $context;
    }

    /**
     * @return array<string, string>
     */
    private function demoContext(): array
    {
        return [
            'domain' => site_url(),
            'theme_version' => $this->themeVersion(),
        ];
    }

    private function themeVersion(): string
    {
        return defined('MYHOME_VERSION') ? MYHOME_VERSION : '1.0.0';
    }

    private function coreVersion(): ?string
    {
        return defined('MYHOME_CORE_VERSION') ? MYHOME_CORE_VERSION : null;
    }
}
