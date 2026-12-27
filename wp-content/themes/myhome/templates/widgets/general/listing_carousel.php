<?php

use Tangibledesign\MyHome\Widgets\General\ListingCarouselWidget;

/* @var ListingCarouselWidget $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-app">
    <mh-listing-carousel
            prefix="myhome"
            v-bind:swiper-config="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getSwiperConfig())); ?>"
    >
        <div slot-scope="props" class="myhome-listing-carousel">
            <div class="myhome-listing-carousel__top">
                <div class="myhome-heading myhome-heading--left myhome-heading--tablet-center myhome-heading--mobile-center">
                    <?php if ($mhCurrentWidget->hasSmallHeading())  : ?>
                        <h3 class="myhome-heading__small-text">
                            <?php echo esc_html($mhCurrentWidget->getSmallHeading()); ?>
                        </h3>
                    <?php endif; ?>

                    <h2 class="myhome-heading__text">
                        <?php echo wp_kses_post(nl2br($mhCurrentWidget->getHeading())); ?>
                    </h2>
                </div>

                <div class="myhome-listing-carousel__right myhome-listing-carousel__right--tablet-visible">
                    <div class="myhome-listing-carousel__button myhome-listing-carousel__button--v2 myhome-listing-carousel__button--margin-left">
                        <a
                                class="myhome-button myhome-button--primary-1"
                                href="<?php echo esc_url(get_post_type_archive_link(tdf_model_post_type())); ?>"
                        >
                            <span>
                                <?php echo esc_html(tdf_string('view_all')); ?>
                            </span>
                        </a>
                    </div>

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

            <div class="myhome-listing-carousel__mobile-bottom myhome-listing-carousel__mobile-bottom--v2">
                <a
                        class="myhome-button myhome-button--primary-1"
                        href="<?php echo esc_url(get_post_type_archive_link(tdf_model_post_type())); ?>"
                >
                    <span>
                        <?php echo esc_html(tdf_string('view_all')); ?>
                    </span>
                </a>
            </div>
        </div>
    </mh-listing-carousel>
</div>