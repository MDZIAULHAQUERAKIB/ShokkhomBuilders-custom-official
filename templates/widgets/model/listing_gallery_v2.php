<?php
/* @var \Tangibledesign\MyHome\Widgets\Listing\ListingGalleryV2Widget $mhCurrentWidget */
global $mhCurrentWidget;

$mhModel = $mhCurrentWidget->getModel();
if (!$mhModel) {
    return;
}

$mhMainImage = $mhModel->getMainImage();
$mhThumbnails = $mhCurrentWidget->getThumbnails();
$mhCount = $mhThumbnails->count();
$mhPlaceholdersCount = 5 - $mhCount;

if (empty($mhCount)) {
    return;
}
?>
<div class="myhome-app">
    <mh-gallery-v2
            image-selector=".myhome-gallery-v2__image"
            button-selector=".myhome-gallery-v2__button button"
            class="myhome-gallery-v2"
    >
        <div
                slot-scope="props"
                class="myhome-gallery-v2"
        >
            <div class="myhome-gallery-v2__images">
                <?php foreach ($mhThumbnails as $mhIndex => $mhImage) : ?>
                    <div
                        <?php if ($mhIndex === 4 && $mhCount > 5) : ?>
                            class="myhome-gallery-v2__image myhome-gallery-v2__image--last myhome-gallery-v2__image--number-<?php echo esc_attr($mhIndex); ?>"
                        <?php elseif ($mhIndex >= 5) : ?>
                            class="myhome-gallery-v2__image myhome-gallery-v2__image--hidden"
                        <?php else : ?>
                            class="myhome-gallery-v2__image myhome-gallery-v2__image--number-<?php echo esc_attr($mhIndex); ?>"
                        <?php endif; ?>
                            data-index="<?php echo esc_attr($mhIndex); ?>"
                            data-url="<?php echo esc_url($mhImage->getImageUrl()); ?>"
                            data-width="<?php echo esc_attr($mhImage->getWidth()); ?>"
                            data-height="<?php echo esc_attr($mhImage->getHeight()); ?>"
                    >
                        <?php if ($mhIndex < 5) : ?>
                            <img
                                    src="<?php echo esc_url($mhImage->getImageUrl('large')); ?>"
                                    alt="<?php echo esc_attr($mhImage->getAlt()); ?>"
                            >
                        <?php endif; ?>

                        <?php if ($mhIndex === 4 && $mhCount > 5) : ?>
                            <div class="myhome-gallery-v2__button">
                                <button class="myhome-button myhome-button--height-45 myhome-button-primary-1-selector" data-index="0">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                        <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path d="M160 80H512c8.8 0 16 7.2 16 16V320c0 8.8-7.2 16-16 16H490.8L388.1 178.9c-4.4-6.8-12-10.9-20.1-10.9s-15.7 4.1-20.1 10.9l-52.2 79.8-12.4-16.9c-4.5-6.2-11.7-9.8-19.4-9.8s-14.8 3.6-19.4 9.8L175.6 336H160c-8.8 0-16-7.2-16-16V96c0-8.8 7.2-16 16-16zM96 96V320c0 35.3 28.7 64 64 64H512c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H160c-35.3 0-64 28.7-64 64zM48 120c0-13.3-10.7-24-24-24S0 106.7 0 120V344c0 75.1 60.9 136 136 136H456c13.3 0 24-10.7 24-24s-10.7-24-24-24H136c-48.6 0-88-39.4-88-88V120zm208 24a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/>
                                    </svg>

                                    <?php echo esc_html(tdf_string('show_all_photos')); ?>
                                </button>
                            </div>

                            <div class="myhome-gallery-v2__button myhome-gallery-v2__button--mobile">
                                <button class="myhome-simple-button myhome-simple-button--height-45 myhome-button-primary-1-selector" data-index="0">
                                    <?php echo esc_html(tdf_string('show_all')); ?>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <?php for ($mhI = 0; $mhI < $mhPlaceholdersCount; $mhI++) : ?>
                    <div class="myhome-gallery-v2__image myhome-gallery-v2__image--placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-image"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>

                        <?php echo esc_html(tdf_string('no_photo')); ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </mh-gallery-v2>
</div>
