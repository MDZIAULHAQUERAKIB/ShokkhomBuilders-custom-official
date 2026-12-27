<?php

use Tangibledesign\MyHome\Widgets\General\ListingCarouselWithTabsWidget;

/* @var ListingCarouselWithTabsWidget $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-app <?php echo esc_attr($mhCurrentWidget->getFeaturedLabelClasses()); ?>">
    <mh-model-carousel-with-tabs
            initial-tab="<?php echo esc_attr($mhCurrentWidget->getInitialTab()); ?>"
            request-url="<?php echo esc_url(tdf_action_url('myhome/modelWidget/queryByTab')); ?>"
            v-bind:include-excluded="<?php echo esc_attr($mhCurrentWidget->includeExcluded() ? 'true' : 'false'); ?>"
            v-bind:limit="<?php echo esc_attr($mhCurrentWidget->getLimit()); ?>"
            template="listing_carousel_card"
            prefix="<?php echo esc_attr(tdf_prefix()); ?>"
            v-bind:swiper-config="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getSwiperConfig())); ?>"
            selector-class="myhome-swiper-wrapper"
            order-by="<?php echo esc_attr($mhCurrentWidget->getInitialSortBy()); ?>"
            v-bind:featured-only="<?php echo esc_attr($mhCurrentWidget->onlyFeatured() ? 'true' : 'false'); ?>"
    >
        <div slot-scope="props" class="myhome-listing-carousel-with-tabs">
            <div class="myhome-listing-carousel-with-tabs__head">
                <div class="myhome-listing-carousel-with-tabs__tabs myhome-tabs">
                    <?php if ($mhCurrentWidget->showAllTab()) : ?>
                        <div
                                class="myhome-listing-carousel-with-tabs__tab myhome-tab-v2"
                                v-bind:class="{'myhome-tab-v2--active': props.tab === 'all'}"
                                v-on:click.prevent="props.setTab('all')"
                        >
                            <?php echo esc_html(tdf_string('all')); ?>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($mhCurrentWidget->getTabs() as $mhTab) : ?>
                        <div
                                class="myhome-listing-carousel-with-tabs__tab myhome-tab-v2"
                                v-bind:class="{'myhome-tab-v2--active': props.tab === '<?php echo esc_attr($mhTab->getId()); ?>'}"
                                v-on:click="props.setTab('<?php echo esc_attr($mhTab->getId()); ?>')"
                        >
                            <?php echo esc_html($mhTab->getName()); ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="myhome-listing-carousel-with-tabs__nav myhome-box-arrows">
                    <div
                            class="myhome-box-arrow"
                            v-bind:class="{'myhome-box-arrow--disabled': props.swiper.isBeginning}"
                            v-on:click="props.prevSlide"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                            <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
                        </svg>
                    </div>

                    <div
                            class="myhome-box-arrow"
                            v-bind:class="{'myhome-box-arrow--disabled': props.swiper.isEnd}"
                            v-on:click="props.nextSlide"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                            <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="myhome-listing-carousel-with-tabs__content">
                <div class="myhome-swiper-container">
                    <div class="myhome-swiper-wrapper">
                        <?php
                        global $mhModels;
                        $mhModels = $mhCurrentWidget->getModels();

                        get_template_part('templates/partials/listing_carousel_card');
                        ?>
                    </div>

                    <div class="myhome-listing-carousel-with-tabs__mobile-nav">
                        <div class="myhome-box-arrows">
                            <div
                                    class="myhome-box-arrow"
                                    v-bind:class="{'myhome-box-arrow--disabled': props.swiper.isBeginning}"
                                    v-on:click="props.prevSlide"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
                                </svg>
                            </div>

                            <div
                                    class="myhome-box-arrow"
                                    v-bind:class="{'myhome-box-arrow--disabled': props.swiper.isEnd}"
                                    v-on:click="props.nextSlide"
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
        </div>
    </mh-model-carousel-with-tabs>
</div>
