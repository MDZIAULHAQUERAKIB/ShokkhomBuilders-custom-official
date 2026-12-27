<?php

namespace Tangibledesign\MyHome\Integrations\IdxPlugin;

class IdxPluginWidgetCatalog
{
    private const FALLBACK_TYPES = [
        [
            'value' => 'search_form',
            'label' => 'Search Form',
        ],
        [
            'value' => 'simple_search_form',
            'label' => 'Simple Search Form',
        ],
        [
            'value' => 'listing_carousel',
            'label' => 'Listing Carousel',
        ],
        [
            'value' => 'listing_showcase',
            'label' => 'Listing Showcase',
        ],
        [
            'value' => 'vertical_search_form',
            'label' => 'Vertical Search Form',
        ],
        [
            'value' => 'ai_search_form',
            'label' => 'AI Search Form',
        ],
    ];

    private IdxPluginClient $client;
    private IdxPluginConnectionStore $store;

    public function __construct(
        ?IdxPluginClient $client = null,
        ?IdxPluginConnectionStore $store = null
    ) {
        $this->client = $client ?? new IdxPluginClient();
        $this->store = $store ?? new IdxPluginConnectionStore();
    }

    public function getCatalog(bool $forceRefresh = false): array
    {
        $connection = $this->store->get();
        $accessToken = isset($connection['access_token']) ? trim((string) $connection['access_token']) : '';

        if ($accessToken === '') {
            return $this->emptyCatalog('no_connection');
        }

        try {
            $payload = $this->client->fetchWidgets($accessToken);
            $catalog = [
                'types' => $this->normalizeTypes($payload['types'] ?? []),
                'widgets' => $this->normalizeWidgets($payload['widgets'] ?? []),
                'reason' => '',
            ];

            return $catalog;
        } catch (IdxPluginClientException $exception) {
            if (in_array($exception->getCode(), [401, 403], true)) {
                $this->store->clear();
            }

            return $this->emptyCatalog('api_error');
        }
    }

    public function resolveWidgetEmbed(string $widgetType, string $selectedWidgetId = ''): array
    {
        $widgetType = trim($widgetType);

        if ($widgetType === '') {
            return [
                'embed_code' => '',
                'widget' => null,
                'reason' => 'no_type_selected',
            ];
        }

        $catalog = $this->getCatalog();
        $catalogReason = isset($catalog['reason']) ? (string) $catalog['reason'] : '';

        if ($catalogReason === 'no_connection') {
            return [
                'embed_code' => '',
                'widget' => null,
                'reason' => 'no_connection',
            ];
        }

        $widgets = array_values(array_filter($catalog['widgets'], static function ($widget) use ($widgetType) {
            return isset($widget['type']) && (string) $widget['type'] === $widgetType;
        }));

        if (empty($widgets)) {
            return [
                'embed_code' => '',
                'widget' => null,
                'reason' => $catalogReason === 'api_error' ? 'api_error' : 'no_widgets_for_type',
            ];
        }

        $selectedWidgetId = trim($selectedWidgetId);

        if ($selectedWidgetId !== '' && $selectedWidgetId !== 'auto') {
            foreach ($widgets as $widget) {
                if ((string) ($widget['id'] ?? '') === $selectedWidgetId) {
                    return [
                        'embed_code' => (string) ($widget['embed_code'] ?? ''),
                        'widget' => $widget,
                        'reason' => 'resolved_selected',
                    ];
                }
            }
        }

        $fallbackWidget = $widgets[0];

        return [
            'embed_code' => (string) ($fallbackWidget['embed_code'] ?? ''),
            'widget' => $fallbackWidget,
            'reason' => 'resolved_fallback',
        ];
    }

    private function emptyCatalog(string $reason): array
    {
        return [
            'types' => self::FALLBACK_TYPES,
            'widgets' => [],
            'reason' => $reason,
        ];
    }

    private function normalizeTypes($types): array
    {
        if (!is_array($types)) {
            return [];
        }

        $normalized = [];

        foreach ($types as $type) {
            if (!is_array($type)) {
                continue;
            }

            $value = isset($type['value']) ? trim((string) $type['value']) : '';
            $label = isset($type['label']) ? trim((string) $type['label']) : '';

            if ($value === '' || $label === '') {
                continue;
            }

            $normalized[] = [
                'value' => $value,
                'label' => $label,
            ];
        }

        return $normalized;
    }

    private function normalizeWidgets($widgets): array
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
            $embedCode = isset($widget['embed_code']) ? (string) $widget['embed_code'] : '';
            $updatedAt = isset($widget['updated_at']) ? trim((string) $widget['updated_at']) : '';
            $editUrl = $this->normalizeAbsoluteUrl($widget['edit_url'] ?? '');

            if ($id <= 0 || $name === '' || $type === '' || $embedCode === '') {
                continue;
            }

            if ($typeLabel === '') {
                $typeLabel = $type;
            }

            $normalized[] = [
                'id' => $id,
                'name' => $name,
                'type' => $type,
                'type_label' => $typeLabel,
                'embed_code' => $embedCode,
                'edit_url' => $editUrl,
                'updated_at' => $updatedAt !== '' ? $updatedAt : null,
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
}
