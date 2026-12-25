<?php
/* @var \Tangibledesign\MyHome\Widgets\PrintModel\PrintListingPriceWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}

$mhMainValue = $mhCurrentWidget->getMainValue();
if (empty($mhMainValue)) {
    return;
}
?>
<div class="myhome-print-price-wrapper">
    <div class="myhome-print-price">
        <?php echo esc_html($mhMainValue); ?>
    </div>
</div>
