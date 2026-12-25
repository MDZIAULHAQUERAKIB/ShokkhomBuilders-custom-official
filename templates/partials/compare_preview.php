<?php
$comparePreviewGapDesktop = 24;
$comparePreviewGapTablet = 20;
$comparePreviewGapMobile = 10;

$resolveComparePreviewGap = static function ($value, float $fallback): float {
    if (is_array($value) && isset($value['size']) && is_numeric($value['size'])) {
        return (float)$value['size'];
    }

    if (is_numeric($value)) {
        return (float)$value;
    }

    return $fallback;
};

$kit = function_exists('tdf_current_kit') ? tdf_current_kit() : false;

if ($kit) {
    $comparePreviewGapDesktop = $resolveComparePreviewGap(
        $kit->get_settings_for_display('myhome_compare_preview_cards_gap'),
        $comparePreviewGapDesktop
    );

    $comparePreviewGapTablet = $resolveComparePreviewGap(
        $kit->get_settings_for_display('myhome_compare_preview_cards_gap_tablet'),
        $comparePreviewGapDesktop
    );

    $comparePreviewGapMobile = $resolveComparePreviewGap(
        $kit->get_settings_for_display('myhome_compare_preview_cards_gap_mobile'),
        $comparePreviewGapTablet
    );
}
?>

<div class="myhome-app myhome-compare-preview-wrapper">
    <div class="myhome-compare-preview-wrapper__container">
        <template>
            <mh-compare-preview
                    class="myhome-compare-preview"
                    prefix="myhome"
                    :swiper-config="<?php echo htmlspecialchars(json_encode([
                        'loop' => false,
                        'spaceBetween' => $comparePreviewGapDesktop,
                        'slidesPerView' => 4,
                        'breakpoints' => [
                            // Mobile: show exactly 2 cards
                            0 => [
                                'slidesPerView' => 2,
                                'spaceBetween' => $comparePreviewGapMobile,
                            ],
                            768 => [
                                'slidesPerView' => 2.2,
                                'spaceBetween' => $comparePreviewGapTablet,
                            ],
                            1024 => [
                                'slidesPerView' => 3,
                                'spaceBetween' => $comparePreviewGapTablet,
                            ],
                            1366 => [
                                'slidesPerView' => 4,
                                'spaceBetween' => $comparePreviewGapDesktop,
                            ],
                        ],
                    ])); ?>"
            compare-page-url="<?php echo esc_url(tdf_settings()->getComparePageUrl()); ?>"
            >
                <div
                        slot-scope="props"
                        class="myhome-compare-preview"
                        :class="{
                            'myhome-compare-preview--hidden': props.count === 0,
                            'myhome-compare-preview--open': props.open && props.count > 0
                        }"
                >
                    <button
                            class="myhome-compare-preview__badge"
                            type="button"
                            @click.prevent="props.onOpen"
                            v-if="props.count > 0"
                    >
                        <span class="myhome-compare-preview__badge-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
                                <path d="M213.66,181.66l-32,32a8,8,0,0,1-11.32-11.32L188.69,184H48a8,8,0,0,1,0-16H188.69l-18.35-18.34a8,8,0,0,1,11.32-11.32l32,32A8,8,0,0,1,213.66,181.66Zm-139.32-64a8,8,0,0,0,11.32-11.32L67.31,88H208a8,8,0,0,0,0-16H67.31L85.66,53.66A8,8,0,0,0,74.34,42.34l-32,32a8,8,0,0,0,0,11.32Z"></path>
                            </svg>
                        </span>
                        <span class="myhome-compare-preview__badge-label">
                            <?php echo esc_html(tdf_string('compare')); ?>
                        </span>
                        <span class="myhome-compare-preview__badge-count">
                            {{ props.count }}
                        </span>
                    </button>

                    <div class="myhome-compare-preview__surface">
                        <div class="myhome-compare-preview__overlay">
                            <div class="myhome-compare-preview__header">
                                <div class="myhome-compare-preview__meta">
                                    <div class="myhome-compare-preview__title">
                                        <span class="myhome-compare-preview__title-label">
                                            <?php echo esc_html(tdf_string('compare')); ?>
                                        </span>

                                        <span class="myhome-compare-preview__title-count">
                                            {{ props.count }}
                                        </span>
                                    </div>

                                    <template v-if="props.models.length < 2">
                                        <div
                                                v-if="props.count === 1"
                                                class="myhome-compare-preview__hint"
                                        >
                                            <span class="myhome-compare-preview__hint-text">
                                                <?php echo tdf_string('compare_info_text'); ?>
                                            </span>
                                        </div>
                                    </template>
                                </div>

                                <div class="myhome-compare-preview__actions">
                                    <div
                                            class="myhome-compare-preview__nav myhome-box-arrows"
                                            :class="{'myhome-compare-preview__nav--hidden': props.swiper.isBeginning && props.swiper.isEnd}"
                                    >
                                        <div
                                                class="myhome-box-arrow"
                                                :class="{'myhome-box-arrow--disabled': props.swiper.isBeginning}"
                                                @click="props.prevSlide"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                                <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
                                            </svg>
                                        </div>

                                        <div
                                                class="myhome-box-arrow"
                                                :class="{'myhome-box-arrow--disabled': props.swiper.isEnd}"
                                                @click="props.nextSlide"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                                <path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/>
                                            </svg>
                                        </div>
                                    </div>

                                    <div
                                            v-if="props.models.length >= 2"
                                            class="myhome-compare-preview__cta-wrapper"
                                    >
                                        <a
                                                class="myhome-button myhome-button--primary-1 myhome-compare-preview__cta"
                                                href="<?php echo esc_url(tdf_settings()->getComparePageUrl()); ?>"
                                        >
                                            <?php echo esc_html(tdf_string('compare')); ?>
                                        </a>
                                    </div>

                                    <button
                                            type="button"
                                            class="myhome-button myhome-button--secondary myhome-compare-preview__close-button"
                                            @click.prevent="props.onOpen"
                                            aria-label="<?php echo esc_attr(tdf_string('close')); ?>"
                                    >
                                        <?php echo esc_html(tdf_string('close')); ?>
                                    </button>
                                </div>
                            </div>

                            <div class="myhome-compare-preview__body">
                                <div class="myhome-compare-preview__list">
                                    <div class="myhome-swiper-container">
                                        <div class="myhome-swiper-wrapper">
                                            <div
                                                    v-for="model in props.models"
                                                    :key="model.id"
                                                    class="myhome-swiper-slide"
                                            >
                                                <a
                                                        class="myhome-compare-preview-card"
                                                        :key="'myhome-compare-model-' + model.id"
                                                        :href="model.url"
                                                >
                                                    <div class="myhome-compare-preview-card__image">
                                                        <img :src="model.image" :alt="model.name">

                                                        <div
                                                                class="myhome-compare-preview-card__remove"
                                                                @click.prevent="props.removeModel(model.id)"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                                                <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/>
                                                            </svg>
                                                        </div>
                                                    </div>

                                                    <h3 class="myhome-compare-preview-card__label" v-html="model.name"></h3>
                                                </a>
                                            </div>

                                            <div
                                                    v-for="index in props.placeholderNumber"
                                                    class="myhome-swiper-slide"
                                                    :key="'placeholder-' + index"
                                            >
                                                <div class="myhome-compare-preview-card myhome-compare-preview-card--placeholder">
                                                    <div class="myhome-compare-preview-card__image myhome-compare-preview-card__image--placeholer">
                                                        <img
                                                                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAMAAAACCAQAAAA3fa6RAAAADklEQVR42mNkAANGCAUAACMAA2w/AMgAAAAASUVORK5CYII="
                                                                alt="placeholder"
                                                        >
                                                    </div>

                                                    <p class="myhome-compare-preview-card__placeholder-label">
                                                        <?php echo esc_html(tdf_string('empty_slot')); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </mh-compare-preview>
        </template>
    </div>
</div>
