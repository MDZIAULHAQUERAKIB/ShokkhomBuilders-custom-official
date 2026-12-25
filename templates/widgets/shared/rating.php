<?php
/* @var array $args */
/* @var Tangibledesign\MyHome\Traits\Widgets\RatingContentControlsTrait $mhCurrentWidget */
global $mhCurrentWidget;

$mhReviewSubject = $mhCurrentWidget->getReviewSubject();
if (!$mhReviewSubject) {
    return;
}

$mhRatingCount = $mhReviewSubject->getReviewNumber();
if (empty($mhRatingCount)) {
    return;
}

$mhSize = $args['size'] ?? 'small';
$mhStyle = $args['style'] ?? 'default';

if ($mhSize === 'medium') {
    $mhStarWidth = 30;
} elseif ($mhSize === 'large') {
    $mhStarWidth = 33.75;
} else {
    $mhStarWidth = 20;
}

$mhShowStars = $args['showStars'] ?? true;
$mhShowRating = $args['showRating'] ?? true;
$mhShowCount = $args['showCount'] ?? true;

$mhShowSeeReviews = $args['showSeeReviews'] ?? false;
?>
<div class="myhome-rating myhome-rating--style-<?php echo esc_attr($mhStyle); ?> myhome-rating--<?php echo esc_attr($mhSize); ?> myhome-app">
    <?php if ($mhShowRating && $mhCurrentWidget->showRating()): ?>
        <div class="myhome-rating__rating">
            <?php echo esc_html($mhReviewSubject->getRating()); ?>
        </div>
    <?php endif; ?>

    <?php if ($mhShowStars || $mhCurrentWidget->showStars()):
        $mhRawRating = $mhReviewSubject->getRawRating();
        ?>
        <div class="myhome-rating__stars-wrapper">
            <div class="myhome-rating__stars myhome-rating__stars--active">
                <?php for ($i = 1; $i <= 5; $i++) : ?>
                    <div
                            class="myhome-rating__star-wrapper"
                        <?php
                        $mhPartialWidth = $mhRawRating - $i + 1;
                        if ($i > $mhRawRating && $mhPartialWidth > -1) : ?>
                            style="width: calc(<?php echo esc_attr($mhPartialWidth); ?> * var(--mh-rating-star-width, <?php echo esc_attr($mhStarWidth); ?>px));"
                        <?php elseif ($i > $mhRawRating) : ?>
                            style="width: 0;"
                        <?php endif; ?>
                    >
                        <div class="myhome-rating__star myhome-rating__star--active">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/>
                            </svg>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>

            <div class="myhome-rating__stars">
                <?php for ($i = 0; $i < 5; $i++) : ?>
                    <div class="myhome-rating__star">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                            <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/>
                        </svg>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($mhShowCount && $mhCurrentWidget->showRatingCount()): ?>
        <template>
            <mh-scroll-to selector=".myhome-reviews__list--<?php echo esc_attr($mhReviewSubject->getId()); ?>">
                <div
                        slot-scope="props"
                        class="myhome-rating__count"
                        v-bind:class="{'myhome-rating__count--clickable': props.visible}"
                        v-on:click="props.onClick"
                >
                    <?php
                    $mhReviewText = $mhRatingCount === 1 ? tdf_string('review') : tdf_string('reviews');

                    echo sprintf('%d %s', $mhRatingCount, $mhReviewText);
                    ?>
                </div>
            </mh-scroll-to>
        </template>
    <?php endif; ?>

    <?php if ($mhShowSeeReviews) : ?>
        <template>
            <mh-scroll-to-reviews
                    selector=".myhome-reviews__list--<?php echo esc_attr($mhReviewSubject->getId()); ?>"
                    tabs-id="myhome-user-showcase"
                    tab="reviews"
            >
                <div
                        slot-scope="props"
                        v-if="props.visible"
                        class="myhome-rating__reviews-link"
                        v-on:click="props.onClick"
                >
                    <?php echo esc_html(tdf_string('see_all_reviews')); ?>
                </div>
            </mh-scroll-to-reviews>
        </template>
    <?php endif; ?>
</div>
