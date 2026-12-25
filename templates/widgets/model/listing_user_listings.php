<?php

use Tangibledesign\MyHome\Widgets\Listing\ListingUserListingsWidget;

/* @var ListingUserListingsWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhModels = $mhCurrentWidget->getListings();
if ($mhModels->isEmpty()) {
    return;
}

$mhUser = $mhCurrentWidget->getUser();
?>
<div class="myhome-app <?php echo esc_attr($mhCurrentWidget->getFeaturedLabelClasses()); ?>">
    <mh-listing-carousel
            prefix="myhome"
            v-bind:swiper-config="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getSwiperConfig())); ?>"
    >
        <div slot-scope="props" class="myhome-listing-carousel">
            <div class="myhome-listing-carousel__top">
                <h3 class="myhome-listing-carousel__label">
                    <?php echo esc_html($mhCurrentWidget->getHeading()); ?>
                </h3>

                <div class="myhome-listing-carousel__right">
                    <?php if ($mhUser) : ?>
                        <div class="myhome-listing-carousel__button">
                            <a
                                <?php if ($mhCurrentWidget->isPrimary1ButtonType()) : ?>
                                    class="myhome-simple-button myhome-button-primary-1-selector"
                                <?php else : ?>
                                    class="myhome-simple-button myhome-simple-button--background-primary-2 myhome-button-primary-2-selector"
                                <?php endif; ?>
                                    href="<?php echo esc_url($mhUser->getUrl()); ?>"
                                >
                                <?php echo esc_html(tdf_string('agents_listings')); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="myhome-listing-carousel__nav">
                        <div class="myhome-box-arrows">
                            <div
                                    v-on:click="props.prevSlide"
                                    class="myhome-box-arrow"
                                    v-bind:class="{'myhome-box-arrow--disabled': props.swiper.isBeginning}"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
                                </svg>
                            </div>

                            <div
                                    v-on:click="props.nextSlide"
                                    class="myhome-box-arrow"
                                    v-bind:class="{'myhome-box-arrow--disabled': props.swiper.isEnd}"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="myhome-listing-carousel__content">
                <div class="myhome-swiper-container">
                    <div class="myhome-swiper-wrapper">
                        <?php
                        global $mhCurrentListing;
                        foreach ($mhCurrentWidget->getListings() as $mhCurrentListing) : ?>
                            <div class="myhome-swiper-slide">
                                <?php get_template_part('templates/partials/listing-card/listing_card_regular'); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="myhome-listing-carousel__mobile-bottom">
                <?php if ($mhUser) : ?>
                    <div class="myhome-listing-carousel__button myhome-listing-carousel__button--mobile">
                        <a
                            <?php if ($mhCurrentWidget->isPrimary1ButtonType()) : ?>
                                class="myhome-simple-button myhome-button-primary-1-selector"
                            <?php else : ?>
                                class="myhome-simple-button myhome-simple-button--background-primary-2 myhome-button-primary-2-selector"
                            <?php endif; ?>
                                href="<?php echo esc_url($mhUser->getUrl()); ?>"
                        >
                            <?php echo esc_html(tdf_string('agents_listings')); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <div class="myhome-listing-carousel__nav">
                    <div class="myhome-box-arrows">
                        <div
                                v-on:click="props.prevSlide"
                                class="myhome-box-arrow"
                                v-bind:class="{'myhome-box-arrow--disabled': props.swiper.isBeginning}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
                            </svg>
                        </div>

                        <div
                                v-on:click="props.nextSlide"
                                class="myhome-box-arrow"
                                v-bind:class="{'myhome-box-arrow--disabled': props.swiper.isEnd}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </mh-listing-carousel>
</div>
