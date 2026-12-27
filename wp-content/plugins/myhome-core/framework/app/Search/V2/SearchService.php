<?php

namespace Tangibledesign\Framework\Search\V2;

use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Field\LocationField;
use Tangibledesign\Framework\Models\Field\TaxonomyField;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\Framework\Models\Post\PostStatus;
use Tangibledesign\Framework\Search\SearchResultsViewHelper;
use Tangibledesign\Framework\Search\Query\TaxonomyQueryModifier;
use Tangibledesign\Framework\Search\SearchParamsModifier;
use Tangibledesign\Framework\Search\SearchResultsModifier;
use WP_Query;

class SearchService
{
    private SearchResultItemFormatter $formatter;
    private SearchResultsViewHelper $resultsViewHelper;

    /**
     * @var int[]|null
     */
    private ?array $initialModelIds = null;

    /**
     * @var int[]|null
     */
    private ?array $locationExcludedModelIds = null;

    /**
     * @var int[]|null
     */
    private ?array $allPublishedModelIds = null;

    private ?int $count = null;

    private array $userIds = [];

    private ?LocationField $locationField = null;

    /**
     * @var array<string, mixed>
     */
    private static array $cache = [];

    public function __construct(SearchResultItemFormatter $formatter, SearchResultsViewHelper $resultsViewHelper)
    {
        $this->formatter = $formatter;
        $this->resultsViewHelper = $resultsViewHelper;
    }

    public function search(SearchRequest $request): array
    {
        $this->reset($request);

        $filters = $request->getNormalizedFilters();
        $params = $request->getQueryParams();
        $url = $this->resultsViewHelper->buildUrl(
            $request->getFilters(),
            $params
        );
        $url = $this->appendMapViewportQueryArgs($url, $request);

        $modelIds = $this->getModelIds(tdf_app('search_results_modifiers'), $filters, $params, true);
        if ($modelIds === false) {
            return [
                'query' => $request->toArray(),
                'results' => [],
                'markers' => [],
                'termCounts' => [],
                'renderedResultsHtml' => '',
                'url' => $url,
                'pagination' => [
                    'page' => $request->getPage(),
                    'perPage' => $request->getPerPage(),
                    'totalItems' => 0,
                    'totalPages' => 0,
                ],
            ];
        }

        $models = $this->fetchModels($modelIds);

        return [
            'query' => $request->toArray(),
            'results' => $models->map(function (Model $model) {
                return $this->formatter->format($model);
            })->values(),
            'markers' => $models->map(function (Model $model) {
                return $this->formatter->formatMarker($model);
            })->filter(static function ($marker) {
                return $marker['location'] !== false;
            })->values(),
            'termCounts' => $this->getTermsCount($filters),
            'renderedResultsHtml' => $this->resultsViewHelper->renderView(
                $modelIds,
                SearchResultsViewHelper::VIEW_CARD,
                SearchResultsViewHelper::VIEW_CARD
            ),
            'url' => $url,
            'pagination' => [
                'page' => $request->getPage(),
                'perPage' => $request->getPerPage(),
                'totalItems' => $this->getCount(),
                'totalPages' => $request->getPerPage() > 0
                    ? (int) ceil($this->getCount() / $request->getPerPage())
                    : 0,
            ],
        ];
    }

    private function reset(SearchRequest $request): void
    {
        $this->count = null;
        $this->initialModelIds = null;
        $this->locationExcludedModelIds = null;
        $this->allPublishedModelIds = null;
        $this->userIds = $request->getUserIds();
        $this->locationField = $request->getLocationField();
    }

    private function appendMapViewportQueryArgs(string $url, SearchRequest $request): string
    {
        if (!$request->isViewportSearchEnabled() || !$request->hasBounds()) {
            return $url;
        }

        $viewportArgs = [
            SearchRequest::MAP_VIEWPORT_FLAG => 1,
            SearchRequest::MAP_VIEWPORT_SW_LAT => $request->getBounds()['swLat'],
            SearchRequest::MAP_VIEWPORT_SW_LNG => $request->getBounds()['swLng'],
            SearchRequest::MAP_VIEWPORT_NE_LAT => $request->getBounds()['neLat'],
            SearchRequest::MAP_VIEWPORT_NE_LNG => $request->getBounds()['neLng'],
        ];

        if ($request->hasMapViewportCenter()) {
            $viewportArgs[SearchRequest::MAP_VIEWPORT_CENTER_LAT] = $request->getMapViewportCenter()['lat'];
            $viewportArgs[SearchRequest::MAP_VIEWPORT_CENTER_LNG] = $request->getMapViewportCenter()['lng'];
        }

        if ($request->getMapViewportZoom() > 0) {
            $viewportArgs[SearchRequest::MAP_VIEWPORT_ZOOM] = $request->getMapViewportZoom();
        }

        $query = http_build_query($viewportArgs);
        if ($query === '') {
            return $url;
        }

        if ($url === '') {
            return '?' . $query;
        }

        return $url . (str_contains($url, '?') ? '&' : '?') . $query;
    }

    /**
     * @param Collection|SearchResultsModifier[] $searchResultsModifiers
     * @param array $filters
     * @param array $params
     * @return int[]|false
     */
    private function getModelIds(Collection $searchResultsModifiers, array $filters, array $params = [], bool $setCount = false)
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

        return $this->applyParams($modelIds, $params, $setCount);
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
     * @param int[] $modelIds
     * @return int[]
     */
    private function applyParams(array $modelIds, array $params, bool $setCount = false): array
    {
        $args = [
            'post_type' => tdf_model_post_type(),
            'post__in' => $modelIds,
            'posts_per_page' => -1,
            'post_status' => PostStatus::PUBLISH,
            'fields' => 'ids',
            'author__in' => $this->userIds,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ];

        $excludedIds = array_merge(
            tdf_app('models_excluded_from_search'),
            $this->getModelIdsExcludedByLocationField()
        );

        if (!empty($args['post__in']) && !empty($excludedIds)) {
            $args['post__in'] = array_values(array_filter($args['post__in'], static function ($id) use ($excludedIds) {
                return !in_array($id, $excludedIds, true);
            }));
        }

        $args['post__not_in'] = apply_filters(tdf_prefix() . '/search/excluded', $excludedIds);

        foreach (tdf_app('search_params_modifiers') as $searchParamModifier) {
            if (!$searchParamModifier instanceof SearchParamsModifier) {
                continue;
            }

            $args = $searchParamModifier->applyParams($args, $params) + $args;
        }

        $cacheKey = md5(json_encode($args));
        if (!isset(self::$cache[$cacheKey])) {
            $query = new WP_Query($args);
            self::$cache[$cacheKey] = $query->posts;

            if ($setCount) {
                self::$cache[$cacheKey . '_count'] = $query->found_posts;
            }
        }

        if ($setCount) {
            $this->count = (int) (self::$cache[$cacheKey . '_count'] ?? count(self::$cache[$cacheKey]));
        }

        return self::$cache[$cacheKey];
    }

    /**
     * @param array $filters
     * @return array
     */
    private function getTermsCount(array $filters = []): array
    {
        $allTerms = [];

        tdf_taxonomy_fields()->each(function ($taxonomy) use (&$allTerms, $filters) {
            /* @var TaxonomyField $taxonomy */
            $searchFilters = tdf_app('search_results_modifiers')
                ->filter(static function ($searchFilter) use ($taxonomy) {
                    if (!$searchFilter instanceof TaxonomyQueryModifier) {
                        return true;
                    }

                    $searchFilterTaxonomy = $searchFilter->getField();

                    return !(
                        ($searchFilterTaxonomy->getId() === $taxonomy->getId() && ($taxonomy->isSearchLoginOr() || $taxonomy->isMultilevel()))
                        || $searchFilterTaxonomy->isParentTaxonomy($taxonomy)
                    );
                });

            $taxonomyModelIds = $this->getModelIds($searchFilters, $filters);
            $allTerms = array_merge(
                $allTerms,
                $this->getTermsCountForTaxonomy($taxonomy, $taxonomyModelIds)
            );
        });

        return $allTerms;
    }

    /**
     * @param TaxonomyField $taxonomy
     * @param int[]|false $modelIds
     */
    private function getTermsCountForTaxonomy(TaxonomyField $taxonomy, $modelIds = []): array
    {
        if ($modelIds === false) {
            $modelIds = $this->getAllPublishedModelIds();
        }

        $modelIdsString = implode(',', $modelIds);
        $cacheKey = tdf_prefix() . '_v2_cache_' . $taxonomy->getKey() . '_' . md5($modelIdsString) . '_count';
        if (isset(self::$cache[$cacheKey])) {
            return self::$cache[$cacheKey];
        }

        global $wpdb;

        if (empty($modelIds)) {
            $sql = "
                SELECT tt.term_id as id, COUNT(tr.term_taxonomy_id) as count FROM {$wpdb->posts} p
                    LEFT OUTER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
                    LEFT OUTER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
                WHERE tt.taxonomy = '" . esc_sql($taxonomy->getKey()) . "' AND p.post_status = 'publish'
                GROUP BY tr.term_taxonomy_id
            ";

            $terms = $wpdb->get_results($sql);
        } else {
            $terms = $this->fetchTermsCount($taxonomy, $modelIds);
        }

        if (!is_array($terms)) {
            return [
                [
                    'id' => $taxonomy->getKey(),
                    'count' => count($modelIds),
                ],
            ];
        }

        $output = tdf_collect($terms)->map(static function ($term) {
            return [
                'id' => (int) $term->id,
                'count' => (int) $term->count,
            ];
        })->values();

        $output[] = [
            'id' => $taxonomy->getKey(),
            'count' => count($modelIds),
        ];

        self::$cache[$cacheKey] = $output;

        return $output;
    }

    private function fetchTermsCount(TaxonomyField $taxonomy, array $modelIds)
    {
        global $wpdb;

        $sql = "
            SELECT tt.term_id as id, COUNT(tr.term_taxonomy_id) as count
            FROM {$wpdb->term_relationships} tr
                LEFT OUTER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
            WHERE tt.taxonomy = '" . esc_sql($taxonomy->getKey()) . "'
                AND tr.object_id IN (" . implode(',', array_map('intval', $modelIds)) . ")
            GROUP BY tr.term_taxonomy_id
        ";

        return $wpdb->get_results($sql);
    }

    private function fetchModels(array $modelIds): Collection
    {
        return tdf_query_models()
            ->in($modelIds)
            ->orderByIn()
            ->get();
    }

    private function getCount(): int
    {
        return $this->count ?? 0;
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
            $this->initialModelIds = [];
            return $this->initialModelIds;
        }

        $this->initialModelIds = (new WP_Query([
            'post_type' => tdf_model_post_type(),
            'posts_per_page' => -1,
            'fields' => 'ids',
            'post_status' => PostStatus::PUBLISH,
            'author__in' => $this->userIds,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
            'no_found_rows' => true,
        ]))->posts;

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

        $this->allPublishedModelIds = (new WP_Query([
            'post_type' => tdf_model_post_type(),
            'posts_per_page' => -1,
            'fields' => 'ids',
            'post_status' => PostStatus::PUBLISH,
            'author__in' => $this->userIds,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
            'no_found_rows' => true,
        ]))->posts;

        return $this->allPublishedModelIds;
    }

    /**
     * @return int[]
     */
    private function getModelIdsExcludedByLocationField(): array
    {
        if ($this->locationExcludedModelIds !== null) {
            return $this->locationExcludedModelIds;
        }

        if (!$this->locationField instanceof LocationField) {
            $this->locationExcludedModelIds = [];
            return $this->locationExcludedModelIds;
        }

        $locationFieldKey = $this->locationField->getKey();

        $this->locationExcludedModelIds = (new WP_Query([
            'post_type' => tdf_model_post_type(),
            'posts_per_page' => -1,
            'fields' => 'ids',
            'post_status' => PostStatus::PUBLISH,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
            'no_found_rows' => true,
            'meta_query' => [
                'relation' => 'OR',
                [
                    'relation' => 'AND',
                    [
                        'key' => $locationFieldKey . '_lat',
                        'compare' => 'NOT EXISTS',
                    ],
                    [
                        'key' => $locationFieldKey . '_lng',
                        'compare' => 'NOT EXISTS',
                    ],
                ],
                [
                    'relation' => 'AND',
                    [
                        'key' => $locationFieldKey . '_lat',
                        'value' => '0',
                    ],
                    [
                        'key' => $locationFieldKey . '_lng',
                        'value' => '0',
                    ],
                ],
            ],
        ]))->posts;

        return $this->locationExcludedModelIds;
    }
}
