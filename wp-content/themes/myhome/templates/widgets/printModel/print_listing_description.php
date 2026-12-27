<?php
/* @var \Tangibledesign\MyHome\Widgets\Listing\ListingDescriptionWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel || !$mhModel->hasContent()) {
    return;
}

?>
<div class="myhome-print-description-wrapper">
    <?php if ($mhCurrentWidget->hasLabel()) : ?>
        <h3 class="myhome-print-label myhome-print-label--margin-bottom">
            <?php echo esc_html($mhCurrentWidget->getLabel()); ?>
        </h3>
    <?php endif; ?>

    <div class="myhome-print-description">
        <?php $mhModel->displayContent(); ?>
    </div>
</div>