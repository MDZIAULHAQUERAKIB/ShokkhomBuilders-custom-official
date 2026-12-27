<?php
/* @var \Tangibledesign\MyHome\Widgets\Listing\ListingNumberFieldWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhValue = $mhCurrentWidget->getValue();
if (empty($mhValue)) {
    return;
}
?>
<div class="myhome-listing__number-field">
    <?php echo esc_html($mhValue); ?>
</div>
