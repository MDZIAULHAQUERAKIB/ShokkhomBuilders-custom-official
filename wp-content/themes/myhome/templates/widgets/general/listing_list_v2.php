<?php

use Tangibledesign\MyHome\Widgets\General\ListingListV2Widget;

/* @var ListingListV2Widget $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-listing-list-v2 myhome-app <?php echo esc_attr($mhCurrentWidget->getFeaturedLabelClasses()); ?>">
    <div class="myhome-listing-list-v2__top">
        <div class="myhome-listing-list-v2__heading">
            <div class="myhome-heading myhome-heading--left myhome-heading--tablet-left myhome-heading--mobile-left">
                <?php if ($mhCurrentWidget->hasSmallHeading())  : ?>
                    <h3 class="myhome-heading__small-text">
                        <?php echo esc_html($mhCurrentWidget->getSmallHeading()); ?>
                    </h3>
                <?php endif; ?>

                <h2 class="myhome-heading__text">
                    <?php echo wp_kses_post(nl2br($mhCurrentWidget->getHeading())); ?>
                </h2>
            </div>
        </div>

        <div class="myhome-listing-list-v2__button">
            <a
                    class="myhome-button myhome-button--primary-1"
                    href="<?php echo esc_url($mhCurrentWidget->getUrl()); ?>"
            >
                <span>
                    <?php echo esc_html($mhCurrentWidget->getText()); ?>
                </span>
            </a>
        </div>
    </div>

    <div class="myhome-listing-list-v2__content">
        <?php
        global $mhCurrentListing;
        foreach ($mhCurrentWidget->getListings() as $mhCurrentListing) :
            get_template_part('templates/partials/listing-card/listing_card_regular');
        endforeach;
        ?>
    </div>

    <div class="myhome-listing-list-v2__mobile-button">
        <a
                class="myhome-button myhome-button--primary-1"
                href="<?php echo esc_url($mhCurrentWidget->getUrl()); ?>"
        >
            <span>
                <?php echo esc_html($mhCurrentWidget->getText()); ?>
            </span>
        </a>
    </div>
</div>
