<?php

use Tangibledesign\Framework\Models\Review;
use Tangibledesign\MyHome\Widgets\Listing\ListingReviewsWidget;

if (!tdf_settings()->reviewsEnabled()) {
    return;
}

/* @var ListingReviewsWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhUser = tdf_current_user();
$mhReviewSubject = $mhCurrentWidget->getReviewSubject();
if (!$mhReviewSubject) {
    return;
}


$mhReviews = $mhCurrentWidget->getReviews($mhReviewSubject);
if ($mhReviews->isNotEmpty()) : ?>
    <div
            id="myhome-reviews-<?php echo esc_attr($mhReviewSubject->getId()); ?>"
            class="myhome-reviews"
    >
        <div class="myhome-reviews__top">
            <div class="myhome-reviews__top-left">
                <h3 class="myhome-reviews__title">
                    <?php echo esc_html(tdf_string('reviews')); ?>
                </h3>

                <div class="myhome-reviews__count">
                    <?php echo esc_html($mhReviewSubject->getReviewNumber()); ?>
                </div>
            </div>

            <div class="myhome-reviews__top-right">
                <?php
                get_template_part('templates/widgets/shared/rating', args: [
                    'size' => 'medium',
                ]);
                ?>
            </div>
        </div>

        <div class="myhome-reviews__list myhome-reviews__list--<?php echo esc_attr($mhReviewSubject->getId()); ?>">
            <?php
            global $mhReview;
            foreach ($mhCurrentWidget->getReviews($mhReviewSubject) as $mhReview) :
                /* @var Review $mhReview */
                get_template_part('templates/widgets/shared/reviews/review', args: [
                    'isModal' => false,
                ]);
            endforeach;
            ?>
        </div>

        <?php get_template_part('templates/widgets/shared/reviews/reviews_modal'); ?>
    </div>
<?php endif; ?>

<?php get_template_part('templates/widgets/shared/reviews/create_review_form'); ?>