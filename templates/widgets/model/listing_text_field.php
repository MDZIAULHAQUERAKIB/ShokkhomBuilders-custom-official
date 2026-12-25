<?php
/* @var \Tangibledesign\MyHome\Widgets\Listing\ListingTextFieldWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhValue = $mhCurrentWidget->getValue();
?>
<div class="myhome-listing__text-field">
    <?php echo esc_html($mhValue); ?>
</div>
