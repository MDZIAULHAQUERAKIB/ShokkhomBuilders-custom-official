<?php

use Tangibledesign\Framework\Models\Image;
use Tangibledesign\MyHome\Widgets\PrintModel\PrintListingImageWidget;

/* @var PrintListingImageWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhImages = $mhCurrentWidget->getImages();
$mhImage = $mhImages->first(false);
if (!$mhImage instanceof Image) {
    return;
}
?>
<div class="myhome-print-image">
    <img
            src="<?php echo esc_url($mhImage->getImageUrl()); ?>"
            alt="<?php echo esc_attr($mhImage->getAlt()); ?>"
    >
</div>