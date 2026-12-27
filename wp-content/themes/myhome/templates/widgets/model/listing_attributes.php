<?php

use Tangibledesign\MyHome\Widgets\Listing\ListingAttributesWidget;

/* @var ListingAttributesWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhAttributes = $mhCurrentWidget->getAttributes();
if ($mhAttributes->isEmpty()) {
    return;
}

$mhListing = $mhCurrentWidget->getModel();
if (!$mhListing) {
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
        <div class="myhome-listing-attributes">
            <div class="myhome-listing-attributes__grid">
                <?php
                foreach ($mhAttributes as $mhAttribute) :
                    foreach ($mhAttribute['value'] as $mhValue) :
                        $mhAttributeHasIcon = !empty($mhAttribute['icon']['value']);
                        $mhAttributeTextBefore = $mhAttribute['text_before'] ?? '';
                        $mhAttributeTextAfter = $mhAttribute['text_after'] ?? '';
                        ?>
                        <div class="myhome-listing-attribute">
                            <?php if ($mhAttributeHasIcon) : ?>
                                <div class="myhome-listing-attribute__icon">
                                    <?php if ($mhAttribute['icon']['library'] === 'svg') : ?>
                                        <?php echo tdf_load_icon($mhAttribute['icon']['value']['url']); ?>
                                    <?php else : ?>
                                        <i class="<?php echo esc_attr($mhAttribute['icon']['value']); ?>"></i>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <div class="myhome-listing-attribute__content">
                                <?php if ($mhAttributeTextBefore !== '') : ?>
                                    <span class="myhome-listing-attribute__text-before"><?php echo esc_html($mhAttributeTextBefore); ?></span>
                                <?php endif; ?>

                                <span class="myhome-listing-attribute__value-text"><?php echo esc_html($mhValue); ?></span>

                                <?php if ($mhAttributeTextAfter !== '') : ?>
                                    <span class="myhome-listing-attribute__text-after"><?php echo esc_html($mhAttributeTextAfter); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach;
                endforeach;
                ?>
            </div>

            <?php
            $mhBottomAttributes = $mhCurrentWidget->getBottomAttributes();
            if ($mhBottomAttributes->isNotEmpty()) :?>
                <div class="myhome-listing-attributes__bottom">
                    <?php foreach ($mhBottomAttributes as $mhBottomAttribute) :
                        $mhBottomTextBefore = $mhBottomAttribute['text_before'] ?? '';
                        $mhBottomTextAfter = $mhBottomAttribute['text_after'] ?? '';
                        $mhBottomValue = $mhBottomAttribute['value'] ?? '';
                        if ($mhBottomValue === '') {
                            continue;
                        }
                        ?>
                        <div class="myhome-listing-bottom-attribute">
                            <?php if (!empty($mhBottomAttribute['icon']['value'])) : ?>
                                <span class="myhome-listing-bottom-attribute__icon">
                                    <?php if ($mhBottomAttribute['icon']['library'] === 'svg') : ?>
                                        <?php echo tdf_load_icon($mhBottomAttribute['icon']['value']['url']); ?>
                                    <?php else : ?>
                                        <i class="<?php echo esc_attr($mhBottomAttribute['icon']['value']); ?>"></i>
                                    <?php endif; ?>
                                </span>
                            <?php endif; ?>

                            <div class="myhome-listing-bottom-attribute__content">
                                <?php if ($mhBottomTextBefore !== '') : ?>
                                    <span class="myhome-listing-bottom-attribute__text-before"><?php echo esc_html($mhBottomTextBefore); ?></span>
                                <?php endif; ?>

                                <span class="myhome-listing-bottom-attribute__value"><?php echo esc_html($mhBottomValue); ?></span>

                                <?php if ($mhBottomTextAfter !== '') : ?>
                                    <span class="myhome-listing-bottom-attribute__text-after"><?php echo esc_html($mhBottomTextAfter); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
