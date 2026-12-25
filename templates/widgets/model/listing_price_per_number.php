<?php

use Tangibledesign\MyHome\Widgets\Listing\ListingPricePerNumberWidget;

/* @var ListingPricePerNumberWidget $mhCurrentWidget */
global $mhCurrentWidget;
$price = $mhCurrentWidget->getPrice();
$fallbackText = $mhCurrentWidget->getFallbackText();
if (empty($price) && empty($fallbackText)) {
    return;
}
$suffix = $mhCurrentWidget->getSuffix();
?>
<div class="myhome-price-per-number-widget">
    <div class="myhome-price-per-number-widget__price">
        <?php if (!empty($price)) : ?>
            <?php echo esc_html($price); ?>

            <?php if (!empty($suffix)) : ?>
                <span class="myhome-price-per-number-widget__suffix"><?php echo esc_html($suffix); ?></span>
            <?php endif; ?>
        <?php else : ?>
            <span class="myhome-price-per-number-widget__fallback"><?php echo esc_html($fallbackText); ?></span>
        <?php endif; ?>
    </div>
</div>
