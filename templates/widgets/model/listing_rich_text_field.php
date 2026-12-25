<?php

use Tangibledesign\MyHome\Widgets\Listing\ListingRichTextFieldWidget;

/* @var ListingRichTextFieldWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhValue = $mhCurrentWidget->getValue();
if (empty($mhValue)) {
    return;
}
?>
<div class="myhome-listing-section">
    <?php if ($mhCurrentWidget->hasLabel())  : ?>
        <h3 class="myhome-listing-section__label">
            <?php echo esc_html($mhCurrentWidget->getLabel()); ?>
        </h3>
    <?php endif; ?>

    <div class="myhome-listing-section__content myhome-listing-rich-text-field">
        <?php echo wp_kses_post($mhValue); ?>
    </div>
</div>