<?php

namespace Tangibledesign\MyHome\Helpers\Presentation;

use Tangibledesign\Framework\Core\Collection;

class RegularListingCard extends ListingCard
{
    public function getAdditionalAttributesValues(): Collection
    {
        return $this->fetchAdditionalAttributesValues(
            tdf_app('card_regular_additional_details_types')
        );
    }

    public function getRatingData(): array
    {
        return $this->fetchRatingData('card_regular_rating_type') + [
                'show_count' => tdf_app('card_regular_show_ratings_count'),
            ];
    }
}