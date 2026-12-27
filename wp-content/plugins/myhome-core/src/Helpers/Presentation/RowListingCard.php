<?php

namespace Tangibledesign\MyHome\Helpers\Presentation;

use Tangibledesign\Framework\Core\Collection;

class RowListingCard extends ListingCard
{
    public function getAdditionalAttributesValues(): Collection
    {
        return $this->fetchAdditionalAttributesValues(
            tdf_app('card_row_additional_details_types')
        );
    }

    public function getRatingData(): array
    {
        return $this->fetchRatingData('card_row_rating_type') + [
                'show_count' => tdf_app('card_row_show_ratings_count'),
            ];
    }
}