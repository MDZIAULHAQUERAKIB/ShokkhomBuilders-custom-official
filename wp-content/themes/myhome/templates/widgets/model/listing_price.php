<?php

use Tangibledesign\MyHome\Widgets\Listing\ListingPriceWidget;

/* @var ListingPriceWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}

$mhMainValue = $mhCurrentWidget->getMainValue();
$mhTextWhenEmpty = $mhCurrentWidget->getTextWhenEmpty();
if (empty($mhMainValue) && empty($mhTextWhenEmpty)) {
    return;
}
?>
<div class="myhome-listing-price">
    <?php if (!empty($mhMainValue)) : ?>
        <?php echo esc_html($mhMainValue); ?>
    <?php else : ?>
        <?php echo esc_html($mhTextWhenEmpty); ?>
    <?php endif; ?>
</div>
