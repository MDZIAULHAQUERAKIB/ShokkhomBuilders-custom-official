<?php

namespace Tangibledesign\MyHome\Helpers\Presentation;

use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Field\PriceField;
use Tangibledesign\Framework\Models\Field\SalaryField;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\MyHome\Helpers\Data\ListingAttributeHelper;

abstract class ListingCard
{
    protected ?Model $listing;

    private ?bool $showFeatured;

    public function __construct(Model $listing, array $settings = [])
    {
        $this->listing = $listing;

        $this->showFeatured = empty($settings['hide_featured']);
    }

    public function getMainValue(): string
    {
        foreach (tdf_app('card_main_value_fields') as $mainValueField) {
            /* @var PriceField|SalaryField $mainValueField */
            $value = $mainValueField->getValueByCurrency($this->listing);
            if (!empty($value)) {
                return $value;
            }
        }

        return '';
    }

    public function getAttributes(): array
    {
        return $this->getAttributeData('card_attribute_fields');
    }

    public function getRowAttributes(): array
    {
        return $this->getAttributeData('row_attribute_fields');
    }

    protected function fetchAdditionalAttributesValues(array $attributeTypes): Collection
    {
        return (new ListingAttributeHelper($this->listing))->getAttributesValues($attributeTypes);
    }

    private function getAttributeData(string $attributeType): array
    {
        $attributes = tdf_collect();

        foreach (tdf_app($attributeType) as $fieldData) {
            $values = $fieldData['field']->getSimpleTextValue($this->listing);

            foreach ($values as $value) {
                if (empty($value)) {
                    continue;
                }

                $attributes[] = [
                    'icon' => $fieldData['icon'],
                    'text_before' => $fieldData['text_before'] ?? '',
                    'value' => $value,
                    'text_after' => $fieldData['text_after'] ?? '',
                ];
            }
        }

        return $attributes->values();
    }

    public function showFeatured(): bool
    {
        return $this->showFeatured;
    }

    protected function fetchRatingData(string $settingKey): array
    {
        if (tdf_app($settingKey) === 'user') {
            return $this->getUserRatingData();
        }

        return [
            'rating' => $this->listing->getRating(),
            'raw_rating' => $this->listing->getRawRating(),
            'rating_count' => $this->listing->getReviewNumber(),
        ];
    }

    protected function getUserRatingData(): array
    {
        $user = $this->listing->getUser();
        if (!$user) {
            return [
                'rating' => 0,
                'raw_rating' => 0,
                'rating_count' => 0,
            ];
        }

        return [
            'rating' => $user->getRating(),
            'raw_rating' => $user->getRawRating(),
            'rating_count' => $user->getReviewNumber(),
        ];
    }
}