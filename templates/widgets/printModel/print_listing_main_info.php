<?php
/* @var \Tangibledesign\MyHome\Widgets\PrintModel\PrintListingMainInfoWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}

$mhMainValue = $mhCurrentWidget->getMainValue();
$mhAddress = $mhModel->getAddress();
?>
<div class="myhome-print-listing-main-info">
    <h1 class="myhome-print-listing-main-info__name">
        <?php echo esc_html($mhModel->getName()); ?>
    </h1>

    <?php if (!empty($mhMainValue)) : ?>
        <div class="myhome-print-listing-main-info__value">
            <?php echo esc_html($mhMainValue); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($mhAddress)) : ?>
        <div class="myhome-print-listing-main-info__address">
            <?php echo esc_html($mhAddress); ?>
        </div>
    <?php endif; ?>
</div>
