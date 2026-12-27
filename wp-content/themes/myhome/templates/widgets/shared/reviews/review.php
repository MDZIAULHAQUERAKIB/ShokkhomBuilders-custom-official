<?php

use Tangibledesign\Framework\Actions\Reviews\GetInitialThumbStateAction;
use Tangibledesign\Framework\Models\Review;

/* @var Review $mhReview */
global $mhReview;
$mhUser = $mhReview->getUser();
$mhIsModal = $args['isModal'] ?? false;
?>
<div class="myhome-review">
    <div class="myhome-review__header">
        <div class="myhome-review__user">
            <?php if ($mhUser) : ?>
                <?php if ($mhUser->hasImageUrl('myhome_100_100')) : ?>
                    <a
                            class="myhome-review__avatar"
                            href="<?php echo esc_url($mhUser->getUrl()); ?>"
                            target="_blank"
                    >
                        <img
                                class="lazyload"
                                alt="<?php echo esc_attr($mhUser->getDisplayName()); ?>"
                                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAMAAAACCAQAAAA3fa6RAAAADklEQVR42mNkAANGCAUAACMAA2w/AMgAAAAASUVORK5CYII="
                                data-src="<?php echo esc_url($mhUser->getImageUrl('myhome_100_100')); ?>"
                        >
                    </a>
                <?php else : ?>
                    <div class="myhome-review__avatar myhome-review__avatar--placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/>
                        </svg>
                    </div>
                <?php endif; ?>

                <div class="myhome-review__user-data">
                    <a
                            class="myhome-review__user-heading"
                            href="<?php echo esc_url($mhUser->getUrl()); ?>"
                            target="_blank"
                    >
                        <?php echo esc_html($mhUser->getDisplayName()); ?>
                    </a>

                    <div class="myhome-review__user-subheading">
                        <?php echo esc_html($mhReview->getPublishDateDiff()); ?>
                    </div>
                </div>
            <?php else : ?>
                <div class="myhome-review__avatar myhome-review__avatar--placeholder myhome-user-image-placeholder">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 132 148" fill="none">
                        <path d="M6 141.5C6 120.789 32.8629 104 66 104C99.1371 104 126 120.789 126 141.5M103.5 44.0001C103.5 64.7108 86.7107 81.5002 66 81.5002C45.2893 81.5002 28.5 64.7108 28.5 44.0001C28.5 23.2894 45.2893 6.5 66 6.5C86.7107 6.5 103.5 23.2894 103.5 44.0001Z"
                              stroke="#D5E3EE" stroke-width="12" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </svg>
                </div>

                <div class="myhome-review__user-data">
                    <div class="myhome-review__user-heading">
                        <?php echo esc_html($mhReview->getAuthor()); ?>
                    </div>

                    <div class="myhome-review__user-subheading">
                        <?php echo esc_html($mhReview->getPublishDateDiff()); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="myhome-review__rating">
            <?php get_template_part('templates/widgets/shared/simple_rating', args: [
                'review' => $mhReview,
            ]); ?>
        </div>
    </div>

    <div class="myhome-review__text">
        <?php if ($mhReview->getContentLength() < tdf_settings()->getReviewCutoffLength()) : ?>
            <?php echo nl2br(esc_html($mhReview->getContent())); ?>
        <?php else : ?>
            <mh-show>
                <div slot-scope="showProps">
                    <div v-if="!showProps.show">
                        <?php echo nl2br(esc_html($mhReview->getContent(tdf_settings()->getReviewCutoffLength()))); ?>

                        <span
                                class="myhome-review__read-more"
                                v-on:click="showProps.onClick"
                        >
                            <?php echo esc_html(tdf_string('read_more')); ?>
                        </span>
                    </div>

                    <template>
                        <div v-if="showProps.show">
                            <?php echo nl2br(esc_html($mhReview->getContent())); ?>
                        </div>
                    </template>
                </div>
            </mh-show>
        <?php endif; ?>
    </div>

    <?php if (tdf_settings()->reviewsImagesEnabled()) :
        $mhImages = $mhReview->getImages();
        if ($mhImages->isNotEmpty()) : ?>
            <mh-review-gallery
                <?php if ($mhIsModal) : ?>
                    v-bind:swiper-config="<?php echo htmlspecialchars(json_encode(tdf_app('reviews_modal_swiper_config'))); ?>"
                <?php else : ?>
                    v-bind:swiper-config="<?php echo htmlspecialchars(json_encode(tdf_app('reviews_swiper_config'))); ?>"
                <?php endif; ?>
                    nav-prev-selector=".myhome-review-gallery__prev"
                    nav-next-selector=".myhome-review-gallery__next"
            >
                <div
                        class="myhome-review__gallery myhome-review-gallery"
                        slot-scope="galleryProps"
                >
                    <div class="myhome-swiper-container swiper-container">
                        <div class="myhome-review-gallery__prev myhome-swiper-slide-prev">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
                            </svg>
                        </div>

                        <div class="myhome-review-gallery__next myhome-swiper-slide-next">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/>
                            </svg>
                        </div>

                        <div class="myhome-swiper-wrapper">
                            <?php foreach ($mhReview->getImages() as $mhIndex => $mhImage) :
                                /* @var \Tangibledesign\Framework\Models\Image $mhImage */
                                $mhImageSrcset = $mhImage->getSrcset('myhome_400_400');
                                ?>
                                <div
                                        class="myhome-swiper-slide"
                                        data-index="<?php echo esc_attr($mhIndex); ?>"
                                        data-url="<?php echo esc_url($mhImage->getImageUrl()); ?>"
                                        data-width="<?php echo esc_attr($mhImage->getWidth()); ?>"
                                        data-height="<?php echo esc_attr($mhImage->getHeight()); ?>"
                                >
                                    <div class="myhome-review-gallery__image">
                                        <img
                                                class="lazyload"
                                                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAMAAAACCAQAAAA3fa6RAAAADklEQVR42mNkAANGCAUAACMAA2w/AMgAAAAASUVORK5CYII="
                                                alt="<?php echo esc_attr($mhImage->getAlt()); ?>"
                                            <?php if (!empty($mhImageSrcset)) : ?>
                                                data-srcset="<?php echo esc_attr($mhImageSrcset); ?>"
                                                data-sizes="auto"
                                            <?php else : ?>
                                                data-src="<?php echo esc_url($mhImage->getImageUrl('myhome_400_400')); ?>"
                                            <?php endif; ?>
                                        >

                                        <div class="myhome-review-gallery__zoom">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                                <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </mh-review-gallery>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (tdf_settings()->reviewsThumbsEnabled()) : ?>
        <mh-review-thumbs
                request-url="<?php echo esc_url(tdf_action_url('myhome/review/thumb')); ?>"
                td-nonce="<?php echo esc_attr(wp_create_nonce(tdf_prefix() . '/review/thumb')); ?>"
                v-bind:review-id="<?php echo esc_attr($mhReview->getId()); ?>"
                v-bind:initial-thumb="<?php echo esc_attr(GetInitialThumbStateAction::execute($mhReview)); ?>"
                v-bind:initial-thumb-up-count="<?php echo esc_attr($mhReview->getThumbUpCount()); ?>"
                v-bind:initial-thumb-down-count="<?php echo esc_attr($mhReview->getThumbDownCount()); ?>"
        >
            <div
                    class="myhome-review__thumbs"
                    slot-scope="thumbsProps"
            >
                <div
                        class="myhome-review-thumb myhome-review-thumb--up"
                        v-bind:class="{'myhome-review-thumb--active': thumbsProps.thumbUpActive}"
                        v-on:click="thumbsProps.thumbUp"
                >
                    <div class="myhome-review-thumb__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="feather feather-thumbs-up">
                            <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/>
                        </svg>
                    </div>

                    <template>
                        <div class="myhome-review-thumb__count">
                            {{ thumbsProps.thumbUpCount }}
                        </div>
                    </template>
                </div>

                <div
                        class="myhome-review-thumb myhome-review-thumb--down"
                        v-bind:class="{'myhome-review-thumb--active': thumbsProps.thumbDownActive}"
                        v-on:click="thumbsProps.thumbDown"
                >
                    <div class="myhome-review-thumb__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="feather feather-thumbs-down">
                            <path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3zm7-13h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17"/>
                        </svg>
                    </div>

                    <template>
                        <div class="myhome-review-thumb__count">
                            {{ thumbsProps.thumbDownCount }}
                        </div>
                    </template>
                </div>
            </div>
        </mh-review-thumbs>
    <?php endif; ?>
</div>
