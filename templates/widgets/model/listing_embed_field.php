<?php
/* @var Tangibledesign\MyHome\Widgets\Listing\ListingEmbedFieldWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhEmbedCode = $mhCurrentWidget->getEmbedCode();
if (empty($mhEmbedCode)) {
    return;
}
?>
<div class="myhome-listing-section">
    <?php if ($mhCurrentWidget->hasLabel()) : ?>
        <h3 class="myhome-listing-section__label">
            <?php echo esc_html($mhCurrentWidget->getLabel()); ?>
        </h3>
    <?php endif; ?>

    <div
        <?php if (str_contains($mhEmbedCode, 'tiktok-embed')) : ?>
            class="myhome-listing-section__embed myhome-listing-section__embed--tiktok"
        <?php else : ?>
            class="myhome-listing-section__embed"
        <?php endif; ?>
    >
        <?php echo tdf_filter($mhEmbedCode); ?>
    </div>
</div>