<?php

use Tangibledesign\MyHome\Widgets\PrintModel\PrintListingNameWidget;

/* @var PrintListingNameWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}
?>
<h1 class="myhome-print-name">
    <?php echo esc_html($mhModel->getName()); ?>
</h1>