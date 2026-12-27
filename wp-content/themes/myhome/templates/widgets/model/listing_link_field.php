<?php
/* @var Tangibledesign\MyHome\Widgets\Listing\ListingLinkFieldWidget $mhCurrentWidget */
global $mhCurrentWidget;
if (empty($mhCurrentWidget->getUrl())) {
    return;
}
?>
<div class="myhome-listing-link-field">
    <?php if ($mhCurrentWidget->isButtonType()) : ?>
        <a
                class="myhome-button myhome-button--primary-1"
                href="<?php echo esc_url($mhCurrentWidget->getUrl()); ?>"
                title="<?php echo esc_attr($mhCurrentWidget->getText()); ?>"
                target="_blank"
            <?php if ($mhCurrentWidget->nofollow())  : ?>
                rel="nofollow"
            <?php endif; ?>
        >
            <span>
                <?php echo esc_html($mhCurrentWidget->getText()); ?>
            </span>
        </a>
    <?php else : ?>
        <a
                class="myhome-listing-link-field__link"
                href="<?php echo esc_url($mhCurrentWidget->getUrl()); ?>"
                target="_blank"
            <?php if ($mhCurrentWidget->nofollow())  : ?>
                rel="nofollow"
            <?php endif; ?>
        >
            <?php if (empty($mhCurrentWidget->getText())) : ?>
                <?php echo esc_html($mhCurrentWidget->getUrl()); ?>
            <?php else : ?>
                <?php echo esc_html($mhCurrentWidget->getText()); ?>
            <?php endif; ?>
        </a>
    <?php endif; ?>
</div>
