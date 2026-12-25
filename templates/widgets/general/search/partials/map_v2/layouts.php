<?php

use Tangibledesign\MyHome\Widgets\General\Search\SearchMapV2TemplateContext;

/* @var SearchMapV2TemplateContext $mhContext */
$mhContext = $args['context'];
$mhRenderField = $args['render_field'];
$mhListLabel = tdf_string('list');
$mhMapLabel = tdf_string('map');
$mhMapIcon = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    <polygon points="1 6 8 2 16 6 23 2 23 18 16 22 8 18 1 22 1 6"></polygon>
    <line x1="8" y1="2" x2="8" y2="18"></line>
    <line x1="16" y1="6" x2="16" y2="22"></line>
</svg>
SVG;
$mhListIcon = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    <line x1="8" y1="6" x2="21" y2="6"></line>
    <line x1="8" y1="12" x2="21" y2="12"></line>
    <line x1="8" y1="18" x2="21" y2="18"></line>
    <line x1="3" y1="6" x2="3.01" y2="6"></line>
    <line x1="3" y1="12" x2="3.01" y2="12"></line>
    <line x1="3" y1="18" x2="3.01" y2="18"></line>
</svg>
SVG;
?>
<div class="myhome-search-map-v2__content">
    <div class="myhome-search-map-v2__floating-toggle">
        <button
            type="button"
            class="myhome-button myhome-button--primary-1 myhome-button-border-radius-selector myhome-search-map-v2__floating-toggle-button"
            v-bind:aria-label="props.mobileTab === 'map' ? '<?php echo esc_js($mhListLabel); ?>' : '<?php echo esc_js($mhMapLabel); ?>'"
            v-on:click="props.setMobileTab(props.mobileTab === 'map' ? 'list' : 'map')"
        >
            <span class="myhome-search-map-v2__floating-toggle-label myhome-search-map-v2__floating-toggle-label--fallback">
                <span class="myhome-search-map-v2__floating-toggle-state">
                    <span class="myhome-search-map-v2__floating-toggle-icon">
                        <?php echo tdf_filter($mhMapIcon); ?>
                    </span>

                    <span class="myhome-search-map-v2__floating-toggle-text">
                        <?php echo esc_html($mhMapLabel); ?>
                    </span>
                </span>
            </span>

            <span class="myhome-search-map-v2__floating-toggle-label myhome-search-map-v2__floating-toggle-label--live">
                <span v-if="props.mobileTab === 'map'" class="myhome-search-map-v2__floating-toggle-state">
                    <span class="myhome-search-map-v2__floating-toggle-icon">
                        <?php echo tdf_filter($mhListIcon); ?>
                    </span>

                    <span class="myhome-search-map-v2__floating-toggle-text">
                        <?php echo esc_html($mhListLabel); ?>
                    </span>
                </span>

                <span v-else class="myhome-search-map-v2__floating-toggle-state">
                    <span class="myhome-search-map-v2__floating-toggle-icon">
                        <?php echo tdf_filter($mhMapIcon); ?>
                    </span>

                    <span class="myhome-search-map-v2__floating-toggle-text">
                        <?php echo esc_html($mhMapLabel); ?>
                    </span>
                </span>
            </span>
        </button>
    </div>

    <mh-v2-search-results-desktop-layout
        v-bind:layout-mode="props.layoutMode"
        v-bind:results-lock-enabled="props.hasMapViewportResultsLock"
    >
        <div class="myhome-search-map-v2__desktop-layouts">
            <div
                class="myhome-search-map-v2__layout"
                data-mh-search-map-v2-layout-boundary="true"
                v-bind:data-mh-search-map-v2-results-lock="props.hasMapViewportResultsLock ? 'map' : 'none'"
                v-bind:class="{
                    'myhome-search-map-v2__mobile-layout': props.isMobileViewport,
                    'myhome-search-map-v2__desktop-split': !props.isMobileViewport && props.layoutMode === 'split',
                    'myhome-search-map-v2__desktop-grid': !props.isMobileViewport && props.layoutMode === 'grid',
                    'myhome-search-map-v2__desktop-map': !props.isMobileViewport && props.layoutMode === 'map'
                }"
            >
                <div
                    v-if="props.isMobileViewport || props.layoutMode !== 'grid'"
                    class="myhome-search-map-v2__canonical-map myhome-search-map-v2__map-column"
                    v-bind:class="{
                        'myhome-search-map-v2__mobile-map': props.isMobileViewport,
                        'myhome-search-map-v2__desktop-split-map': !props.isMobileViewport && props.layoutMode === 'split',
                        'myhome-search-map-v2__desktop-map-panel': !props.isMobileViewport && props.layoutMode === 'map',
                        'myhome-search-map-v2__map-column--full': !props.isMobileViewport && props.layoutMode === 'map'
                    }"
                    data-mh-search-map-v2-layout-map-column="true"
                >
                    <div
                        class="myhome-search-map-v2__map-column-inner"
                        v-bind:class="{
                            'myhome-search-map-v2__map-column-inner--full': !props.isMobileViewport && props.layoutMode === 'map'
                        }"
                        data-mh-search-map-v2-layout-target="true"
                    >
                        <?php get_template_part('templates/widgets/general/search/partials/map_v2/map_panel', null, ['context' => $mhContext]); ?>
                    </div>
                </div>

                <div
                    class="myhome-search-map-v2__canonical-results"
                    v-show="props.isMobileViewport || props.layoutMode !== 'map'"
                >
                    <?php get_template_part('templates/widgets/general/search/partials/map_v2/results_panel'); ?>
                </div>
            </div>
        </div>
    </mh-v2-search-results-desktop-layout>
</div>
