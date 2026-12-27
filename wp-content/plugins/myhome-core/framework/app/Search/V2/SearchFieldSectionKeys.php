<?php

namespace Tangibledesign\Framework\Search\V2;

class SearchFieldSectionKeys
{
    public const TOP_BAR = 'top_bar';
    public const QUICK_FILTERS = 'quick_filters';
    public const MORE_FILTERS = 'more_filters';

    public static function all(): array
    {
        return [
            self::TOP_BAR,
            self::QUICK_FILTERS,
            self::MORE_FILTERS,
        ];
    }
}
