<?php

namespace Tangibledesign\Framework\Search\V2;

use Tangibledesign\Framework\Helpers\ModelCard;
use Tangibledesign\Framework\Models\Field\GalleryField;
use Tangibledesign\Framework\Models\Image;
use Tangibledesign\Framework\Models\Field\LocationField;
use Tangibledesign\Framework\Models\Model;

class SearchResultItemFormatter
{
    public function format(Model $model): array
    {
        $card = new ModelCard($model);
        $locationField = $this->getLocationField();

        return [
            'id' => $model->getId(),
            'name' => $model->getName(),
            'url' => $model->getUrl(),
            'image' => $this->getImage($model),
            'mainValue' => $card->getMainValue(),
            'attributes' => $card->getAttributes(),
            'rowAttributes' => $card->getRowAttributes(),
            'location' => $locationField instanceof LocationField ? $locationField->getLocation($model) : false,
            'featured' => $model->isFeatured(),
        ];
    }

    public function formatMarker(Model $model): array
    {
        $item = $this->format($model);

        return [
            'id' => $item['id'],
            'label' => $item['name'],
            'url' => $item['url'],
            'image' => $item['image'],
            'price' => $item['mainValue'],
            'location' => $item['location'],
        ];
    }

    public function formatPopup(Model $model, int $resultPage = 0): array
    {
        $gallery = $this->getPopupGallery($model);

        return [
            'id' => $model->getId(),
            'title' => $model->getName(),
            'url' => $model->getUrl(),
            'price' => (new ModelCard($model))->getMainValue(),
            'resultPage' => $resultPage > 0 ? $resultPage : 1,
            'compareEnabled' => tdf_settings()->isCompareModelsEnabled(),
            'gallery' => $gallery,
            'image' => $gallery[0]['src'] ?? $this->getImage($model),
        ];
    }

    private function getImage(Model $model): string
    {
        $galleryField = tdf_settings()->getCardGalleryField();
        if ($galleryField instanceof GalleryField) {
            $imageUrl = $galleryField->getImageUrl($model, tdf_settings()->getListingCardImageSize());
            if ($imageUrl !== '') {
                return $imageUrl;
            }
        }

        return $model->getMainImageUrl(tdf_settings()->getListingCardImageSize());
    }

    private function getPopupGallery(Model $model): array
    {
        $imageSize = tdf_settings()->getListingCardImageSize();
        $limit = tdf_settings()->getListingCardGalleryImageNumber();
        if ($limit < 1) {
            $limit = 1;
        }

        return $model->getImages($limit)
            ->filter(static function ($image) {
                return $image instanceof Image;
            })
            ->map(static function (Image $image) use ($imageSize, $model) {
                return [
                    'src' => $image->getImageUrl($imageSize),
                    'srcset' => $image->getSrcset($imageSize),
                    'alt' => $image->getAlt() !== '' ? $image->getAlt() : $model->getName(),
                ];
            })
            ->filter(static function (array $image) {
                return $image['src'] !== '';
            })
            ->values();
    }

    private function getLocationField()
    {
        $locationField = tdf_settings()->getCardLocationField();
        if ($locationField instanceof LocationField) {
            return $locationField;
        }

        return tdf_location_fields()->first();
    }
}
