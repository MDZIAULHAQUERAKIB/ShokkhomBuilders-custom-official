<?php

use Tangibledesign\Framework\Models\Model;
use Tangibledesign\MyHome\Widgets\General\FooterListingListWidget;

/* @var FooterListingListWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhPriceFields = $mhCurrentWidget->getPriceFields();
?>
<div class="myhome-mini-listings">
    <?php foreach ($mhCurrentWidget->getListings() as $mhModel) :
        /* @var Model $mhModel */
        $mhModelImage = $mhModel->getMainImage();
        $mhModelPrice = '';

        foreach ($mhPriceFields as $mhPriceField) {
            $mhTempListingPrice = $mhPriceField->getValueByCurrency($mhModel);
            if (!empty($mhTempListingPrice)) {
                $mhModelPrice = $mhTempListingPrice;
            }
        }
        ?>
        <div class="myhome-mini-listings__item">
            <div class="myhome-mini-listing">
                <a
                        class="myhome-mini-listing__image"
                        href="<?php echo esc_url($mhModel->getUrl()); ?>"
                        title="<?php echo esc_attr($mhModel->getName()); ?>"
                >
                    <?php if ($mhModelImage) : ?>
                        <img
                                class="lazyload"
                                data-src="<?php echo esc_url($mhModelImage->getImageUrl('myhome_100_100')); ?>"
                                alt="<?php echo esc_attr($mhModel->getName()); ?>"
                        >
                    <?php endif; ?>
                </a>

                <div class="myhome-mini-listing__content">
                    <a
                            class="myhome-mini-listing__label"
                            href="<?php echo esc_url($mhModel->getUrl()); ?>"
                            title="<?php echo esc_attr($mhModel->getName()); ?>"
                    >
                        <?php echo esc_html($mhModel->getName()); ?>
                    </a>

                    <div class="myhome-mini-listing__value">
                        <?php if (!empty($mhModelPrice)) : ?>
                            <?php echo esc_html($mhModelPrice); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
