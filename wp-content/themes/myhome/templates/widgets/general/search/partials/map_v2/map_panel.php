<?php

use Tangibledesign\MyHome\Widgets\General\Search\SearchMapV2TemplateContext;
use Tangibledesign\MyHome\Widgets\General\Search\SearchMapV2Widget;

/* @var SearchMapV2Widget $mhCurrentWidget */
global $mhCurrentWidget;

/* @var SearchMapV2TemplateContext $mhContext */
$mhContext = $args['context'];
$mhInitialMapUnsupported = $mhCurrentWidget->isInitialMapUnsupported();
$mhInitialCount = $mhCurrentWidget->getInitialCount();
$mhMapStyleSelectorSupported = $mhCurrentWidget->isMapStyleSelectorSupported();
$mhDrawLabel = tdf_string('draw');
$mhDrawInstructionLabel = tdf_string('draw_instruction');
$mhCancelLabel = tdf_string('cancel');
$mhRemoveOutlineLabel = tdf_string('remove_outline');
$mhResultsLabel = tdf_string('results');
$mhMapLabel = tdf_string('map');
$mhMapTypeLabel = tdf_string('map_type');
$mhMapControlsLabel = tdf_string('map_controls');
$mhZoomInLabel = tdf_string('zoom_in');
$mhZoomOutLabel = tdf_string('zoom_out');
$mhMapNotSupportedLabel = tdf_string('map_mode_not_supported');
?>
<div class="myhome-search-map-v2-map">
    <mh-v2-search-results-map
        v-bind:features="props.features"
        marker-type="<?php echo esc_attr($mhCurrentWidget->getMarkerType()); ?>"
        v-bind:marker-clustering="<?php echo esc_attr($mhCurrentWidget->isMarkerClusteringEnabled() ? 'true' : 'false'); ?>"
        v-bind:viewport-search-enabled="props.viewportSearchEnabled"
        v-bind:initial-viewport-bounds="props.mapViewportBounds"
        v-bind:initial-viewport-center="props.mapViewportCenter"
        v-bind:initial-viewport-zoom="props.mapViewportZoom"
        v-bind:viewport-restore-revision="props.mapViewportRestoreRevision"
        v-bind:focus-bounds="props.focusBounds"
        v-bind:fit-to-markers-revision="props.fitToMarkersRevision"
        v-bind:current-mobile-tab="props.mobileTab"
        v-bind:result-count="props.count"
        v-bind:maps-v2="props.mapsV2"
        v-bind:unsupported="props.mapUnsupported"
        popup-owner-id="<?php echo esc_attr($mhCurrentWidget->get_id()); ?>"
        v-bind:location-field-id="<?php echo esc_attr($mhCurrentWidget->getLocationFieldId()); ?>"
        v-bind:map-request-state="props.mapRequestState"
        v-bind:draw-filter-map-refresh-pending="props.drawFilterMapRefreshPending"
        v-bind:highlighted-listing-id="props.highlightedListingId"
        v-bind:hovered-listing-id="props.hoveredListingId"
        v-bind:selected-listing-id="props.selectedListingId"
        location-field-key="<?php echo esc_attr($mhCurrentWidget->getLocationFieldKey()); ?>"
        results-label="<?php echo esc_attr($mhResultsLabel); ?>"
        unsupported-label="<?php echo esc_attr($mhMapNotSupportedLabel); ?>"
        initial-map-style="<?php echo esc_attr($mhCurrentWidget->getInitialMapStyle()); ?>"
        show-in-results-label="<?php echo esc_attr(tdf_string('show_in_results')); ?>"
        open-listing-label="<?php echo esc_attr(tdf_string('open_listing')); ?>"
        v-bind:compare-enabled="<?php echo esc_attr(tdf_settings()->isCompareModelsEnabled() ? 'true' : 'false'); ?>"
        compare-label="<?php echo esc_attr(tdf_string('add_to_compare')); ?>"
        listing-link-target="<?php echo esc_attr(tdf_settings()->getListingLinkTarget()); ?>"
        v-bind:map-style-choices="<?php echo htmlspecialchars(json_encode($mhContext->getMapStyleChoices())); ?>"
        v-bind:map-style-selector-supported="<?php echo esc_attr($mhMapStyleSelectorSupported ? 'true' : 'false'); ?>"
        v-on:bounds-change="props.onMapBoundsChange"
        v-on:view-change="props.onMapViewChange"
        v-on:viewport-user-interaction="props.onMapUserViewportInteraction"
        v-on:viewport-reset="props.onViewportReset"
        v-bind:draw-filter="props.drawFilter"
        v-on:draw-filter-change="props.onDrawFilterChange"
        v-on:feature-hover="props.onMapFeatureHover"
        v-on:feature-select="props.onMapFeatureSelect"
        v-on:show-in-results="props.onShowListingInResults"
    >
        <div
            slot-scope="map"
            class="myhome-search-map-v2-map__shell"
            v-bind:data-mh-v2-map-style="map.selectedMapStyle"
        >
            <div
                class="myhome-search-map-v2-map__results-badge"
                v-show="!(map.isDrawModeActive && !map.hasDrawFilter) && !(props.drawFilter && props.inProgress)"
                role="status"
                aria-live="polite"
            >
                <span
                    v-if="!props.isHydrated"
                    class="myhome-search-map-v2-map__results-badge-value myhome-search-map-v2-map__results-badge-value--fallback"
                >
                    <?php echo esc_html($mhInitialCount); ?>
                </span>

                <span class="myhome-search-map-v2-map__results-badge-value myhome-search-map-v2-map__results-badge-value--live">
                    {{ props.count }}
                </span>

                <span class="myhome-search-map-v2-map__results-badge-label">
                    <?php echo esc_html($mhResultsLabel); ?>
                </span>
            </div>

            <div
                v-if="!props.isHydrated"
                class="myhome-search-map-v2-map__ssr-fallback"
            >
                <?php if ($mhInitialMapUnsupported) : ?>
                    <div class="myhome-search-map-v2-map__fallback">
                        <?php echo esc_html($mhMapNotSupportedLabel); ?>
                    </div>
                <?php else : ?>
                    <div class="myhome-search-map-v2-map__stage myhome-search-map-v2-map__stage--ssr" aria-hidden="true">
                        <div class="myhome-search-map-v2-map__surface">
                            <span class="myhome-search-map-v2-map__surface-marker myhome-search-map-v2-map__surface-marker--1"></span>
                            <span class="myhome-search-map-v2-map__surface-marker myhome-search-map-v2-map__surface-marker--2"></span>
                            <span class="myhome-search-map-v2-map__surface-marker myhome-search-map-v2-map__surface-marker--3"></span>
                        </div>

                        <div class="myhome-search-map-v2-map__controls myhome-search-map-v2-map__controls--ssr">
                            <div class="myhome-search-map-v2-map__control-anchor myhome-search-map-v2-map__control-anchor--top">
                                <button
                                    class="myhome-search-map-v2-map__control-button myhome-search-map-v2-map__control-button--action myhome-search-map-v2-map__control-button--draw"
                                    type="button"
                                    disabled
                                    tabindex="-1"
                                >
                                    <span class="myhome-search-map-v2-map__control-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="16 3 21 8 8 21 3 21 3 16 16 3"/>
                                        </svg>
                                    </span>

                                    <span class="myhome-search-map-v2-map__control-text">
                                        <?php echo esc_html($mhDrawLabel); ?>
                                    </span>
                                </button>
                            </div>

                            <div class="myhome-search-map-v2-map__control-anchor myhome-search-map-v2-map__control-anchor--bottom">
                                <div class="myhome-search-map-v2-map__control-cluster">
                                    <?php if ($mhMapStyleSelectorSupported) : ?>
                                        <div class="myhome-search-map-v2-map__style-control">
                                            <button
                                                class="myhome-search-map-v2-map__control-button myhome-search-map-v2-map__control-button--action myhome-search-map-v2-map__control-button--map-trigger"
                                                type="button"
                                                disabled
                                                tabindex="-1"
                                            >
                                                <span class="myhome-search-map-v2-map__control-icon myhome-search-map-v2-map__control-icon--map-trigger" aria-hidden="true">
                                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                                        <polygon points="12 2 2 7 12 12 22 7 12 2" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <polyline points="2 17 12 22 22 17" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <polyline points="2 12 12 17 22 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </span>

                                                <span class="myhome-search-map-v2-map__control-text">
                                                    <?php echo esc_html($mhMapLabel); ?>
                                                </span>

                                                <span class="myhome-search-map-v2-map__control-chevron" aria-hidden="true">
                                                    <svg width="12" height="8" viewBox="0 0 12 8" fill="none">
                                                        <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <div class="myhome-search-map-v2-map__control-panel myhome-search-map-v2-map__control-panel--zoom">
                                        <button
                                            class="myhome-search-map-v2-map__control-button myhome-search-map-v2-map__control-button--icon-only"
                                            type="button"
                                            disabled
                                            tabindex="-1"
                                        >
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                <path d="M8 3.33337V12.6667M3.33337 8H12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                            </svg>
                                        </button>

                                        <button
                                            class="myhome-search-map-v2-map__control-button myhome-search-map-v2-map__control-button--icon-only"
                                            type="button"
                                            disabled
                                            tabindex="-1"
                                        >
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                <path d="M3.33337 8H12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="myhome-search-map-v2-map__live">
                <div v-if="props.mapUnsupported" class="myhome-search-map-v2-map__fallback">
                    <?php echo esc_html($mhMapNotSupportedLabel); ?>
                </div>

                <div v-else-if="map.loadError !== ''" class="myhome-search-map-v2-map__fallback">
                    {{ map.loadError }}
                </div>

                <div v-else class="myhome-search-map-v2-map__stage">
                    <div class="myhome-search-map-v2-map__canvas" v-bind="map.canvasAttrs"></div>

                    <div class="myhome-search-map-v2-map__controls" aria-label="<?php echo esc_attr($mhMapControlsLabel); ?>">
                        <div
                            v-if="map.isDrawModeActive && !map.hasDrawFilter"
                            class="myhome-search-map-v2-map__instruction-banner"
                            role="status"
                            aria-live="polite"
                        >
                            <span class="myhome-search-map-v2-map__instruction-text">
                                <?php echo esc_html($mhDrawInstructionLabel); ?>
                            </span>

                            <button
                                class="myhome-search-map-v2-map__instruction-cancel"
                                type="button"
                                v-on:click.stop="map.cancelDrawMode()"
                            >
                                <?php echo esc_html($mhCancelLabel); ?>
                            </button>
                        </div>

                        <div class="myhome-search-map-v2-map__control-anchor myhome-search-map-v2-map__control-anchor--top">
                            <button
                                v-if="!(map.isDrawModeActive && !map.hasDrawFilter)"
                                class="myhome-search-map-v2-map__control-button myhome-search-map-v2-map__control-button--action myhome-search-map-v2-map__control-button--draw"
                                type="button"
                                v-bind:disabled="!map.isDrawAvailable"
                                v-on:click.stop="map.hasDrawFilter ? map.clearDrawFilter() : map.activateDrawMode()"
                                v-bind:aria-label="map.hasDrawFilter ? <?php echo esc_attr(wp_json_encode($mhRemoveOutlineLabel)); ?> : <?php echo esc_attr(wp_json_encode($mhDrawLabel)); ?>"
                                v-bind:title="map.hasDrawFilter ? <?php echo esc_attr(wp_json_encode($mhRemoveOutlineLabel)); ?> : <?php echo esc_attr(wp_json_encode($mhDrawLabel)); ?>"
                            >
                                <span v-if="!map.hasDrawFilter" class="myhome-search-map-v2-map__control-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon points="16 3 21 8 8 21 3 21 3 16 16 3"/>
                                    </svg>
                                </span>

                                <span class="myhome-search-map-v2-map__control-text">
                                    {{ map.hasDrawFilter ? <?php echo esc_html(wp_json_encode($mhRemoveOutlineLabel)); ?> : <?php echo esc_html(wp_json_encode($mhDrawLabel)); ?> }}
                                </span>
                            </button>
                        </div>

                        <div class="myhome-search-map-v2-map__control-anchor myhome-search-map-v2-map__control-anchor--bottom">
                            <div class="myhome-search-map-v2-map__control-cluster">
                                <div
                                    v-if="map.mapStyleSelectorSupported"
                                    class="myhome-search-map-v2-map__style-control"
                                    data-mh-v2-search-results-map-style-root="true"
                                >
                                    <button
                                        class="myhome-search-map-v2-map__control-button myhome-search-map-v2-map__control-button--action myhome-search-map-v2-map__control-button--map-trigger"
                                        type="button"
                                        v-bind:disabled="!map.isMapStyleSelectorAvailable"
                                        v-bind:aria-expanded="map.mapStyleSelectorOpen ? 'true' : 'false'"
                                        aria-haspopup="dialog"
                                        v-on:click.stop="map.toggleMapStyleSelector"
                                        aria-label="<?php echo esc_attr($mhMapLabel); ?>"
                                        title="<?php echo esc_attr($mhMapLabel); ?>"
                                    >
                                        <span class="myhome-search-map-v2-map__control-icon myhome-search-map-v2-map__control-icon--map-trigger" aria-hidden="true">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                                <polygon points="12 2 2 7 12 12 22 7 12 2" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                                <polyline points="2 17 12 22 22 17" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                                <polyline points="2 12 12 17 22 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>

                                        <span class="myhome-search-map-v2-map__control-text">
                                            <?php echo esc_html($mhMapLabel); ?>
                                        </span>

                                        <span class="myhome-search-map-v2-map__control-chevron" aria-hidden="true">
                                            <svg width="12" height="8" viewBox="0 0 12 8" fill="none">
                                                <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </button>

                                    <div
                                        v-if="map.mapStyleSelectorOpen"
                                        class="myhome-search-map-v2-map__style-popup"
                                        role="dialog"
                                        v-bind:aria-label="<?php echo esc_attr(wp_json_encode($mhMapTypeLabel)); ?>"
                                    >
                                        <div
                                            class="myhome-search-map-v2-map__style-options"
                                            role="radiogroup"
                                            v-bind:aria-label="<?php echo esc_attr(wp_json_encode($mhMapTypeLabel)); ?>"
                                        >
                                            <button
                                                v-for="option in map.mapStyleOptions"
                                                v-bind:key="option.value"
                                                class="myhome-search-map-v2-map__style-option"
                                                v-bind:class="{
                                                    'myhome-search-map-v2-map__style-option--active': map.selectedMapStyle === option.value
                                                }"
                                                type="button"
                                                role="radio"
                                                v-bind:aria-checked="map.selectedMapStyle === option.value ? 'true' : 'false'"
                                                v-on:click.stop="map.selectMapStyle(option.value)"
                                            >
                                                <span class="myhome-search-map-v2-map__style-option-radio" aria-hidden="true">
                                                    <span class="myhome-search-map-v2-map__style-option-radio-dot"></span>
                                                </span>

                                                <span class="myhome-search-map-v2-map__style-option-label">
                                                    {{ option.label }}
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="myhome-search-map-v2-map__control-panel myhome-search-map-v2-map__control-panel--zoom">
                                    <button
                                        class="myhome-search-map-v2-map__control-button myhome-search-map-v2-map__control-button--icon-only"
                                        type="button"
                                        v-bind:disabled="props.mapUnsupported || map.loadError !== ''"
                                        v-on:click="map.zoomIn"
                                        aria-label="<?php echo esc_attr($mhZoomInLabel); ?>"
                                    >
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="M8 3.33337V12.6667M3.33337 8H12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        </svg>
                                    </button>

                                    <button
                                        class="myhome-search-map-v2-map__control-button myhome-search-map-v2-map__control-button--icon-only"
                                        type="button"
                                        v-bind:disabled="props.mapUnsupported || map.loadError !== ''"
                                        v-on:click="map.zoomOut"
                                        aria-label="<?php echo esc_attr($mhZoomOutLabel); ?>"
                                    >
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="M3.33337 8H12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </mh-v2-search-results-map>
</div>
