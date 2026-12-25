<?php

use Tangibledesign\MyHome\Widgets\Listing\ListingViewsWidget;

/* @var ModelViewsWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}
?>
<div class="myhome-listing-meta">
    <span class="myhome-listing-meta__label"><?php echo esc_html(tdf_string('views_colon')); ?></span>

    <span class="myhome-listing-meta__value"><?php echo esc_html($mhModel->getViews()); ?></span>
</div>