<?php

namespace Tangibledesign\Framework\Search\V2;

use Tangibledesign\Framework\Models\Field\LocationField;

class SearchMapRequest
{
    private array $filters;
    private string $sortBy;
    private int $perPage;
    private bool $viewportSearchEnabled;
    private array $bounds;
    private array $mapViewportCenter;
    private int $mapViewportZoom;
    private int $zoom;
    private bool $markerClustering;
    private int $locationFieldId;
    private array $userIds;
    private int $selectedListingId;

    private function __construct(
        array $filters,
        string $sortBy,
        int $perPage,
        bool $viewportSearchEnabled,
        array $bounds,
        array $mapViewportCenter,
        int $mapViewportZoom,
        int $zoom,
        bool $markerClustering,
        int $locationFieldId,
        array $userIds,
        int $selectedListingId
    ) {
        $this->filters = $filters;
        $this->sortBy = $sortBy;
        $this->perPage = $perPage;
        $this->viewportSearchEnabled = $viewportSearchEnabled;
        $this->bounds = $bounds;
        $this->mapViewportCenter = $mapViewportCenter;
        $this->mapViewportZoom = $mapViewportZoom;
        $this->zoom = $zoom;
        $this->markerClustering = $markerClustering;
        $this->locationFieldId = $locationFieldId;
        $this->userIds = $userIds;
        $this->selectedListingId = $selectedListingId;
    }

    public static function fromArray(array $data): self
    {
        $pagination = is_array($data['pagination'] ?? null) ? $data['pagination'] : [];
        $params = is_array($data['params'] ?? null) ? $data['params'] : [];
        $sortBy = (string) ($data['sort'] ?? $params['sortBy'] ?? $params[tdf_slug('sort-by')] ?? 'newest');
        if ($sortBy === '') {
            $sortBy = 'newest';
        }

        $perPage = (int) ($pagination['perPage'] ?? $data['perPage'] ?? $params['limit'] ?? 12);
        if ($perPage < 1) {
            $perPage = 12;
        }

        return new self(
            self::sanitizeFilters($data['filters'] ?? []),
            $sortBy,
            $perPage,
            self::sanitizeViewportSearchEnabled(
                $data['viewportSearchEnabled']
                    ?? $params[SearchRequest::MAP_VIEWPORT_FLAG]
                    ?? false
            ),
            self::sanitizeBounds($data['bounds'] ?? [
                'swLat' => $params[SearchRequest::MAP_VIEWPORT_SW_LAT] ?? null,
                'swLng' => $params[SearchRequest::MAP_VIEWPORT_SW_LNG] ?? null,
                'neLat' => $params[SearchRequest::MAP_VIEWPORT_NE_LAT] ?? null,
                'neLng' => $params[SearchRequest::MAP_VIEWPORT_NE_LNG] ?? null,
            ]),
            self::sanitizeCenter($data['mapViewportCenter'] ?? [
                'lat' => $params[SearchRequest::MAP_VIEWPORT_CENTER_LAT] ?? null,
                'lng' => $params[SearchRequest::MAP_VIEWPORT_CENTER_LNG] ?? null,
            ]),
            self::sanitizeZoom($data['mapViewportZoom'] ?? $params[SearchRequest::MAP_VIEWPORT_ZOOM] ?? 0),
            self::sanitizeZoom($data['zoom'] ?? 0),
            self::sanitizeMarkerClustering($data['markerClustering'] ?? true),
            (int) ($data['locationFieldId'] ?? 0),
            array_values(array_filter(array_map('intval', $data['userIds'] ?? []))),
            max(0, (int) ($data['selectedListingId'] ?? 0))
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

    private static function sanitizeMarkerClustering($markerClustering): bool
    {
        if (is_bool($markerClustering)) {
            return $markerClustering;
        }

        if (is_string($markerClustering)) {
            return !in_array(strtolower($markerClustering), ['0', 'false', 'off', 'no'], true);
        }

        return !empty($markerClustering);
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

    public function getMapViewportZoom(): int
    {
        return $this->mapViewportZoom;
    }

    public function getZoom(): int
    {
        return $this->zoom;
    }

    public function isMarkerClusteringEnabled(): bool
    {
        return $this->markerClustering;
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

    public function getSelectedListingId(): int
    {
        return $this->selectedListingId;
    }

    public function getQueryParams(): array
    {
        return [
            'sortBy' => $this->getSortBy(),
            tdf_slug('sort-by') => $this->getSortBy(),
        ];
    }

    public function toArray(): array
    {
        return [
            'filters' => $this->getNormalizedFilters(),
            'sort' => $this->getSortBy(),
            'pagination' => [
                'perPage' => $this->getPerPage(),
            ],
            'viewportSearchEnabled' => $this->isViewportSearchEnabled(),
            'bounds' => $this->getBounds(),
            'mapViewportCenter' => $this->getMapViewportCenter(),
            'mapViewportZoom' => $this->getMapViewportZoom(),
            'zoom' => $this->getZoom(),
            'markerClustering' => $this->isMarkerClusteringEnabled(),
            'locationFieldId' => $this->getLocationFieldId(),
            'userIds' => $this->getUserIds(),
            'selectedListingId' => $this->getSelectedListingId(),
        ];
    }
}
