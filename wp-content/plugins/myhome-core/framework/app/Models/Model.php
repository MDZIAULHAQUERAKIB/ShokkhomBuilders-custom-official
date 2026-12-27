<?php

namespace Tangibledesign\Framework\Models;

use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Interfaces\HasReviewsInterface;
use Tangibledesign\Framework\Models\Field\Fieldable;
use Tangibledesign\Framework\Models\Field\GalleryField;
use Tangibledesign\Framework\Models\Field\LocationField;
use Tangibledesign\Framework\Models\Field\PriceField;
use Tangibledesign\Framework\Models\Field\SalaryField;
use Tangibledesign\Framework\Models\Field\TaxonomyField;
use Tangibledesign\Framework\Models\Field\TextField;
use Tangibledesign\Framework\Models\Helpers\CanBeBumped;
use Tangibledesign\Framework\Models\Helpers\HasRevealPhoneCounter;
use Tangibledesign\Framework\Models\Helpers\HasViews;
use Tangibledesign\Framework\Models\Helpers\HasViewsInterface;
use Tangibledesign\Framework\Models\Post\PostModel;
use Tangibledesign\Framework\Models\Post\PostStatus;
use Tangibledesign\Framework\Models\Template\Templatable;
use Tangibledesign\Framework\Models\Term\CustomTerm;
use Tangibledesign\Framework\Traits\HasReviewsTrait;

class Model extends PostModel implements Fieldable, Templatable, HasViewsInterface, HasReviewsInterface
{
    use HasViews;
    use HasRevealPhoneCounter;
    use CanBeBumped;
    use HasReviewsTrait;

    public const VIEWS = 'views';
    public const PHONE_REVEALS = 'phone_reveals';
    public const FEATURED = 'featured';
    public const APPROVED = 'approved';
    public const UPDATE_PUBLISH_DATE = 'update_publish_date';

    public function getName(): string
    {
        return apply_filters(tdf_prefix() . '/model/name', parent::getName(), $this);
    }

    public function isFeatured(): bool
    {
        return !empty($this->getMeta(self::FEATURED));
    }

    public function setFeatured($isFeatured): void
    {
        $this->setMeta(self::FEATURED, (int)$isFeatured);
    }

    public function getEditUrl(string $type = 'normal'): string
    {
        $url = get_edit_post_link($this->getId(), '');
        if (!is_string($url) || $url === '') {
            return $this->getUrl();
        }

        return $url;
    }

    public function setApproved(int $approved): void
    {
        $this->setMeta(self::APPROVED, $approved);
    }

    public function isApproved(): bool
    {
        return !empty((int)$this->getMeta(self::APPROVED));
    }

    public function getAddress(): string
    {
        $address = [];

        $locationFields = tdf_app('card_location_field');
        if (empty($locationFields)) {
            return '';
        }

        foreach ($locationFields as $field) {
            if ($field === 'user_location') {
                $address[] = apply_filters(tdf_prefix() . '/listing/address', $this->getUserLocation(), $this);
            } elseif ($field instanceof TextField) {
                $address[] = apply_filters(tdf_prefix() . '/listing/address', $field->getValue($this), $this);
            } elseif ($field instanceof LocationField) {
                $address[] = apply_filters(tdf_prefix() . '/listing/address', $field->getAddress($this), $this);
            } elseif ($field instanceof TaxonomyField) {
                $address[] = $field->getMultilevelValue($this)->map(static function ($term) {
                    /* @var CustomTerm $term */
                    return $term->getName();
                })->implode(' ');
            }
        }

        return trim(implode(' ', $address));
    }

    private function getUserLocation(): string
    {
        $user = $this->getUser();
        if (!$user) {
            return '';
        }

        return $user->getAddress();
    }

    public function getPrice(): string
    {
        foreach (tdf_settings()->getCardMainValueFields() as $mainValueField) {
            if (!$mainValueField instanceof PriceField && !$mainValueField instanceof SalaryField) {
                continue;
            }

            $value = $mainValueField->getValueByCurrency($this);
            if (!empty($value)) {
                return $value;
            }
        }

        return '';
    }

    public function hasMainImage(): bool
    {
        return $this->getMainImage() instanceof Image;
    }

    /**
     * @return Image|false
     */
    public function getMainImage()
    {
        $galleryField = tdf_settings()->getCardGalleryField();
        if (!$galleryField instanceof GalleryField) {
            return false;
        }

        return apply_filters(tdf_prefix() . '/model/mainImage', $galleryField->getImage($this), $this);
    }

    public function getMainImageUrl(string $size = 'full'): string
    {
        $image = $this->getMainImage();
        if (!$image) {
            return '';
        }

        return $image->getImageUrl($size);
    }

    /**
     * @param int $limit
     * @return Collection|Image[]
     */
    public function getImages(int $limit = 0): Collection
    {
        $galleryField = tdf_settings()->getCardGalleryField();
        if (!$galleryField instanceof GalleryField) {
            return tdf_collect();
        }

        return apply_filters(tdf_prefix() . '/model/images', $galleryField->getImages($this, $limit), $this);
    }

    public function setPublish(): void
    {
        $time = current_time('mysql');

        wp_update_post([
            'ID' => $this->getId(),
            'post_status' => PostStatus::PUBLISH,
            'post_date' => $time,
            'post_date_gmt' => get_gmt_from_date($time)
        ]);
    }

    public function getReviewType(): string
    {
        return tdf_model_post_type();
    }

    public function setDraft(): void
    {
        parent::setDraft();

        $this->setMeta(self::UPDATE_PUBLISH_DATE, 1);
    }

    public function shouldUpdatePublishDate(): bool
    {
        return !empty((int)$this->getMeta(self::UPDATE_PUBLISH_DATE));
    }
}
