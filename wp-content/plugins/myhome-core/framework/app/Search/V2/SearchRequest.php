<?php

namespace Tangibledesign\Framework\Search\V2;

use Tangibledesign\Framework\Models\Field\LocationField;

class SearchRequest
{
    public const MAP_VIEWPORT_FLAG = 'map-viewport';
    public const MAP_VIEWPORT_SW_LAT = 'map-sw-lat';
    public const MAP_VIEWPORT_SW_LNG = 'map-sw-lng';
    public const MAP_VIEWPORT_NE_LAT = 'map-ne-lat';
    public const MAP_VIEWPORT_NE_LNG = 'map-ne-lng';
    public const MAP_VIEWPORT_CENTER_LAT = 'map-center-lat';
    public const MAP_VIEWPORT_CENTER_LNG = 'map-center-lng';
    public const MAP_VIEWPORT_ZOOM = 'map-zoom';

    private array $filters;
    private string $sortBy;
    private int $page;
    private int $perPage;
    private bool $viewportSearchEnabled;
    private array $bounds;
    private array $mapViewportCenter;
    private int $mapViewportZoom;
    private int $locationFieldId;
    private array $userIds;

    private function __construct(
        array $filters,
        string $sortBy,
        int $page,
        int $perPage,
        bool $viewportSearchEnabled,
        array $bounds,
        array $mapViewportCenter,
        int $mapViewportZoom,
        int $locationFieldId,
        array $userIds
    ) {
        $this->filters = $filters;
        $this->sortBy = $sortBy;
        $this->page = $page;
        $this->perPage = $perPage;
        $this->viewportSearchEnabled = $viewportSearchEnabled;
        $this->bounds = $bounds;
        $this->mapViewportCenter = $mapViewportCenter;
        $this->mapViewportZoom = $mapViewportZoom;
        $this->locationFieldId = $locationFieldId;
        $this->userIds = $userIds;
    }

    public static function fromArray(array $data): self
    {
        $pagination = is_array($data['pagination'] ?? null) ? $data['pagination'] : [];
        $params = is_array($data['params'] ?? null) ? $data['params'] : [];

        $sortBy = (string) ($data['sort'] ?? $params['sortBy'] ?? $params[tdf_slug('sort-by')] ?? 'newest');
        if ($sortBy === '') {
            $sortBy = 'newest';
        }

        $page = (int) ($pagination['page'] ?? $params['page'] ?? $params[tdf_slug('pagination')] ?? 1);
        if ($page < 1) {
            $page = 1;
        }

        $perPage = (int) ($pagination['perPage'] ?? $data['perPage'] ?? $params['limit'] ?? 12);
        if ($perPage < 1) {
            $perPage = 12;
        }

        $userIds = array_values(array_filter(array_map('intval', $data['userIds'] ?? [])));

        return new self(
            self::sanitizeFilters($data['filters'] ?? []),
            $sortBy,
            $page,
            $perPage,
            self::sanitizeViewportSearchEnabled(
                $data['viewportSearchEnabled']
                    ?? $params[self::MAP_VIEWPORT_FLAG]
                    ?? false
            ),
            self::sanitizeBounds($data['bounds'] ?? [
                'swLat' => $params[self::MAP_VIEWPORT_SW_LAT] ?? null,
                'swLng' => $params[self::MAP_VIEWPORT_SW_LNG] ?? null,
                'neLat' => $params[self::MAP_VIEWPORT_NE_LAT] ?? null,
                'neLng' => $params[self::MAP_VIEWPORT_NE_LNG] ?? null,
            ]),
            self::sanitizeCenter($data['mapViewportCenter'] ?? [
                'lat' => $params[self::MAP_VIEWPORT_CENTER_LAT] ?? null,
                'lng' => $params[self::MAP_VIEWPORT_CENTER_LNG] ?? null,
            ]),
            self::sanitizeZoom($data['mapViewportZoom'] ?? $params[self::MAP_VIEWPORT_ZOOM] ?? 0),
            (int) ($data['locationFieldId'] ?? 0),
            $userIds
        );
    }

    private static function sanitizeFilters($filters): array
    {
        if (!is_array($filters)) {
            return [];
        }

        return array_values(array_filter($filters, static function ($filter) {
            return is_array($filter) && !empty($filter['key']);
        }));
    }

    private static function sanitizeBounds($bounds): array
    {
        if (!is_array($bounds)) {
            return [];
        }

        $normalized = [
            'swLat' => self::sanitizeCoordinate($bounds['swLat'] ?? $bounds['southWest']['lat'] ?? null),
            'swLng' => self::sanitizeCoordinate($bounds['swLng'] ?? $bounds['southWest']['lng'] ?? null),
            'neLat' => self::sanitizeCoordinate($bounds['neLat'] ?? $bounds['northEast']['lat'] ?? null),
            'neLng' => self::sanitizeCoordinate($bounds['neLng'] ?? $bounds['northEast']['lng'] ?? null),
        ];

        foreach ($normalized as $value) {
            if ($value === null) {
                return [];
            }
        }

        return $normalized;
    }

    private static function sanitizeCoordinate($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }

    private static function sanitizeCenter($center): array
    {
        if (!is_array($center)) {
            return [];
        }

        $lat = self::sanitizeCoordinate($center['lat'] ?? null);
        $lng = self::sanitizeCoordinate($center['lng'] ?? null);

        if ($lat === null || $lng === null) {
            return [];
        }

        return [
            'lat' => $lat,
            'lng' => $lng,
        ];
    }

    private static function sanitizeZoom($zoom): int
    {
        $zoom = (int) round((float) $zoom);
        if ($zoom < 0) {
            return 0;
        }

        if ($zoom > 22) {
            return 22;
        }

        return $zoom;
    }

    private static function sanitizeViewportSearchEnabled($value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_string($value)) {
            return !in_array(strtolower($value), ['0', 'false', 'off', 'no', ''], true);
        }

        return !empty($value);
    }

    public function getFilters(): array
    {
        return $this->filters;
    }

    public function getNormalizedFilters(): array
    {
        $filters = array_values(array_filter($this->filters, static function ($filter) {
            return is_array($filter);
        }));

        if (!$this->viewportSearchEnabled || !$this->hasBounds()) {
            return $filters;
        }

        $locationField = $this->getLocationField();
        if (!$locationField instanceof LocationField) {
            return $filters;
        }

        $filters = array_values(array_filter($filters, static function ($filter) use ($locationField) {
            return ($filter['key'] ?? '') !== $locationField->getKey();
        }));

        $filters[] = [
            'key' => $locationField->getKey(),
            'values' => [[
                'placeId' => 'viewport_bounds',
                'swLat' => $this->bounds['swLat'],
                'swLng' => $this->bounds['swLng'],
                'neLat' => $this->bounds['neLat'],
                'neLng' => $this->bounds['neLng'],
            ]],
            'type' => 'location',
        ];

        return $filters;
    }

    public function getSortBy(): string
    {
        return $this->sortBy;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function getPerPage(): int
    {
        return $this->perPage;
    }

    public function isViewportSearchEnabled(): bool
    {
        return $this->viewportSearchEnabled;
    }

    public function getBounds(): array
    {
        return $this->bounds;
    }

    public function hasBounds(): bool
    {
        return count($this->bounds) === 4;
    }

    public function getMapViewportCenter(): array
    {
        return $this->mapViewportCenter;
    }

    public function hasMapViewportCenter(): bool
    {
        return count($this->mapViewportCenter) === 2;
    }

    public function getMapViewportZoom(): int
    {
        return $this->mapViewportZoom;
    }

    public function getLocationFieldId(): int
    {
        return $this->locationFieldId;
    }

    public function getLocationField(): ?LocationField
    {
        if ($this->locationFieldId === 0) {
            return null;
        }

        $locationField = tdf_location_fields()->find(function ($field) {
            return $field instanceof LocationField && $field->getId() === $this->locationFieldId;
        });

        return $locationField instanceof LocationField ? $locationField : null;
    }

    public function getUserIds(): array
    {
        return $this->userIds;
    }

    public function getQueryParams(): array
    {
        $params = [
            'page' => $this->getPage(),
            'limit' => $this->getPerPage(),
            'sortBy' => $this->getSortBy(),
            tdf_slug('sort-by') => $this->getSortBy(),
        ];

        if ($this->isViewportSearchEnabled() && $this->hasBounds()) {
            $params[self::MAP_VIEWPORT_FLAG] = 1;
            $params[self::MAP_VIEWPORT_SW_LAT] = $this->bounds['swLat'];
            $params[self::MAP_VIEWPORT_SW_LNG] = $this->bounds['swLng'];
            $params[self::MAP_VIEWPORT_NE_LAT] = $this->bounds['neLat'];
            $params[self::MAP_VIEWPORT_NE_LNG] = $this->bounds['neLng'];

            if ($this->hasMapViewportCenter()) {
                $params[self::MAP_VIEWPORT_CENTER_LAT] = $this->mapViewportCenter['lat'];
                $params[self::MAP_VIEWPORT_CENTER_LNG] = $this->mapViewportCenter['lng'];
            }

            if ($this->mapViewportZoom > 0) {
                $params[self::MAP_VIEWPORT_ZOOM] = $this->mapViewportZoom;
            }
        }

        return $params;
    }

    public function toArray(): array
    {
        return [
            'filters' => $this->getNormalizedFilters(),
            'sort' => $this->getSortBy(),
            'pagination' => [
                'page' => $this->getPage(),
                'perPage' => $this->getPerPage(),
            ],
            'bounds' => $this->getBounds(),
            'mapViewportCenter' => $this->getMapViewportCenter(),
            'mapViewportZoom' => $this->getMapViewportZoom(),
            'viewportSearchEnabled' => $this->isViewportSearchEnabled(),
            'locationFieldId' => $this->getLocationFieldId(),
            'userIds' => $this->getUserIds(),
        ];
    }
}
