<?php

namespace Tangibledesign\Framework\Search\V2;

use Tangibledesign\Framework\Models\Model;

class SearchPopupDetailsService
{
    private SearchResultItemFormatter $formatter;

    public function __construct(SearchResultItemFormatter $formatter)
    {
        $this->formatter = $formatter;
    }

    public function get(int $listingId, int $resultPage = 0): array
    {
        if ($listingId < 1) {
            return [];
        }

        $model = tdf_post_factory()->create($listingId);
        if (!$model instanceof Model) {
            return [];
        }

        return $this->formatter->formatPopup($model, $resultPage);
    }
}
