<?php

namespace Tangibledesign\MyHome\Integrations\IdxPlugin\Admin;

use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginClient;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginClientException;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginConnectionStore;

class IdxMlsIntegrationWidgetsViewDataBuilder
{
    private const ADMIN_PAGE_SLUG = 'myhome_idx_mls_integration';
    private const DELETE_WIDGET_ACTION = 'myhome/idxplugin/widgets/delete';
    private const DELETE_WIDGET_NONCE = 'myhome_idxplugin_widget_delete';
    private const PER_PAGE = 20;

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
        $currentPage = $this->resolveCurrentPage();
        $defaultCreateUrl = $this->client->getConsoleBaseUrl().'/widgets/create';

        if (!$this->store->isConnected()) {
            return $this->emptyState($currentPage, $defaultCreateUrl, 'not_connected');
        }

        $connection = $this->store->get();
        $accessToken = isset($connection['access_token']) ? trim((string) $connection['access_token']) : '';

        if ($accessToken === '') {
            return $this->errorState(
                $currentPage,
                $defaultCreateUrl,
                esc_html__('No active idxplugin token found. Connect the site first.', 'myhome-core')
            );
        }

        try {
            $payload = $this->client->fetchWidgets($accessToken, $currentPage, self::PER_PAGE);
        } catch (IdxPluginClientException $exception) {
            if (in_array($exception->getCode(), [401, 403], true)) {
                $this->store->clear();
            }

            return $this->errorState(
                $currentPage,
                $defaultCreateUrl,
                $this->resolveErrorMessage($exception)
            );
        }

        $pagination = $this->normalizePagination($payload['pagination'] ?? null, $currentPage);
        $activePage = $pagination['currentPage'];

        $createUrl = $this->normalizeAbsoluteUrl($payload['actions']['create_url'] ?? '');
        if ($createUrl === '') {
            $createUrl = $defaultCreateUrl;
        }

        $widgets = $this->normalizeWidgets($payload['widgets'] ?? [], $activePage);

        if (empty($widgets)) {
            return [
                'state' => 'empty',
                'createUrl' => $createUrl,
                'items' => [],
                'pagination' => $this->buildPaginationViewData($pagination),
                'errorMessage' => '',
            ];
        }

        return [
            'state' => 'ready',
            'createUrl' => $createUrl,
            'items' => $widgets,
            'pagination' => $this->buildPaginationViewData($pagination),
            'errorMessage' => '',
        ];
    }

    private function emptyState(int $currentPage, string $createUrl, string $state): array
    {
        return [
            'state' => $state,
            'createUrl' => $createUrl,
            'items' => [],
            'pagination' => $this->buildPaginationViewData($this->defaultPagination($currentPage)),
            'errorMessage' => '',
        ];
    }

    private function errorState(int $currentPage, string $createUrl, string $message): array
    {
        return [
            'state' => 'error',
            'createUrl' => $createUrl,
            'items' => [],
            'pagination' => $this->buildPaginationViewData($this->defaultPagination($currentPage)),
            'errorMessage' => $message,
        ];
    }

    private function resolveCurrentPage(): int
    {
        if (!isset($_GET['widgets_page'])) {
            return 1;
        }

        $page = (int) sanitize_text_field(wp_unslash($_GET['widgets_page']));

        return $page > 0 ? $page : 1;
    }

    private function normalizeWidgets(mixed $widgets, int $currentPage): array
    {
        if (!is_array($widgets)) {
            return [];
        }

        $normalized = [];

        foreach ($widgets as $widget) {
            if (!is_array($widget)) {
                continue;
            }

            $id = isset($widget['id']) ? (int) $widget['id'] : 0;
            $name = isset($widget['name']) ? trim((string) $widget['name']) : '';
            $type = isset($widget['type']) ? trim((string) $widget['type']) : '';
            $typeLabel = isset($widget['type_label']) ? trim((string) $widget['type_label']) : '';
            $previewUrl = $this->normalizeAbsoluteUrl($widget['preview_url'] ?? '');
            $editUrl = $this->normalizeAbsoluteUrl($widget['edit_url'] ?? '');

            if ($id <= 0 || $name === '' || $type === '' || $previewUrl === '' || $editUrl === '') {
                continue;
            }

            if ($typeLabel === '') {
                $typeLabel = $type;
            }

            $normalized[] = [
                'id' => $id,
                'name' => $name,
                'type' => $type,
                'typeLabel' => $typeLabel,
                'typeVariant' => $this->resolveTypeVariant($type),
                'previewUrl' => $previewUrl,
                'editUrl' => $editUrl,
                'deleteUrl' => $this->buildDeleteUrl($id, $currentPage),
            ];
        }

        return $normalized;
    }

    private function normalizePagination(mixed $pagination, int $fallbackPage): array
    {
        if (!is_array($pagination)) {
            return $this->defaultPagination($fallbackPage);
        }

        $currentPage = isset($pagination['current_page']) ? (int) $pagination['current_page'] : $fallbackPage;
        $perPage = isset($pagination['per_page']) ? (int) $pagination['per_page'] : self::PER_PAGE;
        $total = isset($pagination['total']) ? (int) $pagination['total'] : 0;
        $lastPage = isset($pagination['last_page']) ? (int) $pagination['last_page'] : 1;

        $currentPage = $currentPage > 0 ? $currentPage : 1;
        $perPage = $perPage > 0 ? $perPage : self::PER_PAGE;
        $total = max($total, 0);
        $lastPage = max($lastPage, 1);
        $currentPage = min($currentPage, $lastPage);

        return [
            'currentPage' => $currentPage,
            'perPage' => $perPage,
            'total' => $total,
            'lastPage' => $lastPage,
        ];
    }

    private function defaultPagination(int $currentPage): array
    {
        return [
            'currentPage' => max($currentPage, 1),
            'perPage' => self::PER_PAGE,
            'total' => 0,
            'lastPage' => 1,
        ];
    }

    private function buildPaginationViewData(array $pagination): array
    {
        $currentPage = $pagination['currentPage'];
        $lastPage = $pagination['lastPage'];
        $total = $pagination['total'];

        $pages = [];
        for ($page = 1; $page <= $lastPage; $page++) {
            $pages[] = [
                'number' => $page,
                'url' => $this->buildWidgetsPageUrl($page),
                'isCurrent' => $page === $currentPage,
            ];
        }

        return [
            'enabled' => $lastPage > 1,
            'currentPage' => $currentPage,
            'lastPage' => $lastPage,
            'total' => $total,
            'perPage' => $pagination['perPage'],
            'prevUrl' => $currentPage > 1 ? $this->buildWidgetsPageUrl($currentPage - 1) : '',
            'nextUrl' => $currentPage < $lastPage ? $this->buildWidgetsPageUrl($currentPage + 1) : '',
            'pages' => $pages,
        ];
    }

    private function buildWidgetsPageUrl(int $page): string
    {
        return add_query_arg([
            'page' => self::ADMIN_PAGE_SLUG,
            'tab' => 'widgets',
            'widgets_page' => max($page, 1),
        ], admin_url('admin.php'));
    }

    private function buildDeleteUrl(int $widgetId, int $currentPage): string
    {
        return add_query_arg([
            'nonce' => wp_create_nonce(self::DELETE_WIDGET_NONCE),
            'redirect_tab' => 'widgets',
            'widget_id' => $widgetId,
            'widgets_page' => max($currentPage, 1),
        ], tdf_action_url(self::DELETE_WIDGET_ACTION));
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

    private function resolveTypeVariant(string $type): string
    {
        if (in_array($type, ['listing_showcase', 'listing_carousel'], true)) {
            return 'listing';
        }

        if ($type === 'ai_search_form') {
            return 'ai';
        }

        return 'search';
    }

    private function resolveErrorMessage(IdxPluginClientException $exception): string
    {
        if ($exception->getMessage() !== '') {
            return $exception->getMessage();
        }

        return esc_html__('Unable to communicate with idxplugin Console.', 'myhome-core');
    }
}
