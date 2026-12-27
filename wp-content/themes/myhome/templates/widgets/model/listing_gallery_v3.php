<?php
/* @var \Tangibledesign\MyHome\Widgets\Listing\ListingGalleryV3Widget $mhCurrentWidget */
global $mhCurrentWidget;

$mhImages = $mhCurrentWidget->getImages();
$mhCount = $mhImages->count();

if (empty($mhCount)) {
    return;
}
?>
<div class="myhome-app">
    <mh-gallery-v3
            prefix="myhome"
            selector=".myhome-gallery-v3"
            image-selector=".myhome-gallery-v3__slide"
            v-bind:image-count="<?php echo esc_attr($mhCount); ?>"
            zoom-selector=".myhome-gallery-v3__zoom"
            class="myhome-gallery-v3 myhome-gallery-v3--count-<?php echo esc_attr($mhCount); ?>"
            v-bind:space-between="10"
    >
        <div
                slot-scope="gallery"
                class="myhome-gallery-v3 myhome-gallery-v3--count-<?php echo esc_attr($mhCount); ?>"
        >
            <div class="myhome-gallery-v3__nav">
                <div class="myhome-gallery-v3__arrows">
                    <button
                            class="myhome-gallery-v3__arrow"
                            v-on:click.prevent="gallery.onPrev"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                            <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
                        </svg>
                    </button>

                    <button
                            class="myhome-gallery-v3__arrow"
                            v-on:click.prevent="gallery.onNext"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                            <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="myhome-swiper-container">
                <div class="myhome-gallery-v3__zoom">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M1.55556 0C0.705396 0 0 0.705396 0 1.55556V4.66667H1.55556V1.55556H4.66667V0H1.55556ZM9.33333 0V1.55556H12.4444V4.66667H14V1.55556C14 0.705396 13.2946 0 12.4444 0H9.33333ZM0 9.33333V12.4444C0 13.2946 0.705396 14 1.55556 14H4.66667V12.4444H1.55556V9.33333H0ZM12.4444 9.33333V12.4444H9.33333V14H12.4444C13.2946 14 14 13.2946 14 12.4444V9.33333H12.4444Z"
                              fill="#FDFDFE"/>
                    </svg>
                </div>

                <div class="myhome-swiper-wrapper">
                    <?php foreach ($mhImages as $mhIndex => $mhImage) : ?>
                        <div
                                class="myhome-swiper-slide myhome-gallery-v3__slide"
                                data-index="<?php echo esc_attr($mhIndex); ?>"
                                data-url="<?php echo esc_url($mhImage->getImageUrl()); ?>"
                                data-width="<?php echo esc_attr($mhImage->getWidth()); ?>"
                                data-height="<?php echo esc_attr($mhImage->getHeight()); ?>"
                        >
                            <div class="myhome-gallery-v3__image">
                                <img
                                        class="lazyload"
                                        src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
                                        data-src="<?php echo esc_url($mhImage->getImageUrl('large')); ?>"
                                        alt="<?php echo esc_attr($mhImage->getAlt()); ?>"
                                >
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </mh-gallery-v3>
</div>
