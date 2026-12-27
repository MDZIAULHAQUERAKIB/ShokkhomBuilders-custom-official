<?php
/* @var Tangibledesign\MyHome\Widgets\Listing\ListingMapWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhMapViewData = $mhCurrentWidget->getMapViewData();
if ($mhMapViewData === null) {
    return;
}
?>

<div class="myhome-listing-map-anchor"></div>

<div class="myhome-listing-section myhome-app">
    <?php if ($mhCurrentWidget->hasLabel()) : ?>
        <h3 class="myhome-listing-section__label">
            <?php echo esc_html($mhCurrentWidget->getLabel()); ?>
        </h3>
    <?php endif; ?>

    <div class="myhome-listing-section__content">
        <mh-simple-map
                map-id="myhome-listing-map-<?php echo esc_attr($mhCurrentWidget->get_id()); ?>"
                map-type="<?php echo esc_attr($mhMapViewData['mapType']); ?>"
                v-bind:zoom="<?php echo esc_attr($mhMapViewData['zoom']); ?>"
                v-bind:position="<?php echo htmlspecialchars(json_encode($mhMapViewData['position'])); ?>"
                v-bind:maps-v2="<?php echo htmlspecialchars(wp_json_encode($mhMapViewData['mapsV2'])); ?>"
                v-bind:map-style-choices="<?php echo htmlspecialchars(wp_json_encode($mhMapViewData['mapStyleChoices'])); ?>"
                v-bind:map-style-selector-supported="<?php echo esc_attr($mhMapViewData['mapStyleSelectorSupported'] ? 'true' : 'false'); ?>"
                marker-type="<?php echo esc_attr($mhMapViewData['markerType']); ?>"
                marker-price="<?php echo esc_attr($mhMapViewData['markerPrice']); ?>"
                marker-label="<?php echo esc_attr($mhMapViewData['markerLabel']); ?>"
                controls-variant="enhanced"
        >
            <div slot-scope="props" class="myhome-single-map myhome-single-map--listing">
                <div
                        v-if="props.mapStyleSelectorSupported && !props.isStreetViewVisible"
                        class="myhome-single-map__style-control"
                        data-myhome-single-map-style-root="true"
                >
                    <button
                            class="myhome-single-map__control-button myhome-single-map__control-button--action myhome-single-map__control-button--map-trigger"
                            type="button"
                            v-bind:disabled="!props.isMapStyleSelectorAvailable"
                            v-bind:aria-expanded="props.mapStyleSelectorOpen ? 'true' : 'false'"
                            aria-haspopup="dialog"
                            aria-label="<?php esc_attr_e('Map', 'myhome'); ?>"
                            title="<?php esc_attr_e('Map', 'myhome'); ?>"
                            v-on:click.stop="props.toggleMapStyleSelector"
                    >
                        <span class="myhome-single-map__control-icon myhome-single-map__control-icon--map-trigger" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <polygon points="12 2 2 7 12 12 22 7 12 2" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="2 17 12 22 22 17" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="2 12 12 17 22 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>

                        <span class="myhome-single-map__control-text">
                            <?php esc_html_e('Map', 'myhome'); ?>
                        </span>

                        <span class="myhome-single-map__control-chevron" aria-hidden="true">
                            <svg width="12" height="8" viewBox="0 0 12 8" fill="none">
                                <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>

                    <div
                            v-if="props.mapStyleSelectorOpen"
                            class="myhome-single-map__style-popup"
                            role="dialog"
                            aria-label="<?php esc_attr_e('Map type', 'myhome'); ?>"
                    >
                        <div
                                class="myhome-single-map__style-options"
                                role="radiogroup"
                                aria-label="<?php esc_attr_e('Map type', 'myhome'); ?>"
                        >
                            <button
                                    v-for="option in props.mapStyleOptions"
                                    v-bind:key="option.value"
                                    class="myhome-single-map__style-option"
                                    v-bind:class="{
                                        'myhome-single-map__style-option--active': props.selectedMapStyle === option.value
                                    }"
                                    type="button"
                                    role="radio"
                                    v-bind:aria-checked="props.selectedMapStyle === option.value ? 'true' : 'false'"
                                    v-on:click.stop="props.selectMapStyle(option.value)"
                            >
                                <span class="myhome-single-map__style-option-radio" aria-hidden="true">
                                    <span class="myhome-single-map__style-option-radio-dot"></span>
                                </span>

                                <span class="myhome-single-map__style-option-label">
                                    {{ option.label }}
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <div v-if="props.loadError !== ''" class="myhome-search-map-v2-map__fallback">
                    {{ props.loadError }}
                </div>

                <div v-if="props.loadError === '' && !props.isStreetViewVisible" class="myhome-single-map__controls" aria-label="<?php esc_attr_e('Map controls', 'myhome'); ?>">
                    <div
                            v-if="props.canFullscreen"
                            class="myhome-single-map__control-panel myhome-single-map__control-panel--fullscreen"
                    >
                        <button
                                class="myhome-single-map__control-button"
                                type="button"
                                v-bind:disabled="!props.ready"
                                v-bind:aria-label="props.isFullscreen ? '<?php echo esc_js(esc_html__('Exit fullscreen', 'myhome')); ?>' : '<?php echo esc_js(esc_html__('Enter fullscreen', 'myhome')); ?>'"
                                v-bind:aria-pressed="props.isFullscreen ? 'true' : 'false'"
                                v-bind:title="props.isFullscreen ? '<?php echo esc_js(esc_html__('Exit fullscreen', 'myhome')); ?>' : '<?php echo esc_js(esc_html__('Enter fullscreen', 'myhome')); ?>'"
                                v-on:click="props.toggleFullscreen"
                        >
                            <svg v-if="!props.isFullscreen" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M5.33337 2.66663H2.66671V5.33329M10.6667 2.66663H13.3334V5.33329M13.3334 10.6666V13.3333H10.6667M5.33337 13.3333H2.66671V10.6666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.33337 6.33329L2.66671 2.66663M9.66671 6.33329L13.3334 2.66663M9.66671 9.66663L13.3334 13.3333M6.33337 9.66663L2.66671 13.3333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>

                            <svg v-else width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M6 2.66663H2.66666V5.99996M10 2.66663H13.3333V5.99996M13.3333 10V13.3333H10M6 13.3333H2.66666V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.66666 2.66663L6 5.99996M13.3333 2.66663L10 5.99996M13.3333 13.3333L10 10M2.66666 13.3333L6 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>

                    <div class="myhome-single-map__control-panel myhome-single-map__control-panel--zoom">
                        <button
                                class="myhome-single-map__control-button"
                                type="button"
                                v-bind:disabled="!props.ready"
                                v-on:click="props.zoomIn"
                                aria-label="<?php esc_attr_e('Zoom in', 'myhome'); ?>"
                                title="<?php esc_attr_e('Zoom in', 'myhome'); ?>"
                        >
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M8 3.33337V12.6667M3.33337 8H12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </button>

                        <button
                                class="myhome-single-map__control-button"
                                type="button"
                                v-bind:disabled="!props.ready"
                                v-on:click="props.zoomOut"
                                aria-label="<?php esc_attr_e('Zoom out', 'myhome'); ?>"
                                title="<?php esc_attr_e('Zoom out', 'myhome'); ?>"
                        >
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.33337 8H12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div
                        v-if="props.loadError === ''"
                        id="myhome-listing-map-<?php echo esc_attr($mhCurrentWidget->get_id()); ?>"
                        class="myhome-listing-map myhome-single-map__canvas"
                ></div>
            </div>
        </mh-simple-map>
    </div>
</div>
