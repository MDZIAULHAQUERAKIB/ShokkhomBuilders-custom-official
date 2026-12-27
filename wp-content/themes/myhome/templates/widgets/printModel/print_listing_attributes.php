<?php
/* @var \Tangibledesign\MyHome\Widgets\PrintModel\PrintListingAttributesWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhAttributes = $mhCurrentWidget->getAttributes();
if ($mhAttributes->isEmpty()) {
    return;
}
?>
<div class="myhome-print-attributes">
    <?php foreach ($mhAttributes as $mhAttribute) : ?>
        <div class="myhome-print-attributes__row">
            <div class="myhome-print-attributes__label">
                <?php echo esc_html($mhAttribute['label']); ?>:
            </div>

            <div class="myhome-print-attributes__value">
                <?php echo esc_html($mhAttribute['value']); ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>