<?php
/* @var \Tangibledesign\MyHome\Widgets\Listing\ListingAddressWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}

$mhAddress = $mhModel->getAddress();
if (empty($mhAddress)) {
    return;
}
?>
<div class="myhome-app myhome-listing-address">
    <div class="myhome-listing-address__icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
            <path d="M480-480q33 0 56.5-23.5T560-560q0-33-23.5-56.5T480-640q-33 0-56.5 23.5T400-560q0 33 23.5 56.5T480-480Zm0 294q122-112 181-203.5T720-552q0-109-69.5-178.5T480-800q-101 0-170.5 69.5T240-552q0 71 59 162.5T480-186Zm0 106Q319-217 239.5-334.5T160-552q0-150 96.5-239T480-880q127 0 223.5 89T800-552q0 100-79.5 217.5T480-80Zm0-480Z"/>
        </svg>
    </div>

    <span class="myhome-listing-address__value">
        <?php echo esc_html($mhAddress); ?>
    </span>

    <?php if ($mhCurrentWidget->getLinkToMapType() === 'open_new_window') : ?>
        <a
                class="myhome-listing-address__link-to-map"
                href="<?php echo esc_url('https://www.google.com/maps/search/?api=1&query=' . urlencode($mhAddress)); ?>"
                target="_blank"
        >
            <?php echo esc_html($mhCurrentWidget->getLinkToMapText()); ?>
        </a>
    <?php else : ?>
        <template>
            <mh-scroll-to-link selector=".myhome-listing-map-anchor" prefix="myhome">
                <a
                        slot-scope="props"
                        v-if="props.visible"
                        v-on:click.prevent="props.onClick"
                        class="myhome-listing-address__link-to-map"
                        href="#"
                >
                    <?php echo esc_html($mhCurrentWidget->getLinkToMapText()); ?>
                </a>
            </mh-scroll-to-link>
        </template>
    <?php endif; ?>
</div>