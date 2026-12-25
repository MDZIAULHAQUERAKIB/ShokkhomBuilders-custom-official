<?php
/* @var Tangibledesign\MyHome\Widgets\Listing\ListingAttributesV3Widget $mhCurrentWidget */
global $mhCurrentWidget;

$mhAttributes = $mhCurrentWidget->getAttributes();
if ($mhAttributes->isEmpty()) {
    return;
}
?>
<div class="myhome-listing-attributes-v3">
    <?php foreach ($mhCurrentWidget->getAttributes() as $mhAttribute) : ?>
        <?php foreach ($mhAttribute['value'] as $mhValue) : ?>
            <div
                <?php if ($mhAttribute['id'] === 'featured') : ?>
                    class="myhome-listing-attribute-v3 myhome-listing-attribute-v3--featured myhome-listing-card-featured-label-selector"
                <?php else : ?>
                    class="myhome-listing-attribute-v3"
                <?php endif; ?>
            >
                <?php if (!empty($mhAttribute['icon']['value'])) : ?>
                    <div class="myhome-listing-attribute-v3__icon">
                        <?php if ($mhAttribute['icon']['library'] === 'svg') : ?>
                            <?php echo tdf_load_icon($mhAttribute['icon']['value']['url']); ?>
                        <?php else : ?>
                            <i class="<?php echo esc_attr($mhAttribute['icon']['value']); ?>"></i>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="myhome-listing-attribute-v3__content">
                    <?php if (!empty($mhAttribute['text_before'])) : ?>
                        <span class="myhome-listing-attribute-v3__text-before">
                            <?php echo esc_html($mhAttribute['text_before']); ?>
                        </span>
                    <?php endif; ?>

                    <span class="myhome-listing-attribute-v3__value">
                        <?php echo esc_html($mhValue); ?>
                    </span>

                    <?php if (!empty($mhAttribute['text_after'])) : ?>
                        <span class="myhome-listing-attribute-v3__text-after">
                            <?php echo esc_html($mhAttribute['text_after']); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>
</div>
