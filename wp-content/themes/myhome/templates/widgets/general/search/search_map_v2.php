<?php

use Tangibledesign\Framework\Search\V2\SearchFieldSectionItem;
use Tangibledesign\MyHome\Widgets\General\Search\SearchMapV2TemplateContext;
use Tangibledesign\MyHome\Widgets\General\Search\SearchMapV2Widget;

/* @var SearchMapV2Widget $mhCurrentWidget */
global $mhCurrentWidget, $mhSearchField, $mhMapSearchPortalTarget;

/* @var SearchMapV2TemplateContext $mhContext */
$mhContext = $mhCurrentWidget->getTemplateContext();
$mhInitialResponse = $mhCurrentWidget->getInitialResponse();
$mhInitialResponseForVue = $mhInitialResponse;
unset($mhInitialResponseForVue['renderedResultsHtml']);
$mhInitialMapResponse = $mhCurrentWidget->getInitialMapResponse();
$mhMapSearchPortalTarget = $mhContext->getMapSearchPortalTarget();
$mhInitialLayout = $mhCurrentWidget->getInitialLayout();
$mhInitialCount = $mhCurrentWidget->getInitialCount();

add_filter('tdf/portals', static function ($portals) use ($mhMapSearchPortalTarget) {
    $portals[] = $mhMapSearchPortalTarget;

    return array_values(array_unique($portals));
});

$mhRenderField = static function (SearchFieldSectionItem $mhSectionItem, string $mhLayout, array $mhArgs = []) use (&$mhSearchField) {
    $mhSearchField = $mhSectionItem->getField();

    get_template_part(
        'templates/widgets/general/search/partials/fields/' . $mhLayout . '/' . $mhSearchField->getType(),
        null,
        $mhArgs
    );
};
?>
<div class="myhome-app">
    <mh-v2-search-state-compat
        base-url="<?php echo esc_url($mhCurrentWidget->getBaseUrl()); ?>"
        v-bind:sections="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getSections())); ?>"
        v-bind:dependency-terms="<?php echo htmlspecialchars(json_encode(tdf_app('dependency_terms'))); ?>"
        v-bind:initial-filters="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getInitialFilters())); ?>"
        initial-sort="<?php echo esc_attr($mhCurrentWidget->getInitialSortBy()); ?>"
        v-bind:initial-page="<?php echo esc_attr($mhCurrentWidget->getCurrentPage()); ?>"
        v-bind:per-page="<?php echo esc_attr($mhCurrentWidget->getLimit()); ?>"
        v-bind:initial-bounds="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getInitialViewportBounds())); ?>"
        v-bind:location-field-id="<?php echo esc_attr($mhCurrentWidget->getLocationFieldId()); ?>"
        location-field-key="<?php echo esc_attr($mhCurrentWidget->getLocationFieldKey()); ?>"
        selected-location-label="<?php echo esc_attr(tdf_string('selected_location')); ?>"
        viewport-location-label="<?php echo esc_attr(tdf_string('area_visible_on_map')); ?>"
        drawn-map-area-label="<?php echo esc_attr(tdf_string('drawn_map_area')); ?>"
        v-bind:viewport-search-supported="<?php echo esc_attr($mhCurrentWidget->isViewportSearchSupported() ? 'true' : 'false'); ?>"
        v-bind:initial-viewport-search-enabled="<?php echo esc_attr($mhCurrentWidget->isInitialViewportSearchEnabled() ? 'true' : 'false'); ?>"
        v-bind:initial-response="<?php echo htmlspecialchars(json_encode($mhInitialResponseForVue)); ?>"
        v-bind:initial-map-response="<?php echo htmlspecialchars(json_encode($mhInitialMapResponse)); ?>"
        v-bind:marker-clustering="<?php echo esc_attr($mhCurrentWidget->isMarkerClusteringEnabled() ? 'true' : 'false'); ?>"
        v-bind:user-ids="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getUserIds())); ?>"
        initial-layout="<?php echo esc_attr($mhCurrentWidget->getInitialLayout()); ?>"
        scroll-to-selector=".myhome-search-map-v2"
    >
        <div
            slot-scope="props"
            class="myhome-search-map-v2"
            x-ignore
            data-mh-search-map-v2-root="true"
            data-mh-search-map-v2-hydrated="false"
            data-mh-search-map-v2-initial-layout="<?php echo esc_attr($mhInitialLayout); ?>"
            data-mh-search-map-v2-initial-count="<?php echo esc_attr($mhInitialCount); ?>"
            v-bind:data-mh-search-map-v2-hydrated="props.isHydrated ? 'true' : 'false'"
            v-bind:class="{
                'myhome-search-map-v2--pre-hydration': !props.isHydrated,
                'myhome-search-map-v2--hydrated': props.isHydrated,
                'myhome-search-map-v2--elementor-preview': props.isElementorEditorPreview,
                'myhome-search-map-v2--loading': props.inProgress,
                'myhome-search-map-v2--map-results-lock': props.hasMapViewportResultsLock,
                'myhome-search-map-v2--map-results-refreshing': props.useResultsOverlayLoading,
                'myhome-search-map-v2--mobile-map': props.mobileTab === 'map',
                'myhome-search-map-v2--layout-split': props.layoutMode === 'split',
                'myhome-search-map-v2--layout-grid': props.layoutMode === 'grid',
                'myhome-search-map-v2--layout-map': props.layoutMode === 'map'
            }"
        >
            <?php get_template_part('templates/widgets/general/search/partials/map_v2/rail', null, [
                'context' => $mhContext,
                'render_field' => $mhRenderField,
            ]); ?>

            <?php get_template_part('templates/widgets/general/search/partials/map_v2/layouts', null, [
                'context' => $mhContext,
                'render_field' => $mhRenderField,
            ]); ?>

        </div>
    </mh-v2-search-state-compat>
</div>
