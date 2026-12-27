<?php

use Tangibledesign\Framework\Models\Field\TaxonomyField;
use Tangibledesign\Framework\Models\Field\TextField;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\MyHome\Helpers\Presentation\RowListingCard;

/* @var Model $mhCurrentListing */
global $mhCurrentListing, $mhListingCard;

if (!$mhListingCard) {
    $mhListingCard = new RowListingCard($mhCurrentListing);
}

$mhImage = $mhCurrentListing->getMainImage();
$mhAttributes = $mhListingCard->getRowAttributes();
$mhAdditionalAttributesValues = $mhListingCard->getAdditionalAttributesValues();
$mhAddress = $mhCurrentListing->getAddress();
$mhImageSize = tdf_app('listing_row_image_size');
$mhCardImageSize = tdf_app('listing_card_image_size');
$mhImages = $mhCurrentListing->getImages(tdf_settings()->getListingCardGalleryImageNumber());

if (tdf_app('card_row_show_user_phone')) {
    $mhUser = $mhCurrentListing->getUser();
} else {
    $mhUser = false;
}
?>
    <a
        <?php if ($mhCurrentListing->isFeatured()) : ?>
            class="myhome-listing-row myhome-listing-row--featured"
        <?php else : ?>
            class="myhome-listing-row"
        <?php endif; ?>
            data-mh-model-id="<?php echo esc_attr($mhCurrentListing->getId()); ?>"
            href="<?php echo esc_url($mhCurrentListing->getUrl()); ?>"
        <?php tdf_partial_template('listing-card/link_target_attributes'); ?>
    >
        <div class="myhome-listing-row__left">
            <div
                <?php if (tdf_app('card_gallery')) : ?>
                    class="myhome-listing-row__gallery myhome-listing-row__gallery--image-count-<?php echo esc_attr($mhImages->count()); ?>"
                <?php else : ?>
                    class="myhome-listing-row__gallery myhome-listing-row__gallery--image myhome-listing-row__gallery--image-count-<?php echo esc_attr($mhImages->count()); ?>"
                <?php endif; ?>
            >
                <div class="myhome-listing-row__labels">
                    <?php foreach (tdf_app('card_label_fields') as $mhLabelOption) : ?>
                        <?php if ($mhLabelOption === 'featured' && $mhListingCard->showFeatured() && $mhCurrentListing->isFeatured()) : ?>
                            <div class="myhome-listing-row__label myhome-listing-row__label--featured myhome-listing-card-featured-label-selector">
                                <?php echo esc_html(tdf_string('featured')); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($mhLabelOption instanceof TaxonomyField) : ?>
                            <?php foreach ($mhLabelOption->getValue($mhCurrentListing) as $mhModelTerm) : ?>
                                <?php if ($mhModelTerm->showLabel()) : ?>
                                    <div
                                            class="myhome-listing-row__label"
                                            style="
                                            <?php if (!empty($mhModelTerm->getLabelColor())) : ?>
                                                    color: <?php echo esc_html($mhModelTerm->getLabelColor()); ?>;
                                        <?php endif; ?>
                                            <?php if (!empty($mhModelTerm->getLabelBgColor())) : ?>
                                                    background-color: <?php echo esc_html($mhModelTerm->getLabelBgColor()); ?>;
                                        <?php endif; ?>
                                                    "
                                    >
                                        <?php echo esc_html($mhModelTerm->getName()); ?>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if ($mhLabelOption instanceof TextField && !empty($mhLabelOption->getValue($mhCurrentListing))) : ?>
                            <div class="myhome-listing-row__label">
                                <?php echo esc_html($mhLabelOption->getValue($mhCurrentListing)); ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <?php if (tdf_app('card_gallery')) : ?>
                    <mh-card-gallery prefix="myhome">
                        <div
                                class="myhome-listing-row__gallery-inner"
                                slot-scope="gallery"
                        >
                            <div class="myhome-swiper-container">
                                <div class="myhome-swiper-wrapper">
                                    <?php
                                    if ($mhImages->isNotEmpty()) :
                                        foreach ($mhImages as $mhImage) :
                                            $mhImageSrcset = $mhImage->getSrcset($mhImageSize['key']);
                                            ?>
                                            <div class="myhome-swiper-slide">
                                                <img
                                                        class="lazyload"
                                                        src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAMAAAACCAQAAAA3fa6RAAAADklEQVR42mNkAANGCAUAACMAA2w/AMgAAAAASUVORK5CYII="
                                                        alt="<?php echo esc_attr($mhImage->getAlt()); ?>"
                                                    <?php if (!empty($mhImageSrcset)) : ?>
                                                        data-srcset="<?php echo esc_attr($mhImageSrcset); ?>"
                                                        data-sizes="auto"
                                                    <?php else : ?>
                                                        data-src="<?php echo esc_url($mhImage->getImageUrl($mhImageSize['key'])); ?>"
                                                    <?php endif; ?>
                                                >
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <div class="myhome-swiper-slide">
                                            <img
                                                    src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAMAAAACCAQAAAA3fa6RAAAADklEQVR42mNkAANGCAUAACMAA2w/AMgAAAAASUVORK5CYII="
                                                    alt="<?php echo esc_attr($mhCurrentListing->getName()); ?>"
                                            >

                                            <?php get_template_part('templates/partials/image_placeholder'); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <?php if ($mhImages->isNotEmpty()) : ?>
                                    <div class="myhome-listing-row__pagination">
                                        <div class="myhome-swiper-pagination"></div>
                                    </div>

                                    <div
                                            class="myhome-listing-row__prev-holder"
                                            v-on:click.stop.prevent
                                    ></div>

                                    <div
                                            class="myhome-listing-row__next-holder"
                                            v-on:click.stop.prevent
                                    ></div>

                                    <div
                                            v-on:click.prevent="gallery.prevSlide"
                                            class="myhome-listing-row__prev"
                                            v-bind:class="{'myhome-listing-row__prev--active': !gallery.swiper.isBeginning}"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                            <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                            <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
                                        </svg>
                                    </div>

                                    <div
                                            v-on:click.prevent="gallery.nextSlide"
                                            class="myhome-listing-row__next"
                                            v-bind:class="{'myhome-listing-row__next--active': !gallery.swiper.isEnd}"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                            <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                            <path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </mh-card-gallery>
                <?php else : ?>
                    <?php
                    if ($mhImage) :
                        $mhImageSrcset = $mhImage->getSrcset($mhImageSize['key']);
                        ?>
                        <img
                                class="lazyload"
                                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAMAAAACCAQAAAA3fa6RAAAADklEQVR42mNkAANGCAUAACMAA2w/AMgAAAAASUVORK5CYII="
                                alt="<?php echo esc_attr($mhImage->getAlt()); ?>"
                            <?php if (!empty($mhImageSrcset)) : ?>
                                data-sizes="auto"
                                data-srcset="<?php echo esc_attr($mhImageSrcset); ?>"
                            <?php else : ?>
                                data-src="<?php echo esc_url($mhImage->getImageUrl()); ?>"
                            <?php endif; ?>
                        >
                    <?php else : ?>
                        <img
                                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAMAAAACCAQAAAA3fa6RAAAADklEQVR42mNkAANGCAUAACMAA2w/AMgAAAAASUVORK5CYII="
                                alt="<?php echo esc_attr($mhCurrentListing->getName()); ?>"
                        >

                        <?php get_template_part('templates/partials/image_placeholder'); ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="myhome-listing-row__main">
            <div class="myhome-listing-row__body">
                <div class="myhome-listing-row__inner">
                    <div class="myhome-listing-row__content">
                        <div class="myhome-listing-row__head">
                            <div class="myhome-listing-row__head-info">
                                <?php if (!empty($mhAttributes)) : ?>
                                    <div class="myhome-listing-row__attributes">
                                        <?php
                                        foreach ($mhAttributes as $mhAttribute) :
                                            tdf_partial_template('attribute', [
                                                'attribute' => $mhAttribute,
                                            ]);
                                        endforeach;
                                        ?>
                                    </div>
                                <?php endif; ?>

                                <h3 class="myhome-listing-row__name myhome-listing-row-name-selector">
                                    <?php echo esc_html($mhCurrentListing->getName()); ?>
                                </h3>

                                <?php if (!empty(tdf_app('card_row_show_rating'))) :
                                    $mhRatingData = $mhListingCard->getRatingData();
                                    if (!empty($mhRatingData['rating_count'])) : ?>
                                        <div class="myhome-listing-row__rating">
                                            <?php tdf_partial_template('listing-card/rating', $mhListingCard->getRatingData()); ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                            <?php if (tdf_settings()->isQuickViewEnabled() || tdf_settings()->isCompareModelsEnabled()): ?>
                                <div class="myhome-listing-row__icons">
                                    <?php if (tdf_settings()->isQuickViewEnabled()) : ?>
                                        <mh-quick-preview
                                                prefix="myhome"
                                                request-url="<?php echo esc_url(tdf_action_url('myhome/model/preview')); ?>"
                                                v-bind:model-id="<?php echo esc_attr($mhCurrentListing->getId()); ?>"
                                        >
                                            <div
                                                    class="myhome-listing-row__icon"
                                                    slot-scope="quickPreview"
                                                    v-on:click.stop.prevent="quickPreview.onOpen"
                                            >
                                                <div class="myhome-listing-row__icon-label">
                                                    <?php echo esc_html(tdf_string('quick_view')); ?>
                                                </div>

                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="11"
                                                     viewBox="0 0 15 11"
                                                     fill="none">
                                                    <path d="M7.5 0.25C2.40909 0.25 0.5 5.34091 0.5 5.34091C0.5 5.34091 2.40909 10.4318 7.5 10.4318C12.5909 10.4318 14.5 5.34091 14.5 5.34091C14.5 5.34091 12.5909 0.25 7.5 0.25ZM7.5 1.52273C10.8575 1.52273 12.5557 4.23815 13.1055 5.33842C12.555 6.43106 10.8441 9.15909 7.5 9.15909C4.14255 9.15909 2.44435 6.44367 1.89453 5.34339C2.44562 4.25076 4.15591 1.52273 7.5 1.52273ZM7.5 2.79545C6.09427 2.79545 4.95455 3.93518 4.95455 5.34091C4.95455 6.74664 6.09427 7.88636 7.5 7.88636C8.90573 7.88636 10.0455 6.74664 10.0455 5.34091C10.0455 3.93518 8.90573 2.79545 7.5 2.79545ZM7.5 4.06818C8.20318 4.06818 8.77273 4.63773 8.77273 5.34091C8.77273 6.04409 8.20318 6.61364 7.5 6.61364C6.79682 6.61364 6.22727 6.04409 6.22727 5.34091C6.22727 4.63773 6.79682 4.06818 7.5 4.06818Z"
                                                          fill="#374B5C"/>
                                                </svg>
                                            </div>
                                        </mh-quick-preview>
                                    <?php endif; ?>

                                    <?php if (tdf_settings()->isCompareModelsEnabled()) : ?>
                                        <mh-compare v-bind:model-id="<?php echo esc_attr($mhCurrentListing->getId()); ?>">
                                            <div
                                                    slot-scope="compare"
                                                    class="myhome-listing-row__icon"
                                                    v-bind:class="{'myhome-listing-row__icon--active': compare.isActive}"
                                                    v-on:click.prevent="compare.onClick"
                                            >
                                                <div class="myhome-listing-row__icon-label">
                                                    <?php echo esc_html(tdf_string('add_to_compare')); ?>
                                                </div>

                                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                                                     viewBox="0 0 17 17"
                                                     fill="none">
                                                    <g clip-path="url(#clip0_53_5823)">
                                                        <path d="M0.169868 8.60556L3.01378 11.4283L5.83649 8.58436L3.56984 8.59284L3.55924 5.75953C3.5557 4.81318 4.30653 4.05672 5.25287 4.05318L11.5924 4.02946C11.8311 4.6848 12.4573 5.15956 13.1904 5.15682C14.1226 5.15333 14.8875 4.38264 14.884 3.45047C14.8805 2.5183 14.1098 1.75335 13.1777 1.75684C12.4446 1.75959 11.822 2.23902 11.5882 2.89613L5.24863 2.91985C3.69032 2.92568 2.42009 4.20546 2.42592 5.76377L2.43652 8.59708L0.169868 8.60556ZM1.32228 13.7013C1.32576 14.6335 2.09646 15.3984 3.02863 15.3949C3.76171 15.3922 4.3843 14.9127 4.61812 14.2556L10.9577 14.2319C12.516 14.2261 13.7862 12.9463 13.7804 11.388L13.7698 8.55468L16.0364 8.54619L13.1925 5.72348L10.3698 8.5674L12.6364 8.55892L12.647 11.3922C12.6506 12.3386 11.8998 13.095 10.9534 13.0986L4.61388 13.1223C4.37515 12.467 3.74898 11.9922 3.0159 11.9949C2.08374 11.9984 1.31879 12.7691 1.32228 13.7013ZM2.4556 13.697C2.45441 13.3774 2.70047 13.1295 3.02014 13.1283C3.33982 13.1271 3.58773 13.3731 3.58893 13.6928C3.59012 14.0125 3.34406 14.2604 3.02439 14.2616C2.70471 14.2628 2.4568 14.0167 2.4556 13.697ZM12.6174 3.45895C12.6162 3.13928 12.8622 2.89136 13.1819 2.89017C13.5016 2.88897 13.7495 3.13504 13.7507 3.45471C13.7519 3.77438 13.5058 4.0223 13.1861 4.02349C12.8665 4.02469 12.6186 3.77862 12.6174 3.45895Z"
                                                              fill="#283948"/>
                                                    </g>

                                                    <defs>
                                                        <clipPath id="clip0_53_5823">
                                                            <rect width="16" height="16" fill="white"
                                                                  transform="translate(0.205078 16.2061) rotate(-90.2144)"/>
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </div>
                                        </mh-compare>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($mhUser && $mhUser->hasPhone() && tdf_app('card_row_show_user_phone')) : ?>
                            <div class="myhome-listing-row__user-phone">
                                <?php
                                tdf_partial_template('listing-card/user_phone', [
                                    'user' => $mhUser,
                                    'listing' => $mhCurrentListing,
                                    'initially_hidden' => tdf_app('card_row_hide_user_phone_at_start'),
                                ]);
                                ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($mhAdditionalAttributesValues->isNotEmpty()) : ?>
                            <div class="myhome-listing-row__additional-attributes">
                                <?php
                                tdf_partial_template('listing-card/additional_attributes', [
                                    'additional_attributes' => $mhAdditionalAttributesValues,
                                ]);
                                ?>
                            </div>
                        <?php endif; ?>

                        <?php if (tdf_app('card_row_show_description')) : ?>
                            <div class="myhome-listing-row__description myhome-listing-row-description-selector">
                                <?php echo wp_kses_post($mhCurrentListing->getIntro()); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="myhome-listing-row__bottom">
                        <?php
                        tdf_partial_template('listing-card/row_bottom_attribute', [
                            'attribute_type' => tdf_app('card_row_bottom_left_attribute'),
                            'listing' => $mhCurrentListing,
                            'listing_card' => $mhListingCard,
                        ]);

                        tdf_partial_template('listing-card/row_bottom_attribute', [
                            'attribute_type' => tdf_app('card_row_bottom_right_attribute'),
                            'listing' => $mhCurrentListing,
                            'listing_card' => $mhListingCard,
                        ]);
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </a>
<?php
$mhListingCard = null;
