<?php

namespace Tangibledesign\MyHome\Integrations\TangibleWp\Admin;

use Tangibledesign\Framework\Core\Demo;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpClient;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpClientException;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpConnectionStore;
use Tangibledesign\MyHome\Providers\TangibleWpConnectionServiceProvider;

class DemoImporterViewDataBuilder
{
    /**
     * @return array<string, mixed>
     */
    public function build(): array
    {
        $connection = $this->connectionStore();
        $requiresConnection = $this->requiresTangibleWpConnection();
        $catalog = $this->resolveCatalog($connection, $requiresConnection);
        $cards = $this->normalizeDemoCards($catalog['cards']);

        return [
            'requestUrl' => admin_url('admin-post.php'),
            'sourceUrl' => apply_filters('myhome/demoImporter/sourceUrl', ''),
            'redirectUrl' => admin_url('admin.php?page=myhome_basic_setup'),
            'returnUrl' => admin_url('admin.php?page=myhome_demo_importer'),
            'connectActionUrl' => admin_url('admin-post.php?action='.TangibleWpConnectionServiceProvider::CONNECT_ACTION),
            'connectNonce' => TangibleWpConnectionServiceProvider::NONCE,
            'requiresTangibleWpConnection' => $requiresConnection,
            'isConnectedToTangibleWp' => $catalog['isConnected'],
            'demoCards' => $cards,
            'demoNamesBySlug' => $this->demoNamesBySlug($cards),
            'demoImportError' => $catalog['importError'],
            'demoImportCatalogError' => $catalog['catalogError'],
            'progressSteps' => $this->progressSteps(),
        ];
    }

    private function connectionStore(): ?TangibleWpConnectionStore
    {
        return class_exists(TangibleWpConnectionStore::class) ? new TangibleWpConnectionStore() : null;
    }

    private function requiresTangibleWpConnection(): bool
    {
        return !class_exists('Vc_Manager') && get_option('myhome_page_builder') !== 'wpbakery';
    }

    /**
     * @return array{cards: array<int, mixed>, isConnected: bool, importError: string, catalogError: string}
     */
    private function resolveCatalog(?TangibleWpConnectionStore $connection, bool $requiresConnection): array
    {
        if (!$requiresConnection) {
            return $this->catalogResult($this->localDemoCards(), true);
        }

        if (!$connection instanceof TangibleWpConnectionStore || !$connection->isConnected()) {
            return $this->resolvePublicCatalog($connection);
        }

        return $this->resolveConnectedCatalog($connection);
    }

    /**
     * @return array{cards: array<int, mixed>, isConnected: bool, importError: string, catalogError: string}
     */
    private function resolveConnectedCatalog(TangibleWpConnectionStore $connection): array
    {
        try {
            return $this->catalogResult($this->client($connection)->demoImports(), true);
        } catch (TangibleWpClientException $exception) {
            if ($this->connectionBecameInvalid($connection, $exception)) {
                return $this->resolvePublicCatalog($connection);
            }

            return $this->catalogResult(
                [],
                true,
                esc_html__('TangibleWP demo imports could not be loaded. Reconnect this site and try again.', 'myhome-core')
            );
        }
    }

    /**
     * @return array{cards: array<int, mixed>, isConnected: bool, importError: string, catalogError: string}
     */
    private function resolvePublicCatalog(?TangibleWpConnectionStore $connection): array
    {
        if (!$connection instanceof TangibleWpConnectionStore) {
            return $this->catalogResult($this->localDemoCards(), false);
        }

        try {
            return $this->catalogResult($this->client($connection)->publicDemoImportCatalog(), false);
        } catch (TangibleWpClientException) {
            return $this->catalogResult(
                $this->localDemoCards(),
                false,
                '',
                esc_html__('TangibleWP demo catalog could not be loaded. Showing the default MyHome demo list.', 'myhome-core')
            );
        }
    }

    private function connectionBecameInvalid(
        TangibleWpConnectionStore $connection,
        TangibleWpClientException $exception
    ): bool {
        return $exception->connectionInvalid()
            || $connection->status() === TangibleWpConnectionStore::STATUS_INVALID;
    }

    private function client(TangibleWpConnectionStore $connection): TangibleWpClient
    {
        return new TangibleWpClient($connection);
    }

    /**
     * @param array<int, mixed> $cards
     * @return array{cards: array<int, mixed>, isConnected: bool, importError: string, catalogError: string}
     */
    private function catalogResult(
        array $cards,
        bool $isConnected,
        string $importError = '',
        string $catalogError = ''
    ): array {
        return [
            'cards' => $cards,
            'isConnected' => $isConnected,
            'importError' => $importError,
            'catalogError' => $catalogError,
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function localDemoCards(): array
    {
        return tdf_app('demos')->map(static function ($demo) {
            /* @var Demo $demo */
            return [
                'slug' => $demo->getKey(),
                'name' => $demo->getName(),
                'preview_image_url' => $demo->getImage(),
            ];
        })->values()->all();
    }

    /**
     * @param array<int, mixed> $cards
     * @return array<int, array{slug: string, name: string, image_url: string, image_fallback_url: string}>
     */
    private function normalizeDemoCards(array $cards): array
    {
        $normalized = [];

        foreach ($cards as $card) {
            if (!is_array($card)) {
                continue;
            }

            $slug = isset($card['slug']) && is_string($card['slug']) ? $card['slug'] : '';
            if ($slug === '') {
                continue;
            }

            $name = isset($card['name']) && is_string($card['name']) ? $card['name'] : $slug;
            $previewImageUrl = $card['preview_image_url'] ?? null;
            $previewImageFallbackUrl = $card['preview_image_fallback_url'] ?? null;
            $imageUrl = is_string($previewImageUrl) ? $previewImageUrl : '';
            $imageFallbackUrl = is_string($previewImageFallbackUrl) ? $previewImageFallbackUrl : '';

            $normalized[] = [
                'slug' => $slug,
                'name' => $name,
                'image_url' => $imageUrl,
                'image_fallback_url' => $imageFallbackUrl,
            ];
        }

        return $normalized;
    }

    /**
     * @param array<int, array{slug: string, name: string, image_url: string, image_fallback_url: string}> $cards
     * @return array<string, string>
     */
    private function demoNamesBySlug(array $cards): array
    {
        $names = [];

        foreach ($cards as $card) {
            $names[$card['slug']] = $card['name'];
        }

        return $names;
    }

    /**
     * @return array<int, array{label: string, activeStart: int, activeEnd: int, doneAt: int}>
     */
    private function progressSteps(): array
    {
        return [
            [
                'label' => esc_html__('Preparing import', 'myhome-core'),
                'activeStart' => 0,
                'activeEnd' => 24,
                'doneAt' => 25,
            ],
            [
                'label' => esc_html__('Importing content', 'myhome-core'),
                'activeStart' => 25,
                'activeEnd' => 49,
                'doneAt' => 50,
            ],
            [
                'label' => esc_html__('Importing media', 'myhome-core'),
                'activeStart' => 50,
                'activeEnd' => 74,
                'doneAt' => 75,
            ],
            [
                'label' => esc_html__('Applying settings', 'myhome-core'),
                'activeStart' => 75,
                'activeEnd' => 94,
                'doneAt' => 95,
            ],
            [
                'label' => esc_html__('Finalizing site', 'myhome-core'),
                'activeStart' => 95,
                'activeEnd' => 99,
                'doneAt' => 100,
            ],
        ];
    }
}
