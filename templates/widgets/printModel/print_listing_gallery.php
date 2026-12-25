<?php
/* @var \Tangibledesign\MyHome\Widgets\PrintModel\PrintListingGalleryWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhImages = $mhCurrentWidget->getImages();
if ($mhImages->isEmpty()) {
    return;
}

if ($mhCurrentWidget->hasLabel()) :?>
    <h3 class="myhome-print-label myhome-print-label--margin-bottom">
        <?php echo esc_html($mhCurrentWidget->getLabel()); ?>
    </h3>
<?php endif; ?>

<div class="myhome-print-images">
    <?php foreach ($mhImages as $mhImage) : ?>
        <div class="myhome-print-images__image">
            <img
                    src="<?php echo esc_url($mhImage->getImageUrl()); ?>"
                    alt="<?php echo esc_attr($mhImage->getAlt()); ?>"
            >
        </div>
    <?php endforeach; ?>
</div>