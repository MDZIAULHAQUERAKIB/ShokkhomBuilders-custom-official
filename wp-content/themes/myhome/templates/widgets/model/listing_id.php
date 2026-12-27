<?php
/* @var \Tangibledesign\MyHome\Widgets\Listing\ListingIdWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}
?>
<div class="myhome-listing-meta">
    <?php echo esc_html($mhModel->getId()); ?>
</div>
