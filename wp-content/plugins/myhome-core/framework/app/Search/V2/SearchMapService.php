<?php

namespace Tangibledesign\Framework\Search\V2;

use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\Framework\Models\Post\PostStatus;
use Tangibledesign\Framework\Search\Helpers\LocationBoundsMetaQuery;
use Tangibledesign\Framework\Search\SearchParamsModifier;
use Tangibledesign\Framework\Search\SearchResultsModifier;
use WP_Query;

class SearchMapService
{
    private const MODE_CLUSTER_ONLY = 'cluster_only';
    private const MODE_MIXED = 'mixed';
    private const MODE_POINTS = 'points';
    private const MAX_TOTAL_FEATURES = 200;
    private const MAX_POINT_FEATURES = 160;
    private const MAX_MIXED_FEATURES = 280;

    private SearchResultItemFormatter $formatter;

    /**
     * @var int[]|null
     */
    private ?array $initialModelIds = null;

    /**
     * @var int[]|null
     */
    private ?array $allPublishedModelIds = null;

    private array $userIds = [];

    /**
     * @var array<string, mixed>
     */
    private static array $cache = [];

    public function __construct(SearchResultItemFormatter $formatter)
    {
        $this->formatter = $formatter;
    }

    public function search(SearchMapRequest $request): array
    {
        $cacheKey = md5(json_encode($request->toArray()));
        if (isset(self::$cache[$cacheKey])) {
            return self::$cache[$cacheKey];
        }

        $this->reset($request);

        $matchingIds = $this->getModelIds(
            tdf_app('search_results_modifiers'),
            $request->getNormalizedFilters(),
            $request->getQueryParams()
        );
        if ($matchingIds === false) {
            return self::$cache[$cacheKey] = $this->emptyResponse($request);
        }

        $totalMatching = count($matchingIds);
        $resultPages = $this->getResultPages($matchingIds, $request->getPerPage());

        $visibleIds = $matchingIds;
        if ($request->isViewportSearchEnabled() && $request->hasBounds() && $request->getLocationFieldId() !== 0) {
            $visibleIds = $this->filterIdsByBounds($matchingIds, $request->getBounds(), $request->getLocationFieldId());
        }

        $locations = $this->getLocations($visibleIds, $request->getLocationFieldId());
        if (empty($locations)) {
            return self::$cache[$cacheKey] = [
                'mode' => self::MODE_POINTS,
                'features' => [],
                'summary' => [
                    'totalMatching' => $totalMatching,
                    'totalInBounds' => 0,
                    'returnedFeatures' => 0,
                    'truncated' => false,
                ],
                'boundsApplied' => $request->getBounds(),
                'centerApplied' => $request->getMapViewportCenter(),
                'mapViewportZoomApplied' => $request->getMapViewportZoom(),
                'zoomApplied' => $request->getZoom(),
            ];
        }

        $aggregation = $this->aggregate(
            $locations,
            $request->getZoom(),
            $request->getSelectedListingId(),
            $request->isMarkerClusteringEnabled()
        );
        $pointMarkers = $this->getPointMarkers($aggregation['pointIds']);

        $features = array_map(static function (array $feature) use ($pointMarkers, $resultPages) {
            if ($feature['type'] !== 'point') {
                return $feature;
            }

            $pointMarker = $pointMarkers[$feature['id']] ?? null;
            if (!$pointMarker) {
                return null;
            }

            return array_merge($feature, [
                'label' => $pointMarker['label'],
                'url' => $pointMarker['url'],
                'image' => $pointMarker['image'],
                'price' => $pointMarker['price'],
                'resultPage' => $resultPages[$feature['id']] ?? 1,
            ]);
        }, $aggregation['features']);

        $features = array_values(array_filter($features));

        return self::$cache[$cacheKey] = [
            'mode' => $aggregation['mode'],
            'features' => $features,
            'summary' => [
                'totalMatching' => $totalMatching,
                'totalInBounds' => count($locations),
                'returnedFeatures' => count($features),
                'truncated' => $aggregation['truncated'],
            ],
            'boundsApplied' => $request->getBounds(),
            'centerApplied' => $request->getMapViewportCenter(),
            'mapViewportZoomApplied' => $request->getMapViewportZoom(),
            'zoomApplied' => $request->getZoom(),
        ];
    }

    private function emptyResponse(SearchMapRequest $request): array
    {
        return [
            'mode' => self::MODE_POINTS,
            'features' => [],
            'summary' => [
                'totalMatching' => 0,
                'totalInBounds' => 0,
                'returnedFeatures' => 0,
                'truncated' => false,
            ],
            'boundsApplied' => $request->getBounds(),
            'centerApplied' => $request->getMapViewportCenter(),
            'mapViewportZoomApplied' => $request->getMapViewportZoom(),
            'zoomApplied' => $request->getZoom(),
        ];
    }

    private function reset(SearchMapRequest $request): void
    {
        $this->initialModelIds = null;
        $this->allPublishedModelIds = null;
        $this->userIds = $request->getUserIds();
    }

    /**
     * @param Collection|SearchResultsModifier[] $searchResultsModifiers
     * @param array $filters
     * @param array $params
     * @return int[]|false
     */
    private function getModelIds(Collection $searchResultsModifiers, array $filters, array $params = [])
    {
        $modelIds = $this->getInitialModelIds();
        if ($modelIds === null) {
            return false;
        }

        $hasFilteredResult = false;

        foreach ($searchResultsModifiers as $searchResultsModifier) {
            if (!$searchResultsModifier instanceof SearchResultsModifier) {
                continue;
            }

            $ids = $searchResultsModifier->getModelIds(tdf_model_post_type(), $filters);
            if ($ids === false) {
                continue;
            }

            if (empty($ids)) {
                return false;
            }

            if (!$hasFilteredResult) {
                $modelIds = $ids;
                $hasFilteredResult = true;
                continue;
            }

            $modelIds = array_intersect($modelIds, $ids);
        }

        $modelIds = array_values(array_unique($modelIds));
        $modelIds = $this->filterExcludedFromSearch($modelIds);

        if ($modelIds === null || ($hasFilteredResult && empty($modelIds))) {
            return false;
        }

        return $this->applyQueryParams($modelIds, $params);
    }

    /**
     * @param int[] $modelIds
     * @return int[]|null
     */
    private function filterExcludedFromSearch(array $modelIds): ?array
    {
        if (empty($modelIds)) {
            return $modelIds;
        }

        $filtered = array_values(array_filter($modelIds, static function ($modelId) {
            return !in_array((int) $modelId, tdf_app('models_excluded_from_search'), true);
        }));

        return empty($filtered) ? null : $filtered;
    }

    /**
     * @return int[]|null
     */
    private function getInitialModelIds(): ?array
    {
        if ($this->initialModelIds !== null) {
            return $this->initialModelIds;
        }

        if (empty($this->userIds)) {
            $this->initialModelIds = $this->getAllPublishedModelIds();
            return $this->initialModelIds;
        }

        $this->initialModelIds = (new WP_Query($this->getBaseQueryArgs()))->posts;

        return empty($this->initialModelIds) ? null : $this->initialModelIds;
    }

    /**
     * @return int[]
     */
    private function getAllPublishedModelIds(): array
    {
        if ($this->allPublishedModelIds !== null) {
            return $this->allPublishedModelIds;
        }

        $this->allPublishedModelIds = (new WP_Query($this->getBaseQueryArgs()))->posts;

        return $this->allPublishedModelIds;
    }

    /**
     * @param int[] $modelIds
     * @param array<string, mixed> $params
     * @return int[]
     */
    private function applyQueryParams(array $modelIds, array $params): array
    {
        if (empty($modelIds)) {
            return [];
        }

        $args = $this->getBaseQueryArgs();
        $args['post__in'] = $modelIds;

        foreach (tdf_app('search_params_modifiers') as $searchParamModifier) {
            if (!$searchParamModifier instanceof SearchParamsModifier) {
                continue;
            }

            if (
                $searchParamModifier instanceof \Tangibledesign\Framework\Search\SearchParamModifier\OffsetSearchParamModifier
                || $searchParamModifier instanceof \Tangibledesign\Framework\Search\SearchParamModifier\LimitSearchParamModifier
            ) {
                continue;
            }

            $args = $searchParamModifier->applyParams($args, $params) + $args;
        }

        $cacheKey = 'search_map_query_' . md5(json_encode($args));
        if (!isset(self::$cache[$cacheKey])) {
            self::$cache[$cacheKey] = (new WP_Query($args))->posts;
        }

        return self::$cache[$cacheKey];
    }

    /**
     * @param int[] $ids
     * @param array<string, float> $bounds
     * @return int[]
     */
    private function filterIdsByBounds(array $ids, array $bounds, int $locationFieldId): array
    {
        if (empty($ids)) {
            return [];
        }

        $locationField = $this->getLocationFieldKey($locationFieldId);
        if ($locationField === '') {
            return $ids;
        }

        $queryArgs = [
            'post_type' => tdf_model_post_type(),
            'post__in' => $ids,
            'posts_per_page' => -1,
            'post_status' => PostStatus::PUBLISH,
            'fields' => 'ids',
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
            'no_found_rows' => true,
            'meta_query' => LocationBoundsMetaQuery::build(
                $locationField,
                $bounds['swLat'],
                $bounds['neLat'],
                $bounds['swLng'],
                $bounds['neLng']
            ),
        ];

        if (!empty($this->userIds)) {
            $queryArgs['author__in'] = $this->userIds;
        }

        $boundedIds = (new WP_Query($queryArgs))->posts;

        if (empty($boundedIds)) {
            return [];
        }

        $lookup = array_fill_keys(array_map('intval', $boundedIds), true);

        return array_values(array_filter($ids, static function ($id) use ($lookup) {
            return isset($lookup[(int) $id]);
        }));
    }

    /**
     * @param int[] $ids
     * @return array<int, array<string, float>>
     */
    private function getLocations(array $ids, int $locationFieldId): array
    {
        if (empty($ids)) {
            return [];
        }

        $locationFieldKey = $this->getLocationFieldKey($locationFieldId);
        if ($locationFieldKey === '') {
            return [];
        }

        $cacheKey = 'search_map_locations_' . md5(json_encode([$ids, $locationFieldKey]));
        if (isset(self::$cache[$cacheKey])) {
            return self::$cache[$cacheKey];
        }

        global $wpdb;

        $rows = $wpdb->get_results("
            SELECT post_id, meta_key, meta_value
            FROM {$wpdb->postmeta}
            WHERE post_id IN (" . implode(',', array_map('intval', $ids)) . ")
                AND meta_key IN (
                    '" . esc_sql($locationFieldKey . '_lat') . "',
                    '" . esc_sql($locationFieldKey . '_lng') . "'
                )
        ");

        $rawLocations = [];
        foreach ($rows as $row) {
            $postId = (int) $row->post_id;
            if (!isset($rawLocations[$postId])) {
                $rawLocations[$postId] = [];
            }

            if ($row->meta_key === $locationFieldKey . '_lat') {
                $rawLocations[$postId]['lat'] = (float) $row->meta_value;
            }

            if ($row->meta_key === $locationFieldKey . '_lng') {
                $rawLocations[$postId]['lng'] = (float) $row->meta_value;
            }
        }

        $locations = [];
        foreach ($ids as $id) {
            $location = $rawLocations[(int) $id] ?? null;
            if (!$location || !isset($location['lat'], $location['lng'])) {
                continue;
            }

            $locations[(int) $id] = [
                'lat' => (float) $location['lat'],
                'lng' => (float) $location['lng'],
            ];
        }

        self::$cache[$cacheKey] = $locations;

        return $locations;
    }

    /**
     * @return array<string, mixed>
     */
    private function getBaseQueryArgs(): array
    {
        $queryArgs = [
            'post_type' => tdf_model_post_type(),
            'posts_per_page' => -1,
            'fields' => 'ids',
            'post_status' => PostStatus::PUBLISH,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
            'no_found_rows' => true,
        ];

        if (!empty($this->userIds)) {
            $queryArgs['author__in'] = $this->userIds;
        }

        return $queryArgs;
    }

    private function getLocationFieldKey(int $locationFieldId): string
    {
        if ($locationFieldId === 0) {
            return '';
        }

        $locationField = tdf_location_fields()->find(static function ($field) use ($locationFieldId) {
            return $field instanceof \Tangibledesign\Framework\Models\Field\LocationField
                && $field->getId() === $locationFieldId;
        });

        if (!$locationField instanceof \Tangibledesign\Framework\Models\Field\LocationField) {
            return '';
        }

        return $locationField->getKey();
    }

    /**
     * @param array<int, array<string, float>> $locations
     * @return array{features: array<int, array<string, mixed>>, pointIds: array<int, int>, mode: string, truncated: bool}
     */
    private function aggregate(
        array $locations,
        int $zoom,
        int $selectedListingId = 0,
        bool $markerClustering = true
    ): array
    {
        if (!$markerClustering) {
            return $this->aggregatePointsOnly($locations, $selectedListingId);
        }

        $mode = $this->resolveMode(count($locations), $zoom);
        $gridSize = $this->resolveGridSize($zoom, $mode);
        $render = null;

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $cells = $this->buildGrid($locations, $gridSize);
            $render = $this->renderCells($cells, $locations, $mode, $selectedListingId);

            if (count($render['features']) <= self::MAX_TOTAL_FEATURES) {
                break;
            }

            $gridSize *= 1.6;
        }

        if ($render === null) {
            return [
                'features' => [],
                'pointIds' => [],
                'mode' => $mode,
                'truncated' => false,
            ];
        }

        return [
            'features' => $render['features'],
            'pointIds' => array_values(array_unique($render['pointIds'])),
            'mode' => $mode,
            'truncated' => $render['truncated'],
        ];
    }

    /**
     * @param array<int, array<string, float>> $locations
     * @return array{features: array<int, array<string, mixed>>, pointIds: array<int, int>, mode: string, truncated: bool}
     */
    private function aggregatePointsOnly(array $locations, int $selectedListingId = 0): array
    {
        $features = [];
        $pointIds = [];
        $truncated = false;
        $index = 0;

        foreach ($this->prioritizeSelectedId(array_keys($locations), $selectedListingId) as $id) {
            $location = $locations[(int) $id];
            if ($index >= self::MAX_POINT_FEATURES) {
                $truncated = true;
                break;
            }

            $pointIds[] = (int) $id;
            $features[] = [
                'type' => 'point',
                'id' => (int) $id,
                'lat' => $location['lat'],
                'lng' => $location['lng'],
            ];

            $index++;
        }

        return [
            'features' => $features,
            'pointIds' => $pointIds,
            'mode' => self::MODE_POINTS,
            'truncated' => $truncated,
        ];
    }

    private function resolveMode(int $count, int $zoom): string
    {
        if ($count <= self::MAX_POINT_FEATURES) {
            return self::MODE_POINTS;
        }

        if ($count <= self::MAX_MIXED_FEATURES) {
            return self::MODE_MIXED;
        }

        return self::MODE_CLUSTER_ONLY;
    }

    private function resolveGridSize(int $zoom, string $mode): float
    {
        if ($zoom >= 15) {
            $base = 0.025;
        } elseif ($zoom >= 13) {
            $base = 0.05;
        } elseif ($zoom >= 11) {
            $base = 0.12;
        } elseif ($zoom >= 9) {
            $base = 0.35;
        } elseif ($zoom >= 7) {
            $base = 0.75;
        } elseif ($zoom >= 5) {
            $base = 1.6;
        } else {
            $base = 3.5;
        }

        if ($mode === self::MODE_CLUSTER_ONLY) {
            return $base * 1.8;
        }

        if ($mode === self::MODE_MIXED) {
            return $base * 1.1;
        }

        return max($base, 0.015);
    }

    /**
     * @param array<int, array<string, float>> $locations
     * @return array<string, array<string, mixed>>
     */
    private function buildGrid(array $locations, float $gridSize): array
    {
        $cells = [];

        foreach ($locations as $id => $location) {
            $latIndex = (int) floor($location['lat'] / $gridSize);
            $lngIndex = (int) floor($location['lng'] / $gridSize);
            $key = $latIndex . ':' . $lngIndex;

            if (!isset($cells[$key])) {
                $cells[$key] = [
                    'ids' => [],
                    'minLat' => $location['lat'],
                    'maxLat' => $location['lat'],
                    'minLng' => $location['lng'],
                    'maxLng' => $location['lng'],
                    'sumLat' => 0.0,
                    'sumLng' => 0.0,
                ];
            }

            $cells[$key]['ids'][] = (int) $id;
            $cells[$key]['sumLat'] += $location['lat'];
            $cells[$key]['sumLng'] += $location['lng'];
            $cells[$key]['minLat'] = min($cells[$key]['minLat'], $location['lat']);
            $cells[$key]['maxLat'] = max($cells[$key]['maxLat'], $location['lat']);
            $cells[$key]['minLng'] = min($cells[$key]['minLng'], $location['lng']);
            $cells[$key]['maxLng'] = max($cells[$key]['maxLng'], $location['lng']);
        }

        uasort($cells, static function (array $firstCell, array $secondCell) {
            return count($secondCell['ids']) <=> count($firstCell['ids']);
        });

        return $cells;
    }

    /**
     * @param int[] $ids
     * @return array<int, int>
     */
    private function prioritizeSelectedId(array $ids, int $selectedListingId): array
    {
        if ($selectedListingId < 1 || !in_array($selectedListingId, $ids, true)) {
            return $ids;
        }

        return array_merge([$selectedListingId], array_values(array_filter($ids, static function ($id) use ($selectedListingId) {
            return (int) $id !== $selectedListingId;
        })));
    }

    /**
     * @param array<string, array<string, mixed>> $cells
     * @param array<int, array<string, float>> $locations
     * @return array{features: array<int, array<string, mixed>>, pointIds: array<int, int>, truncated: bool}
     */
    private function renderCells(array $cells, array $locations, string $mode, int $selectedListingId = 0): array
    {
        $features = [];
        $pointIds = [];
        $pointBudget = self::MAX_POINT_FEATURES;
        $truncated = false;

        foreach ($cells as $cellKey => $cell) {
            $ids = $cell['ids'];
            $count = count($ids);
            $selectedInCell = $selectedListingId > 0 && in_array($selectedListingId, $ids, true);
            $expandToPoints = $this->shouldExpandToPoints($mode, $count, $selectedInCell);

            if ($expandToPoints) {
                foreach ($this->prioritizeSelectedId($ids, $selectedListingId) as $id) {
                    if ($pointBudget <= 0) {
                        $truncated = true;
                        break 2;
                    }

                    $pointBudget--;
                    $pointIds[] = (int) $id;
                    $features[] = [
                        'type' => 'point',
                        'id' => (int) $id,
                        'lat' => $locations[$id]['lat'],
                        'lng' => $locations[$id]['lng'],
                    ];
                }

                continue;
            }

            $features[] = [
                'type' => 'cluster',
                'id' => 'cluster_' . md5($cellKey . ':' . implode(',', $ids)),
                'lat' => round($cell['sumLat'] / $count, 6),
                'lng' => round($cell['sumLng'] / $count, 6),
                'count' => $count,
                'bounds' => [
                    'swLat' => round($cell['minLat'], 6),
                    'swLng' => round($cell['minLng'], 6),
                    'neLat' => round($cell['maxLat'], 6),
                    'neLng' => round($cell['maxLng'], 6),
                ],
            ];
        }

        return [
            'features' => $features,
            'pointIds' => $pointIds,
            'truncated' => $truncated,
        ];
    }

    private function shouldExpandToPoints(string $mode, int $count, bool $selectedInCell): bool
    {
        if ($selectedInCell) {
            return true;
        }

        if ($mode === self::MODE_POINTS) {
            return true;
        }

        if ($mode === self::MODE_MIXED) {
            return $count <= 3;
        }

        return $count === 1;
    }

    /**
     * @param int[] $ids
     * @return array<int, int>
     */
    private function getResultPages(array $ids, int $perPage): array
    {
        if ($perPage < 1 || empty($ids)) {
            return [];
        }

        $pages = [];
        foreach (array_values($ids) as $index => $id) {
            $pages[(int) $id] = (int) floor($index / $perPage) + 1;
        }

        return $pages;
    }

    /**
     * @param int[] $pointIds
     * @return array<int, array<string, mixed>>
     */
    private function getPointMarkers(array $pointIds): array
    {
        if (empty($pointIds)) {
            return [];
        }

        $models = tdf_query_models()
            ->in($pointIds)
            ->orderByIn()
            ->get();

        $markers = [];
        foreach ($models as $model) {
            if (!$model instanceof Model) {
                continue;
            }

            $markers[$model->getId()] = $this->formatter->formatMarker($model);
        }

        return $markers;
    }
}
