<?php
/* @var \Tangibledesign\MyHome\Widgets\Listing\ListingPublishDateWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}
?>
<div class="myhome-listing__date">
    <span class="myhome-listing__date-label"><?php echo esc_html(tdf_string('published_colon')); ?></span>
    <span class="myhome-listing__date-value"><?php echo esc_html($mhModel->getPublishDate()); ?></span>
</div>
