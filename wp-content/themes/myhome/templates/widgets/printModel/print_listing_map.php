<?php

use Tangibledesign\MyHome\Widgets\PrintModel\PrintListingMapWidget;

/* @var PrintListingMapWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhMapViewData = $mhCurrentWidget->getMapViewData();
if ($mhMapViewData === null) {
    return;
}
?>
<div class="myhome-app">
    <mh-simple-map
            map-id="myhome-listing-map-<?php echo esc_attr($mhCurrentWidget->get_id()); ?>"
            map-type="<?php echo esc_attr($mhMapViewData['mapType']); ?>"
            :zoom="<?php echo esc_attr($mhMapViewData['zoom']); ?>"
            :position="<?php echo htmlspecialchars(json_encode($mhMapViewData['position'])); ?>"
            :maps-v2="<?php echo htmlspecialchars(wp_json_encode($mhMapViewData['mapsV2'])); ?>"
    >
        <template slot-scope="props">
            <div v-if="props.loadError !== ''" class="myhome-search-map-v2-map__fallback">
                {{ props.loadError }}
            </div>

            <div
                    v-if="props.loadError === ''"
                    id="myhome-listing-map-<?php echo esc_attr($mhCurrentWidget->get_id()); ?>"
                    class="myhome-listing-map"
            ></div>
        </template>
    </mh-simple-map>
</div>
