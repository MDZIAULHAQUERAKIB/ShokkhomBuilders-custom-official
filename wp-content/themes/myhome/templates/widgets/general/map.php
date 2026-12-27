<?php

use Tangibledesign\Framework\Widgets\General\MapWidget;

/* @var MapWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhMapsV2 = tdf_app('maps_v2_runtime')->toArray();
?>
<div class="myhome-app">
    <mh-simple-map
            map-id="myhome-map-<?php echo esc_attr($mhCurrentWidget->get_id()); ?>"
            map-type="roadmap"
            position-json="<?php echo esc_attr(wp_json_encode($mhCurrentWidget->getPosition())); ?>"
            v-bind:zoom="<?php echo esc_attr($mhCurrentWidget->getZoom()); ?>"
            maps-v2-json="<?php echo esc_attr(wp_json_encode($mhMapsV2)); ?>"
            marker-type="<?php echo esc_attr($mhCurrentWidget->getMarkerType()); ?>"
            icon="<?php echo esc_attr($mhCurrentWidget->getIcon()); ?>"
    >
        <div slot-scope="props">
            <div
                    id="myhome-map-<?php echo esc_attr($mhCurrentWidget->get_id()); ?>"
                    class="myhome-map myhome-single-map__canvas"
            >
                <span v-if="props.loadError !== ''">{{ props.loadError }}</span>
            </div>
        </div>
    </mh-simple-map>
</div>
