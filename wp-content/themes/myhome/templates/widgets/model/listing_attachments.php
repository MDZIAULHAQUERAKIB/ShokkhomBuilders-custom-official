<?php
/* @var Tangibledesign\MyHome\Widgets\Listing\ListingAttachmentsWidget $mhCurrentWidget */
global $mhCurrentWidget;

$mhAttachments = $mhCurrentWidget->getAttachments();
if ($mhAttachments->isEmpty()) {
    return;
}
?>
<div class="myhome-listing-section">
    <?php if ($mhCurrentWidget->hasLabel()) : ?>
        <h3 class="myhome-listing-section__label">
            <?php echo esc_html($mhCurrentWidget->getLabel()); ?>
        </h3>
    <?php endif; ?>

    <div class="myhome-listing-section__attachments">
        <div class="myhome-attachments">
            <?php foreach ($mhAttachments as $mhAttachment) :
                /* @var Tangibledesign\Framework\Models\Attachment $mhAttachment */
                ?>
                <a
                        class="myhome-attachment"
                        href="<?php echo esc_url($mhAttachment->getUrl()); ?>"
                        target="_blank"
                >
                    <div class="myhome-attachment__icon">
                        <img
                                src="<?php echo esc_url($mhAttachment->getIconUrl()); ?>"
                                alt="<?php echo esc_attr($mhAttachment->getName()); ?>"
                        >
                    </div>

                    <?php echo esc_attr($mhAttachment->getName()); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>