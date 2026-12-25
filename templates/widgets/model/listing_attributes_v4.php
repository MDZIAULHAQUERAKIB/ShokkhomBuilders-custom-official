<?php

use Tangibledesign\Framework\Models\Model;
use Tangibledesign\MyHome\Widgets\Listing\ListingAttributesV4Widget;

/* @var ListingAttributesV4Widget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel instanceof Model) {
    return;
}

$mhAttributes = $mhCurrentWidget->getValues($mhModel);
if ($mhAttributes->isEmpty()) {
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
        <div class="myhome-listing-attributes-v4">
            <div class="myhome-listing-attributes-v4__list">
                <?php foreach ($mhAttributes as $mhAttribute): ?>
                    <div class="myhome-listing-attribute-v4">
                        <div class="myhome-listing-attribute-v4__label">
                            <?php echo esc_html($mhAttribute['name']); ?>:
                        </div>

                        <div class="myhome-listing-attribute-v4__value">
                            <?php echo esc_html(implode(', ', $mhAttribute['value'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>