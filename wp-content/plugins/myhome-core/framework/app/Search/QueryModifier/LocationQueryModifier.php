<?php

namespace Tangibledesign\Framework\Search\Query;

use Tangibledesign\Framework\Search\Helpers\LocationBoundsMetaQuery;
use Tangibledesign\Framework\Search\Helpers\QueryModels;
use Tangibledesign\Framework\Search\QueryModifier\QueryModifier;
use Tangibledesign\Framework\Search\SearchResultsModifier;
use Tangibledesign\Framework\Search\SearchUrlModifier;
use Tangibledesign\Framework\Models\Field\LocationField;

class LocationQueryModifier extends QueryModifier implements SearchUrlModifier, SearchResultsModifier
{
    use QueryModels;

    private const DRAW_POLYGON_PLACE_ID = 'draw_polygon';
    private const DRAW_COMMITTED_POLYGON_POINT_LIMIT = 24;

    /**
     * @var LocationField
     */
    private $field;

    public function __construct(LocationField $locationField)
    {
        $this->field = $locationField;
    }

    public function geSearchUrlPartials(array $filters, array $params): string
    {
        $filter = $this->getFilter($this->field->getKey(), $filters);
        if (!$filter || empty($filter['values'])) {
            return '';
        }

        $slug = $this->field->getSlug();
        $value = $filter['values'][0];

        if (($value['placeId'] ?? '') === self::DRAW_POLYGON_PLACE_ID) {
            $polygonUrlPartial = $this->getPolygonSearchUrlPartial($value, $slug);

            return !empty($polygonUrlPartial) ? $polygonUrlPartial : '';
        }

        if (!isset($value['placeId'], $value['swLat'], $value['swLng'], $value['neLat'], $value['neLng'])) {
            return '';
        }

        $urlPartial = $slug . '-' . tdf_slug('place-id') . '=' . $value['placeId']
            . '&' . $slug . '-' . tdf_slug('sw-lat') . '=' . $value['swLat']
            . '&' . $slug . '-' . tdf_slug('sw-lng') . '=' . $value['swLng']
            . '&' . $slug . '-' . tdf_slug('ne-lat') . '=' . $value['neLat']
            . '&' . $slug . '-' . tdf_slug('ne-lng') . '=' . $value['neLng'];

        $radiusUrlPartial = $this->getRadiusSearchUrlPartial($filters);
        if (!empty($urlPartial) && !empty($radiusUrlPartial)) {
            $urlPartial .= '&' . $radiusUrlPartial;
        }

        return $urlPartial;
    }

    private function getPolygonSearchUrlPartial(array $value, string $slug): string
    {
        $polygon = $this->finalizeCommittedPolygon($value['polygon'] ?? []);
        if (count($polygon) < 3) {
            return '';
        }

        $polygonValue = implode(';', array_map(static function (array $point) {
            return $point[0] . ',' . $point[1];
        }, $polygon));

        return $slug . '-' . tdf_slug('place-id') . '=' . self::DRAW_POLYGON_PLACE_ID
            . '&' . $slug . '-' . tdf_slug('polygon') . '=' . $polygonValue;
    }

    private function getRadiusSearchUrlPartial(array $filters): string
    {
        $filter = $this->getFilter($this->field->getKey() . '_radius', $filters);
        if (!$filter || empty($filter['values'])) {
            return '';
        }

        return $this->field->getSlug() . '-' . tdf_slug('radius') . '=' . $filter['values'][0];
    }

    /**
     * @param string $postType
     * @param array $filters
     * @return array|false
     */
    public function getModelIds(string $postType, array $filters)
    {
        $filter = $this->getFilter($this->field->getKey(), $filters);
        if (!$filter || empty($filter['values'])) {
            return false;
        }

        $value = $filter['values'][0];
        if (($value['placeId'] ?? '') === self::DRAW_POLYGON_PLACE_ID) {
            return $this->getPolygonModelIds($postType, $value);
        }

        if (!isset($value['swLat'], $value['swLng'], $value['neLat'], $value['neLng'])) {
            return false;
        }

        return $this->queryModels($postType, [
            'meta_query' => $this->getBoundsMetaQuery(
                (double) $value['swLat'],
                (double) $value['neLat'],
                (double) $value['swLng'],
                (double) $value['neLng']
            ),
        ]);
    }

    private function getPolygonModelIds(string $postType, array $value)
    {
        $polygon = $this->finalizeCommittedPolygon($value['polygon'] ?? []);
        if (count($polygon) < 3) {
            return false;
        }

        $bounds = $this->getPolygonBounds($polygon);
        if (empty($bounds)) {
            return false;
        }

        $candidateIds = $this->queryModels($postType, [
            'meta_query' => $this->getBoundsMetaQuery(
                $bounds['minLat'],
                $bounds['maxLat'],
                $bounds['minLng'],
                $bounds['maxLng']
            ),
        ]);

        if ($candidateIds === false || empty($candidateIds)) {
            return $candidateIds;
        }

        $locationFieldKey = $this->field->getKey();

        return array_values(array_filter($candidateIds, function ($modelId) use ($polygon, $locationFieldKey) {
            $lat = (float) get_post_meta($modelId, $locationFieldKey . '_' . LocationField::LAT, true);
            $lng = (float) get_post_meta($modelId, $locationFieldKey . '_' . LocationField::LNG, true);

            return $this->pointInPolygon([$lng, $lat], $polygon);
        }));
    }

    private function getBoundsMetaQuery(float $swLat, float $neLat, float $swLng, float $neLng): array
    {
        return LocationBoundsMetaQuery::build($this->field->getKey(), $swLat, $neLat, $swLng, $neLng);
    }

    public function getFiltersFromUrl(): array
    {
        $value = $this->getPolygonFilterValueFromUrl();
        if (!empty($value)) {
            return [[
                'key' => $this->field->getKey(),
                'values' => [$value],
                'type' => 'location',
            ]];
        }

        $value = [];

        foreach ($this->getParams() as $key => $slug) {
            if ($key === 'polygon') {
                continue;
            }

            if (empty($_GET[$slug])) {
                return [];
            }

            $value[$key] = $_GET[$slug];
        }

        $filters = [
            [
                'key' => $this->field->getKey(),
                'values' => [$value],
                'type' => 'location',
            ]
        ];

        $radiusFilter = $this->getRadiusFilter();
        if ($radiusFilter) {
            $filters[] = $radiusFilter;
        }

        return $filters;
    }

    private function getPolygonFilterValueFromUrl(): array
    {
        $params = $this->getParams();
        $placeId = $params['placeId'];
        $polygon = $params['polygon'];

        if (empty($_GET[$placeId]) || $_GET[$placeId] !== self::DRAW_POLYGON_PLACE_ID || empty($_GET[$polygon])) {
            return [];
        }

        $coordinates = array_values(array_filter(array_map(static function ($pair) {
            $parts = array_map('trim', explode(',', (string) $pair));
            if (count($parts) !== 2 || $parts[0] === '' || $parts[1] === '') {
                return null;
            }

            return [(double) $parts[0], (double) $parts[1]];
        }, explode(';', (string) $_GET[$polygon]))));

        $coordinates = $this->finalizeCommittedPolygon($coordinates);
        if (count($coordinates) < 3) {
            return [];
        }

        return [
            'placeId' => self::DRAW_POLYGON_PLACE_ID,
            'polygon' => $coordinates,
        ];
    }

    private function getRadiusFilter(): array
    {
        $slug = $this->field->getSlug() . '-' . tdf_slug('radius');
        if (empty($_GET[$slug])) {
            return $this->getDefaultRadiusFilter();
        }

        $radius = (int)$_GET[$slug];
        if (empty($radius)) {
            return $this->getDefaultRadiusFilter();
        }

        return [
            'key' => $this->field->getKey() . '_radius',
            'values' => [$radius],
            'type' => 'radius',
        ];
    }

    private function getDefaultRadiusFilter(): array
    {
        return [
            'key' => $this->field->getKey() . '_radius',
            'values' => [tdf_settings()->getDefaultMapRadiusValue()],
            'type' => 'radius',
        ];
    }

    private function getParams(): array
    {
        $fieldSlug = $this->field->getSlug();

        return [
            'placeId' => $fieldSlug . '-' . tdf_slug('place-id'),
            'swLat' => $fieldSlug . '-' . tdf_slug('sw-lat'),
            'swLng' => $fieldSlug . '-' . tdf_slug('sw-lng'),
            'neLat' => $fieldSlug . '-' . tdf_slug('ne-lat'),
            'neLng' => $fieldSlug . '-' . tdf_slug('ne-lng'),
            'polygon' => $fieldSlug . '-' . tdf_slug('polygon'),
        ];
    }

    private function normalizePolygon($polygon): array
    {
        if (!is_array($polygon)) {
            return [];
        }

        $normalized = array_values(array_filter(array_map(static function ($point) {
            if (!is_array($point) || count($point) < 2) {
                return null;
            }

            if (!is_numeric($point[0]) || !is_numeric($point[1])) {
                return null;
            }

            return [(double) $point[0], (double) $point[1]];
        }, $polygon)));

        if (count($normalized) > 1) {
            $firstPoint = $normalized[0];
            $lastPoint = $normalized[count($normalized) - 1];

            if ($firstPoint[0] === $lastPoint[0] && $firstPoint[1] === $lastPoint[1]) {
                array_pop($normalized);
            }
        }

        return count($normalized) >= 3 ? $normalized : [];
    }

    private function finalizeCommittedPolygon($polygon): array
    {
        $normalizedPolygon = $this->normalizePolygon($polygon);
        if (count($normalizedPolygon) <= self::DRAW_COMMITTED_POLYGON_POINT_LIMIT) {
            return $normalizedPolygon;
        }

        return $this->samplePolygonPoints($normalizedPolygon, self::DRAW_COMMITTED_POLYGON_POINT_LIMIT);
    }

    private function samplePolygonPoints(array $polygon, int $maxPoints): array
    {
        if (count($polygon) <= $maxPoints) {
            return $polygon;
        }

        $lastIndex = count($polygon) - 1;
        $step = $lastIndex / ($maxPoints - 1);
        $sampledPolygon = [$polygon[0]];

        for ($index = 1; $index < $maxPoints - 1; $index++) {
            $pointIndex = max(1, min($lastIndex - 1, (int) round($index * $step)));
            $point = $polygon[$pointIndex];
            $previousPoint = $sampledPolygon[count($sampledPolygon) - 1];

            if ($previousPoint[0] === $point[0] && $previousPoint[1] === $point[1]) {
                continue;
            }

            $sampledPolygon[] = $point;
        }

        $lastPoint = $polygon[$lastIndex];
        $previousPoint = $sampledPolygon[count($sampledPolygon) - 1];

        if ($previousPoint[0] !== $lastPoint[0] || $previousPoint[1] !== $lastPoint[1]) {
            $sampledPolygon[] = $lastPoint;
        }

        return count($sampledPolygon) >= 3 ? array_values($sampledPolygon) : [];
    }

    private function getPolygonBounds(array $polygon): array
    {
        if (count($polygon) < 3) {
            return [];
        }

        $lngValues = array_column($polygon, 0);
        $latValues = array_column($polygon, 1);

        return [
            'minLng' => (double) min($lngValues),
            'maxLng' => (double) max($lngValues),
            'minLat' => (double) min($latValues),
            'maxLat' => (double) max($latValues),
        ];
    }

    private function pointInPolygon(array $point, array $polygon): bool
    {
        $inside = false;
        $pointsCount = count($polygon);
        $j = $pointsCount - 1;

        for ($i = 0; $i < $pointsCount; $i++) {
            $pointI = $polygon[$i];
            $pointJ = $polygon[$j];

            if ($this->pointIsOnSegment($point, $pointJ, $pointI)) {
                return true;
            }

            $intersects = (($pointI[1] > $point[1]) !== ($pointJ[1] > $point[1]))
                && ($point[0] < (($pointJ[0] - $pointI[0]) * ($point[1] - $pointI[1]) / (($pointJ[1] - $pointI[1]) ?: PHP_FLOAT_EPSILON)) + $pointI[0]);

            if ($intersects) {
                $inside = !$inside;
            }

            $j = $i;
        }

        return $inside;
    }

    private function pointIsOnSegment(array $point, array $segmentStart, array $segmentEnd): bool
    {
        $crossProduct = ($point[1] - $segmentStart[1]) * ($segmentEnd[0] - $segmentStart[0])
            - ($point[0] - $segmentStart[0]) * ($segmentEnd[1] - $segmentStart[1]);

        if (abs($crossProduct) > 0.0000001) {
            return false;
        }

        $dotProduct = ($point[0] - $segmentStart[0]) * ($segmentEnd[0] - $segmentStart[0])
            + ($point[1] - $segmentStart[1]) * ($segmentEnd[1] - $segmentStart[1]);

        if ($dotProduct < 0) {
            return false;
        }

        $squaredLength = (($segmentEnd[0] - $segmentStart[0]) ** 2) + (($segmentEnd[1] - $segmentStart[1]) ** 2);

        return $dotProduct <= $squaredLength;
    }
}
