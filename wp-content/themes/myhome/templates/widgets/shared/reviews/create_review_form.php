<?php

use Tangibledesign\Framework\Core\Image\RenderUserImage;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\Framework\Models\User\User;
use Tangibledesign\MyHome\Widgets\Listing\ListingReviewsWidget;

/* @var ListingReviewsWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhUser = tdf_current_user();

$mhReviewSubject = $mhCurrentWidget->getReviewSubject();
if ($mhUser && !$mhUser->isModerator()) {
    if ($mhReviewSubject instanceof Model && $mhReviewSubject->getUserId() === $mhUser->getId()) {
        return;
    }

    if ($mhReviewSubject instanceof User && $mhReviewSubject->getId() === $mhUser->getId()) {
        return;
    }
}
?>
<mh-create-review
        request-url="<?php echo esc_url(tdf_action_url('myhome/reviews/create')); ?>"
        v-bind:model-id="<?php echo esc_attr($mhCurrentWidget->getReviewSubjectId()); ?>"
        review-type="<?php echo esc_attr($mhCurrentWidget->getReviewType()); ?>"
        v-bind:initial-rating="<?php echo esc_attr($mhCurrentWidget->getInitialRating()); ?>"
    <?php if (tdf_settings()->reviewsImagesEnabled()) : ?>
        td-image-nonce="<?php echo esc_attr(wp_create_nonce('myhome_upload_image')); ?>"
    <?php endif; ?>
    <?php if ($mhUser || tdf_settings()->reviewsAllowGuests()) : ?>
        td-nonce="<?php echo esc_attr(wp_create_nonce('myhome/reviews/create')); ?>"
    <?php endif; ?>
        select-rating-text="<?php echo esc_attr(tdf_string('select_rating')); ?>"
        oops-text="<?php echo esc_attr(tdf_string('oops')); ?>"
        v-bind:is-moderation-enabled="<?php echo esc_attr(tdf_settings()->isReviewsModerationEnabled() ? 'true' : 'false'); ?>"
        ok-button-text="<?php echo esc_attr(tdf_string('ok')); ?>"
        cancel-button-text="<?php echo esc_attr(tdf_string('cancel')); ?>"
    <?php if ($mhReviewSubject instanceof User) : ?>
        new-review-confirm-text="<?php echo esc_attr(tdf_string('new_review_confirm_user')); ?>"
    <?php else : ?>
        new-review-confirm-text="<?php echo esc_attr(tdf_string('new_review_confirm_model')); ?>"
    <?php endif; ?>
        v-bind:review-min-length="<?php echo esc_attr(tdf_settings()->getReviewMinLength()); ?>"
        review-min-length-title="<?php echo esc_attr(tdf_string('review_min_length_title')); ?>"
        review-min-length-text="<?php echo esc_attr(str_replace('%d', tdf_settings()->getReviewMinLength(), tdf_string('review_min_length_text'))); ?>"
        v-bind:review-max-length="<?php echo esc_attr(tdf_settings()->getReviewMaxLength()); ?>"
        review-max-length-title="<?php echo esc_attr(tdf_string('review_max_length_title')); ?>"
        review-max-length-text="<?php echo esc_attr(str_replace('%d', tdf_settings()->getReviewMaxLength(), tdf_string('review_max_length_text'))); ?>"
        image-upload-wait-title="<?php echo esc_attr(tdf_string('image_upload_wait_title')); ?>"
        image-upload-wait-text="<?php echo esc_attr(tdf_string('image_upload_wait_text')); ?>"
        v-bind:is-gallery-enabled="<?php echo esc_attr(tdf_settings()->reviewsImagesEnabled() ? 'true' : 'false'); ?>"
        v-bind:has-user-already-reviewed="<?php echo esc_attr($mhCurrentWidget->hasUserAlreadyReviewed() ? 'true' : 'false'); ?>"
>
    <form
            class="myhome-review-form"
            slot-scope="createReview"
            v-on:submit.prevent.stop="createReview.onSubmit"
    >
        <div class="myhome-review-form__top">
            <h3 class="myhome-review-form__title">
                <?php echo esc_html(tdf_string('write_a_review')); ?>
            </h3>
        </div>

        <?php if ($mhUser || tdf_settings()->reviewsAllowGuests()) : ?>
            <div class="myhome-review-form__content">
                <div class="myhome-review-form__content-top">
                    <div class="myhome-review-form__user">
                        <?php if ($mhUser) : ?>
                            <a
                                    class="myhome-review-form__avatar"
                                    href="<?php echo esc_url($mhUser->getUrl()); ?>"
                            >
                                <?php RenderUserImage::render($mhUser, 'myhome_100_100', RenderUserImage::PLACEHOLDER_CIRCLE); ?>
                            </a>
                        <?php else : ?>
                            <div class="myhome-review-form__avatar myhome-review-form__avatar--placeholder">
                                <div class="myhome-user-image-placeholder myhome-user-image-placeholder--circle">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user" aria-hidden="true" focusable="false">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                        <circle cx="12" cy="7" r="4"/>
                                    </svg>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="myhome-review-form__user-data">
                            <?php if ($mhUser) : ?>
                                <div class="myhome-review-form__user-heading">
                                    <?php echo esc_html($mhUser->getDisplayName()); ?>
                                </div>

                                <div class="myhome-review-form__user-subheading">
                                    <?php echo esc_html(tdf_string('your_opinion_matters')) ?>
                                </div>
                            <?php else : ?>
                                <div class="myhome-review-form__user-heading">
                                    <?php echo esc_html(tdf_string('post_as_guest')); ?>
                                </div>

                                <div class="myhome-review-form__user-subheading">
                                    <?php echo esc_html(tdf_string('your_opinion_matters')) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="myhome-review-form__rating">
                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                            <svg
                                    v-on:mouseover="createReview.setStarHover(<?php echo esc_attr($i); ?>)"
                                    v-on:mouseout="createReview.setStarHover(0)"
                                    v-on:click.prevent.stop="createReview.setStar(<?php echo esc_attr($i); ?>)"
                                    class="myhome-review-form__star"
                                    v-bind:class="{
                                        'myhome-review-form__star--active': createReview.currentStarHover === 0 && createReview.currentStar >= <?php echo esc_attr($i); ?>,
                                        'myhome-review-form__star--hover': createReview.currentStarHover >= <?php echo esc_attr($i); ?>,
                                    }"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 576 512"
                            >
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/>
                            </svg>
                        <?php endfor; ?>
                    </div>
                </div>

                <?php if (tdf_settings()->reviewsImagesEnabled()) : ?>
                    <div class="myhome-review-form__attachments">
                        <div class="myhome-review-photos">
                            <mh-dropzone
                                    id="myhome-review-form-dropzone"
                                    v-bind:options="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getDropzoneConfig())); ?>"
                                    v-on:vdropzone-sending="createReview.onSendingImage"
                                    v-on:vdropzone-success="createReview.onSuccessImage"
                                    v-on:vdropzone-removed-file="createReview.onRemovedImage"
                                    v-on:vdropzone-queue-complete="createReview.onQueueComplete"
                                    v-bind:use-custom-slot="false"
                            />
                        </div>
                    </div>

                    <div
                            class="myhome-review-form__attachments-label"
                            v-on:click.prevent.stop="createReview.openDropzone"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="20" viewBox="0 0 17 20"
                             fill="none">
                            <path d="M11.9541 0C10.7227 0 9.49249 0.487863 8.57004 1.46106L1.87692 8.52148C-0.625641 11.1624 -0.625641 15.4077 1.87692 18.0486C1.95407 18.1299 2.04679 18.1948 2.14955 18.2396C2.15118 18.2401 2.15281 18.2407 2.15444 18.2412C4.67582 20.6305 8.60879 20.6038 11.0302 18.0486L15.7382 13.081C15.8179 13.0022 15.881 12.9082 15.9236 12.8045C15.9662 12.7009 15.9876 12.5897 15.9864 12.4776C15.9852 12.3656 15.9615 12.2549 15.9167 12.1522C15.8719 12.0495 15.8068 11.9568 15.7255 11.8797C15.6441 11.8026 15.5481 11.7427 15.4431 11.7035C15.3381 11.6642 15.2263 11.6465 15.1144 11.6514C15.0024 11.6562 14.8925 11.6835 14.7913 11.7317C14.6901 11.7799 14.5997 11.8479 14.5253 11.9317L9.81725 16.8993C7.93516 18.8854 4.97357 18.8854 3.09148 16.8993C1.20932 14.9131 1.20932 11.657 3.09148 9.67074L9.78297 2.61032C11.0072 1.31873 12.9027 1.31873 14.127 2.61032C15.3511 3.90178 15.3511 6.03342 14.127 7.32488L8.03623 13.7519C7.46878 14.3502 6.64048 14.3497 6.074 13.7519C5.50751 13.1541 5.50751 12.1475 6.074 11.5497L10.973 6.37968C11.0527 6.30089 11.1158 6.20688 11.1584 6.10324C11.2011 5.99959 11.2224 5.88843 11.2212 5.77636C11.22 5.6643 11.1963 5.55361 11.1515 5.45089C11.1067 5.34818 11.0417 5.25552 10.9603 5.17844C10.8789 5.10135 10.7829 5.04142 10.6779 5.00219C10.573 4.96296 10.4612 4.94525 10.3492 4.9501C10.2372 4.95495 10.1274 4.98227 10.0262 5.03042C9.92498 5.07858 9.83449 5.1466 9.76011 5.23043L4.85944 10.4005C3.67238 11.6532 3.67238 13.6485 4.85944 14.9012C4.93867 14.9845 5.03426 15.0507 5.14023 15.0954C6.34435 16.1014 8.14311 16.0673 9.24915 14.9012L15.3399 8.47414C17.1088 6.60793 17.1342 3.68735 15.5113 1.73205C15.4722 1.6315 15.414 1.53948 15.3399 1.46106C14.4174 0.487863 13.1856 0 11.9541 0Z"
                                  fill="#374B5C"/>
                        </svg>

                        <?php echo esc_html(tdf_string('add_photos')); ?>
                    </div>
                <?php endif; ?>

                <?php if (!$mhUser && tdf_settings()->reviewsAllowGuests()) : ?>
                    <div class="myhome-input myhome-review-form__name">
                        <input
                                type="text"
                                v-on:input="createReview.setAuthor($event.target.value)"
                                v-bind:value="createReview.author"
                                placeholder="<?php echo esc_attr(tdf_string('your_name')); ?>"
                                minlength="3"
                                required
                        >
                    </div>
                <?php endif; ?>

                <textarea
                        class="myhome-review-form__textarea"
                        v-on:input="createReview.setReview($event.target.value)"
                        v-bind:value="createReview.review"
                        placeholder="<?php echo esc_attr(tdf_string('write_your_review')); ?>"
                        cols="30"
                        rows="10"
                ></textarea>

                <?php if (!empty(tdf_settings()->getReviewMinLength()) || !empty(tdf_settings()->getReviewMaxLength())) : ?>
                    <div class="myhome-review-form__character-limit">
                        <?php if (!empty(tdf_settings()->getReviewMinLength())) : ?>
                            <div
                                    class="myhome-review-form__character-counter"
                                    v-bind:class="{'myhome-review-form__character-counter--valid': createReview.review.length >= <?php echo esc_attr(tdf_settings()->getReviewMinLength()); ?> }"
                            >
                                <?php echo esc_html(tdf_string('minimum_characters') . ': ') . tdf_settings()->getReviewMinLength(); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty(tdf_settings()->getReviewMaxLength())) : ?>
                            <template>
                                <div
                                        class="myhome-review-form__character-counter"
                                        v-bind:class="{'myhome-review-form__character-counter--error': createReview.review.length > <?php echo esc_attr(tdf_settings()->getReviewMaxLength()); ?> }"
                                >{{ createReview.review.length
                                    }}/<?php echo esc_html(tdf_settings()->getReviewMaxLength()); ?> <?php echo esc_html(tdf_string('characters')); ?>
                                </div>
                            </template>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="myhome-review-form__bottom">
                    <button
                        <?php if ($mhCurrentWidget->isPrimary1ButtonType()) : ?>
                            class="myhome-button myhome-button--primary-1"
                        <?php else : ?>
                            class="myhome-button myhome-button--primary-2"
                        <?php endif; ?>
                            v-bind:class="{'myhome-button--loading': createReview.inProgress}"
                            v-bind:disabled="createReview.inProgress"
                    >
                        <span>
                            <?php echo esc_html(tdf_string('submit_a_review')); ?>
                        </span>

                        <template v-if="createReview.inProgress">
                            <svg
                                    width='40'
                                    height='10'
                                    viewBox='0 0 120 30'
                                    xmlns='http://www.w3.org/2000/svg'
                                    fill='#fff'
                                    class="myhome-button__loading"
                            >
                                <circle cx='15' cy='15' r='15'>
                                    <animate attributeName='r' from='15' to='15' begin='0s' dur='0.8s'
                                             values='15;9;15'
                                             calcMode='linear' repeatCount='indefinite'/>
                                    <animate attributeName='fill-opacity' from='1' to='1' begin='0s' dur='0.8s'
                                             values='1;.5;1'
                                             calcMode='linear' repeatCount='indefinite'/>
                                </circle>

                                <circle cx='60' cy='15' r='9' fill-opacity='0.3'>
                                    <animate attributeName='r' from='9' to='9' begin='0s' dur='0.8s' values='9;15;9'
                                             calcMode='linear' repeatCount='indefinite'/>
                                    <animate attributeName='fill-opacity' from='0.5' to='0.5' begin='0s' dur='0.8s'
                                             values='.5;1;.5' calcMode='linear' repeatCount='indefinite'/>
                                </circle>

                                <circle cx='105' cy='15' r='15'>
                                    <animate attributeName='r' from='15' to='15' begin='0s' dur='0.8s'
                                             values='15;9;15'
                                             calcMode='linear' repeatCount='indefinite'/>
                                    <animate attributeName='fill-opacity' from='1' to='1' begin='0s' dur='0.8s'
                                             values='1;.5;1'
                                             calcMode='linear' repeatCount='indefinite'/>
                                </circle>
                            </svg>
                        </template>
                    </button>
                </div>
            </div>
        <?php else : ?>
            <div class="myhome-review-form__not-logged">
                <?php
                echo sprintf(
                    esc_html(tdf_string('you_must_login_or_register_to_post_a_review')),
                    '<a href="' . esc_url(tdf_settings()->getLoginPageUrl()) . '">' . tdf_string('log_in') . '</a>',
                    '<a href="' . esc_url(tdf_settings()->getRegisterPageUrl()) . '">' . tdf_string('register') . '</a>',
                );
                ?>
            </div>
        <?php endif; ?>
    </form>
</mh-create-review>
