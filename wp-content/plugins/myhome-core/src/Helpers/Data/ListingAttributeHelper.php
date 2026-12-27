<?php

namespace Tangibledesign\MyHome\Helpers\Data;

use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Field\Field;
use Tangibledesign\Framework\Models\Field\Helpers\SimpleTextValue;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\MyHome\Enums\ListingAttributeType;

class ListingAttributeHelper
{
    private ?Model $listing;

    public function __construct(Model $listing)
    {
        $this->listing = $listing;
    }

    public function getAttributesValues(array $attributesTypes): Collection
    {
        $values = tdf_collect();

        foreach ($attributesTypes as $attributesTypeData) {
            $type = $attributesTypeData['type'] ?? '';
            if (empty($type)) {
                continue;
            }

            $values[$type] = $this->getAttributeValue($type, $attributesTypeData);
        }

        return $values->filter(static function ($value) {
            return !empty($value);
        });
    }

    public function getAttributeValue(string $attributeType, array $data): string
    {
        return match ($attributeType) {
            ListingAttributeType::ADDRESS => $this->getAddress($data),
            ListingAttributeType::USER => $this->getUser(),
            ListingAttributeType::PUBLISHED_DATE => $this->listing->getPublishDate(),
            ListingAttributeType::PUBLISHED_DATE_DIFF => $this->listing->getPublishDateDiff(),
            ListingAttributeType::VIEWS => $this->listing->getViews(),
            ListingAttributeType::ACCOUNT_TYPE => $this->getAccountType(),
            ListingAttributeType::UPDATED_DATE => $this->listing->getModifiedDate(),
            default => '',
        };
    }

    private function getAddress(array $data): string
    {
        $addressType = $data['address_type'] ?? '';
        if ($addressType === 'user_location') {
            $user = $this->listing->getUser();
            if ($user) {
                return $user->getAddress();
            }
        }

        $field = tdf_ordered_fields()->find(static function ($field) use ($addressType) {
            /* @var Field $field */
            return $field->getKey() === $addressType;
        });

        if (!$field instanceof SimpleTextValue) {
            return '';
        }

        return implode(', ', $field->getSimpleTextValue($this->listing));
    }

    private function getUser(): string
    {
        $user = $this->listing->getUser();
        if ($user === null) {
            return '';
        }

        return $user->getDisplayName();
    }

    private function getAccountType(): string
    {
        $user = $this->listing->getUser();
        if (!$user) {
            return '';
        }

        return $user->getDisplayAccountType();
    }
}