<?php
/* @var \Tangibledesign\MyHome\Widgets\Listing\ListingDescriptionWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel || !$mhModel->hasContent()) {
    return;
}
?>
<div class="myhome-listing-section">
    <?php if (!empty($mhCurrentWidget->getLabel())) : ?>
        <h3 class="myhome-listing-section__label">
            <?php echo esc_html($mhCurrentWidget->getLabel()); ?>
        </h3>
    <?php endif; ?>

    <div class="myhome-listing-section__content">
        <?php $mhModel->displayContent(); ?>
    </div>
</div>
