<?php

use Tangibledesign\MyHome\Widgets\General\ListingNameWidget;

/* @var ListingNameWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}
?>
<<?php echo esc_html($mhCurrentWidget->getTag()); ?> class="myhome-listing-name">
<?php echo esc_html($mhModel->getName()); ?>
</<?php echo esc_html($mhCurrentWidget->getTag()); ?>>