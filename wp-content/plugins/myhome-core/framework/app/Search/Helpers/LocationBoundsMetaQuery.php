<?php

namespace Tangibledesign\Framework\Search\Helpers;

use Tangibledesign\Framework\Models\Field\LocationField;

class LocationBoundsMetaQuery
{
    public static function build(
        string $fieldKey,
        float $swLat,
        float $neLat,
        float $swLng,
        float $neLng
    ): array {
        $metaQuery = [
            'relation' => 'AND',
            [
                'key' => $fieldKey . '_' . LocationField::LAT,
                'compare' => 'BETWEEN',
                'value' => [$swLat, $neLat],
                'type' => 'DECIMAL(10,6)',
            ],
        ];

        if ($swLng <= $neLng) {
            $metaQuery[] = self::createLongitudeBetweenClause($fieldKey, $swLng, $neLng);

            return $metaQuery;
        }

        $metaQuery[] = [
            'relation' => 'OR',
            self::createLongitudeBetweenClause($fieldKey, $swLng, 180.0),
            self::createLongitudeBetweenClause($fieldKey, -180.0, $neLng),
        ];

        return $metaQuery;
    }

    private static function createLongitudeBetweenClause(string $fieldKey, float $minLng, float $maxLng): array
    {
        return [
            'key' => $fieldKey . '_' . LocationField::LNG,
            'compare' => 'BETWEEN',
            'value' => [$minLng, $maxLng],
            'type' => 'DECIMAL(10,6)',
        ];
    }
}
